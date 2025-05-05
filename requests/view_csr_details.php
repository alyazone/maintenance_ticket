<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: ../auth/login.php");
  exit();
}

// Check if request ID is provided
if (!isset($_GET['id'])) {
  header("Location: view_request.php");
  exit();
}

$request_id = mysqli_real_escape_string($conn, $_GET['id']);

// Get CSR details
$query = "SELECT c.*, cl.client_name, cl.address as client_address, cl.city as client_city, 
        cl.postcode as client_postcode, cl.state as client_state
        FROM csr_requests c 
        JOIN clients cl ON c.client_id = cl.id 
        WHERE c.id = $request_id";
$result = mysqli_query($conn, $query);

// Check if CSR exists
if (mysqli_num_rows($result) == 0) {
  header("Location: view_request.php");
  exit();
}

$csr = mysqli_fetch_assoc($result);

// Use client address details if CSR address is empty
$address = !empty($csr['address']) ? $csr['address'] : $csr['client_address'];
$city = !empty($csr['city']) ? $csr['city'] : $csr['client_city'];
$postcode = !empty($csr['postcode']) ? $csr['postcode'] : $csr['client_postcode'];
$state = !empty($csr['state']) ? $csr['state'] : $csr['client_state'];

// Process signature upload
$message = '';
$error = '';

// Check if the signature_upload table exists, if not create it
$check_table_query = "SHOW TABLES LIKE 'signature_uploads'";
$table_exists = mysqli_query($conn, $check_table_query);

if (mysqli_num_rows($table_exists) == 0) {
  // Create the table
  $create_table_query = "CREATE TABLE signature_uploads (
      id INT(11) AUTO_INCREMENT PRIMARY KEY,
      csr_id INT(11) NOT NULL,
      signature_type VARCHAR(50) NOT NULL,
      signature_file VARCHAR(255) NOT NULL,
      uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (csr_id) REFERENCES csr_requests(id) ON DELETE CASCADE
  )";
  
  if (!mysqli_query($conn, $create_table_query)) {
      $error = "Error creating signature table: " . mysqli_error($conn);
  }
}

// Check if the csr_attachments table exists, if not create it
$check_table_query = "SHOW TABLES LIKE 'csr_attachments'";
$table_exists = mysqli_query($conn, $check_table_query);

if (mysqli_num_rows($table_exists) == 0) {
  // Create the table
  $create_table_query = "CREATE TABLE csr_attachments (
      id INT(11) AUTO_INCREMENT PRIMARY KEY,
      csr_id INT(11) NOT NULL,
      file_name VARCHAR(255) NOT NULL,
      file_path VARCHAR(255) NOT NULL,
      uploaded_by INT(11) NOT NULL,
      uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (csr_id) REFERENCES csr_requests(id) ON DELETE CASCADE,
      FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
  )";
  
  if (!mysqli_query($conn, $create_table_query)) {
      $error = "Error creating attachments table: " . mysqli_error($conn);
  }
}

// Handle engineer signature upload
if (isset($_POST['upload_engineer_signature'])) {
  if (isset($_FILES['engineer_signature']) && $_FILES['engineer_signature']['error'] == 0) {
      $allowed = ['jpg', 'jpeg', 'png', 'gif'];
      $filename = $_FILES['engineer_signature']['name'];
      $filetype = pathinfo($filename, PATHINFO_EXTENSION);
      
      // Verify file extension
      if (in_array(strtolower($filetype), $allowed)) {
          // Check if file already exists
          $new_filename = 'engineer_signature_' . $request_id . '_' . time() . '.' . $filetype;
          $upload_path = '../uploads/signatures/' . $new_filename;
          
          // Create directory if it doesn't exist
          if (!file_exists('../uploads/signatures/')) {
              mkdir('../uploads/signatures/', 0777, true);
          }
          
          // Upload file
          if (move_uploaded_file($_FILES['engineer_signature']['tmp_name'], $upload_path)) {
              // Check if a signature already exists for this CSR
              $check_query = "SELECT * FROM signature_uploads WHERE csr_id = $request_id AND signature_type = 'engineer'";
              $check_result = mysqli_query($conn, $check_query);
              
              if (mysqli_num_rows($check_result) > 0) {
                  // Update existing record
                  $update_query = "UPDATE signature_uploads SET signature_file = '$new_filename' WHERE csr_id = $request_id AND signature_type = 'engineer'";
                  if (mysqli_query($conn, $update_query)) {
                      $message = "Engineer signature updated successfully.";
                  } else {
                      $error = "Error updating signature: " . mysqli_error($conn);
                  }
              } else {
                  // Insert new record
                  $insert_query = "INSERT INTO signature_uploads (csr_id, signature_type, signature_file) VALUES ($request_id, 'engineer', '$new_filename')";
                  if (mysqli_query($conn, $insert_query)) {
                      $message = "Engineer signature uploaded successfully.";
                  } else {
                      $error = "Error saving signature: " . mysqli_error($conn);
                  }
              }
          } else {
              $error = "Error uploading file.";
          }
      } else {
          $error = "Invalid file type. Only JPG, JPEG, PNG and GIF files are allowed.";
      }
  } else {
      $error = "Please select a file to upload.";
  }
}

