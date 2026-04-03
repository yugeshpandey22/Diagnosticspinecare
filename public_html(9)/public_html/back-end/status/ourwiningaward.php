<?php
// Include your database connection
include '../config.php'; // Ensure this is the correct path

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if id and status are provided in the POST request
if (isset($_POST['id']) && isset($_POST['status'])) {
    // Sanitize and assign variables from POST data
    $id = intval($_POST['id']); // Ensure $id is treated as an integer
    $status = ($_POST['status'] === 'active') ? 1 : 0; // Convert 'active'/'inactive' to 1/0

    // Prepare SQL query to update the status
    $query = "UPDATE `our-wining-award` SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ii', $status, $id); // Bind as integers
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Status updated successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error executing query: ' . mysqli_stmt_error($stmt)]);
        }
        mysqli_stmt_close($stmt); // Close the statement
    } else {
        echo json_encode(['success' => false, 'message' => 'Query preparation failed: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request or missing data!']);
}
?>
