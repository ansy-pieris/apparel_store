<?php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove base path prefix
$basePath = '/apparel_store/public';
$uri = str_replace($basePath, '', $uri);
if ($uri === '') $uri = '/';

// ==================
// Handle POST requests
// ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($uri === '/handle-register') {
        require 'app/Controllers/RegisterController.php';
        exit;
    }

    if ($uri === '/handle-login') {
        require 'app/Controllers/AuthController.php';
        exit;
    }

    // Admin user creation
    if ($uri === '/a-staff/create') {
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        $controller = new \App\Controllers\AdminController();
        $controller->storeUser();
        exit;
    }

    // Update user
    if (preg_match('#^/a-staff/update/(\d+)$#', $uri, $matches)) {
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        $controller = new \App\Controllers\AdminController();
        $controller->updateUser($matches[1]);
        exit;
    }

    // ✅ Moved Delete user inside POST
    if (preg_match('#^/a-staff/delete/(\d+)$#', $uri, $matches)) {
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        $controller = new \App\Controllers\AdminController();
        $controller->deleteUser($matches[1]);
        exit;
    }

    // ➕ NEW: Reset user password (POST)
    if (preg_match('#^/a-staff/reset-password/(\d+)$#', $uri, $matches)) {
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        $controller = new \App\Controllers\AdminController();
        $controller->resetUserPassword($matches[1]);
        exit;
    }

    // Staff product actions
    if ($uri === '/s-products/add') {
        require_once __DIR__ . '/app/Controllers/ProductController.php';
        $controller = new \App\Controllers\ProductController();
        $controller->addProduct();
        exit;
    }

    if ($uri === '/s-products/update') {
        require_once __DIR__ . '/app/Controllers/ProductController.php';
        $controller = new \App\Controllers\ProductController();
        $controller->updateProduct();
        exit;
    }

    if ($uri === '/s-products/delete') {
        require_once __DIR__ . '/app/Controllers/ProductController.php';
        $controller = new \App\Controllers\ProductController();
        $controller->deleteProduct();
        exit;
    }

    // Admin product actions
    if ($uri === '/a-products/add') {
        require_once __DIR__ . '/app/Controllers/AdminProductController.php';
        $controller = new \App\Controllers\AdminProductController();
        $controller->addProduct();
        exit;
    }

    if ($uri === '/a-products/update') {
        require_once __DIR__ . '/app/Controllers/AdminProductController.php';
        $controller = new \App\Controllers\AdminProductController();
        $controller->updateProduct();
        exit;
    }

    if ($uri === '/a-products/delete') {
        require_once __DIR__ . '/app/Controllers/AdminProductController.php';
        $controller = new \App\Controllers\AdminProductController();
        $controller->deleteProduct();
        exit;
    }

    // Profile update
    if ($uri === '/updateProfile') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $role = $_SESSION['role'] ?? null;

        if ($role === 'admin') {
            require_once __DIR__ . '/app/Controllers/AdminController.php';
            $controller = new \App\Controllers\AdminController();
        } elseif ($role === 'staff') {
            require_once __DIR__ . '/app/Controllers/StaffController.php';
            $controller = new \App\Controllers\StaffController();
        } else {
            require_once __DIR__ . '/app/Controllers/ProfileController.php';
            $controller = new \App\Controllers\ProfileController();
        }

        $controller->updateProfile();
        exit;
    }

    // Cart actions
    if ($uri === '/add-to-cart') {
        require_once __DIR__ . '/app/Controllers/CartController.php';
        $controller = new \App\Controllers\CartController();
        $controller->addToCart();
        exit;
    }

   if ($uri === '/remove-from-cart') {
    require_once __DIR__ . '/app/Controllers/CartController.php';
    $controller = new \App\Controllers\CartController();
    $controller->removeFromCart();
    exit;
}

