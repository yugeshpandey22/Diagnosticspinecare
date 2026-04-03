<?php
include 'inc/header.php';
include "config.php";

$id = $_GET['id'] ?? "";
$edit = false;
$services = [];

if ($id != "") {
    $edit = true;
    $q = mysqli_query($conn, "SELECT * FROM services WHERE id='$id'");
    $services = mysqli_fetch_assoc($q);
}
?>
<style>
    /* Chrome, Edge, Safari */
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type=number] {
    -moz-appearance: textfield;
}

</style>
<div class="page-body-wrapper">
    <?php include 'inc/sidebar.php'; ?>

    <div class="page-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-sm-8 m-auto">
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-header-2">
                                        <h5>services Information</h5>
                                    </div>

                                    <!-- ⭐ ONE SINGLE FORM START -->
                                    <form id="servicesForm" enctype="multipart/form-data">

                                        <input type="hidden" name="id"
                                            value="<?php echo $edit ? $services['id'] : ''; ?>">

                                        <!-- services Name -->
                                        <div class="mb-4 row">
                                            <label class="col-sm-3">services Name</label>
                                            <div class="col-sm-9">
                                                <input class="form-control" name="services_name" type="text"
                                                    value="<?php echo $edit ? $services['services_name'] : ''; ?>"
                                                    required>
                                            </div>
                                        </div>

                                        <!-- Category -->
                                        <div class="mb-4 row">
                                            <label class="col-sm-3">Category</label>
                                            <div class="col-sm-9">
                                                <select class="form-control" name="category" required>
                                                    <option value="">Select Category</option>
                                                    <?php
                                                    $cat = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
                                                    while ($c = mysqli_fetch_assoc($cat)) {
                                                        $sel = ($edit && $services['category_id'] == $c['id']) ? 'selected' : '';
                                                        echo "<option value='{$c['id']}' $sel>{$c['name']}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        

                                        <!-- Description -->
                                        <div class="mb-4 row">
                                            <label class="col-sm-3">Description</label>
                                            <div class="col-sm-9">
                                                <div id="editor" style="height:200px;">
                                                    <?php echo $edit ? $services['description'] : ''; ?>
                                                </div>
                                                <input type="hidden" name="description" id="description">
                                            </div>
                                        </div>

                                        <!-- services Images -->
                                        <div class="mb-4 row">
                                            <label class="col-sm-3">services Images</label>
                                            <div class="col-sm-9">
                                                <input type="file" class="form-control" name="images[]" multiple>

                                                <?php if ($edit && $services['images']) { ?>
                                                    <div class="mt-3">
                                                        <label class="fw-bold">Old Images</label><br>
                                                        <div class="d-flex flex-wrap gap-3">
                                                            <?php
                                                            $imgs = explode(",", $services['images']);
                                                            foreach ($imgs as $img) {
                                                                if ($img != "") {
                                                                    echo "
                                                                    <div style='display:inline-block; text-align:center;'>
                                                                        <input type='checkbox' name='delete_images[]' value='$img'>
                                                                        <br>
                                                                        <img src='./uploads/services/$img' width='70' style='border-radius:5px; margin-top:5px;'>
                                                                    </div>";
                                                                }
                                                            }
                                                            ?>
                                                        </div>

                                                        <p class='text-danger mt-2'>Tick the images you want to delete /
                                                            replace.</p>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <!-- Thumbnail -->
                                        <div class="mb-4 row">
                                            <label class="col-sm-3">Thumbnail</label>
                                            <div class="col-sm-9">
                                                <input type="file" class="form-control" name="thumbnail">

                                                <?php if ($edit && $services['thumbnail']) { ?>
                                                    <img src="./uploads/services/<?php echo $services['thumbnail']; ?>" width="80"
                                                        class="mt-2">
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <!-- Meta Title -->
                                        <div class="mb-4 row">
                                            <label class="col-sm-3">Meta Title</label>
                                            <div class="col-sm-9">
                                                <input class="form-control" name="meta_title"
                                                    value="<?php echo $edit ? $services['meta_title'] : ''; ?>">
                                            </div>
                                        </div>

                                        <!-- Meta Description -->
                                        <div class="mb-4 row">
                                            <label class="col-sm-3">Meta Description</label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" rows="3" name="meta_description"><?php echo $edit ? $services['meta_description'] : ''; ?></textarea>
                                            </div>
                                        </div>

                                        <!-- Submit -->
                                        <div class="text-center">
                                            <button class="btn btn-primary px-5">
                                                <?php echo $edit ? 'Update services' : 'Save services'; ?>
                                            </button>
                                        </div>

                                    </form>
                                    <!-- ⭐ ONE SINGLE FORM END -->

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- footer -->
        <div class="container-fluid">
            <footer class="footer">
                <div class="row">
                    <div class="col-md-12 footer-copyright text-center">
                        <p class="mb-0">Copyright 2022 © Fastkart theme by pixelstrap</p>
                    </div>
                </div>
            </footer>
        </div>

    </div>
</div>

<!-- QUILL EDITOR -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<!-- JQUERY -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- NOTIFY -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>

<script>
  

    // ✅ Initialize Quill
    var quill = new Quill('#editor', {
        theme: 'snow'
    });

    <?php if ($edit) { ?>
        quill.root.innerHTML = <?php echo json_encode($services['description']); ?>;
    <?php } ?>

    // ✅ Submit Form with AJAX
    $("#servicesForm").submit(function(e) {
        e.preventDefault();

        $("#description").val(quill.root.innerHTML);

        let formData = new FormData(this);

        $.ajax({
            url: "insert/services.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,

            success: function(res) {
                let data = JSON.parse(res);

                $.notify(data.message, data.type);

                if (data.type == "success") {
                    setTimeout(() => {
                        window.location.href = "services.php";
                    }, 1500);
                }
            }
        });
    });
</script>

<?php include 'inc/footer.php'; ?>
