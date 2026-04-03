<!DOCTYPE html>
<html lang="en">

<?php 
$pageTitle = 'Blog - Diagnostic Spine Care';
ob_start(); ?>
    <style>
        .hero-banner {
            background-color: #005fa9;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="20" viewBox="0 0 100 20"><path d="M0 10 Q 25 20 50 10 T 100 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>');
            background-repeat: repeat;
        }

        .wavy-strip {
            background-color: #0086c9;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="20" viewBox="0 0 100 20"><path d="M0 10 Q 25 20 50 10 T 100 10" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="0.5"/></svg>');
        }

        .nav-link-active {
            border-bottom: 2px solid white;
        }

        .blog-card {
            transition: transform 0.3s ease;
        }

        .aspect-card {
            aspect-ratio: 4/3;
        }
    </style>
<?php 
$extraHead = ob_get_clean();
include 'inc/head.php'; 
?>

<body class="text-[#1a1a1a] bg-white overflow-x-hidden">

   <?php include 'inc/header.php'; ?>

    <!-- Hero Banner -->
    <section class="hero-banner py-20 md:py-32 text-center text-white">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="font-serif text-4xl md:text-6xl font-medium tracking-tight">Blog</h1>
        </div>
    </section>

    <!-- Blog Grid Section -->
    <section class="py-20 md:py-24 px-4 sm:px-12 lg:px-24 bg-[#f8f5f5]">
            <div id="blog-container" class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                <?php
                include_once "inc/blog-functions.php";
                $blogs = getAllBlogs($conn, 1, 6);
                if (!empty($blogs)) {
                    foreach ($blogs as $blog) {
                        $excerpt = getBlogPostExcerpt($blog['description']);
                        $blogUrl =$blog['slug'];
                        $thumb = !empty($blog['thumbnail']) ? "back-end/uploads/blogs/" . $blog['thumbnail'] : "assets/shutterstock1.jpg";
                        ?>
                        <a href="<?= $blogUrl ?>" class="group blog-card flex flex-col overflow-hidden shadow-sm  bg-white">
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
                    echo "<p class='col-span-full text-center text-gray-500 py-20'>No blog posts found.</p>";
                }
                ?>
            </div>

            <div class="lg:col-span-3 text-center mt-16" id="load-more-btn-container">
                <button id="load-more-btn" class="bg-[#0086c9] text-white px-10 py-4 text-[11px] font-bold tracking-[0.2em] hover:bg-[#0e3a5f] transition shadow-lg uppercase">Load More Posts</button>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let page = 2;
            let loading = false;

            $('#load-more-btn').on('click', function() {
                if (loading) return;
                
                loading = true;
                $(this).text('Loading...').attr('disabled', true);

                $.ajax({
                    url: 'inc/blog-fetch.php',
                    type: 'GET',
                    data: { page: page },
                    success: function(response) {
                        if (response.trim() === 'NO_MORE') {
                            $('#load-more-btn-container').fadeOut();
                        } else {
                            $('#blog-container').append(response);
                            page++;
                            loading = false;
                            $('#load-more-btn').text('Load More Posts').removeAttr('disabled');
                        }
                    },
                    error: function() {
                        loading = false;
                        $('#load-more-btn').text('Load More Posts').removeAttr('disabled');
                        alert('Something went wrong. Please try again.');
                    }
                });
            });
        });
    </script>
    </section>

    <!-- CTA Strip -->
    <section class="bg-[#0086c9] wavy-strip py-16 px-4 md:px-8 text-white">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8 px-4">
            <div class="text-center md:text-left">
                <h3 class="font-serif text-3xl md:text-4xl mb-2 font-medium">We Are Here To Help!</h3>
                <p class="text-white/80 font-light text-[15px] md:text-[16px]">Contact us today to learn how we can help
                    you feel your best!</p>
            </div>
            <div class="text-center md:text-right">
                <p class="font-serif text-3xl md:text-4xl font-medium">Call <a href="tel:+16319568354"
                        class="hover:text-[#0e3a5f] transition">+1 (631) 956-8354</a></p>
            </div>
            <a href="contact"
                class="bg-white text-[#0086c9] px-8 py-3 text-[11px] font-bold tracking-[0.15em] uppercase hover:bg-[#0e3a5f] hover:text-white transition-all flex items-center gap-2">Contact
                Us <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" />
                </svg></a>
        </div>
        </div>
    </section>

    <?php include 'inc/footer.php'; ?>


    <script src="assets/js/global-init.js"></script>
</body>

</html>