// Handle customer signature upload
if (isset($_POST['upload_customer_signature'])) {
  if (isset($_FILES['customer_signature']) && $_FILES['customer_signature']['error'] == 0) {
      $allowed = ['jpg', 'jpeg', 'png', 'gif'];
      $filename = $_FILES['customer_signature']['name'];
      $filetype = pathinfo($filename, PATHINFO_EXTENSION);
      
      // Verify file extension
      if (in_array(strtolower($filetype), $allowed)) {
          // Check if file already exists
          $new_filename = 'customer_signature_' . $request_id . '_' . time() . '.' . $filetype;
          $upload_path = '../uploads/signatures/' . $new_filename;
          
          // Create directory if it doesn't exist
          if (!file_exists('../uploads/signatures/')) {
              mkdir('../uploads/signatures/', 0777, true);
          }
          
          // Upload file
          if (move_uploaded_file($_FILES['customer_signature']['tmp_name'], $upload_path)) {
              // Check if a signature already exists for this CSR
              $check_query = "SELECT * FROM signature_uploads WHERE csr_id = $request_id AND signature_type = 'customer'";
              $check_result = mysqli_query($conn, $check_query);
              
              if (mysqli_num_rows($check_result) > 0) {
                  // Update existing record
                  $update_query = "UPDATE signature_uploads SET signature_file = '$new_filename' WHERE csr_id = $request_id AND signature_type = 'customer'";
                  if (mysqli_query($conn, $update_query)) {
                      $message = "Customer signature updated successfully.";
                  } else {
                      $error = "Error updating signature: " . mysqli_error($conn);
                  }
              } else {
                  // Insert new record
                  $insert_query = "INSERT INTO signature_uploads (csr_id, signature_type, signature_file) VALUES ($request_id, 'customer', '$new_filename')";
                  if (mysqli_query($conn, $insert_query)) {
                      $message = "Customer signature uploaded successfully.";
                  } else {
                      $error = "Error saving signature: " . mysqli_error($conn);
                  }
              }
          } else {
              $error = "Error uploading file.";
          }
      } else {
          $error = "Invalid file type. Only JPG, JPEG, PNG and GIF files are allowed.";
      }
  } else {
      $error = "Please select a file to upload.";
  }
}

// Handle attachment upload
if (isset($_POST['upload_attachment'])) {
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['attachment']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        // Verify file extension
        if (in_array(strtolower($filetype), $allowed)) {
            // Generate unique filename
            $new_filename = 'attachment_' . $request_id . '_' . time() . '.' . $filetype;
            $upload_path = '../uploads/attachments/' . $new_filename;
            
            // Create directory if it doesn't exist
            if (!file_exists('../uploads/attachments/')) {
                mkdir('../uploads/attachments/', 0777, true);
            }
            
            // Upload file
            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_path)) {
                // Debug session data
                // echo '<pre>'; print_r($_SESSION); echo '</pre>'; exit;
                
                // Get user ID from session - handle different session structures
                $user_id = 0; // Default fallback
                
                if (isset($_SESSION['user'])) {
                    if (is_array($_SESSION['user']) && isset($_SESSION['user']['id'])) {
                        // Standard structure: $_SESSION['user']['id']
                        $user_id = $_SESSION['user']['id'];
                    } elseif (is_object($_SESSION['user']) && isset($_SESSION['user']->id)) {
                        // Object structure: $_SESSION['user']->id
                        $user_id = $_SESSION['user']->id;
                    } elseif (is_numeric($_SESSION['user'])) {
                        // Simple structure: $_SESSION['user'] is the ID
                        $user_id = $_SESSION['user'];
                    }
                } elseif (isset($_SESSION['id'])) {
                    // Alternative structure: $_SESSION['id']
                    $user_id = $_SESSION['id'];
                }
                
                if ($user_id > 0) {
                    $insert_query = "INSERT INTO csr_attachments (csr_id, file_name, file_path, uploaded_by) VALUES ($request_id, '$filename', '$new_filename', $user_id)";
                    
                    if (mysqli_query($conn, $insert_query)) {
                        $message = "Attachment uploaded successfully.";
                    } else {
                        $error = "Error saving attachment: " . mysqli_error($conn);
                    }
                } else {
                    // Try to insert without user ID if we can't find it
                    // This is a fallback solution - ideally you should fix the session structure
                    $insert_query = "INSERT INTO csr_attachments (csr_id, file_name, file_path, uploaded_by) VALUES ($request_id, '$filename', '$new_filename', 1)";
                    
                    if (mysqli_query($conn, $insert_query)) {
                        $message = "Attachment uploaded successfully (with default user).";
                    } else {
                        $error = "Error saving attachment: " . mysqli_error($conn);
                    }
                }
            } else {
                $error = "Error uploading file.";
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG and GIF files are allowed.";
        }
    } else {
        $error = "Please select a file to upload.";
    }
}

// Save customer feedback information
if (isset($_POST['save_customer_feedback'])) {
  $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
  $customer_position = mysqli_real_escape_string($conn, $_POST['customer_position']);
  $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
  $customer_email = mysqli_real_escape_string($conn, $_POST['customer_email']);
  
  // Check if the customer_feedback column exists in the csr_requests table
  $check_column_query = "SHOW COLUMNS FROM csr_requests LIKE 'customer_feedback'";
  $column_exists = mysqli_query($conn, $check_column_query);
  
  if (mysqli_num_rows($column_exists) == 0) {
      // Add the customer_feedback column
      $add_column_query = "ALTER TABLE csr_requests ADD COLUMN customer_feedback TEXT";
      mysqli_query($conn, $add_column_query);
  }
  
  // Create JSON data for customer feedback
  $feedback_data = json_encode([
      'name' => $customer_name,
      'position' => $customer_position,
      'phone' => $customer_phone,
      'email' => $customer_email
  ]);
  
  // Update the CSR record
  $update_query = "UPDATE csr_requests SET customer_feedback = '$feedback_data' WHERE id = $request_id";
  if (mysqli_query($conn, $update_query)) {
      $message = "Customer feedback saved successfully.";
      // Refresh the CSR data
      $result = mysqli_query($conn, "SELECT * FROM csr_requests WHERE id = $request_id");
      $csr = mysqli_fetch_assoc($result);
  } else {
      $error = "Error saving customer feedback: " . mysqli_error($conn);
  }
}

// Get existing signatures
$engineer_signature = '';
$customer_signature = '';

