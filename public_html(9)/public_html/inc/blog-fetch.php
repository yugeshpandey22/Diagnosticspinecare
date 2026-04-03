<?php
include_once "blog-functions.php";

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6;
$blogs = getAllBlogs($conn, $page, $limit);

if (!empty($blogs)) {
    foreach ($blogs as $blog) {
        $excerpt = getBlogPostExcerpt($blog['description']);
        $blogUrl = $blog['slug'];
        $thumb = !empty($blog['thumbnail']) ? "back-end/uploads/blogs/" . $blog['thumbnail'] : "assets/shutterstock1.jpg";
        ?>
        <a href="<?= $blogUrl ?>" class="group blog-card flex flex-col overflow-hidden shadow-sm border border-gray-50 bg-white">
            <div class="relative aspect-card overflow-hidden">
                <img src="<?= $thumb ?>"
                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                    loading="lazy">
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <p class="text-[10px] font-bold tracking-[0.2em] text-[#0086c9] uppercase mb-3">
                    <?= date('M d, Y', strtotime($blog['created_at'])) ?>
                </p>
                <h3 class="bg-[#0086c9] text-white py-4 px-6 text-center text-[13px] md:text-[14px] font-bold tracking-wide uppercase leading-tight min-h-[75px] flex items-center justify-center transition-all duration-300 group-hover:brightness-90 mb-4">
                    <?= htmlspecialchars($blog['blogs_title']) ?>
                </h3>
                <p class="text-gray-500 text-sm line-clamp-3 mb-4 font-light">
                    <?= $excerpt ?>
                </p>
                <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-[11px] font-black uppercase tracking-widest text-[#0086c9]">Read More</span>
                    <svg class="w-4 h-4 text-[#0086c9] transform transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </div>
            </div>
        </a>
        <?php
    }
} else {
    echo "NO_MORE";
}
?>
