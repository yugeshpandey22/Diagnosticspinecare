<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$result = mysqli_query($conn, "DESCRIBE blog_posts");
while($row = mysqli_fetch_array($result)) {
    echo $row[0] . " (" . $row[1] . ")\n";
}
?>
