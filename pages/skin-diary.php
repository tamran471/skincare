<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login_signup.php");
    exit();
}

// Check if user has completed skin profile
require_once '../Backend/config.php';
$user_id = $_SESSION['user_id'];
$has_profile = false;

$stmt = $conn->prepare("SELECT id FROM user_skin_profile WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    // Redirect to quiz if no profile
    header("Location: skin-quiz.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Skin Diary - Derma Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .diary-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .calendar-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .entry-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            border-left: 5px solid #d4a4a4;
        }
        
        .rating-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }
        
        .rating-1-3 { background: #28a745; } /* Good */
        .rating-4-7 { background: #ffc107; } /* Moderate */
        .rating-8-10 { background: #dc3545; } /* Poor */
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .rating-slider {
            width: 100%;
            margin: 10px 0;
        }
        
        .slider-value {
            font-weight: bold;
            color: #d4a4a4;
        }
        
        .fc-daygrid-day-number {
            text-decoration: none !important;
        }
        
        .fc-day-today {
            background-color: rgba(212, 164, 164, 0.1) !important;
        }
        
        .has-entry {
            background-color: rgba(40, 167, 69, 0.2) !important;
        }
        
        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 500;
            border: none;
            padding: 12px 20px;
        }
        
        .nav-tabs .nav-link.active {
            background: #d4a4a4;
            color: black;
            border: none;
        }
        
        .product-tag {
            display: inline-block;
            background: #e9ecef;
            padding: 5px 10px;
            border-radius: 20px;
            margin: 3px;
            font-size: 0.9rem;
        }
        
        .mood-emoji {
            font-size: 1.5rem;
            margin-right: 10px;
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
    <a href="skin-diary.php" class="active">Skin Diary</a>
    <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="color:red; font-weight:bold;">
        Logout
    </a>
</nav>
    
    <div class="container py-5">
        <div class="diary-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>📓 My Skin Diary</h2>
                <button class="btn btn-custom" onclick="showEntryModal()">
                    + Add Today's Entry
                </button>
            </div>
            
            <!-- Stats Overview -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <h5>This Month</h5>
                        <h3 id="monthEntries">0</h3>
                        <p>Entries</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <h5>Avg. Hydration</h5>
                        <h3 id="avgHydration">-</h3>
                        <p>/10</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <h5>Avg. Acne</h5>
                        <h3 id="avgAcne">-</h3>
                        <p>/10</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <h5>Consistency</h5>
                        <h3 id="consistency">0%</h3>
                        <p>This month</p>
                    </div>
                </div>
            </div>
            
            <!-- Calendar and Entry Tabs -->
            <ul class="nav nav-tabs mb-4" id="diaryTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="calendar-tab" data-bs-toggle="tab" data-bs-target="#calendar" type="button" role="tab">
                        📅 Calendar View
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="timeline-tab" data-bs-toggle="tab" data-bs-target="#timeline" type="button" role="tab">
                        📝 Recent Entries
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="trends-tab" data-bs-toggle="tab" data-bs-target="#trends" type="button" role="tab">
                        📈 Trends & Insights
                    </button>
                </li>
            </ul>
            
            <div class="tab-content" id="diaryTabsContent">
                <!-- Calendar Tab -->
                <div class="tab-pane fade show active" id="calendar" role="tabpanel">
                    <div class="calendar-container">
                        <div id="calendar"></div>
                    </div>
                </div>
                
                <!-- Timeline Tab -->
                <div class="tab-pane fade" id="timeline" role="tabpanel">
                    <div id="recentEntries">
                        <!-- Entries will be loaded here -->
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3">Loading your entries...</p>
                        </div>
                    </div>
                </div>
                
                <!-- Trends Tab -->
                <div class="tab-pane fade" id="trends" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="entry-card">
                                <h5>Monthly Trends</h5>
                                <canvas id="trendChart" height="200"></canvas>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="entry-card">
                                <h5>Skin Concerns Timeline</h5>
                                <div id="concernsTimeline">
                                    <!-- Timeline will be generated here -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="entry-card">
                        <h5>Correlation Insights</h5>
                        <div id="insights">
                            <!-- Insights will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
    <p>© 2025 Derma Care | AI Skincare Platform</p>
</footer>
    
    <!-- Entry Modal -->
    <div class="modal fade" id="entryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="entryModalTitle">New Skin Diary Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="entryForm">
                    <div class="modal-body">
                        <input type="hidden" id="entryId" name="entry_id">
                        <input type="hidden" id="entryDate" name="entry_date" value="<?php echo date('Y-m-d'); ?>">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Skin Condition Ratings (1-10)</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label">Hydration</label>
                                    <input type="range" class="rating-slider" id="hydrationSlider" min="1" max="10" value="5">
                                    <div class="d-flex justify-content-between">
                                        <span>Dry</span>
                                        <span class="slider-value" id="hydrationValue">5</span>
                                        <span>Hydrated</span>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Acne</label>
                                    <input type="range" class="rating-slider" id="acneSlider" min="1" max="10" value="5">
                                    <div class="d-flex justify-content-between">
                                        <span>Clear</span>
                                        <span class="slider-value" id="acneValue">5</span>
                                        <span>Severe</span>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Redness</label>
                                    <input type="range" class="rating-slider" id="rednessSlider" min="1" max="10" value="5">
                                    <div class="d-flex justify-content-between">
                                        <span>None</span>
                                        <span class="slider-value" id="rednessValue">5</span>
                                        <span>Severe</span>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Texture</label>
                                    <input type="range" class="rating-slider" id="textureSlider" min="1" max="10" value="5">
                                    <div class="d-flex justify-content-between">
                                        <span>Smooth</span>
                                        <span class="slider-value" id="textureValue">5</span>
                                        <span>Rough</span>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Oiliness</label>
                                    <input type="range" class="rating-slider" id="oilinessSlider" min="1" max="10" value="5">
                                    <div class="d-flex justify-content-between">
                                        <span>Dry</span>
                                        <span class="slider-value" id="oilinessValue">5</span>
                                        <span>Oily</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h6>Lifestyle Factors</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label">Sleep (hours)</label>
                                    <input type="number" class="form-control" id="sleepInput" min="0" max="24" step="0.5" placeholder="e.g., 7.5">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Stress Level (1-10)</label>
                                    <input type="range" class="rating-slider" id="stressSlider" min="1" max="10" value="5">
                                    <div class="d-flex justify-content-between">
                                        <span>Low</span>
                                        <span class="slider-value" id="stressValue">5</span>
                                        <span>High</span>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Diet Quality (1-10)</label>
                                    <input type="range" class="rating-slider" id="dietSlider" min="1" max="10" value="5">
                                    <div class="d-flex justify-content-between">
                                        <span>Poor</span>
                                        <span class="slider-value" id="dietValue">5</span>
                                        <span>Excellent</span>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Weather</label>
                                    <select class="form-select" id="weatherSelect">
                                        <option value="">Select weather</option>
                                        <option value="sunny">☀️ Sunny</option>
                                        <option value="cloudy">☁️ Cloudy</option>
                                        <option value="rainy">🌧️ Rainy</option>
                                        <option value="humid">💧 Humid</option>
                                        <option value="dry">🌵 Dry</option>
                                        <option value="cold">🥶 Cold</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Menstrual Cycle (Optional)</label>
                                    <select class="form-select" id="menstrualSelect">
                                        <option value="">Not applicable</option>
                                        <option value="pre_menstrual">Pre-menstrual</option>
                                        <option value="menstrual">Menstrual</option>
                                        <option value="post_menstrual">Post-menstrual</option>
                                        <option value="ovulation">Ovulation</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Notes</label>
                                    <textarea class="form-control" id="notesText" rows="3" placeholder="How does your skin feel today? Any observations?"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Products Section -->
                        <div class="mt-4">
                            <h6>Products Used Today</h6>
                            <div id="productsSection">
                                <div class="product-entry mb-2">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" placeholder="Product name" oninput="searchProducts(this)">
                                            <div class="product-suggestions" style="display:none;"></div>
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select">
                                                <option value="Morning">Morning</option>
                                                <option value="Evening">Evening</option>
                                                <option value="Both">Both</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" class="form-control" placeholder="Notes">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger" onclick="removeProduct(this)">×</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addProductField()">+ Add Another Product</button>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" onclick="saveEntry()">Save Entry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../js/skin-diary.js"></script>
    <script>
        // Initialize sliders
        function initializeSliders() {
            const sliders = document.querySelectorAll('.rating-slider');
            sliders.forEach(slider => {
                const valueId = slider.id.replace('Slider', 'Value');
                const valueSpan = document.getElementById(valueId);
                
                if (valueSpan) {
                    slider.addEventListener('input', function() {
                        valueSpan.textContent = this.value;
                    });
                    valueSpan.textContent = slider.value;
                }
            });
        }
        
        // Calendar initialization
        document.addEventListener('DOMContentLoaded', function() {
            initializeSliders();
            initializeCalendar();
            loadRecentEntries();
            loadStats();
        });
        
        // Calendar functions
        let calendar;
        function initializeCalendar() {
            const calendarEl = document.getElementById('calendar');
            
            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek'
                },
                dayMaxEvents: true,
                dateClick: function(info) {
                    loadEntryForDate(info.dateStr);
                },
                events: function(fetchInfo, successCallback, failureCallback) {
                    // Load entries for the visible month
                    const month = fetchInfo.start.getMonth() + 1;
                    const year = fetchInfo.start.getFullYear();
                    
                    fetch(`../Backend/skin_diary.php`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            action: 'get_entries',
                            month: month,
                            year: year
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const events = data.entries.map(entry => ({
                                title: '📝',
                                start: entry.entry_date,
                                allDay: true,
                                classNames: ['has-entry'],
                                extendedProps: {
                                    ratings: {
                                        hydration: entry.hydration_rating,
                                        acne: entry.acne_rating,
                                        redness: entry.redness_rating
                                    }
                                }
                            }));
                            successCallback(events);
                        }
                    });
                }
            });
            
            calendar.render();
        }
        
        // Entry functions
        async function loadEntryForDate(date) {
            try {
                const response = await fetch('../Backend/skin_diary.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'get_entry',
                        entry_date: date
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showEntryModal(result.entry, date);
                } else {
                    // No entry for this date, show empty form
                    showEntryModal(null, date);
                }
            } catch (error) {
                console.error('Error loading entry:', error);
            }
        }
        
        function showEntryModal(entry = null, date = null) {
            const modal = new bootstrap.Modal(document.getElementById('entryModal'));
            const modalTitle = document.getElementById('entryModalTitle');
            
            if (date) {
                document.getElementById('entryDate').value = date;
            } else {
                date = new Date().toISOString().split('T')[0];
                document.getElementById('entryDate').value = date;
            }
            
            if (entry) {
                modalTitle.textContent = `Edit Entry - ${new Date(date).toLocaleDateString()}`;
                document.getElementById('entryId').value = entry.id;
                
                // Set slider values
                setSliderValue('hydrationSlider', entry.hydration_rating);
                setSliderValue('acneSlider', entry.acne_rating);
                setSliderValue('rednessSlider', entry.redness_rating);
                setSliderValue('textureSlider', entry.texture_rating);
                setSliderValue('oilinessSlider', entry.oiliness_rating);
                setSliderValue('stressSlider', entry.stress_level);
                setSliderValue('dietSlider', entry.diet_quality);
                
                // Set other fields
                document.getElementById('sleepInput').value = entry.sleep_hours || '';
                document.getElementById('weatherSelect').value = entry.weather || '';
                document.getElementById('menstrualSelect').value = entry.menstrual_cycle || '';
                document.getElementById('notesText').value = entry.notes || '';
                
                // Set products
                // TODO: Implement product loading
            } else {
                modalTitle.textContent = `New Entry - ${new Date(date).toLocaleDateString()}`;
                document.getElementById('entryId').value = '';
                resetEntryForm();
            }
            
            modal.show();
        }
        
        function setSliderValue(sliderId, value) {
            const slider = document.getElementById(sliderId);
            const valueId = sliderId.replace('Slider', 'Value');
            const valueSpan = document.getElementById(valueId);
            
            if (value) {
                slider.value = value;
                valueSpan.textContent = value;
            }
        }
        
        function resetEntryForm() {
            const sliders = document.querySelectorAll('.rating-slider');
            sliders.forEach(slider => {
                slider.value = 5;
                const valueId = slider.id.replace('Slider', 'Value');
                document.getElementById(valueId).textContent = '5';
            });
            
            document.getElementById('sleepInput').value = '';
            document.getElementById('weatherSelect').value = '';
            document.getElementById('menstrualSelect').value = '';
            document.getElementById('notesText').value = '';
            document.getElementById('productsSection').innerHTML = `
                <div class="product-entry mb-2">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Product name" oninput="searchProducts(this)">
                            <div class="product-suggestions" style="display:none;"></div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option value="Morning">Morning</option>
                                <option value="Evening">Evening</option>
                                <option value="Both">Both</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" placeholder="Notes">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger" onclick="removeProduct(this)">×</button>
                        </div>
                    </div>
                </div>
            `;
        }
        
        async function saveEntry() {
    try {
        // Show loading state
        const saveBtn = document.querySelector('#entryModal .btn-primary');
        const originalText = saveBtn.textContent;
        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving...';
        
        // Collect form data
        const entryData = {
            action: 'save_entry',
            entry_date: document.getElementById('entryDate').value,
            hydration: parseInt(document.getElementById('hydrationSlider').value),
            acne: parseInt(document.getElementById('acneSlider').value),
            redness: parseInt(document.getElementById('rednessSlider').value),
            texture: parseInt(document.getElementById('textureSlider').value),
            oiliness: parseInt(document.getElementById('oilinessSlider').value),
            sleep: document.getElementById('sleepInput').value || null,
            stress: parseInt(document.getElementById('stressSlider').value),
            diet: parseInt(document.getElementById('dietSlider').value),
            weather: document.getElementById('weatherSelect').value,
            menstrual: document.getElementById('menstrualSelect').value,
            notes: document.getElementById('notesText').value
        };
        
        // Collect products
        const products = [];
        document.querySelectorAll('#productsSection .product-entry').forEach(productDiv => {
            const inputs = productDiv.querySelectorAll('input, select');
            const productName = inputs[0].value.trim();
            const timeOfDay = inputs[1].value;
            const notes = inputs[2].value.trim();
            
            if (productName) {
                products.push({
                    product_name: productName,
                    time_of_day: timeOfDay,
                    notes: notes,
                    product_id: inputs[0].dataset.productId || null
                });
            }
        });
        
        if (products.length > 0) {
            entryData.products = products;
        }
        
        const entryId = document.getElementById('entryId').value;
        if (entryId) {
            entryData.entry_id = entryId;
        }
        
        console.log('Sending entry data:', entryData);
        
        // Send to backend
        const response = await fetch('../Backend/skin_diary.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(entryData)
        });
        
        const result = await response.json();
        console.log('Response:', result);
        
        if (result.success) {
            alert(result.message || 'Entry saved successfully!');
            
            // Hide modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('entryModal'));
            if (modal) modal.hide();
            
            // Refresh data
            if (calendar) {
                calendar.refetchEvents();
            }
            loadRecentEntries();
            loadStats();
        } else {
            throw new Error(result.message || 'Failed to save entry');
        }
        
    } catch (error) {
        console.error('Error saving entry:', error);
        alert('Error: ' + error.message + '\nPlease check console for details.');
    } finally {
        // Reset button
        const saveBtn = document.querySelector('#entryModal .btn-primary');
        if (saveBtn) {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save Entry';
        }
    }
}
        
        // Product management
        function addProductField() {
            const productsSection = document.getElementById('productsSection');
            const newProduct = document.createElement('div');
            newProduct.className = 'product-entry mb-2';
            newProduct.innerHTML = `
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" class="form-control" placeholder="Product name" oninput="searchProducts(this)">
                        <div class="product-suggestions" style="display:none;"></div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select">
                            <option value="Morning">Morning</option>
                            <option value="Evening">Evening</option>
                            <option value="Both">Both</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control" placeholder="Notes">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger" onclick="removeProduct(this)">×</button>
                    </div>
                </div>
            `;
            productsSection.appendChild(newProduct);
        }
        
        function removeProduct(button) {
            const productEntry = button.closest('.product-entry');
            if (document.querySelectorAll('#productsSection .product-entry').length > 1) {
                productEntry.remove();
            } else {
                // Reset first product entry instead of removing
                const inputs = productEntry.querySelectorAll('input, select');
                inputs[0].value = '';
                inputs[1].value = 'Morning';
                inputs[2].value = '';
            }
        }
        
        async function searchProducts(input) {
            const query = input.value.trim();
            const suggestionsDiv = input.parentElement.querySelector('.product-suggestions');
            
            if (query.length < 2) {
                suggestionsDiv.style.display = 'none';
                return;
            }
            
            try {
                const response = await fetch(`../Backend/products.php?search=${encodeURIComponent(query)}`);
                const products = await response.json();
                
                if (products.length > 0) {
                    suggestionsDiv.innerHTML = products.map(product => `
                        <div class="suggestion-item" onclick="selectProduct(this, '${product.name}', ${product.id})">
                            ${product.name}
                        </div>
                    `).join('');
                    suggestionsDiv.style.display = 'block';
                } else {
                    suggestionsDiv.style.display = 'none';
                }
            } catch (error) {
                console.error('Error searching products:', error);
            }
        }
        
        function selectProduct(suggestion, productName, productId) {
            const input = suggestion.closest('.product-entry').querySelector('input');
            input.value = productName;
            input.dataset.productId = productId;
            suggestion.parentElement.style.display = 'none';
        }
        
        // Recent entries loading
        async function loadRecentEntries() {
            try {
                const response = await fetch('../Backend/skin_diary.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'get_entries',
                        month: new Date().getMonth() + 1,
                        year: new Date().getFullYear()
                    })
                });
                
                const result = await response.json();
                
                if (result.success && result.entries.length > 0) {
                    displayRecentEntries(result.entries.slice(0, 10));
                } else {
                    document.getElementById('recentEntries').innerHTML = `
                        <div class="text-center py-5">
                            <p>📝 No entries yet</p>
                            <p class="text-muted">Start by adding your first skin diary entry!</p>
                            <button class="btn btn-custom mt-3" onclick="showEntryModal()">Add First Entry</button>
                        </div>
                    `;
                }
            } catch (error) {
                console.error('Error loading entries:', error);
            }
        }
        
        function displayRecentEntries(entries) {
            const container = document.getElementById('recentEntries');
            let html = '';
            
            entries.forEach(entry => {
                const date = new Date(entry.entry_date);
                const ratings = [
                    { label: '💧', value: entry.hydration_rating, color: getRatingColor(entry.hydration_rating) },
                    { label: '🤒', value: entry.acne_rating, color: getRatingColor(entry.acne_rating) },
                    { label: '🔴', value: entry.redness_rating, color: getRatingColor(entry.redness_rating) },
                    { label: '✨', value: entry.texture_rating, color: getRatingColor(entry.texture_rating) },
                    { label: '🛢️', value: entry.oiliness_rating, color: getRatingColor(entry.oiliness_rating) }
                ];
                
                html += `
                    <div class="entry-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5>${date.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' })}</h5>
                                <div class="d-flex gap-2 mt-2">
                                    ${ratings.map(rating => `
                                        <div class="rating-circle ${rating.color}">
                                            ${rating.label}<br><small>${rating.value || '-'}</small>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-outline-primary" onclick="loadEntryForDate('${entry.entry_date}')">
                                    View/Edit
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }
        
        function getRatingColor(rating) {
            if (!rating) return '';
            if (rating <= 3) return 'rating-1-3';
            if (rating <= 7) return 'rating-4-7';
            return 'rating-8-10';
        }
        
        // Stats loading
        async function loadStats() {
            try {
                const response = await fetch('../Backend/skin_diary.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'get_stats',
                        month: new Date().getMonth() + 1,
                        year: new Date().getFullYear()
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    const stats = result.stats;
                    
                    document.getElementById('monthEntries').textContent = stats.total_entries || 0;
                    document.getElementById('avgHydration').textContent = stats.avg_hydration ? stats.avg_hydration.toFixed(1) : '-';
                    document.getElementById('avgAcne').textContent = stats.avg_acne ? stats.avg_acne.toFixed(1) : '-';
                    
                    // Calculate consistency (entries this month / days passed)
                    const daysInMonth = new Date(new Date().getFullYear(), new Date().getMonth() + 1, 0).getDate();
                    const daysPassed = Math.min(new Date().getDate(), daysInMonth);
                    const consistency = Math.round(((stats.total_entries || 0) / daysPassed) * 100);
                    document.getElementById('consistency').textContent = Math.min(consistency, 100) + '%';
                }
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }
    </script>
</body>
</html>