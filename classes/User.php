<?php
class User {
    private $username;
    private $password;
    private $usersFile;

    public function __construct($usersFile = 'data/users.json') {
        $this->usersFile = $usersFile;
    }

    public function login($username, $password) {
        $users = $this->getUsers();

        foreach ($users as $user) {
            if ($user['username'] === $username && $user['password'] === $password) {
                $this->username = $username;
                $this->password = $password;
                return true;
            }
        }
        return false;
    }

    private function getUsers() {
        if (!file_exists($this->usersFile)) {
            return [];
        }
        $json = file_get_contents($this->usersFile);
        return json_decode($json, true);
    }
}
?>