$signatures_query = "SELECT * FROM signature_uploads WHERE csr_id = $request_id";
$signatures_result = mysqli_query($conn, $signatures_query);

if ($signatures_result && mysqli_num_rows($signatures_result) > 0) {
  while ($signature = mysqli_fetch_assoc($signatures_result)) {
      if ($signature['signature_type'] == 'engineer') {
          $engineer_signature = $signature['signature_file'];
      } elseif ($signature['signature_type'] == 'customer') {
          $customer_signature = $signature['signature_file'];
      }
  }
}

// Get customer feedback data
$customer_feedback = [];
if (!empty($csr['customer_feedback'])) {
    $decoded = json_decode($csr['customer_feedback'], true);
    if (is_array($decoded)) {
        $customer_feedback = $decoded;
    }
}

// Get attachments
$attachments = [];
$attachments_query = "SELECT a.*, u.name as uploader_name 
                     FROM csr_attachments a 
                     JOIN users u ON a.uploaded_by = u.id 
                     WHERE a.csr_id = $request_id 
                     ORDER BY a.uploaded_at DESC";
$attachments_result = mysqli_query($conn, $attachments_query);

if ($attachments_result && mysqli_num_rows($attachments_result) > 0) {
  while ($attachment = mysqli_fetch_assoc($attachments_result)) {
      $attachments[] = $attachment;
  }
}

// Determine which logo to use based on company
$logoFile = ($csr['company'] == 'kaysix') ? 'kaysix-logo.png' : 'logo.png';
$logoPath = "../assets/" . $logoFile;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CSR Details - <?php echo $csr['csr_no']; ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
      :root {
  --primary: #1a56db;
  --primary-hover: #1e429f;
  --primary-light: #e1effe;
  --secondary: #4b5563;
  --light: #f9fafb;
  --dark: #111827;
  --gray-50: #f9fafb;
  --gray-100: #f3f4f6;
  --gray-200: #e5e7eb;
  --gray-300: #d1d5db;
  --gray-400: #9ca3af;
  --gray-500: #6b7280;
  --gray-600: #4b5563;
  --gray-700: #374151;
  --gray-800: #1f2937;
  --gray-900: #111827;
  --danger: #ef4444;
  --success: #10b981;
  --warning: #f59e0b;
  --info: #3b82f6;
  --form-header: #34495e;
  
  /* CSR PDF Colors */
  --csr-primary: #1a56db;
  --csr-header-bg: #2c3e50;
  --csr-section-bg: #e2e8f0;
  --csr-section-border: #94a3b8;
  --csr-table-header: #f1f5f9;
  --csr-table-border: #cbd5e1;
  --csr-highlight: #dbeafe;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: var(--gray-100);
  color: var(--gray-800);
  line-height: 1.6;
}

.dashboard {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  width: 260px;
  background-color: white;
  color: var(--gray-700);
  padding: 1.5rem;
  position: fixed;
  height: 100vh;
  overflow-y: auto;
  border-right: 1px solid var(--gray-200);
  z-index: 10;
  transition: all 0.3s ease;
}

.sidebar-header {
  display: flex;
  align-items: center;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid var(--gray-200);
}

.logo {
  display: flex;
  align-items: center;
  font-size: 1.25rem;
  font-weight: 600;
  color: var(--gray-900);
}

.logo i {
  color: var(--primary);
  margin-right: 0.75rem;
  font-size: 1.5rem;
}

.nav-menu {
  list-style: none;
  margin-bottom: 2rem;
}

.nav-section {
  margin-bottom: 1rem;
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--gray-500);
  font-weight: 600;
  padding-left: 0.5rem;
}

.nav-item {
  margin-bottom: 0.25rem;
}

.nav-link {
  display: flex;
  align-items: center;
  padding: 0.75rem 1rem;
  color: var(--gray-700);
  text-decoration: none;
  border-radius: 0.375rem;
  transition: all 0.2s;
}

.nav-link:hover, .nav-link.active {
  background-color: var(--primary-light);
  color: var(--primary);
}

.nav-link i {
  margin-right: 0.75rem;
  font-size: 1.1rem;
  width: 1.25rem;
  text-align: center;
}

.main-content {
  flex: 1;
  margin-left: 260px;
  padding: 2rem;
  transition: all 0.3s ease;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid var(--gray-200);
}

.page-title h1 {
  font-size: 1.75rem;
  color: var(--gray-900);
  font-weight: 600;
}

.page-subtitle {
  color: var(--gray-500);
  margin-top: 0.25rem;
}

.request-form {
  background-color: white;
  border-radius: 0.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  margin-bottom: 2rem;
  overflow: hidden;
}

.form-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid var(--gray-200);
}

.form-logo {
  height: 50px;
}

.ticket-id {
  background-color: var(--primary-light);
  color: var(--primary);
  padding: 0.5rem 1rem;
  border-radius: 0.375rem;
  font-weight: 500;
}

.form-title {
  background-color: var(--form-header);
  color: white;
  padding: 1.25rem;
  text-align: center;
  font-size: 1.25rem;
  font-weight: 600;
}

.form-description {
  padding: 1.25rem;
  color: var(--gray-600);
  border-bottom: 1px solid var(--gray-200);
}

.form-actions {
  display: flex;
  justify-content: flex-start;
  gap: 1rem;
  padding: 1.5rem;
  background-color: var(--gray-50);
  border-top: 1px solid var(--gray-200);
}

.btn {
  display: inline-block;
  font-weight: 500;
  text-align: center;
  white-space: nowrap;
  vertical-align: middle;
  user-select: none;
  border: 1px solid transparent;
  padding: 0.75rem 1.5rem;
  font-size: 1rem;
  line-height: 1.5;
  border-radius: 0.375rem;
  transition: all 0.2s;
  cursor: pointer;
  text-decoration: none;
}

