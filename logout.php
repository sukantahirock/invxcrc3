<?php
require_once 'classes/SessionManager.php';

$session = new SessionManager();
$session->start();
$session->logout();

header("Location: index.php");
exit();
