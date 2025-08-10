<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Student.php';

$session = new SessionManager();
$session->start();
$session->protectPage();

$studentObj = new Student();

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: dashboard.php");
    exit();
}

$student = $studentObj->getStudentById($id);
if (!$student) {
    header("Location: dashboard.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $age = intval($_POST['age']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    if ($name && $age > 0 && filter_var($email, FILTER_VALIDATE_EMAIL) && $course) {
        $studentObj->updateStudent($id, $name, $age, $email, $course);
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Please fill all fields correctly.";
    }
}
?>

<h2>Edit Student</h2>
<form method="POST" action="">
    Name: <input type="text" name="name" value="<?=htmlspecialchars($student['name'])?>" required><br><br>
    Age: <input type="number" name="age" value="<?=htmlspecialchars($student['age'])?>" required><br><br>
    Email: <input type="email" name="email" value="<?=htmlspecialchars($student['email'])?>" required><br><br>
    Course: <input type="text" name="course" value="<?=htmlspecialchars($student['course'])?>" required><br><br>
    <button type="submit">Update Student</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

<?php if ($message) echo "<p style='color:red;'>$message</p>"; ?>
