<?php
namespace App\Models;

use PDO;
class User {
    private $db;
    private $table = 'users';

    public $user_id;
    public $name;
    public $email;
    public $password;  // hashed password
    public $role;

    public function updatePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE user_id = :id");
        $stmt->bindValue(':password', $hashedPassword);
        $stmt->bindValue(':id', $userId);
        return $stmt->execute();
    }

    // Add email exists check method with optional user ID exclusion
    public function emailExists($email, $excludeUserId = null) {
        $email = strtolower(trim($email)); // Normalize email
        $sql = "SELECT user_id FROM {$this->table} WHERE LOWER(email) = :email";
        $params = ['email' => $email];
        
        if ($excludeUserId) {
            $sql .= " AND user_id != :exclude_id";
            $params['exclude_id'] = $excludeUserId;
        }
        
        $sql .= " LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }

    public function __construct($db) {
        $this->db = $db;
    }

    public function findByEmail($email) {
        $email = strtolower(trim($email)); // Normalize email for consistent comparison
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE LOWER(email) = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $this->user_id = $user['user_id'];
            $this->name = $user['name'];
            $this->email = $user['email'];
            $this->password = $user['password'];
            $this->role = $user['role'];
            return true;  // Return array for session storage or other use
        }

        return false;
    }

    public function verifyPassword($password) {
        return password_verify($password, $this->password);
    }

    public function isEmailExists($email) {
        $stmt = $this->db->prepare("SELECT user_id FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() !== false;
    }

 public function register($name, $email, $password) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT); // ✅ This is critical
    $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, 'customer')");
    return $stmt->execute([
        'name' => $name,
        'email' => $email,
        'password' => $hashedPassword
    ]);
}

public function getUserById($id) {
    $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}



    // New method: Create admin or staff user
    public function createUser($name, $email, $password, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, email, password, role) VALUES (:name, :email, :password, :role)");
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'role' => $role
        ]);
    }

    // New method: Get all admin and staff users
    public function getAdminsAndStaff() {
        $stmt = $this->db->prepare("SELECT user_id, name, email, role FROM {$this->table} WHERE role IN ('admin', 'staff') ORDER BY role, name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateCustomerProfile($id, $data) {
        $sql = "UPDATE users SET name = :name, email = :email, phone = :phone, address = :address, city = :city, postal_code = :postal_code WHERE user_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':name', $data['name']);
        $stmt->bindValue(':email', $data['email']);
        $stmt->bindValue(':phone', $data['phone']);
        $stmt->bindValue(':address', $data['address']);
        $stmt->bindValue(':city', $data['city']);
        $stmt->bindValue(':postal_code', $data['postal_code']);
        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }

    // Admin-only password reset (no current password required)
    public function adminResetPassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE user_id = :id");
        $stmt->bindValue(':password', $hashedPassword);
        $stmt->bindValue(':id', $userId);
        return $stmt->execute();
    }

public function countByRole($role)
{
    $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE type = ?");
    $stmt->execute([$role]);
    return $stmt->fetchColumn();
}


public function countAll()
{
    $stmt = $this->db->query("SELECT COUNT(*) FROM products");
    return $stmt->fetchColumn();
}


}
?>
