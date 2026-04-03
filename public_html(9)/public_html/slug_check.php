<?php
include "back-end/config.php";
$res = mysqli_query($conn, "SELECT id, category_id, services_name, status FROM services");
echo "ID | CAT | NAME | SLUG | STATUS\n";
while($row = mysqli_fetch_assoc($res)) {
    echo $row['id'] . " | " . $row['category_id'] . " | " . $row['services_name'] . " | " . create_slug($row['services_name']) . " | " . $row['status'] . "\n";
}
?>
