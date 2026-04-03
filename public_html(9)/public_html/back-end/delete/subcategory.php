<?php
include "../config.php";

$id = $_POST['id'] ?? "";

if ($id == "") {
    echo json_encode([
        "type" => "danger",
        "message" => "Invalid request!"
    ]);
    exit;
}

// Get subcategory data for image delete
$q = mysqli_query($conn, "SELECT image FROM subcategories WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

$image = $data['image'];

// Delete Image
if ($image != "" && file_exists("../uploads/" . $image)) {
    unlink("../uploads/" . $image);
}

// Delete Row
$delete = mysqli_query($conn, "DELETE FROM subcategories WHERE id='$id'");

if ($delete) {
    echo json_encode([
        "type" => "success",
        "message" => "Subcategory deleted successfully!"
    ]);
} else {
    echo json_encode([
        "type" => "danger",
        "message" => "Failed to delete subcategory!"
    ]);
}
?>
