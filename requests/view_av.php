<?php
include '../config/db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) && (!isset($_SESSION['user']) || !isset($_SESSION['user']['id']))) {
    header("Location: ../auth/login.php");
    exit();
}

$current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : $_SESSION['user']['id'];
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

$message = '';
$error = '';

// Check if we are viewing a specific license details
$view_single = false;
$license = null;

if (isset($_GET['id'])) {
    $license_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch license and client details
    $query = "SELECT l.*, ll.reference_no, ll.letter_date, cl.client_name, cl.pic_name, 
                     cl.email as client_email, cl.telephone as client_telephone, 
                     cl.address as client_address, cl.city as client_city, 
                     cl.postcode as client_postcode, cl.state as client_state
              FROM licenses l
              JOIN clients cl ON l.client_id = cl.id
              LEFT JOIN license_letters ll ON l.id = ll.license_id
              WHERE l.id = $license_id";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $license = mysqli_fetch_assoc($result);
        $view_single = true;

        // Determine recipient address details
        $address = !empty($license['client_address']) ? $license['client_address'] : '';
        $city = !empty($license['client_city']) ? $license['client_city'] : '';
        $postcode = !empty($license['client_postcode']) ? $license['client_postcode'] : '';
        $state = !empty($license['client_state']) ? $license['client_state'] : '';
    } else {
        $error = "License not found.";
    }
}

