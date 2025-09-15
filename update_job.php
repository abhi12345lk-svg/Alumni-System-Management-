<?php
// update_job.php
header('Content-Type: application/json');
$con = mysqli_connect("localhost","root","seedit","student",3309);
if(!$con){ echo json_encode(['status'=>'error']); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_POST['id'] ?? 0);
  if(!$id){ echo json_encode(['status'=>'error','msg'=>'Invalid id']); mysqli_close($con); exit; }

  $title = $_POST['title'] ?? '';
  $department = $_POST['department'] ?? '';
  $location = $_POST['location'] ?? '';
  $type = $_POST['type'] ?? '';
  $created_by = $_POST['createdBy'] ?? '';
  $deadline = $_POST['deadline'] ?? null;
  $description = $_POST['description'] ?? '';

  $stmt = $con->prepare("UPDATE jobs SET title=?, department=?, location=?, type=?, created_by=?, deadline=?, description=? WHERE id=?");
  $stmt->bind_param("sssssssi", $title, $department, $location, $type, $created_by, $deadline, $description, $id);
  if($stmt->execute()){
    echo json_encode(['status'=>'success']);
  } else {
    echo json_encode(['status'=>'error','msg'=>$stmt->error]);
  }
  $stmt->close();
}
mysqli_close($con);
?>
