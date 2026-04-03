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
                                <h5>blogs List</h5>
                                <div class="right-options">
                                    <ul>
                                        <li>
                                            <a class="btn btn-solid" href="add-new-blogs.php">Add blogs</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <input type="text" id="searchName" class="form-control"
                                        placeholder="Search by blogs Name">
                                </div>
                            </div>

                            <div>
                                <div class="table-responsive">
                                    <table class="table all-package theme-table table-blogs" id="table_id">
                                        <thead>
                                            <tr>
                                                <th>S.No</th>
                                                <th>Thumbnail</th>
                                                <th>blogs Name</th>
                                                <th>slug</th>                                             
                                                <th>Status</th>
                                                <th>Option</th>
                                            </tr>
                                        </thead>

                                        <tbody id="blogsData"></tbody>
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

    function loadblogs() {
        let filters = {
            page: page,
            category: $("#filterCategory").val(),
            subcategory: $("#filterSub").val(),
            searchName: $("#searchName").val()
        };

        $.post("insert/fetchblogs.php", filters, function (data) {
            $("#blogsData").html(data);
        });
    }

    $("#filterCategory, #filterSub, #searchName").on("change keyup", function () {
        page = 1;
        loadblogs();
    });

    $("#nextBtn").click(function () {
        page++;
        loadblogs();
    });

    $("#prevBtn").click(function () {
        if (page > 1) page--;
        loadblogs();
    });

    loadblogs();

   function deleteblogs(id) {

    Swal.fire({
        title: "Delete blogs?",
        text: "This action cannot be undone",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete"
    }).then((res) => {

        if (res.isConfirmed) {
            $.post("delete/blog.php", { id: id }, function (response) {
                let data = JSON.parse(response);
                toast(data.type, data.message);
                loadblogs();
            });
        }

    });
}

    function toggleStatus(id) {
        $.post("status/blog.php", { id: id }, function (res) {
            let data = JSON.parse(res);
            toast(data.type, data.message);
            loadblogs();
        });
    }

    function toggleStock(id) {
        $.post("status/stock-toggle.php", { id: id }, function (res) {
            let data = JSON.parse(res);
            toast(data.type, data.message);
            loadblogs();
        });
    }

</script>
