<?php
session_start();
// Proper session check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login_signup.php");
    exit();
}

// Database connection
require_once '../config.php';

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['book_appointment'])) {
        $appointment_date = $_POST['appointment_date'];
        $appointment_time = $_POST['appointment_time'];
        $skin_issue = $_POST['skin_issue'];
        $severity = $_POST['severity'];
        $consultation_fee = $_POST['consultation_fee'];
        $payment_method = $_POST['payment_method'] ?? 'Pending';
        
        // Validate date
        $today = date('Y-m-d');
        if ($appointment_date < $today) {
            $error_message = "Appointment date cannot be in the past!";
        } else {
            try {
                // Check if the time slot is already booked
                $check_stmt = $conn->prepare("SELECT id FROM appointments WHERE appointment_date = ? AND appointment_time = ? AND status = 'scheduled'");
                $check_stmt->bind_param("ss", $appointment_date, $appointment_time);
                $check_stmt->execute();
                $result = $check_stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $error_message = "This time slot is already booked. Please choose another time.";
                } else {
                    // Insert appointment
                    $stmt = $conn->prepare("INSERT INTO appointments (user_id, appointment_date, appointment_time, skin_issue, severity, consultation_fee, payment_method, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'completed')");
                    $stmt->bind_param("issssds", $user_id, $appointment_date, $appointment_time, $skin_issue, $severity, $consultation_fee, $payment_method);
                    
                    if ($stmt->execute()) {
                        $success_message = "Appointment booked successfully!";
                    } else {
                        $error_message = "Error booking appointment: " . $stmt->error;
                    }
                }
            } catch (Exception $e) {
                $error_message = "Error booking appointment: " . $e->getMessage();
            }
        }
    }
    
    // Handle appointment cancellation
    if (isset($_POST['cancel_appointment'])) {
        $appointment_id = $_POST['appointment_id'];
        
        try {
            $stmt = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $appointment_id, $user_id);
            
            if ($stmt->execute()) {
                $success_message = "Appointment cancelled successfully!";
            } else {
                $error_message = "Error cancelling appointment: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error cancelling appointment: " . $e->getMessage();
        }
    }
    
    // Handle appointment update
    if (isset($_POST['update_appointment'])) {
        $appointment_id = $_POST['appointment_id'];
        $appointment_date = $_POST['appointment_date'];
        $appointment_time = $_POST['appointment_time'];
        $skin_issue = $_POST['skin_issue'];
        $severity = $_POST['severity'];
        
        try {
            $stmt = $conn->prepare("UPDATE appointments SET appointment_date = ?, appointment_time = ?, skin_issue = ?, severity = ? WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ssssii", $appointment_date, $appointment_time, $skin_issue, $severity, $appointment_id, $user_id);
            
            if ($stmt->execute()) {
                $success_message = "Appointment updated successfully!";
            } else {
                $error_message = "Error updating appointment: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error updating appointment: " . $e->getMessage();
        }
    }
}

