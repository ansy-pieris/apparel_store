<?php
namespace App\Models;

require_once __DIR__ . '/../../core/Model.php';
require_once __DIR__ . '/../../core/Database.php';

use Core\Model;
use Core\Database;
use PDO;

class Product extends Model
{
    // Fetch all products (optionally filter by search/category)
    public static function getAll($search = '', $category = '')
    {
        $db = new Database();
        $conn = $db->getConnection();

        $sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id WHERE 1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND p.name LIKE ?";
            $params[] = "%$search%";
        }
        if (!empty($category)) {
            $sql .= " AND p.category_id = ?";
            $params[] = $category;
        }
        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get products by category
    public function getProductsByCategoryId($categoryId) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Create a new product
    public function createProduct($data)
    {
        $db = new Database();
        $conn = $db->getConnection();

        $sql = "INSERT INTO products (name, description, price, stock, image, category_id, added_by) 
                VALUES (:name, :description, :price, :stock, :image, :category_id, :added_by)";
        $stmt = $conn->prepare($sql);
        $result = $stmt->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $data['image'] ?? null,
            'category_id' => $data['category_id'],
            'added_by' => $data['added_by'],
        ]);
        return $result;
    }

    // Update a product
    public function updateProduct($data)
    {
        $db = new Database();
        $conn = $db->getConnection();

        $imageSql = '';
        $params = [
            'id' => $data['product_id'],
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'category_id' => $data['category_id'],
        ];

        if (!empty($data['image'])) {
            $imageSql = ", image = :image";
            $params['image'] = $data['image'];
        }

        $sql = "UPDATE products SET 
                name = :name, 
                description = :description,
                price = :price, 
                stock = :stock,
                category_id = :category_id
                $imageSql
                WHERE product_id = :id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute($params);
    }

    // Delete a product
    public function deleteProduct($id)
    {
        $db = new Database();
        $conn = $db->getConnection();

        $sql = "DELETE FROM products WHERE product_id = :id";
        $stmt = $conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    // Get total products count
    public function getTotalProducts()
    {
        $db = new Database();
        $conn = $db->getConnection();

        $stmt = $conn->query("SELECT COUNT(*) as count FROM products");
        return $stmt->fetch()['count'];
    }

    // Get product by ID
    public function getProductById($product_id)
    {
        $db = new Database();
        $conn = $db->getConnection();

        $query = "SELECT p.*, c.name as category_name 
                  FROM products p
                  JOIN categories c ON p.category_id = c.category_id
                  WHERE p.product_id = :product_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // cards display

    // Get products by category name
public function getProductsByCategoryName($categoryName)
{
    $stmt = $this->db->prepare("
        SELECT p.*, c.name AS category_name 
        FROM products p 
        INNER JOIN categories c ON p.category_id = c.category_id 
        WHERE c.name = :category
        ORDER BY p.created_at DESC
    ");
    $stmt->execute(['category' => $categoryName]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
