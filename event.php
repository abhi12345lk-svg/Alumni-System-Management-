<?php
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);
if (!$con) {
    die("❌ Database Connection Failed: " . mysqli_connect_error());
}

// Add Event
if (isset($_POST['add_event'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];

    // Image upload
    $img = $_FILES['event_img']['name'];
    $tmp = $_FILES['event_img']['tmp_name'];
    $folder = "uploads/events/" . $img;
    move_uploaded_file($tmp, $folder);

    $sql = "INSERT INTO events (title, description, event_date, location, image) 
            VALUES ('$title','$description','$event_date','$location','$folder')";
    mysqli_query($con, $sql);
    header("Location: events.php");
}

// Delete Event
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM events WHERE id=$id");
    header("Location: events.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/yourfontawesomekit.js" crossorigin="anonymous"></script>
  <style>
    body { background: #f8f9fa; }
    .event-card { transition: 0.3s; }
    .event-card:hover { transform: translateY(-6px); box-shadow: 0px 6px 20px rgba(0,0,0,0.15); }
    .event-img { height: 200px; object-fit: cover; border-radius: 10px; }
  </style>
</head>
<body class="container py-4">

  <h2 class="text-center mb-4 animate__animated animate__fadeInDown">🎉 Manage Events</h2>

  <!-- Add Event Form -->
  <div class="card shadow-lg mb-5 animate__animated animate__zoomIn">
    <div class="card-header bg-primary text-white">Add New Event</div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Event Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="event_date" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Event Image</label>
          <input type="file" name="event_img" class="form-control" accept="image/*" required>
        </div>
        <button type="submit" name="add_event" class="btn btn-success w-100">➕ Add Event</button>
      </form>
    </div>
  </div>

  <!-- Event List -->
  <div class="row">
    <?php
    $result = mysqli_query($con, "SELECT * FROM events ORDER BY event_date DESC");
    if (mysqli_num_rows($result) > 0) {
        while ($event = mysqli_fetch_assoc($result)) {
            echo "
            <div class='col-md-4 mb-4 animate__animated animate__fadeInUp'>
              <div class='card event-card shadow-lg'>
                <img src='{$event['image']}' class='card-img-top event-img' alt='Event'>
                <div class='card-body'>
                  <h5 class='card-title'>{$event['title']}</h5>
                  <p class='card-text text-muted'><i class='fas fa-map-marker-alt text-danger'></i> {$event['location']}</p>
                  <p><i class='fas fa-calendar-alt text-primary'></i> {$event['event_date']}</p>
                  <p>{$event['description']}</p>
                  <a href='events.php?delete={$event['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Delete this event?')\"><i class='fas fa-trash'></i> Delete</a>
                </div>
              </div>
            </div>
            ";
        }
    } else {
        echo "<p class='text-center text-muted animate__animated animate__fadeIn'>No events added yet.</p>";
    }
    ?>
  </div>

</body>
</html>
