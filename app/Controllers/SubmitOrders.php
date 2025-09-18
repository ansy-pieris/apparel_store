<?php

require_once __DIR__ . '/../../core/Database.php';

if (session_status() === PHP_SESSION_NONE) session_start();

use Core\Database;

$db = (new Database())->getConnection();

$userId = $_SESSION['user_id'] ?? null;
$cart = $_SESSION['cart'] ?? [];

if (!$userId || empty($cart)) {
    $_SESSION['error'] = "Cart is empty or user not logged in.";
    header("Location: /apparel_store/public/checkout");
    exit;
}

// Sanitize inputs
$recipient = $_POST['recipient_name'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$postalCode = $_POST['postal_code'] ?? '';
$paymentMethod = $_POST['payment_method'] ?? 'cod';

// Insert into shipping_addresses
$insertAddress = $db->prepare("INSERT INTO shipping_addresses (user_id, recipient_name, phone, address, city, postal_code) VALUES (?, ?, ?, ?, ?, ?)");
$insertAddress->execute([$userId, $recipient, $phone, $address, $city, $postalCode]);

// Calculate total price
$totalPrice = array_sum(array_map(fn($item) => $item['total'], $cart));

// Insert into orders
$insertOrder = $db->prepare("INSERT INTO orders (user_id, total_price, product_image) VALUES (?, ?, ?)");
$insertOrder->execute([
    $userId,
    $totalPrice,
    $cart[array_key_first($cart)]['image'] // first product image
]);
$orderId = $db->lastInsertId();

// Insert each item into order_items
$insertItem = $db->prepare("INSERT INTO order_items (order_id, product_id, product_image, quantity, price) VALUES (?, ?, ?, ?, ?)");
foreach ($cart as $item) {
    $insertItem->execute([
        $orderId,
        $item['product_id'],
        $item['image'],
        $item['quantity'],
        $item['price']
    ]);

    // Deduct stock from products table
    $updateStock = $db->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
    $updateStock->execute([$item['quantity'], $item['product_id']]);
}

// Clear session cart
unset($_SESSION['cart']);
$_SESSION['order_success'] = true;

// Redirect back to checkout for thank-you message
header("Location: /apparel_store/public/checkout");
exit;
