<?php
include "../config.php";

$id = $_POST['id'];
$name = mysqli_real_escape_string($conn, $_POST['name']);

$image = "";
$old_image = "";

// If editing, fetch old image
if ($id != "") {
    $q = mysqli_query($conn, "SELECT image FROM categories WHERE id='$id'");
    $res = mysqli_fetch_assoc($q);
    $old_image = $res['image'];
}

// Image Upload
if (!empty($_FILES['image']['name'])) {
    $targetDir = "../uploads/category/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $filename = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $filename);
    $image = $filename;
} else {
    $image = $old_image;
}

// Insert
if ($id == "") {
    mysqli_query($conn, "INSERT INTO categories (name, image, status, created_at)
                         VALUES ('$name', '$image', 1, NOW())");

    echo json_encode([
        "status" => "success",
        "type" => "success",
        "message" => "Category Added Successfully"
    ]);
}
// Update
else {
    mysqli_query($conn, "UPDATE categories SET name='$name', image='$image' WHERE id='$id'");

    echo json_encode([
        "status" => "success",
        "type" => "info",
        "message" => "Category Updated Successfully"
    ]);
}
?>
