<?php
// Don't set headers here - let the calling script handle it
// This prevents "headers already sent" errors

// Include config file
require_once 'config.php';

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        $this->host = DB_HOST;
        $this->db_name = DB_NAME;
        $this->username = DB_USER;
        $this->password = DB_PASS;
    }

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8mb4");
        } catch(PDOException $exception) {
            // Don't output errors here - let the calling script handle it
            // This prevents HTML output before JSON headers
            $this->conn = null;
            if (defined('DEBUG') && DEBUG) {
                error_log("Database connection error: " . $exception->getMessage());
            }
        }
        return $this->conn;
    }
}
?>
