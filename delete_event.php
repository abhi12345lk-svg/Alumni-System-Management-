<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

// ================= DELETE EVENT =================
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  // Delete event from DB
  $sql = "DELETE FROM events WHERE id=$id";

  if (mysqli_query($con, $sql)) {
    echo "✅ Event deleted successfully!";
  } else {
    echo "❌ Error deleting event: " . mysqli_error($con);
  }
}

mysqli_close($con);
?>
