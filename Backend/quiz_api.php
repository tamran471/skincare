<?php
// Backend/quiz_api.php - MySQLi VERSION
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

session_start();

// For debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check authentication
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode([
        "success" => false, 
        "message" => "Unauthorized. Please login first."
    ]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Include config
require_once 'config.php';

// Get JSON input
$input = file_get_contents("php://input");

if (empty($input)) {
    echo json_encode(["success" => false, "message" => "No data received"]);
    exit();
}

$data = json_decode($input, true);

if ($data === null) {
    echo json_encode(["success" => false, "message" => "Invalid JSON data"]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($data['quiz_data'])) {
        try {
            $quiz_data = $data['quiz_data'];
            
            // Analyze skin type
            $skin_type = analyzeSkinType($quiz_data);
            
            // Prepare data for database
            $concerns = isset($quiz_data['concerns']) && is_array($quiz_data['concerns']) 
                ? implode(', ', $quiz_data['concerns']) 
                : (isset($quiz_data['concerns']) ? $quiz_data['concerns'] : '');
                
            $allergies = isset($quiz_data['allergies']) && is_array($quiz_data['allergies'])
                ? implode(', ', $quiz_data['allergies'])
                : (isset($quiz_data['allergies']) ? $quiz_data['allergies'] : '');
                
            $current_routine = isset($quiz_data['routine']) ? $quiz_data['routine'] : '';
            
            $skin_goals = isset($quiz_data['goals']) && is_array($quiz_data['goals'])
                ? implode(', ', $quiz_data['goals'])
                : (isset($quiz_data['goals']) ? $quiz_data['goals'] : '');
            
            // Save to user_skin_profile table
            $query = "INSERT INTO user_skin_profile 
                (user_id, skin_type, concerns, allergies, current_routine, skin_goals) 
                VALUES (?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                skin_type = VALUES(skin_type),
                concerns = VALUES(concerns),
                allergies = VALUES(allergies),
                current_routine = VALUES(current_routine),
                skin_goals = VALUES(skin_goals)";
            
            $stmt = $conn->prepare($query);
            $stmt->bind_param(
                "isssss", 
                $user_id, 
                $skin_type, 
                $concerns, 
                $allergies, 
                $current_routine, 
                $skin_goals
            );
            
            if (!$stmt->execute()) {
                throw new Exception("Database insert failed: " . $stmt->error);
            }
            
            // Also update main users table
            $update_query = "UPDATE users SET skin_type = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_query);
            $update_stmt->bind_param("si", $skin_type, $user_id);
            $update_stmt->execute();
            
            echo json_encode([
                "success" => true, 
                "message" => "Quiz completed! Profile created successfully.",
                "profile" => [
                    "skin_type" => $skin_type,
                    "concerns" => $concerns,
                    "goals" => $skin_goals,
                    "user_id" => $user_id
                ]
            ]);
            
        } catch (Exception $e) {
            echo json_encode([
                "success" => false, 
                "message" => "Error saving profile: " . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "No quiz data provided"]);
    }
}

// Function to analyze skin type from quiz
function analyzeSkinType($quiz_data) {
    $skin_type_map = [
        'Oily' => 0,
        'Dry' => 0,
        'Combination' => 0,
        'Sensitive' => 0,
        'Normal' => 0
    ];
    
    // Simple analysis logic
    if (isset($quiz_data['skin_feel'])) {
        if ($quiz_data['skin_feel'] === 'greasy') $skin_type_map['Oily'] += 3;
        if ($quiz_data['skin_feel'] === 'tight') $skin_type_map['Dry'] += 3;
        if ($quiz_data['skin_feel'] === 'balanced') $skin_type_map['Normal'] += 3;
        if ($quiz_data['skin_feel'] === 'combination') $skin_type_map['Combination'] += 3;
    }
    
    if (isset($quiz_data['shine_time'])) {
        if ($quiz_data['shine_time'] === '1hour') $skin_type_map['Oily'] += 2;
        if ($quiz_data['shine_time'] === '4hours') $skin_type_map['Combination'] += 2;
        if ($quiz_data['shine_time'] === 'none') $skin_type_map['Dry'] += 2;
    }
    
    if (isset($quiz_data['pores'])) {
        if ($quiz_data['pores'] === 'large') $skin_type_map['Oily'] += 1;
        if ($quiz_data['pores'] === 'small') $skin_type_map['Dry'] += 1;
        if ($quiz_data['pores'] === 'mixed') $skin_type_map['Combination'] += 1;
    }
    
    // Return the skin type with highest score
    arsort($skin_type_map);
    return key($skin_type_map);
}
?>