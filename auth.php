<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    case 'login':
        $email = trim($_POST['email']??'');
        $pass  = $_POST['password']??'';
        if (!$email||!$pass) jsonResponse(['success'=>false,'message'=>'Email and password required.']);
        $db = getDB();
        // Check login attempts
        $att=$db->prepare("SELECT login_attempts,locked_until FROM users WHERE email=?");
        $att->execute([$email]); $attRow=$att->fetch();
        if ($attRow && $attRow['locked_until'] && strtotime($attRow['locked_until'])>time()) {
            $mins=ceil((strtotime($attRow['locked_until'])-time())/60);
            jsonResponse(['success'=>false,'message'=>"Account locked. Try again in {$mins} minute(s)."]);
        }
        $u=$db->prepare("SELECT * FROM users WHERE email=?");
        $u->execute([$email]); $user=$u->fetch();
        if ($user && password_verify($pass,$user['password'])) {
            // Reset attempts on success
            $db->prepare("UPDATE users SET login_attempts=0,locked_until=NULL WHERE id=?")->execute([$user['id']]);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email']= $user['email'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['avatar']    = $user['avatar_path'];
            $_SESSION['last_active']= time();
            logActivity($user['id'],$user['name'],'Logged into the system','auth');
            addNotification($user['id'],'info','Login Successful','You have successfully logged in from '.getClientIP());
            // Handle Remember Me
            $rememberToken = null;
            $remember = $_POST['remember']??'0';
            if ($remember==='1') {
                $rememberToken = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', time() + 7*24*3600); // 7 days
                $db->prepare("UPDATE users SET remember_token=?,remember_expires=? WHERE id=?")
                   ->execute([$rememberToken,$expires,$user['id']]);
            }
            jsonResponse(['success'=>true,'remember_token'=>$rememberToken,'user'=>[
                'id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],
                'role'=>$user['role'],'avatar'=>$user['avatar_path']
            ]]);
        }
        // Failed login — increment attempts
        if ($attRow) {
            $newAtt=($attRow['login_attempts']??0)+1;
            $locked=null;
            if ($newAtt>=5) $locked=date('Y-m-d H:i:s',time()+1800); // lock 30 mins
            $db->prepare("UPDATE users SET login_attempts=?,locked_until=? WHERE email=?")->execute([$newAtt,$locked,$email]);
            $rem=max(0,5-$newAtt);
            $msg=$rem>0?"Invalid email or password. {$rem} attempt(s) remaining.":'Account locked for 30 minutes due to too many failed attempts.';
            jsonResponse(['success'=>false,'message'=>$msg]);
        }
        jsonResponse(['success'=>false,'message'=>'Invalid email or password.']);
        break;

    case 'register':
        $name = trim($_POST['name']??'');
        $email= trim($_POST['email']??'');
        $pass = $_POST['password']??'';
        $role = 'user';
        if (!$name||!$email||!$pass) jsonResponse(['success'=>false,'message'=>'All fields required.']);
        if (!filter_var($email,FILTER_VALIDATE_EMAIL)) jsonResponse(['success'=>false,'message'=>'Invalid email.']);
        if (strlen($pass)<6) jsonResponse(['success'=>false,'message'=>'Password must be at least 6 characters.']);
        $db=getDB();
        $chk=$db->prepare("SELECT id FROM users WHERE email=?"); $chk->execute([$email]);
        if ($chk->fetch()) jsonResponse(['success'=>false,'message'=>'Email already registered.']);
        $hash=password_hash($pass,PASSWORD_DEFAULT);
        $db->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)")->execute([$name,$email,$hash,$role]);
        $newId=$db->lastInsertId();
        logActivity($newId,$name,'Registered a new account','auth');
        $admins=$db->query("SELECT id,email,name FROM users WHERE role='admin'")->fetchAll();
        foreach($admins as $a) {
            addNotification($a['id'],'info','New User Registered',"$name has registered a new user account.");
        }
        // Send welcome email to new user
        sendWelcomeEmail($email,$name,'user');
        jsonResponse(['success'=>true,'message'=>'Account created! Check your email for details.']);
        break;

    case 'logout':
        if (!empty($_SESSION['user_id'])) {
            logActivity($_SESSION['user_id'],$_SESSION['user_name'],'Logged out of the system','auth');
            // Clear remember me token on explicit logout
            getDB()->prepare("UPDATE users SET remember_token=NULL,remember_expires=NULL WHERE id=?")
                   ->execute([$_SESSION['user_id']]);
        }
        session_destroy();
        jsonResponse(['success'=>true]);
        break;

    case 'check':
        if (!empty($_SESSION['user_id'])) {
            // Update last active
            $_SESSION['last_active']=time();
            jsonResponse(['success'=>true,'user'=>[
                'id'=>$_SESSION['user_id'],'name'=>$_SESSION['user_name'],
                'email'=>$_SESSION['user_email'],'role'=>$_SESSION['role'],
                'avatar'=>$_SESSION['avatar']??null
            ]]);
        }
        jsonResponse(['success'=>false,'message'=>'Not authenticated']);
        break;

    case 'keep_alive':
        if (!empty($_SESSION['user_id'])) {
            $_SESSION['last_active']=time();
            jsonResponse(['success'=>true]);
        }
        jsonResponse(['success'=>false]);
        break;

    case 'google_login':
        $credential = trim($_POST['credential']??'');
        if (!$credential) jsonResponse(['success'=>false,'message'=>'No credential provided.']);

        // Decode Google JWT (header.payload.signature)
        $parts = explode('.', $credential);
        if (count($parts) !== 3) jsonResponse(['success'=>false,'message'=>'Invalid Google token.']);

        // Decode payload (base64url)
        $payload = $parts[1];
        // Fix base64url padding
        $payload = str_replace(['-','_'], ['+','/'], $payload);
        $payload .= str_repeat('=', (4 - strlen($payload) % 4) % 4);
        $data = json_decode(base64_decode($payload), true);

        if (!$data || empty($data['email']) || empty($data['sub'])) {
            jsonResponse(['success'=>false,'message'=>'Could not read Google account info.']);
        }

        $googleEmail = $data['email'];
        $googleName  = $data['name'] ?? $googleEmail;
        $googleSub   = $data['sub']; // unique Google user ID
        $googleAvatar= $data['picture'] ?? null;

        $db = getDB();

        // Check if user exists by email
        $u = $db->prepare("SELECT * FROM users WHERE email=?");
        $u->execute([$googleEmail]); $user = $u->fetch();

        if ($user) {
            // Existing user — log them in
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role']       = $user['role'];
            $_SESSION['avatar']     = $user['avatar_path'] ?? $googleAvatar;
            $_SESSION['last_active']= time();
            logActivity($user['id'],$user['name'],'Logged in via Google OAuth','auth');
            addNotification($user['id'],'success','Google Sign-In','You signed in using your Google account.');
            jsonResponse(['success'=>true,'user'=>[
                'id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],
                'role'=>$user['role'],'avatar'=>$user['avatar_path']??$googleAvatar
            ]]);
        } else {
            // New user — auto-register as 'user' role
            $db->prepare("INSERT INTO users (name,email,password,role,avatar_path) VALUES (?,?,?,?,?)")
               ->execute([$googleName, $googleEmail, password_hash(bin2hex(random_bytes(16)),PASSWORD_DEFAULT), 'user', $googleAvatar]);
            $newId = $db->lastInsertId();
            $_SESSION['user_id']    = $newId;
            $_SESSION['user_name']  = $googleName;
            $_SESSION['user_email'] = $googleEmail;
            $_SESSION['role']       = 'user';
            $_SESSION['avatar']     = $googleAvatar;
            $_SESSION['last_active']= time();
            logActivity($newId,$googleName,'Registered & logged in via Google OAuth','auth');
            // Notify admins
            $admins = $db->query("SELECT id FROM users WHERE role='admin'")->fetchAll();
            foreach($admins as $a) addNotification($a['id'],'info','New Google User',"$googleName registered via Google Sign-In.");
            addNotification($newId,'success','Welcome!','Your account was created via Google Sign-In. Contact admin for role upgrade.');
            jsonResponse(['success'=>true,'user'=>[
                'id'=>$newId,'name'=>$googleName,'email'=>$googleEmail,
                'role'=>'user','avatar'=>$googleAvatar
            ]]);
        }
        break;

    case 'check_remember':
        $email = trim($_POST['email']??'');
        $token = trim($_POST['token']??'');
        if (!$email||!$token) jsonResponse(['success'=>false,'message'=>'Invalid.']);
        $db=getDB();
        $u=$db->prepare("SELECT * FROM users WHERE email=? AND remember_token=? AND remember_expires>NOW()");
        $u->execute([$email,$token]); $user=$u->fetch();
        if (!$user) {
            // Clear expired/invalid token
            $db->prepare("UPDATE users SET remember_token=NULL,remember_expires=NULL WHERE email=?")->execute([$email]);
            jsonResponse(['success'=>false,'message'=>'Remember token expired.']);
        }
        // Auto-login via remember me cookie
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email']= $user['email'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['avatar']    = $user['avatar_path'];
        $_SESSION['last_active']= time();
        logActivity($user['id'],$user['name'],'Auto-logged in via Remember Me cookie','auth');
        jsonResponse(['success'=>true,'user'=>[
            'id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],
            'role'=>$user['role'],'avatar'=>$user['avatar_path']
        ]]);
        break;

    case 'forgot_password':
        $email=trim($_POST['email']??'');
        if (!$email||!filter_var($email,FILTER_VALIDATE_EMAIL)) jsonResponse(['success'=>false,'message'=>'Valid email required.']);
        $db=getDB();
        $u=$db->prepare("SELECT * FROM users WHERE email=?"); $u->execute([$email]); $user=$u->fetch();
        // Always respond success to prevent email enumeration
        if ($user) {
            $token=bin2hex(random_bytes(32));
            $expires=date('Y-m-d H:i:s',time()+1800); // 30 mins
            $db->prepare("UPDATE users SET reset_token=?,reset_expires=? WHERE id=?")->execute([$token,$expires,$user['id']]);
            logActivity($user['id'],$user['name'],'Requested password reset','auth');
            $sent=sendResetEmail($email,$user['name'],$token);
            if (!$sent) {
                // Fallback: show token in response for local XAMPP (no mail server)
                jsonResponse(['success'=>true,'message'=>'Reset link sent! (Dev mode: check reset_token below)','dev_token'=>$token,'dev_note'=>'Configure SMTP in config.php for real emails.']);
            }
        }
        jsonResponse(['success'=>true,'message'=>"If {$email} is registered, a reset link has been sent."]);
        break;

    case 'reset_password':
        $token=trim($_POST['token']??'');
        $pass= $_POST['password']??'';
        $conf= $_POST['confirm']??'';
        if (!$token||!$pass||!$conf) jsonResponse(['success'=>false,'message'=>'All fields required.']);
        if ($pass!==$conf) jsonResponse(['success'=>false,'message'=>'Passwords do not match.']);
        if (strlen($pass)<6) jsonResponse(['success'=>false,'message'=>'Min 6 characters.']);
        $db=getDB();
        $u=$db->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expires>NOW()");
        $u->execute([$token]); $user=$u->fetch();
        if (!$user) jsonResponse(['success'=>false,'message'=>'Invalid or expired reset link.']);
        $db->prepare("UPDATE users SET password=?,reset_token=NULL,reset_expires=NULL,login_attempts=0,locked_until=NULL WHERE id=?")->execute([password_hash($pass,PASSWORD_DEFAULT),$user['id']]);
        logActivity($user['id'],$user['name'],'Reset password via email link','auth');
        addNotification($user['id'],'warning','Password Reset','Your password was successfully reset.');
        jsonResponse(['success'=>true,'message'=>'Password reset successfully! You can now log in.']);
        break;

    case 'update_profile':
        requireAuth();
        $name=trim($_POST['name']??''); $email=trim($_POST['email']??'');
        if (!$name||!$email) jsonResponse(['success'=>false,'message'=>'Name and email required.']);
        $db=getDB();
        $chk=$db->prepare("SELECT id FROM users WHERE email=? AND id!=?"); $chk->execute([$email,$_SESSION['user_id']]);
        if ($chk->fetch()) jsonResponse(['success'=>false,'message'=>'Email already in use.']);
        $db->prepare("UPDATE users SET name=?,email=? WHERE id=?")->execute([$name,$email,$_SESSION['user_id']]);
        $_SESSION['user_name']=$name; $_SESSION['user_email']=$email;
        logActivity($_SESSION['user_id'],$name,'Updated profile information','settings');
        addNotification($_SESSION['user_id'],'success','Profile Updated','Your profile information has been updated.');
        jsonResponse(['success'=>true,'message'=>'Profile updated!','name'=>$name,'email'=>$email]);
        break;

    case 'change_password':
        requireAuth();
        $current=$_POST['current_password']??''; $newpass=$_POST['new_password']??''; $confirm=$_POST['confirm_password']??'';
        if (!$current||!$newpass||!$confirm) jsonResponse(['success'=>false,'message'=>'All fields required.']);
        if ($newpass!==$confirm) jsonResponse(['success'=>false,'message'=>'Passwords do not match.']);
        if (strlen($newpass)<6) jsonResponse(['success'=>false,'message'=>'Min 6 characters.']);
        $db=getDB();
        $u=$db->prepare("SELECT password FROM users WHERE id=?"); $u->execute([$_SESSION['user_id']]); $user=$u->fetch();
        if (!password_verify($current,$user['password'])) jsonResponse(['success'=>false,'message'=>'Current password incorrect.']);
        $db->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($newpass,PASSWORD_DEFAULT),$_SESSION['user_id']]);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],'Changed account password','settings');
        addNotification($_SESSION['user_id'],'warning','Password Changed','Your password was changed. Contact admin if this was not you.');
        jsonResponse(['success'=>true,'message'=>'Password changed successfully!']);
        break;

    case 'upload_avatar':
        requireAuth();
        if (empty($_FILES['avatar'])) jsonResponse(['success'=>false,'message'=>'No file uploaded.']);
        $file=$_FILES['avatar'];
        $allowed=['image/jpeg','image/png','image/gif','image/webp'];
        if (!in_array($file['type'],$allowed)) jsonResponse(['success'=>false,'message'=>'Only images allowed.']);
        if ($file['size']>2*1024*1024) jsonResponse(['success'=>false,'message'=>'Max 2MB.']);
        $ext=pathinfo($file['name'],PATHINFO_EXTENSION);
        $filename='avatar_'.$_SESSION['user_id'].'_'.time().'.'.$ext;
        $dest=UPLOAD_DIR.$filename;
        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR,0755,true);
        if (!move_uploaded_file($file['tmp_name'],$dest)) jsonResponse(['success'=>false,'message'=>'Upload failed.']);
        $db=getDB();
        $old=$db->prepare("SELECT avatar_path FROM users WHERE id=?"); $old->execute([$_SESSION['user_id']]); $oldUser=$old->fetch();
        if ($oldUser['avatar_path']&&file_exists(UPLOAD_DIR.basename($oldUser['avatar_path']))) unlink(UPLOAD_DIR.basename($oldUser['avatar_path']));
        $path=UPLOAD_URL.$filename;
        $db->prepare("UPDATE users SET avatar_path=? WHERE id=?")->execute([$path,$_SESSION['user_id']]);
        $_SESSION['avatar']=$path;
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],'Uploaded new profile picture','settings');
        addNotification($_SESSION['user_id'],'success','Avatar Updated','Your profile picture has been updated.');
        jsonResponse(['success'=>true,'message'=>'Profile picture updated!','avatar'=>$path]);
        break;

    default:
        jsonResponse(['success'=>false,'message'=>'Invalid action'],400);
}
?>
