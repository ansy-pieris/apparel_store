<?php
namespace App\Controllers;

require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../../core/Database.php';

class CheckoutController
{
  public function submitOrder()
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    $userId = $_SESSION['user_id'] ?? null;

    if (!$userId) {
        header('Location: /apparel_store/public/login');
        exit;
    }

    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) {
        $_SESSION['error'] = "Your cart is empty.";
        header('Location: /apparel_store/public/cart');
        exit;
    }

    $recipientName = $_POST['recipient_name'] ?? '';
    $phone         = $_POST['phone'] ?? '';
    $address       = $_POST['address'] ?? '';
    $city          = $_POST['city'] ?? '';
    $postalCode    = $_POST['postal_code'] ?? '';

    $db = (new \Core\Database())->getConnection();

    // ✅ Insert shipping address
    $stmt = $db->prepare("INSERT INTO shipping_addresses (user_id, recipient_name, phone, address, city, postal_code, is_default) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $recipientName, $phone, $address, $city, $postalCode, true]);

    // ✅ Calculate total cart price and get first product image
    $totalPrice = 0;
    $mainImage = '';
    foreach ($cart as $i => $item) {
        $totalPrice += $item['total'];
        if ($i === array_key_first($cart)) {
            $mainImage = $item['image'] ?? '';
        }
    }

    // ✅ Insert into `orders`
    $orderStmt = $db->prepare("INSERT INTO orders (user_id, total_price, status, product_image) VALUES (?, ?, 'pending', ?)");
    $orderStmt->execute([$userId, $totalPrice, $mainImage]);
    $orderId = $db->lastInsertId();

    // ✅ Insert each item into `order_items` + update stock
    $itemStmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_image, quantity, price) VALUES (?, ?, ?, ?, ?)");
    $stockStmt = $db->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");

    foreach ($cart as $item) {
        $itemStmt->execute([
            $orderId,
            $item['product_id'],
            $item['image'],
            $item['quantity'],
            $item['price']
        ]);
        $stockStmt->execute([$item['quantity'], $item['product_id']]);
    }

    // ✅ Clear cart (both session and DB)
    unset($_SESSION['cart']);
    $db->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$userId]);

    // ✅ Set thank-you message
    $today = date('Y-m-d');
    $delivery = date('Y-m-d', strtotime('+4 days'));
    $_SESSION['thank_you_message'] = "✅ Thank you for your purchase, $recipientName! Your order will be delivered between $today and $delivery.";

    header('Location: /apparel_store/public/thank-you');
    exit;
}

}
