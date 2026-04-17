<?php
// =============================================
// BASE MODEL
// =============================================

// Database iko kwenye folder ya core, sio models
require_once __DIR__ . '/../core/Database.php';

class Model {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Get all records
    public function all($orderBy = null, $limit = null) {
        $sql = "SELECT * FROM {$this->table}";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        $result = $this->db->query($sql)->get();
        return $result;
    }
    
    // Find by ID
    public function find($id) {
        $result = $this->db->select($this->table, '*', "{$this->primaryKey} = ?", [$id]);
        return $result[0] ?? null;
    }
    
    // Find by column
    public function where($column, $value) {
        $result = $this->db->select($this->table, '*', "{$column} = ?", [$value]);
        return $result;
    }
    
    // Create new record
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    // Update record
    public function update($id, $data) {
        return $this->db->update($this->table, $data, "{$this->primaryKey} = ?", [$id]);
    }
    
    // Delete record
    public function delete($id) {
        return $this->db->delete($this->table, "{$this->primaryKey} = ?", [$id]);
    }
    
    // Count records
    public function count($where = null, $params = []) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        
        $this->db->query($sql);
        
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $this->db->bind($types, ...$params);
        }
        
        $result = $this->db->getOne();
        return $result['total'] ?? 0;
    }
    
    // Paginate
    public function paginate($page = 1, $perPage = 10, $orderBy = null) {
        $offset = ($page - 1) * $perPage;
        $total = $this->count();
        
        $sql = "SELECT * FROM {$this->table}";
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";
        
        $data = $this->db->query($sql)->get();
        
        return [
            'data' => $data,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage)
        ];
    }
}
?>