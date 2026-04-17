<?php
// =============================================
// public/home.php - HOMEPAGE VIEW
// =============================================

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/modal-payment.php';

// Data inatoka kwa Controller, sio functions hapa
// $featured_song, $latest_songs, $site_stats zinatoka kwa Controller
?>

<!-- Hero Section -->
<section class="hero-section position-relative text-white" style="min-height: 90vh; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0f3460 100%); overflow: hidden;">
    <div class="container h-100 position-relative">
        <div class="row h-100 align-items-center">
            <div class="col-lg-7 text-center text-lg-start">
                <?php if (!empty($featured_song)): ?>
                    <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill">
                        <i class="fas fa-star-of-life me-1"></i> NEW RELEASE
                    </span>
                    <h1 class="display-2 fw-bold mb-3"><?= htmlspecialchars($featured_song['title']) ?></h1>
                    <p class="lead mb-4">Experience the latest masterpiece from The Blaq Falconz.</p>
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start flex-wrap">
                        <button onclick="openPayment('<?= htmlspecialchars($featured_song['title']) ?>', <?= $featured_song['price'] ?>)" 
                                class="btn btn-warning btn-lg px-4 py-3 fw-bold rounded-pill shadow-lg">
                            <i class="fas fa-download me-2"></i>Download Now
                            <small class="d-block small"><?= number_format($featured_song['price']) ?> TZS</small>
                        </button>
                        <button class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">
                            <i class="fas fa-play-circle me-2"></i>Preview
                        </button>
                    </div>
                    
                    <div class="row mt-5 g-4">
                        <div class="col-4">
                            <h3 class="fw-bold text-warning mb-0"><?= number_format($site_stats['total_songs'] ?? 0) ?></h3>
                            <small class="text-white-50">Songs</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold text-warning mb-0"><?= number_format($site_stats['total_downloads'] ?? 0) ?></h3>
                            <small class="text-white-50">Downloads</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold text-warning mb-0"><?= number_format($site_stats['total_fans'] ?? 0) ?></h3>
                            <small class="text-white-50">Fans</small>
                        </div>
                    </div>
                <?php else: ?>
                    <h1 class="display-2 fw-bold mb-3"><?= SITE_NAME ?></h1>
                    <p class="lead mb-4">Coming Soon with Amazing Music</p>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-5 text-center mt-5 mt-lg-0">
                <?php if (!empty($featured_song) && !empty($featured_song['cover_image'])): ?>
                    <img src="<?= APP_URL ?>/public/uploads/covers/<?= $featured_song['cover_image'] ?>" 
                         alt="<?= htmlspecialchars($featured_song['title']) ?>"
                         class="img-fluid rounded-4 shadow-lg"
                         style="max-height: 400px;"
                         onerror="this.src='https://placehold.co/500x500?text=Album+Art'">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Latest Songs Section -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3">Catalogue</span>
            <h2 class="display-5 fw-bold mb-3">Latest Releases</h2>
            <div class="mx-auto bg-warning" style="width: 80px; height: 3px;"></div>
            <p class="text-muted mt-3">Discover our newest tracks and albums</p>
        </div>

        <div class="row g-4">
            <?php if (!empty($latest_songs)): ?>
                <?php foreach ($latest_songs as $song): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                        <img src="<?= APP_URL ?>/public/uploads/covers/<?= $song['cover_image'] ?>" 
                             class="card-img-top"
                             alt="<?= htmlspecialchars($song['title']) ?>"
                             style="height: 250px; object-fit: cover;"
                             onerror="this.src='https://placehold.co/400x400?text=No+Cover'">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($song['title']) ?></h5>
                            <p class="text-muted small mb-3">The Blaq Falconz</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-warning mb-0 fw-bold"><?= number_format($song['price']) ?> TZS</span>
                                <button onclick="openPayment('<?= htmlspecialchars($song['title']) ?>', <?= $song['price'] ?>)" 
                                        class="btn btn-dark btn-sm rounded-pill px-3">
                                    <i class="fas fa-shopping-cart me-1"></i> Buy
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>No songs available yet.
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?= APP_URL ?>/?page=music" class="btn btn-outline-warning btn-lg rounded-pill px-5">
                View All Songs <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Support Section -->
<section class="py-5" style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);">
    <div class="container text-center py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <i class="fas fa-heart text-warning display-1 mb-4"></i>
                <h2 class="display-5 fw-bold text-white mb-3">Support The Art</h2>
                <p class="text-white-50 mb-4">Your support keeps the music alive.</p>
                <div class="d-inline-block bg-white bg-opacity-10 rounded-4 p-4">
                    <small class="text-warning text-uppercase fw-bold">Lipa Number (Vodacom)</small>
                    <h3 class="display-4 fw-bold text-warning mb-0"><?= LIPA_NUMBER ?></h3>
                    <small class="text-white-50"><?= SITE_NAME ?></small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Payment Modal -->
<?php require_once '../includes/modal-payment.php'; ?>

<style>
.hover-card {
    transition: all 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}
</style>

<script>
function openPayment(title, price) {
    document.getElementById('modalTitle').innerText = 'Complete Payment';
    document.getElementById('songLabel').innerText = title;
    document.getElementById('modalPrice').innerText = Number(price).toLocaleString();
    document.getElementById('payModal').classList.remove('d-none');
}

function closePayment() {
    document.getElementById('payModal').classList.add('d-none');
}
</script>

<?php require_once '../includes/footer.php'; ?>