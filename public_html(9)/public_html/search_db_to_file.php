<?php
include "https://diagnosticspinecare.com/back-end/config.php";
$tables = ['address', 'admin', 'ads', 'blog_posts', 'blogs', 'categories', 'services', 'site_logo', 'sliders', 'social_media', 'users', 'testimonials'];
file_put_contents('https://diagnosticspinecare.com/found_matches.txt', "RE-START SEARCH\n");
foreach($tables as $table) {
    $res = mysqli_query($conn, "SELECT * FROM $table");
    if($res) {
        while($row = mysqli_fetch_assoc($res)) {
            $str = json_encode($row);
            if(stripos($str, 'degree') !== false || stripos($str, 'award') !== false || stripos($str, 'certification') !== false || stripos($str, 'qualification') !== false) {
                 file_put_contents('https://diagnosticspinecare.com/found_matches.txt', "TABLE: $table\n" . $str . "\n\n", FILE_APPEND);
            }
        }
    }
}
?>
