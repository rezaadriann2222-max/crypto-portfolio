<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'crypto_portfolio');

class Database {
    private static $instance = null;
    private $conn;
    private function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->conn->connect_error) {
            die(json_encode(['success'=>false,'message'=>'DB Error: '.$this->conn->connect_error]));
        }
        $this->conn->set_charset('utf8mb4');
    }
    public static function getInstance(): Database {
        if (!self::$instance) self::$instance = new Database();
        return self::$instance;
    }
    public function getConn(): mysqli { return $this->conn; }
    public function prepareAndExecute(string $sql, string $types, array $params) {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt;
    }
    public function getLastId(): int { return $this->conn->insert_id; }
    public function getAffectedRows(): int { return $this->conn->affected_rows; }
}
