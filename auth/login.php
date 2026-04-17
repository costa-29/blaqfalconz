<?php
// =============================================
// auth/login.php - LOGIN PROCESSING
// =============================================

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';

session_start();

// Check if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: " . APP_URL . "/admin/index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = 'Please enter both username and password';
        header("Location: " . APP_URL . "/public/index.php?page=login");
        exit();
    }
    
    // Query admin user
    $query = "SELECT * FROM admins WHERE username = ? OR email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ss', $username, $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name'] = $admin['full_name'] ?? $admin['username'];
        $_SESSION['admin_role'] = $admin['role'] ?? 'admin';
        $_SESSION['login_success'] = 'Welcome back, ' . $_SESSION['admin_name'] . '!';
        
        // Update last login
        mysqli_query($conn, "UPDATE admins SET last_login = NOW() WHERE id = " . $admin['id']);
        
        header("Location: " . APP_URL . "/admin/index.php");
        exit();
    } else {
        $_SESSION['login_error'] = 'Invalid username or password';
        header("Location: " . APP_URL . "/public/index.php?page=login");
        exit();
    }
    
    mysqli_stmt_close($stmt);
} else {
    // Not POST request
    header("Location: " . APP_URL . "/public/index.php?page=login");
    exit();
}
?>