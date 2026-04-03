<?php
include "../config.php";

$id = $_POST['id'];

$get = mysqli_query($conn,"SELECT status FROM testimonials WHERE id='$id'");
$row = mysqli_fetch_assoc($get);

$newStatus = ($row['status']==1) ? 0 : 1;

$update = mysqli_query($conn,"UPDATE testimonials SET status='$newStatus' WHERE id='$id'");

if($update){
    echo json_encode([
        "type"=>"success",
        "message"=>"Status updated successfully"
    ]);
}else{
    echo json_encode([
        "type"=>"error",
        "message"=>"Status update failed"
    ]);
}