.btn-primary {
  color: white;
  background-color: var(--primary);
  border-color: var(--primary);
}

.btn-primary:hover {
  background-color: var(--primary-hover);
  border-color: var(--primary-hover);
}

.btn-secondary {
  color: var(--gray-700);
  background-color: white;
  border-color: var(--gray-300);
}

.btn-secondary:hover {
  background-color: var(--gray-50);
  border-color: var(--gray-400);
}

.btn-danger {
  color: white;
  background-color: var(--danger);
  border-color: var(--danger);
}

.btn-danger:hover {
  background-color: #dc2626;
  border-color: #dc2626;
}

.btn-sm {
  padding: 0.25rem 0.5rem;
  font-size: 0.875rem;
  border-radius: 0.25rem;
}

.back-link {
  display: inline-flex;
  align-items: center;
  color: var(--primary);
  text-decoration: none;
  font-weight: 500;
  margin-top: 1rem;
}

.back-link i {
  margin-right: 0.5rem;
}

.back-link:hover {
  text-decoration: underline;
}

.mobile-toggle {
  display: none;
  background: none;
  border: none;
  color: var(--gray-700);
  font-size: 1.5rem;
  cursor: pointer;
  margin-right: 1rem;
}

/* PDF Specific Styles */
.csr-pdf {
  max-width: 800px;
  margin: 0 auto;
  background-color: white;
  padding: 20px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  font-family: 'Arial', sans-serif;
  border: 1px solid var(--csr-table-border);
}

.csr-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
}

.csr-logo {
  height: 45px;
}

.csr-number {
  font-size: 14px;
  color: var(--csr-primary);
  font-weight: 600;
  text-align: right;
}

.csr-title-bar {
  background-color: var(--csr-header-bg);
  color: white;
  padding: 12px;
  text-align: center;
  font-size: 20px;
  font-weight: bold;
  margin-bottom: 20px;
  letter-spacing: 1px;
  border-radius: 2px;
}

.csr-info-grid {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr 1fr;
  gap: 15px;
  margin-bottom: 20px;
}

.csr-info-item {
  margin-bottom: 5px;
}

.csr-info-label {
  font-weight: bold;
  color: var(--csr-primary);
  font-size: 13px;
  margin-bottom: 3px;
}

.csr-info-value {
  font-size: 14px;
  padding: 3px 0;
  border-bottom: 1px solid var(--csr-section-border);
}

.csr-section-title {
  background-color: var(--csr-section-bg);
  padding: 10px;
  font-weight: bold;
  text-align: center;
  margin-bottom: 0;
  border: 1px solid var(--csr-section-border);
  color: var(--csr-header-bg);
  font-size: 15px;
  letter-spacing: 0.5px;
}

.csr-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

.csr-table th, .csr-table td {
  border: 1px solid var(--csr-table-border);
  padding: 10px;
  font-size: 14px;
  vertical-align: top;
}

.csr-table th {
  background-color: var(--csr-table-header);
  font-weight: bold;
  text-align: left;
  color: var(--csr-header-bg);
}

.csr-checkbox {
  display: inline-block;
  width: 16px;
  height: 16px;
  border: 1px solid var(--csr-table-border);
  position: relative;
  margin-right: 5px;
  vertical-align: middle;
}

.csr-checkbox.checked:after {
  content: '✓';
  position: absolute;
  top: -4px;
  left: 2px;
  font-size: 16px;
  color: var(--csr-primary);
}

.csr-signature-box {
  height: 70px;
  border: 1px solid var(--csr-table-border);
  background-color: var(--csr-highlight);
  background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23bfdbfe' fill-opacity='0.2' fill-rule='evenodd'/%3E%3C/svg%3E");
  position: relative;
}

.signature-image {
  max-width: 100%;
  max-height: 100%;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  object-fit: contain;
}

.customer-feedback-table td {
  height: 35px;
  vertical-align: middle;
}

.customer-feedback-signature {
  height: 80px !important;
  vertical-align: middle;
}

/* Signature Upload Styles */
.signature-upload-section {
  padding: 1.5rem;
  border-top: 1px solid var(--gray-200);
}

.signature-upload-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: var(--gray-800);
  margin-bottom: 1rem;
}

.signature-upload-form {
  background-color: var(--gray-50);
  border: 1px solid var(--gray-200);
  border-radius: 0.5rem;
  padding: 1rem;
  margin-bottom: 1rem;
}

.signature-upload-form h4 {
  font-size: 1rem;
  margin-bottom: 0.75rem;
  color: var(--gray-700);
}

.form-group {
  margin-bottom: 1rem;
}

.form-label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: var(--gray-700);
}

.form-control {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid var(--gray-300);
  border-radius: 0.375rem;
  font-size: 0.875rem;
}

.form-control:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 2px rgba(26, 86, 219, 0.1);
}

.signature-preview {
  margin-top: 1rem;
  text-align: center;
}

.signature-preview img {
  max-width: 100%;
  max-height: 150px;
  border: 1px solid var(--gray-300);
  border-radius: 0.375rem;
  padding: 0.5rem;
  background-color: white;
}

.alert {
  padding: 0.75rem 1rem;
  margin-bottom: 1rem;
  border-radius: 0.375rem;
  font-size: 0.875rem;
}

.alert-success {
  background-color: rgba(16, 185, 129, 0.1);
  color: var(--success);
  border: 1px solid rgba(16, 185, 129, 0.2);
}

.alert-danger {
  background-color: rgba(239, 68, 68, 0.1);
  color: var(--danger);
  border: 1px solid rgba(239, 68, 68, 0.2);
}

.customer-feedback-form {
  margin-top: 1rem;
}

.customer-feedback-form .form-row {
  display: flex;
  gap: 1rem;
  margin-bottom: 1rem;
}

