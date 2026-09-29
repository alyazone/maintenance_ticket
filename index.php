<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
}

/*Set default company if not set
if (!isset($_SESSION['selected_company'])) {
    $_SESSION['selected_company'] = 'kyrol'; // Default to Kyrol Security Labs
}

// Handle company selection change
if (isset($_POST['change_company'])) {
    $_SESSION['selected_company'] = $_POST['company'];
    // Redirect to the same page to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}*/

// Include database connection to get statistics
include 'config/db.php';

// Get user information
$user_email = $_SESSION['user']['email'];
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE email='$user_email'");
$user = mysqli_fetch_assoc($user_query);
$user_role = $_SESSION['role'];

// Get maintenance request statistics
$maintenance_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM requests");
$maintenance_requests = mysqli_fetch_assoc($maintenance_query)['count'];

// Get CSR statistics
$csr_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM csr_requests");
$csr_result = mysqli_fetch_assoc($csr_query);
$csr_requests = isset($csr_result['count']) ? $csr_result['count'] : 0;

// Calculate total requests
$total_requests = $maintenance_requests + $csr_requests;

// Get client statistics
$client_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM clients");
$total_clients = mysqli_fetch_assoc($client_query)['count'];

// Get recent requests (both maintenance and CSR)
$recent_requests_query = mysqli_query($conn, "
    (SELECT r.id, r.ticket_id as request_id, c.client_name, r.requester_name as name, 
     r.category, r.priority, r.request_date as date, 'maintenance' as request_type 
     FROM requests r 
     JOIN clients c ON r.client_id = c.id)
    UNION ALL
    (SELECT cs.id, cs.csr_no as request_id, c.client_name, cs.name, 
     'CSR' as category, '' as priority, cs.date, 'csr' as request_type 
     FROM csr_requests cs 
     JOIN clients c ON cs.client_id = c.id)
    ORDER BY date DESC LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Maintenance Request System</title>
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
        
        .company-selector {
            margin-top: 0.5rem;
        }
        
        .company-selector select {
            width: 100%;
            padding: 0.5rem;
            border-radius: 0.375rem;
            border: 1px solid var(--gray-300);
            background-color: white;
            font-size: 0.875rem;
            color: var(--gray-800);
            cursor: pointer;
        }
        
        .company-selector select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px var(--primary-light);
        }
        
        .company-selector button {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.5rem;
            border-radius: 0.375rem;
            border: none;
            background-color: var(--primary);
            color: white;
            font-size: 0.875rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .company-selector button:hover {
            background-color: var(--primary-hover);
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
        
        .user-info {
            display: flex;
            align-items: center;
            background-color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        
        .user-avatar {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            background-color: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 0.75rem;
        }
        
        .user-details {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-weight: 600;
            color: var(--gray-900);
        }
        
        .user-role {
            font-size: 0.875rem;
            color: var(--gray-500);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.5rem;
        }
        
        .stat-icon.primary {
            background-color: var(--primary-light);
            color: var(--primary);
        }
        
        .stat-icon.success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .stat-icon.warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .stat-icon.info {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }
        
        .stat-details {
            flex: 1;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            color: var(--gray-500);
            font-size: 0.875rem;
        }
        
        .quick-actions {
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            color: var(--gray-900);
            margin-bottom: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 0.5rem;
            color: var(--primary);
        }
        
        .action-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        
        .action-card {
            background-color: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .action-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .action-icon.primary {
            background-color: var(--primary-light);
            color: var(--primary);
        }
        
        .action-icon.success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .action-icon.warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .action-icon.info {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }
        
        .action-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }
        
        .action-description {
            color: var(--gray-500);
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        
        .action-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
        }
        
        .action-link i {
            margin-left: 0.25rem;
            font-size: 0.75rem;
        }
        
        .action-link:hover {
            text-decoration: underline;
        }
        
        .recent-requests {
            margin-bottom: 2rem;
        }
        
        .table-container {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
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
        
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .badge-low {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .badge-medium {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .badge-high {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }
        
        .badge-maintenance {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--primary);
        }
        
        .badge-csr {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .view-all {
            display: block;
            text-align: center;
            padding: 0.75rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            border-top: 1px solid var(--gray-200);
        }
        
        .view-all:hover {
            background-color: var(--gray-50);
        }
        
        .footer {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid var(--gray-200);
            color: var(--gray-500);
            font-size: 0.875rem;
            text-align: center;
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
        
        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
                padding: 1rem 0.5rem;
            }
            
            .sidebar-header {
                justify-content: center;
                padding-bottom: 0.5rem;
            }
            
            .logo span, .nav-link span, .nav-section, .company-selector {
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
            
            .logo span, .nav-link span, .nav-section, .company-selector {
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
            
            .stats-container, .action-cards {
                grid-template-columns: 1fr;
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
            </div>
            
            <div class="nav-menu">
                <div class="nav-section">Main</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="requests/request_options.php" class="nav-link">
                            <i class="fas fa-plus-circle"></i>
                            <span>New Request</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="requests/view_request.php" class="nav-link">
                            <i class="fas fa-clipboard-list"></i>
                            <span>View Requests</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="requests/view_av.php" class="nav-link">
                           <i class="fas fa-certificate"></i>
                            <span>Create AV Licenses</span>
                        </a>
                    </li>
                </ul>

                <?php if ($_SESSION['role'] == 'admin'): ?>
                <div class="nav-section">Management</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="client/manage_client.php" class="nav-link">
                            <i class="fas fa-users"></i>
                            <span>Manage Clients</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="admin/manage_users.php" class="nav-link">
                            <i class="fas fa-user-cog"></i>
                            <span>Manage Users</span>
                        </a>
                    </li>
                </ul>
                <?php endif; ?>
                
                <div class="nav-section">Account</div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="auth/logout.php" class="nav-link">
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
                    <h1>Dashboard</h1>
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo $_SESSION['name']; ?></div>
                        <div class="user-role"><?php echo ucfirst($_SESSION['role']); ?></div>
                    </div>
                </div>
            </div>
            
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-value"><?php echo $total_requests; ?></div>
                        <div class="stat-label">Total Requests</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-value"><?php echo $maintenance_requests; ?></div>
                        <div class="stat-label">Maintenance Requests</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-value"><?php echo $csr_requests; ?></div>
                        <div class="stat-label">CSR Forms</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon info">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-details">
                        <div class="stat-value"><?php echo $total_clients; ?></div>
                        <div class="stat-label">Total Clients</div>
                    </div>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2 class="section-title">
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </h2>
                <div class="action-cards">
                    <div class="action-card">
                        <div class="action-icon primary">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h3 class="action-title">Submit Maintenance Request</h3>
                        <p class="action-description">Create a new maintenance or repair request for IT hardware, network, or software issues.</p>
                        <a href="requests/add_request.php" class="action-link">
                            Submit Maintenance Request <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon success">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 class="action-title">Create CSR Form</h3>
                        <p class="action-description">Submit a Customer Service Report (CSR) to document services provided to clients.</p>
                        <a href="requests/add_csr.php" class="action-link">
                            Create CSR <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon info">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="action-title">View All Requests</h3>
                        <p class="action-description">View and manage all maintenance requests and CSR forms.</p>
                        <a href="requests/view_request.php" class="action-link">
                            View Requests <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon warning">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="action-title">Manage Clients</h3>
                        <p class="action-description">Add, edit, or delete client information.</p>
                        <a href="client/manage_client.php" class="action-link">
                            Manage Clients <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="action-card">
                        <div class="action-icon warning">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <h3 class="action-title">Generate AV Licenses</h3>
                        <p class="action-description">Create and manage AV licenses for clients.</p>
                        <a href="requests/create_av_license.php" class="action-link">
                            Generate AV Licenses <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="recent-requests">
                <h2 class="section-title">
                    <i class="fas fa-history"></i>
                    Recent Requests
                </h2>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Type</th>
                                <th>Client</th>
                                <th>Requester/Name</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recent_requests_query) > 0): ?>
                                <?php while ($request = mysqli_fetch_assoc($recent_requests_query)): ?>
                                    <tr>
                                        <td><?php echo $request['request_id']; ?></td>
                                        <td>
                                            <?php if ($request['request_type'] == 'maintenance'): ?>
                                                <span class="badge badge-maintenance">Maintenance</span>
                                            <?php else: ?>
                                                <span class="badge badge-csr">CSR</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $request['client_name']; ?></td>
                                        <td><?php echo $request['name']; ?></td>
                                        <td><?php echo $request['category']; ?></td>
                                        <td>
                                            <?php if ($request['request_type'] == 'maintenance' && !empty($request['priority'])): ?>
                                                <span class="badge badge-<?php echo strtolower($request['priority']); ?>">
                                                    <?php echo $request['priority']; ?>
                                                </span>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($request['date'])); ?></td>
                                        <td>
                                            <?php if ($request['request_type'] == 'maintenance'): ?>
                                                <a href="requests/view_request_details.php?id=<?php echo $request['id']; ?>" class="action-link">
                                                    View
                                                </a>
                                            <?php else: ?>
                                                <a href="requests/view_csr_details.php?id=<?php echo $request['id']; ?>" class="action-link">
                                                    View
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center;">No requests found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <a href="requests/view_request.php" class="view-all">View All Requests</a>
                </div>
            </div>
            
            <div class="footer">
                <p>&copy; <?php echo date('Y'); ?> KYROL Maintenance Request System. All rights reserved.</p>
            </div>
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
        
        // Company selector auto-submit
        const companySelect = document.getElementById('company-select');
        companySelect.addEventListener('change', function() {
            this.form.submit();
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
