<?php
include "../config.php";

$id = $_POST['id'];

/* ===== FETCH IMAGE ===== */

$q = mysqli_query($conn,"SELECT author_image FROM testimonials WHERE id='$id'");
$row = mysqli_fetch_assoc($q);

$image = $row['author_image'];

/* ===== DELETE IMAGE FILE ===== */

$path = "../uploads/testimonials/".$image;

if($image && file_exists($path)){
    unlink($path);
}

/* ===== DELETE DATA ===== */

$delete = mysqli_query($conn,"DELETE FROM testimonials WHERE id='$id'");

if($delete){
    echo json_encode([
        "type"=>"success",
        "message"=>"Testimonial deleted successfully"
    ]);
}else{
    echo json_encode([
        "type"=>"error",
        "message"=>"Delete failed"
    ]);
}