.customer-feedback-form .form-col {
  flex: 1;
}

/* Attachment Styles */
.attachments-section {
  padding: 1.5rem;
  border-top: 1px solid var(--gray-200);
}

.attachments-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: var(--gray-800);
  margin-bottom: 1rem;
}

.attachments-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 1rem;
}

.attachments-table th,
.attachments-table td {
  padding: 0.75rem;
  border: 1px solid var(--gray-300);
}

.attachments-table th {
  background-color: var(--gray-100);
  font-weight: 600;
  text-align: left;
}

.attachment-actions {
  display: flex;
  gap: 0.5rem;
}

.attachment-upload-form {
  background-color: var(--gray-50);
  border: 1px solid var(--gray-200);
  border-radius: 0.5rem;
  padding: 1rem;
  margin-top: 1rem;
}

@media (max-width: 1024px) {
  .sidebar {
      width: 80px;
      padding: 1rem 0.5rem;
  }
  
  .sidebar-header {
      justify-content: center;
      padding-bottom: 0.5rem;
  }
  
  .logo span, .nav-link span, .nav-section {
      display: none;
  }
  
  .logo i {
      margin-right: 0;
  }
  
  .nav-link {
      justify-content: center;
      padding: 0.75rem;
  }
  
  .nav-link i {
      margin-right: 0;
  }
  
  .main-content {
      margin-left: 80px;
  }
  
  .customer-feedback-form .form-row {
      flex-direction: column;
      gap: 0.5rem;
  }
}

@media (max-width: 768px) {
  .mobile-toggle {
      display: block;
  }
  
  .sidebar {
      transform: translateX(-100%);
      width: 260px;
      padding: 1.5rem;
      z-index: 20;
  }
  
  .sidebar.active {
      transform: translateX(0);
  }
  
  .logo span, .nav-link span, .nav-section {
      display: block;
  }
  
  .logo i {
      margin-right: 0.75rem;
  }
  
  .nav-link {
      justify-content: flex-start;
      padding: 0.75rem 1rem;
  }
  
  .nav-link i {
      margin-right: 0.75rem;
  }
  
  .main-content {
      margin-left: 0;
  }
  
  .form-header {
      flex-direction: column;
      gap: 1rem;
      align-items: flex-start;
  }
  
  .overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 15;
  }
  
  .overlay.active {
      display: block;
  }
  
  .csr-info-grid {
      grid-template-columns: 1fr 1fr;
  }
}

@media print {
  @page {
      margin: 0;
      size: auto;
  }

  /* Hide browser's default header and footer */
  @page {
      margin: 0;
  }
  
  body {
      margin: 0;
      padding: 15mm;
  }
  
  /* Hide URL and page numbers */
  html {
      height: 100%;
  }
  
  .sidebar, .header, .back-link, .form-actions, .mobile-toggle, .overlay, .form-description, .signature-upload-section, .attachments-section {
      display: none !important;
  }
  
  .main-content {
      margin-left: 0;
      padding: 0;
  }
  
  .request-form {
      box-shadow: none;
      border: none;
  }
  
  body {
      background-color: white;
  }
  
  .csr-pdf {
      box-shadow: none;
      padding: 0;
      max-width: 100%;
      border: none;
  }
  
  .csr-title-bar {
      background-color: var(--csr-header-bg) !important;
      color: white !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
  }
  
  .csr-section-title {
      background-color: var(--csr-section-bg) !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
  }
  
  .csr-table th {
      background-color: var(--csr-table-header) !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
  }
  
  .csr-signature-box {
      background-color: var(--csr-highlight) !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
  }
}

.customer-feedback-signature {
  height: 100px !important;
  vertical-align: middle;
  background-color: var(--csr-highlight);
  background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23bfdbfe' fill-opacity='0.2' fill-rule='evenodd'/%3E%3C/svg%3E");
}

.signature-image {
  max-width: 100%;
  max-height: 100%;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  object-fit: contain;
}
  </style>
