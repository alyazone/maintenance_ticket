<?php
include '../config/db.php';
session_start();

// If not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// First, check if we need to add the is_deleted column to the clients table
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM clients LIKE 'is_deleted'");
if (mysqli_num_rows($check_column) == 0) {
    // Add the is_deleted column if it doesn't exist
    mysqli_query($conn, "ALTER TABLE clients ADD COLUMN is_deleted TINYINT(1) DEFAULT 0");
}

$success_message = "";
$error_message = "";

// Get Malaysian states for dropdown
$states = [
    'Johor', 'Kedah', 'Kelantan', 'Kuala Lumpur', 'Labuan', 'Melaka', 'Negeri Sembilan', 
    'Pahang', 'Penang', 'Perak', 'Perlis', 'Putrajaya', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu'
];

// Add Client
if (isset($_POST['add_client'])) {
    $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $telephone = mysqli_real_escape_string($conn, $_POST['telephone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $postcode = mysqli_real_escape_string($conn, $_POST['postcode']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $pic_name = mysqli_real_escape_string($conn, $_POST['pic_name']); // Added PIC name
    
    if (empty($client_name)) {
        $error_message = "Client name cannot be empty";
    } else {
        $query = "INSERT INTO clients (client_name, email, department, telephone, address, city, postcode, state, pic_name) 
                  VALUES ('$client_name', '$email', '$department', '$telephone', '$address', '$city', '$postcode', '$state', '$pic_name')";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Client added successfully";
        } else {
            $error_message = "Error adding client: " . mysqli_error($conn);
        }
    }
}

// Update Client
if (isset($_POST['update_client'])) {
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $updated_name = mysqli_real_escape_string($conn, $_POST['updated_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $telephone = mysqli_real_escape_string($conn, $_POST['telephone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $postcode = mysqli_real_escape_string($conn, $_POST['postcode']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $pic_name = mysqli_real_escape_string($conn, $_POST['pic_name']); // Added PIC name
    
    if (empty($updated_name)) {
        $error_message = "Client name cannot be empty";
    } else {
        $query = "UPDATE clients 
                  SET client_name='$updated_name', 
                      email='$email', 
                      department='$department', 
                      telephone='$telephone', 
                      address='$address', 
                      city='$city', 
                      postcode='$postcode', 
                      state='$state',
                      pic_name='$pic_name' 
                  WHERE id=$client_id";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Client updated successfully";
        } else {
            $error_message = "Error updating client: " . mysqli_error($conn);
        }
    }
}

// Process client deletion
if (isset($_POST['confirm_delete'])) {
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $delete_option = mysqli_real_escape_string($conn, $_POST['delete_option']);
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Option 1: Delete client and all associated requests
        if ($delete_option == 'delete_all') {
            // Delete associated maintenance requests
            $delete_requests = mysqli_query($conn, "DELETE FROM requests WHERE client_id = $client_id");
            if (!$delete_requests) {
                throw new Exception("Error deleting maintenance requests: " . mysqli_error($conn));
            }
            
            // Delete associated CSR requests
            $delete_csr = mysqli_query($conn, "DELETE FROM csr_requests WHERE client_id = $client_id");
            if (!$delete_csr) {
                throw new Exception("Error deleting CSR requests: " . mysqli_error($conn));
            }
            
            // Delete the client
            $delete_client = mysqli_query($conn, "DELETE FROM clients WHERE id = $client_id");
            if (!$delete_client) {
                throw new Exception("Error deleting client: " . mysqli_error($conn));
            }
            
            $success_message = "Client and all associated requests deleted successfully";
        }
        // Option 2: Mark client as deleted but keep requests with client_id intact
        else if ($delete_option == 'keep_requests') {
            // Update client to mark as deleted instead of actually deleting
            $update_client = mysqli_query($conn, "UPDATE clients SET is_deleted = 1 WHERE id = $client_id");
            if (!$update_client) {
                throw new Exception("Error updating client status: " . mysqli_error($conn));
            }
            
            $success_message = "Client marked as deleted. Associated requests have been preserved with client information intact.";
        }
        
        // Commit transaction
        mysqli_commit($conn);
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($conn);
        $error_message = "Error during deletion: " . $e->getMessage();
    }
}

// Check if client has associated requests (for delete confirmation modal)
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    
    // Check if client is used in any requests
    $check_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM requests WHERE client_id = $id");
    $check_result = mysqli_fetch_assoc($check_query);
    
    // Also check if client is used in any CSR requests
    $check_csr_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM csr_requests WHERE client_id = $id");
    $check_csr_result = mysqli_fetch_assoc($check_csr_query);
    
    $total_count = $check_result['count'] + $check_csr_result['count'];
    
    // Get client name for the confirmation modal
    $client_query = mysqli_query($conn, "SELECT client_name FROM clients WHERE id = $id");
    $client_data = mysqli_fetch_assoc($client_query);
    $client_name = $client_data['client_name'];
    
    // If client has associated requests, show the deletion options modal
    if ($total_count > 0) {
        $show_delete_modal = true;
        $client_id_to_delete = $id;
        $associated_request_count = $total_count;
    } else {
        // If no associated requests, delete the client directly
        if (mysqli_query($conn, "DELETE FROM clients WHERE id=$id")) {
            $success_message = "Client deleted successfully";
        } else {
            $error_message = "Error deleting client: " . mysqli_error($conn);
        }
    }
}

// Get all active clients (not marked as deleted)
$clients_query = mysqli_query($conn, "SELECT * FROM clients WHERE is_deleted = 0 ORDER BY client_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Clients</title>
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
            --danger-hover: #dc2626;
            --danger-light: #fee2e2;
            --success: #10b981;
            --success-hover: #059669;
            --success-light: #d1fae5;
            --warning: #f59e0b;
            --warning-light: #fef3c7;
            --info: #3b82f6;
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
        
        .alert {
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 0.375rem;
            border-left: 4px solid transparent;
        }
        
        .alert-danger {
            background-color: var(--danger-light);
            border-color: var(--danger);
            color: #b91c1c;
        }

        .alert-danger a {
            font-weight: 600;
            text-decoration: underline;
        }

        .alert-danger a:hover {
            color: var(--danger);
        }
        
        .alert-success {
            background-color: var(--success-light);
            border-color: var(--success);
            color: #065f46;
        }
        
        .card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .card-header {
            padding: 1.25rem 1.5rem;
            background-color: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-900);
            display: flex;
            align-items: center;
        }
        
        .card-title i {
            margin-right: 0.75rem;
            color: var(--primary);
            }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--gray-700);
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            transition: all 0.2s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .form-col {
            flex: 1;
            min-width: 200px;
        }
        
        .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            transition: all 0.2s;
            background-color: white;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem;
        }
        
        .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .form-textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            transition: all 0.2s;
            min-height: 100px;
            resize: vertical;
        }
        
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .input-group {
            display: flex;
        }
        
        .input-group .form-control {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
            flex: 1;
        }
        
        .input-group .btn {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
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
        
        .btn-success {
            color: white;
            background-color: var(--success);
            border-color: var(--success);
        }
        
        .btn-success:hover {
            background-color: var(--success-hover);
            border-color: var(--success-hover);
        }
        
        .btn-danger {
            color: white;
            background-color: var(--danger);
            border-color: var(--danger);
        }
        
        .btn-danger:hover {
            background-color: var(--danger-hover);
            border-color: var(--danger-hover);
        }

        .btn-secondary {
            color: var(--gray-700);
            background-color: var(--gray-200);
            border-color: var(--gray-300);
        }
        
        .btn-secondary:hover {
            background-color: var(--gray-300);
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th, .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .table th {
            background-color: var(--gray-50);
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.875rem;
        }
        
        .table tr:last-child td {
            border-bottom: none;
        }
        
        .table tr:hover td {
            background-color: var(--gray-50);
        }
        
        .table-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .client-form {
            width: 100%;
        }
        
        .client-form input[type="text"],
        .client-form input[type="email"],
        .client-form input[type="tel"],
        .client-form select,
        .client-form textarea {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        
        .client-form input[type="text"]:focus,
        .client-form input[type="email"]:focus,
        .client-form input[type="tel"]:focus,
        .client-form select:focus,
        .client-form textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: var(--gray-500);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--gray-400);
        }
        
        .empty-state-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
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
        
        .accordion {
            border: 1px solid var(--gray-200);
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        
        .accordion-header {
            background-color: var(--gray-50);
            padding: 1rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }
        
        .accordion-body {
            padding: 1rem;
            border-top: 1px solid var(--gray-200);
            display: none;
        }
        
        .accordion.active .accordion-body {
            display: block;
        }
        
        .accordion-icon {
            transition: transform 0.2s;
        }
        
        .accordion.active .accordion-icon {
            transform: rotate(180deg);
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 100;
            overflow: auto;
            padding: 50px 0;
        }

        .modal.active {
            display: block;
        }

        .modal-content {
            background-color: white;
            margin: 0 auto;
            max-width: 550px;
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
        }

        .modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--gray-50);
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-900);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .modal-title i {
            color: var(--danger);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: var(--gray-500);
            cursor: pointer;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .modal-close:hover {
            background-color: var(--gray-200);
            color: var(--gray-700);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-message {
            margin-bottom: 1.5rem;
            font-size: 1rem;
            color: var(--gray-700);
            line-height: 1.6;
        }

        .modal-client-name {
            font-weight: 600;
            color: var(--gray-900);
        }

        .modal-request-count {
            font-weight: 600;
            color: var(--primary);
        }

        .delete-options {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .delete-option {
            border: 2px solid var(--gray-200);
            border-radius: 0.5rem;
            padding: 0;
            overflow: hidden;
            transition: all 0.2s;
            position: relative;
        }

        .delete-option:hover {
            border-color: var(--primary-light);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .delete-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .delete-option input[type="radio"]:checked + .delete-option-label {
            border-color: var(--primary);
            background-color: var(--primary-light);
        }

        .delete-option input[type="radio"]:checked + .delete-option-label::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background-color: var(--primary);
        }

        .delete-option input[type="radio"]:checked + .delete-option-label .delete-option-radio {
            border-color: var(--primary);
            background-color: var(--primary);
        }

        .delete-option input[type="radio"]:checked + .delete-option-label .delete-option-radio::after {
            transform: scale(1);
        }

        .delete-option-label {
            display: flex;
            padding: 1.25rem;
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
        }

        .delete-option-radio {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid var(--gray-400);
            margin-right: 1rem;
            position: relative;
            flex-shrink: 0;
            margin-top: 0.25rem;
            transition: all 0.2s;
        }

        .delete-option-radio::after {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: white;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            transition: transform 0.2s;
        }

        .delete-option-content {
            flex: 1;
        }

        .delete-option-title {
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .delete-option-title i {
            font-size: 1rem;
        }

        .delete-option-description {
            color: var(--gray-600);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .delete-option-safe .delete-option-title i {
            color: var(--success);
        }

        .delete-option-danger .delete-option-title i {
            color: var(--danger);
        }

        .warning-badge {
            display: inline-flex;
            align-items: center;
            background-color: var(--danger-light);
            color: var(--danger);
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .warning-text {
            color: var(--danger);
            font-weight: 600;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--gray-200);
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            background-color: var(--gray-50);
        }

        .btn-modal-cancel {
            color: var(--gray-700);
            background-color: white;
            border: 1px solid var(--gray-300);
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-modal-cancel:hover {
            background-color: var(--gray-100);
        }

        .btn-modal-delete {
            color: white;
            background-color: var(--danger);
            border: 1px solid var(--danger);
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-modal-delete:hover {
            background-color: var(--danger-hover);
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
            
            .table-actions {
                flex-direction: column;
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
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-col {
                width: 100%;
            }

            .modal-content {
                margin: 0 1rem;
                max-width: calc(100% - 2rem);
            }

            .delete-option-label {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fa-solid fa-globe"></i>
                    <span>KYROL Portal</span>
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
                        <a href="../requests/request_options.php" class="nav-link">
                            <i class="fas fa-plus-circle"></i>
                            <span>New Request</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../requests/view_request.php" class="nav-link">
                            <i class="fas fa-clipboard-list"></i>
                            <span>View Requests</span>
                        </a>
                    </li>
                     <li class="nav-item">
                        <a href="../requests/view_av.php" class="nav-link">
                           <i class="fas fa-certificate"></i>
                            <span>Create AV Licenses</span>
                        </a>
                    </li>
                </ul>

                <?php if ($_SESSION['role'] == 'admin'): ?>
                <div class="nav-section">Management</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="/client/manage_client.php" class="nav-link active">
                            <i class="fas fa-users"></i>
                            <span>Manage Clients</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../admin/manage_users.php" class="nav-link">
                            <i class="fas fa-user-cog"></i>
                            <span>Manage Users</span>
                        </a>
                    </li>
                </ul>
                <?php endif; ?>
                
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
                    <h1>Manage Clients</h1>
                    <div class="page-subtitle">Add, edit, or delete client information</div>
                </div>
            </div>
            
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-plus-circle"></i> Add New Client
                    </h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="client_name" class="form-label">Client Name <span style="color: red;">*</span></label>
                                    <input type="text" id="client_name" name="client_name" class="form-control" placeholder="Enter client name" required>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="pic_name" class="form-label">PIC Name</label>
                                    <input type="text" id="pic_name" name="pic_name" class="form-control" placeholder="Enter person in charge name">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter client email">
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="telephone" class="form-label">Telephone Number</label>
                                    <input type="tel" id="telephone" name="telephone" class="form-control" placeholder="Enter telephone number">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="department" class="form-label">Department</label>
                                    <input type="text" id="department" name="department" class="form-control" placeholder="Enter department">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address" class="form-label">Address</label>
                            <textarea id="address" name="address" class="form-textarea" placeholder="Enter address"></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" id="city" name="city" class="form-control" placeholder="Enter city">
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="postcode" class="form-label">Postcode</label>
                                    <input type="text" id="postcode" name="postcode" class="form-control" placeholder="Enter postcode">
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="state" class="form-label">State</label>
                                    <select id="state" name="state" class="form-select">
                                        <option value="">Select State</option>
                                        <?php foreach ($states as $state_option): ?>
                                            <option value="<?php echo $state_option; ?>"><?php echo $state_option; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group" style="margin-top: 1rem;">
                            <button type="submit" name="add_client" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Client
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-users"></i> Client List
                    </h2>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <?php if (mysqli_num_rows($clients_query) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Client Name</th>
                                        <th>PIC Name</th>
                                        <th>Contact Information</th>
                                        <th>Address</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($client = mysqli_fetch_assoc($clients_query)): ?>
                                        <tr>
                                            <td>
                                                <div class="accordion" id="client-<?php echo $client['id']; ?>">
                                                    <div class="accordion-header">
                                                        <?php echo $client['client_name']; ?>
                                                        <i class="fas fa-chevron-down accordion-icon"></i>
                                                    </div>
                                                    <div class="accordion-body">
                                                        <form method="POST" action="" class="client-form">
                                                            <input type="hidden" name="client_id" value="<?php echo $client['id']; ?>">
                                                            
                                                            <div class="form-group">
                                                                <label for="updated_name_<?php echo $client['id']; ?>" class="form-label">Client Name <span style="color: red;">*</span></label>
                                                                <input type="text" id="updated_name_<?php echo $client['id']; ?>" name="updated_name" value="<?php echo $client['client_name']; ?>" required>
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="pic_name_<?php echo $client['id']; ?>" class="form-label">PIC Name</label>
                                                                <input type="text" id="pic_name_<?php echo $client['id']; ?>" name="pic_name" value="<?php echo isset($client['pic_name']) ? $client['pic_name'] : ''; ?>">
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="email_<?php echo $client['id']; ?>" class="form-label">Email</label>
                                                                <input type="email" id="email_<?php echo $client['id']; ?>" name="email" value="<?php echo isset($client['email']) ? $client['email'] : ''; ?>">
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="department_<?php echo $client['id']; ?>" class="form-label">Department</label>
                                                                <input type="text" id="department_<?php echo $client['id']; ?>" name="department" value="<?php echo isset($client['department']) ? $client['department'] : ''; ?>">
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="telephone_<?php echo $client['id']; ?>" class="form-label">Telephone Number</label>
                                                                <input type="tel" id="telephone_<?php echo $client['id']; ?>" name="telephone" value="<?php echo isset($client['telephone']) ? $client['telephone'] : ''; ?>">
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="address_<?php echo $client['id']; ?>" class="form-label">Address</label>
                                                                <textarea id="address_<?php echo $client['id']; ?>" name="address"><?php echo isset($client['address']) ? $client['address'] : ''; ?></textarea>
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="city_<?php echo $client['id']; ?>" class="form-label">City</label>
                                                                <input type="text" id="city_<?php echo $client['id']; ?>" name="city" value="<?php echo isset($client['city']) ? $client['city'] : ''; ?>">
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="postcode_<?php echo $client['id']; ?>" class="form-label">Postcode</label>
                                                                <input type="text" id="postcode_<?php echo $client['id']; ?>" name="postcode" value="<?php echo isset($client['postcode']) ? $client['postcode'] : ''; ?>">
                                                            </div>
                                                            
                                                            <div class="form-group">
                                                                <label for="state_<?php echo $client['id']; ?>" class="form-label">State</label>
                                                                <select id="state_<?php echo $client['id']; ?>" name="state">
                                                                    <option value="">Select State</option>
                                                                    <?php foreach ($states as $state_option): ?>
                                                                        <option value="<?php echo $state_option; ?>" <?php echo (isset($client['state']) && $client['state'] == $state_option) ? 'selected' : ''; ?>><?php echo $state_option; ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="form-group" style="margin-top: 1rem;">
                                                                <button type="submit" name="update_client" class="btn btn-success btn-sm">
                                                                    <i class="fas fa-save"></i> Update Client
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php echo isset($client['pic_name']) ? $client['pic_name'] : '-'; ?>
                                            </td>
                                            <td>
                                                <?php if (isset($client['email']) && !empty($client['email'])): ?>
                                                    <div><i class="fas fa-envelope"></i> <?php echo $client['email']; ?></div>
                                                <?php endif; ?>
                                                
                                                <?php if (isset($client['telephone']) && !empty($client['telephone'])): ?>
                                                    <div><i class="fas fa-phone"></i> <?php echo $client['telephone']; ?></div>
                                                <?php endif; ?>
                                                
                                                <?php if (isset($client['department']) && !empty($client['department'])): ?>
                                                    <div><i class="fas fa-building"></i> <?php echo $client['department']; ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (isset($client['address']) && !empty($client['address'])): ?>
                                                    <div><?php echo $client['address']; ?></div>
                                                <?php endif; ?>
                                                
                                                <?php 
                                                    $location_parts = [];
                                                    if (isset($client['city']) && !empty($client['city'])) {
                                                        $location_parts[] = $client['city'];
                                                    }
                                                    if (isset($client['postcode']) && !empty($client['postcode'])) {
                                                        $location_parts[] = $client['postcode'];
                                                    }
                                                    if (isset($client['state']) && !empty($client['state'])) {
                                                        $location_parts[] = $client['state'];
                                                    }
                                                    
                                                    if (!empty($location_parts)) {
                                                        echo '<div>' . implode(', ', $location_parts) . '</div>';
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="?delete=<?php echo $client['id']; ?>" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-users"></i>
                                <h3 class="empty-state-title">No Clients Found</h3>
                                <p>Add your first client using the form above</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <a href="../index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <?php if (isset($show_delete_modal) && $show_delete_modal): ?>
    <div class="modal active" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Delete Client
                </h3>
                <button type="button" class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-message">
                    The client <span class="modal-client-name"><?php echo $client_name; ?></span> has <span class="modal-request-count"><?php echo $associated_request_count; ?></span> associated request(s). How would you like to proceed?
                </div>
                
                <form method="POST" action="" id="deleteForm">
                    <input type="hidden" name="client_id" value="<?php echo $client_id_to_delete; ?>">
                    
                    <div class="delete-options">
                        <div class="delete-option delete-option-safe">
                            <input type="radio" id="keep_requests" name="delete_option" value="keep_requests" checked>
                            <label for="keep_requests" class="delete-option-label">
                                <span class="delete-option-radio"></span>
                                <div class="delete-option-content">
                                    <div class="delete-option-title">
                                        <i class="fas fa-shield-alt"></i> Delete client only
                                    </div>
                                    <div class="delete-option-description">
                                        Mark the client as deleted but keep all associated requests with client information intact.
                                    </div>
                                </div>
                            </label>
                        </div>
                        
                        <div class="delete-option delete-option-danger">
                            <input type="radio" id="delete_all" name="delete_option" value="delete_all">
                            <label for="delete_all" class="delete-option-label">
                                <span class="delete-option-radio"></span>
                                <div class="delete-option-content">
                                    <div class="delete-option-title">
                                        <i class="fas fa-trash-alt"></i> Delete client and all requests
                                        <span class="warning-badge">Caution</span>
                                    </div>
                                    <div class="delete-option-description">
                                        <span class="warning-text">Warning:</span> This will permanently delete the client AND all associated requests. This action cannot be undone.
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn-modal-delete" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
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
        
        // Accordion functionality
        const accordions = document.querySelectorAll('.accordion');
        
        accordions.forEach(accordion => {
            const header = accordion.querySelector('.accordion-header');
            
            header.addEventListener('click', () => {
                accordion.classList.toggle('active');
            });
        });
        
        // Responsive sidebar
        function adjustSidebar() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        }
        
        window.addEventListener('resize', adjustSidebar);
        
        // Modal functions
        function closeModal() {
            const modal = document.getElementById('deleteModal');
            if (modal) {
                modal.classList.remove('active');
                // Redirect without any parameters to clear the URL
                window.location.href = 'manage_client.php';
            }
        }
        
        function confirmDelete() {
    const form = document.getElementById('deleteForm');
    if (form) {
        // Get the form data
        const clientId = form.querySelector('input[name="client_id"]').value;
        const deleteOption = form.querySelector('input[name="delete_option"]:checked').value;
        
        // Close the modal immediately
        const modal = document.getElementById('deleteModal');
        if (modal) {
            modal.classList.remove('active');
        }
        
        // Show loading indicator
        const loadingMessage = document.createElement('div');
        loadingMessage.className = 'alert alert-info';
        loadingMessage.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing deletion...';
        document.querySelector('.main-content').insertBefore(loadingMessage, document.querySelector('.card'));
        
        // Create an XMLHttpRequest object
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'manage_client.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                // Reload the page after successful deletion
                window.location.href = 'manage_client.php';
            } else {
                console.error('Error during deletion');
                window.location.href = 'manage_client.php';
            }
        };
        
        // Prepare the data to send
        const data = 'client_id=' + encodeURIComponent(clientId) + 
                    '&delete_option=' + encodeURIComponent(deleteOption) + 
                    '&confirm_delete=1';
        
        // Send the request
        xhr.send(data);
    } else {
        console.error("Delete form not found");
    }
}
    </script>
</body>
</html>
