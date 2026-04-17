<?php
// =============================================
// auth/logout.php - LOGOUT PROCESSING
// =============================================

require_once __DIR__ . '/../app/config/config.php';

session_start();

// Clear all session variables
$_SESSION = array();

// Destroy session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy session
session_destroy();

// Set message for next login page (using new session)
session_start();
$_SESSION['logout_message'] = 'You have been logged out successfully';

// Redirect to login page
header("Location: " . APP_URL . "/public/index.php?page=login");
exit();
?>