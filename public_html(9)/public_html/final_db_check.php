<?php
include "back-end/config.php";
echo "--- CATEGORIES ---\n";
$res = mysqli_query($conn, "SELECT * FROM categories");
while($row = mysqli_fetch_assoc($res)) print_r($row);
echo "\n--- SERVICES ---\n";
$res = mysqli_query($conn, "SELECT * FROM services LIMIT 5");
while($row = mysqli_fetch_assoc($res)) print_r($row);
?>
