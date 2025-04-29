<?php
include '../config/db.php';
session_start();

// if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Set default company if not set
if (!isset($_SESSION['selected_company'])) {
    $_SESSION['selected_company'] = 'kyrol'; // Default to Kyrol Security Labs
}

// get clients for dropdown
$clients_result = mysqli_query($conn, "SELECT * FROM clients WHERE is_deleted = 0 OR is_deleted IS NULL ORDER BY client_name ASC");

// Calculate next ticket numbers for preview
$year = date('Y');

// Get the count for Kyrol
$kyrol_count_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM requests WHERE company = 'kyrol'");
$kyrol_count_result = mysqli_fetch_assoc($kyrol_count_query);
$kyrol_count = $kyrol_count_result['count'] + 1;
$kyrol_preview = "KSL/$year/CMR/" . str_pad($kyrol_count, 5, '0', STR_PAD_LEFT);

// Get the count for Kaysix
$kaysix_count_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM requests WHERE company = 'kaysix'");
$kaysix_count_result = mysqli_fetch_assoc($kaysix_count_query);
$kaysix_count = $kaysix_count_result['count'] + 1;
$kaysix_preview = "K6X/$year/CMR/" . str_pad($kaysix_count, 5, '0', STR_PAD_LEFT);

// Set initial preview based on selected company
$initial_preview = ($_SESSION['selected_company'] == 'kaysix') ? $kaysix_preview : $kyrol_preview;

