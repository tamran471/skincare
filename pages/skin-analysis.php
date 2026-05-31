<?php
session_start();
// Proper session check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login_signup.php");
    exit();
}

// Include database configuration
require_once '../Backend/config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Skin Analysis - Derma Care</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    /* Inline styling for quick fix — you can move this to style.css later */
    body {
      font-family: Arial black, sans-serif;
      background: #f9f9f9;
      margin: 0;
      color: #333;
    }

    header,
    footer {
      background: #d4a4a4;
      color: black;
      text-align: center;
      padding: 15px;
    }

    nav {
      background: #d4a4a4;
      text-align: center;
      padding: 10px;
    }

    nav a {
      margin: 0 10px;
      text-decoration: none;
      color: #333;
      font-weight: bold;
    }

    .btn-custom {
      background-color: #ff6b81;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
    }

    .btn-custom:hover {
      background-color: #ff4d6d;
    }

    #preview {
      display: none;
      margin-top: 15px;
      max-width: 200px;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
    }

    #result {
      margin-top: 25px;
      text-align: center;
      font-size: 18px;
    }

    .analysis-card {
      background: white;
      border-radius: 10px;
      padding: 20px;
      margin: 20px 0;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
  </style>
</head>

<body>

  <header>
    <h1>Derma Care</h1>
  </header>

  <nav>
    <a href="index.php">Home</a>
    <a href="../pages/skin-analysis.php">Skin Analysis</a>
    <a href="../pages/recommendations.php">Recommendations</a>
    <a href="../pages/ai-dermatologist.php">AI Dermatologist</a>
    <a href="../pages/appointment.php">Appointment</a>
    <a href="../pages/account.php">My Account</a>
    <a href="../pages/admin.php">Admin</a>

    <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="float:right; color:red; font-weight:bold;">
      Logout
    </a>
  </nav>
  

  <section class="h6">
    <div class="container py-5">
      <div class="text-center">
        <h2>Skin Analysis</h2>
        <p><b>Upload your photo to let our AI detect your skin type.</b></p>

        <input type="file" id="photo" class="form-control w-50 mx-auto my-3" accept="image/*">
        <img id="preview" src="#" alt="Preview">

        <button id="analyzeBtn" class="btn btn-custom mt-3">Analyze Skin</button>

        <div id="result"></div>
      </div>

      <!-- Analysis History -->
      <div class="mt-5">
        <h3 class="text-center">Your Analysis History</h3>
        <div id="analysisHistory">
          <!-- History will be loaded here -->
        </div>
      </div>
    </div>
  </section>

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

  <script>
    const photoInput = document.getElementById('photo');
    const previewImg = document.getElementById('preview');
    const analyzeBtn = document.getElementById('analyzeBtn');
    const resultDiv = document.getElementById('result');
    const historyDiv = document.getElementById('analysisHistory');

    // Show image preview
    photoInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (file) {
        previewImg.src = URL.createObjectURL(file);
        previewImg.style.display = 'block';
      }
    });

    // Analyze skin and save to database
    analyzeBtn.addEventListener('click', async () => {
      if (!photoInput.files[0]) {
        alert("Please upload your photo first!");
        return;
      }

      resultDiv.innerHTML = "<p>Analyzing your skin... Please wait ⏳</p>";
      
      // Simulate AI analysis
      setTimeout(async () => {
        const skinTypes = ["Oily", "Dry", "Normal", "Combination", "Sensitive"];
        const concernsList = ["Acne", "Dryness", "Oiliness", "Redness", "Pigmentation", "Wrinkles"];
        
        const randomType = skinTypes[Math.floor(Math.random() * skinTypes.length)];
        const randomConcern = concernsList[Math.floor(Math.random() * concernsList.length)];
        
        let suggestion = "";
        switch (randomType) {
          case "Oily":
            suggestion = "Use oil-free moisturizer and salicylic acid cleanser to control excess sebum. Avoid heavy creams.";
            break;
          case "Dry":
            suggestion = "Hydrate your skin with hyaluronic acid and a rich moisturizer. Use gentle cleansers.";
            break;
          case "Normal":
            suggestion = "Maintain a balanced skincare routine with gentle cleanser and daily SPF protection.";
            break;
          case "Combination":
            suggestion = "Use a gel cleanser and lightweight moisturizer. Focus toner on oily zones like T-zone.";
            break;
          case "Sensitive":
            suggestion = "Choose fragrance-free, hypoallergenic products and avoid harsh exfoliants or alcohol.";
            break;
        }

        // Prepare data for database
        const analysisData = {
          skin_type: randomType,
          concerns: randomConcern,
          analysis_results: suggestion
        };

        try {
          // Save to database via AJAX
          const response = await fetch('../Backend/skin_analysis.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
            },
            body: JSON.stringify({
              action: 'save_analysis',
              ...analysisData
            })
          });

          const result = await response.json();

          if (result.success) {
            resultDiv.innerHTML = `
              <div class="analysis-card">
                <h4>✅ Analysis Complete!</h4>
                <p><strong>Skin Type:</strong> ${randomType}</p>
                <p><strong>Main Concern:</strong> ${randomConcern}</p>
                <p><strong>Recommendations:</strong> ${suggestion}</p>
                <p class="text-success"><small>Analysis saved to your history</small></p>
              </div>
            `;
            
            // Reload history
            loadAnalysisHistory();
          } else {
            resultDiv.innerHTML = `
              <div class="analysis-card">
                <h4>Analysis Complete</h4>
                <p><strong>Skin Type:</strong> ${randomType}</p>
                <p><strong>Recommendations:</strong> ${suggestion}</p>
                <p class="text-warning"><small>Note: Could not save to history</small></p>
              </div>
            `;
          }
        } catch (error) {
          console.error('Error saving analysis:', error);
          resultDiv.innerHTML = `
            <div class="analysis-card">
              <h4>Analysis Complete</h4>
              <p><strong>Skin Type:</strong> ${randomType}</p>
              <p><strong>Recommendations:</strong> ${suggestion}</p>
            </div>
          `;
        }
      }, 2000);
    });
    

    // Load analysis history
    async function loadAnalysisHistory() {
      try {
        const response = await fetch('../Backend/skin_analysis.php?action=get_history');
        const result = await response.json();
        
        if (result.success && result.data.length > 0) {
          let html = '';
          result.data.forEach(analysis => {
            html += `
              <div class="analysis-card">
                <div class="d-flex justify-content-between">
                  <h5>${analysis.skin_type} Skin</h5>
                  <small class="text-muted">${analysis.formatted_date}</small>
                </div>
                <p><strong>Concerns:</strong> ${analysis.concerns || 'No specific concerns'}</p>
                <p><strong>Results:</strong> ${analysis.analysis_results || 'No detailed results'}</p>
              </div>
            `;
          });
          historyDiv.innerHTML = html;
        } else {
          historyDiv.innerHTML = '<p class="text-center text-muted">No analysis history found.</p>';
        }
      } catch (error) {
        console.error('Error loading history:', error);
        historyDiv.innerHTML = '<p class="text-center text-danger">Error loading history</p>';
      }
    }

    // Load history on page load
    document.addEventListener('DOMContentLoaded', loadAnalysisHistory);
  </script>

</body>
</html>