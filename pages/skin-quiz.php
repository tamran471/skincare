<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login_signup.php");
    exit();
}

// Check if user already has a skin profile
require_once '../Backend/config.php';
$user_id = $_SESSION['user_id'];
$has_profile = false;

$stmt = $conn->prepare("SELECT id FROM user_skin_profile WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $has_profile = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Skin Profile Quiz - Derma Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .quiz-container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .quiz-step {
            display: none;
        }
        
        .quiz-step.active {
            display: block;
            animation: fadeIn 0.5s;
        }
        
        .quiz-question {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }
        
        .quiz-option {
            display: block;
            background: #f8f9fa;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .quiz-option:hover, .quiz-option.selected {
            background: #d4a4a4;
            border-color: #d4a4a4;
            color: black;
        }
        
        .quiz-option input {
            margin-right: 10px;
        }
        
        .quiz-progress {
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            margin: 20px 0;
            overflow: hidden;
        }
        
        .quiz-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #6B73FF, #d4a4a4);
            width: 0%;
            transition: width 0.5s;
        }
        
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .checkbox-group .quiz-option {
            flex: 1;
            min-width: 150px;
            text-align: center;
        }
        
        .quiz-nav {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .result-card {
            text-align: center;
            padding: 40px 20px;
        }
        
        .result-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Manual Header/Nav -->
    <header>
        <h1>Derma Care</h1>
        <p>AI Skincare & Virtual Dermatology</p>
    </header>

    <nav>
        <a href="index.php">Home</a>
        <a href="skin-analysis.php">Skin Analysis</a>
        <a href="recommendations.php">Recommendations</a>
        <a href="ai-dermatologist.php">AI Dermatologist</a>
        <a href="appointment.php">Appointment</a>
        <a href="account.php">My Account</a>
        <a href="admin.php">Admin</a>
        <a href="skin-diary.php">Skin Diary</a>
        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="color:red; font-weight:bold;">
            Logout
        </a>
    </nav>
    
    <div class="container py-5">
        <div class="quiz-container">
            <?php if ($has_profile): ?>
                <div class="alert alert-info">
                    <h5>You already have a skin profile!</h5>
                    <p>You can update your profile or continue to the skin diary.</p>
                    <div class="mt-3">
                        <a href="skin-diary.php" class="btn btn-primary">Go to Skin Diary</a>
                        <button onclick="resetQuiz()" class="btn btn-outline-primary">Update Profile</button>
                    </div>
                </div>
            <?php endif; ?>
            
            <div id="quizContent" <?php echo $has_profile ? 'style="display:none;"' : ''; ?>>
                <h2 class="text-center mb-4">👤 Skin Profile Setup</h2>
                <p class="text-center text-muted mb-4">Answer a few questions to personalize your skincare journey</p>
                
                <div class="quiz-progress">
                    <div class="quiz-progress-bar" id="progressBar"></div>
                </div>
                
                <div id="quizSteps">
                    <!-- Steps will be loaded by JavaScript -->
                </div>
                
                <div class="quiz-nav">
                    <button class="btn btn-secondary" id="prevBtn" onclick="prevStep()" style="display:none;">Previous</button>
                    <button class="btn btn-custom" id="nextBtn" onclick="nextStep()">Next</button>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2025 Derma Care | AI Skincare Platform</p>
    </footer>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const quizSteps = [
            {
                question: "How does your skin typically feel a few hours after cleansing?",
                type: "single",
                field: "skin_feel",
                options: [
                    { value: "greasy", label: "Greasy or oily" },
                    { value: "tight", label: "Tight or dry" },
                    { value: "balanced", label: "Comfortable and balanced" },
                    { value: "combination", label: "Oily in T-zone, dry elsewhere" }
                ]
            },
            {
                question: "How quickly does your face become shiny?",
                type: "single",
                field: "shine_time",
                options: [
                    { value: "1hour", label: "Within 1 hour" },
                    { value: "2-3hours", label: "2-3 hours" },
                    { value: "4hours", label: "4+ hours" },
                    { value: "none", label: "Rarely gets shiny" }
                ]
            },
            {
                question: "How visible are your pores?",
                type: "single",
                field: "pores",
                options: [
                    { value: "large", label: "Large and visible" },
                    { value: "medium", label: "Medium size" },
                    { value: "small", label: "Small, hardly visible" },
                    { value: "mixed", label: "Large on nose/forehead, small elsewhere" }
                ]
            },
            {
                question: "Select your main skin concerns:",
                type: "multiple",
                field: "concerns",
                options: [
                    { value: "acne", label: "Acne & Breakouts" },
                    { value: "dryness", label: "Dryness & Flaking" },
                    { value: "oiliness", label: "Excess Oil" },
                    { value: "redness", label: "Redness & Sensitivity" },
                    { value: "pigmentation", label: "Dark Spots & Pigmentation" },
                    { value: "aging", label: "Fine Lines & Wrinkles" },
                    { value: "pores", label: "Large Pores" },
                    { value: "texture", label: "Uneven Texture" }
                ]
            },
            {
                question: "Do you have any known allergies?",
                type: "multiple",
                field: "allergies",
                options: [
                    { value: "fragrance", label: "Fragrance/Perfume" },
                    { value: "niacinamide", label: "Niacinamide" },
                    { value: "retinol", label: "Retinol/Vitamin A" },
                    { value: "sunscreen", label: "Sunscreen ingredients" },
                    { value: "essential_oils", label: "Essential Oils" },
                    { value: "none", label: "None known" }
                ]
            },
            {
                question: "What are your skincare goals?",
                type: "multiple",
                field: "goals",
                options: [
                    { value: "clear_skin", label: "Clear, acne-free skin" },
                    { value: "hydration", label: "Better hydration" },
                    { value: "anti_aging", label: "Anti-aging & wrinkle reduction" },
                    { value: "even_tone", label: "Even skin tone" },
                    { value: "reduce_redness", label: "Reduce redness & sensitivity" },
                    { value: "oil_control", label: "Control excess oil" },
                    { value: "pore_refinement", label: "Refine pores" }
                ]
            },
            {
                question: "Describe your current skincare routine:",
                type: "textarea",
                field: "routine",
                placeholder: "e.g., Morning: cleanser, vitamin C serum, moisturizer, sunscreen\nEvening: oil cleanser, retinol, night cream"
            }
        ];
        
        let currentStep = 0;
        const quizData = {};
        
        function initializeQuiz() {
            const quizStepsContainer = document.getElementById('quizSteps');
            quizStepsContainer.innerHTML = '';
            
            quizSteps.forEach((step, index) => {
                const stepDiv = document.createElement('div');
                stepDiv.className = `quiz-step ${index === 0 ? 'active' : ''}`;
                stepDiv.id = `step-${index}`;
                
                let optionsHtml = '';
                
                if (step.type === 'single') {
                    step.options.forEach(option => {
                        optionsHtml += `
                            <label class="quiz-option">
                                <input type="radio" name="${step.field}" value="${option.value}" onchange="selectOption(this)">
                                ${option.label}
                            </label>
                        `;
                    });
                } else if (step.type === 'multiple') {
                    optionsHtml += '<div class="checkbox-group">';
                    step.options.forEach(option => {
                        optionsHtml += `
                            <label class="quiz-option">
                                <input type="checkbox" name="${step.field}[]" value="${option.value}" onchange="selectOption(this)">
                                ${option.label}
                            </label>
                        `;
                    });
                    optionsHtml += '</div>';
                } else if (step.type === 'textarea') {
                    optionsHtml = `
                        <textarea class="form-control" rows="5" name="routine" placeholder="${step.placeholder}" 
                                  oninput="quizData['${step.field}'] = this.value"></textarea>
                    `;
                }
                
                stepDiv.innerHTML = `
                    <div class="quiz-question">${step.question}</div>
                    ${optionsHtml}
                `;
                
                quizStepsContainer.appendChild(stepDiv);
            });
            
            updateProgressBar();
        }
        
        function selectOption(element) {
            const field = element.name.replace('[]', '');
            const value = element.value;
            
            if (element.type === 'checkbox') {
                if (!quizData[field]) quizData[field] = [];
                if (element.checked) {
                    quizData[field].push(value);
                } else {
                    const index = quizData[field].indexOf(value);
                    if (index > -1) quizData[field].splice(index, 1);
                }
            } else {
                quizData[field] = value;
            }
            
            // Update UI
            const parent = element.parentElement;
            if (element.type === 'checkbox') {
                parent.classList.toggle('selected', element.checked);
            } else {
                // Deselect all radio options
                document.querySelectorAll(`input[name="${element.name}"]`).forEach(radio => {
                    radio.parentElement.classList.remove('selected');
                });
                parent.classList.add('selected');
            }
        }
        
        function nextStep() {
            // Validate current step
            const step = quizSteps[currentStep];
            if (step.type !== 'textarea' && !quizData[step.field]) {
                alert(`Please select an option for: ${step.question}`);
                return;
            }
            
            // Hide current step
            document.getElementById(`step-${currentStep}`).classList.remove('active');
            currentStep++;
            
            if (currentStep >= quizSteps.length) {
                submitQuiz();
                return;
            }
            
            // Show next step
            document.getElementById(`step-${currentStep}`).classList.add('active');
            updateProgressBar();
            updateNavigation();
        }
        
        function prevStep() {
            document.getElementById(`step-${currentStep}`).classList.remove('active');
            currentStep--;
            document.getElementById(`step-${currentStep}`).classList.add('active');
            updateProgressBar();
            updateNavigation();
        }
        
        function updateProgressBar() {
            const progress = ((currentStep + 1) / quizSteps.length) * 100;
            document.getElementById('progressBar').style.width = `${progress}%`;
        }
        
        function updateNavigation() {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            
            prevBtn.style.display = currentStep > 0 ? 'block' : 'none';
            nextBtn.textContent = currentStep === quizSteps.length - 1 ? 'Submit' : 'Next';
        }
        
        async function submitQuiz() {
            // Get the textarea value
            const routineTextarea = document.querySelector('textarea[name="routine"]');
            if (routineTextarea) {
                quizData.routine = routineTextarea.value;
            }
            
            // Show loading
            const nextBtn = document.getElementById('nextBtn');
            const originalText = nextBtn.textContent;
            nextBtn.disabled = true;
            nextBtn.textContent = 'Submitting...';
            
            try {
                console.log('Submitting quiz data:', quizData);
                
                const response = await fetch('../Backend/quiz_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ quiz_data: quizData })
                });
                
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('Response JSON:', result);
                
                if (result.success) {
                    // Show success
                    const quizContent = document.getElementById('quizContent');
                    quizContent.innerHTML = `
                        <div class="result-card">
                            <div class="result-icon">✅</div>
                            <h3>Profile Created Successfully!</h3>
                            <p>${result.message}</p>
                            <div class="mt-4">
                                <p><strong>Skin Type:</strong> ${result.profile?.skin_type || 'Not set'}</p>
                                <p><strong>Concerns:</strong> ${result.profile?.concerns || 'None'}</p>
                                <p><strong>Goals:</strong> ${result.profile?.goals || 'Not specified'}</p>
                            </div>
                            <div class="mt-4">
                                <a href="skin-diary.php" class="btn btn-primary btn-lg">Go to Skin Diary</a>
                            </div>
                        </div>
                    `;
                } else {
                    alert('Error: ' + result.message);
                    nextBtn.disabled = false;
                    nextBtn.textContent = originalText;
                }
                
            } catch (error) {
                console.error('Submission error:', error);
                
                // Try to get response text for better error message
                try {
                    const errorText = await response?.text();
                    console.error('Response text:', errorText);
                    alert(`Error: ${error.message}\nServer returned: ${errorText?.substring(0, 100) || 'No response'}`);
                } catch (e) {
                    alert(`Error: ${error.message}\nCould not connect to server.`);
                }
                
                nextBtn.disabled = false;
                nextBtn.textContent = originalText;
            }
        }
        
        function resetQuiz() {
            document.getElementById('quizContent').style.display = 'block';
            currentStep = 0;
            Object.keys(quizData).forEach(key => delete quizData[key]);
            initializeQuiz();
        }
        
        // Initialize quiz on page load
        document.addEventListener('DOMContentLoaded', initializeQuiz);
    </script>
</body>
</html>