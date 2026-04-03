<?php include 'inc/header.php'; ?>

<!-- Page Body Start -->
<div class="page-body-wrapper">
    <!-- Page Sidebar Start-->
    <?php include 'inc/sidebar.php'; ?>
    <!-- Page Sidebar Ends-->

    <!-- Container-fluid starts-->
    <div class="page-body">
        <!-- All User Table Start -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-table">
                        <div class="card-body">
                            <div class="title-header option-title">
                                <h5>All Category</h5>
                                <form class="d-inline-flex">
                                    <a href="add-category.php" class="align-items-center btn btn-theme d-flex">
                                        <i data-feather="plus-square"></i>Add New
                                    </a>
                                </form>
                            </div>

                            <div class="table-responsive category-table">
                                <div>
                                    <table class="table all-package theme-table" id="table_id">
                                        <thead>
                                            <tr>
                                                <th>S.NO</th>
                                                <th>Product Name</th>
                                                <th>Date</th>
                                                <th>Product Image</th>
                                                <th>Slug</th>
                                                <th>Option</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $no = 1;
                                            $query = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");

                                            while ($row = mysqli_fetch_assoc($query)) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>

                                                    <td><?php echo $row['name']; ?></td>

                                                    <td><?php echo date("d-m-Y", strtotime($row['created_at'])); ?></td>

                                                    <td>
                                                        <div class="table-image">
                                                            <img src="uploads/category/<?php echo $row['image']; ?>"
                                                                class="img-fluid" alt="">
                                                        </div>
                                                    </td>

                                                    <td><?php echo strtolower(str_replace(" ", "-", $row['name'])); ?></td>

                                                    <td>
                                                        <ul>
                                                            <!-- VIEW PAGE -->
                                                            <li>
                                                                <a href="category-view.php?id=<?php echo $row['id']; ?>">
                                                                    <i class="ri-eye-line"></i>
                                                                </a>
                                                            </li>

                                                            <!-- EDIT PAGE -->
                                                            <li>
                                                                <a href="add-category.php?id=<?php echo $row['id']; ?>">
                                                                    <i class="ri-pencil-line"></i>
                                                                </a>
                                                            </li>

                                                            <!-- DELETE -->
                                                            <li>
                                                                <a href="javascript:void(0)"
                                                                    onclick="deleteCategory(<?php echo $row['id']; ?>)">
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
        </div>
        <!-- All User Table Ends-->

        <div class="container-fluid">
            <!-- footer start-->
            <footer class="footer">
                <div class="row">
                    <div class="col-md-12 footer-copyright text-center">
                        <p class="mb-0">Copyright 2022 © Fastkart theme by pixelstrap</p>
                    </div>
                </div>
            </footer>
            <!-- footer end-->
        </div>
    </div>
    <!-- Container-fluid end -->
</div>
<!-- Page Body End -->

</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Your existing table HTML here... -->

<script>
function deleteCategory(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You want to delete this category?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            
            $.ajax({
                url: "delete/category.php",
                type: "POST",
                data: { id: id },

                success: function(res) {
                    let data = JSON.parse(res);

                    // -------------------------
                    //  🔥 Show toaster after delete
                    // -------------------------
                    $.notify(
                        { message: data.message },
                        { type: data.type, placement: { from: "top", align: "right" } }
                    );

                    // reload page
                    setTimeout(() => { location.reload(); }, 1000);
                }
            });

        }
    });
}

</script>


<!-- Delete Modal Box End -->
<?php include 'inc/footer.php'; ?>