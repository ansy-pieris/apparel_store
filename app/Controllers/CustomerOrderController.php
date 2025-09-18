<?php
namespace App\Controllers;

require_once __DIR__ . '/../../core/Database.php';

use Core\Database;

class CustomerOrderController
{
    public function showCustomerOrders()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            header("Location: /apparel_store/public/login");
            exit;
        }

        $db = (new Database())->getConnection();

        $stmt = $db->prepare("
            SELECT o.order_id, o.created_at, o.status, u.name AS user_name
            FROM orders o
            JOIN users u ON o.user_id = u.user_id
            WHERE o.user_id = ?
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../Views/customer/order_tracking.php';
    }
}
