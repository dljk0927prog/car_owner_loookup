<?php
require_once 'models/Admin.php';
require_once 'config/database.php';

class AuthController {
    private $database;
    private $admin;

    public function __construct() {
        $this->database = new Database();
        $this->admin = new Admin($this->database->getConnection());
    }

    public function showLogin() {
        include 'views/auth/login.php';
    }

    public function login() {
        if ($_POST) {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($this->admin->login($username, $password)) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;
                header('Location: index.php?page=scan');
                exit;
            } else {
                $error = __('login_error');
                include 'views/auth/login.php';
            }
        }
    }

    public function logout() {
        $lang = $_SESSION['lang'] ?? 'en';
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['lang'] = $lang;
        header('Location: index.php?page=login&logout=1');
        exit;
    }
}
?>
