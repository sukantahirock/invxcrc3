<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Student.php';

$session = new SessionManager();
$session->start();
$session->protectPage();

$studentObj = new Student();
$students = $studentObj->getAllStudents();
?>

<h2>Welcome, <?=htmlspecialchars($_SESSION['username'])?></h2>
<a href="add_student.php">Add New Student</a> | <a href="logout.php">Logout</a>

<h3>Student List</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Course</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if(count($students) > 0): ?>
            <?php foreach($students as $student): ?>
                <tr>
                    <td><?= $student['id'] ?></td>
                    <td><?= htmlspecialchars($student['name']) ?></td>
                    <td><?= htmlspecialchars($student['age']) ?></td>
                    <td><?= htmlspecialchars($student['email']) ?></td>
                    <td><?= htmlspecialchars($student['course']) ?></td>
                    <td>
                        <a href="edit_student.php?id=<?= $student['id'] ?>">Edit</a> |
                        <a href="delete_student.php?id=<?= $student['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No students found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
