<?php
// =============================================
// public/about.php - ABOUT US PAGE
// =============================================

// Set page variables BEFORE including header
$current_page = 'about';
$page_title = 'About Us';

require_once '../includes/header.php';
require_once '../includes/navbar.php';

// Page specific data functions
$team_members = getTeamMembers();
$achievements = getAchievements();
$milestones = getMilestones();
?>

<!-- Hero Section -->
<section class="page-hero position-relative text-white" style="min-height: 50vh; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0f3460 100%);">
    <div class="container h-100 py-5">
        <div class="row h-100 align-items-center text-center">
            <div class="col-lg-8 mx-auto">
                <h1 class="display-4 fw-bold mb-3">About <span class="text-warning">The Blaq Falconz</span></h1>
                <div class="mx-auto bg-warning" style="width: 80px; height: 3px; border-radius: 2px;"></div>
                <p class="lead mt-4 text-white-50">Tanzania's Finest Music Group | Redefining East African Sound</p>
            </div>
        </div>
    </div>
</section>

<!-- Main Story Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="<?= APP_URL ?>/assets/images/about/band-photo.jpg" 
                         alt="The Blaq Falconz Band"
                         class="img-fluid rounded-4 shadow-lg w-100"
                         onerror="this.src='https://placehold.co/600x400/1a1a2e/white?text=The+Blaq+Falconz'">
                    <div class="position-absolute bottom-0 start-0 m-3 bg-warning text-dark rounded-3 p-2 px-3">
                        <i class="fas fa-calendar-alt me-1"></i> Est. 2018
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill">Our Story</span>
                <h2 class="display-6 fw-bold mb-3">We Are <span class="text-warning">The Blaq Falconz</span></h2>
                <p class="lead mb-3">A group of passionate musicians dedicated to creating authentic African music.</p>
                <p class="text-muted mb-4">Founded in 2018, The Blaq Falconz has grown from a small group of friends making music in a garage to one of Tanzania's most recognized music groups. Our sound blends traditional African rhythms with modern beats, creating a unique musical experience that resonates with fans across East Africa and beyond.</p>
                
                <div class="row g-3 mt-2">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-warning fs-4"></i>
                            <span>5+ Years Experience</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-warning fs-4"></i>
                            <span>50+ Hit Songs</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-warning fs-4"></i>
                            <span>10M+ Streams</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-warning fs-4"></i>
                            <span>100+ Live Shows</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mx-auto mb-4">
                        <i class="fas fa-bullseye text-warning fs-2"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Our Mission</h3>
                    <p class="text-muted mb-0">To create authentic, high-quality music that celebrates African culture while pushing creative boundaries and connecting with audiences worldwide.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mx-auto mb-4">
                        <i class="fas fa-eye text-warning fs-2"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Our Vision</h3>
                    <p class="text-muted mb-0">To become East Africa's leading music brand, recognized globally for artistic excellence and cultural impact.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-2">Core Values</span>
            <h2 class="display-6 fw-bold mb-2">What We Stand For</h2>
            <div class="mx-auto bg-warning" style="width: 60px; height: 3px;"></div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-3">
                    <div class="bg-dark rounded-circle d-inline-flex p-3 mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-music text-warning fs-2 mx-auto"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Authenticity</h5>
                    <p class="text-muted small">We stay true to our roots and create music that reflects our culture.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-3">
                    <div class="bg-dark rounded-circle d-inline-flex p-3 mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-users text-warning fs-2 mx-auto"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Community</h5>
                    <p class="text-muted small">We value our fans and build a strong, supportive community.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-3">
                    <div class="bg-dark rounded-circle d-inline-flex p-3 mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-star text-warning fs-2 mx-auto"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Excellence</h5>
                    <p class="text-muted small">We strive for perfection in every track we produce.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Milestones Section -->
