<?php

namespace App\Controllers;

require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../../core/Database.php';

use App\Models\Product;
use Core\Database;

class CartController
{
    public function addToCart()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userId = $_SESSION['user_id'] ?? null;
        $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
        $quantity  = isset($_POST['quantity']) ? max(1, (int) $_POST['quantity']) : 1;
        $price     = isset($_POST['price']) ? (float) $_POST['price'] : 0;

        if (!$productId || !$price) {
            $_SESSION['error'] = "Invalid product data.";
            header("Location: /apparel_store/public/cart");
            exit;
        }

        $db = (new Database())->getConnection();
        $productModel = new Product($db);
        $product = $productModel->getProductById($productId);

        if (!$product) {
            $_SESSION['error'] = "Product not found.";
            header("Location: /apparel_store/public/cart");
            exit;
        }

        if ($product['stock'] < $quantity) {
            $_SESSION['error'] = "Only {$product['stock']} left in stock.";
            header("Location: /apparel_store/public/product_details?product_id=" . $productId);
            exit;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
            $_SESSION['cart'][$productId]['total'] = $_SESSION['cart'][$productId]['quantity'] * $price;
        } else {
            $_SESSION['cart'][$productId] = [
                'product_id' => $productId,
                'name'       => $product['name'],
                'image'      => $product['image'],
                'price'      => $price,
                'quantity'   => $quantity,
                'total'      => $price * $quantity,
            ];
        }

        if ($userId) {
            $total = $price * $quantity;
            $stmt = $db->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);

            if ($stmt->fetch()) {
                $update = $db->prepare("
                    UPDATE cart 
                    SET quantity = quantity + ?, 
                        total_price = total_price + ? 
                    WHERE user_id = ? AND product_id = ?
                ");
                $update->execute([$quantity, $total, $userId, $productId]);
            } else {
                $insert = $db->prepare("
                    INSERT INTO cart (user_id, product_id, product_image, quantity, total_price) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $insert->execute([$userId, $productId, $product['image'], $quantity, $total]);
            }
        }

        $_SESSION['success'] = "Product added to cart.";
        header("Location: /apparel_store/public/cart");
        exit;
    }

    public function updateCart()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userId = $_SESSION['user_id'] ?? null;
        $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
        $newQty = max(1, (int) ($_POST['quantity'] ?? 1));

        if (!isset($_SESSION['cart'][$productId])) {
            $_SESSION['error'] = "Item not found in cart.";
            header('Location: /apparel_store/public/cart');
            exit;
        }

        $price = $_SESSION['cart'][$productId]['price'];
        $_SESSION['cart'][$productId]['quantity'] = $newQty;
        $_SESSION['cart'][$productId]['total'] = $newQty * $price;

        if ($userId) {
            $db = (new Database())->getConnection();
            $stmt = $db->prepare("UPDATE cart SET quantity = ?, total_price = ? WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$newQty, $newQty * $price, $userId, $productId]);
        }

        $_SESSION['success'] = "Cart updated.";
        header('Location: /apparel_store/public/cart');
        exit;
    }
}
