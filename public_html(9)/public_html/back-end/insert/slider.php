<?php
include "../config.php";
$title = isset($_POST['title']) ? $conn->real_escape_string($_POST['title']) : "";
$description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : "";
$id = isset($_POST['slider_id']) ? $conn->real_escape_string($_POST['slider_id']) : "";
$imageName = "";
// Image Upload
if (!empty($_FILES['image']['name'])) {
    $targetDir = "../uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $targetDir . $imageName;
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        echo json_encode(["type" => "error", "message" => "Failed to upload image"]);
        exit;
    }
}
if ($id == "") {
    // INSERT
    $sql = "INSERT INTO sliders (title, description, image, status) VALUES ('$title', '$description', '$imageName', 1)";
    if ($conn->query($sql)) {
        echo json_encode(["type" => "success", "message" => "Slider Added Successfully"]);
    } else {
        echo json_encode(["type" => "error", "message" => "Insert Failed: " . $conn->error]);
    }
} else {
    // UPDATE
    if ($imageName != "") {
        $sql = "UPDATE sliders SET title='$title', description='$description', image='$imageName' WHERE id=$id";
    } else {
        $sql = "UPDATE sliders SET title='$title', description='$description' WHERE id=$id";
    }
    if ($conn->query($sql)) {
        echo json_encode(["type" => "success", "message" => "Slider Updated Successfully"]);
    } else {
        echo json_encode(["type" => "error", "message" => "Update Failed: " . $conn->error]);
    }
}
?>
