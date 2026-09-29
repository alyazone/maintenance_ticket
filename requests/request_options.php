<?php
session_start();

// If not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Request Options</title>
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
        
        .options-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .option-card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .option-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .option-header {
            background-color: var(--primary);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        
        .option-header.maintenance {
            background-color: var(--primary);
        }
        
        .option-header.csr {
            background-color: var(--success);
        }
        
        .option-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .option-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .option-body {
            padding: 1.5rem;
        }
        
        .option-description {
            color: var(--gray-600);
            margin-bottom: 1.5rem;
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
            width: 100%;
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
            
            .options-container {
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
                    <h1>New Request</h1>
                    <div class="page-subtitle">Choose the type of request you want to submit</div>
                </div>
            </div>
            
            <div class="options-container">
                <div class="option-card">
                    <div class="option-header maintenance">
                        <div class="option-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h2 class="option-title">Maintenance Request</h2>
                    </div>
                    <div class="option-body">
                        <p class="option-description">
                            Submit a maintenance or repair request for IT hardware, network, software, or other issues. This is used for reporting technical problems that need to be fixed.
                        </p>
                        <a href="add_request.php" class="btn btn-primary">
                            Create Maintenance Request (CMR)
                        </a>
                    </div>
                </div>
                
                <div class="option-card">
                    <div class="option-header csr">
                        <div class="option-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h2 class="option-title">Customer Service Report</h2>
                    </div>
                    <div class="option-body">
                        <p class="option-description">
                            Submit a Customer Service Report (CSR) to document services provided to clients. This is used for recording completed service activities and client feedback.
                        </p>
                        <a href="add_csr.php" class="btn btn-success">
                            Create Customer Service Report (CSR)
                        </a>
                    </div>
                </div>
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
