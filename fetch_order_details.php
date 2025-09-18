<?php
header('Content-Type: application/json');

// Database connection settings
$host = 'localhost';        // your DB host
$dbname = 'your_db_name';   // your DB name
$user = 'your_db_user';     // your DB user
$pass = 'your_db_pass';     // your DB password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    // Create PDO instance
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Connection failed: ' . $e->getMessage()]);
    exit;
}

// Check if order_id is set
if (!isset($_GET['order_id'])) {
    echo json_encode(['error' => 'Order ID required']);
    exit;
}

$orderId = intval($_GET['order_id']);

try {
    // Fetch order info with customer name
    $stmt = $pdo->prepare("
        SELECT orders.id AS order_id, users.name AS customer_name, orders.order_date, orders.status
        FROM orders
        JOIN users ON orders.user_id = users.id
        WHERE orders.id = ?
        LIMIT 1
    ");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(['error' => 'Order not found']);
        exit;
    }

    // Fetch ordered items for this order
    $stmtItems = $pdo->prepare("
        SELECT products.name AS product_name, order_items.quantity, order_items.price
        FROM order_items
        JOIN products ON order_items.product_id = products.id
        WHERE order_items.order_id = ?
    ");
    $stmtItems->execute([$orderId]);
    $items = $stmtItems->fetchAll();

    // Return JSON: order details + items array
    echo json_encode([
        'order_id' => $order['order_id'],
        'customer_name' => $order['customer_name'],
        'order_date' => $order['order_date'],
        'status' => $order['status'],
        'items' => $items
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
