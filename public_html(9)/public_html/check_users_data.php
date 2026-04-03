<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$result = mysqli_query($conn, "SELECT * FROM users LIMIT 5");
while($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
?>
