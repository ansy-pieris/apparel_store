<?php
// Debug script to test password functionality
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/app/Models/User.php';

use Core\Database;
use App\Models\User;

session_start();

$database = new Database();
$db = $database->getConnection();
$userModel = new User($db);

// Test parameters - replace with your actual values
$testEmail = ""; // Put your email here
$testUserId = ""; // Put your user ID here if you know it

echo "<h2>Password Update Debug Tool</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    
    echo "<h3>Step 1: Finding user by email</h3>";
    
    if ($userModel->findByEmail($email)) {
        echo "✅ User found with email: " . htmlspecialchars($email) . "<br>";
        echo "User ID: " . $userModel->user_id . "<br>";
        echo "Name: " . htmlspecialchars($userModel->name) . "<br>";
        echo "Role: " . htmlspecialchars($userModel->role) . "<br>";
        
        echo "<h3>Step 2: Verifying current password</h3>";
        if ($userModel->verifyPassword($currentPassword)) {
            echo "✅ Current password is correct<br>";
            
            if (!empty($newPassword)) {
                echo "<h3>Step 3: Updating password</h3>";
                $success = $userModel->updatePassword($userModel->user_id, $newPassword);
                if ($success) {
                    echo "✅ Password updated successfully in database<br>";
                    
                    echo "<h3>Step 4: Testing new password</h3>";
                    // Create a fresh User object to test the new password
                    $testUser = new User($db);
                    if ($testUser->findByEmail($email)) {
                        if ($testUser->verifyPassword($newPassword)) {
                            echo "✅ New password works correctly!<br>";
                        } else {
                            echo "❌ New password does NOT work<br>";
                            echo "Hash in DB: " . htmlspecialchars($testUser->password) . "<br>";
                        }
                    }
                } else {
                    echo "❌ Failed to update password<br>";
                }
            }
        } else {
            echo "❌ Current password is incorrect<br>";
            echo "Stored hash: " . htmlspecialchars($userModel->password) . "<br>";
        }
    } else {
        echo "❌ User NOT found with email: " . htmlspecialchars($email) . "<br>";
        
        // Let's check what emails exist
        $stmt = $db->prepare("SELECT email FROM users LIMIT 10");
        $stmt->execute();
        $emails = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "Available emails in database:<br>";
        foreach ($emails as $existingEmail) {
            echo "- " . htmlspecialchars($existingEmail) . "<br>";
        }
    }
}
?>

<form method="POST">
    <h3>Test Password Update</h3>
    <p>
        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
    </p>
    <p>
        <label>Current Password:</label><br>
        <input type="password" name="current_password" required>
    </p>
    <p>
        <label>New Password:</label><br>
        <input type="password" name="new_password">
    </p>
    <p>
        <button type="submit">Test Password Update</button>
    </p>
</form>

<h3>Current Session Data:</h3>
<pre><?php print_r($_SESSION); ?></pre>