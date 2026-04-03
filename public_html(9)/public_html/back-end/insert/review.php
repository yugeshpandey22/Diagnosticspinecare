<?php
include "../config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $rating     = mysqli_real_escape_string($conn, $_POST['rating']);
    $review     = mysqli_real_escape_string($conn, $_POST['review']);

    $query = "INSERT INTO product_reviews (product_id, name, rating, review) 
              VALUES ('$product_id', '$name', '$rating', '$review')";

    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
