<?php
// =============================================
// ADMIN DASHBOARD - THE BLAQ FALCONZ
// =============================================

require_once __DIR__ . '/../app/config/config.php';

// Check authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    $_SESSION['login_error'] = 'Please login to access the admin panel';
    header("Location: " . APP_URL . "/public/index.php?page=login");
    exit();
}

// Get welcome message
$welcome_message = $_SESSION['login_success'] ?? '';
unset($_SESSION['login_success']);

// Set current page for navbar
$current_page = 'admin';
$page_title = 'Admin Dashboard';

// Include header and navbar
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-4">
    <!-- Welcome Banner -->
    <?php if ($welcome_message): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-smile-wink me-2"></i> <?= htmlspecialchars($welcome_message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-tachometer-alt text-warning me-2"></i>Dashboard
            </h2>
            <p class="text-muted">Welcome back, <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username']) ?></strong></p>
        </div>
        <div>
            <a href="<?= APP_URL ?>/auth/logout.php" class="btn btn-outline-danger rounded-pill">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Songs</h6>
                            <h3 class="fw-bold mb-0" id="totalSongs">-</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-music text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Videos</h6>
                            <h3 class="fw-bold mb-0" id="totalVideos">-</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-video text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Messages</h6>
                            <h3 class="fw-bold mb-0" id="totalMessages">-</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-envelope text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Downloads</h6>
                            <h3 class="fw-bold mb-0" id="totalDownloads">-</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-download text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-plus-circle text-warning fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Add New Song</h5>
                    <p class="text-muted small mb-3">Upload new music track to the catalogue</p>
                    <a href="<?= APP_URL ?>/admin/songs/add.php" class="btn btn-warning rounded-pill px-4">
                        <i class="fas fa-upload me-2"></i>Upload Song
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-video-plus text-warning fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Add New Video</h5>
                    <p class="text-muted small mb-3">Upload new video to the gallery</p>
                    <a href="<?= APP_URL ?>/admin/videos/add.php" class="btn btn-warning rounded-pill px-4">
                        <i class="fas fa-upload me-2"></i>Upload Video
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-list-ul text-warning fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Manage Content</h5>
                    <p class="text-muted small mb-3">Edit, delete or update existing content</p>
                    <a href="#" class="btn btn-outline-warning rounded-pill px-4">
                        <i class="fas fa-edit me-2"></i>Manage
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity Section -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-music text-warning me-2"></i>Recent Songs
                    </h5>
                </div>
                <div class="card-body p-4 pt-2">
                    <div id="recentSongsList">
                        <div class="text-center py-4">
                            <div class="spinner-border text-warning" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-envelope text-warning me-2"></i>Recent Messages
                    </h5>
                </div>
                <div class="card-body p-4 pt-2">
                    <div id="recentMessagesList">
                        <div class="text-center py-4">
                            <div class="spinner-border text-warning" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fetch dashboard data via AJAX
async function fetchDashboardData() {
    try {
        const response = await fetch('<?= APP_URL ?>/api/v1/admin/stats.php');
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('totalSongs').innerText = data.stats.total_songs;
            document.getElementById('totalVideos').innerText = data.stats.total_videos;
            document.getElementById('totalMessages').innerText = data.stats.total_messages;
            document.getElementById('totalDownloads').innerText = data.stats.total_downloads.toLocaleString();
        }
    } catch (error) {
        console.error('Error fetching stats:', error);
    }
}

async function fetchRecentSongs() {
    try {
        const response = await fetch('<?= APP_URL ?>/api/v1/admin/recent-songs.php');
        const data = await response.json();
        
        if (data.success && data.songs.length > 0) {
            let html = '<div class="list-group list-group-flush">';
            data.songs.forEach(song => {
                html += `
                    <div class="list-group-item bg-transparent px-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-0">${escapeHtml(song.title)}</h6>
                                <small class="text-muted">${song.release_date}</small>
                            </div>
                            <span class="badge bg-warning text-dark">${song.price.toLocaleString()} TZS</span>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            document.getElementById('recentSongsList').innerHTML = html;
        } else {
            document.getElementById('recentSongsList').innerHTML = '<div class="text-center py-4 text-muted">No songs found</div>';
        }
    } catch (error) {
        document.getElementById('recentSongsList').innerHTML = '<div class="text-center py-4 text-muted">Unable to load songs</div>';
    }
}

async function fetchRecentMessages() {
    try {
        const response = await fetch('<?= APP_URL ?>/api/v1/admin/recent-messages.php');
        const data = await response.json();
        
        if (data.success && data.messages.length > 0) {
            let html = '<div class="list-group list-group-flush">';
            data.messages.forEach(msg => {
                html += `
                    <div class="list-group-item bg-transparent px-0">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="fw-bold mb-0">${escapeHtml(msg.name)}</h6>
                                <small class="text-muted">${escapeHtml(msg.email)}</small>
                                <p class="small text-muted mt-1 mb-0">${escapeHtml(msg.message.substring(0, 80))}...</p>
                            </div>
                            <small class="text-muted">${msg.created_at}</small>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            document.getElementById('recentMessagesList').innerHTML = html;
        } else {
            document.getElementById('recentMessagesList').innerHTML = '<div class="text-center py-4 text-muted">No messages found</div>';
        }
    } catch (error) {
        document.getElementById('recentMessagesList').innerHTML = '<div class="text-center py-4 text-muted">Unable to load messages</div>';
    }
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Load all data
fetchDashboardData();
fetchRecentSongs();
fetchRecentMessages();
</script>

<?php require_once '../includes/footer.php'; ?>