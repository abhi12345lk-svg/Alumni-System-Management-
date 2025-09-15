<?php
// edit.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// OPTIONAL: restrict to admin users (uncomment if you use sessions)
// if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
//     header('Location: login.php');
//     exit;
// }

if (!isset($_GET['type']) || !isset($_GET['id'])) {
    die("❌ Missing parameters.");
}
$type = $_GET['type'];
$id = intval($_GET['id']);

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

// Fetch existing record
$stmt = $con->prepare("SELECT * FROM `$table` WHERE id = ? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { $stmt->close(); mysqli_close($con); die("⚠️ No record found."); }
$row = $res->fetch_assoc();
$stmt->close();

// Handle POST update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic allowed fields to update per type (adjust as you need)
    $allowed_fields = [
      'alumni' => ['fullname','email','phone','rollno','degree','department','passing_year','occupation','company','location','status'],
      'students' => ['fullname','email','phone','rollno','course','department','passing_year','location','status'],
      'staff' => ['fullname','email','phone','employee_id','department','designation','location','status'],
      'admins' => ['fullname','email','phone','username','status']
    ];
    $fields = $allowed_fields[$type];

    $setParts = [];
    $values = [];
    $types = '';

    foreach ($fields as $f) {
        if (isset($_POST[$f])) {
            $setParts[] = "`$f` = ?";
            $values[] = trim($_POST[$f]);
            $types .= 's';
        }
    }

    // Password update (optional)
    if (!empty($_POST['password'])) {
        $setParts[] = "`password` = ?";
        $values[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $types .= 's';
    }

    if (count($setParts) === 0) {
        $error = "No fields to update.";
    } else {
        $sql = "UPDATE `$table` SET " . implode(', ', $setParts) . " WHERE id = ? LIMIT 1";
        $values[] = $id;
        $types .= 'i';

        $stmt = mysqli_prepare($con, $sql);
        // bind dynamically
        $bind_names[] = $types;
        for ($i=0;$i<count($values);$i++) {
            $bind_names[] = &$values[$i];
        }
        call_user_func_array(array($stmt,'bind_param'), $bind_names);
        $ok = $stmt->execute();
        if ($ok) {
            $stmt->close();
            mysqli_close($con);
            header("Location: dashboard.php?msg=updated");
            exit;
        } else {
            $error = "Update failed: " . $stmt->error;
            $stmt->close();
        }
    }
}

// build a simple edit form (you can customise which fields to show)
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit <?=htmlspecialchars($map[$type]['label'])?> - <?=htmlspecialchars($row['fullname'] ?? '')?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <a href="dashboard.php" class="btn btn-secondary mb-3">&larr; Back</a>
  <div class="container">
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <div class="card">
      <div class="card-body">
        <h4>Edit <?=htmlspecialchars($map[$type]['label'])?></h4>
        <form method="post" novalidate>
          <?php
          // render inputs for common fields (you can reorder or hardcode)
          $display_fields = [
            'fullname' => 'Full name',
            'email' => 'Email',
            'phone' => 'Phone',
            'username' => 'Username',
            'rollno' => 'Roll No',
            'course' => 'Course',
            'degree' => 'Degree',
            'department' => 'Department',
            'passing_year' => 'Passing Year',
            'occupation' => 'Occupation',
            'company' => 'Company',
            'employee_id' => 'Employee ID',
            'designation' => 'Designation',
            'location' => 'Location',
            'status' => 'Status'
          ];
          foreach ($display_fields as $k=>$label) {
            // only show fields that exist in DB row
            if (!array_key_exists($k, $row)) continue;
            $val = htmlspecialchars($row[$k]);
            echo "<div class='mb-3'><label class='form-label'>".htmlspecialchars($label)."</label>";
            if ($k === 'status') {
              echo "<select name='status' class='form-select'>
                      <option value='pending' ".($row[$k]=='pending'?'selected':'').">pending</option>
                      <option value='approved' ".($row[$k]=='approved'?'selected':'').">approved</option>
                      <option value='denied' ".($row[$k]=='denied'?'selected':'').">denied</option>
                      <option value='active' ".($row[$k]=='active'?'selected':'').">active</option>
                      <option value='inactive' ".($row[$k]=='inactive'?'selected':'').">inactive</option>
                    </select>";
            } else {
              echo "<input class='form-control' name='".htmlspecialchars($k)."' value='{$val}'>";
            }
            echo "</div>";
          }
          ?>
          <div class="mb-3">
            <label class="form-label">New password (leave blank to keep current)</label>
            <input type="password" name="password" class="form-control">
          </div>
          <button class="btn btn-success">Save changes</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
<?php mysqli_close($con); ?>
