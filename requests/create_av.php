<?php
include '../config/db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// Get active clients for dropdown
$clients_query = mysqli_query($conn, "SELECT * FROM clients WHERE is_deleted = 0 OR is_deleted IS NULL ORDER BY client_name ASC");
$clients_data = [];
while ($client = mysqli_fetch_assoc($clients_query)) {
    $clients_data[$client['id']] = $client;
}

$message = '';
$error = '';

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $userid = mysqli_real_escape_string($conn, $_POST['userid']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $validity_days = intval($_POST['validity_days']);
    $max_users = intval($_POST['max_users']);
    $issued_date = mysqli_real_escape_string($conn, $_POST['issued_date']);
    $letter_date = mysqli_real_escape_string($conn, $_POST['letter_date']);

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Generate automatic running reference number
        $year = date('Y', strtotime($letter_date));
        $prefix = ($company == 'kaysix') ? 'K6X' : 'KSL';
        $ref_search = "$prefix/$year/KLI/%";
        
        $starting_number = ($prefix == 'KSL') ? 26 : 1;
        
        $ref_query = mysqli_query($conn, "SELECT reference_no FROM license_letters 
                                         WHERE reference_no LIKE '$ref_search'");
                                         
        $max_number = $starting_number - 1;
        while ($ref_row = mysqli_fetch_assoc($ref_query)) {
            $parts = explode('/', $ref_row['reference_no']);
            if (count($parts) == 4) {
                $num = intval($parts[3]);
                if ($num > $max_number) {
                    $max_number = $num;
                }
            }
        }
        
        $next_number = $max_number + 1;
        $formatted_number = str_pad($next_number, 5, '0', STR_PAD_LEFT);
        $reference_no = "$prefix/$year/KLI/$formatted_number";

        // Insert into licenses table
        $license_query = "INSERT INTO licenses (client_id, product_name, userid, password, status, validity_days, max_users, issued_date) 
                          VALUES ($client_id, '$product_name', '$userid', '$password', '$status', $validity_days, $max_users, '$issued_date')";
                          
        if (!mysqli_query($conn, $license_query)) {
            throw new Exception("Error creating license: " . mysqli_error($conn));
        }

        $license_id = mysqli_insert_id($conn);

        // Insert into license_letters table
        $letter_query = "INSERT INTO license_letters (license_id, reference_no, letter_date) 
                         VALUES ($license_id, '$reference_no', '$letter_date')";
                         
        if (!mysqli_query($conn, $letter_query)) {
            throw new Exception("Error creating license letter: " . mysqli_error($conn));
        }

        mysqli_commit($conn);
        header("Location: view_av.php?id=" . $license_id);
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = $e->getMessage();
    }
}

// Generate next preview number for display
$year = date('Y');
// Kyrol next ref preview
$ksl_query = mysqli_query($conn, "SELECT reference_no FROM license_letters WHERE reference_no LIKE 'KSL/$year/KLI/%'");
$ksl_max = 25;
while ($r = mysqli_fetch_assoc($ksl_query)) {
    $parts = explode('/', $r['reference_no']);
    if (count($parts) == 4) {
        $n = intval($parts[3]);
        if ($n > $ksl_max) $ksl_max = $n;
    }
}
$ksl_preview = "KSL/$year/KLI/" . str_pad($ksl_max + 1, 5, '0', STR_PAD_LEFT);

