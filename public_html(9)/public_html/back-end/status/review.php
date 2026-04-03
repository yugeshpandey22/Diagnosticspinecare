<?php
include '../config.php';

$id = $_POST['id'];
$status = $_POST['status'];

$update = mysqli_query($conn, "UPDATE product_reviews SET status='$status' WHERE id='$id'");

if ($update) {
    echo "1";
} else {
    echo "0";
}
?>
