<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
requireAuth();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    // ANNOUNCEMENTS
    case 'list_announcements':
        $db=getDB();
        $stmt=$db->query("SELECT a.*,u.name as author FROM announcements a JOIN users u ON a.user_id=u.id ORDER BY a.created_at DESC");
        jsonResponse(['success'=>true,'data'=>$stmt->fetchAll()]);
        break;

    case 'post_announcement':
        requireAdmin();
        $title=trim($_POST['title']??''); $content=trim($_POST['content']??''); $priority=$_POST['priority']??'normal';
        if (!$title||!$content) jsonResponse(['success'=>false,'message'=>'Title and content required.']);
        $db=getDB();
        $db->prepare("INSERT INTO announcements (user_id,title,content,priority) VALUES (?,?,?,?)")->execute([$_SESSION['user_id'],$title,$content,$priority]);
        // Notify all users
        $users=$db->query("SELECT id,name,email FROM users WHERE id!=".(int)$_SESSION['user_id'])->fetchAll();
        foreach($users as $u) {
            addNotification($u['id'],'announcement','New Announcement',$title);
            // Send email notification
            sendAnnouncementEmail($u['email'],$u['name'],$title,$content,$priority);
        }
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Posted announcement: $title",'announcements');
        jsonResponse(['success'=>true,'message'=>'Announcement posted! Email notifications sent.']);
        break;

    case 'delete_announcement':
        requireAdmin();
        $id=(int)($_POST['id']??0);
        getDB()->prepare("DELETE FROM announcements WHERE id=?")->execute([$id]);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Deleted announcement ID:$id",'announcements');
        jsonResponse(['success'=>true,'message'=>'Announcement deleted.']);
        break;

    // NOTIFICATIONS
    case 'get_notifications':
        $db=getDB();
        $stmt=$db->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 50");
        $stmt->execute([$_SESSION['user_id']]);
        $notifs=$stmt->fetchAll();
        $unread=$db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
        $unread->execute([$_SESSION['user_id']]);
        jsonResponse(['success'=>true,'data'=>$notifs,'unread'=>(int)$unread->fetchColumn()]);
        break;

    case 'mark_notifications_read':
        getDB()->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$_SESSION['user_id']]);
        jsonResponse(['success'=>true]);
        break;

    case 'clear_notifications':
        getDB()->prepare("DELETE FROM notifications WHERE user_id=?")->execute([$_SESSION['user_id']]);
        jsonResponse(['success'=>true,'message'=>'Notifications cleared.']);
        break;

    // ACTIVITY LOGS
    case 'list_logs':
        $db=getDB();
        $module=$_GET['module']??'';
        $limit=(int)($_GET['limit']??100);
        $offset=(int)($_GET['offset']??0);
        $where=[]; $params=[];
        if ($module&&$module!=='all') { $where[]='module=?'; $params[]=$module; }
        // staff only see own logs
        if ($_SESSION['role']!=='admin') { $where[]='user_id=?'; $params[]=$_SESSION['user_id']; }
        $sql="SELECT * FROM activity_logs".($where?' WHERE '.implode(' AND ',$where):'')." ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
        $stmt=$db->prepare($sql); $stmt->execute($params);
        jsonResponse(['success'=>true,'data'=>$stmt->fetchAll()]);
        break;

    // ADMIN: USER MANAGEMENT
    case 'list_users':
        requireAdmin();
        $db=getDB();
        $stmt=$db->query("SELECT id,name,email,role,avatar_path,created_at FROM users ORDER BY id ASC");
        jsonResponse(['success'=>true,'data'=>$stmt->fetchAll()]);
        break;

    case 'update_user_role':
        requireAdmin();
        $id=(int)($_POST['id']??0); $role=$_POST['role']??'';
        if (!in_array($role,['admin','user'])) jsonResponse(['success'=>false,'message'=>'Invalid role.']);
        $db=getDB();
        $u=$db->prepare("SELECT name FROM users WHERE id=?"); $u->execute([$id]); $user=$u->fetch();
        $db->prepare("UPDATE users SET role=? WHERE id=?")->execute([$role,$id]);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Changed role of {$user['name']} to $role",'admin');
        addNotification($id,'info','Role Updated',"Your account role has been changed to $role by admin.");
        jsonResponse(['success'=>true,'message'=>'Role updated.']);
        break;

    case 'delete_user':
        requireAdmin();
        $id=(int)($_POST['id']??0);
        if ($id===$_SESSION['user_id']) jsonResponse(['success'=>false,'message'=>'Cannot delete yourself.']);
        $db=getDB();
        $u=$db->prepare("SELECT name FROM users WHERE id=?"); $u->execute([$id]); $user=$u->fetch();
        $db->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Deleted user: {$user['name']}",'admin');
        jsonResponse(['success'=>true,'message'=>'User deleted.']);
        break;

    // ADMIN: REPORTS
    case 'get_reports':
        requireAdmin();
        $db=getDB();
        $stats=[
            'total_users'  => (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'admin_count'  => (int)$db->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn(),
            'user_count'  => (int)$db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
            'total_schools'=> (int)$db->query("SELECT COUNT(*) FROM schools")->fetchColumn(),
            'active_schools'=> (int)$db->query("SELECT COUNT(*) FROM schools WHERE status='active'")->fetchColumn(),
            'total_students'=> (int)$db->query("SELECT SUM(total) FROM schools")->fetchColumn(),
            'total_bsit'   => (int)$db->query("SELECT SUM(bsit) FROM schools")->fetchColumn(),
            'total_bscrim' => (int)$db->query("SELECT SUM(bscrim) FROM schools")->fetchColumn(),
            'total_bshm'   => (int)$db->query("SELECT SUM(bshm) FROM schools")->fetchColumn(),
            'total_bseduc' => (int)$db->query("SELECT SUM(bseduc) FROM schools")->fetchColumn(),
            'total_bsoad'  => (int)$db->query("SELECT SUM(bsoad) FROM schools")->fetchColumn(),
            'total_logs'   => (int)$db->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn(),
            'total_announcements' => (int)$db->query("SELECT COUNT(*) FROM announcements")->fetchColumn(),
        ];
        // Top schools by total students
        $top=$db->query("SELECT school_name,total FROM schools ORDER BY total DESC LIMIT 5")->fetchAll();
        // Monthly activity
        $monthly=$db->query("SELECT DATE_FORMAT(created_at,'%Y-%m') as month, COUNT(*) as count FROM activity_logs GROUP BY month ORDER BY month DESC LIMIT 6")->fetchAll();
        jsonResponse(['success'=>true,'stats'=>$stats,'top_schools'=>$top,'monthly_activity'=>$monthly]);
        break;

    default:
        jsonResponse(['success'=>false,'message'=>'Invalid action'],400);
}
?>
