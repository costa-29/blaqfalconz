<?php
// =============================================
// APP CONFIGURATION
// =============================================

// Error Reporting (Turn off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Time Zone
date_default_timezone_set('Africa/Dar_es_Salaam');

// App URLs
define('APP_NAME', 'The Blaq Falconz');
define('APP_URL', 'http://localhost/blaq_falconz');
define('APP_ROOT', dirname(__DIR__, 2));

// Upload Paths
define('UPLOAD_PATH', APP_ROOT . '/public/uploads/');
define('SONG_PATH', UPLOAD_PATH . 'songs/');
define('COVER_PATH', UPLOAD_PATH . 'covers/');
define('VIDEO_PATH', UPLOAD_PATH . 'videos/');

// Payment Settings
define('LIPA_NUMBER', '556677');
define('MPESA_CONSUMER_KEY', '');
define('MPESA_CONSUMER_SECRET', '');
define('MPESA_PASSKEY', '');

// Session Settings
define('SESSION_PREFIX', 'blaq_');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token'); 
