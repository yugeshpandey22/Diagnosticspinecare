<?php
include "back-end/config.php";
$result = mysqli_query($conn, "SELECT id, name FROM categories");
while($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . " | " . $row['name'] . "\n";
}
?>
