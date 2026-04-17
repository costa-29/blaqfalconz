<?php
// =============================================
// public/music.php - MUSIC CATALOGUE PAGE
// =============================================

// Set page variables BEFORE including header
$current_page = 'music';
$page_title = 'Music Catalogue';

require_once '../includes/header.php';
require_once '../includes/navbar.php';

// Data inatoka kwa Controller
// $songs zinatoka kwa Controller
?>

<!-- Hero Section -->
<section class="page-hero position-relative text-white" style="min-height: 40vh; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0f3460 100%);">
    <div class="container h-100 py-5">
        <div class="row h-100 align-items-center text-center">
            <div class="col-lg-8 mx-auto">
                <h1 class="display-4 fw-bold mb-3">Music <span class="text-warning">Catalogue</span></h1>
                <div class="mx-auto bg-warning" style="width: 80px; height: 3px; border-radius: 2px;"></div>
                <p class="lead mt-4 text-white-50">Discover all our songs and albums</p>
            </div>
        </div>
    </div>
</section>

<!-- Filter/Search Section -->
<section class="py-4 bg-light border-bottom">
    <div class="container">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Search songs..." onkeyup="filterSongs()">
                </div>
            </div>
            <div class="col-md-3">
                <select id="sortSelect" class="form-select" onchange="sortSongs()">
                    <option value="newest">Latest Releases</option>
                    <option value="oldest">Oldest First</option>
                    <option value="price_low">Price: Low to High</option>
                    <option value="price_high">Price: High to Low</option>
                    <option value="az">A to Z</option>
                    <option value="za">Z to A</option>
                </select>
            </div>
            <div class="col-md-5 text-md-end">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-warning active" id="gridView" onclick="setView('grid')">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <button type="button" class="btn btn-outline-warning" id="listView" onclick="setView('list')">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Songs Catalogue Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4" id="songsContainer">
            <?php if (!empty($songs)): ?>
                <?php foreach ($songs as $index => $song): ?>
                <div class="col-md-6 col-lg-4 song-item" data-title="<?= strtolower(htmlspecialchars($song['title'])) ?>" data-price="<?= $song['price'] ?>" data-date="<?= $song['release_date'] ?>" data-name="<?= strtolower(htmlspecialchars($song['title'])) ?>">
                    <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                        <div class="row g-0">
                            <div class="col-4">
                                <div class="position-relative h-100">
                                    <img src="<?= APP_URL ?>/public/uploads/covers/<?= $song['cover_image'] ?>" 
                                         alt="<?= htmlspecialchars($song['title']) ?>"
                                         class="img-fluid h-100 w-100 object-fit-cover"
                                         style="object-fit: cover; min-height: 150px;"
                                         onerror="this.src='https://placehold.co/300x300/1a1a2e/white?text=No+Cover'">
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-warning text-dark rounded-pill px-2 py-1 small">
                                            <i class="fas fa-music me-1"></i> New
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($song['title']) ?></h5>
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-user me-1"></i> The Blaq Falconz
                                    </p>
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-calendar-alt me-1"></i> <?= date('M d, Y', strtotime($song['release_date'])) ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="text-warning fw-bold fs-5"><?= number_format($song['price']) ?> TZS</span>
                                        <div class="btn-group">
                                            <button onclick="openPayment('<?= htmlspecialchars($song['title']) ?>', <?= $song['price'] ?>)" 
                                                    class="btn btn-warning btn-sm rounded-pill px-3">
                                                <i class="fas fa-shopping-cart me-1"></i> Buy
                                            </button>
                                            <button onclick="previewSong('<?= htmlspecialchars($song['title']) ?>', '<?= $song['audio_file'] ?>')" 
                                                    class="btn btn-outline-secondary btn-sm rounded-pill ms-2">
                                                <i class="fas fa-play me-1"></i> Preview
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>No songs available yet. Check back soon!
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if (!empty($songs) && count($songs) > 9): ?>
        <div class="text-center mt-5">
            <nav>
                <ul class="pagination justify-content-center" id="pagination">
                    <li class="page-item disabled"><a class="page-link" href="#" onclick="return false;">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#" onclick="return false;">1</a></li>
                    <li class="page-item"><a class="page-link" href="#" onclick="return false;">2</a></li>
                    <li class="page-item"><a class="page-link" href="#" onclick="return false;">3</a></li>
                    <li class="page-item"><a class="page-link" href="#" onclick="return false;">Next</a></li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Support Section -->
