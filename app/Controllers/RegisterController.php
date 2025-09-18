<?php
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../Models/User.php'; // ✅ Correct case

use Core\Database;
use App\Models\User; // ✅ Add this

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header('Location: /apparel_store/public/register');
        exit;
    }

    $database = new Database();
    $db = $database->getConnection();
    $userModel = new User($db);

    if ($userModel->isEmailExists($email)) {
        $_SESSION['error'] = "Email is already registered.";
        header('Location: /apparel_store/public/register');
        exit;
    }

    $registered = $userModel->register($name, $email, $password);

    if ($registered) {
        $userModel->findByEmail($email);

        $_SESSION['user_id'] = $userModel->user_id;
        $_SESSION['user_name'] = $userModel->name;
        $_SESSION['user_email'] = $userModel->email;
        $_SESSION['user_role'] = $userModel->role;

        $_SESSION['success'] = "Welcome to ARES, {$userModel->name}!";
        header('Location: /apparel_store/public/home');
        exit;
    } else {
        $_SESSION['error'] = "Registration failed. Please try again.";
        header('Location: /apparel_store/public/register');
        exit;
    }
} else {
    header('Location: /apparel_store/public/register');
    exit;
}
