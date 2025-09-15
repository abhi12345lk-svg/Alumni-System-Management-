<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

header('Content-Type: application/json');

// ================= FETCH EVENTS =================
$sql = "SELECT * FROM events ORDER BY id DESC";
$result = mysqli_query($con, $sql);

$events = [];

if ($result && mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    
    // ===== Image Path Fix =====
    if (!empty($row['event_image'])) {
      // Agar relative path hai to prefix add karna (uploads/)
      if (!preg_match('/^uploads\//', $row['event_image'])) {
        $row['event_image'] = "uploads/" . $row['event_image'];
      }
    } else {
      // Agar image nahi hai to default blank
      $row['event_image'] = "";
    }

    $events[] = $row;
  }
}

// Return JSON response
echo json_encode($events);

mysqli_close($con);
?>
