<?php
namespace Core;

use PDO;
use PDOException;

class Model
{
    protected $db;

    public function __construct()
    {
        try {
            $this->db = Database::getInstance(); // Assumes Database returns PDO
        } catch (PDOException $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
}
