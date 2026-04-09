<?php
// ============================================================
// OLSHCO MARKETING TRACKER — InfinityFree Config
// ============================================================
// ⚠️  PALITAN ang mga values below bago i-upload:
//   DB_HOST    → makikita sa InfinityFree → MySQL Databases
//   DB_NAME    → format: epiz_XXXXXXX_olshco
//   DB_USER    → format: epiz_XXXXXXX_olshco
//   DB_PASS    → password na ginawa mo sa phpMyAdmin
//   APP_URL    → your InfinityFree domain e.g. http://olshco.rf.gd
//   SMTP_USER  → your Gmail (for email features)
// ============================================================

define('DB_HOST', 'sql200.infinityfree.com'); // ← palitan ng actual host
define('DB_NAME', 'epiz_XXXXXXX_olshco');     // ← palitan
define('DB_USER', 'epiz_XXXXXXX_olshco');     // ← palitan
define('DB_PASS', 'your_db_password');         // ← palitan
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', 'uploads/');
define('SMTP_USER', 'your_email@gmail.com');   // ← palitan
define('SMTP_FROM_NAME', 'OLSHCO Marketing Tracker');
define('APP_URL', 'http://your-domain.rf.gd'); // ← palitan

// ── SESSION CONFIG for shared hosting ───────────────────────
if(session_status()===PHP_SESSION_NONE){
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.gc_maxlifetime', 1800);
}

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 10,
            ]);
        } catch (PDOException $e) {
            die(json_encode(['success'=>false,'message'=>'DB connection failed. Check config.php settings.']));
        }
    }
    return $pdo;
}

function requireAuth() {
    if (session_status()===PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['user_id'])) {
        http_response_code(401);
        die(json_encode(['success'=>false,'message'=>'Unauthorized']));
    }
}

function requireAdmin() {
    requireAuth();
    if ($_SESSION['role']!=='admin') {
        http_response_code(403);
        die(json_encode(['success'=>false,'message'=>'Admin access required']));
    }
}

function logActivity($userId, $userName, $action, $module='general') {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        getDB()->prepare("INSERT INTO activity_logs (user_id,user_name,action,ip_address,module) VALUES (?,?,?,?,?)")
               ->execute([$userId,$userName,$action,$ip,$module]);
    } catch(Exception $e){}
}

function addNotification($userId, $type, $title, $message) {
    try {
        getDB()->prepare("INSERT INTO notifications (user_id,type,title,message) VALUES (?,?,?,?)")
               ->execute([$userId,$type,$title,$message]);
    } catch(Exception $e){}
}

function jsonResponse($data, $code=200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function getClientIP() {
    return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
}

// ── EMAIL FUNCTIONS ──────────────────────────────────────────
function buildEmailTemplate($title, $body, $footerNote='') {
    $footer = $footerNote ? "<br/><span style='color:#dc2626;'>{$footerNote}</span>" : '';
    return "<!DOCTYPE html><html><head><meta charset='UTF-8'/></head>
<body style='margin:0;padding:0;background:#f1f5f9;font-family:Arial,sans-serif;'>
  <div style='max-width:560px;margin:30px auto;'>
    <div style='background:#800000;padding:24px 28px;border-radius:12px 12px 0 0;text-align:center;'>
      <div style='color:#fff;font-size:22px;font-weight:900;'>OLSHCO</div>
      <div style='color:rgba(255,255,255,.7);font-size:12px;margin-top:4px;'>Marketing Tracker System</div>
    </div>
    <div style='background:#fff;padding:28px;border:1px solid #e2e8f0;border-top:none;'>
      <h2 style='color:#0f172a;font-size:18px;margin:0 0 16px;'>{$title}</h2>
      {$body}
    </div>
    <div style='background:#f8fafc;padding:14px 28px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 12px 12px;text-align:center;'>
      <p style='color:#94a3b8;font-size:11px;margin:0;'>OLSHCO Marketing Tracker &nbsp;|&nbsp; Guimba, Nueva Ecija{$footer}</p>
    </div>
  </div>
</body></html>";
}

function sendEmail($to, $subject, $htmlBody) {
    $headers  = "MIME-Version: 1.0
";
    $headers .= "Content-Type: text/html; charset=UTF-8
";
    $headers .= "From: " . SMTP_FROM_NAME . " <" . SMTP_USER . ">
";
    $headers .= "Reply-To: " . SMTP_USER . "
";
    $headers .= "X-Mailer: PHP/" . phpversion() . "
";
    return @mail($to, $subject, $htmlBody, $headers);
}

function sendResetEmail($to, $name, $token) {
    $link = APP_URL . "/?reset_token=" . $token;
    $body = "<p style='color:#475569;'>Hi <strong>" . htmlspecialchars($name) . "</strong>,</p>
      <p style='color:#475569;margin:12px 0;'>Click below to reset your password:</p>
      <div style='text-align:center;margin:24px 0;'>
        <a href='{$link}' style='background:#800000;color:#fff;padding:13px 28px;border-radius:9px;text-decoration:none;font-weight:700;display:inline-block;'>Reset My Password</a>
      </div>
      <p style='color:#94a3b8;font-size:12px;'>Expires in 30 minutes.</p>";
    return sendEmail($to, 'OLSHCO — Password Reset', buildEmailTemplate('Password Reset', $body, 'Expires in 30 minutes'));
}

function sendAnnouncementEmail($to, $name, $annTitle, $annContent, $priority) {
    $colors = ['urgent'=>'#dc2626','high'=>'#d97706','normal'=>'#2563eb'];
    $color  = $colors[$priority] ?? '#2563eb';
    $body = "<p style='color:#475569;'>Hi <strong>" . htmlspecialchars($name) . "</strong>, there is a new announcement:</p>
      <div style='background:#f8fafc;border-left:4px solid {$color};border-radius:8px;padding:16px;margin:16px 0;'>
        <span style='background:{$color};color:#fff;padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700;'>" . strtoupper($priority) . "</span>
        <h3 style='color:#0f172a;margin:8px 0;font-size:15px;'>" . htmlspecialchars($annTitle) . "</h3>
        <p style='color:#475569;font-size:13px;'>" . nl2br(htmlspecialchars($annContent)) . "</p>
      </div>";
    return sendEmail($to, "OLSHCO: " . $annTitle, buildEmailTemplate('New Announcement', $body));
}

function sendWelcomeEmail($to, $name, $role) {
    $body = "<p style='color:#475569;'>Hi <strong>" . htmlspecialchars($name) . "</strong>, welcome to OLSHCO Marketing Tracker!</p>
      <div style='background:#f8fafc;border-radius:8px;padding:16px;margin:16px 0;'>
        <div style='font-size:13px;color:#374151;'><strong>Email:</strong> " . htmlspecialchars($to) . "</div>
        <div style='font-size:13px;color:#374151;margin-top:4px;'><strong>Role:</strong> " . ucfirst($role) . "</div>
      </div>
      <div style='text-align:center;margin:20px 0;'>
        <a href='" . APP_URL . "' style='background:#800000;color:#fff;padding:12px 24px;border-radius:9px;text-decoration:none;font-weight:700;display:inline-block;'>Go to System</a>
      </div>";
    return sendEmail($to, 'Welcome to OLSHCO!', buildEmailTemplate('Welcome!', $body));
}
?>