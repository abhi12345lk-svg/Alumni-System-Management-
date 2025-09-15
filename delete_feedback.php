<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

// Delete feedback if ID is provided
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  $sql = "DELETE FROM feedback WHERE id=$id";

  if (mysqli_query($con, $sql)) {
    // Redirect back with success message
    header("Location: dashboard.php#feedback&deleted=1");
    exit();
  } else {
    echo "❌ Error deleting record: " . mysqli_error($con);
  }
}

// Close connection
mysqli_close($con);
?>
