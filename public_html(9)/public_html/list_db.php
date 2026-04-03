<?php
$conn = mysqli_connect("localhost:3306", "root", "");
$result = mysqli_query($conn, "SHOW DATABASES");
while ($row = mysqli_fetch_array($result)) {
    echo $row[0] . "\n";
}
?>
