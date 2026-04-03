<?php
include "../config.php";

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode([
        "type" => "error",
        "message" => "Invalid Request!"
    ]);
    exit;
}

$q = mysqli_query($conn, "SELECT * FROM services WHERE id=$id");
$p = mysqli_fetch_assoc($q);

if (!$p) {
    echo json_encode([
        "type" => "error",
        "message" => "Product not found!"
    ]);
    exit;
}

// delete thumbnail
if ($p['thumbnail'] && file_exists("../uploads/services/" . $p['thumbnail'])) {
    unlink("../uploads/services/" . $p['thumbnail']);
}

// delete gallery images
$imgs = explode(",", $p['images']);
foreach ($imgs as $img) {
    if ($img && file_exists("../uploads/services/" . $img)) {
        unlink("../uploads/services/" . $img);
    }
}

$del = mysqli_query($conn, "DELETE FROM services WHERE id=$id");

echo json_encode([
    "type" => $del ? "success" : "error",
    "message" => $del ? "Product Deleted Successfully!" : "Failed to delete product!"
]);