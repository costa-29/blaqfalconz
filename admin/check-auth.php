<?php
// =============================================
// CHECK AUTHENTICATION FOR ADMIN PAGES
// Include this file at the top of every admin page
// =============================================

require_once __DIR__ . '/../app/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    $_SESSION['login_error'] = 'Session expired. Please login again.';
    header("Location: " . APP_URL . "/public/index.php?page=login");
    exit();
}
?>