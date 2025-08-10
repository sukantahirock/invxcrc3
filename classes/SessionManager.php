<?php
class SessionManager {
    public function start() {
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function loginUser($username) {
        $_SESSION['username'] = $username;
    }

    public function logout() {
        session_unset();
        session_destroy();
    }

    public function isLoggedIn() {
        return isset($_SESSION['username']);
    }

    public function protectPage() {
        if(!$this->isLoggedIn()) {
            header('Location: index.php');
            exit();
        }
    }
}
?>
