<?php
session_start();
// Proper session check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login_signup.php");
    exit();
}

// ============ ADD THESE 3 LINES ============
// Check if user is admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
// ===========================================

// Database connection
require_once '../config.php';

// Check if user is admin
$success_message = '';
$error_message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add Doctor
    if (isset($_POST['add_doctor'])) {
        $name = $_POST['doctor_name'];
        $specialization = $_POST['specialization'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $experience = $_POST['experience'];
        $qualification = $_POST['qualification'];
        $availability = $_POST['availability'] ?? 'available';
        
        try {
            $stmt = $conn->prepare("INSERT INTO doctors (name, specialization, email, phone, experience, qualification, availability) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssiss", $name, $specialization, $email, $phone, $experience, $qualification, $availability);
            
            if ($stmt->execute()) {
                $success_message = "Doctor added successfully!";
            } else {
                $error_message = "Error adding doctor: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error adding doctor: " . $e->getMessage();
        }
    }
    
    // Update Doctor
    if (isset($_POST['update_doctor'])) {
        $doctor_id = $_POST['doctor_id'];
        $name = $_POST['doctor_name'];
        $specialization = $_POST['specialization'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $experience = $_POST['experience'];
        $qualification = $_POST['qualification'];
        $availability = $_POST['availability'] ?? 'available';
        
        try {
            $stmt = $conn->prepare("UPDATE doctors SET name=?, specialization=?, email=?, phone=?, experience=?, qualification=?, availability=? WHERE id=?");
            $stmt->bind_param("ssssissi", $name, $specialization, $email, $phone, $experience, $qualification, $availability, $doctor_id);
            
            if ($stmt->execute()) {
                $success_message = "Doctor updated successfully!";
            } else {
                $error_message = "Error updating doctor: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error updating doctor: " . $e->getMessage();
        }
    }
    
    // Delete Doctor
    if (isset($_POST['delete_doctor'])) {
        $doctor_id = $_POST['doctor_id'];
        
        try {
            $stmt = $conn->prepare("DELETE FROM doctors WHERE id=?");
            $stmt->bind_param("i", $doctor_id);
            
            if ($stmt->execute()) {
                $success_message = "Doctor deleted successfully!";
            } else {
                $error_message = "Error deleting doctor: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error deleting doctor: " . $e->getMessage();
        }
    }
    
    // Add Product
    if (isset($_POST['add_product'])) {
        $name = $_POST['product_name'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        $price = $_POST['price'];
        $skin_type = $_POST['skin_type'];
        $rating = $_POST['rating'];
        $image_path = $_POST['image_path'];
        
        try {
            $stmt = $conn->prepare("INSERT INTO products (name, description, category, price, skin_type, rating, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssdsss", $name, $description, $category, $price, $skin_type, $rating, $image_path);
            
            if ($stmt->execute()) {
                $success_message = "Product added successfully!";
            } else {
                $error_message = "Error adding product: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error adding product: " . $e->getMessage();
        }
    }
    
    // Update Product
    if (isset($_POST['update_product'])) {
        $product_id = $_POST['product_id'];
        $name = $_POST['product_name'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        $price = $_POST['price'];
        $skin_type = $_POST['skin_type'];
        $rating = $_POST['rating'];
        $image_path = $_POST['image_path'];
        
        try {
            $stmt = $conn->prepare("UPDATE products SET name=?, description=?, category=?, price=?, skin_type=?, rating=?, image_path=? WHERE id=?");
            $stmt->bind_param("sssdsssi", $name, $description, $category, $price, $skin_type, $rating, $image_path, $product_id);
            
            if ($stmt->execute()) {
                $success_message = "Product updated successfully!";
            } else {
                $error_message = "Error updating product: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error updating product: " . $e->getMessage();
        }
    }
    
    // Delete Product
    if (isset($_POST['delete_product'])) {
        $product_id = $_POST['product_id'];
        
        try {
            $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
            $stmt->bind_param("i", $product_id);
            
            if ($stmt->execute()) {
                $success_message = "Product deleted successfully!";
            } else {
                $error_message = "Error deleting product: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error deleting product: " . $e->getMessage();
        }
    }
    
    // Update User
    if (isset($_POST['update_user'])) {
        $user_id = $_POST['user_id'];
        $name = $_POST['user_name'];
        $email = $_POST['email'];
        $skin_type = $_POST['skin_type'];
        
        try {
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, skin_type=? WHERE id=?");
            $stmt->bind_param("sssi", $name, $email, $skin_type, $user_id);
            
            if ($stmt->execute()) {
                $success_message = "User updated successfully!";
            } else {
                $error_message = "Error updating user: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error updating user: " . $e->getMessage();
        }
    }
    
    // Delete User
    if (isset($_POST['delete_user'])) {
        $user_id = $_POST['user_id'];
        
        try {
            // First delete user's appointments to maintain referential integrity
            $stmt = $conn->prepare("DELETE FROM appointments WHERE user_id=?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            
            // Then delete the user
            $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
            $stmt->bind_param("i", $user_id);
            
            if ($stmt->execute()) {
                $success_message = "User deleted successfully!";
            } else {
                $error_message = "Error deleting user: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error deleting user: " . $e->getMessage();
        }
    }
    
    // Update Appointment Status
    if (isset($_POST['update_appointment_status'])) {
        $appointment_id = $_POST['appointment_id'];
        $status = $_POST['status'];
        
        try {
            $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=?");
            $stmt->bind_param("si", $status, $appointment_id);
            
            if ($stmt->execute()) {
                $success_message = "Appointment status updated successfully!";
            } else {
                $error_message = "Error updating appointment: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error updating appointment: " . $e->getMessage();
        }
    }
    
    // Delete Appointment
    if (isset($_POST['delete_appointment'])) {
        $appointment_id = $_POST['appointment_id'];
        
        try {
            $stmt = $conn->prepare("DELETE FROM appointments WHERE id=?");
            $stmt->bind_param("i", $appointment_id);
            
            if ($stmt->execute()) {
                $success_message = "Appointment deleted successfully!";
            } else {
                $error_message = "Error deleting appointment: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error deleting appointment: " . $e->getMessage();
        }
    }
}

// Initialize variables to prevent undefined errors
$stats = ['total_users' => 0, 'total_products' => 0, 'total_appointments' => 0, 'total_doctors' => 0];
$doctors = [];
$users = [];
$products = [];
$appointments = [];
$recent_appointments = [];

// Load all data from database
try {
    // Get statistics
    // Total users
    $stmt = $conn->prepare("SELECT COUNT(*) as total_users FROM users");
    $stmt->execute();
    $result = $stmt->get_result();
    $stats['total_users'] = $result->fetch_assoc()['total_users'];
    
    // Total products
    $stmt = $conn->prepare("SELECT COUNT(*) as total_products FROM products");
    $stmt->execute();
    $result = $stmt->get_result();
    $stats['total_products'] = $result->fetch_assoc()['total_products'];
    
    // Total appointments
    $stmt = $conn->prepare("SELECT COUNT(*) as total_appointments FROM appointments");
    $stmt->execute();
    $result = $stmt->get_result();
    $stats['total_appointments'] = $result->fetch_assoc()['total_appointments'];
    
    // Total doctors
    $stmt = $conn->prepare("SELECT COUNT(*) as total_doctors FROM doctors");
    $stmt->execute();
    $result = $stmt->get_result();
    $stats['total_doctors'] = $result->fetch_assoc()['total_doctors'];
    
    // Load all doctors
    $stmt = $conn->prepare("SELECT * FROM doctors ORDER BY created_at DESC");
    $stmt->execute();
    $doctors = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Load all users
    $stmt = $conn->prepare("SELECT id, email, skin_type, created_at FROM users ORDER BY created_at DESC");
    $stmt->execute();
    $users_result = $stmt->get_result();
    $users = [];
    while ($user = $users_result->fetch_assoc()) {
        $user['name'] = $user['email'];
        $users[] = $user;
    }
    
    // Load all products
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY created_at DESC");
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Load all appointments
    $stmt = $conn->prepare("
        SELECT a.*, u.email as user_email 
        FROM appointments a 
        JOIN users u ON a.user_id = u.id 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ");
    $stmt->execute();
    $appointments_result = $stmt->get_result();
    $appointments = [];
    while ($appointment = $appointments_result->fetch_assoc()) {
        $appointment['user_name'] = $appointment['user_email'];
        $appointments[] = $appointment;
    }
    
} catch (Exception $e) {
    $error_message = "Error loading data: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - Derma Care</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css//style.css">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f8f9fa;
    }

    .dashboard-card {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .dashboard-card:hover {
      transform: translateY(-5px);
    }

    .card-icon {
      font-size: 2.5rem;
      margin-bottom: 15px;
    }

    .card-number {
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 5px;
    }

    .card-label {
      font-size: 1rem;
      opacity: 0.9;
    }

    .section-card {
      background: white;
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 30px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      border: none;
    }

    .table-card {
      background: white;
      border-radius: 15px;
      padding: 0;
      margin-bottom: 30px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .table-card .table {
      margin-bottom: 0;
    }

    .table-card th {
      background: #d4a4a4;
      color: black;
      border: none;
      padding: 15px;
      font-weight: 600;
    }

    .table-card td {
      padding: 12px 15px;
      vertical-align: middle;
    }

    .action-buttons {
      display: flex;
      gap: 5px;
      flex-wrap: wrap;
    }

    .btn-sm {
      padding: 4px 8px;
      font-size: 0.8rem;
    }

    .status-badge {
      padding: 5px 10px;
      border-radius: 15px;
      font-size: 0.8rem;
      font-weight: 500;
    }

    .status-available { background: #d4edda; color: #155724; }
    .status-busy { background: #fff3cd; color: #856404; }
    .status-leave { background: #f8d7da; color: #721c24; }
    .status-scheduled { background: #d1ecf1; color: #0c5460; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }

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

    .modal-header {
      background: #d4a4a4;
      color: black;
    }

    .btn-custom {
      background-color: #ff66a3;
      color: black;
      border: none;
      border-radius: 30px;
      padding: 10px 25px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-custom:hover {
      background-color: #e05590;
      transform: translateY(-2px);
    }

    .product-image {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 5px;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      background: #d4a4a4;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: black;
      font-weight: bold;
    }
  </style>
</head>
<body>

<header>
  <h1>Derma Care - Admin Dashboard</h1>
</header>

<nav>
  <a href="index.php">Home</a>
  <a href="skin-analysis.php">Skin Analysis</a>
  <a href="recommendations.php">Recommendations</a>
  <a href="ai-dermatologist.php">AI Dermatologist</a>
  <a href="appointment.php">Appointment</a>
  <a href="account.php">My Account</a>
  <a href="admin.php" class="active">Admin</a>
  <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="color:red; font-weight:bold;">
    Logout
  </a>
</nav>

<section class="py-5">
  <div class="container">
    <!-- Success/Error Messages -->
    <?php if ($success_message): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $success_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <?php if ($error_message): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-5">
      <div class="col-md-3">
        <div class="dashboard-card text-center">
          <div class="card-icon">
            <i class="fas fa-users"></i>
          </div>
          <div class="card-number"><?php echo $stats['total_users']; ?></div>
          <div class="card-label">Total Users</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-card text-center">
          <div class="card-icon">
            <i class="fas fa-shopping-bag"></i>
          </div>
          <div class="card-number"><?php echo $stats['total_products']; ?></div>
          <div class="card-label">Total Products</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-card text-center">
          <div class="card-icon">
            <i class="fas fa-calendar-check"></i>
          </div>
          <div class="card-number"><?php echo $stats['total_appointments']; ?></div>
          <div class="card-label">Total Appointments</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-card text-center">
          <div class="card-icon">
            <i class="fas fa-user-md"></i>
          </div>
          <div class="card-number"><?php echo $stats['total_doctors']; ?></div>
          <div class="card-label">Total Doctors</div>
        </div>
      </div>
    </div>

    <!-- Tabs for Different Sections -->
    <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="doctors-tab" data-bs-toggle="tab" data-bs-target="#doctors" type="button" role="tab">
          <i class="fas fa-user-md me-2"></i>Manage Doctors (<?php echo count($doctors); ?>)
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">
          <i class="fas fa-users me-2"></i>Manage Users (<?php echo count($users); ?>)
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">
          <i class="fas fa-shopping-bag me-2"></i>Manage Products (<?php echo count($products); ?>)
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="appointments-tab" data-bs-toggle="tab" data-bs-target="#appointments" type="button" role="tab">
          <i class="fas fa-calendar-alt me-2"></i>Appointments (<?php echo count($appointments); ?>)
        </button>
      </li>
    </ul>

    <div class="tab-content" id="adminTabsContent">
      
      <!-- Doctors Tab -->
      <div class="tab-pane fade show active" id="doctors" role="tabpanel">
        <div class="section-card">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-user-md me-2"></i>Doctors Management</h4>
            <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
              <i class="fas fa-plus me-2"></i>Add New Doctor
            </button>
          </div>
          
          <div class="table-card">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Contact</th>
                    <th>Experience</th>
                    <th>Qualification</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($doctors as $doctor): ?>
                  <tr>
                    <td><?php echo $doctor['id']; ?></td>
                    <td>
                      <strong><?php echo htmlspecialchars($doctor['name']); ?></strong>
                    </td>
                    <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
                    <td>
                      <div><small><?php echo htmlspecialchars($doctor['email']); ?></small></div>
                      <div><small><?php echo htmlspecialchars($doctor['phone'] ?? 'N/A'); ?></small></div>
                    </td>
                    <td><?php echo $doctor['experience'] ?? '0'; ?> years</td>
                    <td><?php echo htmlspecialchars($doctor['qualification'] ?? 'N/A'); ?></td>
                    <td>
                      <span class="status-badge status-<?php echo $doctor['availability'] ?? 'available'; ?>">
                        <?php echo ucfirst($doctor['availability'] ?? 'available'); ?>
                      </span>
                    </td>
                    <td>
                      <div class="action-buttons">
                        <button class="btn btn-warning btn-sm" onclick="editDoctor(<?php echo $doctor['id']; ?>, '<?php echo addslashes($doctor['name']); ?>', '<?php echo addslashes($doctor['specialization']); ?>', '<?php echo addslashes($doctor['email']); ?>', '<?php echo addslashes($doctor['phone'] ?? ''); ?>', '<?php echo $doctor['experience'] ?? ''; ?>', '<?php echo addslashes($doctor['qualification'] ?? ''); ?>', '<?php echo $doctor['availability'] ?? 'available'; ?>')">
                          <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" style="display: inline;">
                          <input type="hidden" name="doctor_id" value="<?php echo $doctor['id']; ?>">
                          <input type="hidden" name="delete_doctor" value="1">
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this doctor?')">
                            <i class="fas fa-trash"></i> Delete
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (empty($doctors)): ?>
                  <tr>
                    <td colspan="8" class="text-center py-4">
                      <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                      <p class="text-muted">No doctors found. Add your first doctor!</p>
                    </td>
                  </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Users Tab -->
      <div class="tab-pane fade" id="users" role="tabpanel">
        <div class="section-card">
          <h4 class="mb-4"><i class="fas fa-users me-2"></i>Users Management</h4>
          <div class="table-card">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Skin Type</th>
                    <th>Joined Date</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($users as $user): ?>
                  <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td>
                      <div class="d-flex align-items-center">
                        <div class="user-avatar me-3">
                          <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>
                        <div>
                          <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                        </div>
                      </div>
                    </td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td>
                      <span class="badge bg-info"><?php echo $user['skin_type'] ?: 'Not set'; ?></span>
                    </td>
                    <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                    <td>
                      <div class="action-buttons">
                        <button class="btn btn-warning btn-sm" onclick="editUser(<?php echo $user['id']; ?>, '<?php echo addslashes($user['name']); ?>', '<?php echo addslashes($user['email']); ?>', '<?php echo addslashes($user['skin_type'] ?? ''); ?>')">
                          <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" style="display: inline;">
                          <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                          <input type="hidden" name="delete_user" value="1">
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user? This will also delete their appointments.')">
                            <i class="fas fa-trash"></i> Delete
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Products Tab -->
      <div class="tab-pane fade" id="products" role="tabpanel">
        <div class="section-card">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-shopping-bag me-2"></i>Products Management</h4>
            <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addProductModal">
              <i class="fas fa-plus me-2"></i>Add New Product
            </button>
          </div>
          <div class="table-card">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Skin Type</th>
                    <th>Rating</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($products as $product): ?>
                  <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td>
                      <img src="<?php echo $product['image_path']; ?>" 
                           class="product-image" 
                           alt="<?php echo $product['name']; ?>"
                           onerror="this.src='../assets/images/placeholder.jpg'">
                    </td>
                    <td>
                      <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                    </td>
                    <td>
                      <small class="text-muted"><?php echo htmlspecialchars(substr($product['description'] ?? '', 0, 50)); ?>...</small>
                    </td>
                    <td>
                      <span class="badge bg-secondary"><?php echo ucfirst($product['category']); ?></span>
                    </td>
                    <td>Rs. <?php echo number_format($product['price'] ?? 0, 2); ?></td>
                    <td>
                      <span class="badge bg-info"><?php echo $product['skin_type'] ?? 'All'; ?></span>
                    </td>
                    <td>
                      <span class="badge bg-warning"><?php echo $product['rating'] ?? '0'; ?> ★</span>
                    </td>
                    <td>
                      <div class="action-buttons">
                        <button class="btn btn-warning btn-sm" onclick="editProduct(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', '<?php echo addslashes($product['description'] ?? ''); ?>', '<?php echo addslashes($product['category']); ?>', '<?php echo $product['price'] ?? 0; ?>', '<?php echo addslashes($product['skin_type'] ?? 'All'); ?>', '<?php echo $product['rating'] ?? 0; ?>', '<?php echo addslashes($product['image_path']); ?>')">
                          <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" style="display: inline;">
                          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                          <input type="hidden" name="delete_product" value="1">
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">
                            <i class="fas fa-trash"></i> Delete
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Appointments Tab -->
      <div class="tab-pane fade" id="appointments" role="tabpanel">
        <div class="section-card">
          <h4 class="mb-4"><i class="fas fa-calendar-alt me-2"></i>Appointments Management</h4>
          <div class="table-card">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Date & Time</th>
                    <th>Issue</th>
                    <th>Severity</th>
                    <th>Fee</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($appointments as $appointment): ?>
                  <tr>
                    <td><?php echo $appointment['id']; ?></td>
                    <td>
                      <div>
                        <strong><?php echo htmlspecialchars($appointment['user_name']); ?></strong>
                        <br>
                        <small class="text-muted"><?php echo htmlspecialchars($appointment['user_email']); ?></small>
                      </div>
                    </td>
                    <td>
                      <div>
                        <strong><?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?></strong>
                        <br>
                        <small><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></small>
                      </div>
                    </td>
                    <td><?php echo htmlspecialchars($appointment['skin_issue']); ?></td>
                    <td>
                      <span class="badge bg-<?php echo $appointment['severity'] === 'mild' ? 'success' : ($appointment['severity'] === 'moderate' ? 'warning' : 'danger'); ?>">
                        <?php echo ucfirst($appointment['severity']); ?>
                      </span>
                    </td>
                    <td>Rs. <?php echo number_format($appointment['consultation_fee'], 2); ?></td>
                    <td>
                      <span class="badge bg-<?php echo $appointment['payment_status'] === 'completed' ? 'success' : 'warning'; ?>">
                        <?php echo ucfirst($appointment['payment_status']); ?>
                      </span>
                    </td>
                    <td>
                      <span class="status-badge status-<?php echo $appointment['status']; ?>">
                        <?php echo ucfirst($appointment['status']); ?>
                      </span>
                    </td>
                    <td>
                      <div class="action-buttons">
                        <form method="POST" class="d-inline">
                          <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                          <input type="hidden" name="status" value="completed">
                          <input type="hidden" name="update_appointment_status" value="1">
                          <button type="submit" class="btn btn-success btn-sm" title="Mark as Completed">
                            <i class="fas fa-check"></i>
                          </button>
                        </form>
                        <form method="POST" class="d-inline">
                          <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                          <input type="hidden" name="status" value="cancelled">
                          <input type="hidden" name="update_appointment_status" value="1">
                          <button type="submit" class="btn btn-danger btn-sm" title="Cancel Appointment">
                            <i class="fas fa-times"></i>
                          </button>
                        </form>
                        <form method="POST" class="d-inline">
                          <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                          <input type="hidden" name="delete_appointment" value="1">
                          <button type="submit" class="btn btn-dark btn-sm" onclick="return confirm('Are you sure you want to delete this appointment?')" title="Delete Appointment">
                            <i class="fas fa-trash"></i>
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Add Doctor Modal -->
<div class="modal fade" id="addDoctorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Doctor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="">
        <input type="hidden" name="add_doctor" value="1">
        <div class="modal-body">
          <div class="mb-3">
            <label for="doctor_name" class="form-label">Doctor Name</label>
            <input type="text" class="form-control" id="doctor_name" name="doctor_name" required>
          </div>
          <div class="mb-3">
            <label for="specialization" class="form-label">Specialization</label>
            <input type="text" class="form-control" id="specialization" name="specialization" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="tel" class="form-control" id="phone" name="phone">
          </div>
          <div class="mb-3">
            <label for="experience" class="form-label">Experience (years)</label>
            <input type="number" class="form-control" id="experience" name="experience" min="0" required>
          </div>
          <div class="mb-3">
            <label for="qualification" class="form-label">Qualification</label>
            <textarea class="form-control" id="qualification" name="qualification" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label for="availability" class="form-label">Availability</label>
            <select class="form-select" id="availability" name="availability" required>
              <option value="available">Available</option>
              <option value="busy">Busy</option>
              <option value="leave">On Leave</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Doctor</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Doctor Modal -->
<div class="modal fade" id="editDoctorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Doctor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="">
        <input type="hidden" name="update_doctor" value="1">
        <input type="hidden" id="edit_doctor_id" name="doctor_id">
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_doctor_name" class="form-label">Doctor Name</label>
            <input type="text" class="form-control" id="edit_doctor_name" name="doctor_name" required>
          </div>
          <div class="mb-3">
            <label for="edit_specialization" class="form-label">Specialization</label>
            <input type="text" class="form-control" id="edit_specialization" name="specialization" required>
          </div>
          <div class="mb-3">
            <label for="edit_email" class="form-label">Email</label>
            <input type="email" class="form-control" id="edit_email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="edit_phone" class="form-label">Phone</label>
            <input type="tel" class="form-control" id="edit_phone" name="phone">
          </div>
          <div class="mb-3">
            <label for="edit_experience" class="form-label">Experience (years)</label>
            <input type="number" class="form-control" id="edit_experience" name="experience" min="0" required>
          </div>
          <div class="mb-3">
            <label for="edit_qualification" class="form-label">Qualification</label>
            <textarea class="form-control" id="edit_qualification" name="qualification" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label for="edit_availability" class="form-label">Availability</label>
            <select class="form-select" id="edit_availability" name="availability" required>
              <option value="available">Available</option>
              <option value="busy">Busy</option>
              <option value="leave">On Leave</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Doctor</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="">
        <input type="hidden" name="add_product" value="1">
        <div class="modal-body">
          <div class="mb-3">
            <label for="product_name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="product_name" name="product_name" required>
          </div>
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select class="form-select" id="category" name="category" required>
              <option value="">Select Category</option>
              <option value="hydrating">Hydrating</option>
              <option value="facewash">Facewash</option>
              <option value="serum">Serum</option>
              <option value="moisturizer">Moisturizer</option>
              <option value="cleanser">Cleanser</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="price" class="form-label">Price (Rs.)</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
          </div>
          <div class="mb-3">
            <label for="skin_type" class="form-label">Skin Type</label>
            <select class="form-select" id="skin_type" name="skin_type" required>
              <option value="All">All</option>
              <option value="Oily">Oily</option>
              <option value="Dry">Dry</option>
              <option value="Combination">Combination</option>
              <option value="Sensitive">Sensitive</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="rating" class="form-label">Rating (0-5)</label>
            <input type="number" class="form-control" id="rating" name="rating" step="0.1" min="0" max="5" required>
          </div>
          <div class="mb-3">
            <label for="image_path" class="form-label">Image URL</label>
            <input type="url" class="form-control" id="image_path" name="image_path" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="">
        <input type="hidden" name="update_product" value="1">
        <input type="hidden" id="edit_product_id" name="product_id">
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_product_name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="edit_product_name" name="product_name" required>
          </div>
          <div class="mb-3">
            <label for="edit_description" class="form-label">Description</label>
            <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label for="edit_category" class="form-label">Category</label>
            <select class="form-select" id="edit_category" name="category" required>
              <option value="">Select Category</option>
              <option value="hydrating">Hydrating</option>
              <option value="facewash">Facewash</option>
              <option value="serum">Serum</option>
              <option value="moisturizer">Moisturizer</option>
              <option value="cleanser">Cleanser</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="edit_price" class="form-label">Price (Rs.)</label>
            <input type="number" class="form-control" id="edit_price" name="price" step="0.01" min="0" required>
          </div>
          <div class="mb-3">
            <label for="edit_skin_type" class="form-label">Skin Type</label>
            <select class="form-select" id="edit_skin_type" name="skin_type" required>
              <option value="All">All</option>
              <option value="Oily">Oily</option>
              <option value="Dry">Dry</option>
              <option value="Combination">Combination</option>
              <option value="Sensitive">Sensitive</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="edit_rating" class="form-label">Rating (0-5)</label>
            <input type="number" class="form-control" id="edit_rating" name="rating" step="0.1" min="0" max="5" required>
          </div>
          <div class="mb-3">
            <label for="edit_image_path" class="form-label">Image URL</label>
            <input type="url" class="form-control" id="edit_image_path" name="image_path" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="">
        <input type="hidden" name="update_user" value="1">
        <input type="hidden" id="edit_user_id" name="user_id">
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_user_name" class="form-label">User Name</label>
            <input type="text" class="form-control" id="edit_user_name" name="user_name" required>
          </div>
          <div class="mb-3">
            <label for="edit_user_email" class="form-label">Email</label>
            <input type="email" class="form-control" id="edit_user_email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="edit_skin_type" class="form-label">Skin Type</label>
            <select class="form-select" id="edit_skin_type" name="skin_type">
              <option value="">Not Set</option>
              <option value="Oily">Oily</option>
              <option value="Dry">Dry</option>
              <option value="Combination">Combination</option>
              <option value="Sensitive">Sensitive</option>
              <option value="Normal">Normal</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update User</button>
        </div>
      </form>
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

<script>
  // Edit Doctor Function
  function editDoctor(id, name, specialization, email, phone, experience, qualification, availability) {
    document.getElementById('edit_doctor_id').value = id;
    document.getElementById('edit_doctor_name').value = name;
    document.getElementById('edit_specialization').value = specialization;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_phone').value = phone;
    document.getElementById('edit_experience').value = experience;
    document.getElementById('edit_qualification').value = qualification;
    document.getElementById('edit_availability').value = availability;
    
    const modal = new bootstrap.Modal(document.getElementById('editDoctorModal'));
    modal.show();
  }

  // Edit Product Function
  function editProduct(id, name, description, category, price, skin_type, rating, image_path) {
    document.getElementById('edit_product_id').value = id;
    document.getElementById('edit_product_name').value = name;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_category').value = category;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_skin_type').value = skin_type;
    document.getElementById('edit_rating').value = rating;
    document.getElementById('edit_image_path').value = image_path;
    
    const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
    modal.show();
  }

  // Edit User Function
  function editUser(id, name, email, skin_type) {
    document.getElementById('edit_user_id').value = id;
    document.getElementById('edit_user_name').value = name;
    document.getElementById('edit_user_email').value = email;
    document.getElementById('edit_skin_type').value = skin_type;
    
    const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
    modal.show();
  }

  // Auto-hide alerts after 5 seconds
  setTimeout(() => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
      const bsAlert = new bootstrap.Alert(alert);
      bsAlert.close();
    });
  }, 5000);
</script>

</body>
</html>