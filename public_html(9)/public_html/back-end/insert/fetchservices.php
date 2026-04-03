<?php
include "../config.php";

$page = $_POST['page'] ?? 1;
$page = (int)$page;
if ($page < 1) $page = 1;

$limit = 10;
$start = ($page - 1) * $limit;

$category = $_POST['category'] ?? "";
$searchName = $_POST['searchName'] ?? "";

// Escape input
$category = mysqli_real_escape_string($conn, $category);
$searchName = mysqli_real_escape_string($conn, $searchName);

$where = " WHERE 1 ";

if ($category != "") {
    $where .= " AND s.category_id='$category' ";
}

if ($searchName != "") {
    $where .= " AND s.product_name LIKE '%$searchName%' ";
}


/* ================= SERVICES QUERY ================= */
$q = mysqli_query($conn, "
    SELECT 
        s.*, 
        c.name AS category_name

    FROM services s
    LEFT JOIN categories c ON s.category_id = c.id

    $where
    ORDER BY s.id DESC
    LIMIT $start, $limit
");

$sn = $start + 1;

while ($row = mysqli_fetch_assoc($q)) {

    // Thumbnail
    if (!empty($row['thumbnail'])) {
        $thumb = "<img src='uploads/services/{$row['thumbnail']}' width='50' style='height:50px;object-fit:cover;border-radius:6px;'>";
    } else {
        $thumb = "<img src='assets/images/no-image.png' width='50' style='height:50px;object-fit:cover;border-radius:6px;'>";
    }

    // Status button
    $statusBtn = ($row['status'] == 1)
        ? "<span onclick='toggleStatus({$row['id']})' class='badge bg-success' style='cursor:pointer;'>Active</span>"
        : "<span onclick='toggleStatus({$row['id']})' class='badge bg-danger' style='cursor:pointer;'>Inactive</span>";

    echo "
    <tr>
        <td>$sn</td>
        <td>$thumb</td>
        <td>{$row['services_name']}</td>
        <td>{$row['category_name']}</td>
        <td>$statusBtn</td>

        <td>
            <a href='add-new-service.php?id={$row['id']}' class='text-primary'>
                <i class=\"ri-pencil-line\"></i>
            </a>

<a href='javascript:void(0)' class='text-danger ms-2' onclick='deleteservices({$row['id']})'>
                <i class=\"ri-delete-bin-line\"></i>
            </a>
         
        </td>
    </tr>
    ";

    $sn++;
}
?>