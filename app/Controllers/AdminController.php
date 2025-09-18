<?php

namespace App\Controllers;
require_once __DIR__ . '/../../core/Session.php';

use Core\Database;

class AdminController
{
    public function storeUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];

            $db = (new Database())->getConnection();

            $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $password, $role]);

           header('Location: ' . $_SERVER['HTTP_REFERER'] . '?updated=1');
        exit;
        }
    }

    public function manageStaff()
    {
         requireRole('admin'); 
        
        $db = (new Database())->getConnection();
        $stmt = $db->query("SELECT * FROM users WHERE role IN ('admin', 'staff')");
        $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/manage_staff', ['users' => $users]);
    }

    private function view($path, $data = [])
    {
        extract($data);
        require_once __DIR__ . '/../Views/' . $path . '.php';
    }

    public function adminDashboard()
    {

         requireRole('admin'); 
        $db = (new \Core\Database())->getConnection();

        $totalCustomers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
        $totalStaff = $db->query("SELECT COUNT(*) FROM users WHERE role = 'staff'")->fetchColumn();
        $totalProducts = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();

        $this->view('admin/dashboard', [
            'totalCustomers' => $totalCustomers,
            'totalStaff' => $totalStaff,
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
        ]);
    }

    public function showProfile()
    {
         requireRole('admin'); 
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $db = (new \Core\Database())->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        $this->view('admin/profile', ['user' => $user]);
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
        
        $redirect = $_SERVER['HTTP_REFERER'] ?? '/a-profile';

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
        require_once __DIR__ . '/../Models/User.php';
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

    // ➕ NEW: Edit user (form)
   public function editUser($userId)
{
    $db = (new \Core\Database())->getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(\PDO::FETCH_ASSOC);

    if (!$user) {
        header("Location: /apparel_store/public/manage-staff");
        exit;
    }

    $this->view('admin/edit_staff', ['user' => $user]);
}

    // ➕ NEW: Update user
    public function updateUser($userId)
    {
        $db = (new Database())->getConnection();

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $role = $_POST['role'];

        $stmt = $db->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE user_id = ?");
        $stmt->execute([$name, $email, $role, $userId]);

       header('Location: ' . $_SERVER['HTTP_REFERER'] . '?updated=1');
        exit;
    }

    // ➕ NEW: Delete user
   public function deleteUser($userId)
{
    $db = (new \Core\Database())->getConnection();
    $stmt = $db->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);

    header("Location: /manage-staff");
    exit;
}

    // ➕ NEW: Reset user password (Admin only)
    public function resetUserPassword($userId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Ensure only admin can reset passwords
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            header('Location: /apparel_store/public/manage-staff');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newPassword = trim($_POST['new_password'] ?? '');
            $confirmPassword = trim($_POST['confirm_password'] ?? '');

            // Validate passwords
            if (empty($newPassword) || empty($confirmPassword)) {
                $_SESSION['error'] = 'Both password fields are required.';
                header('Location: /apparel_store/public/manage-staff');
                exit;
            }

            if ($newPassword !== $confirmPassword) {
                $_SESSION['error'] = 'Passwords do not match.';
                header('Location: /apparel_store/public/manage-staff');
                exit;
            }

            if (strlen($newPassword) < 6) {
                $_SESSION['error'] = 'Password must be at least 6 characters long.';
                header('Location: /apparel_store/public/manage-staff');
                exit;
            }

            // Get user info for success message
            $db = (new \Core\Database())->getConnection();
            $stmt = $db->prepare("SELECT name, email, role FROM users WHERE user_id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$user) {
                $_SESSION['error'] = 'User not found.';
                header('Location: /apparel_store/public/manage-staff');
                exit;
            }

            // Prevent resetting customer passwords (optional security measure)
            if ($user['role'] === 'customer') {
                $_SESSION['error'] = 'Cannot reset customer passwords from admin panel.';
                header('Location: /apparel_store/public/manage-staff');
                exit;
            }

            // Reset password using User model
            require_once __DIR__ . '/../Models/User.php';
            $userModel = new \App\Models\User($db);
            $success = $userModel->adminResetPassword($userId, $newPassword);

            if ($success) {
                $_SESSION['success'] = "Password reset successfully for {$user['name']} ({$user['email']}).";
            } else {
                $_SESSION['error'] = 'Failed to reset password. Please try again.';
            }
        }

        header('Location: /apparel_store/public/manage-staff');
        exit;
    }

    // ➕ NEW: Show reset password form
    public function showResetPasswordForm($userId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Ensure only admin can access this
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            $_SESSION['error'] = 'Access denied. Admin privileges required.';
            header('Location: /apparel_store/public/manage-staff');
            exit;
        }

        $db = (new \Core\Database())->getConnection();
        $stmt = $db->prepare("SELECT user_id, name, email, role FROM users WHERE user_id = ? AND role IN ('admin', 'staff')");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /apparel_store/public/manage-staff');
            exit;
        }

        $this->view('admin/reset_password', ['user' => $user]);
    }

}