if ($uri === '/update-cart') {
    require_once __DIR__ . '/app/Controllers/CartController.php';
    $controller = new \App\Controllers\CartController();
    $controller->updateCart();
    exit;
}


    if ($uri === '/submit-order') {
        require_once __DIR__ . '/app/Controllers/CheckoutController.php';
        $controller = new \App\Controllers\CheckoutController();
        $controller->submitOrder();
        exit;
    }

    if ($uri === '/staff/update-order-status') {
        require_once __DIR__ . '/app/Controllers/OrderController.php';
        $controller = new \App\Controllers\OrderController();
        $controller->bulkUpdateStatus();
        exit;
    }

    if ($uri === '/admin/update-order-status') {
        require_once __DIR__ . '/app/Controllers/AdminOrderController.php';
        $controller = new \App\Controllers\AdminOrderController();
        $controller->bulkUpdateStatus();
        exit;
    }

    if ($uri === '/update-order-status') {
        require_once __DIR__ . '/app/Controllers/OrderController.php';
        $controller = new \App\Controllers\OrderController();
        $controller->updateStatus();
        exit;
    }

    if ($uri === '/updatePassword') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $role = $_SESSION['role'] ?? null;

        if ($role === 'admin') {
            require_once __DIR__ . '/app/Controllers/AdminController.php';
            $controller = new \App\Controllers\AdminController();
        } elseif ($role === 'staff') {
            require_once __DIR__ . '/app/Controllers/StaffController.php';
            $controller = new \App\Controllers\StaffController();
        } else {
            require_once __DIR__ . '/app/Controllers/ProfileController.php';
            $controller = new \App\Controllers\ProfileController();
        }

        $controller->updatePassword();
        exit;
    }
}

// ==================
// Handle GET requests
// ==================
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (preg_match('#^/a-staff/edit/(\d+)$#', $uri, $matches)) {
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        $controller = new \App\Controllers\AdminController();
        $controller->editUser($matches[1]);
        exit;
    }

    // ➕ NEW: Show reset password form (GET)
    if (preg_match('#^/a-staff/reset-password-form/(\d+)$#', $uri, $matches)) {
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        $controller = new \App\Controllers\AdminController();
        $controller->showResetPasswordForm($matches[1]);
        exit;
    }

    if ($uri === '/s-products') {
        require_once __DIR__ . '/app/Controllers/ProductController.php';
        $controller = new \App\Controllers\ProductController();
        $controller->manageProducts();
        exit;
    }

    if ($uri === '/logout') {
        require_once __DIR__ . '/app/Controllers/LogoutController.php';
        exit;
    }

    if ($uri === '/a-dashboard') {
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        $controller = new \App\Controllers\AdminController();
        $controller->adminDashboard();
        exit;
    }

    if ($uri === '/a-products') {
        require_once __DIR__ . '/app/Controllers/AdminProductController.php';
        $controller = new \App\Controllers\AdminProductController();
        $controller->manageProducts();
        exit;
    }

    if ($uri === '/manage-staff') {
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        $controller = new \App\Controllers\AdminController();
        $controller->manageStaff();
        exit;
    }

    if ($uri === '/orders' || $uri === '/s-orders') {
        require_once __DIR__ . '/app/Controllers/OrderController.php';
        $controller = new \App\Controllers\OrderController();
        $controller->manageOrders();
        exit;
    }

    if ($uri === '/admin/orders' || $uri === '/a-orders') {
        require_once __DIR__ . '/app/Controllers/AdminOrderController.php';
        $controller = new \App\Controllers\AdminOrderController();
        $controller->manageOrders();
        exit;
    }

    if ($uri === '/staff/dashboard' || $uri === '/s-dashboard') {
        require_once __DIR__ . '/app/Controllers/DashboardController.php';
        $controller = new \App\Controllers\DashboardController();
        $controller->staffDashboard();
        exit;
    }

    if ($uri === '/mens') {
        require_once __DIR__ . '/app/Controllers/PageController.php';
        $controller = new \App\Controllers\PageController();
        $controller->showCategoryPage('Mens', 'mens');
        exit;
    }

    if ($uri === '/womens') {
        require_once __DIR__ . '/app/Controllers/PageController.php';
        $controller = new \App\Controllers\PageController();
        $controller->showCategoryPage('Womens', 'womens');
        exit;
    }

    if ($uri === '/accessories') {
        require_once __DIR__ . '/app/Controllers/PageController.php';
        $controller = new \App\Controllers\PageController();
        $controller->showCategoryPage('Accessories', 'accessories');
        exit;
    }

    if ($uri === '/footwear') {
        require_once __DIR__ . '/app/Controllers/PageController.php';
        $controller = new \App\Controllers\PageController();
        $controller->showCategoryPage('Footwear', 'footwear');
        exit;
    }

    if ($uri === '/product_details' && isset($_GET['product_id'])) {
        require_once __DIR__ . '/app/Controllers/PageController.php';
        $controller = new \App\Controllers\PageController();
        $controller->showProductDetails($_GET['product_id']);
        exit;
    }

    if ($uri === '/a-profile') {
        require_once __DIR__ . '/app/Controllers/AdminController.php';
        $controller = new \App\Controllers\AdminController();
        $controller->showProfile();
        exit;
    }

    if ($uri === '/s-profile') {
        require_once __DIR__ . '/app/Controllers/StaffController.php';
        $controller = new \App\Controllers\StaffController();
        $controller->showProfile();
        exit;
    }

    if ($uri === '/profile') {
        require_once __DIR__ . '/app/Controllers/ProfileController.php';
        $controller = new \App\Controllers\ProfileController();
        $controller->showProfile();
        exit;
    }

    if ($uri === '/get-order-details') {
        require_once __DIR__ . '/app/Controllers/OrderController.php';
        $controller = new \App\Controllers\OrderController();
        $controller->getOrderDetails();
        exit;
    }


