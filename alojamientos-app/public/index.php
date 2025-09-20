<?php
require_once '../src/config/database.php';
require_once '../src/controllers/AuthController.php';
require_once '../src/controllers/UserController.php';
require_once '../src/controllers/AdminController.php';

$authController = new AuthController();
$userController = new UserController();
$adminController = new AdminController();

$requestUri = $_SERVER['REQUEST_URI'];

if ($requestUri === '/') {
    require '../src/views/landing.php';
} elseif ($requestUri === '/login') {
    $authController->login();
} elseif ($requestUri === '/register') {
    $authController->register();
} elseif ($requestUri === '/user_account') {
    $userController->showAccount();
} elseif ($requestUri === '/admin_panel') {
    $adminController->showAdminPanel();
} else {
    http_response_code(404);
    echo "404 Not Found";
}
?>