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

// Get Malaysian states for dropdown
$states = [
    'Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan',
    'Pahang', 'Penang', 'Perak', 'Perlis', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu', 'Kuala Lumpur',
    'Putrajaya','Labuan'
];

// process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // get form data
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $postcode = mysqli_real_escape_string($conn, $_POST['postcode']);
    $status_of_call = mysqli_real_escape_string($conn, $_POST['status_of_call']);
    $instruction_from = mysqli_real_escape_string($conn, $_POST['instruction_from']);
    $service_rendered = mysqli_real_escape_string($conn, $_POST['service_rendered']);
    $engineer_remarks = mysqli_real_escape_string($conn, $_POST['engineer_remarks']);
    $completed = isset($_POST['completed']) ? 'Yes' : 'No';
    $service_completed = mysqli_real_escape_string($conn, $_POST['service_completed']);
    $start_service = mysqli_real_escape_string($conn, $_POST['start_service']);
    $end_service = mysqli_real_escape_string($conn, $_POST['end_service']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    
    // Generate CSR No. based on company selection with different starting numbers
    $year = date('Y');
    
    // Set company prefix and starting number based on selection
    if ($company == 'kaysix') {
        $company_prefix = 'K6X';
        $starting_number = 41; // Starting number for Kaysix
    } else {
        $company_prefix = 'KSL';
        $starting_number = 107; // Starting number for Kyrol
    }
    
    // Instead of using a complex SQL query, let's use a simpler approach
    // First, get all CSR numbers for this company and year
    $csr_query = mysqli_query($conn, "SELECT csr_no FROM csr_requests 
                                     WHERE company = '$company' 
                                     AND csr_no LIKE '$company_prefix/$year/CSR/%'");
    
    // Initialize max number to starting number
    $max_number = $starting_number - 1;
    
    // Loop through all CSR numbers and find the maximum
    while ($csr_row = mysqli_fetch_assoc($csr_query)) {
        $csr_parts = explode('/', $csr_row['csr_no']);
        if (count($csr_parts) == 4) {
            $current_number = intval($csr_parts[3]);
            if ($current_number > $max_number) {
                $max_number = $current_number;
            }
        }
    }
    
    // Use the next number after the maximum found
    $csr_number = $max_number + 1;
    
    // If no CSRs exist yet or max is less than starting number, use starting number
    if ($csr_number < $starting_number) {
        $csr_number = $starting_number;
    }
    
    // Format the CSR number with leading zeros to ensure it's 5 digits
    $formatted_number = str_pad($csr_number, 5, '0', STR_PAD_LEFT);
    $csr_no = "$company_prefix/$year/CSR/$formatted_number";
    
    // insert CSR request
    $query = "INSERT INTO csr_requests (
                csr_no, client_id, company, date, address, 
                state, city, postcode, status_of_call, instruction_from,
                service_rendered, engineer_remarks, completed, service_completed,
                start_service, end_service, name, designation
              ) VALUES (
                '$csr_no', $client_id, '$company', '$date', '$address', 
                '$state', '$city', '$postcode', '$status_of_call', '$instruction_from',
                '$service_rendered', '$engineer_remarks', '$completed', '$service_completed',
                '$start_service', '$end_service', '$name', '$designation'
              )";
    
    if (mysqli_query($conn, $query)) {
        // get the ID of the inserted request
        $request_id = mysqli_insert_id($conn);
        
        // redirect to view the request details
        header("Location: view_csr_details.php?id=" . $request_id);
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get preview CSR numbers for display
$year = date('Y');

// Calculate next CSR number for Kyrol
$kyrol_prefix = "KSL";
$kyrol_starting_number = 107;
$kyrol_max_number = $kyrol_starting_number - 1;

$kyrol_csr_query = mysqli_query($conn, "SELECT csr_no FROM csr_requests 
                                     WHERE company = 'kyrol' 
                                     AND csr_no LIKE '$kyrol_prefix/$year/CSR/%'");

while ($csr_row = mysqli_fetch_assoc($kyrol_csr_query)) {
    $csr_parts = explode('/', $csr_row['csr_no']);
    if (count($csr_parts) == 4) {
        $current_number = intval($csr_parts[3]);
        if ($current_number > $kyrol_max_number) {
            $kyrol_max_number = $current_number;
        }
    }
}

$kyrol_next_number = max($kyrol_max_number + 1, $kyrol_starting_number);
$kyrol_formatted_number = str_pad($kyrol_next_number, 5, '0', STR_PAD_LEFT);
$kyrol_preview = "$kyrol_prefix/$year/CSR/$kyrol_formatted_number";

// Calculate next CSR number for Kaysix
$kaysix_prefix = "K6X";
$kaysix_starting_number = 41;
$kaysix_starting_number = 40;
$kaysix_max_number = $kaysix_starting_number - 1;

$kaysix_csr_query = mysqli_query($conn, "SELECT csr_no FROM csr_requests 
                                     WHERE company = 'kaysix' 
                                     AND csr_no LIKE '$kaysix_prefix/$year/CSR/%'");

while ($csr_row = mysqli_fetch_assoc($kaysix_csr_query)) {
    $csr_parts = explode('/', $csr_row['csr_no']);
    if (count($csr_parts) == 4) {
        $current_number = intval($csr_parts[3]);
        if ($current_number > $kaysix_max_number) {
            $kaysix_max_number = $current_number;
        }
    }
}

$kaysix_next_number = max($kaysix_max_number + 1, $kaysix_starting_number);
$kaysix_formatted_number = str_pad($kaysix_next_number, 5, '0', STR_PAD_LEFT);
$kaysix_preview = "$kaysix_prefix/$year/CSR/$kaysix_formatted_number";

// Set default preview based on selected company
$default_preview = ($_SESSION['selected_company'] == 'kaysix') ? $kaysix_preview : $kyrol_preview;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Customer Service Report</title>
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
        
        .csr-no {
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
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: 1rem;
            height: 1rem;
            accent-color: var(--primary);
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
        
        .csr-preview {
            font-family: monospace;
            font-weight: bold;
            margin-top: 0.5rem;
            padding: 0.5rem;
            background-color: var(--gray-100);
            border-radius: 0.25rem;
            display: inline-block;
        }
        
        .form-row {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .form-col {
            flex: 1;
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
            
            .form-row {
                flex-direction: column;
                gap: 0;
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
            
            .company-selector {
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
                    <i class="fa-solid fa-globe"></i>
                    <span>KYROL Portal</span>
                </div>
                
                <!-- Company Badge -->
                <div class="company-badge <?php echo $_SESSION['selected_company']; ?>">
                    <?php if ($_SESSION['selected_company'] == 'kyrol'): ?>
                        <i class="fas fa-shield-alt"></i> KYROL Security Labs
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
                        <a href="request_options.php" class="nav-link active">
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
                    <li class="nav-item">
                        <a href="view_av.php" class="nav-link">
                           <i class="fas fa-certificate"></i>
                            <span>Create AV Licenses</span>
                        </a>
                    </li>
                </ul>
                
                <?php if ($_SESSION['role'] == 'admin'): ?>
                <div class="nav-section">Management</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="../client/manage_client.php" class="nav-link">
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
                    <h1>Submit Customer Service Report</h1>
                    <div class="page-subtitle">Create a new customer service report (CSR)</div>
                </div>
                <div class="csr-no">
                    <?php if (isset($csr_no)): ?>
                        <i class="fas fa-file-alt"></i> <?php echo $csr_no; ?>
                    <?php else: ?>
                        <i class="fas fa-file-alt"></i> <span id="csr-preview"><?php echo $default_preview; ?></span>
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
                    <h2>CUSTOMER SERVICE REPORT (CSR)</h2>
                </div>
                
                <div class="form-description">
                    <p>Please fill out the following form to submit a customer service report. Ensure all required fields are completed.</p>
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
                                        <div class="csr-preview"><?php echo $kyrol_preview; ?></div>
                                    </label>
                                </div>
                                <div class="company-item">
                                    <input type="radio" id="company_kaysix" name="company" value="kaysix" <?php echo ($_SESSION['selected_company'] == 'kaysix') ? 'checked' : ''; ?> required>
                                    <label for="company_kaysix">
                                        <i class="fas fa-building"></i>
                                        Kaysix Sdn Bhd
                                        <div class="csr-preview"><?php echo $kaysix_preview; ?></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="client_id" class="form-label">Client Name <span class="required">*</span></label>
                                    <select name="client_id" id="client_id" class="form-select" required>
                                        <option value="">Select Client</option>
                                        <?php while ($client = mysqli_fetch_assoc($clients_result)): ?>
                                            <option value="<?php echo $client['id']; ?>" 
                                                data-address="<?php echo htmlspecialchars(isset($client['address']) ? $client['address'] : ''); ?>"
                                                data-city="<?php echo htmlspecialchars(isset($client['city']) ? $client['city'] : ''); ?>"
                                                data-postcode="<?php echo htmlspecialchars(isset($client['postcode']) ? $client['postcode'] : ''); ?>"
                                                data-state="<?php echo htmlspecialchars(isset($client['state']) ? $client['state'] : ''); ?>">
                                                <?php echo $client['client_name']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="date" class="form-label">Date <span class="required">*</span></label>
                                    <input type="date" id="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address" class="form-label">Address <span class="required">*</span></label>
                            <textarea id="address" name="address" class="form-textarea" style="min-height: 80px;" required></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="state" class="form-label">State <span class="required">*</span></label>
                                    <select name="state" id="state" class="form-select" required>
                                        <option value="">Select State</option>
                                        <?php foreach ($states as $state): ?>
                                            <option value="<?php echo $state; ?>"><?php echo $state; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="city" class="form-label">City <span class="required">*</span></label>
                                    <input type="text" id="city" name="city" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="postcode" class="form-label">Postcode <span class="required">*</span></label>
                                    <input type="text" id="postcode" name="postcode" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="status_of_call" class="form-label">Status of Call <span class="required">*</span></label>
                                    <input type="text" id="status_of_call" name="status_of_call" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="instruction_from" class="form-label">Instruction From <span class="required">*</span></label>
                                    <input type="text" id="instruction_from" name="instruction_from" class="form-control" placeholder="Person name" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-cogs"></i>
                            Service Details
                        </h3>
                        <div class="form-group">
                            <label for="service_rendered" class="form-label">Service Rendered <span class="required">*</span></label>
                            <textarea id="service_rendered" name="service_rendered" class="form-textarea" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="engineer_remarks" class="form-label">Engineer Remarks <span class="required">*</span></label>
                            <textarea id="engineer_remarks" name="engineer_remarks" class="form-textarea" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status after Service <span class="required">*</span> <span style="color: var(--danger); font-size: 0.875rem;">[Leave it untick for not complete]</span></label>
                            <div class="checkbox-group">
                                <input type="checkbox" id="completed" name="completed" value="Yes">
                                <label for="completed">Completed</label>
                            </div>
                            <div class="form-group" style="margin-top: 1rem;">
                                <label for="service_completed" class="form-label">Service Completed</label>
                                <input type="text" id="service_completed" name="service_completed" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="start_service" class="form-label">Start of Service <span class="required">*</span></label>
                                    <input type="datetime-local" id="start_service" name="start_service" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="end_service" class="form-label">End of Service <span class="required">*</span></label>
                                    <input type="datetime-local" id="end_service" name="end_service" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-user-check"></i>
                            Signature
                        </h3>
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="name" class="form-label">Name <span class="required">*</span></label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="designation" class="form-label">Designation <span class="required">*</span></label>
                                    <input type="text" id="designation" name="designation" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="request_options.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit CSR</button>
                    </div>
                </form>
            </div>
            
            <a href="request_options.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Request Options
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
        
        // Update CSR preview based on company selection
        const companyKyrol = document.getElementById('company_kyrol');
        const companyKaysix = document.getElementById('company_kaysix');
        const csrPreview = document.getElementById('csr-preview');
        const year = new Date().getFullYear();
        
        function updateCSRPreview() {
            if (companyKaysix.checked) {
                csrPreview.textContent = `<?php echo $kaysix_preview; ?>`;
            } else {
                csrPreview.textContent = `<?php echo $kyrol_preview; ?>`;
            }
        }
        
        companyKyrol.addEventListener('change', updateCSRPreview);
        companyKaysix.addEventListener('change', updateCSRPreview);
        
        // Auto-fill client information
        const clientSelect = document.getElementById('client_id');
        const addressInput = document.getElementById('address');
        const cityInput = document.getElementById('city');
        const postcodeInput = document.getElementById('postcode');
        const stateSelect = document.getElementById('state');
        
        clientSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                // Get client data from data attributes
                const address = selectedOption.getAttribute('data-address');
                const city = selectedOption.getAttribute('data-city');
                const postcode = selectedOption.getAttribute('data-postcode');
                const state = selectedOption.getAttribute('data-state');
                
                // Fill in the form fields
                addressInput.value = address || '';
                cityInput.value = city || '';
                postcodeInput.value = postcode || '';
                
                // Set the state dropdown
                if (state) {
                    for (let i = 0; i < stateSelect.options.length; i++) {
                        if (stateSelect.options[i].value === state) {
                            stateSelect.selectedIndex = i;
                            break;
                        }
                    }
                } else {
                    stateSelect.selectedIndex = 0;
                }
            } else {
                // Clear the form fields if no client is selected
                addressInput.value = '';
                cityInput.value = '';
                postcodeInput.value = '';
                stateSelect.selectedIndex = 0;
            }
        });
        
        // Initialize on page load
        window.addEventListener('load', function() {
            // Initialize CSR preview
            updateCSRPreview();
            
            // Responsive sidebar
            function adjustSidebar() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                }
            }
            
            window.addEventListener('resize', adjustSidebar);
        });
    </script>
</body>
</html>
