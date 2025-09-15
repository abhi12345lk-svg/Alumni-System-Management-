<?php
session_start();
require 'db_connect.php'; // DB connection

// Check if admin login hai
if (!isset($_SESSION['admin_id'])) {
    die("Admin not logged in!");
}

// Agar form submit hua
if (isset($_POST['update_profile'])) {
    $admin_id  = $_SESSION['admin_id'];
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);

    // Profile pic handle
    $profile_pic_sql = "";
    $file_name = "";

    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $file_name;

        // Move file
        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $profile_pic_sql = ", profile_pic='" . $conn->real_escape_string($file_name) . "'";
        }
    }

    // Update query
    $sql = "UPDATE admin SET 
                full_name='" . $conn->real_escape_string($full_name) . "', 
                email='" . $conn->real_escape_string($email) . "', 
                phone='" . $conn->real_escape_string($phone) . "'
                $profile_pic_sql
            WHERE id='" . $conn->real_escape_string($admin_id) . "'";

    if ($conn->query($sql) === TRUE) {
        // Session update karo
        $_SESSION['name']  = $full_name;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;

        if (!empty($file_name)) {
            $_SESSION['profile_img'] = "uploads/" . $file_name;
        }

        header("Location: dashboard.php?msg=profile_updated");
        exit();
    } else {
        echo "Error updating profile: " . $conn->error;
    }
}
?>