// Get user's appointments
$upcoming_appointments = [];
$past_appointments = [];
try {
    // Upcoming appointments
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE user_id = ? AND appointment_date >= CURDATE() AND status = 'scheduled' ORDER BY appointment_date, appointment_time");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $upcoming_appointments = $result->fetch_all(MYSQLI_ASSOC);
    
    // Past appointments
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE user_id = ? AND (appointment_date < CURDATE() OR status != 'scheduled') ORDER BY appointment_date DESC, appointment_time DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $past_appointments = $result->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    $error_message = "Error loading appointments: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Appointment - Derma Care</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .h4 {
      background-image: url("../assets/images/user-slelfies/selfie-bg.jpg19.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      min-height: 100vh;
      margin: 0;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: black;
      padding: 50px 20px;
    }

    body {
      font-family: 'Arial', sans-serif;
      background-color: #f9f9f9;
      margin: 0;
    }

    header {
      background-color: #d4a4a4;
      color: black;
      text-align: center;
      padding: 20px;
    }

    nav {
      display: flex;
      justify-content: center;
      background: #d4a4a4;
      flex-wrap: wrap;
    }

    nav a {
      color: black;
      text-decoration: none;
      padding: 14px 20px;
      transition: 0.3s;
    }

    nav a:hover {
      background-color: #ff66a3;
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

    .appointments-table {
      background: white;
      border-radius: 15px;
      padding: 30px;
      margin-top: 30px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .appointments-table th {
      background: #d4a4a4;
      color: black;
    }

    .severity-badge {
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
    }

    .severity-mild {
      background: #d4edda;
      color: #155724;
    }

    .severity-moderate {
      background: #fff3cd;
      color: #856404;
    }

    .severity-severe {
      background: #f8d7da;
      color: #721c24;
    }

    .booking-form {
      background: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      backdrop-filter: blur(10px);
    }

    .status-badge {
      padding: 5px 10px;
      border-radius: 15px;
      font-size: 0.8rem;
    }

    .status-scheduled {
      background: #d1ecf1;
      color: #0c5460;
    }

    .status-completed {
      background: #d4edda;
      color: #155724;
    }

    .status-cancelled {
      background: #f8d7da;
      color: #721c24;
    }

    .action-buttons {
      display: flex;
      gap: 5px;
      flex-wrap: wrap;
    }

    .action-buttons .btn {
      font-size: 0.8rem;
      padding: 4px 8px;
    }
  </style>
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
    <a href="appointment.php" class="active">Appointment</a>
    <a href="account.php">My Account</a>
    <a href="admin.php">Admin</a>
    <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" style="color:red; font-weight:bold;">
      Logout
    </a>
  </nav>

  <section class="h4">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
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

          <!-- Booking Form -->
          <div class="booking-form">
            <h2 class="mb-4">Book a Consultation</h2>
            <p class="mb-4">Select a date and time to consult with our dermatologist.</p>

            <form method="POST" action="" id="appointmentForm">
              <input type="hidden" name="book_appointment" value="1">
              <div class="row justify-content-center">
                <div class="col-md-8">
                  <input type="date" id="date" name="appointment_date" class="form-control my-2" 
                         min="<?php echo date('Y-m-d'); ?>" required>
                  <input type="time" id="time" name="appointment_time" class="form-control my-2" 
                         min="09:00" max="18:00" required>
                  <select id="issue" name="skin_issue" class="form-control my-2" required>
                    <option value="">Select Skin Issue</option>
                    <option value="Acne Treatment">Acne Treatment</option>
                    <option value="Skin Pigmentation">Skin Pigmentation</option>
                    <option value="Dry Skin">Dry Skin</option>
                    <option value="Oily Skin">Oily Skin</option>
                    <option value="Aging & Wrinkles">Aging & Wrinkles</option>
                    <option value="Sensitive Skin">Sensitive Skin</option>
                    <option value="Other">Other Issues</option>
                  </select>
                  <select id="severity" name="severity" class="form-control my-2" required>
                    <option value="">Select Severity</option>
                    <option value="mild">Mild acne / dryness</option>
                    <option value="moderate">Moderate acne / pigmentation</option>
                    <option value="severe">Severe acne / multiple issues</option>
                  </select>
                  <input type="hidden" id="consultation_fee" name="consultation_fee" value="0">
                  <input type="hidden" id="payment_method" name="payment_method" value="">
                  
                  <button type="button" class="btn btn-custom mt-3" id="bookBtn">Book Appointment & Pay</button>
                </div>
              </div>
            </form>
          </div>

          <!-- Upcoming Appointments -->
          <?php if (!empty($upcoming_appointments)): ?>
          <div class="appointments-table">
            <h3 class="mb-4">Your Upcoming Appointments</h3>
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Issue</th>
                    <th>Severity</th>
                    <th>Fee</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($upcoming_appointments as $appointment): ?>
                  <tr>
                    <td><?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?></td>
                    <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                    <td><?php echo htmlspecialchars($appointment['skin_issue']); ?></td>
                    <td>
                      <span class="severity-badge severity-<?php echo $appointment['severity']; ?>">
                        <?php echo ucfirst($appointment['severity']); ?>
                      </span>
                    </td>
                    <td>Rs. <?php echo $appointment['consultation_fee']; ?></td>
                    <td>
                      <span class="status-badge status-<?php echo $appointment['status']; ?>">
                        <?php echo ucfirst($appointment['status']); ?>
                      </span>
                    </td>
                    <td>
                      <div class="action-buttons">
                        <button class="btn btn-warning btn-sm" onclick="editAppointment(<?php echo $appointment['id']; ?>)">
                          Edit
                        </button>
                        <form method="POST" style="display: inline;">
                          <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                          <input type="hidden" name="cancel_appointment" value="1">
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to cancel this appointment?')">
                            Cancel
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
          <?php endif; ?>

          <!-- Past Appointments -->
          <?php if (!empty($past_appointments)): ?>
          <div class="appointments-table">
            <h3 class="mb-4">Appointment History</h3>
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Issue</th>
                    <th>Severity</th>
                    <th>Fee</th>
                    <th>Status</th>
                    <th>Payment</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($past_appointments as $appointment): ?>
                  <tr>
                    <td><?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?></td>
                    <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                    <td><?php echo htmlspecialchars($appointment['skin_issue']); ?></td>
                    <td>
                      <span class="severity-badge severity-<?php echo $appointment['severity']; ?>">
                        <?php echo ucfirst($appointment['severity']); ?>
                      </span>
                    </td>
                    <td>Rs. <?php echo $appointment['consultation_fee']; ?></td>
                    <td>
                      <span class="status-badge status-<?php echo $appointment['status']; ?>">
                        <?php echo ucfirst($appointment['status']); ?>
                      </span>
                    </td>
                    <td>
                      <span class="badge bg-success"><?php echo ucfirst($appointment['payment_status']); ?></span>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Payment Modal -->
  <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-4 text-center">
        <h4 class="mb-3">Payment Details</h4>
        <p id="amountText" class="fw-bold text-primary fs-5"></p>
        <p class="text-muted">Please select your payment method</p>

        <div class="d-flex justify-content-center flex-wrap">
          <div class="payment-option" onclick="selectPayment('Credit Card')">
            💳 Credit / Debit Card
          </div>
          <div class="payment-option" onclick="selectPayment('PayPal')">
            💰 PayPal
          </div>
          <div class="payment-option" onclick="selectPayment('Bank Transfer')">
            🏦 Bank Transfer
          </div>
        </div>

        <div class="mt-4">
          <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-success" id="confirmPayment" onclick="processPayment()" disabled>
            Confirm Payment
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Appointment Modal -->
  <div class="modal fade" id="editAppointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Appointment</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="" id="editAppointmentForm">
          <input type="hidden" name="update_appointment" value="1">
          <input type="hidden" name="appointment_id" id="edit_appointment_id">
          <div class="modal-body">
            <div class="mb-3">
              <label for="edit_date" class="form-label">Date</label>
              <input type="date" id="edit_date" name="appointment_date" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="edit_time" class="form-label">Time</label>
              <input type="time" id="edit_time" name="appointment_time" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="edit_issue" class="form-label">Skin Issue</label>
              <select id="edit_issue" name="skin_issue" class="form-control" required>
                <option value="">Select Skin Issue</option>
                <option value="Acne Treatment">Acne Treatment</option>
                <option value="Skin Pigmentation">Skin Pigmentation</option>
                <option value="Dry Skin">Dry Skin</option>
                <option value="Oily Skin">Oily Skin</option>
                <option value="Aging & Wrinkles">Aging & Wrinkles</option>
                <option value="Sensitive Skin">Sensitive Skin</option>
                <option value="Other">Other Issues</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="edit_severity" class="form-label">Severity</label>
              <select id="edit_severity" name="severity" class="form-control" required>
                <option value="">Select Severity</option>
                <option value="mild">Mild</option>
                <option value="moderate">Moderate</option>
                <option value="severe">Severe</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Appointment</button>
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
    let selectedPaymentMethod = '';
    let consultationFee = 0;

    document.getElementById("bookBtn").addEventListener("click", () => {
      const date = document.getElementById("date").value;
      const time = document.getElementById("time").value;
      const issue = document.getElementById("issue").value;
      const severity = document.getElementById("severity").value;
      
      if (!date || !time || !issue || !severity) {
        alert("Please fill all details before booking!");
        return;
      }

      // Set dynamic amount based on issue severity
      if (severity === "mild") consultationFee = 500;
      else if (severity === "moderate") consultationFee = 1000;
      else if (severity === "severe") consultationFee = 1500;

      document.getElementById("consultation_fee").value = consultationFee;
      document.getElementById("amountText").textContent = `Consultation Fee: Rs. ${consultationFee}`;
      
      // Reset payment selection
      selectedPaymentMethod = '';
      document.getElementById("confirmPayment").disabled = true;
      document.querySelectorAll('.payment-option').forEach(opt => {
        opt.classList.remove('selected');
      });

      // Show payment modal
      const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
      paymentModal.show();
    });

    function selectPayment(method) {
      selectedPaymentMethod = method;
      document.getElementById("payment_method").value = method;
      document.getElementById("confirmPayment").disabled = false;
      
      // Update UI
      document.querySelectorAll('.payment-option').forEach(opt => {
        opt.classList.remove('selected');
      });
      event.target.classList.add('selected');
    }

    function processPayment() {
      if (!selectedPaymentMethod) {
        alert("Please select a payment method!");
        return;
      }

      // Submit the form
      document.getElementById("appointmentForm").submit();
    }

    function editAppointment(appointmentId) {
      // For now, just show a simple edit modal
      // In a real application, you would fetch the appointment details and pre-fill the form
      document.getElementById("edit_appointment_id").value = appointmentId;
      
      const editModal = new bootstrap.Modal(document.getElementById('editAppointmentModal'));
      editModal.show();
    }

    // Set minimum date to today
    document.getElementById('date').min = new Date().toISOString().split('T')[0];
    document.getElementById('edit_date').min = new Date().toISOString().split('T')[0];
    
    // Set reasonable time constraints
    const timeInput = document.getElementById('time');
    timeInput.min = '09:00';
    timeInput.max = '18:00';

    // Auto-hide alerts after 5 seconds
    setTimeout(() => {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      });
    }, 5000);

    // Debug: Check if form is being submitted
    document.getElementById('appointmentForm').addEventListener('submit', function(e) {
      console.log('Form submitted with data:', new FormData(this));
    });
  </script>

</body>
</html>