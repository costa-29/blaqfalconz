<?php
// =============================================
// AUTH MIDDLEWARE - Check if admin is logged in
// =============================================

function checkAdminAuth() {
    // Start session if not started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check if admin is logged in
    if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
        $_SESSION['login_error'] = 'Please login to access the admin panel';
        header("Location: " . APP_URL . "/public/index.php?page=login");
        exit();
    }
}
?>