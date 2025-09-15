<?php
// delete_job.php
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);
if (!$con) { echo "DB connection failed"; exit; }
if (!isset($_GET['id'])) { echo "Missing id"; exit; }

$id = intval($_GET['id']);
$sql = "DELETE FROM jobs WHERE id=$id";
if (mysqli_query($con, $sql)) echo "Job deleted";
else echo "Delete failed: " . mysqli_error($con);
mysqli_close($con);
?>
