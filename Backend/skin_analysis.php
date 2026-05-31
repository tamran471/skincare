<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

session_start();
require_once 'config.php';

class SkinAnalysis {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    // Save skin analysis to database
    public function saveAnalysis($user_id, $skin_type, $concerns, $analysis_results) {
        try {
            $stmt = $this->conn->prepare("INSERT INTO skin_analysis (user_id, skin_type, concerns, analysis_results, analyzed_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("isss", $user_id, $skin_type, $concerns, $analysis_results);
            
            if ($stmt->execute()) {
                // Also update user's skin type in users table
                $update_stmt = $this->conn->prepare("UPDATE users SET skin_type = ? WHERE id = ?");
                $update_stmt->bind_param("si", $skin_type, $user_id);
                $update_stmt->execute();
                
                return ["success" => true, "message" => "Analysis saved successfully"];
            } else {
                return ["success" => false, "message" => "Failed to save analysis"];
            }
        } catch (Exception $e) {
            return ["success" => false, "message" => "Error: " . $e->getMessage()];
        }
    }
    
    // Get user's analysis history
    public function getAnalysisHistory($user_id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM skin_analysis WHERE user_id = ? ORDER BY analyzed_at DESC");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            $analysis_history = [];
            while ($row = $result->fetch_assoc()) {
                // Format date
                $row['formatted_date'] = date('M j, Y g:i A', strtotime($row['analyzed_at']));
                $analysis_history[] = $row;
            }
            
            return ["success" => true, "data" => $analysis_history];
        } catch (Exception $e) {
            return ["success" => false, "message" => "Error: " . $e->getMessage()];
        }
    }
}

// Handle requests
$method = $_SERVER['REQUEST_METHOD'];
$skinAnalysis = new SkinAnalysis($conn);

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (isset($data['action']) && $data['action'] === 'save_analysis' && $user_id > 0) {
        $response = $skinAnalysis->saveAnalysis(
            $user_id,
            $data['skin_type'] ?? '',
            $data['concerns'] ?? '',
            $data['analysis_results'] ?? ''
        );
    } else {
        $response = ["success" => false, "message" => "Invalid request"];
    }
} elseif ($method === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_history' && $user_id > 0) {
    $response = $skinAnalysis->getAnalysisHistory($user_id);
} else {
    $response = ["success" => false, "message" => "Method not allowed"];
}

echo json_encode($response);
$conn->close();
?>