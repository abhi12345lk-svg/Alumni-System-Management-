<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

// ================= DELETE NEWS =================
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  // ===== Delete query =====
  $sql = "DELETE FROM news WHERE id=$id";

  if (mysqli_query($con, $sql)) {
    header("Location: dashboard.php#news&deleted=1"); // Redirect with delete success
    exit();
  } else {
    echo "❌ Error deleting news: " . mysqli_error($con);
  }
}

// Close connection
mysqli_close($con);
?>