// If not viewing single, fetch all licenses
if (!$view_single) {
    // Basic search filter
    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
    $status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

    $where_clauses = [];
    if (!empty($search)) {
        $where_clauses[] = "(cl.client_name LIKE '%$search%' OR l.product_name LIKE '%$search%' OR l.userid LIKE '%$search%' OR ll.reference_no LIKE '%$search%')";
    }
    if (!empty($status_filter)) {
        $where_clauses[] = "l.status = '$status_filter'";
    }

    $where_sql = "";
    if (count($where_clauses) > 0) {
        $where_sql = "WHERE " . implode(" AND ", $where_clauses);
    }

    $list_query = "SELECT l.*, ll.reference_no, cl.client_name 
                   FROM licenses l
                   JOIN clients cl ON l.client_id = cl.id
                   LEFT JOIN license_letters ll ON l.id = ll.license_id
                   $where_sql
                   ORDER BY l.issued_date DESC";

    $list_result = mysqli_query($conn, $list_query);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $view_single ? "License Confirmation - " . $license['reference_no'] : "AV Licenses List"; ?>
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a56db;
            --primary-hover: #1e429f;
            --primary-light: #e1effe;
            --danger-hover: #b02a37;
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

            /* License PDF Colors */
            --csr-primary: #1a56db;
            --csr-header-bg: #000000;
            --csr-section-bg: #1e3a8a;
            --csr-section-border: #94a3b8;
            --csr-table-header: #f1f5f9;
            --csr-table-border: #cbd5e1;
            --csr-highlight: #eff6ff;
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

        .nav-link:hover,
        .nav-link.active {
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

        .card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            background-color: var(--gray-50);
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-900);
        }

        .card-body {
            padding: 1.5rem;
        }

        /* List view table styles */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .table th,
        .table td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--gray-200);
            font-size: 0.875rem;
        }

        .table th {
            background-color: var(--gray-50);
            font-weight: 600;
            color: var(--gray-700);
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 9999px;
            text-transform: capitalize;
        }

        .badge-activated {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-deactivated {
            background-color: #f3f4f6;
            color: #374151;
        }

        .badge-expired {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            border: 1px solid transparent;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            border-radius: 0.375rem;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
            gap: 0.5rem;
        }

        .btn-primary {
            color: white;
            background-color: var(--primary);
            border-color: var(--primary);
        }

         .btn-danger {
            color: white;
            background-color: var(--danger);
            border-color: var(--danger);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .btn-danger:hover {
            background-color: var(--danger-hover);
            border-color: var(--danger-hover);
        }

        .btn-secondary {
            color: var(--gray-700);
            background-color: white;
            border-color: var(--gray-300);
        }

        .btn-secondary:hover {
            background-color: var(--gray-50);
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        .alert {
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
        }

        .alert-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .filters-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-input {
            padding: 0.5rem;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            font-size: 0.875rem;
            min-width: 200px;
        }

        /* PDF layout styles for single license */
        .license-pdf {
            width: 100%;
            max-width: 730px;
            border: none;
            box-shadow: none;
            padding: 24px;
            margin: 0 auto;
            page-break-inside: avoid;
        }

        .license-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
            border-bottom: 2px solid var(--csr-header-bg);
            padding-bottom: 12px;
        }

        .license-logo {
            height: 50px;
        }

        .license-meta {
            text-align: right;
            font-size: 12px;
            line-height: 1.3;
        }

        .license-meta-row {
            margin-bottom: 4px;
        }

        .license-meta-label {
            font-weight: bold;
            color: var(--csr-header-bg);
        }

        .recipient-info {
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.4;
        }

        .recipient-title {
            font-weight: bold;
            color: var(--csr-header-bg);
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .letter-subject {
            font-size: 13px;
            font-weight: bold;
            color: var(--csr-header-bg);
            margin-bottom: 15px;
            padding-bottom: 6px;
            text-transform: uppercase;
            border-bottom: 1px solid var(--csr-table-border);
        }

        .letter-body {
            font-size: 13px;
            margin-bottom: 15px;
            line-height: 1.45;
        }

        .license-details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            page-break-inside: avoid;
        }

        .license-details-table th,
        .license-details-table td {
            border: 1px solid var(--csr-table-border);
            padding: 8px 10px;
            font-size: 13px;
        }

        .license-details-table th {
            background: var(--csr-table-header);
            font-weight: bold;
            text-align: left;
            color: var(--csr-header-bg);
            width: 30%;
        }

        .license-details-table td {
            background-color: #fff;
        }

        .license-details-table td.highlighted {
            font-family: Consolas, "Courier New", monospace;
            font-size: 13px;
            font-weight: bold;
            background: var(--csr-highlight);
            letter-spacing: .3px;
        }

        .signature-block {
            margin-top: 8px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
            break-inside: avoid;
            page-break-before: auto;
            page-break-after: avoid;
        }

        .sign-off {
            width: 42%;
            font-size: 12px;
            line-height: 1.3;
        }

        .sign-line {
            border-bottom: 1px solid #333;
            margin-top: 60px;
            margin-bottom: 8px;
        }

        .sign-line img {
            max-width: 80px;
            height: auto;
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

            .logo span,
            .nav-link span,
            .nav-section {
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

            .logo span,
            .nav-link span,
            .nav-section {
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
            @page {
                size: A4 portrait;
                margin: 20mm 18mm 20mm 18mm;
            }

            body {
                background-color: white !important;
                color: black !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .sidebar,
            .header,
            .back-link,
            .form-actions,
            .mobile-toggle,
            .overlay,
            .filters-container,
            .card,
            h1,
            .page-subtitle {
                display: none !important;
            }

            .main-content {
                margin: 0 !important;
                padding: 0 !important;
            }

            .license-pdf {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard">
        <!-- Sidebar -->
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
                        <a href="view_request.php" class="nav-link">
                            <i class="fas fa-clipboard-list"></i>
                            <span>View Requests</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="view_av.php" class="nav-link active">
                            <i class="fas fa-certificate"></i>
                            <span>AV Licenses</span>
                        </a>
                    </li>
                </ul>

                <?php if ($user_role == 'admin' || (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] == 'admin')): ?>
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

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="page-title">
                    <button class="mobile-toggle" id="mobile-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><?php echo $view_single ? "AV License Details" : "Antivirus Licenses"; ?></h1>
                    <div class="page-subtitle">
                        <?php echo $view_single ? "View and print license confirmation letter" : "Manage and track issued antivirus licenses"; ?>
                    </div>
                </div>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($view_single && $license): ?>
                <!-- DETAILED LICENSE VIEW (PRINTABLE CONFIRMATION LETTER) -->
                <div style="margin-bottom: 1.5rem; display: flex; gap: 1rem;" class="form-actions">
                    <a href="view_av.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Print License Letter
                    </button>
                </div>

                <!-- Licenses PDF View -->
                <div class="license-pdf">
                    <!-- Letter Header -->
                    <div class="license-header">
                        <?php
                        $logoFile = (strpos(strtolower($license['product_name']), 'kaysix') !== false) ? 'kaysix-logo.png' : 'logo.png';
                        $logoPath = "../assets/" . $logoFile;
                        // Fallback check
                        if (!file_exists($logoPath)) {
                            $logoPath = "../assets/logo.png";
                        }
                        ?>
                        <img src="<?php echo $logoPath; ?>" alt="Company Logo" class="license-logo">
                        <div class="license-meta">
                            <div class="license-meta-row">
                                <span class="license-meta-label">Ref No:</span>
                                <?php echo htmlspecialchars($license['reference_no']); ?>
                            </div>
                            <div class="license-meta-row">
                                <span class="license-meta-label">Date:</span>
                                <?php echo date('d F Y', strtotime($license['letter_date'])); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Recipient Info -->
                    <div class="recipient-info">
                        <div class="recipient-title">To:</div>
                        <strong><?php echo htmlspecialchars(strtoupper($license['client_name'])); ?></strong><br>
                        <?php echo nl2br(htmlspecialchars(strtoupper($address))); ?><br>
                        <?php echo htmlspecialchars(strtoupper($postcode)) . ' ' . htmlspecialchars(strtoupper($city)); ?><br>
                        <?php echo htmlspecialchars(strtoupper($state)); ?><br><br>
                        <?php if (!empty($license['pic_name'])): ?>
                            <strong>Attn: <?php echo htmlspecialchars($license['pic_name']); ?></strong>
                            <?php echo !empty($license['client_telephone']) ? ' (' . htmlspecialchars($license['client_telephone']) . ')' : ''; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Subject -->
                    <div class="letter-subject">
                        Subject: Confirmation of <?php echo htmlspecialchars($license['product_name']); ?> License Key & Registration Details
                    </div>

                    <!-- Body -->
                    <div class="letter-body">
                       <p style="margin-bottom: 15px;">Dear Valued Customer,</p>
                        <p style="margin-bottom: 15px;">For your information, the details regarding the license for <?php echo htmlspecialchars($license['product_name']); ?> that has been registered under your agency's name are as follows:</p>
                    </div>

                    <!-- Details Table -->
                    <table class="license-details-table">
                       
                        <tr>
                            <th>User ID / Username</th>
                            <td class="highlighted"><?php echo htmlspecialchars($license['userid']); ?></td>
                        </tr>
                        <tr>
                            <th>Password / Key</th>
                            <td class="highlighted"><?php echo htmlspecialchars($license['password']); ?></td>
                        </tr>
                        <tr>
                            <th>Maximum Client Nodes</th>
                            <td><?php echo htmlspecialchars($license['max_users']); ?> Users</td>
                        </tr>
                        <tr>
                            <th>License Status</th>
                            <td>
                                <span class="badge badge-<?php echo strtolower($license['status']); ?>">
                                    <?php echo htmlspecialchars($license['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Email</th>
                             <td><?php echo htmlspecialchars($license['client_email']); ?></td>
                        </tr>
                        <tr>
                            <th>Expiration Date</th>
                            <td><strong><?php echo date('d M Y', strtotime($license['expiry_date'])); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Validity Period</th>
                            <td><?php echo htmlspecialchars($license['validity_days']); ?> Days</td>
                        </tr>
                    </table>

                    <!-- Instructions/Sign off -->
                    <div class="letter-body">
                        <p style="margin-bottom: 6px;"><strong>Important Notice:</strong> Please ensure that these
                            credentials are kept secure and shared only with authorized personnel. If you require further
                            technical assistance, software installation files, or support requests, please contact us at
                            <b>support@kyrolsecuritylabs.com</b></p>
                        <p style="margin-bottom:0;">Thank you for your continuous support.</p>
                    </div>

                    <!-- Sign-off signatures -->
                    <div class="signature-block">
                        <div class="sign-off">
                            <p>Prepared by,</p>
                            <div class="sign-line"><img src="/assets/kyrol-sign.png" alt="Signature"
                                    style="max-width: 100px; height: auto;"></div>
                            <strong>KYROL Security Labs Sdn Bhd</strong><br>
                            <span>Chief Executive Officer</span>
                        </div>
                        <div class="sign-off">
                            <p>Acknowledged by,</p>
                            <div class="sign-line">
                                <img src="/assets/kyrol-sign.png" alt="Signature"
                                    style="max-width:100px;height:auto;visibility:hidden;">
                            </div>
                            <strong>Client Representative Sign-off</strong><br>
                            <span>Name:</span>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <!-- LIST VIEW OF ALL LICENSES -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-list"></i> Issued Licenses</h2>
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <a href="create_av.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Create License
                            </a>
                            <span class="text-sm text-gray-500">
                                <?php echo mysqli_num_rows($list_result); ?> license(s) found
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Filters -->
                        <form method="GET" class="filters-container">
                            <input type="text" name="search" placeholder="Search client, product, key..."
                                class="filter-input"
                                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            <select name="status" class="filter-input" style="min-width: 150px;">
                                <option value="">All Statuses</option>
                                <option value="Activated" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Activated') ? 'selected' : ''; ?>>Activated</option>
                                <option value="Deactivated" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Deactivated') ? 'selected' : ''; ?>>Deactivated</option>
                                <option value="Expired" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Expired') ? 'selected' : ''; ?>>Expired</option>
                            </select>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                            <a href="view_av.php" class="btn btn-secondary">Clear</a>
                        </form>

                        <!-- Licenses Table -->
                        <div class="table-container">
                            <?php if (mysqli_num_rows($list_result) > 0): ?>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Ref Number</th>
                                            <th>Client Name</th>
                                            <th>Product Name</th>
                                            <th>User ID</th>
                                            <th>Status</th>
                                            <th>Expiry Date</th>
                                            <th style="text-align: right;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($list_result)): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($row['reference_no'] ? $row['reference_no'] : 'N/A'); ?></strong>
                                                </td>
                                                <td><?php echo htmlspecialchars($row['client_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                                <td><code><?php echo htmlspecialchars($row['userid']); ?></code></td>
                                                <td>
                                                    <span class="badge badge-<?php echo strtolower($row['status']); ?>">
                                                        <?php echo htmlspecialchars($row['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('d M Y', strtotime($row['expiry_date'])); ?></td>
                                                <td style="text-align: right;">
                                                    <!-- View Button -->
                                                    <a href="view_av.php?id=<?php echo $row['id']; ?>"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="fas fa-eye"></i> View Letter
                                                    </a>

                                                    <!-- Update Button -->
                                                    <a href="edit_av.php?id=<?php echo $row['id']; ?>"
                                                        class="btn btn-secondary btn-sm">
                                                        <i class="fas fa-edit"></i> Update
                                                    </a>

                                                    <!-- Delete Button -->
                                                    <a href="delete_av.php?id=<?php echo $row['id']; ?>"
                                                        onclick="return confirm('Are you sure you want to delete this license?');"
                                                        class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <div style="text-align: center; padding: 2rem; color: var(--gray-500);">
                                    <i class="fas fa-info-circle" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                                    <p>No licenses found matching the filters.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobile-toggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        if (mobileToggle && sidebar && overlay) {
            mobileToggle.addEventListener('click', function () {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });

            overlay.addEventListener('click', function () {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
        }
    </script>
</body>

</html>