<?php
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);
header('Content-Type: application/json');

$result = mysqli_query($con, "SELECT * FROM jobs ORDER BY id DESC");
$jobs = [];
while($row = mysqli_fetch_assoc($result)) {
  $jobs[] = $row;
}
echo json_encode($jobs);
mysqli_close($con);
?>
