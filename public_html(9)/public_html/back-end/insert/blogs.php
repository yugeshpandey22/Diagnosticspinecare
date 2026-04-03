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
    SLUG GENERATOR
====================================================== */
function createSlug($string)
{
    $slug = strtolower($string);
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

function uniqueSlug($conn, $slug, $id = null)
{
    $baseSlug = $slug;

    while (true) {

        if ($id) {
            $check = mysqli_query($conn, "SELECT id FROM blogs WHERE slug='$slug' AND id!='$id'");
        } else {
            $check = mysqli_query($conn, "SELECT id FROM blogs WHERE slug='$slug'");
        }

        if (mysqli_num_rows($check) == 0) {
            return $slug;
        }

        $slug = $baseSlug . '-' . rand(10, 99);
    }
}

/* ======================================================
    GET POST DATA
====================================================== */

$id = $_POST['id'] ?? "";

$blogs_title = esc($conn, $_POST['blogs_title'] ?? "");
$tags        = esc($conn, $_POST['tags'] ?? "");
$description = esc($conn, $_POST['description'] ?? "");
$meta_title  = esc($conn, $_POST['meta_title'] ?? "");
$meta_desc   = esc($conn, $_POST['meta_description'] ?? "");

/* ======================================================
    GET OLD DATA (FOR EDIT)
====================================================== */

$old_thumbnail = "";
$old_images = [];

if ($id != "") {

    $q = mysqli_query($conn, "SELECT * FROM blogs WHERE id='$id'");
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

        if ($delImg != "" && file_exists("../uploads/blogs/" . $delImg)) {
            unlink("../uploads/blogs/" . $delImg);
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

    if ($old_thumbnail != "" && file_exists("../uploads/blogs/" . $old_thumbnail)) {
        unlink("../uploads/blogs/" . $old_thumbnail);
    }

    $name = time() . "_" . cleanFileName($_FILES['thumbnail']['name']);
    move_uploaded_file($_FILES['thumbnail']['tmp_name'], "../uploads/blogs/" . $name);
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
        move_uploaded_file($_FILES['images']['tmp_name'][$key], "../uploads/blogs/" . $img_name);

        $imageArray[] = $img_name;
    }
}

$all_images = implode(",", $imageArray);

/* ======================================================
    INSERT BLOG
====================================================== */

if ($id == "") {

    $slug = createSlug($blogs_title);
    $slug = uniqueSlug($conn, $slug);

    $sql = "INSERT INTO blogs (
            blogs_title, slug,
            tags, description, images, thumbnail,
            status, meta_title, meta_description, created_at
        ) VALUES (
            '$blogs_title', '$slug',
            '$tags', '$description', '$all_images', '$thumbnail',
            1, '$meta_title', '$meta_desc', NOW()
        )";

    $query = mysqli_query($conn, $sql);

    if (!$query) {
        echo json_encode([
            "type"=>"danger",
            "message"=>"Failed to add blogs",
            "error"=>mysqli_error($conn)
        ]);
        exit;
    }

    echo json_encode([
        "type"=>"success",
        "message"=>"blogs Added Successfully"
    ]);
    exit;
}

/* ======================================================
    UPDATE BLOG
====================================================== */

$slug = createSlug($blogs_title);
$slug = uniqueSlug($conn, $slug, $id);

$sql = "UPDATE blogs SET
        blogs_title='$blogs_title',
        slug='$slug',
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
        "message"=>"Failed to update blogs",
        "error"=>mysqli_error($conn)
    ]);
    exit;
}

echo json_encode([
    "type"=>"success",
    "message"=>"blogs Updated Successfully"
]);
exit;
?>