<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
requireAuth();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    case 'list':
        $db     = getDB();
        $year   = $_GET['year']??'';
        $search = trim($_GET['search']??'');
        $status = $_GET['status']??'';
        $sort   = $_GET['sort']??'id';
        $dir    = strtoupper($_GET['dir']??'ASC')==='DESC'?'DESC':'ASC';
        $allowed= ['id','school_name','bsit','bscrim','bshm','bseduc','bsoad','total','year','status'];
        if (!in_array($sort,$allowed)) $sort='id';
        $where=[]; $params=[];
        if ($year)   { $where[]='year=?'; $params[]=$year; }
        if ($status) { $where[]='status=?'; $params[]=$status; }
        if ($search) {
            $where[]='(school_name LIKE ? OR address LIKE ? OR contact_person LIKE ?)';
            $l="%$search%"; array_push($params,$l,$l,$l);
        }
        $sql="SELECT * FROM schools".($where?' WHERE '.implode(' AND ',$where):'')." ORDER BY $sort $dir";
        $stmt=$db->prepare($sql); $stmt->execute($params);
        $schools=$stmt->fetchAll();
        // Stats
        $all=$db->query("SELECT SUM(bsit) as bsit,SUM(bscrim) as bscrim,SUM(bshm) as bshm,SUM(bseduc) as bseduc,SUM(bsoad) as bsoad,SUM(total) as grand_total,COUNT(*) as school_count,SUM(status='active') as active_count FROM schools")->fetch();
        jsonResponse(['success'=>true,'data'=>$schools,'stats'=>$all]);
        break;

    case 'create':
        $db=getDB();
        $name=trim($_POST['school_name']??'');
        if (!$name) jsonResponse(['success'=>false,'message'=>'School name required.']);
        $bsit=(int)($_POST['bsit']??0); $bscrim=(int)($_POST['bscrim']??0); $bshm=(int)($_POST['bshm']??0); $bseduc=(int)($_POST['bseduc']??0); $bsoad=(int)($_POST['bsoad']??0);
        $total=$bsit+$bscrim+$bshm+$bseduc+$bsoad;
        $db->prepare("INSERT INTO schools (school_name,address,contact_person,contact_number,year,bsit,bscrim,bshm,bseduc,bsoad,total,status,created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)")
           ->execute([$name,$_POST['address']??'',$_POST['contact_person']??'',$_POST['contact_number']??'',(int)($_POST['year']??2024),$bsit,$bscrim,$bshm,$bseduc,$bsoad,$total,$_POST['status']??'active',$_SESSION['user_id']]);
        $id=$db->lastInsertId();
        $total=(int)($_POST['bsit']??0)+(int)($_POST['bscrim']??0)+(int)($_POST['bshm']??0)+(int)($_POST['bseduc']??0)+(int)($_POST['bsoad']??0);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Added school: $name (Total: $total students)",'schools');
        addNotification($_SESSION['user_id'],'success','School Added',"$name has been added with $total total students.");
        jsonResponse(['success'=>true,'message'=>'School added!','id'=>$id]);
        break;

    case 'update':
        $id=(int)($_POST['id']??0);
        if (!$id) jsonResponse(['success'=>false,'message'=>'Invalid ID.']);
        $db=getDB();
        $name=trim($_POST['school_name']??'');
        $bsit=(int)($_POST['bsit']??0); $bscrim=(int)($_POST['bscrim']??0); $bshm=(int)($_POST['bshm']??0); $bseduc=(int)($_POST['bseduc']??0); $bsoad=(int)($_POST['bsoad']??0);
        $total=$bsit+$bscrim+$bshm+$bseduc+$bsoad;
        $db->prepare("UPDATE schools SET school_name=?,address=?,contact_person=?,contact_number=?,year=?,bsit=?,bscrim=?,bshm=?,bseduc=?,bsoad=?,total=?,status=? WHERE id=?")
           ->execute([$name,$_POST['address']??'',$_POST['contact_person']??'',$_POST['contact_number']??'',(int)($_POST['year']??2024),$bsit,$bscrim,$bshm,$bseduc,$bsoad,$total,$_POST['status']??'active',$id]);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Updated school: $name",'schools');
        jsonResponse(['success'=>true,'message'=>'School updated!']);
        break;

    case 'delete':
        $ids=array_map('intval',$_POST['ids']??[]);
        if (!$ids) jsonResponse(['success'=>false,'message'=>'No IDs provided.']);
        $db=getDB();
        $ph=implode(',',array_fill(0,count($ids),'?'));
        $names=$db->prepare("SELECT school_name FROM schools WHERE id IN ($ph)"); $names->execute($ids);
        $nameList=implode(', ',array_column($names->fetchAll(),'school_name'));
        $db->prepare("DELETE FROM schools WHERE id IN ($ph)")->execute($ids);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],"Deleted school(s): $nameList",'schools');
        jsonResponse(['success'=>true,'message'=>count($ids).' school(s) deleted.']);
        break;

    case 'export_csv':
        requireAuth();
        $db=$getDB=getDB();
        $rows=$db->query("SELECT school_name,address,contact_person,contact_number,year,bsit,bscrim,bshm,bseduc,bsoad,total,status FROM schools ORDER BY school_name ASC")->fetchAll();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="olshco_enrollment_'.date('Ymd').'.csv"');
        $out=fopen('php://output','w');
        fputcsv($out,['School Name','Address','Contact Person','Contact Number','Year','BSIT','BSCRIM','BSHM','BSEDUC','BSOAD','Total','Status']);
        foreach($rows as $r) fputcsv($out,$r);
        // totals row
        $totals=$db->query("SELECT SUM(bsit),SUM(bscrim),SUM(bshm),SUM(bseduc),SUM(bsoad),SUM(total) FROM schools")->fetch(PDO::FETCH_NUM);
        fputcsv($out,['GRAND TOTAL','','','','',... $totals]);
        fclose($out);
        logActivity($_SESSION['user_id'],$_SESSION['user_name'],'Exported enrollment data as CSV','schools');
        exit;

    default:
        jsonResponse(['success'=>false,'message'=>'Invalid action'],400);
}
?>
