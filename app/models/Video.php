<?php
// =============================================
// VIDEO MODEL
// =============================================

require_once APP_ROOT . '/app/models/Model.php';

class Video extends Model {
    protected $table = 'videos';
    protected $primaryKey = 'id';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get all active videos
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY release_date DESC";
        $result = $this->db->query($sql)->get();
        return $result;
    }
    
    // Get latest videos
    public function getLatest($limit = 6) {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY release_date DESC LIMIT {$limit}";
        $result = $this->db->query($sql)->get();
        return $result;
    }
    
    // Get video by ID
    public function getById($id) {
        return $this->find($id);
    }
    
    // Increment view count
    public function incrementViews($id) {
        $sql = "UPDATE {$this->table} SET views = views + 1 WHERE id = ?";
        return $this->db->query($sql)->bind('i', $id)->execute();
    }
}
?>