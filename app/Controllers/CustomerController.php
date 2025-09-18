<?php
namespace App\Controllers;

use Core\Controller;     // ✅ This allows access to the `view()` method
use Core\Database;
use App\Models\User;

class ProfileController extends Controller
{
    public function showProfile()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $db = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        // Ensure default empty strings to avoid null warnings in view
        $user = array_map(function ($value) {
            return $value ?? '';
        }, $user);

        $this->view('customer/profile', ['user' => $user]);
    }

    public function updateProfile()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'] ?? null;

            if (!$userId) {
                header('Location: /login');
                exit;
            }

            $db = (new Database())->getConnection();
            $userModel = new User($db);

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $city = trim($_POST['city'] ?? '');
            $postalCode = trim($_POST['postal_code'] ?? '');

            try {
                if (empty($name) || empty($email)) {
                    throw new \Exception('Name and email are required.');
                }

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new \Exception('Invalid email format.');
                }

                if (method_exists($userModel, 'emailExists') && $userModel->emailExists($email, $userId)) {
                    throw new \Exception('This email is already registered.');
                }

                $success = $userModel->updateCustomerProfile($userId, [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'city' => $city,
                    'postal_code' => $postalCode
                ]);

                if ($success) {
                    // ✅ Update session info after successful profile change
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['success'] = "Profile updated successfully.";
                } else {
                    $_SESSION['error'] = "No changes made.";
                }
            } catch (\Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }

            header('Location: ' . $_SERVER['HTTP_REFERER'] . '?updated=1');
            exit;
        }

        header('Location: /profile');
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

        $redirect = $_SERVER['HTTP_REFERER'] ?? '/profile';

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
            $_SESSION['error'] = "Password must be at least 6 characters long.";
            header("Location: {$redirect}");
            exit;
        }

        $db = (new Database())->getConnection();
        $userModel = new \App\Models\User($db);
        $user = $userModel->getUserById($userId);

        if (!$user) {
            $_SESSION['error'] = "User not found.";
            header("Location: {$redirect}");
            exit;
        }

        if (!password_verify($currentPassword, $user['password'])) {
            $_SESSION['error'] = "Current password is incorrect.";
            header("Location: {$redirect}");
            exit;
        }

        // Update password using User model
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
