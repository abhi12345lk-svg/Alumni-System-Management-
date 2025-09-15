<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

// ================= SAVE EVENT =================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $event_name = mysqli_real_escape_string($con, $_POST['event_name']);
  $event_date = mysqli_real_escape_string($con, $_POST['event_date']);
  $event_time = mysqli_real_escape_string($con, $_POST['event_time']);
  $venue      = mysqli_real_escape_string($con, $_POST['venue']);
  $organizer  = mysqli_real_escape_string($con, $_POST['organizer']);
  $description = mysqli_real_escape_string($con, $_POST['description']);
  $imagePath = "";

  // ===== Handle Image Upload =====
  if (!empty($_FILES['event_image']['name'])) {
    $imageName = time() . "_" . basename($_FILES['event_image']['name']);
    $target    = "uploads/" . $imageName;

    if (move_uploaded_file($_FILES['event_image']['tmp_name'], $target)) {
      $imagePath = $target;
    }
  }

  // Insert Query
$sql = "INSERT INTO events (event_name, event_date, event_time, venue, organizer, description, event_image) 
        VALUES ('$event_name', '$event_date', '$event_time', '$venue', '$organizer', '$description', '$target')";

  if (mysqli_query($con, $sql)) {
    header("Location: dashboard.php#events&success=1");
    exit();
  } else {
    echo "❌ Error adding event: " . mysqli_error($con);
  }
}

// Close connection
mysqli_close($con);
?>
