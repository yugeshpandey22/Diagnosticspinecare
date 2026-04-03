<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$result = mysqli_query($conn, "SELECT * FROM categories");
while($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
?>