if ($uri === '/track-orders') {
    require_once __DIR__ . '/app/Controllers/CustomerOrderController.php';
    $controller = new \App\Controllers\CustomerOrderController();
    $controller->showCustomerOrders();
    exit;
}


}

// ==================
// Special handling for root route
// ==================
if ($uri === '/') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // If user is logged in, redirect to their appropriate dashboard
    if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
        $role = strtolower($_SESSION['role']);
        switch ($role) {
            case 'admin':
                header('Location: /apparel_store/public/a-dashboard');
                break;
            case 'staff':
                header('Location: /apparel_store/public/s-dashboard');
                break;
            case 'customer':
                header('Location: /apparel_store/public/customer-dashboard');
                break;
            default:
                header('Location: /apparel_store/public/home');
        }
        exit;
    } else {
        // If not logged in, show home page
        require 'app/Views/customer/home.php';
        exit;
    }
}

// ==================
// Static View Routes
// ==================
$routes = [
    '/' => 'app/Views/customer/home.php',
    '/home' => 'app/Views/customer/home.php',
    '/about' => 'app/Views/customer/about.php',
    '/faq' => 'app/Views/customer/faq.php',
    '/products' => 'app/Views/customer/products.php',
    '/contact' => 'app/Views/customer/contact.php',
    '/login' => 'app/Views/auth/login.php',
    '/register' => 'app/Views/auth/register.php',
    '/cart' => 'app/Views/customer/cart.php',
    '/checkout' => 'app/Views/customer/checkout.php',
    '/thank-you' => 'app/Views/customer/thank_you.php',
    '/s-customers' => 'app/Views/staff/view_customers.php',
    '/s-products/add' => 'app/Views/staff/add_product.php',
    '/a-products' => 'app/Views/admin/manage_products.php',
    '/a-dashboard' => 'app/Views/admin/dashboard.php',
    '/manage-staff' => 'app/Views/admin/manage_staff.php',
];

routeToController($uri, $routes);

function routeToController($uri, $routes)
{
    if (array_key_exists($uri, $routes)) {
        require $routes[$uri];
    } else {
        http_response_code(404);
        require 'app/Views/errors/404.php';
        die();
    }
}
