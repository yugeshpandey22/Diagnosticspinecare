<?php
include '../config.php';

$id            = $_POST['id'];
$address       = $conn->real_escape_string($_POST['address']);
$mobile_1      = $_POST['mobile_1'];
$mobile_2      = $_POST['mobile_2'];
$email         = $_POST['email'];
$whatsapp      = $_POST['whatsapp'];
$support_email = $_POST['support_email'];
$status        = $_POST['status'];

mysqli_query($conn, "
    UPDATE address SET
        address='$address',
        mobile_1='$mobile_1',
        mobile_2='$mobile_2',
        email='$email',
        whatsapp='$whatsapp',
        support_email='$support_email',
        status='$status'
    WHERE id='$id'
");

header("Location: ../address.php?updated=1");
exit;
?>
