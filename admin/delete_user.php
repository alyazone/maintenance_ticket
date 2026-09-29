<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Check if user is admin
include '../config/db.php';
$user_email = $_SESSION['user']['email'];
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE email='$user_email'");
$user = mysqli_fetch_assoc($user_query);

if ($user['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$user_id = mysqli_real_escape_string($conn, $_GET['id']);

// Prevent deleting yourself
if ($user_id == $user['id']) {
    $_SESSION['success_message'] = "You cannot delete your own account.";
    header("Location: manage_users.php");
    exit();
}

// Delete user
$delete_query = "DELETE FROM users WHERE id='$user_id'";
if (mysqli_query($conn, $delete_query)) {
    $_SESSION['success_message'] = "User deleted successfully.";
} else {
    $_SESSION['success_message'] = "Error deleting user: " . mysqli_error($conn);
}

header("Location: manage_users.php");
exit();
