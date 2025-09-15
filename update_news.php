<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

// ================= UPDATE NEWS =================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
  $id       = intval($_POST['id']);
  $title    = mysqli_real_escape_string($con, $_POST['title']);
  $category = mysqli_real_escape_string($con, $_POST['category']);
  $content  = mysqli_real_escape_string($con, $_POST['content']);
  $imagePath = "";

  // ===== Handle New Image Upload (if provided) =====
  if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $target    = "uploads/" . $imageName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
      $imagePath = $target;

      // Update query with image
      $sql = "UPDATE news 
              SET title='$title', category='$category', content='$content', image='$imagePath'
              WHERE id=$id";
    }
  }

  // ===== If no new image uploaded, update without image =====
  if ($imagePath == "") {
    $sql = "UPDATE news 
            SET title='$title', category='$category', content='$content'
            WHERE id=$id";
  }

  if (mysqli_query($con, $sql)) {
    header("Location: dashboard.php#news&updated=1"); // Redirect with update success
    exit();
  } else {
    echo "❌ Error updating news: " . mysqli_error($con);
  }
}

// Close connection
mysqli_close($con);
?>
