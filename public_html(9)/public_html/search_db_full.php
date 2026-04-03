<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$tables = ['address', 'admin', 'ads', 'blog_posts', 'blogs', 'categories', 'services', 'site_logo', 'sliders', 'social_media', 'users'];
foreach($tables as $table) {
    $res = mysqli_query($conn, "SELECT * FROM $table");
    while($row = mysqli_fetch_assoc($res)) {
        $str = json_encode($row);
        if(stripos($str, 'degree') !== false || stripos($str, 'award') !== false || stripos($str, 'certification') !== false) {
            echo "FOUND IN TABLE: $table\n";
            echo $str . "\n\n";
        }
    }
}
?>
