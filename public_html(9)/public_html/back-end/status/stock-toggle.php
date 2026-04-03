<?php
include "../config.php";

$id = $_POST['id'];

$q = mysqli_query($conn, "SELECT stock_status FROM products WHERE id='$id'");
$row = mysqli_fetch_assoc($q);

$newStock = ($row['stock_status'] == "in_stock") ? "out_of_stock" : "in_stock";

$update = mysqli_query($conn, "UPDATE products SET stock_status='$newStock' WHERE id='$id'");

echo json_encode([
    "type" => $update ? "success" : "danger",
    "message" => $update ? "Stock status updated!" : "Failed to update"
]);
