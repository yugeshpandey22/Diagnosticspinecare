<?php

$conn = mysqli_connect("localhost:3306", "root", "", "blogs_schema");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if (!function_exists('create_slug')) {
    function create_slug($string) {
        if (empty($string)) return '';
        $string = strtolower($string);
        $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
        $string = preg_replace('/[\s-]+/', '-', $string);
        return trim($string, '-');
    }
}

?>