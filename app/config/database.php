<?php
// =============================================
// DATABASE CONNECTION SETUP
// =============================================

require_once __DIR__ . '/config.php';

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'blaq_falconz_db');

// Create connection function (kwa ajili ya mysqli direct queries)
function getConnection() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    // Set charset to UTF-8
    mysqli_set_charset($conn, "utf8mb4");
    
    return $conn;
}

// Global connection object
$conn = getConnection();
?>