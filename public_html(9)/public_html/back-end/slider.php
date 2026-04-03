<?php include 'inc/header.php'; ?>
<div class="page-body-wrapper">

    <?php include 'inc/sidebar.php'; ?>

    <div class="page-body">
        <div class="container-fluid">

            <div class="card">
                <div class="card-body">

                    <div class="title-header option-title d-flex justify-content-between">
                        <h5>Slider List</h5>

                        <button class="btn btn-theme" data-bs-toggle="offcanvas" data-bs-target="#sliderOffcanvas"
                            id="openAdd">
                            + Add Slider
                        </button>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT * FROM sliders ORDER BY id DESC");
                                while ($row = mysqli_fetch_assoc($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['title']; ?></td>

                                        <td>
                                            <img src="uploads/<?php echo $row['image']; ?>" width="100">
                                        </td>

                                        <td>
                                            <span
                                                class="badge statusToggle <?= $row['status'] == 1 ? 'bg-success' : 'bg-danger'; ?>"
                                                data-id="<?= $row['id']; ?>" style="cursor:pointer;">
                                                <?= $row['status'] == 1 ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>


                                        <td>
                                            <ul style="display:flex; gap:10px;">
                                                <a href="#" class="editBtn"
    data-id="<?= $row['id']; ?>"
    data-title='<?= htmlspecialchars($row['title']); ?>'
    data-desc='<?= htmlspecialchars($row['description']); ?>'
    data-image="uploads/<?= $row['image']; ?>"
    data-status="<?= $row['status']; ?>">
    <i class="ri-pencil-line"></i>
</a>


                                                <li>
                                                    <a href="javascript:void(0)"
                                                        onclick="deleteCategory(<?= $row['id']; ?>)">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- ================================== -->
<!-- OFFCANVAS FORM -->
<!-- ================================== -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="sliderOffcanvas">
    <div class="offcanvas-header">
        <h5 id="formTitle">Add Slider</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

        <form id="sliderForm" enctype="multipart/form-data">

            <input type="hidden" id="slider_id" name="slider_id">

            <div class="mb-3">
                <label>Title</label>
                <input type="text" id="title" name="title" class="form-control">
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea id="description" name="description" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="file" id="image" name="image" class="form-control">
                <img id="previewImage" class="mt-2 d-none" width="120">
            </div>

            <button type="submit" id="btnSave" class="btn btn-primary w-100">Save</button>
            <button type="submit" id="btnUpdate" class="btn btn-success w-100 d-none">Update</button>

        </form>

    </div>
</div>

<?php include 'inc/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>

<script>
    function showNotify(type, message) {
        $.notify(
            message,
            {
                className: type,  // success / error / warning / info
                autoHide: true,
                autoHideDelay: 3000,
                position: "top left"
            }
        );
    }
    // ====================================================
    // WHEN CLICK "ADD"
    // ====================================================
    $("#openAdd").click(function () {
        $("#formTitle").text("Add Slider");

        $("#slider_id").val("");
        $("#title").val("");
        $("#description").val("");
        $("#image").val("");
        $("#previewImage").addClass("d-none");

        $("#btnSave").removeClass("d-none");
        $("#btnUpdate").addClass("d-none");
    });


    // ====================================================
    // WHEN CLICK "EDIT"
    // ====================================================
    $(".editBtn").click(function () {

        let id = $(this).data("id");
        let title = $(this).data("title");
        let desc = $(this).data("desc");
        let img = $(this).data("image");

        $("#formTitle").text("Edit Slider");

        $("#slider_id").val(id);
        $("#title").val(title);
        $("#description").val(desc);

        $("#previewImage").attr("src", img).removeClass("d-none");

        $("#btnSave").addClass("d-none");
        $("#btnUpdate").removeClass("d-none");

        let sliderCanvas = new bootstrap.Offcanvas(document.getElementById("sliderOffcanvas"));
        sliderCanvas.show();
    });


    // ====================================================
    // FORM SUBMIT → ADD + UPDATE
    // ====================================================
    $("#sliderForm").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "insert/slider.php",
            type: "POST",
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function (response) {

                let res = JSON.parse(response);

                showNotify(res.type, res.message);

                setTimeout(() => {
                    location.reload();
                }, 1000);
            }
        });
    });



    // ====================================================
    // DELETE SLIDER
    // ====================================================
    function deleteCategory(id) {
        if (confirm("Are you sure you want to delete this slider?")) {
            $.ajax({
                url: "delete/slider.php",
                type: "POST",
                data: { id: id },
                success: function (response) {

                    let res = JSON.parse(response);

                    showNotify(res.type, res.message);

                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                }
            });
        }
    }

    // =====================================
    // STATUS TOGGLE
    // =====================================
    $(document).on("click", ".statusToggle", function () {

        let id = $(this).data("id");
        let badge = $(this);

        $.ajax({
            url: "status/slider.php",
            type: "POST",
            data: { id: id },
            success: function (response) {

                let res = JSON.parse(response);

                if (res.success) {

                    // Status UI Update
                    if (res.newStatus == 1) {
                        badge.removeClass("bg-danger").addClass("bg-success").text("Active");
                    } else {
                        badge.removeClass("bg-success").addClass("bg-danger").text("Inactive");
                    }

                    showNotify("success", "Status updated successfully!");

                } else {
                    showNotify("error", "Something went wrong!");
                }
            }
        });

    });



    // ====================================================
    // IMAGE PREVIEW
    // ====================================================
    $("#image").change(function () {
        let reader = new FileReader();
        reader.onload = function (e) {
            $("#previewImage").attr("src", e.target.result).removeClass("d-none");
        }
        reader.readAsDataURL(this.files[0]);
    });

</script>