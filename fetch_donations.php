<?php
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);
if (!$con) {
  echo json_encode([]);
  exit;
}

$res = mysqli_query($con, "SELECT * FROM donations ORDER BY donated_at DESC");
$donors = [];
while ($row = mysqli_fetch_assoc($res)) {
    $donors[] = $row;
}
echo json_encode($donors);

mysqli_close($con);
?>
