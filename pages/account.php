<?php
session_start();
// Proper session check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login_signup.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Account - Derma Care</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: Arial black, sans-serif;
    }

    footer {
      background: #d4a4a4;
      color: black;
      text-align: center;
      padding: 15px;
      margin-top: 30px;
    }

    header {
      background-color: #d4a4a4;
      color: black;
      text-align: center;
      padding: 10px 0;
      font-size: 28px;
      font-weight: bold;
    }

    nav {
      background: #d4a4a4;
      text-align: center;
      padding: 10px;
    }

    nav a {
      color: black;
      text-decoration: none;
      margin: 0 15px;
      font-weight: 500;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .h1 {
      background-image: url("./css/image.css/selfie-bg.jpg20.jpg");
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center;
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #222;
      position: relative;
    }

    .profile-pic {
      width: 180px;
      height: 180px;
      border-radius: 50%;
      border: 4px solid #fff;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
      margin-bottom: 20px;
      background-color: #fff;
      object-fit: cover;
    }

    h2 {
      font-weight: bold;
      color: #222;
    }

    p {
      font-size: 18px;
      color: #333;
      cursor: pointer;
    }

    p span {
      color: #007bff;
      text-decoration: underline;
      cursor: pointer;
      margin: 0 8px;
    }
  </style>
</head>

<body>

  <header>Derma Care</header>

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

  <section class="h1">
    <img src="../assets//images/user-slelfies/profile-pic.jpg" alt="Profile Picture" class="profile-pic">
    <h2>My Account</h2>
    <p>
      <span class="text-dark" data-bs-toggle="modal" data-bs-target="#profileModal">Profile</span> |
      <span class="text-dark" data-bs-toggle="modal" data-bs-target="#historyModal">Skin Analysis History</span> |
      <span class="text-dark" data-bs-toggle="modal" data-bs-target="#recommendationsModal">Saved Recommendations</span>
    </p>
  </section>

  <!-- Profile Modal -->
  <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-4">
        <h4 class="mb-3 text-center">Profile Details</h4>
        <p><strong>Name:</strong> Ainee Malik</p>
        <p><strong>Email:</strong> ainee@example.com</p>
        <p><strong>Member Since:</strong> January 2024</p>
        <div class="text-center">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- History Modal -->
  <div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-4">
        <h4 class="mb-3 text-center">Skin Analysis History</h4>
        <ul>
          <li>📅 10 Oct 2024 - Mild Acne</li>
          <li>📅 25 Aug 2024 - Dry Skin</li>
          <li>📅 12 Jul 2024 - Pigmentation</li>
        </ul>
        <div class="text-center">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Recommendations Modal -->
  <div class="modal fade" id="recommendationsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-4">
        <h4 class="mb-3 text-center">Saved Recommendations</h4>
        <ul>
          <li>✨ Use Aloe Vera Gel daily</li>
          <li>🧴 Apply SPF 50 Sunscreen every morning</li>
          <li>💧 Stay hydrated (8 glasses/day)</li>
        </ul>
        <div class="text-center">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
</body>

</html>