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
    $stats['total_fans'] = 12500;
    return $stats;
}

function getTestimonials($limit = 3) {
    global $conn;
    // Check if table exists
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'testimonials'");
    if (mysqli_num_rows($table_check) == 0) {
        return [];
    }
    $query = mysqli_query($conn, "SELECT * FROM testimonials WHERE is_active = 1 ORDER BY id DESC LIMIT $limit");
    $testimonials = [];
    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $testimonials[] = $row;
        }
    }
    return $testimonials;
}

function getUpcomingEvents($limit = 2) {
    global $conn;
    // Check if table exists
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'events'");
    if (mysqli_num_rows($table_check) == 0) {
        return [];
    }
    $query = mysqli_query($conn, "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT $limit");
    $events = [];
    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $events[] = $row;
        }
    }
    return $events;
}

function getTeamMembers() {
    global $conn;
    // Check if table exists
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'team_members'");
    if (mysqli_num_rows($table_check) == 0) {
        return []; // Return empty array if table doesn't exist
    }
    $query = mysqli_query($conn, "SELECT * FROM team_members WHERE is_active = 1 ORDER BY position ASC");
    $members = [];
    if ($query && mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            $members[] = $row;
        }
    }
    return $members;
}

function getAchievements() {
    global $conn;
    // Check if table exists
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'achievements'");
    if (mysqli_num_rows($table_check) == 0) {
        return []; // Return empty array if table doesn't exist
    }
    $query = mysqli_query($conn, "SELECT * FROM achievements ORDER BY year DESC");
    $achievements = [];
    if ($query && mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            $achievements[] = $row;
        }
    }
    return $achievements;
}

function getMilestones() {
    global $conn;
    // Check if table exists
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'milestones'");
    if (mysqli_num_rows($table_check) == 0) {
        return []; // Return empty array if table doesn't exist
    }
    $query = mysqli_query($conn, "SELECT * FROM milestones ORDER BY year ASC");
    $milestones = [];
    if ($query && mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            $milestones[] = $row;
        }
    }
    return $milestones;
}
?>