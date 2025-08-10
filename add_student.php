<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Student.php';

$session = new SessionManager();
$session->start();
$session->protectPage();

$studentObj = new Student();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $age = intval($_POST['age']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    if ($name && $age > 0 && filter_var($email, FILTER_VALIDATE_EMAIL) && $course) {
        $studentObj->addStudent($name, $age, $email, $course);
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Please fill all fields correctly.";
    }
}
?>

<h2>Add Student</h2>
<form method="POST" action="">
    Name: <input type="text" name="name" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    <button type="submit">Add Student</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

<?php if ($message) echo "<p style='color:red;'>$message</p>"; ?>
