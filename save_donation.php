<?php
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);
if (!$con) {
  echo json_encode(["status" => "error", "msg" => "DB connection failed"]);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = $_POST['firstName'] ?? '';
    $last = $_POST['lastName'] ?? '';
    $name = trim($first . " " . $last);
    $email = $_POST['email'] ?? '';
    $amount = $_POST['amount'] ?? 0;
    $payment = $_POST['payment_method'] ?? '';

    $imagePath = null;
    if (!empty($_FILES['donorImage']['name'])) {
        if (!is_dir("uploads/donors")) mkdir("uploads/donors", 0777, true);
        $ext = pathinfo($_FILES['donorImage']['name'], PATHINFO_EXTENSION);
        $imagePath = "uploads/donors/donor_" . time() . "." . $ext;
        move_uploaded_file($_FILES['donorImage']['tmp_name'], $imagePath);
    }

    $stmt = $con->prepare("INSERT INTO donations (name, email, amount, payment_method, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $name, $email, $amount, $payment, $imagePath);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "msg" => $stmt->error]);
    }
}
mysqli_close($con);
?>
