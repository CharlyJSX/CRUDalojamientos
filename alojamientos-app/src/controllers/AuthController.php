<?php

class AuthController {
    private $userModel;

    public function __construct() {
        require_once '../models/User.php';
        $this->userModel = new User();
    }

    public function register($username, $password) {
        // Hash the password before storing it
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        return $this->userModel->createUser($username, $hashedPassword);
    }

    public function login($username, $password) {
        $user = $this->userModel->getUserById($username);
        if ($user && password_verify($password, $user['password'])) {
            // Start a session and set user data
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            return true;
        }
        return false;
    }
}