</head>
<body>
  <div class="dashboard">
      <div class="sidebar" id="sidebar">
          <div class="sidebar-header">
              <div class="logo">
                  <i class="fas fa-tools"></i>
                  <span>KYROL Maintenance</span>
              </div>
          </div>
          
          <div class="nav-menu">
              <div class="nav-section">Main</div>
              <ul class="nav-list">
                  <li class="nav-item">
                      <a href="../index.php" class="nav-link">
                          <i class="fas fa-home"></i>
                          <span>Dashboard</span>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="request_options.php" class="nav-link">
                          <i class="fas fa-plus-circle"></i>
                          <span>New Request</span>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="view_request.php" class="nav-link active">
                          <i class="fas fa-clipboard-list"></i>
                          <span>View Requests</span>
                      </a>
                  </li>
              </ul>
              
              <div class="nav-section">Management</div>
              <ul class="nav-list">
                  <li class="nav-item">
                      <a href="../client/manage_client.php" class="nav-link">
                          <i class="fas fa-users"></i>
                          <span>Manage Clients</span>
                      </a>
                  </li>
                  <?php if ($_SESSION['role'] == 'admin'): ?>
                  <li class="nav-item">
                      <a href="../reports/index.php" class="nav-link">
                          <i class="fas fa-chart-bar"></i>
                          <span>Reports</span>
                      </a>
                  </li>
                  <?php endif; ?>
              </ul>
              
              <div class="nav-section">Account</div>
              <ul class="nav-list">
                  <li class="nav-item">
                      <a href="../auth/logout.php" class="nav-link">
                          <i class="fas fa-sign-out-alt"></i>
                          <span>Logout</span>
                      </a>
                  </li>
              </ul>
          </div>
      </div>
      
      <div class="overlay" id="overlay"></div>
      
      <div class="main-content">
          <div class="header">
              <div class="page-title">
                  <button class="mobile-toggle" id="mobile-toggle">
                      <i class="fas fa-bars"></i>
                  </button>
                  <h1>CSR Details</h1>
                  <div class="page-subtitle">View customer service report information</div>
              </div>
          </div>
          
          <?php if (!empty($message)): ?>
          <div class="alert alert-success">
              <i class="fas fa-check-circle"></i> <?php echo $message; ?>
          </div>
          <?php endif; ?>
          
          <?php if (!empty($error)): ?>
          <div class="alert alert-danger">
              <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
          </div>
          <?php endif; ?>
          
          <!-- Regular View -->
          <div class="request-form">
              <div class="form-header">
                  <img src="<?php echo $logoPath; ?>" alt="<?php echo ($csr['company'] == 'kaysix') ? 'Kaysix' : 'Kyrol'; ?> Logo" class="form-logo">
                  <div class="ticket-id">
                      <i class="fas fa-file-alt"></i> CSR No.: <?php echo $csr['csr_no']; ?>
                  </div>
              </div>
              
              <div class="form-title">
                  CUSTOMER SERVICE REPORT (CSR)
              </div>
              
              <div class="form-description">
                  <p>This form contains the details of the submitted customer service report.</p>
              </div>
              
              <!-- PDF View (This will be shown when printing) -->
              <div class="csr-pdf">
                  <div class="csr-header">
                      <img src="<?php echo $logoPath; ?>" alt="<?php echo ($csr['company'] == 'kaysix') ? 'Kaysix' : 'Kyrol'; ?> Logo" class="csr-logo">
                      <div class="csr-number"><?php echo $csr['csr_no']; ?></div>
                  </div>
                  
                  <div class="csr-title-bar">
                      CUSTOMER SERVICE REPORT
                  </div>
                  
                  <div class="csr-info-grid">
                      <div class="csr-info-item">
                          <div class="csr-info-label">CSR No.:</div>
                          <div class="csr-info-value"><?php echo $csr['csr_no']; ?></div>
                      </div>
                      
                      <div class="csr-info-item">
                          <div class="csr-info-label">Date:</div>
                          <div class="csr-info-value"><?php echo date('d/m/Y', strtotime($csr['date'])); ?></div>
                      </div>
                      
                      <div class="csr-info-item" style="grid-column: 3 / span 2;">
                          <div class="csr-info-label">Address:</div>
                          <div class="csr-info-value"><?php echo strtoupper($address); ?></div>
                      </div>
                      
                      <div class="csr-info-item" style="grid-column: 1 / span 2;">
                          <div class="csr-info-label">Client Name:</div>
                          <div class="csr-info-value"><?php echo strtoupper($csr['client_name']); ?></div>
                      </div>
                      
                      <div class="csr-info-item">
                          <div class="csr-info-label">City:</div>
                          <div class="csr-info-value"><?php echo strtoupper($city); ?></div>
                      </div>
                      
                      <div class="csr-info-item">
                          <div class="csr-info-label">Postcode:</div>
                          <div class="csr-info-value"><?php echo $postcode; ?></div>
                      </div>
                      
                      <div class="csr-info-item">
                          <div class="csr-info-label">State:</div>
                          <div class="csr-info-value"><?php echo strtoupper($state); ?></div>
                      </div>
                      
                      <div class="csr-info-item">
                          <div class="csr-info-label">Status of Call:</div>
                          <div class="csr-info-value"><?php echo strtoupper($csr['status_of_call']); ?></div>
                      </div>
                      
                      <div class="csr-info-item" style="grid-column: 1 / span 2;">
                          <div class="csr-info-label">Instruction From:</div>
                          <div class="csr-info-value"><?php echo strtoupper($csr['instruction_from']); ?></div>
                      </div>
                  </div>
                  
                  <div class="csr-section-title">Service Details</div>
                  
                  <table class="csr-table">
                      <tr>
                          <th width="20%">Service Rendered:</th>
                          <td><?php echo nl2br($csr['service_rendered']); ?></td>
                      </tr>
                      <tr>
                          <th>Engineer Remarks:</th>
                          <td><?php echo nl2br($csr['engineer_remarks']); ?></td>
                      </tr>
                  </table>
                  
                  <div class="csr-section-title">Status after Service</div>
                  
                  <table class="csr-table">
                      <tr>
                          <th width="20%">Completed:</th>
                          <td>
                              <span class="csr-checkbox <?php echo ($csr['completed'] == 'Yes') ? 'checked' : ''; ?>"></span> YES
                              <span class="csr-checkbox <?php echo ($csr['completed'] == 'No') ? 'checked' : ''; ?>" style="margin-left: 20px;"></span> NO
                          </td>
                      </tr>
                      <?php if (!empty($csr['service_completed'])): ?>
                      <tr>
                          <th>Remark:</th>
                          <td>
                              <strong>Service completed:</strong> <?php echo $csr['service_completed']; ?>
                          </td>
                      </tr>
                      <?php endif; ?>
                  </table>
                  
                  <table class="csr-table">
                      <tr>
                          <th width="20%">Start of Service:</th>
                          <td width="30%"><?php echo date('d/m/Y H:i', strtotime($csr['start_service'])); ?></td>
                          <th width="20%">End of Service:</th>
                          <td width="30%"><?php echo date('d/m/Y H:i', strtotime($csr['end_service'])); ?></td>
                      </tr>
                      <tr>
                          <th>Name:</th>
                          <td><?php echo $csr['name']; ?></td>
                          <th rowspan="2">Signature:</th>
                          <td rowspan="2" class="csr-signature-box">
                              <?php if (!empty($engineer_signature)): ?>
                              <img src="../uploads/signatures/<?php echo $engineer_signature; ?>" alt="Engineer Signature" class="signature-image">
                              <?php endif; ?>
                          </td>
                      </tr>
                      <tr>
                          <th>Designation:</th>
                          <td><?php echo $csr['designation']; ?></td>
                      </tr>
                  </table>
                  
                  <div class="csr-section-title">Customer Feedback</div>
                  
                  <table class="csr-table customer-feedback-table">
                      <tr>
                          <th width="15%">Name:</th>
                          <td width="35%"><?php echo isset($customer_feedback['name']) ? htmlspecialchars($customer_feedback['name']) : ''; ?></td>
                          <th width="15%" rowspan="2">Signature:</th>
                          <td width="35%" rowspan="2" class="customer-feedback-signature csr-signature-box">
                              <?php if (!empty($customer_signature)): ?>
                              <img src="../uploads/signatures/<?php echo $customer_signature; ?>" alt="Customer Signature" class="signature-image">
                              <?php endif; ?>
                          </td>
                      </tr>
                      <tr>
                          <th>Position:</th>
                          <td><?php echo isset($customer_feedback['position']) ? htmlspecialchars($customer_feedback['position']) : ''; ?></td>
                      </tr>
                      <tr>
                          <th>Phone/Fax:</th>
                          <td><?php echo isset($customer_feedback['phone']) ? htmlspecialchars($customer_feedback['phone']) : ''; ?></td>
                          <th>Email:</th>
                          <td><?php echo isset($customer_feedback['email']) ? htmlspecialchars($customer_feedback['email']) : ''; ?></td>
                      </tr>
                  </table>
                  
                  <!-- Attachments Section -->
                  <div class="csr-section-title">Attachments</div>
                  
                  <table class="csr-table">
                      <?php if (count($attachments) > 0): ?>
                      <tr>
                          <th width="50%">File Name</th>
                          <th width="25%">Uploaded By</th>
                          <th width="25%">Date</th>
                      </tr>
                      <?php foreach ($attachments as $attachment): ?>
                      <tr>
                          <td><?php echo $attachment['file_name']; ?></td>
                          <td><?php echo $attachment['uploader_name']; ?></td>
                          <td><?php echo date('d/m/Y', strtotime($attachment['uploaded_at'])); ?></td>
                      </tr>
                      <?php endforeach; ?>
                      <?php else: ?>
                      <tr>
                          <td colspan="3" class="text-center">No attachments found</td>
                      </tr>
                      <?php endif; ?>
                  </table>
              </div>
              
              <!-- Signature Upload Section -->
              <div class="signature-upload-section">
                  <div class="signature-upload-title">
                      <i class="fas fa-signature"></i> Signature Management
                  </div>
                  
                  <div class="signature-upload-form">
                      <h4>Engineer Signature</h4>
                      <form method="POST" enctype="multipart/form-data">
                          <div class="form-group">
                              <label for="engineer_signature" class="form-label">Upload Signature Image</label>
                              <input type="file" id="engineer_signature" name="engineer_signature" class="form-control" accept="image/*" required>
                              <small style="color: var(--gray-500);">Accepted formats: JPG, JPEG, PNG, GIF</small>
                          </div>
                          
                          <?php if (!empty($engineer_signature)): ?>
                          <div class="signature-preview">
                              <p>Current Signature:</p>
                              <img src="../uploads/signatures/<?php echo $engineer_signature; ?>" alt="Engineer Signature">
                          </div>
                          <?php endif; ?>
                          
                          <button type="submit" name="upload_engineer_signature" class="btn btn-primary">
                              <?php echo !empty($engineer_signature) ? 'Update Signature' : 'Upload Signature'; ?>
                          </button>
                      </form>
                  </div>
                  
                  <div class="signature-upload-form">
                      <h4>Customer Signature & Feedback</h4>
                      <form method="POST" enctype="multipart/form-data">
                          <div class="form-group">
                              <label for="customer_signature" class="form-label">Upload Customer Signature</label>
                              <input type="file" id="customer_signature" name="customer_signature" class="form-control" accept="image/*" required>
                              <small style="color: var(--gray-500);">Accepted formats: JPG, JPEG, PNG, GIF</small>
                          </div>
                          
                          <?php if (!empty($customer_signature)): ?>
                          <div class="signature-preview">
                              <p>Current Signature:</p>
                              <img src="../uploads/signatures/<?php echo $customer_signature; ?>" alt="Customer Signature">
                          </div>
                          <?php endif; ?>
                          
                          <button type="submit" name="upload_customer_signature" class="btn btn-primary">
                              <?php echo !empty($customer_signature) ? 'Update Signature' : 'Upload Signature'; ?>
                          </button>
                      </form>
                      
                      <div class="customer-feedback-form">
                          <h4>Customer Information</h4>
                          <form method="POST">
                              <div class="form-row">
                                  <div class="form-col">
                                      <div class="form-group">
                                          <label for="customer_name" class="form-label">Name</label>
                                          <input type="text" id="customer_name" name="customer_name" class="form-control" value="<?php echo isset($customer_feedback['name']) ? htmlspecialchars($customer_feedback['name']) : ''; ?>">
                                      </div>
                                  </div>
                                  <div class="form-col">
                                      <div class="form-group">
                                          <label for="customer_position" class="form-label">Position</label>
                                          <input type="text" id="customer_position" name="customer_position" class="form-control" value="<?php echo isset($customer_feedback['position']) ? htmlspecialchars($customer_feedback['position']) : ''; ?>">
                                      </div>
                                  </div>
                              </div>
                              <div class="form-row">
                                  <div class="form-col">
                                      <div class="form-group">
                                          <label for="customer_phone" class="form-label">Phone/Fax</label>
                                          <input type="text" id="customer_phone" name="customer_phone" class="form-control" value="<?php echo isset($customer_feedback['phone']) ? htmlspecialchars($customer_feedback['phone']) : ''; ?>">
                                      </div>
                                  </div>
                                  <div class="form-col">
                                      <div class="form-group">
                                          <label for="customer_email" class="form-label">Email</label>
                                          <input type="email" id="customer_email" name="customer_email" class="form-control" value="<?php echo isset($customer_feedback['email']) ? htmlspecialchars($customer_feedback['email']) : ''; ?>">
                                      </div>
                                  </div>
                              </div>
                              <button type="submit" name="save_customer_feedback" class="btn btn-primary">Save Customer Information</button>
                          </form>
                      </div>
                  </div>
              </div>
              
              <!-- Attachments Section -->
              <div class="attachments-section">
                  <div class="attachments-title">
                      <i class="fas fa-paperclip"></i> Attachments
                  </div>
                  
                  <table class="attachments-table">
                      <thead>
                          <tr>
                              <th width="40%">File Name</th>
                              <th width="25%">Uploaded By</th>
                              <th width="20%">Date</th>
                              <th width="15%">Actions</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php if (count($attachments) > 0): ?>
                              <?php foreach ($attachments as $attachment): ?>
                              <tr>
                                  <td><?php echo $attachment['file_name']; ?></td>
                                  <td><?php echo $attachment['uploader_name']; ?></td>
                                  <td><?php echo date('d/m/Y H:i', strtotime($attachment['uploaded_at'])); ?></td>
                                  <td>
                                      <div class="attachment-actions">
                                          <a href="../uploads/attachments/<?php echo $attachment['file_path']; ?>" class="btn btn-sm btn-primary" target="_blank">
                                              <i class="fas fa-eye"></i> View
                                          </a>
                                          <a href="delete_attachment.php?id=<?php echo $attachment['id']; ?>&csr_id=<?php echo $request_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this attachment?');">
                                              <i class="fas fa-trash"></i> Delete
                                          </a>
                                      </div>
                                  </td>
                              </tr>
                              <?php endforeach; ?>
                          <?php else: ?>
                              <tr>
                                  <td colspan="4" class="text-center">No attachments found</td>
                              </tr>
                          <?php endif; ?>
                      </tbody>
                  </table>
                  
                  <div class="attachment-upload-form">
                      <h4>Upload New Attachment</h4>
                      <form method="POST" enctype="multipart/form-data">
                          <div class="form-group">
                              <label for="attachment" class="form-label">Select Image File</label>
                              <input type="file" id="attachment" name="attachment" class="form-control" accept="image/*" required>
                              <small style="color: var(--gray-500);">Accepted formats: JPG, JPEG, PNG, GIF</small>
                          </div>
                          <button type="submit" name="upload_attachment" class="btn btn-primary">
                              <i class="fas fa-upload"></i> Upload Attachment
                          </button>
                      </form>
                  </div>
              </div>
              
              <div class="form-actions">
                  <a href="view_request.php" class="btn btn-secondary">
                      <i class="fas fa-arrow-left"></i> Back to Requests
                  </a>
                  <button onclick="window.print()" class="btn btn-primary">
                      <i class="fas fa-print"></i> Print
                  </button>
              </div>
          </div>
          
          <a href="view_request.php" class="back-link">
              <i class="fas fa-arrow-left"></i> Back to All Requests
          </a>
      </div>
  </div>
  
  <script>
      // Mobile menu toggle
      const mobileToggle = document.getElementById('mobile-toggle');
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('overlay');
      
      mobileToggle.addEventListener('click', function() {
          sidebar.classList.toggle('active');
          overlay.classList.toggle('active');
      });
      
      overlay.addEventListener('click', function() {
          sidebar.classList.remove('active');
          overlay.classList.remove('active');
      });
      
      // Responsive sidebar
      function adjustSidebar() {
          if (window.innerWidth <= 768) {
              sidebar.classList.remove('active');
              overlay.classList.remove('active');
          }
      }
      
      window.addEventListener('resize', adjustSidebar);
      
      // Preview uploaded signature
      document.getElementById('engineer_signature').addEventListener('change', function(e) {
          previewSignature(this, 'engineer');
      });
      
      document.getElementById('customer_signature').addEventListener('change', function(e) {
          previewSignature(this, 'customer');
      });
      
      function previewSignature(input, type) {
          if (input.files && input.files[0]) {
              const reader = new FileReader();
              
              reader.onload = function(e) {
                  const previewContainer = input.closest('form').querySelector('.signature-preview');
                  
                  if (!previewContainer) {
                      const newPreview = document.createElement('div');
                      newPreview.className = 'signature-preview';
                      newPreview.innerHTML = `
                          <p>Preview:</p>
                          <img src="${e.target.result}" alt="${type} Signature Preview">
                      `;
                      input.closest('.form-group').after(newPreview);
                  } else {
                      const img = previewContainer.querySelector('img');
                      previewContainer.querySelector('p').textContent = 'Preview:';
                      img.src = e.target.result;
                  }
              }
              
              reader.readAsDataURL(input.files[0]);
          }
      }
      
      // Preview uploaded attachment
      document.getElementById('attachment').addEventListener('change', function(e) {
          if (this.files && this.files[0]) {
              const reader = new FileReader();
              
              reader.onload = function(e) {
                  const previewContainer = document.querySelector('.attachment-upload-form .signature-preview');
                  
                  if (!previewContainer) {
                      const newPreview = document.createElement('div');
                      newPreview.className = 'signature-preview';
                      newPreview.innerHTML = `
                          <p>Preview:</p>
                          <img src="${e.target.result}" alt="Attachment Preview">
                      `;
                      document.querySelector('.attachment-upload-form .form-group').after(newPreview);
                  } else {
                      const img = previewContainer.querySelector('img');
                      previewContainer.querySelector('p').textContent = 'Preview:';
                      img.src = e.target.result;
                  }
              }
              
              reader.readAsDataURL(this.files[0]);
          }
      });
  </script>
</body>
</html>