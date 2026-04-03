<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$tables_res = mysqli_query($conn, "SHOW TABLES");
while($t_row = mysqli_fetch_array($tables_res)) {
    $table = $t_row[0];
    $cols_res = mysqli_query($conn, "DESCRIBE $table");
    $search_cols = [];
    while($c_row = mysqli_fetch_array($cols_res)) {
        if(strpos($c_row[1], 'char') !== false || strpos($c_row[1], 'text') !== false) {
            $search_cols[] = $c_row[0];
        }
    }
    if($search_cols) {
        $where = [];
        foreach($search_cols as $c) {
            $where[] = "$c LIKE '%degree%' OR $c LIKE '%award%' OR $c LIKE '%certificate%'";
        }
        $query = "SELECT * FROM $table WHERE " . implode(' OR ', $where);
        $res = mysqli_query($conn, $query);
        if(mysqli_num_rows($res) > 0) {
            echo "MATCH FOUND IN TABLE: $table\n";
            while($row = mysqli_fetch_assoc($res)) {
                print_r($row);
            }
        }
    }
}
?>
