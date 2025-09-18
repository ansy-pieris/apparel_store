<?php

namespace App\Controllers;

require_once __DIR__ . '/../../core/Session.php';  // ✅ Required for `requireRole()`

use Core\Database;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController
{
    public function staffDashboard()
    {
        requireRole('staff');  // ✅ Restrict access to staff only

        $db = (new Database())->getConnection();

        $totalCustomers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
        $totalProducts = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();

        $this->view('staff/dashboard', [
            'totalCustomers' => $totalCustomers,
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders
        ]);
    }

    private function view($path, $data = [])
    {
        extract($data);
        require_once __DIR__ . '/../Views/' . $path . '.php';
    }
}
