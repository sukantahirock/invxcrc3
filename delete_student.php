<?php
require_once 'classes/SessionManager.php';
require_once 'classes/Student.php';

$session = new SessionManager();
$session->start();
$session->protectPage();

$id = $_GET['id'] ?? null;

if ($id) {
    $studentObj = new Student();
    $studentObj->deleteStudent($id);
}

header("Location: dashboard.php");
exit();
