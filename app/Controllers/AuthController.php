<?php
use App\Models\User;

require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../Models/User.php';

use Core\Database;

// ✅ Enable errors temporarily
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ✅ Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Debug logging
    error_log("Login attempt for email: " . $email);

    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);

    if ($user->findByEmail($email)) {
        error_log("User found with email: " . $email . ", user_id: " . $user->user_id);
        
        if ($user->verifyPassword($password)) {
            error_log("Password verified successfully for user: " . $user->user_id);
            
            // ✅ Login success
            $_SESSION['user_id'] = $user->user_id;
            $_SESSION['user_email'] = $user->email;
            $_SESSION['user_name'] = $user->name;
            $_SESSION['role'] = $user->role; // ✅ Corrected: use 'role'

            error_log("Session data set - user_id: " . $_SESSION['user_id'] . ", role: " . $_SESSION['role']);

            // ✅ Redirect based on user role
            switch ($user->role) {
                case 'admin':
                    header('Location: /apparel_store/public/a-dashboard');
                    break;
                case 'staff':
                    header('Location: /apparel_store/public/s-dashboard');
                    break;
                default:
                    header('Location: /apparel_store/public/home');
            }
            exit;
        } else {
            error_log("Password verification failed for user: " . $user->user_id);
            $_SESSION['error'] = 'Incorrect password.';
            header('Location: /apparel_store/public/login');
            exit;
        }
    } else {
        error_log("User not found with email: " . $email);
        $_SESSION['error'] = 'Email is not registered.';
        header('Location: /apparel_store/public/login');
        exit;
    }
} else {
    header('Location: /apparel_store/public/login');
    exit;
}
