<?php
// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']) && isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$user_name = $_SESSION['user_name'] ?? 'User';

// ADD THIS NEW LINE:
$is_admin = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <header>
        <h1>Derma Care</h1>
    </header>

   <nav>
    <a href="index.php">Home</a>
    <a href="skin-analysis.php">Skin Analysis</a>
    <a href="recommendations.php">Recommendations</a>
    <a href="ai-dermatologist.php">AI Dermatologist</a>
    <a href="appointment.php">Appointment</a>
    <a href="account.php">My Account</a>
    
    <!-- CHANGE THIS LINE: Add condition around Admin link -->
    <?php if($is_admin): ?>
        <a href="admin.php">Admin</a>
    <?php endif; ?>
    
    <a href="skin-diary.php">Skin Diary</a>
    
    <?php if($is_logged_in): ?>
        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="color:red; font-weight:bold;">
            Logout (<?php echo htmlspecialchars($user_name); ?>)
        </a>
    <?php else: ?>
        <a href="login_signup.php">Login</a>
    <?php endif; ?>
</nav>