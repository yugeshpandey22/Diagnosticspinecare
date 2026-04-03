<?php 
include 'inc/header.php'; 
include 'config.php';  // DB connection
?>

<div class="page-body-wrapper">
    <?php include 'inc/sidebar.php'; ?>

    <div class="page-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">

                    <div class="card card-table">
                        <div class="card-body">

                            <div class="title-header option-title d-flex justify-content-between align-items-center">
                                <h5>All Users</h5>

                                <!-- SEARCH -->
                                <input type="text" id="search" class="form-control" 
                                       placeholder="Search name, email, phone..."
                                       style="width: 250px;">
                            </div>

                            <div class="table-responsive table-product">
                                <table class="table all-package theme-table">
                                    <thead>
                                        <tr>
                                            <th>S No.</th>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Option</th>
                                        </tr>
                                    </thead>

                                    <tbody id="user-table">
                                        <?php
                                        $sql = "SELECT * FROM users ORDER BY id DESC";
                                        $res = mysqli_query($conn, $sql);

                                        $sn = 1; // ---- Serial number counter ----

                                        while ($row = mysqli_fetch_assoc($res)) {
                                        ?>
                                        <tr>

                                            <!-- S No. -->
                                            <td><?= $sn++; ?></td>

                                            <!-- Name -->
                                            <td>
                                                <div class="user-name">
                                                    <span><?= $row['name'] ?></span>
                                                    <span style="font-size:11px;color:#888;">ID: <?= $row['id'] ?></span>
                                                </div>
                                            </td>

                                            <td><?= $row['phone'] ?></td>
                                            <td><?= $row['email'] ?></td>

                                            <td>
                                                <ul>
                                                    <!-- <li>
                                                        <a href="user-view.php?id=<?= $row['id'] ?>">
                                                            <i class="ri-eye-line"></i>
                                                        </a>
                                                    </li> -->

                                                    <li>
                                                        <a href="#">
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

        <?php include 'inc/footer.php'; ?>
    </div>
</div>

<!-- ====================== -->
<!-- AJAX Search Script -->
<!-- ====================== -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$("#search").on("keyup", function () {

    let value = $(this).val().toLowerCase();

    $("#user-table tr").filter(function () {
        $(this).toggle(
            $(this).text().toLowerCase().indexOf(value) > -1
        );
    });

});
</script>
