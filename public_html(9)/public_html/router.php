<?php
include_once "back-end/config.php";
include_once "inc/blog-functions.php";

$slug = isset($_GET['slug']) ? trim($_GET['slug'], '/') : '';
$slug = mysqli_real_escape_string($conn, $slug);
$blog_slug = isset($_GET['blog_slug']) ? mysqli_real_escape_string($conn, $_GET['blog_slug']) : '';

// 1. Handle Blog Detail
if (!empty($blog_slug)) {
    $blog = getBlogBySlug($conn, $blog_slug);
    if ($blog) {
        $_GET['slug'] = $blog_slug; // Pass it to the detail page
        include "blog-detail.php";
        exit();
    }
}

// 2. Handle Blogs, Categories, or Services (root-level slugs)
if (!empty($slug)) {
if ($slug === 'services' || $slug === 'treatment') {
        $_GET['id'] = 0;
        include "treatment.php";
        exit();
    }
    // Check Blogs first
    $blog = getBlogBySlug($conn, $slug);
    if ($blog) {
        $_GET['slug'] = $slug;
        include "blog-detail.php";
        exit();
    }

    // Check Categories
    $categories = mysqli_query($conn, "SELECT id, name FROM categories WHERE status = 1");
    while ($cat = mysqli_fetch_assoc($categories)) {
        if (create_slug($cat['name']) === $slug) {
            $_GET['id'] = $cat['id'];
            include "treatment.php";
            exit();
        }
    }

    // Check Services
    $services = mysqli_query($conn, "SELECT id, services_name FROM services WHERE status = 1");
    while ($srv = mysqli_fetch_assoc($services)) {
        if (create_slug($srv['services_name']) === $slug) {
            $_GET['id'] = $srv['id'];
            include "treatment-detail.php";
            exit();
        }
    }
}

// 3. Fallback to Home
header("Location: index.php");
exit();
?>
