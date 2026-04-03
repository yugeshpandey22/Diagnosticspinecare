<?php
include "back-end/config.php";
$res = mysqli_query($conn, "SELECT name, id FROM categories WHERE status=1");
while($cat = mysqli_fetch_assoc($res)) {
    echo "Category: " . $cat['name'] . " (ID: " . $cat['id'] . ")\n";
    $srvs = mysqli_query($conn, "SELECT services_name, id FROM services WHERE category_id=" . $cat['id'] . " AND status=1");
    while($srv = mysqli_fetch_assoc($srvs)) {
        echo "  - " . $srv['services_name'] . " (ID: " . $srv['id'] . ")\n";
    }
}
?>
