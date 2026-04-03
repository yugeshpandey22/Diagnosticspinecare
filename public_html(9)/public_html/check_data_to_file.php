<?php
$conn = mysqli_connect("localhost:3306", "root", "", "blogs_schema");
if (!$conn) { file_put_contents("check_data.txt", "Connection failed: " . mysqli_connect_error()); exit; }

$res = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM services");
$row = mysqli_fetch_assoc($res);
$services_count = $row['cnt'];

$res2 = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM categories");
$row2 = mysqli_fetch_assoc($res2);
$categories_count = $row2['cnt'];

file_put_contents("check_data.txt", "Services: $services_count\nCategories: $categories_count\n");
?>
