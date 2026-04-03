<?php
include 'inc/header.php';
include "config.php";

$id = $_GET['id'] ?? "";
$edit = false;
$testimonial = [];

if ($id != "") {
    $edit = true;
    $q = mysqli_query($conn, "SELECT * FROM testimonials WHERE id='$id'");
    $testimonial = mysqli_fetch_assoc($q);
}
?>

<div class="page-body-wrapper">
<?php include 'inc/sidebar.php'; ?>

<div class="page-body">
<div class="container-fluid">

<div class="row">
<div class="col-sm-8 m-auto">

<div class="card">
<div class="card-body">

<h5 class="mb-4">Testimonial Information</h5>

<form id="testimonialForm" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $edit ? $testimonial['id'] : '' ?>">

<!-- Title -->
<div class="mb-3 row">
<label class="col-sm-3">Title</label>
<div class="col-sm-9">
<input type="text" name="title" class="form-control"
value="<?= $edit ? $testimonial['title'] : '' ?>" required>
</div>
</div>

<!-- Author -->
<div class="mb-3 row">
<label class="col-sm-3">Author Name</label>
<div class="col-sm-9">
<input type="text" name="author_name" class="form-control"
value="<?= $edit ? $testimonial['author_name'] : '' ?>" required>
</div>
</div>

<!-- Message -->
<div class="mb-3 row">
<label class="col-sm-3">Message</label>
<div class="col-sm-9">
<div id="editor" style="height:200px;">
<?= $edit ? $testimonial['message'] : '' ?>
</div>
<input type="hidden" name="description" id="description">
</div>
</div>

<!-- Image -->
<div class="mb-3 row">
<label class="col-sm-3">Author Image</label>
<div class="col-sm-9">

<input type="file" name="image" class="form-control">

<?php if($edit && $testimonial['author_image']){ ?>
<div class="mt-2">
<img src="uploads/testimonials/<?= $testimonial['author_image'] ?>"
width="90" style="border-radius:6px;">
</div>
<?php } ?>

</div>
</div>

<div class="text-center">
<button class="btn btn-primary px-5">
<?= $edit ? "Update Testimonial" : "Save Testimonial" ?>
</button>
</div>

</form>

</div>
</div>

</div>
</div>

</div>
</div>

</div>

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>

<script>

var quill = new Quill('#editor',{ theme:'snow' });

$("#testimonialForm").submit(function(e){
e.preventDefault();

$("#description").val(quill.root.innerHTML);

let formData = new FormData(this);

$.ajax({
url:"insert/testimonial.php",
type:"POST",
data:formData,
contentType:false,
processData:false,

success:function(res){
let data = JSON.parse(res);

$.notify(data.message,data.type);

if(data.type=="success"){
setTimeout(()=>{
window.location="testimonials.php";
},1200);
}
}
});

});

</script>

<?php include 'inc/footer.php'; ?>
