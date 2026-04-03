<?php
// Include your database connection
include '../config.php'; // Make sure this is the correct path to your database connection file

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if id and status are provided in the POST request
if (isset($_POST['id']) && isset($_POST['status'])) {
    // Sanitize and assign variables from POST data
    $id = intval($_POST['id']); // Ensure $id is treated as an integer
    $status = $_POST['status']; // Assuming status is a string ('active' or 'inactive')

    // Convert status to integer for database update (1 for active, 0 for inactive)
    $status = ($status === 'active') ? 1 : 0;

    // Prepare SQL query to update the status
    $query = "UPDATE Productapplication SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ii', $status, $id); // 'ii' means both are integers

    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
        // If update is successful, send a JSON success message
        echo json_encode(['success' => true, 'message' => 'Status updated successfully!']);
    } else {
        // If there was an error, send a JSON failure message
        echo json_encode(['success' => false, 'message' => 'Error executing query: ' . mysqli_error($conn)]);
    }
} else {
    // If 'id' or 'status' is missing in the POST request, return an error
    echo json_encode(['success' => false, 'message' => 'Invalid request or missing data!']);
}
?>
