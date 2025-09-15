<?php
session_start();
header('Content-Type: application/json');
// ensure admin
if(!isset($_SESSION['user_type']) || $_SESSION['user_type']!=='admin'){
echo json_encode(['success'=>false,'message'=>'Unauthorized']);
exit;
}


$action = $_REQUEST['action'] ?? '';
// DB connection (from your saved dashboard settings)
$mysqli = new mysqli('localhost', 'root', 'seedit', 'student', 3309);
if($mysqli->connect_errno){
echo json_encode(['success'=>false,'message'=>'DB connection failed: '.$mysqli->connect_error]);
exit;
}


function respond($arr){ echo json_encode($arr); exit; }


if($action === 'fetch'){
$res = $mysqli->query("SELECT * FROM friends_circles ORDER BY created_at DESC");
$rows = [];
while($r = $res->fetch_assoc()) $rows[] = $r;
respond(['success'=>true,'data'=>$rows]);
}


if($action === 'save'){
$id = isset($_POST['id']) && $_POST['id']!=='' ? (int)$_POST['id'] : 0;
$circle_name = $mysqli->real_escape_string($_POST['circle_name'] ?? '');
$description = $mysqli->real_escape_string($_POST['description'] ?? '');
$members = $mysqli->real_escape_string($_POST['members'] ?? '');
$created_by = $_SESSION['username'] ?? 'admin';


if(!$circle_name){ respond(['success'=>false,'message'=>'Circle name required']); }


if($id>0){
$sql = "UPDATE friends_circles SET circle_name='$circle_name', description='$description', members='$members' WHERE id=$id";
$ok = $mysqli->query($sql);
respond(['success'=>$ok,'message'=>$ok? 'Updated':'DB error']);
}else{
$sql = "INSERT INTO friends_circles (circle_name,description,members,created_by) VALUES ('$circle_name','$description','$members','$created_by')";
$ok = $mysqli->query($sql);
if($ok) respond(['success'=>true,'insert_id'=>$mysqli->insert_id]);
respond(['success'=>false,'message'=>'DB error']);
}
}


if($action === 'delete'){
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if(!$id) respond(['success'=>false,'message'=>'Invalid id']);
$ok = $mysqli->query("DELETE FROM friends_circles WHERE id=$id");
respond(['success'=>$ok]);
}


// fallback
respond(['success'=>false,'message'=>'No action']);