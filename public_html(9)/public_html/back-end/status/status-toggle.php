<?php
include "../config.php";

$id = $_POST['id'] ?? "";

$q = mysqli_query($conn, "SELECT status FROM services WHERE id='$id'");
$row = mysqli_fetch_assoc($q);

$newStatus = ($row['status'] == 1) ? 0 : 1;

$update = mysqli_query($conn, "UPDATE services SET status='$newStatus' WHERE id='$id'");

echo json_encode([
    "type" => $update ? "success" : "error",
    "message" => $update ? "Status Updated!" : "Update Failed"
]);
