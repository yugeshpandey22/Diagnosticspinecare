<?php
include "back-end/config.php";
$result = mysqli_query($conn, "SELECT id, services_name FROM services LIMIT 10");
if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        echo $row['id'] . " | " . $row['services_name'] . "\n";
    }
} else {
    echo "Query failed or table 'services' missing.\n";
}
?>
