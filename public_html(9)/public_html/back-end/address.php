<?php include 'inc/header.php'; ?>
<?php include 'config.php'; ?>

<?php 
// FETCH ROW
$res = mysqli_query($conn, "SELECT * FROM address LIMIT 1");
$data = mysqli_fetch_assoc($res);
?>

<div class="page-body-wrapper">

    <?php include 'inc/sidebar.php'; ?>

    <div class="page-body">
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm-12">

                    <div class="card">
                        <div class="card-body">

                            <div class="title-header option-title">
                                <h5>Contact & Address Settings</h5>
                            </div>

                            <form action="insert/address.php" method="POST">

                                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                                <div class="row mt-4">

                                    <!-- ADDRESS -->
                                    <div class="col-md-12 mb-3">
                                        <label>Address</label>
                                        <textarea name="address" class="form-control"
                                            rows="3"><?= $data['address']; ?></textarea>
                                    </div>

                                    <!-- PHONE 1 -->
                                    <div class="col-md-6 mb-3">
                                        <label>Phone Number 1</label>
                                        <input type="text" name="mobile_1" value="<?= $data['mobile_1']; ?>"
                                               class="form-control">
                                    </div>

                                    <!-- PHONE 2 -->
                                    <div class="col-md-6 mb-3">
                                        <label>Phone Number 2</label>
                                        <input type="text" name="mobile_2" value="<?= $data['mobile_2']; ?>"
                                               class="form-control">
                                    </div>

                                    <!-- EMAIL -->
                                    <div class="col-md-6 mb-3">
                                        <label>Email</label>
                                        <input type="email" name="email" value="<?= $data['email']; ?>"
                                               class="form-control">
                                    </div>

                                    <!-- WHATSAPP -->
                                    <div class="col-md-6 mb-3">
                                        <label>WhatsApp Number</label>
                                        <input type="text" name="whatsapp" value="<?= $data['whatsapp']; ?>"
                                               class="form-control">
                                    </div>

                                    <!-- SUPPORT EMAIL -->
                                    <div class="col-md-6 mb-3">
                                        <label>Support Email</label>
                                        <input type="email" name="support_email" 
                                            value="<?= $data['support_email']; ?>" 
                                            class="form-control">
                                    </div>

                                    <!-- STATUS -->
                                    <div class="col-md-6 mb-3">
                                        <label>Status</label>
                                        <select name="status" class="form-select">
                                            <option value="1" <?= $data['status']==1?'selected':''; ?>>Active</option>
                                            <option value="0" <?= $data['status']==0?'selected':''; ?>>Inactive</option>
                                        </select>
                                    </div>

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
    title: 'Address & Contact Updated Successfully!',
    showConfirmButton: false,
    timer: 1800
});
</script>
<?php } ?>

<?php include 'inc/footer.php'; ?>
