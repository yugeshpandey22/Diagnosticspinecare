<?php
include_once "back-end/config.php";
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$srvQ = mysqli_query($conn, "SELECT * FROM services WHERE id=$id AND status=1");
$service = mysqli_fetch_assoc($srvQ);

if (!$service) {
    die("Service Not Found");
}

// Get Next/Prev for the bar
$prevQ = mysqli_query($conn, "SELECT * FROM services WHERE id < $id AND status=1 ORDER BY id DESC LIMIT 1");
$nextQ = mysqli_query($conn, "SELECT * FROM services WHERE id > $id AND status=1 ORDER BY id ASC LIMIT 1");
$prevSrv = mysqli_fetch_assoc($prevQ);
$nextSrv = mysqli_fetch_assoc($nextQ);

// Process images gallery
$images_raw = $service['images'] ?? '';
// Split by comma, trim, and remove empty values
$images_arr = array_filter(array_map('trim', explode(',', $images_raw)));
$images_arr = array_values($images_arr); // Re-index array

// First image = main image. Fallback to thumbnail if images is empty.
$main_image = !empty($images_arr) ? $images_arr[0] : (!empty($service['thumbnail']) ? $service['thumbnail'] : '');

// Remaining images = gallery thumbnails
$gallery_images = array_slice($images_arr, 1);
?>
<?php 
$pageTitle = htmlspecialchars($service['meta_title']) . ' - Diagnostic Spine Care';
ob_start(); ?>
    <meta name="description" content="<?= htmlspecialchars($service['meta_description']) ?>">
    <style>
        .cta-gradient {
            background: linear-gradient(135deg, #0e3a5f 0%, #0086c9 100%);
        }

        /* CMS Content Typography */
        .cms-content h1 { font-size: 2.5rem; margin-bottom: 1.5rem; font-family: 'Playfair Display', serif; color: #0e3a5f; }
        .cms-content h2 { font-size: 2rem; margin-top: 2rem; margin-bottom: 1rem; font-family: 'Playfair Display', serif; color: #0e3a5f; }
        .cms-content h3 { font-size: 1.5rem; margin-top: 1.5rem; margin-bottom: 1rem; color: #0e3a5f; }
        .cms-content p { margin-bottom: 1.25rem; line-height: 1.8; color: #4b5563; }
        .cms-content ul { list-style-type: disc; margin-left: 1.5rem; margin-bottom: 1.5rem; }
        .cms-content ol { list-style-type: decimal; margin-left: 1.5rem; margin-bottom: 1.5rem; }
        .cms-content li { margin-bottom: 0.5rem; line-height: 1.6; color: #4b5563; }
        .cms-content strong { font-weight: 700; color: #111827; }
        .cms-content a { color: #0086c9; text-decoration: underline; }

        /* Gallery Styles */
        .gallery-thumbnail {
            transition: all 0.3s ease;
            position: relative;
        }
        .gallery-thumbnail::after {
            content: '';
            position: absolute;
            inset: 0;
            border: 3px solid transparent;
            transition: border-color 0.3s ease;
            pointer-events: none;
        }
        .gallery-thumbnail.active::after {
            border-color: #0086c9;
        }
        .gallery-thumbnail:hover {
            opacity: 0.8;
        }
        #main-display-image {
            transition: opacity 0.3s ease;
        }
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
            <img src="back-end/uploads/services/<?= htmlspecialchars($main_image) ?>"
                alt="<?= htmlspecialchars($service['services_name']) ?>" class="w-full h-full object-cover">
        </div>
        <div class="bg-white flex flex-col justify-center px-10 py-16 md:px-20">
            <h1 class="font-serif text-[#0e3a5f] text-4xl md:text-6xl font-medium leading-tight mb-10">
                <?= htmlspecialchars($service['services_name']) ?>
            </h1>
            <div class="flex items-center gap-4 text-[#0086c9]">
                <svg class="w-10 h-10 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M19 14l-7 7-7-7m14-8l-7 7-7-7">
                    </path>
                </svg>
            </div>
        </div>
    </section>

    <!-- Content Area -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-16">

            <!-- Left Sidebar -->
            <aside class="lg:col-span-4">
                <div class="lg:sticky lg:top-32 space-y-8">
                    <!-- Thumbnail Preview -->
                    <?php if ($service['thumbnail']) { ?>
                        <div class="overflow-hidden shadow-lg border-4 border-white">
                            <img src="back-end/uploads/services/<?= htmlspecialchars($service['thumbnail']) ?>" 
                                 class="w-full h-auto" alt="Service Thumbnail">
                        </div>
                    <?php } ?>

                    <div class="bg-[#f9f9f9] p-8 shadow-sm border-t-4 border-[#0086c9]">
                    <h3 class="font-serif text-[#0e3a5f] text-2xl mb-8 font-medium">Have a question?</h3>
                    <form class="space-y-6 ajax-enquiry-form">
                        <div class="space-y-1">
                            <input type="text" name="name" required placeholder="Full Name"
                                class="w-full px-4 py-3 border border-gray-200 focus:outline-none focus:border-[#0086c9] bg-white text-sm">
                        </div>
                        <div class="space-y-1">
                            <input type="tel" name="phone" required placeholder="Phone Number" minlength="10" maxlength="15" pattern="[0-9]{10,15}" inputmode="numeric"
oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                                class="w-full px-4 py-3 border border-gray-200 focus:outline-none focus:border-[#0086c9] bg-white text-sm">
                        </div>
                        <div class="space-y-1">
                            <select name="insurance" required
                                class="w-full px-4 py-3 border border-gray-200 focus:outline-none focus:border-[#0086c9] bg-white text-sm text-gray-400 appearance-none bg-[url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'%23999\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 9l-7 7-7-7\'/></svg>')] bg-[length:20px] bg-[right_1rem_center] bg-no-repeat">
                                <option value="" disabled selected>--Select Insurance--</option>

<option value="1199 national benefit">1199 national benefit</option>
<option value="Aetna">Aetna</option>
<option value="Cigna">Cigna</option>
<option value="Empire blue cross blue shield">Empire blue cross blue shield</option>
<option value="Empire plan">Empire plan (We are out of network - $1250 yearly deductible)</option>
<option value="GHI / EmblemHealth">GHI / Emblem Health</option>
<option value="Medicare / medicaid">Medicare / medicaid (Medicaid as secondary only)</option>
<option value="Oxford">Oxford</option>
<option value="UnitedHealthcare">United Healthcare</option>
<option value="Workers comp">Workers comp</option>
<option value="No fault">No fault</option>
<option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <textarea name="concern" required rows="4" placeholder="Write your pain concern"
                                class="w-full px-4 py-3 border border-gray-200 focus:outline-none focus:border-[#0086c9] bg-white text-sm resize-none"></textarea>
                        </div>
                        <div class="pt-2">
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <div class="relative flex items-center mt-1">
                                    <input type="checkbox" required
                                        class="w-5 h-5 rounded border-gray-200 text-[#0086c9] focus:ring-[#0086c9] cursor-pointer">
                                </div>
                                <span
                                    class="text-[10px] text-gray-400 font-light leading-snug group-hover:text-gray-600 transition uppercase tracking-tighter">
                                    by providing a telephone number and submitting the form you are consenting to be
                                    contacted by sms text message from diagnostic spine care. message frequency may
                                    vary. message & data rates may apply. reply stop to opt-out of further messaging.
                                    reply help for more information. see our <a href="privacy-policy"
                                        class="text-[#0086c9] hover:underline font-bold">privacy policy</a>
                                </span>
                            </label>
                        </div>
                        <button type="submit"
                            class="w-full bg-[#0086c9] text-white py-4 font-bold text-xs tracking-[0.2em] uppercase hover:bg-[#0e3a5f] transition shadow-lg">Submit</button>
                    </form>
                </div>

                
                </div>
            </aside>

            <!-- Right Content -->
            <main class="lg:col-span-8 space-y-12">
                <!-- Main Image -->
                <div class="overflow-hidden shadow-2xl bg-gray-100">
                    <img id="main-display-image" src="back-end/uploads/services/<?= htmlspecialchars($main_image) ?>" alt="<?= htmlspecialchars($service['services_name']) ?>"
                        class="w-full h-auto min-h-[400px] object-cover">
                </div>

                <!-- Image Gallery -->
                <?php if (!empty($images_arr)) { ?>
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
                        <?php foreach ($images_arr as $index => $g_img) { 
                            $isActive = ($g_img === $main_image);
                        ?>
                            <div class="gallery-thumbnail aspect-square overflow-hidden shadow-md border-2 border-white cursor-pointer <?= $isActive ? 'active' : '' ?>"
                                 data-large-src="back-end/uploads/services/<?= htmlspecialchars($g_img) ?>">
                                <img src="back-end/uploads/services/<?= htmlspecialchars($g_img) ?>" 
                                     class="w-full h-full object-cover">
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <!-- Description -->
                <div class="overflow-hidden shadow-2xl service-description p-8 bg-white">
                    <div class="cms-content max-w-none">
                        <?= $service['description'] ?>
                    </div>
                </div>
            </main>
        </div>
    </section>

    <!-- Previous Next Bar -->
    <section class="bg-[#0e3a5f] text-white border-t border-white/10">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-stretch">
            <?php if ($prevSrv) { ?>
                <a href="<?= create_slug($prevSrv['services_name']) ?>" class="flex-1 px-10 py-12 flex items-center justify-between hover:bg-white/5 transition group">
                    <div class="flex items-center gap-6">
                        <svg class="w-8 h-8 opacity-20 group-hover:opacity-100 transition" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.3em] font-black opacity-40 mb-1">Previous Treatment
                            </p>
                            <h4 class="font-serif text-xl sm:text-2xl font-medium"><?= htmlspecialchars($prevSrv['services_name']) ?></h4>
                        </div>
                    </div>
                </a>
            <?php } else { ?>
                <div class="flex-1 px-10 py-12"></div>
            <?php } ?>

            <div class="hidden md:block w-px bg-white/10"></div>

            <?php if ($nextSrv) { ?>
                <a href="<?= create_slug($nextSrv['services_name']) ?>"
                    class="flex-1 px-10 py-12 flex items-center justify-between text-right hover:bg-white/5 transition group">
                    <div class="flex items-center gap-6 flex-row-reverse w-full">
                        <svg class="w-8 h-8 opacity-20 group-hover:opacity-100 transition" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.3em] font-black opacity-40 mb-1">Next Treatment</p>
                            <h4 class="font-serif text-xl sm:text-2xl font-medium"><?= htmlspecialchars($nextSrv['services_name']) ?></h4>
                        </div>
                    </div>
                </a>
            <?php } else { ?>
                <div class="flex-1 px-10 py-12"></div>
            <?php } ?>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="cta-gradient py-20 text-white">
        <div
            class="max-w-7xl mx-auto px-6 flex flex-col lg:flex-row items-center justify-between gap-12 text-center lg:text-left">
            <div>
                <h3 class="font-serif text-4xl md:text-5xl mb-4 font-medium">We Are Here To Help!</h3>
                <p class="text-base sm:text-lg opacity-80 font-light max-w-xl">Contact us today to learn how we can help
                    you feel your best!</p>
            </div>
            <div class="flex flex-col md:flex-row items-center gap-10">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.25em] opacity-60 font-black mb-2">Direct Line</p>
                    <p class="font-serif text-4xl md:text-5xl"><a href="tel:+16319568354"
                            class="hover:text-white/80 transition">+1 (631) 956-8354</a></p>
                </div>
                <a href="contact.php"
                    class="bg-white text-[#0e3a5f] px-12 py-5 text-[12px] font-black tracking-[0.3em] uppercase hover:bg-[#0e3a5f] hover:text-white transition shadow-2xl">Contact
                    Us</a>
            </div>
        </div>
    </section>


    <?php include 'inc/footer.php'; ?>
    <script src="assets/js/global-init.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mainImage = document.getElementById('main-display-image');
            const thumbnails = document.querySelectorAll('.gallery-thumbnail');

            if (mainImage && thumbnails.length > 0) {
                thumbnails.forEach(thumb => {
                    thumb.addEventListener('click', function() {
                        const newSrc = this.getAttribute('data-large-src');
                        
                        // Prevent redundant updates
                        if (mainImage.src.includes(newSrc)) return;

                        // Smooth transition
                        mainImage.style.opacity = '0';
                        
                        setTimeout(() => {
                            mainImage.src = newSrc;
                            mainImage.onload = function() {
                                mainImage.style.opacity = '1';
                            };
                        }, 300);

                        // Update active state
                        thumbnails.forEach(t => t.classList.remove('active'));
                        this.classList.add('active');
                    });
                });
            }
        });
    </script>
</body>

</html>