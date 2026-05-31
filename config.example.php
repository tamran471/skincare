<?php
// Copy this file to config.php and fill in your local database credentials.
$host = 'localhost';
$username = 'root';
$password = 'your_database_password';
$database = 'derma_care';

try {
    $conn = new mysqli($host, $username, $password, $database);
    if ($conn->connect_error) {
        throw new Exception('Connection failed: ' . $conn->connect_error);
    }
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}
?>
