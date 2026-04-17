<?php
// =============================================
// public/videos.php - VIDEOS PAGE
// =============================================

// Set page variables BEFORE including header
$current_page = 'videos';
$page_title = 'Videos';

require_once '../includes/header.php';
require_once '../includes/navbar.php';

// Data inatoka kwa Controller
// $videos zinatoka kwa Controller
?>

<!-- Hero Section -->
<section class="page-hero position-relative text-white" style="min-height: 40vh; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0f3460 100%);">
    <div class="container h-100 py-5">
        <div class="row h-100 align-items-center text-center">
            <div class="col-lg-8 mx-auto">
                <h1 class="display-4 fw-bold mb-3">Music <span class="text-warning">Videos</span></h1>
                <div class="mx-auto bg-warning" style="width: 80px; height: 3px; border-radius: 2px;"></div>
                <p class="lead mt-4 text-white-50">Watch the latest music videos from The Blaq Falconz</p>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="py-4 bg-light border-bottom">
    <div class="container">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" id="searchVideo" class="form-control border-start-0" placeholder="Search videos..." onkeyup="filterVideos()">
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-warning active" id="gridView" onclick="setView('grid')">
                        <i class="fas fa-th-large"></i> Grid
                    </button>
                    <button type="button" class="btn btn-outline-warning" id="listView" onclick="setView('list')">
                        <i class="fas fa-list"></i> List
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Videos Section -->
<section class="py-5 bg-white">
    <div class="container">
        <?php if (!empty($videos)): ?>
            <div class="row g-4" id="videosContainer">
                <?php foreach ($videos as $index => $video): ?>
                <div class="col-md-6 col-lg-4 video-item" data-title="<?= strtolower(htmlspecialchars($video['title'])) ?>">
                    <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                        <!-- Video Thumbnail -->
                        <div class="position-relative overflow-hidden" style="cursor: pointer;" onclick="playVideo('<?= $video['id'] ?>', '<?= htmlspecialchars($video['title']) ?>', '<?= $video['video_url'] ?>')">
                            <img src="<?= $video['thumbnail'] ?? APP_URL . '/assets/images/video-placeholder.jpg' ?>" 
                                 alt="<?= htmlspecialchars($video['title']) ?>"
                                 class="card-img-top"
                                 style="height: 220px; object-fit: cover; transition: transform 0.3s;">
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <div class="bg-dark bg-opacity-75 rounded-circle p-3">
                                    <i class="fas fa-play text-warning fs-3"></i>
                                </div>
                            </div>
                            <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-to-t">
                                <small class="text-white-50">
                                    <i class="fas fa-eye me-1"></i> <?= number_format($video['views'] ?? 0) ?> views
                                </small>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($video['title']) ?></h5>
                            <p class="text-muted small mb-3">
                                <i class="fas fa-user me-1"></i> The Blaq Falconz
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted small">
                                    <i class="fas fa-calendar-alt me-1"></i> <?= date('M d, Y', strtotime($video['release_date'])) ?>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary rounded-circle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="#" onclick="playVideo('<?= $video['id'] ?>', '<?= htmlspecialchars($video['title']) ?>', '<?= $video['video_url'] ?>')">
                                            <i class="fas fa-play me-2"></i> Play Now
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="shareVideo('<?= htmlspecialchars($video['title']) ?>', '<?= $video['video_url'] ?>')">
                                            <i class="fas fa-share-alt me-2"></i> Share
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="downloadVideo('<?= $video['id'] ?>', '<?= htmlspecialchars($video['title']) ?>', <?= $video['price'] ?? 0 ?>)">
                                            <i class="fas fa-download me-2"></i> Download
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if (($total_pages ?? 0) > 1): ?>
            <div class="text-center mt-5">
                <nav>
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=videos&p=<?= $current_page - 1 ?>">Previous</a>
                        </li>
                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= ($current_page == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=videos&p=<?= $i ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                        <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=videos&p=<?= $current_page + 1 ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="text-center py-5">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>No videos available yet. Check back soon!
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Video Player Modal -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white" id="videoModalTitle">
                    <i class="fas fa-video text-warning me-2"></i> 
                    <span id="videoTitle">Video Player</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="videoFrame" src="" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-warning" id="downloadVideoBtn">
                    <i class="fas fa-download me-2"></i> Download Video
                </button>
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
.hover-card:hover img {
    transform: scale(1.05);
}
.bg-gradient-to-t {
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
}
.video-item {
    transition: all 0.3s ease;
}
.list-view .video-item {
    width: 100%;
}
</style>

<script>
let currentVideoId = '';
let currentVideoTitle = '';
let currentVideoPrice = 0;

function filterVideos() {
    let input = document.getElementById('searchVideo');
    let filter = input.value.toLowerCase();
    let videos = document.getElementsByClassName('video-item');
    
    for (let i = 0; i < videos.length; i++) {
        let title = videos[i].getAttribute('data-title');
        if (title.indexOf(filter) > -1) {
            videos[i].style.display = '';
        } else {
            videos[i].style.display = 'none';
        }
    }
}

function setView(view) {
    let container = document.getElementById('videosContainer');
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

function playVideo(id, title, videoUrl) {
    currentVideoId = id;
    currentVideoTitle = title;
    document.getElementById('videoTitle').innerText = title;
    
    // Handle different video sources (YouTube, local, etc.)
    let embedUrl = videoUrl;
    if (videoUrl.includes('youtube.com/watch?v=')) {
        let videoId = videoUrl.split('v=')[1];
        embedUrl = 'https://www.youtube.com/embed/' + videoId;
    } else if (videoUrl.includes('youtu.be/')) {
        let videoId = videoUrl.split('youtu.be/')[1];
        embedUrl = 'https://www.youtube.com/embed/' + videoId;
    } else if (videoUrl.includes('vimeo.com/')) {
        let videoId = videoUrl.split('vimeo.com/')[1];
        embedUrl = 'https://player.vimeo.com/video/' + videoId;
    }
    
    document.getElementById('videoFrame').src = embedUrl;
    
    let modal = new bootstrap.Modal(document.getElementById('videoModal'));
    modal.show();
}

function shareVideo(title, videoUrl) {
    if (navigator.share) {
        navigator.share({
            title: title,
            text: 'Check out this video from The Blaq Falconz',
            url: videoUrl
        });
    } else {
        // Copy to clipboard
        navigator.clipboard.writeText(videoUrl);
        alert('Link copied to clipboard!');
    }
}

function downloadVideo(id, title, price) {
    if (price > 0) {
        currentVideoTitle = title;
        currentVideoPrice = price;
        openPayment(title, price);
    } else {
        // Free download
        window.location.href = '<?= APP_URL ?>/download-video.php?id=' + id;
    }
}

function openPayment(title, price) {
    document.getElementById('modalTitle').innerText = 'Complete Payment';
    document.getElementById('songLabel').innerText = title;
    document.getElementById('modalPrice').innerText = Number(price).toLocaleString();
    document.getElementById('payModal').classList.remove('d-none');
}

function closePayment() {
    document.getElementById('payModal').classList.add('d-none');
}

// Clear video iframe when modal closes
document.getElementById('videoModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('videoFrame').src = '';
});

// Set download button in modal
document.getElementById('downloadVideoBtn').onclick = function() {
    downloadVideo(currentVideoId, currentVideoTitle, currentVideoPrice);
};
</script>

<?php require_once '../includes/footer.php'; ?>