// Kaysix next ref preview
$k6x_query = mysqli_query($conn, "SELECT reference_no FROM license_letters WHERE reference_no LIKE 'K6X/$year/KLI/%'");
$k6x_max = 0;
while ($r = mysqli_fetch_assoc($k6x_query)) {
    $parts = explode('/', $r['reference_no']);
    if (count($parts) == 4) {
        $n = intval($parts[3]);
        if ($n > $k6x_max) $k6x_max = $n;
    }
}
$k6x_preview = "K6X/$year/KLI/" . str_pad($k6x_max + 1, 5, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Antivirus License</title>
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
            --form-header: #1e3a8a;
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
            background-color: var(--form-header);
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .form-title {
            font-size: 1.25rem;
            font-weight: 600;
        }
        
        .form-body {
            padding: 2rem;
        }
        
        .form-section {
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--gray-200);
            padding-bottom: 1.5rem;
        }
        
        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .section-title i {
            color: var(--primary);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            padding: 0.625rem 0.875rem;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            font-size: 0.875rem;
            background-color: white;
            color: var(--gray-900);
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.1);
        }
        
        .form-control:disabled {
            background-color: var(--gray-100);
            color: var(--gray-500);
            cursor: not-allowed;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }
        
        .alert-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            padding: 1.5rem 2rem;
            background-color: var(--gray-50);
            border-top: 1px solid var(--gray-200);
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            font-size: 0.875rem;
            border-radius: 0.375rem;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            gap: 0.5rem;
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
                    <h1>Create Antivirus License</h1>
                    <div class="page-subtitle">Issue a new antivirus registration letter & keys</div>
                </div>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="request-form">
                <div class="form-header">
                    <h2 class="form-title">License Registration Details</h2>
                </div>
                
                <div class="form-body">
                    <!-- Client Selection & Auto Fill Info -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-building"></i> Client Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="client_id" class="form-label">Client Name *</label>
                                <select name="client_id" id="client_id" class="form-control" required onchange="populateClientInfo(this.value)">
                                    <option value="">-- Select Client --</option>
                                    <?php foreach ($clients_data as $id => $c): ?>
                                        <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($c['client_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="company" class="form-label">Issuing Company *</label>
                                <select name="company" id="company" class="form-control" required onchange="updateReferencePreview(this.value)">
                                    <option value="kyrol">KYROL Security Labs (KSL)</option>
                                    <option value="kaysix">Kaysix Sdn Bhd</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="reference_no_preview" class="form-label">Generated Reference No. (Auto)</label>
                                <input type="text" id="reference_no_preview" class="form-control" disabled value="<?php echo $ksl_preview; ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="address" class="form-label">Address</label>
                                <textarea id="address" class="form-control" rows="2" readonly disabled></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city" class="form-label">City</label>
                                <input type="text" id="city" class="form-control" readonly disabled>
                            </div>
                            <div class="form-group">
                                <label for="postcode" class="form-label">Postcode</label>
                                <input type="text" id="postcode" class="form-control" readonly disabled>
                            </div>
                            <div class="form-group">
                                <label for="state" class="form-label">State</label>
                                <input type="text" id="state" class="form-control" readonly disabled>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="pic_name" class="form-label">PIC Name (Username) *</label>
                                <input type="text" id="pic_name" name="userid" class="form-control" required placeholder="Will auto-fill but editable">
                            </div>
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" id="email" class="form-control" readonly disabled>
                            </div>
                        </div>
                    </div>

                    <!-- License Details -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-key"></i> Key & Validity</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="product_name" class="form-label">Product Name *</label>
                                <input type="text" name="product_name" id="product_name" class="form-control" required value="KYROL Antivirus Enterprise" placeholder="e.g. KYROL Antivirus Enterprise">
                            </div>
                            <div class="form-group">
                                <label for="userid" class="form-label">User ID *</label>
                                <input type="text" name="userid" id="userid" class="form-control" required value="MWS-0000xxxx" placeholder="e.g. MWS-0000xxxx">
                            </div>
                            <div class="form-group">
                                <label for="password" class="form-label">License Key / Password *</label>
                                <div style="display: flex; gap: 0.5rem;">
                                    <input type="text" name="password" id="password" class="form-control" style="flex: 1;" required placeholder="Enter key or generate">
                                    <button type="button" class="btn btn-secondary" onclick="generateRandomKey()"><i class="fas fa-random"></i> Gen</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="status" class="form-label">Initial Status *</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="Activated">Activated</option>
                                    <option value="Deactivated">Deactivated</option>
                                    <option value="Expired">Expired</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="max_users" class="form-label">Max Client Nodes / Users *</label>
                                <input type="number" name="max_users" id="max_users" class="form-control" min="1" required value="100">
                            </div>
                            <div class="form-group">
                                <label for="validity_days" class="form-label">Validity Period (Days) *</label>
                                <input type="number" name="validity_days" id="validity_days" class="form-control" min="1" required value="365">
                            </div>
                            <div class="form-group">
                                <label for="issued_date" class="form-label">Issued Date *</label>
                                <input type="date" name="issued_date" id="issued_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="letter_date" class="form-label">Letter Date *</label>
                                <input type="date" name="letter_date" id="letter_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <a href="view_av.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save & Generate Letter</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Client details dictionary from PHP
        const clientsDict = <?php echo json_encode($clients_data); ?>;
        const kslPreview = "<?php echo $ksl_preview; ?>";
        const k6xPreview = "<?php echo $k6x_preview; ?>";

        function populateClientInfo(clientId) {
            const address = document.getElementById('address');
            const city = document.getElementById('city');
            const postcode = document.getElementById('postcode');
            const state = document.getElementById('state');
            const picName = document.getElementById('pic_name');
            const email = document.getElementById('email');

            if (clientId && clientsDict[clientId]) {
                const c = clientsDict[clientId];
                address.value = c.address || '';
                city.value = c.city || '';
                postcode.value = c.postcode || '';
                state.value = c.state || '';
                picName.value = c.pic_name || '';
                email.value = c.email || '';
            } else {
                address.value = '';
                city.value = '';
                postcode.value = '';
                state.value = '';
                picName.value = '';
                email.value = '';
            }
        }

        function updateReferencePreview(company) {
            const previewInput = document.getElementById('reference_no_preview');
            if (company === 'kaysix') {
                previewInput.value = k6xPreview;
            } else {
                previewInput.value = kslPreview;
            }
        }

        function generateRandomKey() {
            // Generate a random key of format AAAA-BBBB-CCCC-DDDD or a secure alphanumeric string
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let key = '';
            for (let i = 0; i < 8; i++) {
                key += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('password').value = key;
        }

        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobile-toggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        
        if (mobileToggle && sidebar && overlay) {
            mobileToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });
            
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
        }
    </script>
</body>
</html>
