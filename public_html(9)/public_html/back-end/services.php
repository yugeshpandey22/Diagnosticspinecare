<?php include 'inc/header.php'; ?>
<!-- Page Body Start-->
<div class="page-body-wrapper">
    <!-- Page Sidebar Start-->
    <?php include 'inc/sidebar.php'; ?>
    <!-- Page Sidebar Ends-->

    <!-- Container-fluid starts-->
    <div class="page-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-table">
                        <div class="card-body">
                            <div class="title-header option-title d-sm-flex d-block">
                                <h5>services List</h5>
                                <div class="right-options">
                                    <ul>
                                        <li>
                                            <a class="btn btn-solid" href="add-new-service.php">Add services</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="row mb-3">

                                <div class="col-md-3">
                                    <select id="filterCategory" class="form-control">
                                        <option value="">All Category</option>
                                        <?php
                                        $cat = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
                                        while ($c = mysqli_fetch_assoc($cat)) {
                                            echo "<option value='{$c['id']}'>{$c['name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" id="searchName" class="form-control"
                                        placeholder="Search by services Name">
                                </div>

                            </div>

                            <div>
                                <div class="table-responsive">
                                    <table class="table all-package theme-table table-services" id="table_id">
                                        <thead>
                                            <tr>
                                                <th>S.No</th>
                                                <th>Thumbnail</th>
                                                <th>services Name</th>
                                                <th>Category</th>
                                             
                                                <th>Status</th>
                                                <th>Option</th>
                                            </tr>
                                        </thead>

                                        <tbody id="servicesData"></tbody>
                                    </table>

                                    <div class="d-flex justify-content-between mt-3">
                                        <button class="btn btn-primary" id="prevBtn">Prev</button>
                                        <button class="btn btn-primary" id="nextBtn">Next</button>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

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

<?php include 'inc/footer.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    let page = 1;

    function toast(type, message) {
        Swal.fire({
            toast: true,
            icon: type,
            title: message,
            position: "top-end",
            showConfirmButton: false,
            timer: 1500
        });
    }

    function loadservices() {
        let filters = {
            page: page,
            category: $("#filterCategory").val(),
            subcategory: $("#filterSub").val(),
            searchName: $("#searchName").val()
        };

        $.post("insert/fetchservices.php", filters, function (data) {
            $("#servicesData").html(data);
        });
    }

    $("#filterCategory, #filterSub, #searchName").on("change keyup", function () {
        page = 1;
        loadservices();
    });

    $("#nextBtn").click(function () {
        page++;
        loadservices();
    });

    $("#prevBtn").click(function () {
        if (page > 1) page--;
        loadservices();
    });

    loadservices();

   function deleteservices(id) {

    Swal.fire({
        title: "Delete services?",
        text: "This action cannot be undone",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete"
    }).then((res) => {

        if (res.isConfirmed) {
            $.post("delete/services.php", { id: id }, function (response) {

                let data = JSON.parse(response);
                toast(data.type, data.message);
                loadservices();

            });
        }

    });

}

    function toggleStatus(id) {
        $.post("status/status-toggle.php", { id: id }, function (res) {
            let data = JSON.parse(res);
            toast(data.type, data.message);
            loadservices();
        });
    }

    function toggleStock(id) {
        $.post("status/stock-toggle.php", { id: id }, function (res) {
            let data = JSON.parse(res);
            toast(data.type, data.message);
            loadservices();
        });
    }

</script>
