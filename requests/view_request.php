<?php
session_start();

// If not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Include database connection
include '../config/db.php';

// Get user email
$user_email = isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : '';
$user_query = mysqli_query($conn, "SELECT role FROM users WHERE email='$user_email'");
$user = mysqli_fetch_assoc($user_query);
$user_role = isset($user['role']) ? $user['role'] : '';

// Process delete request
$success_message = "";
$error_message = "";

if (isset($_POST['delete_request'])) {
    $request_id = mysqli_real_escape_string($conn, $_POST['request_id']);
    $request_type = mysqli_real_escape_string($conn, $_POST['request_type']);
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        if ($request_type == 'maintenance') {
            // Delete maintenance request
            $delete_query = "DELETE FROM requests WHERE id = $request_id";
        } else {
            // Delete CSR request
            $delete_query = "DELETE FROM csr_requests WHERE id = $request_id";
        }
        
        if (mysqli_query($conn, $delete_query)) {
            // Commit transaction
            mysqli_commit($conn);
            $success_message = "Request deleted successfully";
        } else {
            throw new Exception("Error deleting request: " . mysqli_error($conn));
        }
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($conn);
        $error_message = $e->getMessage();
    }
}

// Fetch clients for filter
$clients_query = mysqli_query($conn, "SELECT id, client_name FROM clients ORDER BY client_name ASC");

// Fetch categories for filter
$categories_query = mysqli_query($conn, "SELECT DISTINCT category FROM requests ORDER BY category ASC");

// Initialize filters
$where_conditions = [];
$client_filter = isset($_GET['client_id']) ? $_GET['client_id'] : '';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
$priority_filter = isset($_GET['priority']) ? $_GET['priority'] : '';
$request_type = isset($_GET['request_type']) ? $_GET['request_type'] : '';
$company_filter = isset($_GET['company']) ? $_GET['company'] : '';

// Build where clause based on filters
if (!empty($client_filter)) {
    $where_conditions[] = "client_id = " . mysqli_real_escape_string($conn, $client_filter);
}

if (!empty($company_filter)) {
    if ($company_filter == 'KYROL') {
        $where_conditions[] = "company = 'KYROL Security Labs (KSL)'";
    } else if ($company_filter == 'Kaysix') {
        $where_conditions[] = "company = 'Kaysix Sdn Bhd'";
    }
}

// Get all requests with filters
if ($request_type == 'maintenance') {
    // Only maintenance requests
    if (!empty($start_date)) {
        $where_conditions[] = "r.request_date >= '" . mysqli_real_escape_string($conn, $start_date) . "'";
    }
    if (!empty($end_date)) {
        $where_conditions[] = "r.request_date <= '" . mysqli_real_escape_string($conn, $end_date) . "'";
    }
    if (!empty($priority_filter)) {
        $where_conditions[] = "r.priority = '" . mysqli_real_escape_string($conn, $priority_filter) . "'";
    }
    
    // Combine where conditions
    $where_clause = '';
    if (!empty($where_conditions)) {
        $where_clause = " WHERE " . implode(" AND ", $where_conditions);
    }
    
    $query = "SELECT r.*, IFNULL(c.client_name, 'Client has been deleted') as client_name, 'maintenance' as request_type, r.company 
          FROM requests r 
          LEFT JOIN clients c ON r.client_id = c.id 
          $where_clause
          ORDER BY r.request_date DESC";
} elseif ($request_type == 'csr') {
    // Only CSR requests
    if (!empty($start_date)) {
        $where_conditions[] = "cs.date >= '" . mysqli_real_escape_string($conn, $start_date) . "'";
    }
    if (!empty($end_date)) {
        $where_conditions[] = "cs.date <= '" . mysqli_real_escape_string($conn, $end_date) . "'";
    }
    
    // Combine where conditions
    $where_clause = '';
    if (!empty($where_conditions)) {
        $where_clause = " WHERE " . implode(" AND ", $where_conditions);
    }
    
    $query = "SELECT cs.*, IFNULL(c.client_name, 'Client has been deleted') as client_name, 'csr' as request_type, cs.company 
          FROM csr_requests cs 
          LEFT JOIN clients c ON cs.client_id = c.id 
          $where_clause
          ORDER BY cs.date DESC";
} else {
    // Both types of requests
    // Combine where conditions for maintenance requests
    $maintenance_where_clause = '';
    $maintenance_conditions = $where_conditions;
    
    if (!empty($start_date)) {
        $maintenance_conditions[] = "r.request_date >= '" . mysqli_real_escape_string($conn, $start_date) . "'";
    }
    if (!empty($end_date)) {
        $maintenance_conditions[] = "r.request_date <= '" . mysqli_real_escape_string($conn, $end_date) . "'";
    }
    if (!empty($priority_filter)) {
        $maintenance_conditions[] = "r.priority = '" . mysqli_real_escape_string($conn, $priority_filter) . "'";
    }
    
    if (!empty($maintenance_conditions)) {
        $maintenance_where_clause = " WHERE " . implode(" AND ", $maintenance_conditions);
    }
    
    // Combine where conditions for CSR requests
    $csr_where_clause = '';
    $csr_conditions = $where_conditions;
    
    if (!empty($start_date)) {
        $csr_conditions[] = "cs.date >= '" . mysqli_real_escape_string($conn, $start_date) . "'";
    }
    if (!empty($end_date)) {
        $csr_conditions[] = "cs.date <= '" . mysqli_real_escape_string($conn, $end_date) . "'";
    }
    
    if (!empty($csr_conditions)) {
        $csr_where_clause = " WHERE " . implode(" AND ", $csr_conditions);
    }
    
    $query = "(SELECT r.id, r.ticket_id as request_id, IFNULL(c.client_name, 'Client has been deleted') as client_name, r.requester_name as name, 
            r.category, r.priority, r.request_date as date, 'maintenance' as request_type, r.company 
           FROM requests r 
           LEFT JOIN clients c ON r.client_id = c.id 
           $maintenance_where_clause)
          UNION ALL
          (SELECT cs.id, cs.csr_no as request_id, IFNULL(c.client_name, 'Client has been deleted') as client_name, cs.name, 
            'CSR' as category, '' as priority, cs.date, 'csr' as request_type, cs.company 
           FROM csr_requests cs 
           LEFT JOIN clients c ON cs.client_id = c.id 
           $csr_where_clause)
          ORDER BY date DESC";
}

