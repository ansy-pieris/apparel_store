<?php

namespace App\Controllers;
use Core\Controller;
use Core\Database;
use App\Models\Product;
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/Product.php';

// use App\Models\Product;

class ProductController extends Controller
{
    // List products (standard or partial for AJAX table reload)
    public function manageProducts()
    {
         requireRole('staff'); 
        $productModel = new Product();
        $products = $productModel->getAll($_GET['search'] ?? '', $_GET['category'] ?? '');

        // AJAX partial table reload
        if (isset($_GET['partial']) && $_GET['partial'] == '1') {
            ob_start();
            include __DIR__ . '/../Views/staff/partials/products_table_body.php';
            echo ob_get_clean();
            exit;
        }

        // Standard full view
        $this->view('staff/manage_products', ['products' => $products]);
    }

    // AJAX Product add
    public function addProduct()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productModel = new Product();

            $data = [
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'price' => trim($_POST['price']),
                'stock' => trim($_POST['stock']),
                'category_id' => $_POST['category_id'],
                'added_by' => $_SESSION['user_id'] ?? null,
                'image' => null,
            ];

            if (!empty($_FILES['image']['name'])) {
                $uploadDir = __DIR__ . '/../../public/uploads/';
                $fileTmpPath = $_FILES['image']['tmp_name'];
                $fileName = basename($_FILES['image']['name']);
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

                if (in_array($fileExt, $allowedTypes)) {
                    $newFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '', pathinfo($fileName, PATHINFO_FILENAME)) . '.' . $fileExt;
                    $destPath = $uploadDir . $newFileName;

                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        $data['image'] = $newFileName;
                    } else {
                        return $this->ajaxResponse(['error' => '❌ Failed to upload image. Please try again.']);
                    }
                } else {
                    return $this->ajaxResponse(['error' => '❌ Unsupported image format.']);
                }
            }

            $result = $productModel->createProduct($data);

            if ($result) {
                return $this->ajaxResponse(['success' => '✅ Product added successfully!']);
            } else {
                return $this->ajaxResponse(['error' => '❌ Failed to add product. Please check your data and try again.']);
            }
        }
    }

    // Helper for AJAX JSON response
    private function ajaxResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

 public function updateProduct()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $productModel = new Product();

        // Get existing product to delete old image later if replaced
        $existingProduct = $productModel->getProductById($_POST['product_id']);

        $data = [
            'product_id' => $_POST['product_id'],
            'name' => trim($_POST['name']),
            'description' => trim($_POST['description']),
            'price' => trim($_POST['price']),
            'stock' => trim($_POST['stock']),
            'category_id' => $_POST['category_id'],
            'image' => $existingProduct['image'], // default to current image
        ];

        if (!empty($_FILES['image']['name'])) {
            $uploadDir = __DIR__ . '/../../public/uploads/';
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = basename($_FILES['image']['name']);
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExt, $allowedTypes)) {
                $newFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '', pathinfo($fileName, PATHINFO_FILENAME)) . '.' . $fileExt;
                $destPath = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    // Optional: delete the old image if it exists and is not default
                    if (!empty($existingProduct['image']) && file_exists($uploadDir . $existingProduct['image'])) {
                        unlink($uploadDir . $existingProduct['image']);
                    }

                    $data['image'] = $newFileName;
                } else {
                    return $this->ajaxResponse(['error' => '❌ Failed to upload image. Please try again.']);
                }
            } else {
                return $this->ajaxResponse(['error' => '❌ Unsupported image format.']);
            }
        }

        $updated = $productModel->updateProduct($data);

        if (
            isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            if ($updated) {
                return $this->ajaxResponse(['success' => '✅ Product updated successfully!']);
            } else {
                return $this->ajaxResponse(['error' => '❌ Failed to update product.']);
            }
        }

        header("Location: /s-products?updated=1");
        exit;
    }
}


    public function deleteProduct()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productModel = new Product();
            $product_id = $_POST['product_id'] ?? null;

            if ($product_id) {
                $productModel->deleteProduct($product_id);

                if (
                    isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
                ) {
                    return $this->ajaxResponse(['success' => 'Product deleted successfully!']);
                }

                header("Location: /s-products?deleted=1");
            } else {
                if (
                    isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
                ) {
                    return $this->ajaxResponse(['error' => 'Missing product ID.']);
                }

                header("Location: /s-products?error=missing_id");
            }
            exit;
        }
    }


    // These methods are for displaying products by category (for frontend, not admin)
    public function men()
    {
        $productModel = new Product();
        $products = $productModel->getProductsByCategoryId(1); // Assuming 'Men' has category_id = 1
        
        $this->view('customer/men', [
            'products' => $products,
            'pageTitle' => "MEN'S WARDROBE"
        ]);
    }

    public function women()
    {
        $productModel = new Product();
        $products = $productModel->getProductsByCategoryId(2); // Assuming 'Women' has category_id = 2
        
        $this->view('customer/men', [
            'products' => $products,
            'pageTitle' => "WOMEN'S COLLECTION"
        ]);
    }

    public function footwear()
    {
        $productModel = new Product();
        $products = $productModel->getProductsByCategoryId(3); // Assuming 'Footwear' has category_id = 3
        
        $this->view('customer/men', [
            'products' => $products,
            'pageTitle' => "FOOTWEAR COLLECTION"
        ]);
    }


    public function accessories() {
        $productModel = new Product();
        $products = $productModel->getProductsByCategoryId(3); // Accessories only!
        $this->view('customer/accessories', [
            'products' => $products,
            'pageTitle' => "ACCESSORIES"
        ]);
    }

}
