<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$res = mysqli_query($conn, "SHOW TABLES");
$all = [];
while($row = mysqli_fetch_array($res)) { $all[] = $row[0]; }
echo implode(", ", $all);
?>