<section class="py-5" style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <i class="fas fa-headphones text-warning display-6 mb-3"></i>
                <h3 class="fw-bold text-white mb-2">Need Help?</h3>
                <p class="text-white-50 mb-4">Contact us for any assistance with your purchase</p>
                <a href="<?= APP_URL ?>/public/index.php?page=contact" class="btn btn-warning rounded-pill px-4">
                    Contact Support <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title">
                    <i class="fas fa-music text-warning me-2"></i> 
                    <span id="previewTitle">Song Preview</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="audio-player mb-3">
                                    </div>
                <p class="text-muted small">Full version available after purchase</p>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-warning" id="buyFromPreview">Buy Now</button>
            </div>
        </div>
    </div>
</div>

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
.object-fit-cover {
    object-fit: cover;
}
.song-item {
    transition: all 0.3s ease;
}
.list-view .song-item {
    width: 100%;
}
.list-view .card .row {
    flex-direction: row;
}
</style>

<script>
let currentSongTitle = '';
let currentSongPrice = 0;

function filterSongs() {
    let input = document.getElementById('searchInput');
    let filter = input.value.toLowerCase();
    let songs = document.getElementsByClassName('song-item');
    
    for (let i = 0; i < songs.length; i++) {
        let title = songs[i].getAttribute('data-title');
        if (title.indexOf(filter) > -1) {
            songs[i].style.display = '';
        } else {
            songs[i].style.display = 'none';
        }
    }
}

function sortSongs() {
    let sortValue = document.getElementById('sortSelect').value;
    let container = document.getElementById('songsContainer');
    let songs = Array.from(document.getElementsByClassName('song-item'));
    
    songs.sort(function(a, b) {
        if (sortValue === 'newest') {
            return new Date(b.getAttribute('data-date')) - new Date(a.getAttribute('data-date'));
        } else if (sortValue === 'oldest') {
            return new Date(a.getAttribute('data-date')) - new Date(b.getAttribute('data-date'));
        } else if (sortValue === 'price_low') {
            return parseInt(a.getAttribute('data-price')) - parseInt(b.getAttribute('data-price'));
        } else if (sortValue === 'price_high') {
            return parseInt(b.getAttribute('data-price')) - parseInt(a.getAttribute('data-price'));
        } else if (sortValue === 'az') {
            return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
        } else if (sortValue === 'za') {
            return b.getAttribute('data-name').localeCompare(a.getAttribute('data-name'));
        }
        return 0;
    });
    
    songs.forEach(song => container.appendChild(song));
}

function setView(view) {
    let container = document.getElementById('songsContainer');
    if (view === 'list') {
        container.classList.add('list-view');
        document.getElementById('gridView').classList.remove('active');
        document.getElementById('listView').classList.add('active');
    } else {
        container.classList.remove('list-view');
        document.getElementById('gridView').classList.add('active');
        document.getElementById('listView').classList.remove('active');
    }
}

function previewSong(title, audioFile) {
    document.getElementById('previewTitle').innerText = title;
    document.getElementById('buyFromPreview').setAttribute('onclick', `openPayment('${title}', ${currentSongPrice})`);
    let modal = new bootstrap.Modal(document.getElementById('previewModal'));
    modal.show();
}

function openPayment(title, price) {
    currentSongTitle = title;
    currentSongPrice = price;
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