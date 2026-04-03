<?php
include "../config.php";

$id = $_POST['id'];

$check = mysqli_query($conn, "SELECT status FROM sliders WHERE id='$id'");
$data = mysqli_fetch_assoc($check);

$newStatus = $data['status'] == 1 ? 0 : 1;

$update = mysqli_query($conn, "UPDATE sliders SET status='$newStatus' WHERE id='$id'");

if ($update) {
    echo json_encode([
        "success" => true,
        "newStatus" => $newStatus
    ]);
} else {
    echo json_encode(["success" => false]);
}
?>
