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

// get CSR details
$query = "SELECT c.*, cl.client_name, cl.address as client_address, cl.city as client_city, 
          cl.postcode as client_postcode, cl.state as client_state
          FROM csr_requests c 
          JOIN clients cl ON c.client_id = cl.id 
          WHERE c.id = $request_id";
$result = mysqli_query($conn, $query);

// check if CSR exists
if (mysqli_num_rows($result) == 0) {
    header("Location: view_request.php");
    exit();
}

$csr = mysqli_fetch_assoc($result);

// use client address details if CSR address is empty
$address = !empty($csr['address']) ? $csr['address'] : $csr['client_address'];
$city = !empty($csr['city']) ? $csr['city'] : $csr['client_city'];
$postcode = !empty($csr['postcode']) ? $csr['postcode'] : $csr['client_postcode'];
$state = !empty($csr['state']) ? $csr['state'] : $csr['client_state'];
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
}

.customer-feedback-table td {
    height: 35px;
    vertical-align: middle;
}

.customer-feedback-signature {
    height: 80px !important;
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
    .sidebar, .header, .back-link, .form-actions, .mobile-toggle, .overlay, .form-description {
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
            
            <!-- Regular View -->
            <div class="request-form">
                <!--div class="form-header">
                    <img src="../assets/logo.png" alt="Kyrol Logo" class="form-logo">
                    <div class="ticket-id">
                        <i class="fas fa-file-alt"></i> CSR No.: <!?php echo $csr['csr_no']; ?>
                    </div>
                </div-->
                
                <div class="form-title">
                    CUSTOMER SERVICE REPORT (CSR)
                </div>
                
                <div class="form-description">
                    <p>This form contains the details of the submitted customer service report.</p>
                </div>
                
                <!-- PDF View (This will be shown when printing) -->
                <div class="csr-pdf">
    <div class="csr-header">
        <img src="../assets/logo.png" alt="Kyrol Logo" class="csr-logo">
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
            <td rowspan="2" class="csr-signature-box"></td>
        </tr>
        <tr>
            <th>Designation:</th>
            <td><?php echo $csr['designation']; ?></td>
        </tr>
    </table>
    
    <div class="csr-section-title">Customer Feedback</div>
    
    <table class="csr-table customer-feedback-table">
        <tr>
            <th width="20%">Signature:</th>
            <td rowspan="5" class="customer-feedback-signature"></td>
        </tr>
        <tr>
            <th>Name:</th>
        </tr>
        <tr>
            <th>Position:</th>
        </tr>
        <tr>
            <th>Phone/Fax:</th>
        </tr>
        <tr>
            <th>Email:</th>
        </tr>
    </table>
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
