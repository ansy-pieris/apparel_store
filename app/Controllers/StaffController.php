<?php
namespace App\Controllers;
use Core\Database;
use PDO;

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../../core/Session.php';

use App\Models\Product;
use App\Models\User;
use Core\Controller;

requireRole('staff');

class StaffController extends Controller
{
    public function manageProducts()
    {
         requireRole('staff'); 
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $products = Product::getAll($search, $category);

        $this->view('staff/manage_products', [
            'products' => $products,
            'search'   => $search,
            'category' => $category,
        ]);
    }

public function showProfile() {

     requireRole('staff'); 
    if (session_status() === PHP_SESSION_NONE) session_start();
    $userId = $_SESSION['user_id'] ?? null;

    $db = (new \Core\Database())->getConnection(); //  Instantiate your DB
    $userModel = new \App\Models\User($db);        // Pass DB to User constructor
    $user = $userModel->getUserById($userId);

    $this->view('staff/profile', ['user' => $user]);
}


public function updateProfile()
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    
    $db = new Database();
    $conn = $db->getConnection();

    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        header('Location: /login');
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    // Validate required fields
    if (empty($name) || empty($email)) {
        $_SESSION['error'] = 'Name and email are required.';
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid email format.';
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, address = ?, city = ?, postal_code = ? WHERE user_id = ?");
    $success = $stmt->execute([
        $name,
        $email,
        $_POST['phone'] ?? '',
        $_POST['address'] ?? '',
        $_POST['city'] ?? '',
        $_POST['postal_code'] ?? '',
        $userId
    ]);
    
    if ($success) {
        // Update session data
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['success'] = 'Profile updated successfully.';
    } else {
        $_SESSION['error'] = 'Failed to update profile.';
    }

    header('Location: ' . $_SERVER['HTTP_REFERER'] . '?updated=1');
    exit;
}

    public function updatePassword()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            $_SESSION['error'] = 'Please log in first.';
            header("Location: /login");
            exit;
        }

        $currentPassword = trim($_POST['current_password'] ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirmPassword = trim($_POST['confirm_password'] ?? '');
        
        $redirect = $_SERVER['HTTP_REFERER'] ?? '/s-profile';

        // Validate all fields are provided
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['error'] = "All password fields are required.";
            header("Location: {$redirect}");
            exit;
        }

        // Check if new passwords match
        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = "New passwords do not match.";
            header("Location: {$redirect}");
            exit;
        }
        
        // Password strength validation
        if (strlen($newPassword) < 6) {
            $_SESSION['error'] = "New password must be at least 6 characters long.";
            header("Location: {$redirect}");
            exit;
        }

        $db = (new Database())->getConnection();

        // Get current password hash
        $stmt = $db->prepare("SELECT password FROM users WHERE user_id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user) {
            $_SESSION['error'] = "User not found.";
            header("Location: {$redirect}");
            exit;
        }

        // Verify current password
        if (!password_verify($currentPassword, $user['password'])) {
            $_SESSION['error'] = "Current password is incorrect.";
            header("Location: {$redirect}");
            exit;
        }

        // Update password using User model
        $userModel = new \App\Models\User($db);
        $success = $userModel->updatePassword($userId, $newPassword);

        if ($success) {
            $_SESSION['success'] = "Password updated successfully.";
        } else {
            $_SESSION['error'] = "Failed to update password. Please try again.";
        }
        
        header("Location: {$redirect}");
        exit;
    }

}

