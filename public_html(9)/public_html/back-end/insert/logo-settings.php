<?php
include '../config.php';

$ids       = $_POST['id'];
$statusArr = $_POST['status'];

$uploadDir = "../uploads/logo/";

for ($i = 0; $i < count($ids); $i++) {

    $id     = $ids[$i];
    $status = $statusArr[$i];

    $imageName = "";

    // If a new logo is uploaded
    if (!empty($_FILES['image']['name'][$i])) {

        $fileName = time() . "_" . $_FILES['image']['name'][$i];
        move_uploaded_file($_FILES['image']['tmp_name'][$i], $uploadDir . $fileName);

        $imageName = ", image='$fileName'";
    }

    mysqli_query($conn, "
        UPDATE site_logo SET 
        status='$status'
        $imageName
        WHERE id='$id'
    ");
}

header("Location: ../logo.php?updated=1");
exit;
?>
