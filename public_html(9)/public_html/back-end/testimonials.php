<?php include 'inc/header.php'; ?>

<div class="page-body-wrapper">

    <?php include 'inc/sidebar.php'; ?>

    <div class="page-body">

        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">

                    <div class="card card-table">
                        <div class="card-body">

                            <div class="title-header option-title">
                                <h5>All Testimonials</h5>

                                <form class="d-inline-flex">
                                    <a href="add-testimonial.php" class="align-items-center btn btn-theme d-flex">
                                        <i data-feather="plus-square"></i> Add New
                                    </a>
                                </form>
                            </div>

                            <div class="table-responsive category-table">

                                <table class="table all-package theme-table" id="table_id">

                                    <thead>
                                        <tr>
                                            <th>S.NO</th>
                                            <th>Title</th>
                                            <th>Message</th>
                                            <th>Author Name</th>
                                            <th>Author Image</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Option</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                    <?php
                                    $no = 1;

                                    $query = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY id DESC");

                                    while ($row = mysqli_fetch_assoc($query)) {
                                    ?>

                                        <tr>

                                            <td><?= $no++; ?></td>

                                            <td><?= $row['title']; ?></td>

                                            <td><?= strip_tags($row['message']); ?></td>

                                            <td><?= $row['author_name']; ?></td>

                                            <td>
                                                <img src="uploads/testimonials/<?= $row['author_image']; ?>" 
                                                     width="60" style="border-radius:6px;">
                                            </td>

                                            <td>
    <span 
        class="badge <?= $row['status']==1 ? 'bg-success' : 'bg-danger' ?> statusBtn"
        style="cursor:pointer;"
        onclick="changeStatus(<?= $row['id']; ?>)">
        
        <?= $row['status']==1 ? 'Active' : 'Inactive'; ?>

    </span>
</td>


                                            <td>
                                                <?= date("d-m-Y", strtotime($row['created_at'])); ?>
                                            </td>

                                            <td>
                                                <ul class="actions">

                                                    <li>
                                                        <a href="add-testimonial.php?id=<?= $row['id']; ?>">
                                                            <i class="ri-pencil-line"></i>
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="javascript:void(0)"
                                                           onclick="deleteTestimonial(<?= $row['id']; ?>)">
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


        <!-- Footer -->
        <div class="container-fluid">
            <footer class="footer">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="mb-0">Copyright © Fastkart</p>
                    </div>
                </div>
            </footer>
        </div>

    </div>

</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function deleteTestimonial(id){

    Swal.fire({
        title: "Are you sure?",
        text: "You want to delete this testimonial?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: "delete/testimonial.php",
                type: "POST",
                data: { id:id },

                success:function(res){

                    let data = JSON.parse(res);

                    $.notify(
                        { message: data.message },
                        { type: data.type, placement:{from:"top",align:"right"} }
                    );

                    setTimeout(()=>{
                        location.reload();
                    },1200);

                }
            });

        }

    });

}

function changeStatus(id){

    $.ajax({
        url: "status/testimonial.php",
        type: "POST",
        data: { id:id },

        success:function(res){

            let data = JSON.parse(res);

            $.notify(
                { message: data.message },
                { type: data.type, placement:{from:"top",align:"right"} }
            );

            if(data.type=="success"){
                setTimeout(()=>{
                    location.reload();
                },800);
            }
        }
    });
}

</script>

<?php include 'inc/footer.php'; ?>