<?php if (!empty($milestones)): ?>
<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-2">Journey</span>
            <h2 class="display-6 fw-bold mb-2">Our Milestones</h2>
            <div class="mx-auto bg-warning" style="width: 60px; height: 3px;"></div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($milestones as $milestone): ?>
            <div class="col-md-3 col-6">
                <div class="text-center">
                    <div class="bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <span class="display-6 fw-bold"><?= htmlspecialchars($milestone['year']) ?></span>
                    </div>
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($milestone['title']) ?></h6>
                    <small class="text-white-50"><?= htmlspecialchars($milestone['description']) ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Team Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-2">The Team</span>
            <h2 class="display-6 fw-bold mb-2">Meet The Artists</h2>
            <div class="mx-auto bg-warning" style="width: 60px; height: 3px;"></div>
            <p class="text-muted mt-2">The talented individuals behind the music</p>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($team_members)): ?>
                <?php foreach ($team_members as $member): ?>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm rounded-4 text-center hover-card overflow-hidden">
                        <img src="<?= APP_URL . '/assets/images/team/' . $member['image'] ?>" 
                             alt="<?= htmlspecialchars($member['name']) ?>"
                             class="card-img-top"
                             style="height: 250px; object-fit: cover;"
                             onerror="this.src='https://placehold.co/300x300/1a1a2e/white?text=Artist'">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($member['name']) ?></h6>
                            <small class="text-warning"><?= htmlspecialchars($member['role']) ?></small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm rounded-4 text-center hover-card overflow-hidden">
                        <img src="https://placehold.co/300x300/1a1a2e/white?text=Artist+1" class="card-img-top" style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">John M.</h6>
                            <small class="text-warning">Lead Vocalist</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm rounded-4 text-center hover-card overflow-hidden">
                        <img src="https://placehold.co/300x300/1a1a2e/white?text=Artist+2" class="card-img-top" style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">Sarah K.</h6>
                            <small class="text-warning">Guitarist</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm rounded-4 text-center hover-card overflow-hidden">
                        <img src="https://placehold.co/300x300/1a1a2e/white?text=Artist+3" class="card-img-top" style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">Mike P.</h6>
                            <small class="text-warning">Drummer</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm rounded-4 text-center hover-card overflow-hidden">
                        <img src="https://placehold.co/300x300/1a1a2e/white?text=Artist+4" class="card-img-top" style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">James R.</h6>
                            <small class="text-warning">Producer</small>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-2">Recognition</span>
            <h2 class="display-6 fw-bold mb-2">Awards & Achievements</h2>
            <div class="mx-auto bg-warning" style="width: 60px; height: 3px;"></div>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($achievements)): ?>
                <?php foreach ($achievements as $achievement): ?>
                <div class="col-md-4">
                    <div class="d-flex align-items-start gap-3 p-3 border rounded-3">
                        <i class="fas fa-trophy text-warning fs-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($achievement['title']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($achievement['year']) ?></small>
                            <p class="small text-muted mt-1 mb-0"><?= htmlspecialchars($achievement['description']) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-4">
                    <div class="d-flex align-items-start gap-3 p-3 border rounded-3">
                        <i class="fas fa-trophy text-warning fs-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Best New Artist</h6>
                            <small class="text-muted">2020</small>
                            <p class="small text-muted mt-1 mb-0">Tanzania Music Awards</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-start gap-3 p-3 border rounded-3">
                        <i class="fas fa-trophy text-warning fs-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Song of The Year</h6>
                            <small class="text-muted">2022</small>
                            <p class="small text-muted mt-1 mb-0">"Zanzibar" - East Africa Music Awards</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-start gap-3 p-3 border rounded-3">
                        <i class="fas fa-trophy text-warning fs-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Best Group</h6>
                            <small class="text-muted">2023</small>
                            <p class="small text-muted mt-1 mb-0">Tanzania Music Awards</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-warning">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h3 class="fw-bold text-dark mb-3">Join Our Journey</h3>
                <p class="text-dark mb-4">Follow us on social media and be part of the growing family</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="<?= INSTAGRAM_URL ?>" class="btn btn-dark rounded-circle" style="width: 45px; height: 45px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="<?= YOUTUBE_URL ?>" class="btn btn-dark rounded-circle" style="width: 45px; height: 45px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="<?= FACEBOOK_URL ?>" class="btn btn-dark rounded-circle" style="width: 45px; height: 45px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="<?= TWITTER_URL ?>" class="btn btn-dark rounded-circle" style="width: 45px; height: 45px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hover-card {
    transition: all 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}
</style>

<?php require_once '../includes/footer.php'; ?>