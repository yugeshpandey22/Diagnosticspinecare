<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$tables = ['blog_posts', 'users', 'address'];
foreach($tables as $t) {
    echo "--- $t ---\n";
    $result = mysqli_query($conn, "DESCRIBE $t");
    while($row = mysqli_fetch_array($result)) {
        echo $row[0] . " (" . $row[1] . ")\n";
    }
}
?>
