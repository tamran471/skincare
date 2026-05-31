<?php
// Copy this file to Backend/config.php and fill in your local database credentials.
class Database {
    private $host = 'localhost';
    private $username = 'root';
    private $password = 'your_database_password';
    private $database = 'derma_care';
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        if ($this->conn->connect_error) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Database connection failed: ' . $this->conn->connect_error
            ]);
            exit();
        }
        $this->conn->set_charset('utf8mb4');
    }
}

$database = new Database();
$conn = $database->conn;

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
