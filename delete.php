<?php
// delete.php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
// Optional admin guard
// if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') { die('Access denied'); }

if (!isset($_REQUEST['type']) || !isset($_REQUEST['id'])) {
    die('Missing parameters');
}
$type = $_REQUEST['type'];
$id = intval($_REQUEST['id']);

$map = [
  'alumni'=>'alumni',
  'students'=>'students',
  'staff'=>'staff',
  'admins'=>'admins'
];
if (!isset($map[$type])) die('Invalid type');

$table = $map[$type];

$con = mysqli_connect("localhost","root","seedit","student",3309);
if (!$con) die('DB conn failed');

// If POST then perform delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $con->prepare("DELETE FROM `$table` WHERE id = ? LIMIT 1");
    $stmt->bind_param("i",$id);
    $ok = $stmt->execute();
    if ($ok) {
        $stmt->close();
        mysqli_close($con);
        header("Location: dashboard.php?msg=deleted");
        exit;
    } else {
        $err = $stmt->error;
        $stmt->close();
        mysqli_close($con);
        die("Delete failed: " . htmlspecialchars($err));
    }
}

// Show confirmation form
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Delete</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <div class="alert alert-danger">
      <h4>Confirm delete</h4>
      <p>Are you sure you want to delete record ID <?= htmlspecialchars($id) ?> from <?= htmlspecialchars($table) ?>?</p>
      <form method="post">
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        <button class="btn btn-danger">Yes, delete</button>
      </form>
    </div>
  </div>
</body>
</html>
<?php mysqli_close($con); ?>
