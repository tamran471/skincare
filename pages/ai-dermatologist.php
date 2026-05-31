<?php
session_start();
// Proper session check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login_signup.php");
    exit();
}

// Database connection
require_once '../config.php';

// Generate or get session ID
if (!isset($_SESSION['chat_session_id'])) {
    $_SESSION['chat_session_id'] = uniqid('chat_', true);
}
$chat_session_id = $_SESSION['chat_session_id'];
$user_id = $_SESSION['user_id'];

// Handle AI chat message storage
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_message'])) {
    header('Content-Type: application/json');
    
    $user_message = trim($_POST['user_message']);
    $ai_response = getAIResponse($user_message);
    
    // Store in database
    try {
        $stmt = $conn->prepare("INSERT INTO ai_chat_sessions (user_id, user_message, ai_response, session_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $user_message, $ai_response, $chat_session_id);
        $stmt->execute();
        
        echo json_encode(['success' => true, 'response' => $ai_response]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'response' => $ai_response, 'error' => $e->getMessage()]);
    }
    exit;
}

// Function to generate AI responses
function getAIResponse($userText) {
    $userText = strtolower(trim($userText));

    $responses = [
        'acne' => "It seems like you're experiencing acne. Try using a gentle cleanser with salicylic acid and avoid touching your face too often. Also, consider products with benzoyl peroxide for spot treatment.",
        'pimples' => "For pimples, use a salicylic acid-based cleanser and avoid picking at them. Ice can help reduce inflammation temporarily.",
        'dry' => "For dry skin, use a hydrating moisturizer with hyaluronic acid, ceramides, and drink plenty of water daily. Avoid hot showers and harsh soaps.",
        'flaky' => "Flaky skin needs gentle exfoliation with lactic acid and rich moisturizers. Look for products containing shea butter or squalane.",
        'oily' => "Oily skin benefits from oil-free products and regular cleansing with a mild facewash containing niacinamide. Use blotting papers during the day.",
        'greasy' => "For greasy skin, try gel-based moisturizers and clay masks 1-2 times per week to control excess oil production.",
        'dark spots' => "For pigmentation or dark spots, Vitamin C serum or niacinamide-based creams can help brighten your skin tone. Always use SPF 30+ to prevent further darkening.",
        'pigmentation' => "Hyperpigmentation responds well to products with alpha arbutin, kojic acid, or licorice root extract. Consistency is key for results.",
        'sensitive' => "Sensitive skin needs fragrance-free, hypoallergenic products. Avoid harsh scrubs, alcohol-based toners, and always patch test new products.",
        'redness' => "For redness, look for products with centella asiatica, green tea, or azelaic acid. Avoid hot water and spicy foods if you have rosacea tendencies.",
        'sunburn' => "Use an SPF 50 sunscreen daily and apply aloe vera gel or products with panthenol for soothing sunburnt areas. Stay hydrated and avoid sun exposure.",
        'spf' => "SPF is essential! Use broad-spectrum sunscreen with SPF 30+ daily, even indoors. Reapply every 2 hours when outdoors.",
        'wrinkles' => "For wrinkles, consider retinoids (start with low concentration), peptides, and always use sunscreen. Hydration and antioxidants like Vitamin C also help.",
        'aging' => "Anti-aging routine should include sunscreen, retinoids, antioxidants, and proper hydration. Don't forget your neck and décolletage!",
        'routine' => "Basic skincare routine: 1) Gentle cleanser 2) Moisturizer 3) Sunscreen (AM). You can add serums targeting specific concerns.",
        'cleanser' => "Choose a cleanser based on your skin type: creamy for dry, gel for oily, non-foaming for sensitive skin.",
        'moisturizer' => "Look for moisturizers with ceramides for barrier repair, hyaluronic acid for hydration, or niacinamide for oil control.",
        'allergy' => "If you suspect an allergic reaction, stop using all new products immediately. Use only gentle, familiar products and consult a doctor if severe.",
        'rash' => "For skin rashes, avoid scratching, use cool compresses, and gentle moisturizers. See a doctor if it persists or spreads."
    ];

    foreach ($responses as $keyword => $response) {
        if (strpos($userText, $keyword) !== false) {
            return $response;
        }
    }

    // Default response for unknown queries
    $defaultResponses = [
        "I understand you're asking about skincare. For personalized advice, please provide more specific details about your concern.",
        "That's an interesting skincare question! Could you tell me more about your skin type and specific symptoms?",
        "I'd love to help with your skincare concern. Please describe your issue in more detail for better advice.",
        "For accurate skincare advice, please share your skin type (oily, dry, combination, sensitive) and specific symptoms you're experiencing."
    ];
    
    return $defaultResponses[array_rand($defaultResponses)] . " Remember, I'm an AI assistant and not a substitute for professional medical advice.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AI Dermatologist - Derma Care</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    /* ====== Chatbot Section Styles ====== */
    .chat-container {
      background: #fff;
      width: 90%;
      max-width: 700px;
      margin: 40px auto;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      padding: 20px;
      animation: fadeIn 1s ease-in;
    }

    .chat-box {
      background: #f7f7f7;
      border-radius: 10px;
      padding: 15px;
      height: 400px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
    }

    .message {
      padding: 10px 15px;
      border-radius: 15px;
      margin: 8px 0;
      width: fit-content;
      max-width: 80%;
      line-height: 1.4;
      animation: slideUp 0.5s ease forwards;
    }

    .user-message {
      background: #d4f0ff;
      align-self: flex-end;
    }

    .bot-message {
      background: #f0d4ff;
      align-self: flex-start;
    }

    .chat-input {
      display: flex;
      gap: 10px;
      margin-top: 15px;
    }

    .chat-input textarea {
      flex: 1;
      resize: none;
      border-radius: 10px;
      border: 1px solid #ccc;
      padding: 10px;
      font-size: 1rem;
    }

    .chat-input button {
      background: #ff66b2;
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 10px 20px;
      font-size: 1rem;
      transition: 0.3s;
    }

    .chat-input button:hover {
      background: #e0559d;
    }

    .chat-input button:disabled {
      background: #ccc;
      cursor: not-allowed;
    }

    .typing-indicator {
      align-self: flex-start;
      background: #f0d4ff;
      padding: 10px 15px;
      border-radius: 15px;
      margin: 8px 0;
      font-style: italic;
      color: #666;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .session-info {
      text-align: center;
      font-size: 0.8rem;
      color: #666;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<header><h1>Derma Care</h1></header>

<nav>
  <a href="index.php">Home</a>
  <a href="skin-analysis.php">Skin Analysis</a>
  <a href="recommendations.php">Recommendations</a>
  <a href="ai-dermatologist.php" class="active">AI Dermatologist</a>
  <a href="appointment.php">Appointment</a>
  <a href="account.php">My Account</a>
  <a href="admin.php">Admin</a>
  <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="float:right; color:red; font-weight:bold;">
    Logout
  </a>
</nav>

<section class="h3">
  <div class="text-center py-4">
    <h2>💬 AI Dermatologist</h2>
    <p>Ask your skincare questions below, and our AI Doctor will guide you!</p>
    <p class="session-info">Session: <?php echo substr($chat_session_id, 0, 8); ?>...</p>

    <div class="chat-container">
      <div class="chat-box" id="chatBox">
        <div class="bot-message message">👋 Hello! I'm your AI Dermatologist. How can I help you with your skincare concerns today?</div>
        <div class="bot-message message">You can ask me about: acne, dry skin, oily skin, dark spots, sensitive skin, sun protection, or any other skincare issues!</div>
        
        <?php
        // Load previous chat history for this session
        try {
            $stmt = $conn->prepare("SELECT user_message, ai_response FROM ai_chat_sessions WHERE session_id = ? ORDER BY created_at ASC");
            $stmt->bind_param("s", $chat_session_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            while ($chat = $result->fetch_assoc()) {
                echo '<div class="user-message message">' . htmlspecialchars($chat['user_message']) . '</div>';
                echo '<div class="bot-message message">' . htmlspecialchars($chat['ai_response']) . '</div>';
            }
        } catch (Exception $e) {
            // Silently handle error
        }
        ?>
      </div>

      <div class="chat-input">
        <textarea id="userInput" rows="1" placeholder="Type your skincare question here..."></textarea>
        <button id="sendBtn">Ask AI Doctor</button>
      </div>
    </div>
  </div>
</section>

<footer><p>© 2025 Derma Care | AI Skincare Platform</p></footer>

<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to logout?
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="../Backend/logout.php" class="btn btn-danger">Logout</a>
      </div>
    </div>
  </div>
</div>

<script>
// --- Chatbot Logic ---
const chatBox = document.getElementById("chatBox");
const userInput = document.getElementById("userInput");
const sendBtn = document.getElementById("sendBtn");

// Add messages to chat box
function addMessage(text, sender) {
  const msg = document.createElement("div");
  msg.classList.add("message", sender === "user" ? "user-message" : "bot-message");
  msg.textContent = text;
  chatBox.appendChild(msg);
  chatBox.scrollTop = chatBox.scrollHeight;
}

// Show typing indicator
function showTypingIndicator() {
  const typing = document.createElement("div");
  typing.classList.add("typing-indicator");
  typing.id = "typingIndicator";
  typing.textContent = "AI Doctor is typing...";
  chatBox.appendChild(typing);
  chatBox.scrollTop = chatBox.scrollHeight;
}

// Hide typing indicator
function hideTypingIndicator() {
  const typing = document.getElementById("typingIndicator");
  if (typing) {
    typing.remove();
  }
}

// Send message to server and get AI response
async function sendMessage() {
  const text = userInput.value.trim();
  if (text === "") return;

  // Add user message to chat
  addMessage(text, "user");
  userInput.value = "";
  sendBtn.disabled = true;

  // Show typing indicator
  showTypingIndicator();

  try {
    const response = await fetch('ai-dermatologist.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'user_message=' + encodeURIComponent(text)
    });

    const data = await response.json();
    
    // Hide typing indicator
    hideTypingIndicator();
    
    if (data.success) {
      addMessage(data.response, "bot");
    } else {
      addMessage("I'm sorry, I encountered an error. Please try again.", "bot");
      console.error('Error:', data.error);
    }
  } catch (error) {
    hideTypingIndicator();
    addMessage("I'm sorry, there was a connection error. Please check your internet and try again.", "bot");
    console.error('Error:', error);
  } finally {
    sendBtn.disabled = false;
    userInput.focus();
  }
}

// Send message on button click
sendBtn.addEventListener("click", sendMessage);

// Send on Enter key (but allow Shift+Enter for new line)
userInput.addEventListener("keypress", (e) => {
  if (e.key === "Enter" && !e.shiftKey) {
    e.preventDefault();
    sendMessage();
  }
});

// Auto-resize textarea
userInput.addEventListener("input", function() {
  this.style.height = "auto";
  this.style.height = (this.scrollHeight) + "px";
});

// Focus on input when page loads
window.addEventListener("load", function() {
  userInput.focus();
});
</script>

</body>
</html>