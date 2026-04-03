<?php
include "https://diagnosticspinecare.com/back-end/config.php";
echo "--- ALL TABLES ---\n";
$res = mysqli_query($conn, "SHOW TABLES");
while($row = mysqli_fetch_array($res)) { echo $row[0] . "\n"; }

echo "\n--- ADMIN COLS ---\n";
$res = mysqli_query($conn, "DESCRIBE admin");
if($res) while($row = mysqli_fetch_array($res)) { echo $row[0] . " (" . $row[1] . ")\n"; }

echo "\n--- CATEGORIES NAMES ---\n";
$res = mysqli_query($conn, "SELECT name FROM categories");
while($row = mysqli_fetch_array($res)) { echo $row[0] . "\n"; }
?>
