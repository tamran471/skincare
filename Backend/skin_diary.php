<?php
// Backend/skin_diary.php - FIXED MySQLi VERSION
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

session_start();

// Check authentication
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Unauthorized. Please login first."]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Include config
require_once 'config.php';

// Get JSON input
$input = file_get_contents("php://input");

// Log for debugging
error_log("Skin Diary API Input: " . $input);
error_log("User ID: " . $user_id);

// Default response
$response = ["success" => false, "message" => "Invalid request"];

// Check if we have input data
if (!empty($input)) {
    $data = json_decode($input, true);
    
    if ($data === null) {
        $response = ["success" => false, "message" => "Invalid JSON data"];
    } elseif (isset($data['action'])) {
        try {
            switch ($data['action']) {
                // ============================================
                // SAVE DIARY ENTRY - MAIN FIX
                // ============================================
                case 'save_entry':
                    // Validate required fields
                    $entry_date = isset($data['entry_date']) ? $data['entry_date'] : date('Y-m-d');
                    
                    // Get all fields with proper validation
                    $hydration = isset($data['hydration']) ? intval($data['hydration']) : null;
                    $acne = isset($data['acne']) ? intval($data['acne']) : null;
                    $redness = isset($data['redness']) ? intval($data['redness']) : null;
                    $texture = isset($data['texture']) ? intval($data['texture']) : null;
                    $oiliness = isset($data['oiliness']) ? intval($data['oiliness']) : null;
                    
                    $sleep = isset($data['sleep']) && $data['sleep'] !== '' ? floatval($data['sleep']) : null;
                    $stress = isset($data['stress']) ? intval($data['stress']) : null;
                    $diet = isset($data['diet']) ? intval($data['diet']) : null;
                    
                    $weather = isset($data['weather']) ? trim($data['weather']) : '';
                    $menstrual = isset($data['menstrual']) ? trim($data['menstrual']) : '';
                    $notes = isset($data['notes']) ? trim($data['notes']) : '';
                    
                    // Validate ratings are between 1-10
                    $ratings = [$hydration, $acne, $redness, $texture, $oiliness, $stress, $diet];
                    foreach ($ratings as $rating) {
                        if ($rating !== null && ($rating < 1 || $rating > 10)) {
                            throw new Exception("Ratings must be between 1 and 10");
                        }
                    }
                    
                    // Check if entry exists for this date
                    $check_query = "SELECT id FROM skin_diary_entries WHERE user_id = ? AND entry_date = ?";
                    $check_stmt = $conn->prepare($check_query);
                    $check_stmt->bind_param("is", $user_id, $entry_date);
                    $check_stmt->execute();
                    $check_result = $check_stmt->get_result();
                    
                    if ($check_result->num_rows > 0) {
                        // Update existing entry
                        $row = $check_result->fetch_assoc();
                        $entry_id = $row['id'];
                        
                        $query = "UPDATE skin_diary_entries SET 
                            hydration_rating = ?,
                            acne_rating = ?,
                            redness_rating = ?,
                            texture_rating = ?,
                            oiliness_rating = ?,
                            sleep_hours = ?,
                            stress_level = ?,
                            diet_quality = ?,
                            weather = ?,
                            menstrual_cycle = ?,
                            notes = ?,
                            updated_at = CURRENT_TIMESTAMP
                            WHERE id = ? AND user_id = ?";
                        
                        $stmt = $conn->prepare($query);
                        $stmt->bind_param(
                            "iiiiidiiissii",
                            $hydration,
                            $acne,
                            $redness,
                            $texture,
                            $oiliness,
                            $sleep,
                            $stress,
                            $diet,
                            $weather,
                            $menstrual,
                            $notes,
                            $entry_id,
                            $user_id
                        );
                        $stmt->execute();
                        
                        $message = "Entry updated successfully";
                    } else {
                        // Insert new entry
                        $query = "INSERT INTO skin_diary_entries 
                            (user_id, entry_date, hydration_rating, acne_rating, redness_rating,
                            texture_rating, oiliness_rating, sleep_hours, stress_level,
                            diet_quality, weather, menstrual_cycle, notes)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        
                        $stmt = $conn->prepare($query);
                        $stmt->bind_param(
                            "isiiiiidiiiss",
                            $user_id,
                            $entry_date,
                            $hydration,
                            $acne,
                            $redness,
                            $texture,
                            $oiliness,
                            $sleep,
                            $stress,
                            $diet,
                            $weather,
                            $menstrual,
                            $notes
                        );
                        
                        if ($stmt->execute()) {
                            $entry_id = $stmt->insert_id;
                            $message = "Entry saved successfully";
                        } else {
                            throw new Exception("Failed to save entry: " . $stmt->error);
                        }
                    }
                    
                    // Handle products if provided
                    if (isset($data['products']) && is_array($data['products']) && !empty($data['products'])) {
                        // First delete existing products for this entry
                        $delete_query = "DELETE FROM diary_products WHERE diary_entry_id = ?";
                        $delete_stmt = $conn->prepare($delete_query);
                        $delete_stmt->bind_param("i", $entry_id);
                        $delete_stmt->execute();
                        
                        // Insert new products
                        $product_query = "INSERT INTO diary_products 
                            (diary_entry_id, product_id, product_name, time_of_day, notes)
                            VALUES (?, ?, ?, ?, ?)";
                        $product_stmt = $conn->prepare($product_query);
                        
                        foreach ($data['products'] as $product) {
                            $product_id = isset($product['product_id']) && $product['product_id'] ? intval($product['product_id']) : null;
                            $product_name = isset($product['product_name']) ? trim($product['product_name']) : '';
                            $time_of_day = isset($product['time_of_day']) ? trim($product['time_of_day']) : 'Both';
                            $product_notes = isset($product['notes']) ? trim($product['notes']) : '';
                            
                            // Only insert if we have a product name
                            if (!empty($product_name)) {
                                $product_stmt->bind_param(
                                    "iisss",
                                    $entry_id,
                                    $product_id,
                                    $product_name,
                                    $time_of_day,
                                    $product_notes
                                );
                                $product_stmt->execute();
                            }
                        }
                    }
                    
                    $response = [
                        "success" => true,
                        "message" => $message,
                        "entry_id" => $entry_id
                    ];
                    break;
                
                // ============================================
                // GET DIARY ENTRY FOR DATE
                // ============================================
                case 'get_entry':
                    $entry_date = isset($data['entry_date']) ? $data['entry_date'] : date('Y-m-d');
                    
                    $query = "SELECT * FROM skin_diary_entries WHERE user_id = ? AND entry_date = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("is", $user_id, $entry_date);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $entry = $result->fetch_assoc();
                        
                        // Get products for this entry
                        $product_query = "SELECT product_id, product_name, time_of_day, notes 
                                          FROM diary_products 
                                          WHERE diary_entry_id = ?";
                        $product_stmt = $conn->prepare($product_query);
                        $product_stmt->bind_param("i", $entry['id']);
                        $product_stmt->execute();
                        $product_result = $product_stmt->get_result();
                        
                        $products = [];
                        while ($row = $product_result->fetch_assoc()) {
                            $products[] = $row;
                        }
                        
                        $entry['products'] = $products;
                        $response = ["success" => true, "entry" => $entry];
                    } else {
                        $response = ["success" => false, "message" => "No entry found for this date"];
                    }
                    break;
                
                // ============================================
                // GET DIARY ENTRIES FOR CALENDAR
                // ============================================
                case 'get_entries':
                    $month = isset($data['month']) ? intval($data['month']) : date('n');
                    $year = isset($data['year']) ? intval($data['year']) : date('Y');
                    
                    $query = "SELECT id, entry_date, 
                             hydration_rating, acne_rating, redness_rating,
                             texture_rating, oiliness_rating, notes
                      FROM skin_diary_entries 
                      WHERE user_id = ? 
                      AND MONTH(entry_date) = ? 
                      AND YEAR(entry_date) = ?
                      ORDER BY entry_date DESC";
                      
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("iii", $user_id, $month, $year);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    $entries = [];
                    while ($row = $result->fetch_assoc()) {
                        $entries[] = $row;
                    }
                    
                    $response = ["success" => true, "entries" => $entries];
                    break;
                
                // ============================================
                // GET MONTHLY STATS
                // ============================================
                case 'get_stats':
                    $month = isset($data['month']) ? intval($data['month']) : date('n');
                    $year = isset($data['year']) ? intval($data['year']) : date('Y');
                    
                    $query = "SELECT 
                        COUNT(*) as total_entries,
                        AVG(hydration_rating) as avg_hydration,
                        AVG(acne_rating) as avg_acne,
                        AVG(redness_rating) as avg_redness,
                        AVG(texture_rating) as avg_texture,
                        AVG(oiliness_rating) as avg_oiliness,
                        AVG(sleep_hours) as avg_sleep,
                        AVG(stress_level) as avg_stress,
                        AVG(diet_quality) as avg_diet
                      FROM skin_diary_entries 
                      WHERE user_id = ? 
                      AND MONTH(entry_date) = ? 
                      AND YEAR(entry_date) = ?";
                    
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("iii", $user_id, $month, $year);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $stats = $result->fetch_assoc();
                        
                        // Calculate consistency
                        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                        $days_passed = min(date('j'), $days_in_month);
                        $consistency = $stats['total_entries'] > 0 ? 
                            round(($stats['total_entries'] / $days_passed) * 100) : 0;
                        
                        $stats['consistency'] = min($consistency, 100);
                        
                        $response = ["success" => true, "stats" => $stats];
                    } else {
                        $response = ["success" => true, "stats" => [
                            "total_entries" => 0,
                            "avg_hydration" => null,
                            "avg_acne" => null,
                            "consistency" => 0
                        ]];
                    }
                    break;
                
                // ============================================
                // GET USER PROFILE
                // ============================================
                case 'get_profile':
                    $query = "SELECT * FROM user_skin_profile WHERE user_id = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $profile = $result->fetch_assoc();
                        $response = ["success" => true, "profile" => $profile];
                    } else {
                        $response = ["success" => false, "message" => "No profile found"];
                    }
                    break;
                
                default:
                    $response = ["success" => false, "message" => "Invalid action"];
            }
        } catch (Exception $e) {
            error_log("Error in skin_diary.php: " . $e->getMessage());
            $response = [
                "success" => false, 
                "message" => "Error: " . $e->getMessage(),
                "error_details" => $e->getMessage()
            ];
        }
    }
} else {
    // If no input, return available actions
    $response = [
        "success" => false, 
        "message" => "No data received",
        "available_actions" => [
            "save_entry", "get_entry", "get_entries", "get_stats", "get_profile"
        ]
    ];
}

echo json_encode($response);
?>