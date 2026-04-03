<?php
include_once "inc/blog-functions.php";

$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : '';
$blog = getBlogBySlug($conn, $slug);

if (!$blog) {
    header("Location: blog.php");
    exit();
}

$description = injectHeadingIds($blog['description']);
$toc = generateTOC($blog['description']);
$relatedBlogs = getRelatedBlogs($conn, $blog['tags'], $blog['id']);
$thumb = !empty($blog['thumbnail']) ? "back-end/uploads/blogs/" . $blog['thumbnail'] : "https://placehold.co/1200x800?text=Blog+Header+Image";
?>
<?php 
$pageTitle = htmlspecialchars($blog['meta_title'] ?: $blog['blogs_title']) . ' - Diagnostic Spine Care';
ob_start(); ?>
    <meta name="description" content="<?= htmlspecialchars($blog['meta_description'] ?: getBlogPostExcerpt($blog['description'])) ?>">
    <link rel="canonical" href="https://diagnosticspinecare.com/<?= $blog['slug'] ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars($blog['blogs_title']) ?>">
    <meta property="og:description" content="<?= htmlspecialchars(getBlogPostExcerpt($blog['description'])) ?>">
    <meta property="og:image" content="https://diagnosticspinecare.com/<?= $thumb ?>">
    <meta property="og:url" content="https://diagnosticspinecare.com/<?= $blog['slug'] ?>">
    <meta property="og:type" content="article">

    <style>
        .watermark { opacity: 0.03; pointer-events: none; }
        .cta-gradient { background: linear-gradient(135deg, #0e3a5f 0%, #0086c9 100%); }
        .faq-content { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; }
        .faq-item.active .faq-content { max-height: 500px; }
        .faq-item.active .faq-icon { transform: rotate(180deg); }
        
        /* CMS Content Typography */
        .cms-content h2 { font-size: 2rem; margin-top: 2.5rem; margin-bottom: 1.25rem; font-family: 'Playfair Display', serif; color: #0e3a5f; scroll-margin-top: 120px; }
        .cms-content h3 { font-size: 1.5rem; margin-top: 2rem; margin-bottom: 1rem; font-family: 'Playfair Display', serif; color: #0e3a5f; scroll-margin-top: 120px; }
        .cms-content p { margin-bottom: 1.5rem; line-height: 1.8; color: #4b5563; font-weight: 300; font-size: 17px; }
        .cms-content ul { list-style-type: disc; margin-left: 1.5rem; margin-bottom: 1.5rem; color: #4b5563; }
        .cms-content li { margin-bottom: 0.5rem; line-height: 1.6; }
        .cms-content strong { font-weight: 700; color: #111827; }

        html { scroll-behavior: smooth; }
    </style>
<?php 
$extraHead = ob_get_clean();
include 'inc/head.php'; 
?>

<body class="text-[#1a1a1a] bg-white overflow-x-hidden">

    <?php include 'inc/header.php'; ?>

    <!-- Hero Section -->
    <section class="grid grid-cols-1 md:grid-cols-2">
        <div class="h-[400px] md:h-[600px] overflow-hidden">
            <img src="<?= $thumb ?>" alt="<?= htmlspecialchars($blog['blogs_title']) ?>"
                class="w-full h-full object-cover">
        </div>
        <div class="bg-white flex flex-col justify-center px-10 py-16 md:px-24 relative overflow-hidden">
            <div class="absolute inset-0 flex items-center justify-center watermark">
                <img src="https://diagnosticspinecare.com/images/footer-log.png" alt="Watermark" class="w-[80%] h-auto">
            </div>
            <div class="relative z-10 text-center md:text-left">
                <p class="text-[#0086c9] text-xs font-bold tracking-[0.25em] uppercase mb-4">
                    <?= !empty($blog['tags']) ? explode(',', $blog['tags'])[0] : 'Wellness' ?>
                </p>
                <h1 class="font-serif text-[#0e3a5f] text-4xl md:text-[50px] font-medium leading-[1.1] mb-8">
                    <?= htmlspecialchars($blog['blogs_title']) ?>
                </h1>
                <div
                    class="flex flex-wrap items-center justify-center md:justify-start gap-6 text-[11px] font-bold tracking-widest text-gray-400 uppercase">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#0086c9]" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" />
                        </svg>
                        <?= date('M d, Y', strtotime($blog['created_at'])) ?>
                    </span>
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#0086c9]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd" />
                        </svg>
                        Dr. Diagnostic Spine Care
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Area -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-16">

            <!-- Left Sticky Sidebar (TOC) -->
            <aside class="lg:col-span-4 lg:sticky lg:top-32 h-fit space-y-12 order-2 lg:order-1">
                <?php if (!empty($toc)): ?>
                <div class="bg-[#f9f9f9] p-8 shadow-sm border-t-4 border-[#0086c9]">
                    <h3 class="font-serif text-[#0e3a5f] text-2xl mb-8 font-medium">Table of Contents</h3>
                    <nav class="space-y-4">
                        <?php foreach ($toc as $item): ?>
                        <a href="#<?= $item['slug'] ?>" class="block text-sm font-medium text-gray-500 hover:text-[#0086c9] transition flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-[#0086c9]/30 rounded-full"></span>
                            <?= $item['title'] ?>
                        </a>
                        <?php endforeach; ?>
                    </nav>
                </div>
                <?php endif; ?>

                <div class="bg-gray-50 p-8 shadow-sm">
                    <h3 class="font-serif text-[#0e3a5f] text-2xl mb-6 font-medium">Have a Question?</h3>
                    <form class="space-y-4 ajax-enquiry-form">
                        <input type="text" name="name" required placeholder="Full Name" class="w-full px-4 py-3 border border-gray-200 text-sm focus:outline-none focus:border-[#0086c9]">
                        <input type="tel" name="phone" required 
minlength="10"
maxlength="15"
pattern="[0-9]{10,15}"
inputmode="numeric"  
oninput="this.value=this.value.replace(/[^0-9]/g,'')" 
placeholder="Phone Number"
class="w-full px-4 py-3 border border-gray-200 text-sm focus:outline-none focus:border-[#0086c9]">
                        <textarea name="concern" required rows="4" placeholder="Your Concern" class="w-full px-4 py-3 border border-gray-200 text-sm focus:outline-none focus:border-[#0086c9] resize-none"></textarea>
                        <button type="submit" class="w-full bg-[#0b5ca1] text-white py-4 font-bold text-xs tracking-[0.2em] uppercase hover:bg-[#0e3a5f] transition">Submit</button>
                    </form>
                </div>

               
            </aside>

            <!-- Right Main Content -->
            <main class="lg:col-span-8 order-1 lg:order-2">
                <div class="cms-content">
                    <?= $description ?>
                </div>

                <!-- Doctor Info CTA -->
                <div class="bg-[#f0f7fb] p-10 md:p-14 flex flex-col md:flex-row items-center gap-12 mt-24">
                    <div class="w-40 h-40 md:w-56 md:h-56 rounded-full overflow-hidden flex-shrink-0 shadow-xl border-4 border-white">
                        <img src="assets/anilpatil.jpeg" alt="Dr. Diagnostic Spine Care" class="w-full h-full object-cover">
                    </div>
                    <div class="text-center md:text-left flex-1">
                        <p class="text-[#0086c9] text-xs font-black uppercase tracking-[0.3em] mb-3">About The Author</p>
                        <h4 class="font-serif text-[#0e3a5f] text-3xl mb-6 font-medium">Dr. Anil Patil </h4>
                        <p class="text-gray-500 text-[15px] font-light leading-relaxed mb-8">
                            Diagnostic Spine Care is dedicated to providing compassionate, evidence-based care to help patients find relief and return to their active lives.
                        </p>
                        <a href="contact.php" class="inline-block bg-[#0e3a5f] text-white px-10 py-4 font-bold text-xs tracking-[0.2em] uppercase hover:bg-[#0086c9] transition shadow-lg">Book An Appointment</a>
                    </div>
                </div>
            </main>
        </div>
    </section>

    <!-- Related Blogs Section -->
    <?php if (!empty($relatedBlogs)): ?>
    <section class="py-24 bg-[#f9f9f9] px-4">
        <div class="max-w-7xl mx-auto">
            <h2 class="font-serif text-[#0e3a5f] text-4xl text-center mb-16 font-medium">Keep Reading</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <?php foreach ($relatedBlogs as $rb): ?>
                    <?php 
                    $rbThumb = !empty($rb['thumbnail']) ? "back-end/uploads/blogs/" . $rb['thumbnail'] : "https://placehold.co/800x500?text=Blog";
                    $rbExcerpt = getBlogPostExcerpt($rb['description'], 100);
                    ?>
                    <a href="<?= $rb['slug'] ?>" class="group bg-white overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500">
                        <div class="aspect-[16/10] overflow-hidden">
                            <img src="<?= $rbThumb ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                        </div>
                        <div class="p-8">
                            <p class="text-[10px] font-bold tracking-[0.2em] text-[#0086c9] uppercase mb-4"><?= date('M d, Y', strtotime($rb['created_at'])) ?></p>
                            <h4 class="font-serif text-xl text-[#0e3a5f] group-hover:text-[#0086c9] transition mb-4"><?= htmlspecialchars($rb['blogs_title']) ?></h4>
                            <p class="text-gray-400 text-[13px] font-light leading-relaxed"><?= $rbExcerpt ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Contact Strip -->
    <section class="bg-[#0086c9] py-16 text-white text-center">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="text-center md:text-left">
                <h3 class="font-serif text-4xl mb-3 font-medium">We Are Here To Help!</h3>
                <p class="text-base opacity-90 max-w-xl font-light">Contact us today to learn how we can help you feel your best!</p>
            </div>
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="text-center md:text-right">
                    <p class="text-xs uppercase tracking-[0.2em] opacity-80 mb-1 font-bold">Direct Line</p>
                    <p class="font-serif text-4xl"><a href="tel:+16319568354" class="hover:text-white/80 transition">+1 (631) 956-8354</a></p>
                </div>
                <a href="contact" class="bg-white text-[#0086c9] px-14 py-5 text-[12px] font-black tracking-[0.25em] hover:bg-[#0e3a5f] hover:text-white transition shadow-2xl uppercase">Contact Us</a>
            </div>
        </div>
    </section>
 
    <?php include 'inc/footer.php'; ?>

    <script src="assets/js/global-init.js"></script>
</body>

</html>