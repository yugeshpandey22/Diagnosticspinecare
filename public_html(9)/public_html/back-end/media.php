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
                                <h5>Social Media Settings</h5>
                            </div>

                            <form action="insert/social-media.php" method="POST">
                                <div class="table-responsive mt-4">
                                    <table class="table theme-table">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Platform</th>
                                                <th>URL</th>
                                                <th>Icon</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php 
                                            $res = mysqli_query($conn, "SELECT * FROM social_media ORDER BY id ASC");
                                            $sn = 1;
                                            while($row = mysqli_fetch_assoc($res)){ ?>
                                            <tr>
                                                <td><?= $sn++; ?></td>

                                                <!-- PLATFORM NAME (Fixed) -->
                                                <td>
                                                    <input type="hidden" name="id[]" value="<?= $row['id']; ?>">
                                                    <?= $row['platform']; ?>
                                                </td>

                                                <!-- URL EDITABLE -->
                                                <td>
                                                    <input type="text" name="url[]" 
                                                           class="form-control"
                                                           value="<?= $row['url']; ?>">
                                                </td>

                                                <!-- Icon Preview (Fixed) -->
                                                <td>
                                                    <i class="<?= $row['icon']; ?>" style="font-size:22px;"></i>
                                                </td>

                                                <!-- Status Dropdown -->
                                                <td>
                                                    <select name="status[]" class="form-select">
                                                        <option value="1" <?= ($row['status']==1 ? 'selected' : '') ?>>Active</option>
                                                        <option value="0" <?= ($row['status']==0 ? 'selected' : '') ?>>Inactive</option>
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
    position: 'top-end',   // RIGHT TOP
    icon: 'success',
    title: 'Social Media Updated Successfully!',
    showConfirmButton: false,
    timer: 2000
});
</script>
<?php } ?>

<?php include 'inc/footer.php'; ?>
