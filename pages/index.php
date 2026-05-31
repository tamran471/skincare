<?php
session_start();
// Redirect to login if not authenticated
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: pages/login_signup.php");
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Derma Care - Home</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* ===========================
       GlowBeauty Global Styles
       =========================== */

    body {
      font-family: Arial black, sans-serif;
      background: #f9f9f9;
      color: #333;
      margin: 0;
    }

    /* Header */
    header {
      background: #d4a4a4;
      color: black;
      text-align: center;
      padding: 20px;
    }

    /* Navigation */
    nav {
      background: #d4a4a4;
      text-align: center;
      padding: 10px;
    }

    nav a {
      color: black;
      text-decoration: none;
      margin: 0 12px;
      font-weight: bold;
      transition: 0.3s;
    }

    nav a:hover {
      text-decoration: underline;
      color: #ffb6c1;
    }

    /* Hero Section */
.hero {
  position: relative;
  height: 100vh;
  background: url("../assets/images/user-slelfies/selfie-bg.jpg14.jpg") no-repeat center center/cover;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}

.hero::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.45); /* dark overlay for readability */
}


    .hero-content {
      position: relative;
      z-index: 2;
      color: white;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }

    .hero p {
      font-size: 1.3rem;
      margin-top: 10px;
    }

    .btn-custom {
      background-color: #ff69b4;
      color: white;
      border-radius: 30px;
      padding: 12px 25px;
      font-weight: 500;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn-custom:hover {
      background-color: #a15078;
      transform: translateY(-2px);
      color: white;
    }

    /* Cards */
    .card-custom {
      background: #d4a4a4;
      color: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Footer */
    footer {
      background: #d4a4a4;
      color: black;
      text-align: center;
      padding: 15px;
      margin-top: 30px;
    }

    .h1 {
      background-image: url("../images/user-slelfies/selfie-bg.jpg11.jpg");
      background-repeat: no-repeat;
      background-size: 100%;
      position: relative;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .h2 {
      background-image: url("../images/user-slelfies/selfie-bg.jpg15.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      margin: 0;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .h3 {
      background-image: url("../images/user-slelfies/selfie-bg.jpg17.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      margin: 0;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .h4 {
      background-image: url("../images/user-slelfies/selfie-bg.jpg19.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      margin: 0;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
    }

    .h5 {
      background-image: url("../images/user-slelfies/selfie-bg.jpg2.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      margin: 0;
      overflow: hidden;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .h6 {
      background-image: url("../images/user-slelfies/selfie-bg.jpg18.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      margin: 0;
      overflow: hidden;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    body {
      height: auto;
      overflow-y: auto !important;
    }
  </style>
</head>

<body>

  <header>
    <h1>DERMA CARE</h1>
    <p>AI Skincare & Virtual Dermatology</p>
  </header>

  <nav>
    <a href="../pages/index.php">Home</a>
    <a href="../pages/skin-analysis.php">Skin Analysis</a>
    <a href="../pages/recommendations.php">Recommendations</a>
    <a href="../pages/ai-dermatologist.php">AI Dermatologist</a>
    <a href="../pages/appointment.php">Appointment</a>
    <a href="../pages/account.php">My Account</a>
    <a href="../pages/admin.php">Admin</a>
     <a href="skin-diary.php" <?php echo basename($_SERVER['PHP_SELF']) == 'skin-diary.php' ? 'class="active"' : ''; ?>>Skin Diary</a>
    <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="float:right; color:red; font-weight:bold;">
      Logout (<?php echo htmlspecialchars($user_name); ?>)
    </a>
  </nav>

  <section class="hero">
    <div class="hero-content text-center text-white">
      <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
      <p>Your AI-powered skincare partner</p>
      <a href="../pages/skin-analysis.php" class="btn btn-custom mt-3">
        Upload Selfie to Detect Skin Type
      </a>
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

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>