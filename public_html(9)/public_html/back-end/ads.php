<?php include 'inc/header.php';
include "config.php";
?>
<?php
$id = $_GET['id'] ?? "";
$edit = false;
$category_id = "";
$name = "";
$image = "";

if ($id != "") {
    $edit = true;
    $q = mysqli_query($conn, "SELECT * FROM ads WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);

    $category_id = $data['category_id'];
    $name = $data['name'];
    $image = $data['image'];
}
?>
<!-- Page Body start -->
<div class="page-body-wrapper">
    <!-- Page Sidebar Start-->
    <?php include 'inc/sidebar.php'; ?>
    <!-- Page Sidebar Ends-->

    <div class="page-body">

        <!-- New Product Add Start -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-sm-8 m-auto">
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-header-2">
                                        <h5>ads Information</h5>
                                    </div>
                                    <form id="adsForm" enctype="multipart/form-data">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <div class="theme-form theme-form-2 mega-form">
                                            <!-- Category -->
                                            <div class="mb-4 row align-items-center">
                                                <label class="form-label-title col-sm-3 mb-0">Category</label>
                                                <div class="col-sm-9">
                                                    <select class="form-control" name="category_id" required>
                                                        <option value="">Select Category</option>

                                                        <?php
                                                        $catQuery = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
                                                        while ($catRow = mysqli_fetch_assoc($catQuery)) {
                                                            $selected = ($edit && $data['category_id'] == $catRow['id']) ? "selected" : "";
                                                            echo "<option value='{$catRow['id']}' $selected>{$catRow['name']}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- ads Name -->
                                            <div class="mb-4 row align-items-center">
                                                <label class="form-label-title col-sm-3 mb-0">Sub Category Name</label>
                                                <div class="col-sm-9">
                                                    <input class="form-control" name="name" type="text"
                                                        placeholder="Sub Category Name" required
                                                        value="<?php echo $name; ?>">
                                                </div>
                                            </div>

                                            <!-- ads Image -->
                                            <!-- ads Image -->
                                            <div class="mb-4 row align-items-center">
                                                <label class="col-sm-3 col-form-label form-label-title">Sub Category
                                                    Image</label>
                                                <div class="col-sm-9">
                                                    <input type="file" name="image" class="form-control">

                                                    <?php if ($edit && $image != "") { ?>
                                                        <img src="uploads/<?php echo $image; ?>" width="80" class="mt-2">
                                                    <?php } ?>

                                                    <!-- IMPORTANT: Old Image Path -->
                                                    <input type="hidden" name="old_image" value="<?php echo $image; ?>">
                                                </div>
                                            </div>

                                            <!-- Submit -->
                                            <div class="row">
                                                <div class="col-sm-9 offset-sm-3">
                                                    <button type="submit" class="btn btn-primary">
                                                        <?php echo $edit ? "Update" : "Add"; ?>
                                                    </button>
                                                </div>
                                            </div>

                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- New Product Add End -->

        <!-- footer Start -->
        <div class="container-fluid">
            <footer class="footer">
                <div class="row">
                    <div class="col-md-12 footer-copyright text-center">
                        <p class="mb-0">Copyright 2022 © Fastkart theme by pixelstrap</p>
                    </div>
                </div>
            </footer>
        </div>
        <!-- footer En -->
    </div>
    <!-- Container-fluid End -->
</div>
<!-- Page Body End -->
</div>
<!-- page-wrapper End -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<script>
    $("#adsForm").submit(function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "insert/ads.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,

            success: function (res) {
                let data = JSON.parse(res);

                $.notify(
                    {
                        title: "<strong>Success!</strong><br>",
                        message: data.message
                    },
                    {
                        type: data.type,
                        placement: { from: "top", align: "right" },
                        delay: 2000
                    }
                );

                setTimeout(() => {
                    window.location = "showads.php";
                }, 1500);
            }
        });
    });
</script>


<script>
    $.notify(
        {
            title: "<strong>Success!</strong><br>",
            message: "<?php echo $msg; ?>"
        },
        {
            type: "<?php echo $type; ?>",
            placement: { from: "top", align: "right" },
            delay: 2000,
            animate: {
                enter: 'animated fadeInDown',
                exit: 'animated fadeOutUp'
            }
        }
    );
    setTimeout(function () {
        window.location = "ads.php";
    }, 1500);
</script>

<!-- Modal End -->
<?php include 'inc/footer.php'; ?>