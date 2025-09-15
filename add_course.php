<html>
<body>
    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $course_name = $_POST['course_name'];
        $department = $_POST['department'];
        $duration = $_POST['duration'];
        $description = $_POST['description'];

        // DB connection
        $con = mysqli_connect('localhost', 'root', 'seedit', 'student', 3309);

        if (!$con) {
            die("❌ Connection failed: " . mysqli_connect_error());
        }

        echo "✅ Connected to DB<br>";

        // Insert query
        $q = "INSERT INTO ayu (course_name, department, duration, description) 
              VALUES ('$course_name', '$department', '$duration', '$description')";

        echo "📥 Running query:<br>$q<br><br>";

        $rs = mysqli_query($con, $q);

        if ($rs) {
            echo "✅ Course added successfully!<br>";
        } else {
            echo "❌ ERROR: " . mysqli_error($con) . "<br>";
        }

        mysqli_close($con);
    } else {
        echo "⚠️ Please submit the form.";
    }
    ?>
</body>
</html>