// process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // get form data
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $requester_name = mysqli_real_escape_string($conn, $_POST['requester_name']);
    $requester_email = mysqli_real_escape_string($conn, $_POST['requester_email']);
    $requester_phone = mysqli_real_escape_string($conn, $_POST['requester_phone']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $other_details = ($category == 'Other') ? mysqli_real_escape_string($conn, $_POST['other_details']) : '';
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $issue_description = mysqli_real_escape_string($conn, $_POST['issue_description']);

    // get additional hardware details 
    $hardware_details = '';
    $device_name = '';
    if ($category == 'IT Hardware'){
        $hardware_details = isset($_POST['hardware_details']) ? mysqli_real_escape_string($conn, $_POST['hardware_details']) : '';
        $device_name = isset($_POST['device_name']) ? mysqli_real_escape_string($conn, $_POST['device_name']) : '';

        // add hardware details
        $other_details = "Hardware: $hardware_details". ($device_name ? ", Device Name: $device_name" : "");
    }

    // generate ticket ID based on company selection
    $year = date('Y');
    // Get the count for the specific company
    $count_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM requests WHERE company = '$company'");
    $count_result = mysqli_fetch_assoc($count_query);
    $count = $count_result['count'] + 1;

    // set company prefix based on selection
    $company_prefix = ($company == 'kaysix') ? 'K6X' : 'KSL';
    $ticket_id = "$company_prefix/$year/CMR/" . str_pad($count, 5, '0', STR_PAD_LEFT);

    // CMR - Customer Maintenance Request
    
    // insert request
    $query = "INSERT INTO requests (
                ticket_id, client_id, company, requester_name, requester_email, 
                requester_phone, department, category, other_details, 
                priority, issue_description
              ) VALUES (
                '$ticket_id', $client_id, '$company', '$requester_name', '$requester_email', 
                '$requester_phone', '$department', '$category', '$other_details', 
                '$priority', '$issue_description'
              )";
    
    if (mysqli_query($conn, $query)) {
        // get the ID of the inserted request
        $request_id = mysqli_insert_id($conn);
        
        // redirect to view the request details
        header("Location: view_request_details.php?id=" . $request_id);
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Maintenance Request</title>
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
            flex-direction: column;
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
            margin-bottom: 1rem;
        }
        
        .logo i {
            color: var(--primary);
            margin-right: 0.75rem;
            font-size: 1.5rem;
        }
        
        .company-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }
        
        .company-badge.kyrol {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }
        
        .company-badge.kaysix {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .company-badge i {
            margin-right: 0.25rem;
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
        
        .ticket-id {
            background-color: var(--primary-light);
            color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
        }
        
        .form-container {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .form-header {
            background-color: var(--primary);
            color: white;
            padding: 1.5rem;
            border-radius: 0.5rem 0.5rem 0 0;
        }
        
        .form-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }
        
        .form-description {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            color: var(--gray-600);
        }
        
        .form-section {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .form-section:last-child {
            border-bottom: none;
        }
        
        .section-title {
            font-size: 1.25rem;
            color: var(--gray-900);
            margin-bottom: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 0.75rem;
            color: var(--primary);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group:last-child {
            margin-bottom: 0;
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
            min-height: 150px;
            resize: vertical;
        }
        
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .radio-group {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .radio-item {
            display: flex;
            align-items: center;
        }
        
        .radio-item input[type="radio"] {
            width: 1rem;
            height: 1rem;
            margin-right: 0.5rem;
            accent-color: var(--primary);
        }
        
        .priority-group {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .priority-item {
            flex: 1;
            position: relative;
        }
        
        .priority-item input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .priority-item label {
            display: block;
            padding: 0.75rem 1rem;
            text-align: center;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
        }
        
        .priority-item input[type="radio"]:checked + label {
            background-color: var(--primary-light);
            color: var(--primary);
            border-color: var(--primary);
        }
        
        .priority-item:nth-child(1) input[type="radio"]:checked + label {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-color: var(--success);
        }
        
        .priority-item:nth-child(2) input[type="radio"]:checked + label {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border-color: var(--warning);
        }
        
        .priority-item:nth-child(3) input[type="radio"]:checked + label {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-color: var(--danger);
        }
        
        .required {
            color: var(--danger);
            margin-left: 0.25rem;
        }
        
        .form-actions {
            padding: 1.5rem;
            background-color: var(--gray-50);
            border-top: 1px solid var(--gray-200);
            border-radius: 0 0 0.5rem 0.5rem;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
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
        
        .btn-secondary {
            color: var(--gray-700);
            background-color: white;
            border-color: var(--gray-300);
        }
        
        .btn-secondary:hover {
            background-color: var(--gray-50);
            border-color: var(--gray-400);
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
        
        .company-selector {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .company-item {
            flex: 1;
            position: relative;
        }
        
        .company-item input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .company-item label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            text-align: center;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
            height: 100%;
        }
        
        .company-item label i {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .company-item input[type="radio"]:checked + label {
            background-color: var(--primary-light);
            color: var(--primary);
            border-color: var(--primary);
        }
        
        .company-item:nth-child(1) input[type="radio"]:checked + label {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--info);
            border-color: var(--info);
        }
        
        .company-item:nth-child(2) input[type="radio"]:checked + label {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-color: var(--success);
        }
        
        .ticket-preview {
            font-family: monospace;
            font-weight: bold;
            margin-top: 0.5rem;
            padding: 0.5rem;
            background-color: var(--gray-100);
            border-radius: 0.25rem;
            display: inline-block;
        }
        
        .nested-field {
            margin-left: 1.5rem;
            padding-left: 1rem;
            border-left: 2px solid var(--primary-light);
            margin-top: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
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
            
            .logo span, .nav-link span, .nav-section, .company-badge {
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
            
            .logo span, .nav-link span, .nav-section, .company-badge {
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
            
            .radio-group, .priority-group, .company-selector {
                flex-direction: column;
                gap: 0.5rem;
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
                
                <!-- Company Badge -->
                <div class="company-badge <?php echo $_SESSION['selected_company']; ?>">
                    <?php if ($_SESSION['selected_company'] == 'kyrol'): ?>
                        <i class="fas fa-shield-alt"></i> Kyrol Security Labs
                    <?php else: ?>
                        <i class="fas fa-building"></i> Kaysix Sdn Bhd
                    <?php endif; ?>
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
                        <a href="add_request.php" class="nav-link active">
                            <i class="fas fa-plus-circle"></i>
                            <span>New Request</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="view_request.php" class="nav-link">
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
                        <a href="../admin/manage_users.php" class="nav-link">
                            <i class="fas fa-user-cog"></i>
                            <span>Manage Users</span>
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
                    <h1>Submit Maintenance Request</h1>
                    <div class="page-subtitle">Create a new maintenance or repair request</div>
                </div>
                <div class="ticket-id">
                    <?php if (isset($ticket_id)): ?>
                        <i class="fas fa-ticket-alt"></i> <?php echo $ticket_id; ?>
                    <?php else: ?>
                        <i class="fas fa-ticket-alt"></i> <span id="ticket-preview"><?php echo $initial_preview; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <div class="form-header">
                    <h2>MAINTENANCE / REPAIR REQUEST FORM</h2>
                </div>
                
                <div class="form-description">
                    <p>Please fill out the following form to submit your maintenance or repair request. Ensure all required fields are completed to avoid delays in processing your request.</p>
                </div>
                
                <form method="POST" action="">
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-building"></i>
                            Company & Client Information
                        </h3>
                        <div class="form-group">
                            <label class="form-label">Company <span class="required">*</span></label>
                            <div class="company-selector">
                                <div class="company-item">
                                    <input type="radio" id="company_kyrol" name="company" value="kyrol" <?php echo ($_SESSION['selected_company'] == 'kyrol') ? 'checked' : ''; ?> required>
                                    <label for="company_kyrol">
                                        <i class="fas fa-shield-alt"></i>
                                        KYROL Security Labs
                                        <div class="ticket-preview"><?php echo $kyrol_preview; ?></div>
                                    </label>
                                </div>
                                <div class="company-item">
                                    <input type="radio" id="company_kaysix" name="company" value="kaysix" <?php echo ($_SESSION['selected_company'] == 'kaysix') ? 'checked' : ''; ?> required>
                                    <label for="company_kaysix">
                                        <i class="fas fa-building"></i>
                                        Kaysix Sdn Bhd
                                        <div class="ticket-preview"><?php echo $kaysix_preview; ?></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="client_id" class="form-label">Client <span class="required">*</span></label>
                            <select name="client_id" id="client_id" class="form-select" required>
                                <option value="">Select Client</option>
                                <?php while ($client = mysqli_fetch_assoc($clients_result)): ?>
                                    <option value="<?php echo $client['id']; ?>"><?php echo $client['client_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-user"></i>
                            Requestor Information
                        </h3>
                        <div class="form-group">
                            <label for="requester_name" class="form-label">Name <span class="required">*</span></label>
                            <input type="text" id="requester_name" name="requester_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="requester_email" class="form-label">Email <span class="required">*</span></label>
                            <input type="email" id="requester_email" name="requester_email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="requester_phone" class="form-label">Phone Number <span class="required">*</span></label>
                            <input type="text" id="requester_phone" name="requester_phone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="department" class="form-label">Department/Section</label>
                            <input type="text" id="department" name="department" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-clipboard-list"></i>
                            Request Details
                        </h3>
                        <div class="form-group">
                            <label class="form-label">Category of Use <span class="required">*</span></label>
                            <div class="radio-group">
                                <div class="radio-item">
                                    <input type="radio" id="cat_hardware" name="category" value="IT Hardware" required>
                                    <label for="cat_hardware">IT Hardware (PC, Printer, etc)</label>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" id="cat_network" name="category" value="Network / Internet / Security">
                                    <label for="cat_network">Network / Internet / Security</label>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" id="cat_software" name="category" value="Software / Application">
                                    <label for="cat_software">Software / Application</label>
                                </div>
                                <div class="radio-item">
                                    <input type="radio" id="cat_other" name="category" value="Other">
                                    <label for="cat_other">Others</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" id="other_category_group" style="display: none;">
                            <label for="other_details" class="form-label">Others Details</label>
                            <input type="text" id="other_details" name="other_details" class="form-control">
                        </div>
                        <div class="form-group" id="hardware_details_group" style="display: none;">
                            <label for="hardware_details" class="form-label">Hardware Details <span class="required">*</span></label>
                            <input type="text" id="hardware_details" name="hardware_details" class="form-control" placeholder="Enter hardware type (e.g., PC, Laptop, Printer)">
                        </div>

                        <div class="form-group" id="device_name_group" style="display: none;">
                            <label for="device_name" class="form-label">Device Name <span class="required">*</span></label>
                            <input type="text" id="device_name" name="device_name" class="form-control" placeholder="Enter PC/Laptop name">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Priority Level <span class="required">*</span></label>
                            <div class="priority-group">
                                <div class="priority-item">
                                    <input type="radio" id="priority_low" name="priority" value="LOW" required>
                                    <label for="priority_low">LOW</label>
                                </div>
                                <div class="priority-item">
                                    <input type="radio" id="priority_medium" name="priority" value="MEDIUM">
                                    <label for="priority_medium">MEDIUM</label>
                                </div>
                                <div class="priority-item">
                                    <input type="radio" id="priority_high" name="priority" value="HIGH">
                                    <label for="priority_high">HIGH</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="issue_description" class="form-label">Description of Issues <span class="required">*</span></label>
                            <textarea id="issue_description" name="issue_description" class="form-textarea" required></textarea>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="../index.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit Request</button>
                    </div>
                </form>
            </div>
            
            <a href="../index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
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
        
        // Category selection handling
        const catHardware = document.getElementById('cat_hardware');
        const catOther = document.getElementById('cat_other');
        const otherCategoryGroup = document.getElementById('other_category_group');
        const hardwareDetailsGroup = document.getElementById('hardware_details_group');
        const deviceNameGroup = document.getElementById('device_name_group');
        const hardwareDetails = document.getElementById('hardware_details');
        const deviceName = document.getElementById('device_name');
        
        // Show/hide fields based on category selection
        document.querySelectorAll('input[name="category"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                // Hide all conditional fields first
                otherCategoryGroup.style.display = 'none';
                hardwareDetailsGroup.style.display = 'none';
                deviceNameGroup.style.display = 'none';
                
                // Show relevant fields based on selection
                if (catOther.checked) {
                    otherCategoryGroup.style.display = 'block';
                    otherCategoryGroup.classList.add('fade-in');
                } else if (catHardware.checked) {
                    hardwareDetailsGroup.style.display = 'block';
                    hardwareDetailsGroup.classList.add('fade-in');
                    hardwareDetailsGroup.classList.add('nested-field');
                    
                    // Clear hardware details field when category changes
                    if (!hardwareDetails.dataset.userEdited) {
                        hardwareDetails.value = '';
                        deviceName.value = '';
                    }
                }
            });
        });
        
        // Track if user has edited the hardware details field
        hardwareDetails.addEventListener('input', function() {
            this.dataset.userEdited = 'true';
            
            // Check if hardware details is PC or Laptop
            const value = this.value.trim().toLowerCase();
            if (value === 'pc' || value === 'laptop' || value === 'computer' || value === 'desktop') {
                deviceNameGroup.style.display = 'block';
                deviceNameGroup.classList.add('fade-in');
                deviceNameGroup.classList.add('nested-field');
            } else {
                deviceNameGroup.style.display = 'none';
                deviceName.value = '';
            }
        });
        
        // Update ticket preview based on company selection
        const companyKyrol = document.getElementById('company_kyrol');
        const companyKaysix = document.getElementById('company_kaysix');
        const ticketPreview = document.getElementById('ticket-preview');
        const kyrolPreview = "<?php echo $kyrol_preview; ?>";
        const kaysixPreview = "<?php echo $kaysix_preview; ?>";
        
        function updateTicketPreview() {
            if (companyKaysix.checked) {
                ticketPreview.textContent = kaysixPreview;
            } else {
                ticketPreview.textContent = kyrolPreview;
            }
        }
        
        companyKyrol.addEventListener('change', updateTicketPreview);
        companyKaysix.addEventListener('change', updateTicketPreview);
        
        // Initialize on page load
        window.addEventListener('load', function() {
            // Check initial category selection
            if (catOther.checked) {
                otherCategoryGroup.style.display = 'block';
            } else if (catHardware.checked) {
                hardwareDetailsGroup.style.display = 'block';
                hardwareDetailsGroup.classList.add('nested-field');
                
                // Check if hardware details is already filled and is PC or Laptop
                const value = hardwareDetails.value.trim().toLowerCase();
                if (value === 'pc' || value === 'laptop' || value === 'computer' || value === 'desktop') {
                    deviceNameGroup.style.display = 'block';
                    deviceNameGroup.classList.add('nested-field');
                }
            }
            
            // Responsive sidebar
            function adjustSidebar() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                }
            }
            
            window.addEventListener('resize', adjustSidebar);
            
            // Initialize ticket preview
            updateTicketPreview();
        });
    </script>
</body>
</html>
