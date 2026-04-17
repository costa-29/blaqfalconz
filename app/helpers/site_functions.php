<?php
// =============================================
// SITE FUNCTIONS - All database queries here
// =============================================

function getFeaturedSong() {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM songs WHERE is_active = 1 ORDER BY release_date DESC LIMIT 1");
    return mysqli_fetch_assoc($query);
}

function getLatestSongs($limit = 8) {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM songs WHERE is_active = 1 ORDER BY release_date DESC LIMIT $limit");
    $songs = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $songs[] = $row;
    }
    return $songs;
}

function getSiteStats() {
    global $conn;
    $stats = [];
    $total_songs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM songs WHERE is_active = 1"));
    $total_downloads = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(download_count) as total FROM songs"));
    $stats['total_songs'] = $total_songs['count'] ?? 0;
    $stats['total_downloads'] = $total_downloads['total'] ?? 0;
    $stats['total_fans'] = 12500; // Can be dynamic from subscribers table
    return $stats;
}

function getTestimonials($limit = 3) {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM testimonials WHERE is_active = 1 ORDER BY id DESC LIMIT $limit");
    $testimonials = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $testimonials[] = $row;
    }
    return $testimonials;
}

function getUpcomingEvents($limit = 2) {
    global $conn;
    $query = mysqli_query($conn, "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT $limit");
    $events = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $events[] = $row;
    }
    return $events;
}
?>