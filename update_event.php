<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

// ================= UPDATE EVENT =================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
  $id         = intval($_POST['id']);
  $event_name = mysqli_real_escape_string($con, $_POST['event_name']);
  $event_date = mysqli_real_escape_string($con, $_POST['event_date']);
  $event_time = mysqli_real_escape_string($con, $_POST['event_time']);
  $venue      = mysqli_real_escape_string($con, $_POST['venue']);
  $organizer  = mysqli_real_escape_string($con, $_POST['organizer']);
  $description = mysqli_real_escape_string($con, $_POST['description']);
  $imagePath  = "";

  // ===== Handle Image Upload (if provided) =====
  if (!empty($_FILES['event_image']['name'])) {
    $imageName = time() . "_" . basename($_FILES['event_image']['name']);
    $target    = "uploads/" . $imageName;

    if (move_uploaded_file($_FILES['event_image']['tmp_name'], $target)) {
      $imagePath = $target;

      $sql = "UPDATE events 
              SET event_name='$event_name', event_date='$event_date', event_time='$event_time',
                  venue='$venue', organizer='$organizer', description='$description', event_image='$imagePath'
              WHERE id=$id";
    }
  }

  // ===== If no new image uploaded =====
  if ($imagePath == "") {
    $sql = "UPDATE events 
            SET event_name='$event_name', event_date='$event_date', event_time='$event_time',
                venue='$venue', organizer='$organizer', description='$description'
            WHERE id=$id";
  }

  if (mysqli_query($con, $sql)) {
    header("Location: dashboard.php#events&updated=1");
    exit();
  } else {
    echo "❌ Error updating event: " . mysqli_error($con);
  }
}

mysqli_close($con);
?>
