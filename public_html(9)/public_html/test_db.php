<?php
$conn = mysqli_connect("localhost:3306", "root", "", "blogs_schema");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully to blogs_schema";
?>
