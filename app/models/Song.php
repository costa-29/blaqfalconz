<?php
// =============================================
// SONG MODEL
// =============================================

require_once APP_ROOT . '/app/models/Model.php';


class Song extends Model {
    protected $table = 'songs';
    protected $primaryKey = 'id';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get featured song (latest release)
    public function getFeatured() {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY release_date DESC LIMIT 1";
        $result = $this->db->query($sql)->getOne();
        return $result;
    }
    
    // Get latest songs (limited)
    public function getLatest($limit = 8) {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY release_date DESC LIMIT {$limit}";
        $result = $this->db->query($sql)->get();
        return $result;
    }
    
    // Get all active songs (for music catalogue)
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY release_date DESC";
        $result = $this->db->query($sql)->get();
        return $result;
    }
    
    // Get all active songs (alias of getAll)
    public function getAllActive() {
        return $this->getAll();
    }
    
    // Get site statistics
    public function getStats() {
        $total_songs = $this->db->query("SELECT COUNT(*) as count FROM {$this->table} WHERE is_active = 1")->getOne();
        $total_downloads = $this->db->query("SELECT SUM(download_count) as total FROM {$this->table}")->getOne();
        
        return [
            'total_songs' => $total_songs['count'] ?? 0,
            'total_downloads' => $total_downloads['total'] ?? 0,
            'total_fans' => 12500
        ];
    }
    
    // Get song by ID with details
    public function getSongDetails($id) {
        $sql = "SELECT s.*, 
                (SELECT COUNT(*) FROM payments WHERE song_id = s.id AND status = 'completed') as total_purchases
                FROM {$this->table} s 
                WHERE s.id = ? AND s.is_active = 1";
        
        $result = $this->db->query($sql)->bind('i', $id)->getOne();
        return $result;
    }
    
    // Get song by ID (simple)
    public function getById($id) {
        return $this->find($id);
    }
    
    // Increment download count
    public function incrementDownloadCount($id) {
        $sql = "UPDATE {$this->table} SET download_count = download_count + 1 WHERE id = ?";
        return $this->db->query($sql)->bind('i', $id)->execute();
    }
    
    // Search songs
    public function search($keyword) {
        $keyword = "%{$keyword}%";
        $sql = "SELECT * FROM {$this->table} 
                WHERE is_active = 1 
                AND (title LIKE ? OR artist_name LIKE ?) 
                ORDER BY release_date DESC";
        
        $result = $this->db->query($sql)->bind('ss', $keyword, $keyword)->get();
        return $result;
    }
    
    // Get songs by release year
    public function getByYear($year) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE is_active = 1 AND YEAR(release_date) = ? 
                ORDER BY release_date DESC";
        
        $result = $this->db->query($sql)->bind('i', $year)->get();
        return $result;
    }
    
    // Get recent releases (last 30 days)
    public function getRecentReleases() {
        $sql = "SELECT * FROM {$this->table} 
                WHERE is_active = 1 
                AND release_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) 
                ORDER BY release_date DESC";
        
        $result = $this->db->query($sql)->get();
        return $result;
    }
    
    // Get popular songs (most downloaded)
    public function getPopular($limit = 8) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE is_active = 1 
                ORDER BY download_count DESC 
                LIMIT {$limit}";
        
        $result = $this->db->query($sql)->get();
        return $result;
    }
    
    // Count total active songs
    public function countActive() {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE is_active = 1";
        $result = $this->db->query($sql)->getOne();
        return $result['total'] ?? 0;
    }
    
    // Get songs paginated
    public function getPaginated($page = 1, $perPage = 12) {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT * FROM {$this->table} 
                WHERE is_active = 1 
                ORDER BY release_date DESC 
                LIMIT {$perPage} OFFSET {$offset}";
        
        $result = $this->db->query($sql)->get();
        return $result;
    }
}
?>