<?php include 'inc/header.php'; ?>
<?php include 'config.php'; ?>

<div class="page-body-wrapper">

    <?php include 'inc/sidebar.php'; ?>

    <div class="page-body">
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm-12">

                    <div class="card">
                        <div class="card-body">

                            <div class="title-header option-title justify-content-start">
                                <h5>Logo Settings</h5>
                            </div>

                            <form action="insert/logo-settings.php" method="POST" enctype="multipart/form-data">
                                <div class="table-responsive mt-4">
                                    <table class="table theme-table">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Logo Type</th>
                                                <th>Current Logo</th>
                                                <th>Upload New</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php 
                                            $res = mysqli_query($conn, "SELECT * FROM site_logo ORDER BY id ASC");
                                            $sn = 1;
                                            while($row = mysqli_fetch_assoc($res)){ ?>
                                            <tr>
                                                <td><?= $sn++; ?></td>

                                                <td>
                                                    <?= strtoupper(str_replace("_", " ", $row['logo_type'])); ?>
                                                    <input type="hidden" name="id[]" value="<?= $row['id']; ?>">
                                                </td>

                                                <td>
                                                    <?php if ($row['image'] != "") { ?>
                                                        <img src="uploads/logo/<?= $row['image']; ?>" width="80">
                                                    <?php } else { ?>
                                                        <p>No Logo Uploaded</p>
                                                    <?php } ?>
                                                </td>

                                                <td>
                                                    <input type="file" name="image[]"
                                                           class="form-control">
                                                </td>

                                                <td>
                                                    <select name="status[]" class="form-select">
                                                        <option value="1" <?= $row['status']==1?'selected':'' ?>>Active</option>
                                                        <option value="0" <?= $row['status']==0?'selected':'' ?>>Inactive</option>
                                                    </select>
                                                </td>
                                            </tr>

                                            <?php } ?>

                                        </tbody>

                                    </table>
                                </div>

                                <button type="submit" class="btn btn-solid mt-3">Save Changes</button>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- FOOTER -->
        <div class="container-fluid">
            <footer class="footer">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="mb-0">© Fastkart theme</p>
                    </div>
                </div>
            </footer>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['updated'])) { ?>
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: 'Logos Updated Successfully!',
    showConfirmButton: false,
    timer: 2000
});
</script>
<?php } ?>

<?php include 'inc/footer.php'; ?>
