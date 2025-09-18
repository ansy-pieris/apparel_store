<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Restrict access to specific user roles (admin, staff, customer)
function requireRole($role) {
    if (!isLoggedIn() || strtolower($_SESSION['role']) !== strtolower($role)) {
        // Determine appropriate home link based on user role
        $homeLink = '/apparel_store/public/home'; // default for non-logged in users
        
        if (isLoggedIn() && isset($_SESSION['role'])) {
            $userRole = strtolower($_SESSION['role']);
            switch ($userRole) {
                case 'admin':
                    $homeLink = '/apparel_store/public/a-dashboard';
                    break;
                case 'staff':
                    $homeLink = '/apparel_store/public/s-dashboard';
                    break;
                case 'customer':
                    $homeLink = '/apparel_store/public/customer-dashboard';
                    break;
            }
        }
        
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Access Denied</title>
            <style>
                body { background: #111; color: #f44; font-family: sans-serif; text-align: center; padding-top: 100px; }
                h1 { font-size: 3rem; }
            </style>
        </head>
        <body>
            <h1>Access Denied</h1>
            <p>You do not have permission to access this page.</p>
            <a href='{$homeLink}' style='color: #0af;'>Return Home</a>
        </body>
        </html>";
        exit;
    }
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /apparel_store/public/login");
        exit;
    }
}
