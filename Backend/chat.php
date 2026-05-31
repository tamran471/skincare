<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $user_id = $_SESSION['user_id'];
    $user_message = $_POST['message'];
    
    $bot_response = generateAIResponse($user_message);
    
    $query = "INSERT INTO chat_history (user_id, user_message, bot_response) 
              VALUES (:user_id, :user_message, :bot_response)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':user_message', $user_message);
    $stmt->bindParam(':bot_response', $bot_response);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'response' => $bot_response]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Chat save failed!']);
    }
}

function generateAIResponse($message) {
    $message = strtolower($message);
    
    if (strpos($message, 'acne') !== false || strpos($message, 'pimples') !== false) {
        return "It seems like you're experiencing acne. Try using a gentle cleanser with salicylic acid and avoid touching your face too often.";
    } 
    elseif (strpos($message, 'dry') !== false || strpos($message, 'flaky') !== false) {
        return "For dry skin, use a hydrating moisturizer with hyaluronic acid and drink plenty of water daily.";
    }
    elseif (strpos($message, 'oily') !== false || strpos($message, 'greasy') !== false) {
        return "Oily skin benefits from oil-free products and regular cleansing with a mild facewash containing niacinamide.";
    }
    elseif (strpos($message, 'dark spots') !== false || strpos($message, 'pigmentation') !== false) {
        return "For pigmentation or dark spots, Vitamin C serum or niacinamide-based creams can help brighten your skin tone.";
    }
    elseif (strpos($message, 'sensitive') !== false) {
        return "Sensitive skin needs fragrance-free, hypoallergenic products. Avoid harsh scrubs or alcohol-based toners.";
    }
    elseif (strpos($message, 'sunburn') !== false || strpos($message, 'spf') !== false) {
        return "Use an SPF 50 sunscreen daily and apply aloe vera gel for soothing sunburnt areas.";
    }
    else {
        return "I'm not sure about that specific issue, but maintaining a gentle skincare routine and consulting a real dermatologist is always best!";
    }
}
?>