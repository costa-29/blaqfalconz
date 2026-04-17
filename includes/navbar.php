<?php
// =============================================
// DYNAMIC NAVIGATION BAR
// =============================================

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define navigation menu items (absolute URLs with public folder)
$nav_items = [
    'home' => ['name' => 'Home', 'icon' => 'fas fa-home', 'url' => APP_URL . '/public/index.php'],
    'about' => ['name' => 'About', 'icon' => 'fas fa-info-circle', 'url' => APP_URL . '/public/index.php?page=about'],
    'music' => ['name' => 'Music', 'icon' => 'fas fa-music', 'url' => APP_URL . '/public/index.php?page=music'],
    'videos' => ['name' => 'Videos', 'icon' => 'fas fa-video', 'url' => APP_URL . '/public/index.php?page=videos'],
    'contact' => ['name' => 'Contact', 'icon' => 'fas fa-envelope', 'url' => APP_URL . '/public/index.php?page=contact'],
];

// Check if admin is logged in (check session)
$is_admin = isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);

// Get current page from URL
$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" id="mainNav">
    <div class="container">
        <!-- Logo/Brand -->
        <a class="navbar-brand fw-bold fs-3" href="<?= APP_URL ?>/public/index.php">
            <span class="text-warning">BLAQ</span> FALCONZ
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <?php foreach ($nav_items as $key => $item): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == $key) ? 'active text-warning' : 'text-white' ?>" 
                       href="<?= $item['url'] ?>">
                        <i class="<?= $item['icon'] ?> me-1"></i> <?= $item['name'] ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
            
            <!-- Right side buttons -->
            <div class="d-flex gap-2">
                <?php if ($is_admin): ?>
                    <a href="<?= APP_URL ?>/admin/index.php" class="btn btn-outline-warning btn-sm rounded-pill">
                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                    </a>
                    <a href="<?= APP_URL ?>/auth/logout.php" class="btn btn-outline-danger btn-sm rounded-pill">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="<?= APP_URL ?>/public/index.php?page=login" class="btn btn-warning btn-sm rounded-pill fw-bold">
                        <i class="fas fa-user-shield me-1"></i> Admin
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<style>
.navbar-scrolled {
    background: rgba(0, 0, 0, 0.95) !important;
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
}
</style>

<script>
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNav');
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
            navbar.classList.remove('bg-dark');
        } else {
            navbar.classList.remove('navbar-scrolled');
            navbar.classList.add('bg-dark');
        }
    });
</script>