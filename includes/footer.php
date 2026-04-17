<?php
// =============================================
// DYNAMIC FOOTER
// =============================================

// Social media links (dynamic from database)
$social_links = [
    'facebook' => ['icon' => 'fab fa-facebook-f', 'url' => FACEBOOK_URL, 'color' => '#1877f2'],
    'instagram' => ['icon' => 'fab fa-instagram', 'url' => INSTAGRAM_URL, 'color' => '#e4405f'],
    'youtube' => ['icon' => 'fab fa-youtube', 'url' => YOUTUBE_URL, 'color' => '#ff0000'],
    'twitter' => ['icon' => 'fab fa-twitter', 'url' => TWITTER_URL, 'color' => '#1da1f2'],
    'tiktok' => ['icon' => 'fab fa-tiktok', 'url' => TIKTOK_URL, 'color' => '#000000'],
];

$current_year = date('Y');
?>

<!-- Footer Section -->
<footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <h3 class="fw-bold mb-3">
                    <span class="text-warning">BLAQ</span> FALCONZ
                </h3>
                <p class="text-white-50">
                    Official Music Store. Download latest songs, videos and albums from The Blaq Falconz.
                    Experience the best of Tanzanian music.
                </p>
                <div class="mt-3">
                    <span class="badge bg-warning text-dark mb-2">Support Us</span>
                    <p class="mb-1 text-white"><strong>Lipa Number (Vodacom):</strong></p>
                    <h4 class="text-warning fw-bold"><?= LIPA_NUMBER ?></h4>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-3 text-white">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= APP_URL ?>/public/index.php" class="text-white-50 text-decoration-none hover-text-warning">Home</a></li>
                    <li class="mb-2"><a href="<?= APP_URL ?>/public/index.php?page=about" class="text-white-50 text-decoration-none hover-text-warning">About Us</a></li>
                    <li class="mb-2"><a href="<?= APP_URL ?>/public/index.php?page=music" class="text-white-50 text-decoration-none hover-text-warning">Music</a></li>
                    <li class="mb-2"><a href="<?= APP_URL ?>/public/index.php?page=videos" class="text-white-50 text-decoration-none hover-text-warning">Videos</a></li>
                    <li class="mb-2"><a href="<?= APP_URL ?>/public/index.php?page=contact" class="text-white-50 text-decoration-none hover-text-warning">Contact</a></li>
                </ul>
            </div>
            
            <!-- Support Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-3 text-white">Support</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-text-warning">FAQs</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-text-warning">Privacy Policy</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-text-warning">Terms of Service</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-text-warning">Refund Policy</a></li>
                </ul>
            </div>
            
            <!-- Contact & Social -->
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-3 text-white">Connect With Us</h5>
                <p class="text-white-50 mb-3">
                    <i class="fas fa-envelope me-2"></i> <?= SITE_EMAIL ?>
                </p>
                
                <!-- Social Media Icons -->
                <div class="d-flex gap-3 mb-4">
                    <?php foreach ($social_links as $platform => $link): ?>
                        <?php if ($link['url'] && $link['url'] != '#'): ?>
                        <a href="<?= $link['url'] ?>" 
                           class="btn btn-outline-light rounded-circle"
                           target="_blank"
                           style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="<?= $link['icon'] ?>"></i>
                        </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                
                <!-- Newsletter Signup -->
                <div class="mt-3">
                    <form action="<?= APP_URL ?>/subscribe.php" method="POST" class="d-flex gap-2">
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="Your email" required>
                        <button type="submit" class="btn btn-warning btn-sm">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <hr class="mt-4 mb-3 border-secondary">
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-white-50 small mb-0">
                    &copy; <?= $current_year ?> <?= SITE_NAME ?>. All Rights Reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="text-white-50 small mb-0">
                    Designed with <i class="fas fa-heart text-danger"></i> by <?= SITE_NAME ?>
                </p>
            </div>
        </div>
    </div>
</footer>

<style>
.hover-text-warning:hover {
    color: #ffc107 !important;
}
.text-white-50 {
    color: rgba(255, 255, 255, 0.7) !important;
}
footer a {
    transition: all 0.3s ease;
}
footer a:hover {
    color: #ffc107 !important;
    transform: translateX(5px);
}
.btn-outline-light:hover {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #000 !important;
}
</style>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery (for AJAX) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Custom Scripts -->
<script>
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
</script>

<?php if (isset($extra_js)): ?>
    <?php foreach ($extra_js as $js): ?>
        <script src="<?= APP_URL . $js ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>