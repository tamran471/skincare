<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: pages/login_signup.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  <title>Derma Care - AI Skincare Platform</title>
  <style>
    body {
      margin: 0;
      font-family: "Helvetica Neue", Arial, sans-serif;
      background: #fff;
      color: #333;
    }
    /* Header/Navbar */
    .navbar {
      position: fixed;
      top: 0;
      width: 100%;
      background: #000;
      color: white;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 1000;
    }
    .navbar h1 {
      margin: 0;
      font-size: 22px;
      letter-spacing: 1px;
    }
    .navbar nav a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: 500;
      font-size: 14px;
    }
    .navbar nav a:hover {
      color: #f4a261;
    }

    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      color: #333;
      margin: 0;
    }

    /* Header */
    header {
      background: #000;
      color: white;
      text-align: center;
      padding: 20px;
    }

    /* Hero Section */
    .hero {
      position: relative;
      height: 100vh;
      background: linear-gradient(135deg, #8f8787, #d4a4a4);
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
      background: rgba(0, 0, 0, 0.45);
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
      background-color: #ff85c1;
      transform: translateY(-2px);
      color: white;
    }

    /* Cards */
    .card-custom {
      background: #000;
      color: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    /* Footer */
    footer {
      background: #000;
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 30px;
    }

    /* Content Sections */
    .content {
      max-width: 1200px;
      margin: auto;
      padding: 100px 20px 60px;
      text-align: center;
    }
    .content h2 {
      font-size: 26px;
      margin-bottom: 20px;
    }

    /* Product Showcase */
    .products {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
      margin-top: 30px;
    }
    .product-box {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      width: 280px;
      padding: 20px;
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .product-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .product-box img {
      max-width: 100%;
      border-radius: 8px;
      margin-bottom: 15px;
    }
    .product-box h3 {
      margin: 10px 0;
      font-size: 18px;
    }
    .product-box p {
      font-size: 14px;
      color: #666;
    }

    /* Chatbot/Appointment */
    textarea, input[type="date"], input[type="time"], input[type="file"] {
      padding: 10px;
      width: 250px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .btn {
      background-color: #ff69b4;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      margin: 10px;
    }
    .btn:hover {
      background-color: #ff85c1;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <h1>Derma Care</h1>
    <nav>
      <a href="#home">Home</a>
      <a href="pages/skin-analysis.php">Skin Analysis</a>
      <a href="pages/recommendations.php">Shop</a>
      <a href="pages/ai-dermatologist.php">AI Dermatologist</a>
      <a href="pages/appointment.php">Consultation</a>
      <a href="pages/account.php">My Account</a>
      <a href="pages/admin.php">Admin</a>
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="color:red; font-weight:bold;">
          Logout (<?php echo $_SESSION['user_name'] ?? 'User'; ?>)
        </a>
      <?php else: ?>
        <a href="pages/login_signup.php">Login</a>
      <?php endif; ?>
    </nav>
  </div>

  <!-- Hero -->
  <section id="home" class="hero">
    <div class="hero-content">
      <h1>Welcome to Derma Care</h1>
      <p>Your AI-powered skincare partner</p>
      <a href="pages/skin-analysis.php" class="btn-custom">Upload Selfie to Detect Skin Type</a>
    </div>
  </section>

  <!-- Skin Analysis -->
  <section id="skin-analysis" class="content">
    <h2>Skin Analysis</h2>
    <p>Upload your photo to let our AI detect your skin type.</p>
    <a href="pages/skin-analysis.php" class="btn-custom">Start Skin Analysis</a>
  </section>

  <!-- Product Recommendations -->
  <section id="products" class="content">
    <h2>Personalized Recommendations</h2>
    <p>Discover products tailored for your skin type</p>
    <div class="products">
      <div class="product-box">
        <img src="https://via.placeholder.com/250x250" alt="Hydrating Cream">
        <h3>Hydrating Cream</h3>
        <p>Best for Dry Skin</p>
      </div>
      <div class="product-box">
        <img src="https://via.placeholder.com/250x250" alt="Oil-Free Facewash">
        <h3>Oil-Free Facewash</h3>
        <p>Best for Oily Skin</p>
      </div>
      <div class="product-box">
        <img src="https://via.placeholder.com/250x250" alt="Vitamin C Serum">
        <h3>Vitamin C Serum</h3>
        <p>Brightens & Repairs Skin</p>
      </div>
    </div>
    <a href="pages/recommendations.php" class="btn-custom">View All Recommendations</a>
  </section>

  <!-- AI Dermatologist Chatbot -->
  <section id="chatbot" class="content">
    <h2>AI Dermatologist</h2>
    <p>Ask your skincare questions below:</p>
    <a href="pages/ai-dermatologist.php" class="btn-custom">Chat with AI Doctor</a>
  </section>

  <!-- Appointment -->
  <section id="appointment" class="content">
    <h2>Book a Consultation</h2>
    <p>Select a date and time to consult with a dermatologist.</p>
    <a href="pages/appointment.php" class="btn-custom">Book Appointment</a>
  </section>

  <!-- Account -->
  <section id="account" class="content">
    <h2>My Account</h2>
    <p>Manage your profile, view history, and saved recommendations</p>
    <a href="pages/account.php" class="btn-custom">Go to My Account</a>
  </section>

  <!-- Admin Dashboard -->
  <?php if(isset($_SESSION['user_id']) && $_SESSION['user_email'] === 'admin@dermacare.com'): ?>
  <section id="admin" class="content">
    <h2>Admin Dashboard</h2>
    <div class="products">
      <div class="product-box"><h3>Manage Users</h3></div>
      <div class="product-box"><h3>Manage Products</h3></div>
      <div class="product-box"><h3>Appointments</h3></div>
    </div>
    <a href="pages/admin.php" class="btn-custom">Admin Panel</a>
  </section>
  <?php endif; ?>

  <!-- Footer -->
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
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    // Add active class to current section in navigation
    window.addEventListener('scroll', function() {
      const sections = document.querySelectorAll('section');
      const navLinks = document.querySelectorAll('.navbar nav a');
      
      let current = '';
      sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (pageYOffset >= sectionTop - 60) {
          current = section.getAttribute('id');
        }
      });

      navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href').substring(1) === current) {
          link.classList.add('active');
        }
      });
    });
  </script>
</body>
</html>