$requests_result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Requests</title>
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
            --warning-hover: #d97706;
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
        
        .header-actions {
            display: flex;
            gap: 1rem;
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
            flex-wrap: wrap;
            gap: 1rem;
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
        
        .filters-container {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .filters-header {
            padding: 1rem 1.5rem;
            background-color: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .filters-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-900);
            display: flex;
            align-items: center;
        }
        
        .filters-title i {
            margin-right: 0.5rem;
            color: var(--primary);
        }
        
        .filters-body {
            padding: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        
        .filter-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--gray-700);
            font-size: 0.875rem;
        }
        
        .filter-select {
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            transition: all 0.2s;
            background-color: white;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 0.75rem;
        }
        
        .filter-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .filter-actions {
            display: flex;
            align-items: flex-end;
            gap: 0.5rem;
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
        
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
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
        
        .badge-pending {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }
        
        .badge-in-progress {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .badge-completed {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .badge-primary {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--primary);
        }
        
        .badge-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .btn {
            display: inline-block;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            user-select: none;
            border: 1px solid transparent;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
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
        
        .btn-success {
            color: white;
            background-color: var(--success);
            border-color: var(--success);
        }
        
        .btn-success:hover {
            background-color: var(--success-hover);
            border-color: var(--success-hover);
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
            background-color: var(--danger-hover);
            border-color: var(--danger-hover);
        }
        
        .btn-warning {
            color: white;
            background-color: var(--warning);
            border-color: var(--warning);
        }
        
        .btn-warning:hover {
            background-color: var(--warning-hover);
            border-color: var(--warning-hover);
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-icon i {
            margin-right: 0.5rem;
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
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
            gap: 0.25rem;
        }
        
        .pagination-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            color: var(--gray-700);
            text-decoration: none;
            border: 1px solid var(--gray-300);
            transition: all 0.2s;
        }
        
        .pagination-item:hover {
            background-color: var(--gray-50);
            border-color: var(--gray-400);
        }
        
        .pagination-item.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .pagination-item.disabled {
            color: var(--gray-400);
            pointer-events: none;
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
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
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
            max-width: 500px;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
        }

        .modal-header {
            padding: 1.25rem 1.5rem;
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
            padding: 1.5rem;
        }

        .modal-message {
            margin-bottom: 1.5rem;
            font-size: 1rem;
            color: var(--gray-700);
            line-height: 1.6;
        }

        .modal-footer {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid var(--gray-200);
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            background-color: var(--gray-50);
        }
        
        .alert {
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 0.375rem;
            border-left: 4px solid transparent;
        }
        
        .alert-success {
            background-color: rgba(16, 185, 129, 0.1);
            border-color: var(--success);
            color: #065f46;
        }
        
        .alert-danger {
            background-color: rgba(239, 68, 68, 0.1);
            border-color: var(--danger);
            color: #b91c1c;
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
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .filters-body {
                flex-direction: column;
            }
            
            .filter-group {
                width: 100%;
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
            
            .action-buttons {
                flex-direction: column;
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
                    <h1>View Requests</h1>
                    <div class="page-subtitle">View and manage all maintenance requests and CSR forms</div>
                </div>
                <div class="header-actions">
                    <a href="request_options.php" class="btn btn-primary btn-icon">
                        <i class="fas fa-plus"></i> New Request
                    </a>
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
            
            <form method="GET" action="" class="filters-container">
                <div class="filters-header">
                    <div class="filters-title">
                        <i class="fas fa-filter"></i> Filter Requests
                    </div>
                </div>
                <div class="filters-body">
                    <div class="filter-group">
                        <label for="request_type" class="filter-label">Request Type</label>
                        <select name="request_type" id="request_type" class="filter-select">
                            <option value="">All Types</option>
                            <option value="maintenance" <?php echo ($request_type == 'maintenance') ? 'selected' : ''; ?>>Maintenance Request</option>
                            <option value="csr" <?php echo ($request_type == 'csr') ? 'selected' : ''; ?>>Customer Service Report</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="client_id" class="filter-label">Client</label>
                        <select name="client_id" id="client_id" class="filter-select">
                            <option value="">All Clients</option>
                            <?php 
                            // Reset the pointer to the beginning
                            mysqli_data_seek($clients_query, 0);
                            while ($client = mysqli_fetch_assoc($clients_query)): 
                            ?>
                                <option value="<?php echo $client['id']; ?>" <?php echo ($client_filter == $client['id']) ? 'selected' : ''; ?>>
                                    <?php echo $client['client_name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="company" class="filter-label">Company</label>
                        <select name="company" id="company" class="filter-select">
                            <option value="">All Companies</option>
                            <option value="KYROL" <?php echo ($company_filter == 'KYROL') ? 'selected' : ''; ?>>KYROL Security Labs (KSL)</option>
                            <option value="Kaysix" <?php echo ($company_filter == 'Kaysix') ? 'selected' : ''; ?>>Kaysix Sdn Bhd</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="start_date" class="filter-label">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="filter-select" value="<?php echo $start_date; ?>">
                    </div>
                    
                    <div class="filter-group">
                        <label for="end_date" class="filter-label">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="filter-select" value="<?php echo $end_date; ?>">
                    </div>
                    
                    <div class="filter-group maintenance-filter" <?php echo ($request_type == 'csr') ? 'style="display: none;"' : ''; ?>>
                        <label for="priority" class="filter-label">Priority</label>
                        <select name="priority" id="priority" class="filter-select">
                            <option value="">All Priorities</option>
                            <option value="LOW" <?php echo ($priority_filter == 'LOW') ? 'selected' : ''; ?>>Low</option>
                            <option value="MEDIUM" <?php echo ($priority_filter == 'MEDIUM') ? 'selected' : ''; ?>>Medium</option>
                            <option value="HIGH" <?php echo ($priority_filter == 'HIGH') ? 'selected' : ''; ?>>High</option>
                        </select>
                    </div>
                    
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-search"></i> Apply Filters
                        </button>
                        <a href="view_request.php" class="btn btn-secondary btn-sm">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
            
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-clipboard-list"></i> Request List
                    </h2>
                    <div class="card-actions">
                        <span class="text-sm text-gray-500">
                            <?php echo mysqli_num_rows($requests_result); ?> requests found
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <?php if (mysqli_num_rows($requests_result) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Request ID</th>
                                        <th>Type</th>
                                        <th>Client</th>
                                        <th>Company</th>
                                        <th>Requester/Name</th>
                                        <th>Category</th>
                                        <th>Priority</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($request = mysqli_fetch_assoc($requests_result)): ?>
                                        <tr>
                                            <td>
                                                <?php 
                                                    if ($request['request_type'] == 'maintenance') {
                                                        echo isset($request['ticket_id']) ? $request['ticket_id'] : $request['request_id'];
                                                    } else {
                                                        echo isset($request['csr_no']) ? $request['csr_no'] : $request['request_id'];
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <?php if ($request['request_type'] == 'maintenance'): ?>
                                                    <span class="badge badge-primary">Maintenance</span>
                                                <?php else: ?>
                                                    <span class="badge badge-success">CSR</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($request['client_name'] === 'Client has been deleted'): ?>
                                                    <span style="color: #ef4444; font-style: italic;"><?php echo $request['client_name']; ?></span>
                                                <?php else: ?>
                                                    <?php echo $request['client_name']; ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo $request['company']; ?></td>
                                            <td>
                                                <?php 
                                                    if ($request['request_type'] == 'maintenance') {
                                                        echo isset($request['requester_name']) ? $request['requester_name'] : $request['name'];
                                                    } else {
                                                        echo isset($request['name']) ? $request['name'] : '';
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    if ($request['request_type'] == 'maintenance') {
                                                        echo isset($request['category']) ? $request['category'] : '';
                                                        if (isset($request['category']) && $request['category'] == 'Other' && !empty($request['other_details'])) {
                                                            echo " - " . $request['other_details'];
                                                        }
                                                    } else {
                                                        echo 'CSR';
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <?php if ($request['request_type'] == 'maintenance' && !empty($request['priority'])): ?>
                                                    <span class="badge badge-<?php echo strtolower($request['priority']); ?>">
                                                        <?php echo $request['priority']; ?>
                                                    </span>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    if ($request['request_type'] == 'maintenance') {
                                                        echo date('d M Y', strtotime(isset($request['request_date']) ? $request['request_date'] : $request['date']));
                                                    } else {
                                                        echo date('d M Y', strtotime($request['date']));
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <?php if ($request['request_type'] == 'maintenance'): ?>
                                                        <a href="view_request_details.php?id=<?php echo $request['id']; ?>" class="btn btn-primary btn-sm">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                        <a href="edit_request.php?id=<?php echo $request['id']; ?>" class="btn btn-warning btn-sm">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="view_csr_details.php?id=<?php echo $request['id']; ?>" class="btn btn-primary btn-sm">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                        <a href="edit_csr.php?id=<?php echo $request['id']; ?>" class="btn btn-warning btn-sm">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                    <?php endif; ?>
                                                    <button type="button" class="btn btn-danger btn-sm" 
                                                            onclick="confirmDelete(<?php echo $request['id']; ?>, '<?php echo $request['request_type']; ?>')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-clipboard-list"></i>
                                <h3 class="empty-state-title">No Requests Found</h3>
                                <p>No requests match your current filters.</p>
                                <?php if (!empty($where_conditions) || !empty($request_type)): ?>
                                    <a href="view_request.php" class="btn btn-primary btn-sm" style="margin-top: 1rem;">
                                        <i class="fas fa-times"></i> Clear Filters
                                    </a>
                                <?php else: ?>
                                    <a href="request_options.php" class="btn btn-primary btn-sm" style="margin-top: 1rem;">
                                        <i class="fas fa-plus"></i> Submit New Request
                                    </a>
                                <?php endif; ?>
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
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Confirm Delete
                </h3>
                <button type="button" class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-message">
                    Are you sure you want to delete this request? This action cannot be undone.
                </div>
                <form method="POST" action="" id="deleteForm">
                    <input type="hidden" name="request_id" id="request_id_to_delete">
                    <input type="hidden" name="request_type" id="request_type_to_delete">
                    <input type="hidden" name="delete_request" value="1">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="submitDelete()">Delete</button>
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
        
        // Toggle maintenance-specific filters based on request type
        const requestTypeSelect = document.getElementById('request_type');
        const maintenanceFilters = document.querySelectorAll('.maintenance-filter');

        requestTypeSelect.addEventListener('change', function() {
            if (this.value === 'csr') {
                maintenanceFilters.forEach(filter => {
                    filter.style.display = 'none';
                });
            } else {
                maintenanceFilters.forEach(filter => {
                    filter.style.display = 'block';
                });
            }
        });
        
        // Responsive sidebar
        function adjustSidebar() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        }
        
        window.addEventListener('resize', adjustSidebar);
        
        // Delete confirmation modal
        function confirmDelete(id, type) {
            document.getElementById('request_id_to_delete').value = id;
            document.getElementById('request_type_to_delete').value = type;
            document.getElementById('deleteModal').classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('deleteModal').classList.remove('active');
        }
        
        function submitDelete() {
            document.getElementById('deleteForm').submit();
        }
    </script>
</body>
</html>