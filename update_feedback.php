<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

// Update feedback if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
  $id      = intval($_POST['id']);
  $name    = mysqli_real_escape_string($con, $_POST['name']);
  $email   = mysqli_real_escape_string($con, $_POST['email']);
  $subject = mysqli_real_escape_string($con, $_POST['subject']);
  $message = mysqli_real_escape_string($con, $_POST['message']);

  $sql = "UPDATE feedback 
          SET name='$name', email='$email', subject='$subject', message='$message' 
          WHERE id=$id";

  if (mysqli_query($con, $sql)) {
    // Redirect back with update message
    header("Location: dashboard.php#feedback&updated=1");
    exit();
  } else {
    echo "❌ Error updating record: " . mysqli_error($con);
  }
}

// Close connection
mysqli_close($con);
?>
