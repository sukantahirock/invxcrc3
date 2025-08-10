<?php
require_once 'classes/User.php';
require_once 'classes/SessionManager.php';

$session = new SessionManager();
$session->start();

if ($session->isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = new User();
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($user->login($username, $password)) {
        $session->loginUser($username);
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid username or password";
    }
}
?>

<h2>Login</h2>
<form method="POST" action="">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>

<?php if($message) echo "<p style='color:red;'>$message</p>"; ?>
