<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$result = mysqli_query($conn, "SELECT id, services_name, category_id FROM services");
while($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
?>
