<?php
$con = new mysqli('localhost', 'root', 'seedit', 'student', 3309);
if ($con->connect_error) {
    die("❌ Connection failed: " . $con->connect_error);
}

// Accept/Deny actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'] === 'approve' ? 'approved' : 'denied';
    $con->query("UPDATE alumni SET status='$action' WHERE id=$id");
    header("Location: pending_requests.php");
    exit();
}

// Fetch pending alumni
$result = $con->query("SELECT * FROM alumni WHERE status='pending'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pending Alumni Requests</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">
    <h2>Pending Alumni Requests</h2>
    <table class="table table-bordered">
        <tr>
            <th>Name</th>
            <th>Roll No</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['fullname']) ?></td>
            <td><?= htmlspecialchars($row['rollno']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>
                <a href="?action=approve&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Accept</a>
                <a href="?action=deny&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Deny</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
