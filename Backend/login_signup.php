<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

session_start();

// Include config and handle errors gracefully
try {
    require_once 'config.php';
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Database configuration error"]);
    exit();
}

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

class Auth {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function register($name, $email, $password) {
        try {
            // Validate input
            if (empty($name) || empty($email) || empty($password)) {
                return ["success" => false, "message" => "All fields are required"];
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ["success" => false, "message" => "Invalid email format"];
            }
            
            if (strlen($password) < 6) {
                return ["success" => false, "message" => "Password must be at least 6 characters"];
            }
            
            // Check if user already exists
            $check_stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
            if (!$check_stmt) {
                return ["success" => false, "message" => "Database error: " . $this->conn->error];
            }
            
            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            
            if ($result->num_rows > 0) {
                return ["success" => false, "message" => "User already exists with this email"];
            }
            
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $username = strtolower(str_replace(' ', '', $name)) . rand(100, 999);
            
            // Insert user
            $stmt = $this->conn->prepare("INSERT INTO users (username, email, password, name, created_at) VALUES (?, ?, ?, ?, NOW())");
            if (!$stmt) {
                return ["success" => false, "message" => "Database error: " . $this->conn->error];
            }
            
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $name);
            
            if ($stmt->execute()) {
                return ["success" => true, "message" => "Registration successful!"];
            } else {
                return ["success" => false, "message" => "Registration failed"];
            }
        } catch (Exception $e) {
            return ["success" => false, "message" => "Error: " . $e->getMessage()];
        }
    }
    
    public function login($email, $password) {
        try {
            // Validate input
            if (empty($email) || empty($password)) {
                return ["success" => false, "message" => "Email and password are required"];
            }
            
            // Get user by email - CHANGE 1: Added 'role' to SELECT
            $stmt = $this->conn->prepare("SELECT id, username, email, password, name as full_name, role FROM users WHERE email = ?");
            if (!$stmt) {
                return ["success" => false, "message" => "Database error: " . $this->conn->error];
            }
            
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                return ["success" => false, "message" => "User does not exist"];
            }
            
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['logged_in'] = true;
                $_SESSION['user_role'] = $user['role']; // CHANGE 2: Added user role to session
                
                // Update last login
                $update_stmt = $this->conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $update_stmt->bind_param("i", $user['id']);
                $update_stmt->execute();
                
                return [
                    "success" => true,
                    "message" => "Login successful!",
                    "user" => [
                        "id" => $user['id'],
                        "name" => $user['full_name'],
                        "email" => $user['email'],
                        "username" => $user['username'],
                        "role" => $user['role'] // Optional: return role in response
                    ]
                ];
            } else {
                return ["success" => false, "message" => "Incorrect password"];
            }
        } catch (Exception $e) {
            return ["success" => false, "message" => "Error: " . $e->getMessage()];
        }
    }
}

// Main request handling
try {
    // Get JSON input
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    
    if ($data === null) {
        echo json_encode(["success" => false, "message" => "Invalid JSON data"]);
        exit();
    }
    
    $auth = new Auth($conn);
    
    if (isset($data['action'])) {
        switch ($data['action']) {
            case 'register':
                if (isset($data['name']) && isset($data['email']) && isset($data['password'])) {
                    $response = $auth->register($data['name'], $data['email'], $data['password']);
                } else {
                    $response = ["success" => false, "message" => "Missing required fields for registration"];
                }
                break;
                
            case 'login':
                if (isset($data['email']) && isset($data['password'])) {
                    $response = $auth->login($data['email'], $data['password']);
                } else {
                    $response = ["success" => false, "message" => "Email and password required"];
                }
                break;
                
            default:
                $response = ["success" => false, "message" => "Invalid action"];
        }
    } else {
        $response = ["success" => false, "message" => "No action specified"];
    }
    
    echo json_encode($response);
    
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
}

// Close connection
if (isset($conn)) {
    $conn->close();
}
?>