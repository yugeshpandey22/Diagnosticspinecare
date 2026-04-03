<?php
include "../config.php";

$id = $_POST['id'];

// Get image name
$q = mysqli_query($conn, "SELECT image FROM categories WHERE id='$id'");
$row = mysqli_fetch_assoc($q);
$image = $row['image'];

// Delete row
$delete = mysqli_query($conn, "DELETE FROM categories WHERE id='$id'");

if ($delete) {

    // Remove image file
    $filePath = "../uploads/category/" . $image;
    if (file_exists($filePath) && $image != "") {
        unlink($filePath);
    }

    echo json_encode([
        "status" => "success",
        "type" => "danger",
        "message" => "Category Deleted Successfully"
    ]);

} else {
    echo json_encode([
        "status" => "error",
        "type" => "warning",
        "message" => "Failed to delete"
    ]);
}
?>
