<?php
// Start the session if you want to use session variables for success/error messages
session_start();

// 1. Include your database connection file
// Replace 'db_connect.php' with the actual name of your connection file
include '../config/db.php';
// 2. Check if the 'id' parameter exists in the URL and is a valid number
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    // Store the ID
    $id = $_GET['id'];
    
    // 3. Prepare the DELETE statement
    // Using the 'licenses' table from your earlier database query
    $query = "DELETE FROM `licenses` WHERE id = ?";
    
    if ($stmt = $conn->prepare($query)) {
        
        // Bind the ID parameter ('i' stands for integer)
        $stmt->bind_param("i", $id);
        
        // 4. Execute the query
        if ($stmt->execute()) {
            // Success: Set a session message (optional) and redirect
            $_SESSION['message'] = "License deleted successfully.";
            $_SESSION['msg_type'] = "success";
        } else {
            // Error executing
            $_SESSION['message'] = "Error deleting license: " . $conn->error;
            $_SESSION['msg_type'] = "danger";
        }
        
        // Close the statement
        $stmt->close();
        
    } else {
        // Error preparing the statement
        $_SESSION['message'] = "Database query error.";
        $_SESSION['msg_type'] = "danger";
    }
    
} else {
    // If someone tries to access delete_av.php directly without an ID
    $_SESSION['message'] = "Invalid license ID.";
    $_SESSION['msg_type'] = "danger";
}

// 5. Close the database connection
$conn->close();

// 6. Redirect back to your list page
header("Location: view_av.php");
exit();
?>