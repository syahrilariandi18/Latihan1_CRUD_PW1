<?php
namespace src\controller;
require_once __DIR__ . '/../model/UserModel.php';
use src\model\UserModel;

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function showLoginForm() {
        include __DIR__ . '/../view/login.php';
    }

    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByUsername($username); 

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            header("Location: index.php?page=home");
            exit;
        } else {
            header("Location: index.php?page=auth&action=view&error=1");
            exit;
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php?page=auth&action=view");
        exit;
    }
}