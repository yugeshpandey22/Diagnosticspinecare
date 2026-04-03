<?php
include_once "back-end/config.php";
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/* CATEGORY */
if ($id > 0) {
    $catQ = mysqli_query($conn, "SELECT * FROM categories WHERE id=$id AND status=1");
    $category = mysqli_fetch_assoc($catQ);

    if (!$category) {
        die("Category Not Found");
    }
    
    /* SERVICES */
    $servicesQ = mysqli_query($conn, "SELECT * FROM services WHERE category_id=$id AND status=1 ORDER BY id DESC");
} else {
    $category = ['name' => 'All Services'];
    /* SERVICES */
    $servicesQ = mysqli_query($conn, "SELECT * FROM services WHERE status=1 ORDER BY id DESC");
}
?>
<?php 
$pageTitle = htmlspecialchars($category['name']) . ' - Diagnostic Spine Care';
ob_start(); ?>
    <style>
        .hero-banner {
            background-color: #005fa9;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="20" viewBox="0 0 100 20"><path d="M0 10 Q 25 20 50 10 T 100 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>');
            background-repeat: repeat;
        }

        .wavy-bg {
            background-color: #0086c9;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="20" viewBox="0 0 100 20"><path d="M0 10 Q 25 20 50 10 T 100 10" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="0.5"/></svg>');
        }

        .nav-link-active {
            border-bottom: 2px solid white;
        }

        .service-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .aspect-card {
            aspect-ratio: 4/3.1;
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
            <h1 class="font-serif text-4xl md:text-6xl font-medium tracking-tight"><?= $category['name'] ?></h1>
        </div>
    </section>

    <!-- Service Grid Section -->
    <section class="py-20 md:py-24 px-4 sm:px-12 lg:px-24 bg-white">
        <div class="max-w-[1280px] mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">

            <?php if (mysqli_num_rows($servicesQ) > 0) { ?>
                <?php while ($srv = mysqli_fetch_assoc($servicesQ)) { ?>

                    <a href="<?= create_slug($srv['services_name']) ?>"
                        class="service-card bg-white overflow-hidden shadow-sm border border-gray-50 flex flex-col">

                        <div class="aspect-card overflow-hidden">
                            <?php 
                            $srv_imgs = array_filter(array_map('trim', explode(',', $srv['images'])));
                            $srv_main = !empty($srv_imgs) ? $srv_imgs[0] : '';
                            ?>
                            <img src="back-end/uploads/services/<?= htmlspecialchars($srv_main) ?>"
                                class="w-full h-full object-cover" alt="<?= htmlspecialchars($srv['services_name']) ?>">
                        </div>

                        <div
                            class="bg-[#0086c9] text-white py-5 px-6 text-center text-[12px] md:text-[13px] font-bold tracking-wide uppercase leading-tight min-h-[90px] flex items-center justify-center">
                            <?= htmlspecialchars($srv['services_name']) ?>
                        </div>

                    </a>

                <?php } ?>
            <?php } else { ?>
                <div class="col-span-3 text-center text-gray-500 text-xl">
                    No Services Available
                </div>
            <?php } ?>

        </div>
    </section>

    <!-- CTA Strip -->
    <section class="wavy-bg py-16 px-4 md:px-8 text-white">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8 px-4">
            <div class="text-center md:text-left">
                <h3 class="font-serif text-3xl md:text-4xl mb-2 font-medium">We Are Here To Help!</h3>
                <p class="text-white/80 font-light text-[15px] md:text-[16px]">Contact us today to learn how we can help
                    you feel your best!</p>
            </div>
            <div class="flex flex-col md:flex-row items-center gap-8 lg:gap-16">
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

    <!-- Footer -->
    <?php include 'inc/footer.php'; ?>


    <script src="assets/js/global-init.js"></script>
</body>

</html>