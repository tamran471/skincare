<?php
include 'config.php';

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

session_start();
$database = new Database();
$db = $database->getConnection();

// ============================================
// 1. PRODUCT SEARCH FOR SKIN DIARY
// ============================================
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    
    $query = "SELECT id, name, category, image_path FROM products WHERE name LIKE :search LIMIT 10";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':search', $search);
    $stmt->execute();
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($products);
    exit();
}

// ============================================
// 2. GET ALL PRODUCTS FOR DROPDOWN
// ============================================
if (isset($_GET['all']) && $_GET['all'] == 'true') {
    $query = "SELECT id, name, category, image_path FROM products ORDER BY name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($products);
    exit();
}

// ============================================
// 3. ORIGINAL FUNCTIONALITY (for recommendations)
// ============================================
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$skin_type = isset($_SESSION['skin_type']) ? $_SESSION['skin_type'] : 'All';

if ($category == 'all') {
    $query = "SELECT * FROM products WHERE skin_type = :skin_type OR skin_type = 'All'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':skin_type', $skin_type);
} else {
    $query = "SELECT * FROM products WHERE category = :category AND (skin_type = :skin_type OR skin_type = 'All')";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':skin_type', $skin_type);
}

$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($products);
?>