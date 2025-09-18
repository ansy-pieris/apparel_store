<?php
namespace App\Controllers;
use Core\Controller; 
use Core\Database;
use App\Models\Order;

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../../core/Session.php';


class AdminOrderController extends Controller
{
    public function manageOrders()
    {
         requireRole('admin'); 

        $db = (new Database())->getConnection();
        $stmt = $db->query("SELECT o.order_id, o.created_at, o.status, u.name AS user_name FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY o.created_at DESC");
        $orders = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/manage_orders', ['orders' => $orders]);
    }

    public function bulkUpdateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderIds = $_POST['order_ids'] ?? [];
            $newStatus = $_POST['new_status'] ?? '';

            if (!empty($orderIds) && in_array($newStatus, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
                $db = (new Database())->getConnection();
                $inQuery = implode(',', array_fill(0, count($orderIds), '?'));

                $stmt = $db->prepare("UPDATE orders SET status = ? WHERE order_id IN ($inQuery)");
                $stmt->execute(array_merge([$newStatus], $orderIds));
            }

            header("Location: /a-orders");
            exit;
        }
    }
}