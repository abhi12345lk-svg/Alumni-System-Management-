<?php
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);
if (!$con) {
  echo json_encode(["status" => "error"]);
  exit;
}

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $res = mysqli_query($con, "SELECT image_path FROM donations WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        if ($row['image_path'] && file_exists($row['image_path'])) {
            unlink($row['image_path']);
        }
    }

    mysqli_query($con, "DELETE FROM donations WHERE id=$id");
    echo json_encode(["status" => "success"]);
}
mysqli_close($con);
?>
