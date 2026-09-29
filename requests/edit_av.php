<?php
include '../config/db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$message = '';
$error = '';
$license_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($license_id == 0) {
    header("Location: view_av.php");
    exit();
}

// 1. Process Form Submission (Update)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $userid = mysqli_real_escape_string($conn, $_POST['userid']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $validity_days = intval($_POST['validity_days']);
    $max_users = intval($_POST['max_users']);
    $issued_date = mysqli_real_escape_string($conn, $_POST['issued_date']);
    $letter_date = mysqli_real_escape_string($conn, $_POST['letter_date']);
    $reference_no = mysqli_real_escape_string($conn, $_POST['reference_no']);

    // Start transaction to update both tables safely
    mysqli_begin_transaction($conn);

    try {
        // Update licenses table using procedural query like your insert page
        $update_license = "UPDATE licenses SET 
                           client_id = $client_id, 
                           product_name = '$product_name', 
                           userid = '$userid', 
                           password = '$password', 
                           status = '$status', 
                           validity_days = $validity_days, 
                           max_users = $max_users, 
                           issued_date = '$issued_date' 
                           WHERE id = $license_id";

        if (!mysqli_query($conn, $update_license)) {
            throw new Exception("Error updating license: " . mysqli_error($conn));
        }

        // Update license_letters table
        $update_letter = "UPDATE license_letters SET 
                          letter_date = '$letter_date',
                          reference_no = '$reference_no' 
                          WHERE license_id = $license_id";

        if (!mysqli_query($conn, $update_letter)) {
            throw new Exception("Error updating license letter: " . mysqli_error($conn));
        }

        mysqli_commit($conn);
        $_SESSION['message'] = "License updated successfully.";
        header("Location: view_av.php?id=" . $license_id);
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = $e->getMessage();
    }
}

// 2. Fetch Existing Data for the Form using procedural style
$query = "SELECT l.*, ll.letter_date, ll.reference_no 
          FROM licenses l 
          LEFT JOIN license_letters ll ON l.id = ll.license_id 
          WHERE l.id = $license_id";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: view_av.php");
    exit();
}
$license = mysqli_fetch_assoc($result);

// 3. Get active clients for dropdown
$clients_query = mysqli_query($conn, "SELECT * FROM clients WHERE is_deleted = 0 OR is_deleted IS NULL ORDER BY client_name ASC");
$clients_data = [];
while ($client = mysqli_fetch_assoc($clients_query)) {
    $clients_data[$client['id']] = $client;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Antivirus License</title>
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
                    <h1>Edit Antivirus License</h1>
                    <div class="page-subtitle">Modify details for an existing antivirus registration</div>
                </div>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="request-form">
                <div class="form-header">
                    <h2 class="form-title">Edit License Details</h2>
                </div>

                <div class="form-body">
                    <!-- Client Selection & Auto Fill Info -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-building"></i> Client Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="client_id" class="form-label">Client Name *</label>
                                <select name="client_id" id="client_id" class="form-control" required
                                    onchange="populateClientInfo(this.value)">
                                    <option value="">-- Select Client --</option>
                                    <?php foreach ($clients_data as $id => $c): ?>
                                        <option value="<?php echo $id; ?>" <?php echo ($id == $license['client_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($c['client_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Reference Number (Read-Only on edit, as it shouldn't change) -->
                            <div class="form-group">
                                <label for="reference_no" class="form-label">Reference No.</label>
                                <input type="text" id="reference_no" class="form-control" name="reference_no"
                                    value="<?php echo htmlspecialchars($license['reference_no']); ?>">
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
                                <label for="pic_name" class="form-label">PIC Name *</label>

                                <!-- Using $clients_data to pull pic_name from the clients table based on the selected client_id -->
                                <input type="text" id="pic_name" name="userid" class="form-control" required
                                    value="<?php echo isset($clients_data[$license['client_id']]['pic_name']) ? htmlspecialchars($clients_data[$license['client_id']]['pic_name']) : htmlspecialchars($license['userid']); ?>">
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
                                <input type="text" name="product_name" id="product_name" class="form-control" required
                                    value="<?php echo htmlspecialchars($license['product_name']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="client_name" class="form-label">Client Name *</label>
                                <input type="text" name="userid" id="userid" class="form-control" required
                                    value="<?php echo htmlspecialchars($license['userid']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="password" class="form-label">License Key / Password *</label>
                                <div style="display: flex; gap: 0.5rem;">
                                    <input type="text" name="password" id="password" class="form-control"
                                        style="flex: 1;" required
                                        value="<?php echo htmlspecialchars($license['password']); ?>">
                                    <button type="button" class="btn btn-secondary" onclick="generateRandomKey()"><i
                                            class="fas fa-random"></i> Gen</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="status" class="form-label">Status *</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="Activated" <?php echo ($license['status'] == 'Activated') ? 'selected' : ''; ?>>Activated</option>
                                    <option value="Deactivated" <?php echo ($license['status'] == 'Deactivated') ? 'selected' : ''; ?>>Deactivated</option>
                                    <option value="Expired" <?php echo ($license['status'] == 'Expired') ? 'selected' : ''; ?>>Expired</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="max_users" class="form-label">Max Client Nodes / Users *</label>
                                <input type="number" name="max_users" id="max_users" class="form-control" min="1"
                                    required value="<?php echo htmlspecialchars($license['max_users']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="validity_days" class="form-label">Validity Period (Days) *</label>
                                <input type="number" name="validity_days" id="validity_days" class="form-control"
                                    min="1" required value="<?php echo htmlspecialchars($license['validity_days']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="issued_date" class="form-label">Issued Date *</label>
                                <input type="date" name="issued_date" id="issued_date" class="form-control" required
                                    value="<?php echo htmlspecialchars($license['issued_date']); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="letter_date" class="form-label">Letter Date *</label>
                                <input type="date" name="letter_date" id="letter_date" class="form-control" required
                                    value="<?php echo htmlspecialchars($license['letter_date']); ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="view_av.php?id=<?php echo $license_id; ?>" class="btn btn-secondary"><i
                            class="fas fa-arrow-left"></i> Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Client details dictionary from PHP
        const clientsDict = <?php echo json_encode($clients_data); ?>;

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
                // Only auto-populate PIC Name on first load if it's empty, or when client changes.
                // But on edit we already have a saved value from the database, so let's only update if the client selection changes.
                email.value = c.email || '';
            } else {
                address.value = '';
                city.value = '';
                postcode.value = '';
                state.value = '';
                email.value = '';
            }
        }

        // On page load, populate the client info fields
        window.addEventListener('DOMContentLoaded', () => {
            const clientIdSelect = document.getElementById('client_id');
            if (clientIdSelect.value) {
                // Populate address details
                populateClientInfo(clientIdSelect.value);
            }
        });

        function generateRandomKey() {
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