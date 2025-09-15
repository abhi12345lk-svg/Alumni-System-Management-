<?php
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);
if (!$con) { 
  echo json_encode(["status"=>"error","msg"=>"DB connection failed"]);
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $title       = mysqli_real_escape_string($con, $_POST['title']);
  $company     = mysqli_real_escape_string($con, $_POST['company']);
  $department  = mysqli_real_escape_string($con, $_POST['department']);
  $location    = mysqli_real_escape_string($con, $_POST['location']);
  $type        = mysqli_real_escape_string($con, $_POST['type']);
  $created_by  = mysqli_real_escape_string($con, $_POST['created_by']);
  $deadline    = !empty($_POST['deadline']) ? $_POST['deadline'] : NULL;
  $description = mysqli_real_escape_string($con, $_POST['description']);
  $apply_link  = mysqli_real_escape_string($con, $_POST['apply_link']);

  $sql = "INSERT INTO jobs (title, company, department, location, type, created_by, deadline, description, apply_link)
          VALUES ('$title','$company','$department','$location','$type','$created_by','$deadline','$description','$apply_link')";

  if (mysqli_query($con, $sql)) {
    echo json_encode(["status"=>"success"]);
  } else {
    echo json_encode(["status"=>"error","msg"=>mysqli_error($con)]);
  }
}
mysqli_close($con);
?>
