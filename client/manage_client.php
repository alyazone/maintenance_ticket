<?php
include '../config/db.php';
session_start();


if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$success_message = "";
$error_message = "";

// get negeri for dropdown
$states = [
    'Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 
    'Pahang', 'Penang', 'Perak', 'Perlis', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu'
];

// add client
if (isset($_POST['add_client'])) {
    $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $telephone = mysqli_real_escape_string($conn, $_POST['telephone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $postcode = mysqli_real_escape_string($conn, $_POST['postcode']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    
    if (empty($client_name)) {
        $error_message = "Client name cannot be empty";
    } else {
        $query = "INSERT INTO clients (client_name, email, department, telephone, address, city, postcode, state) 
                  VALUES ('$client_name', '$email', '$department', '$telephone', '$address', '$city', '$postcode', '$state')";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Client added successfully";
        } else {
            $error_message = "Error adding client: " . mysqli_error($conn);
        }
    }
}

// update client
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
                      state='$state' 
                  WHERE id=$client_id";
        
        if (mysqli_query($conn, $query)) {
            $success_message = "Client updated successfully";
        } else {
            $error_message = "Error updating client: " . mysqli_error($conn);
        }
    }
}

// delete client
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    
    // check if client is used in any requests
    $check_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM requests WHERE client_id = $id");
    $check_result = mysqli_fetch_assoc($check_query);
    
    // check if client is used in any CSR requests
    $check_csr_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM csr_requests WHERE client_id = $id");
    $check_csr_result = mysqli_fetch_assoc($check_csr_query);
    
    $total_count = $check_result['count'] + $check_csr_result['count'];
    
    if ($total_count > 0) {
        $error_message = "Cannot delete client because it is associated with existing requests";
    } else {
        if (mysqli_query($conn, "DELETE FROM clients WHERE id=$id")) {
            $success_message = "Client deleted successfully";
        } else {
            $error_message = "Error deleting client: " . mysqli_error($conn);
        }
    }
}

// get all clients
$clients_query = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_name ASC");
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
            --success: #10b981;
            --success-hover: #059669;
            --warning: #f59e0b;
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
            background-color: #fee2e2;
            border-color: var(--danger);
            color: #b91c1c;
        }
        
        .alert-success {
            background-color: #d1fae5;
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
                </ul>
                
                <div class="nav-section">Management</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="manage_client.php" class="nav-link active">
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
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter client email">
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
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="telephone" class="form-label">Telephone Number</label>
                                    <input type="tel" id="telephone" name="telephone" class="form-control" placeholder="Enter telephone number">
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
                                                <a href="?delete=<?php echo $client['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this client? This action cannot be undone.')">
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
    
    <script>
        // mobile menu toggle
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
        
        // accordion functionality
        const accordions = document.querySelectorAll('.accordion');
        
        accordions.forEach(accordion => {
            const header = accordion.querySelector('.accordion-header');
            
            header.addEventListener('click', () => {
                accordion.classList.toggle('active');
            });
        });
        
        // sidebar
        function adjustSidebar() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        }
        
        window.addEventListener('resize', adjustSidebar);
    </script>
</body>
</html>
