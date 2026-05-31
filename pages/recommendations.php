<?php
session_start();
// Proper session check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login_signup.php");
    exit();
}

// ============ ADD THIS LINE ============
$is_admin = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
// =======================================

// Database connection
require_once '../config.php';

// Handle form submission for adding new product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $name = $_POST['product_name'];
        $description = $_POST['product_description'];
        $category = $_POST['product_category'];
        
        // Handle file upload
        $image_path = '';
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../assets/images/products/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid() . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $file_path)) {
                $image_path = '../assets/images/products/' . $file_name;
            }
        }
        
        try {
            $stmt = $conn->prepare("INSERT INTO products (name, description, category, image_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $description, $category, $image_path);
            $stmt->execute();
            
            $_SESSION['success_message'] = "Product added successfully!";
            header("Location: recommendations.php");
            exit();
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Error adding product: " . $e->getMessage();
            header("Location: recommendations.php");
            exit();
        }
    }
    
    // Handle update product
    if (isset($_POST['update_product'])) {
        $product_id = $_POST['product_id'];
        $name = $_POST['product_name'];
        $description = $_POST['product_description'];
        $category = $_POST['product_category'];
        
        // Handle file upload if new image is provided
        $image_path = $_POST['current_image'];
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../assets/images/products/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid() . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $file_path)) {
                $image_path = '../assets/images/products/' . $file_name;
            }
        }
        
        try {
            $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, category = ?, image_path = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $name, $description, $category, $image_path, $product_id);
            $stmt->execute();
            
            $_SESSION['success_message'] = "Product updated successfully!";
            header("Location: recommendations.php");
            exit();
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Error updating product: " . $e->getMessage();
            header("Location: recommendations.php");
            exit();
        }
    }
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $product_id = $_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        
        $_SESSION['success_message'] = "Product deleted successfully!";
        header("Location: recommendations.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error deleting product: " . $e->getMessage();
        header("Location: recommendations.php");
        exit();
    }
}

// Get all products for admin table and frontend display
$products = [];
$frontend_products = []; // For JavaScript use
try {
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);
    
    // Convert to JavaScript compatible format
    foreach ($products as $product) {
        $frontend_products[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'desc' => $product['description'],
            'category' => $product['category'],
            'img' => $product['image_path']
        ];
    }
} catch (Exception $e) {
    $error_message = "Error fetching products: " . $e->getMessage();
}

