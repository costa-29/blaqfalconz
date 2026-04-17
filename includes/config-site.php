<?php
// =============================================
// SITE CONFIGURATION FROM DATABASE
// =============================================

// Load database connection
if (!function_exists('getConnection')) {
    require_once __DIR__ . '/../app/config/database.php';
}

// Get connection
$conn = getConnection();

// Fetch site settings from database
$site_settings = [];
$settings_query = mysqli_query($conn, "SELECT setting_key, setting_value FROM site_settings");

if ($settings_query && mysqli_num_rows($settings_query) > 0) {
    while ($row = mysqli_fetch_assoc($settings_query)) {
        $site_settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Define site constants (only if not already defined)
if (!defined('SITE_NAME')) {
    define('SITE_NAME', $site_settings['site_name'] ?? 'The Blaq Falconz');
}
if (!defined('SITE_EMAIL')) {
    define('SITE_EMAIL', $site_settings['site_email'] ?? 'info@blaqfalconz.com');
}
if (!defined('LIPA_NUMBER')) {
    define('LIPA_NUMBER', $site_settings['lipa_number'] ?? '556677');
}
if (!defined('FACEBOOK_URL')) {
    define('FACEBOOK_URL', $site_settings['facebook_url'] ?? '#');
}
if (!defined('INSTAGRAM_URL')) {
    define('INSTAGRAM_URL', $site_settings['instagram_url'] ?? '#');
}
if (!defined('YOUTUBE_URL')) {
    define('YOUTUBE_URL', $site_settings['youtube_url'] ?? '#');
}
if (!defined('TWITTER_URL')) {
    define('TWITTER_URL', $site_settings['twitter_url'] ?? '#');
}
if (!defined('TIKTOK_URL')) {
    define('TIKTOK_URL', $site_settings['tiktok_url'] ?? '#');
}
?>