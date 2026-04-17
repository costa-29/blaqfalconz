<?php
// =============================================
// DYNAMIC HEADER - THE BLAQ FALCONZ
// =============================================

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load site configuration
require_once __DIR__ . '/config-site.php';

// Get current page name for active state
$current_page = basename($_SERVER['REQUEST_URI'], '.php');
$current_page = str_replace(['/', '?'], '', $current_page);
if (empty($current_page)) $current_page = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= SITE_NAME ?> - Official Music Store. Download latest songs, videos and albums from The Blaq Falconz">
    <meta name="keywords" content="The Blaq Falconz, Zanzibar audio, Zanzibar video, Bongo Flava, Tanzanian music">
    <meta name="author" content="<?= SITE_NAME ?>">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Social Media Meta Tags -->
    <meta property="og:title" content="<?= SITE_NAME ?>">
    <meta property="og:description" content="Official Music Store - Download latest songs">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= APP_URL ?>">
    <meta property="og:image" content="<?= APP_URL ?>/assets/images/og-image.jpg">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= APP_URL ?>/assets/images/favicon.ico">
    
    <title><?= SITE_NAME ?> | <?= $page_title ?? 'Official Music Store' ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            padding-top: 76px;
        }
        .navbar {
            transition: all 0.3s ease;
        }
        .navbar-scrolled {
            background: rgba(0, 0, 0, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }
        .hover-shadow {
            transition: all 0.3s ease;
        }
        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
        }
        .transition {
            transition: all 0.3s ease;
        }
        footer a {
            text-decoration: none;
            transition: color 0.3s ease;
        }
        footer a:hover {
            color: #ffc107 !important;
        }
        @media (max-width: 768px) {
            body {
                padding-top: 60px;
            }
            .display-1 {
                font-size: 3rem;
            }
        }
    </style>
    
    <?php if (isset($extra_css)): ?>
        <?php foreach ($extra_css as $css): ?>
            <link rel="stylesheet" href="<?= APP_URL . $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body> 
