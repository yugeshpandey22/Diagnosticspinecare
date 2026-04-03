<?php
include "../config.php";

$id          = $_POST['id'] ?? "";
$category_id = $_POST['category_id'];
$name        = $_POST['name'];
$old_image   = $_POST['old_image'] ?? "";

$image = $old_image;

// Upload new image
if (!empty($_FILES['image']['name'])) {

    $filename = time() . "_" . $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $folder = "../uploads/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    move_uploaded_file($tmp, $folder . $filename);

    // Delete old image
    if ($old_image != "" && file_exists($folder . $old_image)) {
        unlink($folder . $old_image);
    }

    $image = $filename;
}

// INSERT
if ($id == "") {

    $q = mysqli_query($conn,
        "INSERT INTO subcategories (category_id, name, image, status, created_at)
         VALUES ('$category_id', '$name', '$image', 1, NOW())"
    );

    if ($q) {
        echo json_encode([
            "type" => "success",
            "message" => "Sub Category Added Successfully"
        ]);
    } else {
        echo json_encode([
            "type" => "danger",
            "message" => "Failed to Add Sub Category"
        ]);
    }

    exit;
}

// UPDATE
$q = mysqli_query($conn,
    "UPDATE subcategories 
     SET category_id='$category_id',
         name='$name',
         image='$image',
         updated_at=NOW()
     WHERE id='$id'"
);

if ($q) {
    echo json_encode([
        "type" => "info",
        "message" => "Sub Category Updated Successfully"
    ]);
} else {
    echo json_encode([
        "type" => "danger",
        "message" => "Failed to Update Sub Category"
    ]);
}
?>
