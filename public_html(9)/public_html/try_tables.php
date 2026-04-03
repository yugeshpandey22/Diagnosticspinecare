<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$try = ['educations', 'qualifications', 'doctor_qualifications', 'doctor', 'certificates'];
foreach($try as $t) {
    $res = @mysqli_query($conn, "DESCRIBE $t");
    if($res) echo "TABLE EXISTS: $t\n";
}
echo "\n--- SERVICES FOR QUALS ---\n";
$res = mysqli_query($conn, "SELECT * FROM services WHERE services_name LIKE '%Degree%' OR services_name LIKE '%Award%' OR services_name LIKE '%Certification%'");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>
