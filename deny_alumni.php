<?php
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);
$id = intval($_GET['id']);
mysqli_query($con, "UPDATE alumni SET status='denied' WHERE id=$id");
header("Location: dashboard.php#alumni");
exit();
?>
