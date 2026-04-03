<?php
include "https://diagnosticspinecare.com/back-end/config.php";
echo "TABLES:\n";
$res = mysqli_query($conn, "SHOW TABLES");
while($row = mysqli_fetch_row($res)) echo $row[0] . ", ";
echo "\n\nCATEGORIES:\n";
$res = mysqli_query($conn, "SELECT id, name FROM categories");
while($row = mysqli_fetch_assoc($res)) echo "ID: " . $row['id'] . " - NAME: " . $row['name'] . "\n";
?>
