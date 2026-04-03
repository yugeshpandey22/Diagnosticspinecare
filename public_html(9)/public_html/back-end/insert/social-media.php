<?php
include '../config.php';

// Check if values exist
if (!isset($_POST['id']) || !isset($_POST['url']) || !isset($_POST['status'])) {
    die("Required fields missing!");
}

$ids = $_POST['id'];        // Array
$urls = $_POST['url'];      // Array
$statuses = $_POST['status']; // Array

for ($i = 0; $i < count($ids); $i++) {

    $id = $ids[$i];
    $url = $conn->real_escape_string($urls[$i]);
    $status = $statuses[$i];

    mysqli_query($conn, "
        UPDATE social_media SET 
        url='$url',
        status='$status'
        WHERE id='$id'
    ");
}

// Redirect with success flag
header("Location: ../media.php?updated=1");
exit;
?>
