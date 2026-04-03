<?php
include "../config.php";

$response = ["type"=>"error","message"=>"Something went wrong"];

$id          = $_POST['id'] ?? "";
$title       = $_POST['title'];
$author_name = $_POST['author_name'];
$message     = $_POST['description'];

$uploadDir = "../uploads/testimonials/";

if(!is_dir($uploadDir)){
mkdir($uploadDir,0777,true);
}

/* ===== OLD IMAGE ===== */

$oldImage = "";

if($id!=""){
$q = mysqli_query($conn,"SELECT author_image FROM testimonials WHERE id='$id'");
$old = mysqli_fetch_assoc($q);
$oldImage = $old['author_image'];
}

/* ===== UPLOAD IMAGE ===== */

$newImage = $oldImage;

if(!empty($_FILES['image']['name'])){

if($oldImage && file_exists($uploadDir.$oldImage)){
unlink($uploadDir.$oldImage);
}

$ext = pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);
$newImage = time()."_".rand(1000,9999).".".$ext;

move_uploaded_file($_FILES['image']['tmp_name'],$uploadDir.$newImage);
}

/* ===== INSERT / UPDATE ===== */

if($id==""){

$sql = "INSERT INTO testimonials
(title,message,author_name,author_image,status,created_at)
VALUES
('$title','$message','$author_name','$newImage',1,NOW())";

}else{

$sql = "UPDATE testimonials SET
title='$title',
message='$message',
author_name='$author_name',
author_image='$newImage'
WHERE id='$id'";
}

if(mysqli_query($conn,$sql)){
$response=["type"=>"success","message"=>"Saved successfully"];
}else{
$response["message"]=mysqli_error($conn);
}

echo json_encode($response);
