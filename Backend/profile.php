<?php
include 'config.php';

if (isset($_SESSION['user_id'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $user_id = $_SESSION['user_id'];
    
    $user_query = "SELECT * FROM users WHERE id = :user_id";
    $user_stmt = $db->prepare($user_query);
    $user_stmt->bindParam(':user_id', $user_id);
    $user_stmt->execute();
    $user = $user_stmt->fetch(PDO::FETCH_ASSOC);
    
    $history_query = "SELECT * FROM skin_analysis_history WHERE user_id = :user_id ORDER BY analysis_date DESC";
    $history_stmt = $db->prepare($history_query);
    $history_stmt->bindParam(':user_id', $user_id);
    $history_stmt->execute();
    $history = $history_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $rec_query = "SELECT p.name, p.description FROM saved_recommendations sr 
                  LEFT JOIN products p ON sr.product_id = p.id 
                  WHERE sr.user_id = :user_id";
    $rec_stmt = $db->prepare($rec_query);
    $rec_stmt->bindParam(':user_id', $user_id);
    $rec_stmt->execute();
    $recommendations = $rec_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'user' => $user,
        'history' => $history,
        'recommendations' => $recommendations
    ]);
}
?>