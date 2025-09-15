<?php
// Database connection
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);

if (!$con) {
  die("❌ Database connection failed: " . mysqli_connect_error());
}

// ================= INSERT NEWS =================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title    = mysqli_real_escape_string($con, $_POST['title']);
  $category = mysqli_real_escape_string($con, $_POST['category']);
  $content  = mysqli_real_escape_string($con, $_POST['content']);
  $imagePath = "";

  // ===== Handle Image Upload =====
  if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $target    = "uploads/" . $imageName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
      $imagePath = $target;
    }
  }

  // ===== Insert Query =====
  $sql = "INSERT INTO news (title, category, content, image, created_at) 
          VALUES ('$title', '$category', '$content', '$imagePath', NOW())";

  if (mysqli_query($con, $sql)) {
    header("Location: dashboard.php#news&success=1"); // Redirect with success
    exit();
  } else {
    echo "❌ Error inserting news: " . mysqli_error($con);
  }
}

// Close connection
mysqli_close($con);
?>
