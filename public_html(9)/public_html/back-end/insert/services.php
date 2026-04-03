<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "../config.php";

/* ======================================================
    BASIC FUNCTIONS
====================================================== */
function esc($conn, $value)
{
    return mysqli_real_escape_string($conn, (string)$value);
}

function cleanFileName($string)
{
    return preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $string);
}

/* ======================================================
    GET POST DATA
====================================================== */

$id = $_POST['id'] ?? "";

$services_name = esc($conn, $_POST['services_name'] ?? "");
$category      = esc($conn, $_POST['category'] ?? "");
$tags          = esc($conn, $_POST['tags'] ?? "");
$description   = esc($conn, $_POST['description'] ?? "");
$meta_title    = esc($conn, $_POST['meta_title'] ?? "");
$meta_desc     = esc($conn, $_POST['meta_description'] ?? "");

/* ======================================================
    GET OLD DATA (FOR EDIT)
====================================================== */

$old_thumbnail = "";
$old_images = [];

if ($id != "") {

    $q = mysqli_query($conn, "SELECT * FROM services WHERE id='$id'");
    $old = mysqli_fetch_assoc($q);

    $old_thumbnail = $old['thumbnail'] ?? "";
    $old_images = (!empty($old['images'])) ? explode(",", $old['images']) : [];
}

/* ======================================================
    DELETE SELECTED OLD IMAGES
====================================================== */

if ($id != "" && isset($_POST['delete_images'])) {

    foreach ($_POST['delete_images'] as $delImg) {

        $delImg = trim($delImg);

        if ($delImg != "" && file_exists("../uploads/services/" . $delImg)) {
            unlink("../uploads/services/" . $delImg);
        }

        if (($key = array_search($delImg, $old_images)) !== false) {
            unset($old_images[$key]);
        }
    }
}

$old_images = array_values($old_images);

/* ======================================================
    UPLOAD THUMBNAIL
====================================================== */

$thumbnail = $old_thumbnail;

if (!empty($_FILES['thumbnail']['name'])) {

    if ($old_thumbnail != "" && file_exists("../uploads/services/" . $old_thumbnail)) {
        unlink("../uploads/services/" . $old_thumbnail);
    }

    $name = time() . "_" . cleanFileName($_FILES['thumbnail']['name']);
    move_uploaded_file($_FILES['thumbnail']['tmp_name'], "../uploads/services/" . $name);
    $thumbnail = $name;
}

/* ======================================================
    MULTIPLE IMAGES UPLOAD
====================================================== */

$imageArray = $old_images;

if (!empty($_FILES['images']['name'][0])) {

    foreach ($_FILES['images']['name'] as $key => $img) {

        if ($img == "") continue;

        $img_name = time() . "_" . rand(1000, 9999) . "_" . cleanFileName($img);
        move_uploaded_file($_FILES['images']['tmp_name'][$key], "../uploads/services/" . $img_name);

        $imageArray[] = $img_name;
    }
}

$all_images = implode(",", $imageArray);

/* ======================================================
    INSERT SERVICES
====================================================== */

if ($id == "") {

    $sql = "INSERT INTO services (
            services_name, category_id,
            tags, description, images, thumbnail,
            status, meta_title, meta_description, created_at
        ) VALUES (
            '$services_name', '$category',
            '$tags', '$description', '$all_images', '$thumbnail',
            1, '$meta_title', '$meta_desc', NOW()
        )";

    $query = mysqli_query($conn, $sql);

    if (!$query) {
        echo json_encode([
            "type"=>"danger",
            "message"=>"Failed to add services",
            "error"=>mysqli_error($conn)
        ]);
        exit;
    }

    echo json_encode([
        "type"=>"success",
        "message"=>"services Added Successfully"
    ]);
    exit;
}

/* ======================================================
    UPDATE SERVICES
====================================================== */

$sql = "UPDATE services SET
        services_name='$services_name',
        category_id='$category',
        tags='$tags',
        description='$description',
        images='$all_images',
        thumbnail='$thumbnail',
        meta_title='$meta_title',
        meta_description='$meta_desc',
        updated_at=NOW()
        WHERE id='$id'";

$query = mysqli_query($conn, $sql);

if (!$query) {
    echo json_encode([
        "type"=>"danger",
        "message"=>"Failed to update services",
        "error"=>mysqli_error($conn)
    ]);
    exit;
}

echo json_encode([
    "type"=>"success",
    "message"=>"services Updated Successfully"
]);
exit;
?>