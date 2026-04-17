<?php
// =============================================
// public/home.php - HOMEPAGE VIEW
// =============================================

// Set page variables BEFORE including header
$current_page = 'home';
$page_title = 'Home';

require_once '../includes/header.php';
require_once '../includes/navbar.php';

// Data inatoka kwa Controller
// $featured_song, $latest_songs, $site_stats zinatoka kwa Controller
?>

<!-- Hero Section - Compact Height -->
<section class="hero-section position-relative text-white" style="min-height: 70vh; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0f3460 100%);">
    <div class="container h-100 py-5">
        <div class="row align-items-center" style="min-height: 70vh;">
            <div class="col-lg-7 text-center text-lg-start">
                <?php if (!empty($featured_song)): ?>
                    <div class="mb-3">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                            <i class="fas fa-play-circle me-1"></i> NEW RELEASE
                        </span>
                    </div>
                    <h1 class="display-3 fw-bold mb-3"><?= htmlspecialchars($featured_song['title']) ?></h1>
                    <p class="lead mb-4 text-white-50">Experience the latest masterpiece from The Blaq Falconz</p>
                    
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start flex-wrap mb-4">
                        <button onclick="openPayment('<?= htmlspecialchars($featured_song['title']) ?>', <?= $featured_song['price'] ?>)" 
                                class="btn btn-warning px-4 py-2 fw-bold rounded-pill">
                            <i class="fas fa-download me-2"></i>Download — <?= number_format($featured_song['price']) ?> TZS
                        </button>
                        <button class="btn btn-outline-light px-4 py-2 rounded-pill">
                            <i class="fas fa-play me-2"></i>Preview
                        </button>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="row g-3 mt-2">
                        <div class="col-4">
                            <div class="border-end border-light">
                                <h4 class="fw-bold text-warning mb-0"><?= number_format($site_stats['total_songs'] ?? 0) ?></h4>
                                <small class="text-white-50">Tracks</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border-end border-light">
                                <h4 class="fw-bold text-warning mb-0"><?= number_format($site_stats['total_downloads'] ?? 0) ?></h4>
                                <small class="text-white-50">Downloads</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <h4 class="fw-bold text-warning mb-0"><?= number_format($site_stats['total_fans'] ?? 0) ?></h4>
                            <small class="text-white-50">Fans</small>
                        </div>
                    </div>
                <?php else: ?>
                    <h1 class="display-3 fw-bold mb-3"><?= SITE_NAME ?></h1>
                    <p class="lead mb-4">Coming Soon with Amazing Music</p>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <?php if (!empty($featured_song) && !empty($featured_song['cover_image'])): ?>
                    <img src="<?= APP_URL ?>/public/uploads/covers/<?= $featured_song['cover_image'] ?>" 
                         alt="<?= htmlspecialchars($featured_song['title']) ?>"
                         class="img-fluid rounded-4 shadow-lg"
                         style="max-height: 320px;"
                         onerror="this.src='https://placehold.co/400x400?text=Album+Art'">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories / Services -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-headphones text-warning fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-1">High Quality</h6>
                    <small class="text-muted">320kbps Audio</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-video text-warning fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Music Videos</h6>
                    <small class="text-muted">HD Quality</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-bolt text-warning fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Instant Access</h6>
                    <small class="text-muted">After Payment</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-shield-alt text-warning fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Secure Payment</h6>
                    <small class="text-muted">M-Pesa & More</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Songs Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-2">Latest Tracks</span>
            <h2 class="display-6 fw-bold mb-2">Recent Releases</h2>
            <div class="mx-auto bg-warning" style="width: 60px; height: 3px;"></div>
            <p class="text-muted mt-2">Check out our newest songs</p>
        </div>

        <div class="row g-4">
            <?php if (!empty($latest_songs)): ?>
                <?php 
                $display_songs = array_slice($latest_songs, 0, 4);
                foreach ($display_songs as $song): 
                ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm hover-card rounded-3 overflow-hidden">
                        <img src="<?= APP_URL ?>/public/uploads/covers/<?= $song['cover_image'] ?>" 
                             class="card-img-top"
                             alt="<?= htmlspecialchars($song['title']) ?>"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='https://placehold.co/300x300?text=No+Cover'">
                        <div class="card-body text-center p-3">
                            <h6 class="card-title fw-bold mb-1"><?= htmlspecialchars($song['title']) ?></h6>
                            <p class="text-muted small mb-2">The Blaq Falconz</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-warning fw-bold"><?= number_format($song['price']) ?> TZS</span>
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
                <div class="col-12 text-center py-4">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>No songs available yet.
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= APP_URL ?>/public/index.php?page=music" class="btn btn-outline-warning rounded-pill px-4">
                View All Songs <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Call to Action - Most Popular -->
<section class="py-5 bg-warning">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <i class="fas fa-fire text-dark display-6 mb-3"></i>
                <h2 class="display-6 fw-bold text-dark mb-2">Most Popular Track</h2>
                <p class="text-dark mb-4">"Zanzibar" has been downloaded over 10,000+ times!</p>
                <button onclick="openPayment('Zanzibar', 2500)" class="btn btn-dark rounded-pill px-5 py-2 fw-bold">
                    Get It Now <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-dark">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <i class="fas fa-envelope text-warning display-6 mb-3"></i>
                <h3 class="fw-bold text-white mb-2">Stay Updated</h3>
                <p class="text-white-50 mb-4">Subscribe for new releases and exclusive offers</p>
                <form action="" method="POST" class="d-flex gap-2 justify-content-center flex-wrap">
                    <input type="email" name="email" class="form-control w-75 w-md-auto" placeholder="Your email address" required style="max-width: 300px;">
                    <button type="submit" class="btn btn-warning px-4">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Support Section -->
<section class="py-5" style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <i class="fas fa-heart text-warning display-6 mb-3"></i>
                <h3 class="fw-bold text-white mb-2">Support The Art</h3>
                <p class="text-white-50 mb-4">Direct donations help us create more amazing music</p>
                <div class="d-inline-block bg-white bg-opacity-10 rounded-3 p-3">
                    <small class="text-warning text-uppercase fw-bold">Lipa Number (Vodacom)</small>
                    <h3 class="display-5 fw-bold text-warning mb-0"><?= LIPA_NUMBER ?></h3>
                    <small class="text-white-50"><?= SITE_NAME ?></small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Payment Modal -->
<?php require_once __DIR__ . '/../includes/modal-payment.php'; ?>

<style>
.hover-card {
    transition: all 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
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