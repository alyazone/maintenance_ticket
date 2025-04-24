<?php
include '../config/db.php';
session_start();


if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// check if request ID is provided
if (!isset($_GET['id'])) {
    header("Location: view_request.php");
    exit();
}

$request_id = mysqli_real_escape_string($conn, $_GET['id']);

// get request details
$query = "SELECT r.*, c.client_name
          FROM requests r 
          JOIN clients c ON r.client_id = c.id 
          WHERE r.id = $request_id";
$result = mysqli_query($conn, $query);

// check if request exists
if (mysqli_num_rows($result) == 0) {
    header("Location: view_request.php");
    exit();
}

$request = mysqli_fetch_assoc($result);

// Parse hardware details from other_details if category is IT Hardware
$hardware_details = '';
$device_name = '';
if ($request['category'] == 'IT Hardware' && !empty($request['other_details'])) {
    // Try to extract hardware details and device name
    if (preg_match('/Hardware: ([^,]+)/', $request['other_details'], $matches)) {
        $hardware_details = $matches[1];
    }
    
    if (preg_match('/Device Name: ([^,]+)/', $request['other_details'], $matches)) {
        $device_name = $matches[1];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Details</title>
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
        
        .form-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .form-table th {
            background-color: var(--gray-100);
            font-weight: 600;
            text-align: left;
            padding: 1rem 1.5rem;
            border: 1px solid var(--gray-300);
            color: var(--gray-700);
        }
        
        .form-table td {
            padding: 1rem 1.5rem;
            border: 1px solid var(--gray-300);
        }
        
        .form-section-header {
            background-color: var(--gray-100);
            font-weight: 600;
            color: var(--gray-800);
            padding: 1rem 1.5rem;
            border: 1px solid var(--gray-300);
        }
        
        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            width: 200px;
        }
        
        .form-value {
            color: var(--gray-800);
        }
        
        .category-options {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        
        .category-option {
            display: flex;
            align-items: center;
        }
        
        .category-checkbox {
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid var(--gray-400);
            border-radius: 0.25rem;
            margin-right: 0.5rem;
            display: inline-block;
            position: relative;
        }
        
        .category-checkbox.checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: var(--primary);
            font-weight: bold;
        }
        
        .priority-options {
            display: flex;
            gap: 1.5rem;
        }
        
        .priority-option {
            padding: 0.5rem 1.5rem;
            border: 1px solid var(--gray-300);
            border-radius: 0.25rem;
            text-align: center;
            font-weight: 500;
        }
        
        .priority-option.selected.low {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-color: var(--success);
        }
        
        .priority-option.selected.medium {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border-color: var(--warning);
        }
        
        .priority-option.selected.high {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-color: var(--danger);
        }
        
        .description-text {
            min-height: 100px;
            white-space: pre-wrap;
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
        
        .btn-success {
            color: white;
            background-color: var(--success);
            border-color: var(--success);
        }
        
        .btn-success:hover {
            background-color: #0da271;
            border-color: #0da271;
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
        
        .hardware-details {
            margin-top: 0.75rem;
            padding-left: 1.5rem;
            border-left: 3px solid var(--primary-light);
        }
        
        .hardware-details-item {
            margin-bottom: 0.5rem;
            display: flex;
        }
        
        .hardware-details-label {
            font-weight: 500;
            color: var(--gray-700);
            width: 120px;
        }
        
        .hardware-details-value {
            color: var(--gray-800);
        }
        
        /* Terms and Conditions Styles */
        .terms-container {
            padding: 1.5rem;
            background-color: var(--gray-50);
            border-top: 1px solid var(--gray-200);
        }
        
        .terms-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        
        .terms-title i {
            margin-right: 0.5rem;
            color: var(--warning);
        }
        
        .terms-content {
            background-color: white;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            padding: 1rem;
            font-size: 0.9rem;
            color: var(--gray-700);
        }
        
        .terms-content p {
            margin-bottom: 0.75rem;
        }
        
        .terms-content p:last-child {
            margin-bottom: 0;
        }
        
        .terms-content strong {
            color: var(--gray-800);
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
            
            .form-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .category-options, .priority-options {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .form-table th, .form-table td {
                padding: 0.75rem;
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
        
        @media print {
            .sidebar, .header, .back-link, .form-actions, .mobile-toggle, .overlay {
                display: none !important;
            }
            
            .main-content {
                margin-left: 0;
                padding: 0;
            }
            
            .request-form {
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            body {
                background-color: white;
            }
            
            /* Ensure terms and conditions are visible when printing */
            .terms-container {
                background-color: white !important;
                border-top: 1px solid #ddd !important;
                page-break-inside: avoid;
            }
            
            .terms-content {
                border: 1px solid #ddd !important;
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
                    <h1>Request Details</h1>
                    <div class="page-subtitle">View maintenance request information</div>
                </div>
            </div>
            
            <div class="request-form">
                <div class="form-header">
                    <img src="../assets/logo.png" alt="Kyrol Logo" class="form-logo">
                    <div class="ticket-id">
                        <i class="fas fa-ticket-alt"></i> Ticket ID: <?php echo $request['ticket_id']; ?>
                    </div>
                </div>
                
                <div class="form-title">
                    MAINTENANCE / REPAIR REQUEST FORM
                </div>
                
                <div class="form-description">
                    <p>This form contains the details of the submitted maintenance or repair request.</p>
                </div>
                
                <table class="form-table">
                    <tr>
                        <td colspan="2" class="form-section-header">Client Information</td>
                    </tr>
                    <tr>
                        <td class="form-label">Client:</td>
                        <td class="form-value"><?php echo $request['client_name']; ?></td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" class="form-section-header">Requestor Information</td>
                    </tr>
                    <tr>
                        <td class="form-label">Name:</td>
                        <td class="form-value"><?php echo $request['requester_name']; ?></td>
                    </tr>
                    <tr>
                        <td class="form-label">Email:</td>
                        <td class="form-value"><?php echo $request['requester_email']; ?></td>
                    </tr>
                    <tr>
                        <td class="form-label">No. Tel:</td>
                        <td class="form-value"><?php echo $request['requester_phone']; ?></td>
                    </tr>
                    <tr>
                        <td class="form-label">Department/Section:</td>
                        <td class="form-value"><?php echo $request['department'] ?: 'N/A'; ?></td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" class="form-section-header">Request Details</td>
                    </tr>
                    <tr>
                        <td class="form-label">Category of Use:</td>
                        <td class="form-value">
                            <div class="category-options">
                                <div class="category-option">
                                    <span class="category-checkbox <?php echo ($request['category'] == 'IT Hardware') ? 'checked' : ''; ?>"></span>
                                    IT Hardware (PC, Printer, etc)
                                </div>
                                <div class="category-option">
                                    <span class="category-checkbox <?php echo ($request['category'] == 'Network / Internet / Security') ? 'checked' : ''; ?>"></span>
                                    Network / Internet / Security
                                </div>
                                <div class="category-option">
                                    <span class="category-checkbox <?php echo ($request['category'] == 'Software / Application') ? 'checked' : ''; ?>"></span>
                                    Software / Application
                                </div>
                                <div class="category-option">
                                    <span class="category-checkbox <?php echo ($request['category'] == 'Other') ? 'checked' : ''; ?>"></span>
                                    Others
                                </div>
                            </div>
                            
                            <?php if ($request['category'] == 'IT Hardware' && (!empty($hardware_details) || !empty($device_name))): ?>
                                <div class="hardware-details">
                                    <?php if (!empty($hardware_details)): ?>
                                    <div class="hardware-details-item">
                                        <div class="hardware-details-label">Hardware Type:</div>
                                        <div class="hardware-details-value"><?php echo $hardware_details; ?></div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($device_name)): ?>
                                    <div class="hardware-details-item">
                                        <div class="hardware-details-label">Device Name:</div>
                                        <div class="hardware-details-value"><?php echo $device_name; ?></div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($request['category'] == 'Other' && !empty($request['other_details'])): ?>
                                <div style="margin-top: 0.75rem;">
                                    <strong>Others Details:</strong> <?php echo $request['other_details']; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Priority Level:</td>
                        <td class="form-value">
                            <div class="priority-options">
                                <div class="priority-option <?php echo ($request['priority'] == 'LOW') ? 'selected low' : ''; ?>">
                                    LOW
                                </div>
                                <div class="priority-option <?php echo ($request['priority'] == 'MEDIUM') ? 'selected medium' : ''; ?>">
                                    MEDIUM
                                </div>
                                <div class="priority-option <?php echo ($request['priority'] == 'HIGH') ? 'selected high' : ''; ?>">
                                    HIGH
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Description of Issues:</td>
                        <td class="form-value">
                            <div class="description-text"><?php echo nl2br($request['issue_description']); ?></div>
                        </td>
                    </tr>
                    <tr>
                        <td class="form-label">Date of Request:</td>
                        <td class="form-value"><?php echo date('d-m-Y', strtotime($request['request_date'])); ?></td>
                    </tr>
                </table>
                
                <!-- Terms and Conditions Section -->
                <div class="terms-container">
                    <div class="terms-title">
                        <i class="fas fa-exclamation-triangle"></i> Terms and Conditions
                    </div>
                    <div class="terms-content">
                        <p><strong>PLEASE READ CAREFULLY:</strong> By submitting this maintenance request, the client acknowledges and agrees to the following terms and conditions:</p>
                        
                        <?php
                        // Format company name for display
                        $companyDisplay = $request['company'] == 'kyrol' ? 'Kyrol Security Labs' : 'Kaysix Sdn Bhd';
                        ?>
                        
                        <p>1. <strong>Limited Liability:</strong> <?php echo $companyDisplay; ?> cannot take full responsibility for any device submitted for maintenance or repair. We will exercise reasonable care but are not liable for any data loss, hardware damage, or other issues that may arise during the maintenance process.</p>
                        
                        <p>2. <strong>Data Backup:</strong> It is the client's responsibility to back up all data before submitting any device for maintenance. <?php echo $companyDisplay; ?> is not responsible for any data loss that may occur during the maintenance or repair process.</p>
                        
                        <p>3. <strong>Pre-existing Conditions:</strong> <?php echo $companyDisplay; ?> is not liable for any pre-existing hardware or software issues, damage, or defects that are discovered during the maintenance process.</p>
                        
                        <p>4. <strong>Service Limitations:</strong> <?php echo $companyDisplay; ?> reserves the right to refuse service for devices that are deemed beyond repair, have been tampered with, or present a safety hazard.</p>
                        
                        <p>5. <strong>Agreement:</strong> By proceeding with this maintenance request, the client acknowledges that they have read, understood, and agreed to these terms and conditions.</p>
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
    </script>
</body>
</html>
