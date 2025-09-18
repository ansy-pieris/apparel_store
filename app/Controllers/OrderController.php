<?php
namespace App\Controllers;

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../../core/Session.php';


use Core\Controller;
use Core\Database;
use App\Models\Order;

class OrderController extends Controller
{
    public function manageOrders()
    {
         requireRole('staff'); 
        $db = (new Database())->getConnection();
        $stmt = $db->query("SELECT o.order_id, o.created_at, o.status, u.name AS user_name 
                            FROM orders o 
                            JOIN users u ON o.user_id = u.user_id 
                            ORDER BY o.created_at DESC");
        $orders = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $this->view('staff/manage_orders', ['orders' => $orders]);
    }

    public function updateStatus()
    {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true);
        $orderId = $data['order_id'] ?? null;
        $newStatus = $data['status'] ?? null;

        if (!$orderId || !$newStatus) {
            echo json_encode(['success' => false, 'message' => 'Missing order ID or status']);
            exit;
        }

        $db = (new Database())->getConnection();
        $stmt = $db->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->execute([$newStatus, $orderId]);

        echo json_encode(['success' => true]);
        exit;
    }

    public function getOrderDetails()
{
    $orderId = $_GET['order_id'] ?? null;
    if (!$orderId) {
        echo json_encode(['error' => 'Missing order ID']);
        exit;
    }

    $db = (new Database())->getConnection();

    // Use LEFT JOIN to avoid breaking when shipping data is missing
    $stmt = $db->prepare("
        SELECT o.*, u.name AS customer_name, u.email, sa.phone, sa.address, sa.city, sa.postal_code
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        LEFT JOIN shipping_addresses sa ON sa.user_id = u.user_id
        WHERE o.order_id = ?
    ");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(\PDO::FETCH_ASSOC);

    if (!$order) {
        echo json_encode(['error' => 'Order not found']);
        exit;
    }

    $stmtItems = $db->prepare("
        SELECT oi.quantity, oi.price, p.name
        FROM order_items oi
        JOIN products p ON p.product_id = oi.product_id
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$orderId]);
    $items = $stmtItems->fetchAll(\PDO::FETCH_ASSOC);

    echo json_encode([
        'order' => $order,
        'items' => $items
    ]);
    exit;
}


    public function bulkUpdateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $orderModel = new Order($db);

            $orderIds = $_POST['order_ids'] ?? [];
            $newStatus = $_POST['status'] ?? '';

            if (!empty($orderIds) && in_array($newStatus, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
                foreach ($orderIds as $id) {
                    $orderModel->updateStatus($id, $newStatus);
                }
            }

            header('Location: /apparel_store/public/s-orders');
            exit;
        }
    }

    public function showAllOrders()
    {
        $orderModel = new Order();
        $orders = $orderModel->getAllWithCustomer();
        require_once __DIR__ . '/../Views/staff/manage_orders.php';
    }
}
