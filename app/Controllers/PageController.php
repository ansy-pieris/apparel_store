<?php
namespace App\Controllers;

require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../../core/Database.php';

use App\Models\Product;

class PageController {

    public function showCategoryPage($categoryName, $viewName) {
        $db = (new \Core\Database())->getConnection();
        $productModel = new Product($db);
        $products = $productModel->getProductsByCategoryName($categoryName);
        require __DIR__ . "/../Views/customer/{$viewName}.php";
    }

    public function showProductDetails($productId) {
        $db = (new \Core\Database())->getConnection();
        $productModel = new Product($db);
        $product = $productModel->getProductById($productId);

        if (!$product) {
            http_response_code(404);
            echo "Product not found.";
            exit;
        }

        require __DIR__ . '/../Views/customer/product_details.php';
    }

}
