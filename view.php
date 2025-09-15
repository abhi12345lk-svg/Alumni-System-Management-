<?php
// view.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['type']) || !isset($_GET['id'])) {
    die("❌ Missing parameters.");
}

$type = $_GET['type'];
$id = intval($_GET['id']);

// map allowed types to tables and labels
$map = [
  'alumni' => ['table'=>'alumni','label'=>'Alumni'],
  'students' => ['table'=>'students','label'=>'Student'],
  'staff' => ['table'=>'staff','label'=>'Staff / Faculty'],
  'admins' => ['table'=>'admins','label'=>'Admin']
];

if (!isset($map[$type])) die("❌ Invalid type.");

$table = $map[$type]['table'];

$con = mysqli_connect("localhost","root","seedit","student",3309);
if (!$con) die("DB conn failed: ".mysqli_connect_error());

$stmt = $con->prepare("SELECT * FROM `$table` WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) die("⚠️ No record found.");
$row = $res->fetch_assoc();
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($map[$type]['label']) ?> Details - <?= htmlspecialchars($row['fullname'] ?? ''); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <a href="dashboard.php" class="btn btn-outline-secondary mb-3"><i class="fas fa-arrow-left"></i> Back</a>
  <div class="card">
    <div class="card-body">
      <div class="row g-4">
        <div class="col-md-3 text-center">
          <?php
            $photo = $row['photo'] ?? '';
            $photoPath = $photo ? "../uploads/".basename($photo) : "../assets/images/default.png";
          ?>
          <img src="<?= htmlspecialchars($photoPath) ?>" style="width:130px;height:130px;object-fit:cover;border-radius:8px" alt="photo">
          <h4 class="mt-2"><?= htmlspecialchars($row['fullname'] ?? '') ?></h4>
          <p class="text-muted"><?= htmlspecialchars($row['occupation'] ?? '') ?></p>
        </div>

        <div class="col-md-9">
          <?php
          // Generic listing of fields - you can reorder or select specific keys per type
          foreach ($row as $k => $v) {
            if ($k === 'password') $v = '[hidden]'; // don't show raw hash
            if ($k === 'photo') continue;
            echo "<p><strong>" . htmlspecialchars(ucwords(str_replace('_',' ',$k))) . ":</strong> " . nl2br(htmlspecialchars($v)) . "</p>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
<?php mysqli_close($con); ?>
