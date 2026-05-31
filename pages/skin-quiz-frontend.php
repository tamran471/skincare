<?php
// skin-quiz-frontend.php - FRONTEND ONLY
session_start();

// Check authentication
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skin Profile Quiz - Derma Care</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
            margin: 0;
        }
        .quiz-container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .quiz-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .quiz-header h1 {
            margin: 0;
            font-size: 28px;
        }
        .quiz-header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }
        .quiz-progress {
            background: #f0f0f0;
            height: 6px;
        }
        .quiz-progress-bar {
            background: #667eea;
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
        }
        .quiz-step {
            display: none;
            padding: 40px;
        }
        .quiz-step.active {
            display: block;
        }
        .quiz-question {
            font-size: 20px;
            margin-bottom: 30px;
            color: #333;
            font-weight: 500;
        }
        .quiz-options {
            display: grid;
            gap: 15px;
        }
        .quiz-option {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 18px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .quiz-option:hover {
            border-color: #667eea;
            background: #f0f3ff;
        }
        .quiz-option.selected {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .quiz-option input[type="checkbox"] {
            margin-right: 10px;
        }
        .quiz-option label {
            cursor: pointer;
            flex: 1;
        }
        .quiz-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .quiz-btn {
            padding: 14px 28px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .quiz-btn.prev {
            background: #f8f9fa;
            color: #495057;
        }
        .quiz-btn.next {
            background: #667eea;
            color: white;
        }
        .quiz-btn.submit {
            background: #28a745;
            color: white;
        }
        .quiz-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .quiz-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 16px;
            resize: vertical;
            min-height: 100px;
            margin-bottom: 20px;
        }
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }
        .error-message.show {
            display: block;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }
        .success-message.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="quiz-container">
        <div class="quiz-header">
            <h1>Skin Profile Setup</h1>
            <p>Answer a few questions to personalize your skincare journey</p>
        </div>
        
        <div class="quiz-progress">
            <div class="quiz-progress-bar" id="progressBar"></div>
        </div>
        
        <div id="errorMessage" class="error-message"></div>
        <div id="successMessage" class="success-message"></div>
        
        <form id="skinQuizForm">
            <!-- Step 1: Skin Feel -->
            <div class="quiz-step active" id="step1">
                <div class="quiz-question">How does your skin usually feel a few hours after cleansing?</div>
                <div class="quiz-options">
                    <div class="quiz-option" onclick="selectOption(this, 'skin_feel', 'greasy')">
                        <span>Greasy or oily</span>
                    </div>
                    <div class="quiz-option" onclick="selectOption(this, 'skin_feel', 'tight')">
                        <span>Tight or dry</span>
                    </div>
                    <div class="quiz-option" onclick="selectOption(this, 'skin_feel', 'balanced')">
                        <span>Balanced - not too oily or dry</span>
                    </div>
                    <div class="quiz-option" onclick="selectOption(this, 'skin_feel', 'combination')">
                        <span>Oily in some areas, dry in others</span>
                    </div>
                </div>
            </div>
            
            <!-- Step 2: Shine Time -->
            <div class="quiz-step" id="step2">
                <div class="quiz-question">How quickly does your face become shiny?</div>
                <div class="quiz-options">
                    <div class="quiz-option" onclick="selectOption(this, 'shine_time', '1hour')">
                        <span>Within 1 hour</span>
                    </div>
                    <div class="quiz-option" onclick="selectOption(this, 'shine_time', '4hours')">
                        <span>After 3-4 hours</span>
                    </div>
                    <div class="quiz-option" onclick="selectOption(this, 'shine_time', 'none')">
                        <span>My skin doesn't get shiny</span>
                    </div>
                </div>
            </div>
            
            <!-- Step 3: Pores -->
            <div class="quiz-step" id="step3">
                <div class="quiz-question">How would you describe your pores?</div>
                <div class="quiz-options">
                    <div class="quiz-option" onclick="selectOption(this, 'pores', 'large')">
                        <span>Large and visible</span>
                    </div>
                    <div class="quiz-option" onclick="selectOption(this, 'pores', 'small')">
                        <span>Small and barely visible</span>
                    </div>
                    <div class="quiz-option" onclick="selectOption(this, 'pores', 'mixed')">
                        <span>Large in T-zone, small elsewhere</span>
                    </div>
                </div>
            </div>
            
            <!-- Step 4: Concerns -->
            <div class="quiz-step" id="step4">
                <div class="quiz-question">What are your main skin concerns? (Select all that apply)</div>
                <div class="quiz-options">
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'concerns', 'acne')">
                        <input type="checkbox" name="concerns[]" value="acne" style="display: none;">
                        <label>Acne or breakouts</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'concerns', 'dryness')">
                        <input type="checkbox" name="concerns[]" value="dryness" style="display: none;">
                        <label>Dryness or flakiness</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'concerns', 'oiliness')">
                        <input type="checkbox" name="concerns[]" value="oiliness" style="display: none;">
                        <label>Excess oil</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'concerns', 'aging')">
                        <input type="checkbox" name="concerns[]" value="aging" style="display: none;">
                        <label>Aging or wrinkles</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'concerns', 'redness')">
                        <input type="checkbox" name="concerns[]" value="redness" style="display: none;">
                        <label>Redness or sensitivity</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'concerns', 'dark_spots')">
                        <input type="checkbox" name="concerns[]" value="dark_spots" style="display: none;">
                        <label>Dark spots or hyperpigmentation</label>
                    </div>
                </div>
            </div>
            
            <!-- Step 5: Allergies -->
            <div class="quiz-step" id="step5">
                <div class="quiz-question">Do you have any known skin allergies or sensitivities? (Select all that apply)</div>
                <div class="quiz-options">
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'allergies', 'fragrance')">
                        <input type="checkbox" name="allergies[]" value="fragrance" style="display: none;">
                        <label>Fragrances</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'allergies', 'essential_oils')">
                        <input type="checkbox" name="allergies[]" value="essential_oils" style="display: none;">
                        <label>Essential oils</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'allergies', 'preservatives')">
                        <input type="checkbox" name="allergies[]" value="preservatives" style="display: none;">
                        <label>Preservatives</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'allergies', 'retinol')">
                        <input type="checkbox" name="allergies[]" value="retinol" style="display: none;">
                        <label>Retinol or vitamin A derivatives</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'allergies', 'sunscreen')">
                        <input type="checkbox" name="allergies[]" value="sunscreen" style="display: none;">
                        <label>Sunscreen ingredients</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'allergies', 'none')">
                        <input type="checkbox" name="allergies[]" value="none" style="display: none;">
                        <label>No known allergies</label>
                    </div>
                </div>
            </div>
            
            <!-- Step 6: Current Routine -->
            <div class="quiz-step" id="step6">
                <div class="quiz-question">Describe your current skincare routine (if any):</div>
                <textarea name="routine" id="routine" placeholder="e.g., I wash my face with a gentle cleanser in the morning and night, use moisturizer, and sunscreen during the day..."></textarea>
            </div>
            
            <!-- Step 7: Goals -->
            <div class="quiz-step" id="step7">
                <div class="quiz-question">What are your skincare goals? (Select all that apply)</div>
                <div class="quiz-options">
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'goals', 'clear_skin')">
                        <input type="checkbox" name="goals[]" value="clear_skin" style="display: none;">
                        <label>Clearer skin (reduce breakouts)</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'goals', 'hydrated')">
                        <input type="checkbox" name="goals[]" value="hydrated" style="display: none;">
                        <label>More hydrated/moisturized skin</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'goals', 'even_tone')">
                        <input type="checkbox" name="goals[]" value="even_tone" style="display: none;">
                        <label>Even skin tone</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'goals', 'reduce_oil')">
                        <input type="checkbox" name="goals[]" value="reduce_oil" style="display: none;">
                        <label>Reduce oiliness</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'goals', 'anti_aging')">
                        <input type="checkbox" name="goals[]" value="anti_aging" style="display: none;">
                        <label>Anti-aging/wrinkle prevention</label>
                    </div>
                    <div class="quiz-option" onclick="toggleCheckbox(this, 'goals', 'sensitive')">
                        <input type="checkbox" name="goals[]" value="sensitive" style="display: none;">
                        <label>Calm sensitive/reactive skin</label>
                    </div>
                </div>
            </div>
            
            <div class="quiz-navigation">
                <button type="button" class="quiz-btn prev" onclick="prevStep()" id="prevBtn" disabled>Previous</button>
                <button type="button" class="quiz-btn next" onclick="nextStep()" id="nextBtn">Next</button>
                <button type="button" class="quiz-btn submit" onclick="submitQuiz()" id="submitBtn" style="display: none;">Submit</button>
            </div>
        </form>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 7;
        const quizData = {
            skin_feel: '',
            shine_time: '',
            pores: '',
            concerns: [],
            allergies: [],
            routine: '',
            goals: []
        };
        
        function updateProgress() {
            const progress = ((currentStep - 1) / totalSteps) * 100;
            document.getElementById('progressBar').style.width = `${progress}%`;
        }
        
        function selectOption(element, field, value) {
            // Remove selected class from all options in this step
            const step = element.closest('.quiz-step');
            const allOptions = step.querySelectorAll('.quiz-option');
            allOptions.forEach(opt => opt.classList.remove('selected'));
            
            // Add selected class to clicked option
            element.classList.add('selected');
            
            // Update quiz data
            quizData[field] = value;
            
            // Enable next button
            document.getElementById('nextBtn').disabled = false;
        }
        
        function toggleCheckbox(element, field, value) {
            element.classList.toggle('selected');
            const checkbox = element.querySelector('input[type="checkbox"]');
            checkbox.checked = !checkbox.checked;
            
            // Update array
            if (checkbox.checked) {
                if (!quizData[field].includes(value)) {
                    quizData[field].push(value);
                }
            } else {
                const index = quizData[field].indexOf(value);
                if (index > -1) {
                    quizData[field].splice(index, 1);
                }
            }
        }
        
        function showStep(step) {
            // Hide all steps
            for (let i = 1; i <= totalSteps; i++) {
                document.getElementById(`step${i}`).classList.remove('active');
            }
            
            // Show current step
            document.getElementById(`step${step}`).classList.add('active');
            
            // Update buttons
            document.getElementById('prevBtn').disabled = (step === 1);
            document.getElementById('nextBtn').style.display = (step === totalSteps) ? 'none' : 'block';
            document.getElementById('submitBtn').style.display = (step === totalSteps) ? 'block' : 'none';
            
            updateProgress();
        }
        
        function nextStep() {
            // Validate current step
            if (currentStep === 6) {
                quizData.routine = document.getElementById('routine').value;
            }
            
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        }
        
        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        }
        
        async function submitQuiz() {
            // Get routine text
            quizData.routine = document.getElementById('routine').value;
            
            // Show loading
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
            
            // Clear messages
            document.getElementById('errorMessage').classList.remove('show');
            document.getElementById('successMessage').classList.remove('show');
            
            try {
                console.log('Sending quiz data:', quizData);
                
                const response = await fetch('skin_quiz.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ quiz_data: quizData })
                });
                
                console.log('Response status:', response.status);
                
                // First check if response is OK
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                // Try to parse JSON
                const result = await response.json();
                console.log('Response JSON:', result);
                
                if (result.success) {
                    // Show success message
                    document.getElementById('successMessage').textContent = result.message;
                    document.getElementById('successMessage').classList.add('show');
                    
                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 2000);
                } else {
                    // Show error message
                    document.getElementById('errorMessage').textContent = result.message;
                    document.getElementById('errorMessage').classList.add('show');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit';
                }
                
            } catch (error) {
                console.error('Submission error:', error);
                
                // Get response text for debugging
                try {
                    const errorText = await response.text();
                    console.error('Response text:', errorText);
                    
                    document.getElementById('errorMessage').textContent = 
                        `Error: ${error.message}. Server returned: ${errorText.substring(0, 100)}...`;
                } catch (e) {
                    document.getElementById('errorMessage').textContent = 
                        `Error: ${error.message}. Could not read server response.`;
                }
                
                document.getElementById('errorMessage').classList.add('show');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit';
            }
        }
        
        // Initialize
        updateProgress();
        
        // Enter key navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && currentStep < totalSteps) {
                e.preventDefault();
                nextStep();
            }
        });
    </script>
</body>
</html>