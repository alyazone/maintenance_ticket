<?php
include '../includes/session.php';
include '../includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "You must be logged in to perform this action";
    header("Location: ../login.php");
    exit();
}

// Check if attachment ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "No attachment ID provided";
    header("Location: view_csr.php");
    exit();
}

$attachment_id = $_GET['id'];
$csr_id = isset($_GET['csr_id']) ? $_GET['csr_id'] : 0;

// Get attachment details
$query = "SELECT * FROM csr_attachments WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $attachment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['error'] = "Attachment not found";
    if ($csr_id > 0) {
        header("Location: view_csr_details.php?id=" . $csr_id);
    } else {
        header("Location: view_csr.php");
    }
    exit();
}

$attachment = $result->fetch_assoc();

// Delete the file from the server
$file_path = "../uploads/csr_attachments/" . $attachment['file_path'];
if (file_exists($file_path)) {
    unlink($file_path);
}

// Delete the record from the database
$query = "DELETE FROM csr_attachments WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $attachment_id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Attachment deleted successfully";
} else {
    $_SESSION['error'] = "Failed to delete attachment";
}

// Redirect back to CSR details
if ($csr_id > 0) {
    header("Location: view_csr_details.php?id=" . $csr_id);
} else {
    header("Location: view_csr.php");
}
exit();
?>
