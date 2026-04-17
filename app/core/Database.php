<?php
// =============================================
// DATABASE CLASS (PDO + MySQLi Wrapper)
// =============================================

// Make sure constants are loaded
if (!defined('DB_HOST')) {
    require_once __DIR__ . '/../config/database.php';
}

class Database {
    private static $instance = null;
    private $connection;
    private $stmt;
    
    private function __construct() {
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->connection->connect_error) {
                throw new Exception("Connection failed: " . $this->connection->connect_error);
            }
            
            $this->connection->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Database Error: " . $e->getMessage());
        }
    }
    
    // Singleton pattern
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    // Get connection
    public function getConnection() {
        return $this->connection;
    }
    
    // Prepare query
    public function query($sql) {
        $this->stmt = $this->connection->prepare($sql);
        return $this;
    }
    
    // Bind parameters
    public function bind($types, ...$params) {
        $this->stmt->bind_param($types, ...$params);
        return $this;
    }
    
    // Execute
    public function execute() {
        return $this->stmt->execute();
    }
    
    // Get result as associative array
    public function get() {
        $this->execute();
        $result = $this->stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Get single row
    public function getOne() {
        $this->execute();
        $result = $this->stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Get insert ID
    public function lastInsertId() {
        return $this->connection->insert_id;
    }
    
    // Get affected rows
    public function affectedRows() {
        return $this->stmt->affected_rows;
    }
    
    // Simple select
    public function select($table, $columns = '*', $where = null, $params = []) {
        $sql = "SELECT {$columns} FROM {$table}";
        
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        
        $this->query($sql);
        
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $this->bind($types, ...$params);
        }
        
        return $this->get();
    }
    
    // Simple insert
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $this->query($sql);
        
        $types = '';
        $values = [];
        foreach ($data as $key => $value) {
            $types .= $this->getParamType($value);
            $values[] = $value;
        }
        
        $this->bind($types, ...$values);
        $this->execute();
        
        return $this->lastInsertId();
    }
    
    // Simple update
    public function update($table, $data, $where, $whereParams = []) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "{$key} = ?";
        }
        
        $sql = "UPDATE {$table} SET " . implode(', ', $set) . " WHERE {$where}";
        $this->query($sql);
        
        $types = '';
        $values = [];
        
        foreach ($data as $key => $value) {
            $types .= $this->getParamType($value);
            $values[] = $value;
        }
        
        foreach ($whereParams as $param) {
            $types .= $this->getParamType($param);
            $values[] = $param;
        }
        
        $this->bind($types, ...$values);
        $this->execute();
        
        return $this->affectedRows();
    }
    
    // Simple delete
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        $this->query($sql);
        
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $this->bind($types, ...$params);
        }
        
        $this->execute();
        return $this->affectedRows();
    }
    
    // Get parameter type
    private function getParamType($value) {
        if (is_int($value)) return 'i';
        if (is_float($value)) return 'd';
        if (is_string($value)) return 's';
        return 'b';
    }
    
    // Begin transaction
    public function beginTransaction() {
        $this->connection->begin_transaction();
    }
    
    // Commit transaction
    public function commit() {
        $this->connection->commit();
    }
    
    // Rollback transaction
    public function rollback() {
        $this->connection->rollback();
    }
    
    // Close connection
    public function close() {
        if ($this->stmt) {
            $this->stmt->close();
        }
        $this->connection->close();
    }
}
?>