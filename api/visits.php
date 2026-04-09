<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
requireAuth();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    case 'list':
        $db=getDB();
        $month=$_GET['month']??date('Y-m');
        $stmt=$db->prepare("SELECT v.*,s.school_name FROM school_visits v LEFT JOIN schools s ON v.school_id=s.id WHERE DATE_FORMAT(v.visit_date,'%Y-%m')=? ORDER BY v.visit_date ASC");
        $stmt->execute([$month]); $rows=$stmt->fetchAll();
        jsonResponse(['success'=>true,'data'=>$rows]);
        break;

    case 'create':
        $db=getDB();
        $schoolId=(int)($_POST['school_id']??0);
        $date=$_POST['visit_date']??'';
        $purpose=trim($_POST['purpose']??'');
        $notes=trim($_POST['notes']??'');
        $status=$_POST['status']??'planned';
        if (!$schoolId||!$date||!$purpose) jsonResponse(['success'=>false,'message'=>'School, date, and purpose required.']);
        $db->prepare("INSERT INTO school_visits (school_id,user_id,visit_date,purpose,notes,status) VALUES (?,?,?,?,?,?)")->execute([$schoolId,$_SESSION['user_id'],$date,$purpose,$notes,$status]);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Scheduled visit to school ID {$schoolId} on {$date}",'visits');
        jsonResponse(['success'=>true,'message'=>'Visit scheduled successfully!','id'=>$db->lastInsertId()]);
        break;

    case 'update':
        $id=(int)($_POST['id']??0);
        $status=$_POST['status']??'planned';
        $notes=trim($_POST['notes']??'');
        $db=getDB();
        // Allow owner or admin to update
        $own=$db->prepare("SELECT user_id FROM school_visits WHERE id=?");
        $own->execute([$id]); $v=$own->fetch();
        if (!$v) jsonResponse(['success'=>false,'message'=>'Visit not found.']);
        if ($_SESSION['role']!=='admin' && $v['user_id']!==$_SESSION['user_id'])
            jsonResponse(['success'=>false,'message'=>'Not authorized.']);
        $db->prepare("UPDATE school_visits SET status=?,notes=? WHERE id=?")->execute([$status,$notes,$id]);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Updated visit ID {$id} status to {$status}",'visits');
        jsonResponse(['success'=>true,'message'=>'Visit updated!']);
        break;

    case 'delete':
        requireAdmin();
        $id=(int)($_POST['id']??0);
        getDB()->prepare("DELETE FROM school_visits WHERE id=?")->execute([$id]);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Deleted visit ID {$id}",'visits');
        jsonResponse(['success'=>true,'message'=>'Visit deleted.']);
        break;

    case 'schools_list':
        $rows=getDB()->query("SELECT id,school_name FROM schools WHERE status='active' ORDER BY school_name ASC")->fetchAll();
        jsonResponse(['success'=>true,'data'=>$rows]);
        break;

    default:
        jsonResponse(['success'=>false,'message'=>'Invalid action'],400);
}
?>
