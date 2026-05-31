<?php
// Backend/auth.php
function isAdmin() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        return false;
    }
    
    // Check session first
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        return true;
    }
    
    return false;
}

function requireAdmin() {
    if (!isAdmin()) {
        header("Location: ../pages/index.php");
        exit();
    }
}
?>