// Get messages from session
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recommendations - Derma Care</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body {
      background-color: #ffffff;
      font-family: "Arial", sans-serif;
    }

    header h1 {
      text-align: center;
      margin: 20px 0;
      color: black;
      font-weight: bold;
    }

    nav {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      background: #d4a4a4;
    }

    nav a {
      color: black;
      text-decoration: none;
      margin: 5px 10px;
      font-weight: 500;
      padding: 8px 12px;
      border-radius: 5px;
    }

    .category-btn {
      border: 1px solid black;
      background: white;
      color: black;
      padding: 8px 20px;
      border-radius: 20px;
      font-weight: 500;
      margin: 5px;
      transition: all 0.3s;
    }

    .category-btn.active,
    .category-btn:hover {
      background:#d4a4a4;
      color: white;
    }

    .product-card {
      border: 1px solid #dee2e6;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      text-align: center;
      transition: transform 0.3s ease;
      background: #ffffff;
      padding: 15px;
      margin-bottom: 20px;
      height: 100%;
    }

    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .product-card img {
      border-radius: 10px;
      width: 100%;
      height: 220px;
      object-fit: cover;
      margin-bottom: 15px;
    }

    .product-card h4 {
      color: #333;
      font-size: 1.2rem;
      margin-bottom: 10px;
    }

    .product-card p {
      color: #666;
      font-size: 0.9rem;
    }

    #productContainer {
      max-height: 70vh;
      overflow-y: auto;
      padding-right: 5px;
      scrollbar-width: thin;
    }

    #productContainer::-webkit-scrollbar {
      width: 6px;
    }

    #productContainer::-webkit-scrollbar-thumb {
      background: #ccc;
      border-radius: 10px;
    }

    footer {
      background: #d4a4a4;
      color: white;
      text-align: center;
      padding: 15px 0;
      margin-top: 40px;
    }

    .add-product-btn {
      background: #28a745;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 20px;
      font-weight: 500;
      margin: 5px;
      transition: all 0.3s;
    }

    .add-product-btn:hover {
      background: #218838;
    }

    .admin-table {
      margin-top: 30px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 20px;
    }

    .admin-table th {
      background: #d4a4a4;
      color: black;
    }

    .product-image-preview {
      max-width: 100px;
      max-height: 100px;
      object-fit: cover;
      border-radius: 5px;
      margin-top: 5px;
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

  <section class="py-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-dark mb-0">
        <?php if($is_admin): ?>
            🛠️ Product Management
        <?php else: ?>
            ✨ Personalized Recommendations
        <?php endif; ?>
    </h2>
    
    <?php if($is_admin): ?>
        <button class="add-product-btn" data-bs-toggle="modal" data-bs-target="#addProductModal">
            + Add Product
        </button>
    <?php endif; ?>
</div>
      
      <div class="text-center mb-4">
        <button class="category-btn active" data-category="all">All</button>
        <button class="category-btn" data-category="hydrating">Hydrating</button>
        <button class="category-btn" data-category="facewash">Facewash</button>
        <button class="category-btn" data-category="serum">Serum</button>
      </div>
      
      <div class="row g-4" id="productContainer">
        <!-- Products will be displayed here dynamically from database -->
      </div>

        <?php if($is_admin): ?>
      <!-- Admin Products Table -->
      <div class="admin-table mt-5">
        <h3 class="text-center mb-4">Products Management</h3>
        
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
        
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Category</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $product): ?>
              <tr>
                <td><?php echo $product['id']; ?></td>
                <td>
                  <img src="<?php echo $product['image_path']; ?>" alt="<?php echo $product['name']; ?>" 
                       style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" 
                       onerror="this.src='../assets/images/placeholder.jpg'">
                </td>
                <td><?php echo htmlspecialchars($product['name']); ?></td>
                <td><?php echo htmlspecialchars($product['description']); ?></td>
                <td>
                  <span class="badge bg-secondary"><?php echo ucfirst($product['category']); ?></span>
                </td>
                <td>
                  <button class="btn btn-sm btn-warning" onclick="editProduct(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', '<?php echo addslashes($product['description']); ?>', '<?php echo $product['category']; ?>', '<?php echo $product['image_path']; ?>')">
                    Edit
                  </button>
                  <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-product-id="<?php echo $product['id']; ?>" data-product-name="<?php echo htmlspecialchars($product['name']); ?>">
                    Delete
                  </button>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($products)): ?>
              <tr>
                <td colspan="6" class="text-center">No products found. Add your first product!</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- Add Product Modal -->
  <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="" enctype="multipart/form-data" id="addProductForm">
          <div class="modal-body">
            <div class="mb-3">
              <label for="product_name" class="form-label">Product Name</label>
              <input type="text" class="form-control" id="product_name" name="product_name" required>
            </div>
            <div class="mb-3">
              <label for="product_description" class="form-label">Description</label>
              <textarea class="form-control" id="product_description" name="product_description" rows="3" required></textarea>
            </div>
            <div class="mb-3">
              <label for="product_category" class="form-label">Category</label>
              <select class="form-select" id="product_category" name="product_category" required>
                <option value="">Select Category</option>
                <option value="hydrating">Hydrating</option>
                <option value="facewash">Facewash</option>
                <option value="serum">Serum</option>
                <option value="moisturizer">Moisturizer</option>
                <option value="cleanser">Cleanser</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="product_image" class="form-label">Product Image</label>
              <input type="file" class="form-control" id="product_image" name="product_image" accept="image/*" required>
              <div class="form-text">Select an image file (JPG, PNG, WEBP, etc.)</div>
              <img id="imagePreview" class="product-image-preview d-none" alt="Image preview">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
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
        <form method="POST" action="" enctype="multipart/form-data" id="editProductForm">
          <div class="modal-body">
            <input type="hidden" id="edit_product_id" name="product_id">
            <input type="hidden" id="edit_current_image" name="current_image">
            <div class="mb-3">
              <label for="edit_product_name" class="form-label">Product Name</label>
              <input type="text" class="form-control" id="edit_product_name" name="product_name" required>
            </div>
            <div class="mb-3">
              <label for="edit_product_description" class="form-label">Description</label>
              <textarea class="form-control" id="edit_product_description" name="product_description" rows="3" required></textarea>
            </div>
            <div class="mb-3">
              <label for="edit_product_category" class="form-label">Category</label>
              <select class="form-select" id="edit_product_category" name="product_category" required>
                <option value="">Select Category</option>
                <option value="hydrating">Hydrating</option>
                <option value="facewash">Facewash</option>
                <option value="serum">Serum</option>
                <option value="moisturizer">Moisturizer</option>
                <option value="cleanser">Cleanser</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="edit_product_image" class="form-label">Product Image</label>
              <input type="file" class="form-control" id="edit_product_image" name="product_image" accept="image/*">
              <div class="form-text">Leave empty to keep current image</div>
              <img id="editImagePreview" class="product-image-preview" alt="Current image">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Delete</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to delete product "<span id="deleteProductName"></span>"?</p>
          <p class="text-danger"><strong>This action cannot be undone.</strong></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <a href="#" id="confirmDelete" class="btn btn-danger">Delete Product</a>
        </div>
      </div>
    </div>
  </div>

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
    // Use products from database instead of static array
    const products = <?php echo json_encode($frontend_products); ?>;
    
    const container = document.getElementById("productContainer");
    const categoryBtns = document.querySelectorAll(".category-btn");

    function displayProducts(category = "all") {
      container.innerHTML = "";
      
      // Filter products based on category
      const filtered = category === "all" ? products : products.filter(p => p.category === category);
      
      if (filtered.length === 0) {
        container.innerHTML = `<div class="col-12 text-center"><p>No products found in this category.</p></div>`;
        return;
      }

      // Display products as cards
      filtered.forEach(product => {
        const productHTML = `
          <div class="col-md-4 col-sm-6">
            <div class="product-card">
              <img src="${product.img}" alt="${product.name}" onerror="this.src='../assets/images/placeholder.jpg'">
              <h4>${product.name}</h4>
              <p>${product.desc}</p>
              <small class="text-muted">Category: ${product.category}</small>
            </div>
          </div>
        `;
        container.innerHTML += productHTML;
      });
    }

    // Add event listeners to category buttons
    categoryBtns.forEach(btn => {
      btn.addEventListener("click", () => {
        categoryBtns.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        const category = btn.getAttribute("data-category");
        displayProducts(category);
        container.scrollTop = 0; 
      });
    });

    // Initialize with all products
    displayProducts();

    // Image preview for add modal
    document.getElementById('product_image').addEventListener('change', function(e) {
      const preview = document.getElementById('imagePreview');
      const file = e.target.files[0];
      
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.classList.remove('d-none');
        }
        reader.readAsDataURL(file);
      }
    });

    // Image preview for edit modal
    document.getElementById('edit_product_image').addEventListener('change', function(e) {
      const preview = document.getElementById('editImagePreview');
      const file = e.target.files[0];
      
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
        }
        reader.readAsDataURL(file);
      }
    });

    // Edit product function
    function editProduct(id, name, description, category, imagePath) {
      document.getElementById('edit_product_id').value = id;
      document.getElementById('edit_product_name').value = name;
      document.getElementById('edit_product_description').value = description;
      document.getElementById('edit_product_category').value = category;
      document.getElementById('edit_current_image').value = imagePath;
      document.getElementById('editImagePreview').src = imagePath;
      
      const editModal = new bootstrap.Modal(document.getElementById('editProductModal'));
      editModal.show();
    }

    // Delete confirmation modal
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;
      const productId = button.getAttribute('data-product-id');
      const productName = button.getAttribute('data-product-name');
      
      document.getElementById('deleteProductName').textContent = productName;
      document.getElementById('confirmDelete').href = 'recommendations.php?delete=' + productId;
    });

    // Reset add form when modal is closed
    document.getElementById('addProductModal').addEventListener('hidden.bs.modal', function () {
      document.getElementById('addProductForm').reset();
      document.getElementById('imagePreview').classList.add('d-none');
    });

    // Reset edit form when modal is closed
    document.getElementById('editProductModal').addEventListener('hidden.bs.modal', function () {
      document.getElementById('editProductForm').reset();
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(() => {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      });
    }, 5000);

    // Debug: Log products to console
    console.log('Loaded products from database:', products);
  </script>

</body>
</html>