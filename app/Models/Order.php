<?php

namespace App\Models;

class Order
{
    private $db;

    public function __construct($db) 
    {
        $this->db = $db;
    }

    public function getAllOrders()
    {
        $stmt = $this->db->query("
            SELECT o.*, u.name AS user_name
            FROM orders o
            JOIN users u ON o.user_id = u.user_id
            ORDER BY o.created_at DESC
        ");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
