<?php
include_once dirname(__DIR__) . "/back-end/config.php";

/**
 * Fetch active blogs with pagination
 */
function getAllBlogs($conn, $page = 1, $limit = 6) {
    $offset = ($page - 1) * $limit;
    $sql = "SELECT * FROM blogs WHERE status = 1 ORDER BY created_at DESC LIMIT ? OFFSET ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $blogs = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $blogs[] = $row;
    }
    return $blogs;
}

/**
 * Fetch a single blog by its slug
 */
function getBlogBySlug($conn, $slug) {
    $sql = "SELECT * FROM blogs WHERE slug = ? AND status = 1 LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $slug);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Fetch related blogs based on tags
 */
function getRelatedBlogs($conn, $tags, $currentId, $limit = 3) {
    if (empty($tags)) {
        // Fallback to recent blogs
        $sql = "SELECT * FROM blogs WHERE id != ? AND status = 1 ORDER BY created_at DESC LIMIT ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $currentId, $limit);
    } else {
        $tagArray = explode(',', $tags);
        $conditions = [];
        $params = [];
        $types = "i";
        $params[] = $currentId;
        
        foreach ($tagArray as $tag) {
            $conditions[] = "tags LIKE ?";
            $params[] = "%" . trim($tag) . "%";
            $types .= "s";
        }
        
        $sql = "SELECT * FROM blogs WHERE id != ? AND status = 1 AND (" . implode(" OR ", $conditions) . ") ORDER BY created_at DESC LIMIT ?";
        $params[] = $limit;
        $types .= "i";
        
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $blogs = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $blogs[] = $row;
    }
    return $blogs;
}

/**
 * Clean data and generate excerpt
 */
function getBlogPostExcerpt($html, $length = 160) {
    $text = strip_tags($html);
    $text = str_replace(["\r", "\n", "\\r", "\\n"], ' ', $text);
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length) . "...";
    }
    return trim($text);
}

/**
 * Generate Table of Contents from HTML content
 */
function generateTOC($html) {
    preg_match_all('/<h[2-3][^>]*>(.*?)<\/h[2-3]>/i', $html, $matches);
    $toc = [];
    foreach ($matches[1] as $index => $title) {
        $slug = create_slug(strip_tags($title));
        $toc[] = [
            'title' => strip_tags($title),
            'slug' => $slug
        ];
    }
    return $toc;
}

/**
 * Inject IDs into headings for TOC linking
 */
function injectHeadingIds($html) {
    return preg_replace_callback('/(<h[2-3][^>]*>)(.*?)(<\/h[2-3]>)/i', function($matches) {
        $slug = create_slug(strip_tags($matches[2]));
        return "<h" . substr($matches[1], 2, 1) . " id=\"$slug\">" . $matches[2] . "</h" . substr($matches[1], 2, 1) . ">";
    }, $html);
}
?>
