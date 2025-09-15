<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

// Save feedback if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name    = mysqli_real_escape_string($con, $_POST['name']);
  $email   = mysqli_real_escape_string($con, $_POST['email']);
  $subject = mysqli_real_escape_string($con, $_POST['subject']);
  $message = mysqli_real_escape_string($con, $_POST['message']);

  $sql = "INSERT INTO feedback (name, email, subject, message) 
          VALUES ('$name', '$email', '$subject', '$message')";

  if (mysqli_query($con, $sql)) {
    // Redirect back to dashboard feedback section
    header("Location: dashboard.php#feedback&success=1");
    exit();
  } else {
    echo "❌ Error: " . mysqli_error($con);
  }
}

// Close connection
mysqli_close($con);
?>
