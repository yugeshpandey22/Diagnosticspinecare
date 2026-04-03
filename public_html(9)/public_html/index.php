<?php 
$pageTitle = 'Interventional Spine & Pain Management - Anil Spine Care Spine & Pain';
ob_start(); ?>
    <style>
        .hero-slide {
            background-size: cover;
            background-position: center;
            min-height: 550px;
        }

        @media (min-width: 768px) {
            .hero-slide {
                min-height: 750px;
            }
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: white !important;
            transition: all 0.3s ease;
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 24px !important;
            font-weight: bold;
        }

        .swiper-pagination-bullet {
            background: white !important;
            opacity: 0.5 !important;
        }

        .swiper-pagination-bullet-active {
            opacity: 1 !important;
            background: #0086c9 !important;
            width: 30px !important;
            border-radius: 5px !important;
        }

        .wavy-bg {
            background-color: #0e3a5f;
            background-image: radial-gradient(circle at 2px 2px, rgba(255, 255, 255, 0.05) 1px, transparent 0);
            background-size: 24px 24px;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<?php 
$extraHead = ob_get_clean();
include 'inc/head.php'; 
?>



<body class="text-[#1a1a1a] bg-white overflow-x-hidden">



    <?php include 'inc/header.php'; ?>



    <?php

    $sliders = mysqli_query($conn, "SELECT * FROM sliders WHERE status=1 ORDER BY id DESC");

    ?>

    <!-- Hero Section -->

    <section class="relative overflow-hidden">

        <div class="swiper heroSwiper">

            <div class="swiper-wrapper">

                <?php while ($row = mysqli_fetch_assoc($sliders)) { ?>



                    <div class="swiper-slide hero-slide flex items-center justify-center text-center px-4"
                        style="background-image: linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)), url('back-end/uploads/<?php echo $row['image']; ?>');">



                        <div class="max-w-4xl mx-auto">



                            <h2 class="text-white font-serif text-3xl md:text-5xl font-medium mb-6 leading-tight">

                                <?php echo $row['title']; ?>

                            </h2>



                            <p
                                class="text-white text-[15px] md:text-lg mb-12 max-w-3xl mx-auto font-light leading-relaxed opacity-90">

                                <?php echo $row['description']; ?>

                            </p>



                            <div class="flex flex-col sm:flex-row items-center justify-center gap-5">

                                <a href="contact.php"
                                    class="bg-[#0086c9] text-white px-8 py-4 rounded-sm font-bold text-xs tracking-[0.2em] hover:bg-white hover:text-[#0e3a5f] transition duration-300 shadow-xl uppercase">

                                    Book An Appointment

                                </a>



                                <!-- <a href="contact.php"

                                    class="bg-transparent border-2 border-white text-white px-8 py-3.5 rounded-sm font-bold text-xs tracking-[0.2em] hover:bg-white hover:text-[#0e3a5f] transition duration-300 flex items-center gap-2 uppercase">

                                    Explore Treatments

                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">

                                        <path d="M7 10l5 5 5-5z" />

                                    </svg>

                                </a> -->

                            </div>



                        </div>

                    </div>



                <?php } ?>



            </div>



            <div class="swiper-button-next hidden md:flex"></div>

            <div class="swiper-button-prev hidden md:flex"></div>

            <div class="swiper-pagination"></div>



        </div>

    </section>



    <!-- Service Cards & Awards -->

    <section class="bg-[#0e3a5f] text-white py-0">

        <div class="max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-4">

            <!-- Left Info Panel -->

            <div class="bg-[#0086c9] p-10 md:p-14 flex flex-col justify-center">

                <h3 class="font-serif text-3xl mb-8 font-medium">Recognized for Excellence in Pain Medicine</h3>

                <div class="w-12 h-1 bg-white mb-8 opacity-30"></div>

                <ul class="space-y-8 text-[13px] leading-relaxed">

                    <li class="flex items-start gap-4">

                        <span class="mt-1 text-white border border-white/50 rounded-full p-1.5 flex-shrink-0"><svg
                                class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">

                                <path d="M10 12l-6-6h12l-6 6z" />

                            </svg></span>

                        <p>Trusted Pain Management Specialists on Long Island</p>

                    </li>

                    <li class="flex items-start gap-4">

                        <span class="mt-1 text-white border border-white/50 rounded-full p-1.5 flex-shrink-0"><svg
                                class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">

                                <path d="M10 12l-6-6h12l-6 6z" />

                            </svg></span>

                        <p>Serving Suffolk County with Advanced Spine Care</p>

                    </li>

                    <li class="flex items-start gap-4">

                        <span class="mt-1 text-white border border-white/50 rounded-full p-1.5 flex-shrink-0"><svg
                                class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">

                                <path d="M10 12l-6-6h12l-6 6z" />

                            </svg></span>

                        <p>Leader in Minimally Invasive Pain Treatments</p>

                    </li>

                    <li class="flex items-start gap-4">

                        <span class="mt-1 text-white border border-white/50 rounded-full p-1.5 flex-shrink-0"><svg
                                class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">

                                <path d="M10 12l-6-6h12l-6 6z" />

                            </svg></span>

                        <p>Patient-Centered, Evidence-Based Approach</p>

                    </li>

                </ul>

            </div>



            <!-- Cards Grid -->

            <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-3">

                <div class="relative group h-[550px] overflow-hidden">

                    <img src="assets/spinecare-know-more-img.webp"
                        class="w-full h-full object-cover transition duration-1000 scale-105 group-hover:scale-100">

                    <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition duration-500"></div>

                   

                </div>

                <div class="relative group h-[550px] overflow-hidden border-x border-white/10">

                    <img src="assets/treatmen-img.webp"
                        class="w-full h-full object-cover transition duration-1000 scale-105 group-hover:scale-100">

                    <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition duration-500"></div>

                    

                </div>

                <div class="relative group h-[550px] overflow-hidden">

                    <img src="assets/conditions-img.webp"
                        class="w-full h-full object-cover transition duration-1000 scale-105 group-hover:scale-100">

                    <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition duration-500"></div>

                    

                </div>

            </div>

        </div>



        <!-- Awards Logos -->

        <!-- <div class="bg-[#0086c9] py-4 px-4 ">

            <div class="max-w-7xl mx-auto flex flex-wrap justify-center items-center gap-16 sm:gap-32 opacity-90">

                <img src="https://placehold.co/220x60/white/0e3a5f?text=CASTLE+CONNOLLY"

                    class="h-10 sm:h-14 w-auto grayscale contrast-125">

                <img src="https://placehold.co/220x60/white/0e3a5f?text=Newsday"

                    class="h-9 sm:h-11 w-auto grayscale contrast-125">

                <img src="https://placehold.co/220x60/white/0e3a5f?text=NEW+YORK"

                    class="h-10 sm:h-14 w-auto grayscale contrast-125">

            </div>

        </div> -->

    </section>



    <!-- Video Section -->

    <!-- <section class="bg-[#1c1c1c] pt-28 md:px-0">

        <div class="max-w-7xl mx-auto relative group">

            <div id="video-placeholder" class="relative overflow-hidden cursor-pointer" onclick="loadVideo()">

                <img src="assets/new.webp" alt="Clinic Team" class="w-full aspect-video object-cover">

                <div class="absolute inset-0 bg-black/35 flex items-center justify-center">

                    <button

                        class="w-20 h-20 sm:w-28 sm:h-28 bg-white/20 hover:bg-white/40 border-[3px] border-white rounded-full flex items-center justify-center transition-all duration-300 group hover:scale-110 pointer-events-none">

                        <svg class="w-10 h-10 sm:w-14 sm:h-14 text-white translate-x-1.5" fill="currentColor"

                            viewBox="0 0 24 24">

                            <path d="M8 5v14l11-7z" />

                        </svg>

                    </button>

                </div>

            </div>

            <div id="video-player" class="relative hidden w-full aspect-video">



            </div>



        </div>

    </section> -->


    <section class="bg-[#1c1c1c] w-full">

        <div class="relative w-full aspect-[19/7] flex items-center justify-center bg-black">

            <video class="w-full h-full object-contain" autoplay muted loop playsinline>

                <source src="assets/banner.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>

        </div>

    </section>
    <!-- Pain Conditions Section -->

    <section class=" py-10 bg-[#fff] px-4 text-center">

        <div class="max-w-5xl mx-auto">

            <h2 class="font-serif text-white text-3xl md:text-5xl text-[#303030] mb-8 font-medium">Pain Conditions We

                Treat</h2>

            <div class="w-24 h-1 bg-[#0086c9] mx-auto mb-2 opacity-80"></div>

            <p class=" text-base text-[#303030] sm:text-[20px] leading-extraloose mb-6 max-w-3xl mx-auto font-light">

                We diagnose and treat both acute and chronic pain conditions affecting the spine, joints, and nervous

                system. Our goal is to reduce inflammation, relieve nerve irritation, and restore functional movement.

            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-5">

                <a href="contact"
                    class="bg-[#0086c9] text-white px-12 py-4 text-[11px] font-bold tracking-[0.2em] hover:bg-[#0e3a5f] transition duration-300 shadow-xl uppercase">

                   Contact Us Today</a>

               
            </div>

        </div>

    </section>



    <!-- Our Approach to Pain Management Section -->

    <section class="py-28 px-4 sm:px-6 lg:px-8 bg-[#fafafa]">

        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">

            <div class="order-2 lg:order-1">

                <h2 class="font-serif text-3xl md:text-5xl text-[#1a1a1a] mb-14 font-medium">Our Approach to Pain

                    Management</h2>

                <ul class="space-y-7 text-gray-500 text-[15px] sm:text-[17px] leading-relaxed font-light">

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Comprehensive diagnostic evaluation to identify the true source of pain</p>

                    </li>

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Personalized treatment plans tailored to each patient</p>

                    </li>

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Minimally invasive procedures to reduce recovery time</p>

                    </li>

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Image-guided precision techniques for improved safety and results</p>

                    </li>

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Focus on restoring mobility and improving quality of life</p>

                    </li>

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Compassionate care delivered with dignity and respect</p>

                    </li>

                </ul>

            </div>

            <div class="order-1 lg:order-2 relative group overflow-hidden">
                <div
                    class="absolute top-0 right-0 md:-top-8 md:-right-8 w-full h-full border-[12px] border-gray-100 -z-10 transition duration-700 group-hover:translate-x-2 group-hover:-translate-y-2">
                </div>

                <img src="assets/pain-management.webp" alt="Back Pain Support"
                    class="w-full h-auto shadow-2xl rounded-sm">
            </div>

        </div>

    </section>



    <!-- Our Mission Section -->

    <section class="py-28 px-4 sm:px-6 lg:px-8 bg-[#fdfdfd]">

        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">

            <div class="relative group">

                <div
                    class="absolute inset-0 border-[8px] border-[#0086c9] translate-x-6 translate-y-6 -z-10 transition duration-700 group-hover:-translate-x-2 group-hover:-translate-y-2">

                </div>

                <img src="assets/Commitment.webp" alt="Patient Wellness" class="w-full h-auto shadow-2xl">

                <div
                    class="absolute -bottom-16 -left-16 w-56 h-56 bg-[radial-gradient(#0e3a5f_1.5px,transparent_1.5px)] [background-size:18px_18px] opacity-15 hidden md:block">

                </div>

            </div>

            <div class="lg:pl-20">

                <h2 class="font-serif text-3xl md:text-5xl text-[#1a1a1a] mb-14 font-medium">Our Commitment to Better

                    Outcomes</h2>
                     

                <ul class="space-y-7 text-gray-500 text-[15px] sm:text-[17px] leading-relaxed font-light mb-16">

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Practice evidence-based interventional pain medicine</p>

                    </li>

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Utilize advanced imaging and precision-guided therapies</p>

                    </li>

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Continuously adopt the latest medical innovations.</p>

                    </li>

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Reduce reliance on long-term opioid medications.</p>

                    </li>

                    <li class="flex items-start gap-5">

                        <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>Help patients regain independence and daily function.</p>

                    </li>

                </ul>

                <a href="contact.php"
                    class="inline-block bg-[#0086c9] text-white px-14 py-4 text-[11px] font-bold tracking-[0.2em] hover:bg-[#0e3a5f] transition shadow-2xl uppercase">Contact

                    us Today</a>

            </div>

        </div>

    </section>


   <section class="w-full bg-gray-50 py-12">
    <div class="max-w-6xl mx-auto px-4">

        <h2 class="text-3xl md:text-4xl font-semibold text-center text-gray-900">
            Our Achievements
        </h2>

        <p class="text-center text-gray-500 mt-2">
            Highlights that make us proud
        </p>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Card 1 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                <div class="h-56 w-full overflow-hidden">
                    <img src="assets/spinecare1.png"
                        alt="Achievement 1"
                        class="achievement-img cursor-pointer h-full w-full object-cover hover:scale-105 transition duration-300">
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                <div class="h-56 w-full overflow-hidden">
                    <img src="assets/spinecare2.png"
                        alt="Achievement 2"
                        class="achievement-img cursor-pointer h-full w-full object-cover hover:scale-105 transition duration-300">
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                <div class="h-56 w-full overflow-hidden">
                    <img src="assets/spinecare3.png"
                        alt="Achievement 3"
                        class="achievement-img cursor-pointer h-full w-full object-cover hover:scale-105 transition duration-300">
                </div>
            </div>

        </div>

    </div>
</section>
 <!-- GALLERY SECTION (ONLY IMAGES) -->
    <section class="py-14 bg-gray-100 overflow-hidden">
        <div class="max-w-6xl mx-auto px-4">

            <!-- 🔹 Top Heading -->
            <div class="text-center mb-10">
                 <h2 class="font-serif text-3xl md:text-5xl mb-6 font-medium">
                Gallery
            </h2>
               
            </div>

            <div class="relative">

                <!-- Prev -->
                <button id="prevBtn"
                    class="absolute left-2 top-1/2 -translate-y-1/2 z-10 h-11 w-11 rounded-full border border-gray-300 bg-white shadow-md grid place-items-center hover:bg-gray-200 transition">
                    ‹
                </button>

                <!-- Next -->
                <button id="nextBtn"
                    class="absolute right-2 top-1/2 -translate-y-1/2 z-10 h-11 w-11 rounded-full border border-gray-300 bg-white shadow-md grid place-items-center hover:bg-gray-200 transition">
                    ›
                </button>

                <!-- Viewport -->
                <div class="overflow-hidden">
                    <div id="sliderTrack" class="flex gap-4 transition-transform duration-500 ease-in-out">

                        <!-- Slides -->
                        <div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/gallery2.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
<div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/gallery9.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
                        <div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/spinecare-gallery3.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
<div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/gallery8.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
                        <div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/gallery1.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
<div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/gallery7.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
                        <div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/spinecare-gallery5.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>

                        <div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/spinecare-gallery6.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
<div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/gallery5.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
                        <div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/spinecare-gallery7.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
<div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/spinecare-gallery2.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
                        <div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/gallery4.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
<div class="slide w-[85%] sm:w-[48%] lg:w-[32%] shrink-0 rounded-2xl overflow-hidden">
                            <img src="assets/gallery3.jpeg" class="w-full aspect-[4/5] object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        (() => {

            const track = document.getElementById("sliderTrack");
            const slides = document.querySelectorAll(".slide");
            const prev = document.getElementById("prevBtn");
            const next = document.getElementById("nextBtn");

            let index = 0;
            let slideWidth;
            const gap = 16;
            const autoplaySpeed = 3000;

            // Clone slides for infinite effect
            slides.forEach(slide => {
                const clone = slide.cloneNode(true);
                track.appendChild(clone);
            });

            function updateWidth() {
                slideWidth = slides[0].getBoundingClientRect().width + gap;
            }

            function moveSlider() {
                track.style.transform = `translateX(-${index * slideWidth}px)`;
            }

            function nextSlide() {
                index++;
                moveSlider();

                if (index >= slides.length) {
                    setTimeout(() => {
                        track.style.transition = "none";
                        index = 0;
                        moveSlider();
                        setTimeout(() => {
                            track.style.transition = "transform 0.5s ease-in-out";
                        }, 50);
                    }, 500);
                }
            }

            function prevSlide() {
                if (index <= 0) {
                    index = slides.length;
                    track.style.transition = "none";
                    moveSlider();
                    setTimeout(() => {
                        track.style.transition = "transform 0.5s ease-in-out";
                        index--;
                        moveSlider();
                    }, 50);
                } else {
                    index--;
                    moveSlider();
                }
            }

            next.addEventListener("click", nextSlide);
            prev.addEventListener("click", prevSlide);

            let auto = setInterval(nextSlide, autoplaySpeed);

            track.addEventListener("mouseenter", () => clearInterval(auto));
            track.addEventListener("mouseleave", () => auto = setInterval(nextSlide, autoplaySpeed));

            window.addEventListener("resize", updateWidth);

            updateWidth();
        })();
    </script>
    <section class="wavy-bg pb-36 pt-10 overflow-hidden text-center text-white relative">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Stars (FIXED) -->


            <h2 class="font-serif text-3xl md:text-5xl mb-14 tracking-wide font-medium">
                What Our Patients Say
            </h2>

            <!-- Carousel Wrapper -->
            <div class="relative max-w-7xl mx-auto px-4" id="testimonial-carousel">
                <div class="flex transition-transform duration-500 ease-in-out gap-8" id="carousel-track">

                    <!-- Testimonial 1 -->
                    <div
                        class="testimonial-card flex-shrink-0 w-full md:w-[calc(50%-16px)] lg:w-[calc(33.333%-21.333px)] px-6">
                        <div
                            class="bg-white/10 backdrop-blur-sm p-10 md:p-14 rounded-3xl border border-white/5 shadow-2xl transition-all duration-500 h-full flex flex-col justify-between">
                            <p class="text-[16px] md:text-[18px] leading-relaxed italic opacity-95 mb-10 font-light">
                                "Dr. Patel truly listens and explains every treatment option clearly. After struggling
                                with chronic back pain for years, I finally found lasting relief."
                            </p>
                            <p class="font-bold text-lg tracking-[0.2em] text-[#0086c9] uppercase">- Denise C.</p>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div
                        class="testimonial-card flex-shrink-0 w-full md:w-[calc(50%-16px)] lg:w-[calc(33.333%-21.333px)] px-6">
                        <div
                            class="bg-white/10 backdrop-blur-sm p-10 md:p-14 rounded-3xl border border-white/5 shadow-2xl transition-all duration-500 h-full flex flex-col justify-between">
                            <p class="text-[16px] md:text-[18px] leading-relaxed italic opacity-95 mb-10 font-light">
                                "The team is professional, compassionate, and efficient. The minimally invasive
                                procedure made a remarkable difference in my daily comfort."
                            </p>
                            <p class="font-bold text-lg tracking-[0.2em] text-[#0086c9] uppercase">- Michael S.</p>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div
                        class="testimonial-card flex-shrink-0 w-full md:w-[calc(50%-16px)] lg:w-[calc(33.333%-21.333px)] px-6">
                        <div
                            class="bg-white/10 backdrop-blur-sm p-10 md:p-14 rounded-3xl border border-white/5 shadow-2xl transition-all duration-500 h-full flex flex-col justify-between">
                            <p class="text-[16px] md:text-[18px] leading-relaxed italic opacity-95 mb-10 font-light">
                                "I was nervous before my first visit, but the staff made me feel completely at ease. My
                                mobility has improved tremendously."
                            </p>
                            <p class="font-bold text-lg tracking-[0.2em] text-[#0086c9] uppercase">- Sarah L.</p>
                        </div>
                    </div>

                    <!-- Testimonial 4 -->
                    <div
                        class="testimonial-card flex-shrink-0 w-full md:w-[calc(50%-16px)] lg:w-[calc(33.333%-21.333px)] px-6">
                        <div
                            class="bg-white/10 backdrop-blur-sm p-10 md:p-14 rounded-3xl border border-white/5 shadow-2xl transition-all duration-500 h-full flex flex-col justify-between">
                            <p class="text-[16px] md:text-[18px] leading-relaxed italic opacity-95 mb-10 font-light">
                                "Highly recommend Diagnostic Spine Care to anyone dealing with neck or joint pain.
                                Excellent care and real results."
                            </p>
                            <p class="font-bold text-lg tracking-[0.2em] text-[#0086c9] uppercase">- Robert K.</p>
                        </div>
                    </div>

                </div>

                <!-- Navigation Arrows -->
                <button onclick="prevSlide()"
                    class="absolute left-2 md:-left-12 top-1/2 -translate-y-1/2 text-white/40 hover:text-white transition group z-10">
                    <svg class="w-12 h-12 group-hover:-translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </button>

                <button onclick="nextSlide()"
                    class="absolute right-2 md:-right-12 top-1/2 -translate-y-1/2 text-white/40 hover:text-white transition group z-10">
                    <svg class="w-12 h-12 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>

        </div>
    </section>

    <script>
        let currentIndex = 0;
        let track, cards, isPaused = false;

        let baseTotal = 0;
        let built = false;

        function visibleCount() {
            if (window.innerWidth >= 1024) return 3;
            if (window.innerWidth >= 768) return 2;
            return 1;
        }

        function rebuildTriple() {
            track = document.getElementById('carousel-track');
            if (!track) return;

            // Remove old duplicates
            track.querySelectorAll('.testimonial-card[data-dup]').forEach(el => el.remove());

            const originals = Array.from(track.querySelectorAll('.testimonial-card')).filter(el => !el.dataset.dup);
            baseTotal = originals.length;

            // originals + dup1 + dup2 (3 sets) => no blank during slide
            for (let set = 1; set <= 2; set++) {
                originals.forEach(card => {
                    const dup = card.cloneNode(true);
                    dup.dataset.dup = String(set);
                    track.appendChild(dup);
                });
            }

            // Start from middle set
            currentIndex = baseTotal;

            built = true;
            updateCarousel(false);
        }

        function updateCarousel(animate = true) {
            if (!track) track = document.getElementById('carousel-track');
            if (!track) return;

            if (!built) rebuildTriple();

            const cards = track.querySelectorAll('.testimonial-card');
            if (!cards.length) return;

            track.style.transition = animate ? 'transform 500ms ease-in-out' : 'none';

            const cardWidth = cards[0].offsetWidth + 32; // gap-8 = 32px
            let offset = 0;

            if (window.innerWidth >= 1024) {
                offset = currentIndex * cardWidth - (track.parentElement.offsetWidth / 2) + (cardWidth / 2);
            } else {
                offset = currentIndex * cardWidth;
            }

            track.style.transform = `translateX(-${offset}px)`;

            // Active highlight based on original index
            const activeBaseIndex = ((currentIndex % baseTotal) + baseTotal) % baseTotal;

            cards.forEach((card, index) => {
                const cardInner = card.querySelector('div');
                if (!cardInner) return;

                const idxForStyle = index % baseTotal;

                if (idxForStyle === activeBaseIndex) {
                    cardInner.classList.remove('scale-95', 'opacity-40', 'bg-white/10');
                    cardInner.classList.add('scale-105', 'opacity-100', 'bg-white/20');
                    cardInner.style.boxShadow = '0 25px 50px -12px rgba(0, 0, 0, 0.5)';
                } else {
                    cardInner.classList.remove('scale-105', 'opacity-100', 'bg-white/20');
                    cardInner.classList.add('scale-95', 'opacity-40', 'bg-white/10');
                    cardInner.style.boxShadow = 'none';
                }
            });
        }

        function wrapIfNeeded() {
            // Keep inside middle set range [baseTotal, baseTotal*2)
            if (currentIndex >= baseTotal * 2) {
                track.addEventListener('transitionend', function handler() {
                    track.removeEventListener('transitionend', handler);
                    currentIndex -= baseTotal;
                    updateCarousel(false);
                }, { once: true });
            } else if (currentIndex < baseTotal) {
                track.addEventListener('transitionend', function handler() {
                    track.removeEventListener('transitionend', handler);
                    currentIndex += baseTotal;
                    updateCarousel(false);
                }, { once: true });
            }
        }

        function nextSlide() {
            if (!built) rebuildTriple();
            currentIndex++;
            updateCarousel(true);
            wrapIfNeeded();
        }

        function prevSlide() {
            if (!built) rebuildTriple();
            currentIndex--;
            updateCarousel(true);
            wrapIfNeeded();
        }

        setInterval(() => { if (!isPaused) nextSlide(); }, 5000);

        window.addEventListener('resize', () => {
            built = false;
            rebuildTriple();
        });

        window.addEventListener('DOMContentLoaded', () => {
            rebuildTriple();

            const carouselElem = document.getElementById('testimonial-carousel');
            if (carouselElem) {
                carouselElem.addEventListener('mouseenter', () => isPaused = true);
                carouselElem.addEventListener('mouseleave', () => isPaused = false);
            }
        });
    </script>



    <!-- Testimonials Section -->



    <!-- <script>
        let currentIndex = 0;
        let track, cards, totalCards, isPaused = false;

        let baseTotal = 0;     // original testimonials count
        let clonesCount = 0;   // clones appended
        let isBuilt = false;

        function visibleCount() {
            if (window.innerWidth >= 1024) return 3;
            if (window.innerWidth >= 768) return 2;
            return 1;
        }

        function buildLoop() {
            track = document.getElementById('carousel-track');
            if (!track) return;

            // remove previous clones (on resize rebuild)
            track.querySelectorAll('.testimonial-card[data-clone="1"]').forEach(el => el.remove());

            const originals = Array.from(track.querySelectorAll('.testimonial-card')).filter(el => !el.dataset.clone);
            baseTotal = originals.length;

            clonesCount = Math.min(visibleCount(), baseTotal);

            // append clones for seamless forward loop
            for (let i = 0; i < clonesCount; i++) {
                const clone = originals[i].cloneNode(true);
                clone.dataset.clone = "1";
                track.appendChild(clone);
            }

            cards = track.querySelectorAll('.testimonial-card');
            totalCards = cards.length;

            // keep your existing initial center preference
            currentIndex = (window.innerWidth >= 1024) ? 1 : 0;

            isBuilt = true;
            updateCarousel(false);
        }

        function updateCarousel(animate = true) {
            if (!track) track = document.getElementById('carousel-track');
            if (!track) return;

            if (!isBuilt) buildLoop();

            cards = track.querySelectorAll('.testimonial-card');
            if (!cards.length) return;

            // Only control transform animation (no other design changes)
            track.style.transition = animate ? 'transform 500ms ease-in-out' : 'none';

            const cardWidth = cards[0].offsetWidth + 32; // width + gap (same as your logic)
            let offset = 0;

            if (window.innerWidth >= 1024) {
                offset = currentIndex * cardWidth - (track.parentElement.offsetWidth / 2) + (cardWidth / 2);
            } else {
                offset = currentIndex * cardWidth;
            }

            track.style.transform = `translateX(-${offset}px)`;

            // keep your scale/opacity highlight logic intact but ignore clone indexing
            const activeBaseIndex = ((currentIndex % baseTotal) + baseTotal) % baseTotal;

            cards.forEach((card, index) => {
                const cardInner = card.querySelector('div');
                if (!cardInner) return;

                const idxForStyle = index % baseTotal;

                if (idxForStyle === activeBaseIndex) {
                    cardInner.classList.remove('scale-95', 'opacity-40', 'bg-white/10');
                    cardInner.classList.add('scale-105', 'opacity-100', 'bg-white/20');
                    cardInner.style.boxShadow = '0 25px 50px -12px rgba(0, 0, 0, 0.5)';
                } else {
                    cardInner.classList.remove('scale-105', 'opacity-100', 'bg-white/20');
                    cardInner.classList.add('scale-95', 'opacity-40', 'bg-white/10');
                    cardInner.style.boxShadow = 'none';
                }
            });
        }

        function nextSlide() {
            if (!isBuilt) buildLoop();

            currentIndex++;
            updateCarousel(true);

            // If we enter clone zone, snap back to original without jump
            if (currentIndex >= baseTotal) {
                track.addEventListener('transitionend', function handler() {
                    track.removeEventListener('transitionend', handler);

                    // snap to matching original index
                    currentIndex = currentIndex % baseTotal;
                    updateCarousel(false);
                }, { once: true });
            }
        }

        function prevSlide() {
            if (!isBuilt) buildLoop();

            // If going left from start, snap to "virtual end" then animate backward
            if (currentIndex === 0) {
                currentIndex = baseTotal;
                updateCarousel(false);
            }

            currentIndex--;
            updateCarousel(true);
        }

        setInterval(() => { if (!isPaused) nextSlide(); }, 5000);

        window.addEventListener('resize', () => {
            isBuilt = false;
            buildLoop();
        });

        window.addEventListener('DOMContentLoaded', () => {
            buildLoop();

            const carouselElem = document.getElementById('testimonial-carousel');
            if (carouselElem) {
                carouselElem.addEventListener('mouseenter', () => isPaused = true);
                carouselElem.addEventListener('mouseleave', () => isPaused = false);
            }
        });
    </script> -->



    <!-- Resources Section -->

    <section class="pb-20 pt-10 bg-[#fafafa] text-[#303030] text-center px-2">

        <div class="max-w-7xl mx-auto">

            <h2 class="font-serif text-3xl md:text-5xl mb-6 font-medium">
                Patient Resources
            </h2>

            <p class="text-[#303030]/70 text-base sm:text-[20px] mb-16 max-w-5xl mx-auto leading-relaxed font-light">
                We believe informed patients make confident decisions. Explore our approach, accepted insurance plans,
                and answers to common questions about interventional pain management and spine care.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-16">

                <!-- Card 1 -->
                <div class="group cursor-pointer">

                    <div class="overflow-hidden rounded-sm mb-10 aspect-[4/5.5] relative shadow-xl">
                        <img src="assets/front-deskx.jpg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    </div>

                    <h4 class="font-serif text-3xl mb-3 font-medium">
                        Our Approach
                    </h4>

                    <!-- <a href="#"
                        class="text-[#0086c9] text-sm font-bold tracking-[0.2em] uppercase border-b border-[#0086c9] pb-1 transition hover:text-[#303030] hover:border-[#303030]">
                        Learn More
                    </a> -->

                </div>

                <!-- Card 2 -->
                <div class="group cursor-pointer">

                    <div class="overflow-hidden rounded-sm mb-10 aspect-[4/5.5] relative shadow-xl">
                        <img src="assets/Patient Resources.jpg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    </div>

                    <h4 class="font-serif text-3xl mb-3 font-medium">
                        Insurance & Coverage
                    </h4>

                    <!-- <a href="#"
                        class="text-[#0086c9] text-sm font-bold tracking-[0.2em] uppercase border-b border-[#0086c9] pb-1 transition hover:text-[#303030] hover:border-[#303030]">
                        Learn More
                    </a> -->

                </div>

                <!-- Card 3 -->
                <div class="group cursor-pointer">

                    <div class="overflow-hidden rounded-sm mb-10 aspect-[4/5.5] relative shadow-xl">
                        <img src="assets/Patient Resources1.jpg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    </div>

                    <h4 class="font-serif text-3xl mb-3 font-medium">
                        Online Consultation
                    </h4>

                    <!-- <a href="#"
                        class="text-[#0086c9] text-sm font-bold tracking-[0.2em] uppercase border-b border-[#0086c9] pb-1 transition hover:text-[#303030] hover:border-[#303030]">
                        Contact Us
                    </a> -->

                </div>

            </div>

        </div>

    </section>



    <!-- Telemedicine Banner -->

    <section class="bg-[#d32128] py-10 text-center text-white">

        <div class="max-w-7xl mx-auto px-4">

            <h2 class="font-serif text-3xl md:text-6xl font-medium mb-3">Telemedicine Appointments Available</h2>

            <p class="text-[13px] uppercase tracking-[0.3em] font-black opacity-80">Virtual consultations available for

                eligible patients. Contact our office for details.</p>

        </div>

    </section>



    <!-- Contact Strip -->

    <section class="bg-[#0086c9] py-16 text-white text-center">

        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-12">

            <div class="text-center md:text-left">

                <h3 class="font-serif text-3xl md:text-4xl mb-3 font-medium">Start Your Path to Pain Relief Today</h3>

                <p class="text-base sm:text-lg opacity-90 max-w-xl font-light">Our team is ready to help you take the

                    first step toward lasting relief. Call us to schedule your consultation at our Brentwood or Melville

                    locations.</p>

            </div>

            <div class="flex flex-col md:flex-row items-center gap-8">

                <div class="text-center md:text-right">

                    <p class="text-sm uppercase tracking-[0.2em] opacity-80 mb-1 font-bold">Direct Line</p>

                    <p class="font-serif text-3xl sm:text-4xl font-medium"><a href="tel:+16319568354">+1 (631) 956-8354</a>

                    </p>

                </div>

                <a href="contact"
                    class="bg-white text-[#0086c9] px-14 py-5 text-[12px] font-black tracking-[0.25em] hover:bg-[#0e3a5f] hover:text-white transition shadow-2xl flex items-center gap-3 uppercase">Contact

                    Us <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">

                        <path
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" />

                    </svg></a>

            </div>

        </div>

    </section>
    <section class="py-10">
        <div class="mx-auto max-w-6xl px-4">
            <div class="mb-6 flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold tracking-tight sm:text-2xl">
                        Follow us on Instagram
                    </h2>
                    <!-- <p class="mt-1 text-sm text-gray-500">Tap a post to view</p> -->
                </div>

                <a href="https://www.instagram.com/dignosticspinecare?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==lZA=="
                    target="_blank" rel="noopener"
                    class="hidden text-sm font-medium text-gray-900 hover:underline sm:inline">
                    @dignosticspinecare
                </a>
            </div>

            <div class="relative">
                <!-- Left Arrow (only when slider mode) -->
                <button id="igPrev" class="hidden sm:flex items-center justify-center absolute left-2 sm:-left-3 top-1/2 -translate-y-1/2 z-10
  h-10 w-10 rounded-full bg-white shadow border border-gray-200">
                    ‹
                </button>

                <!-- Track -->
                <div id="igTrack" class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">

                    <!-- CARD 1 -->
                    <a href="https://www.instagram.com/reel/DVRBq9aCv4-/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA=="
                        target="_blank" rel="noopener"
                        class="group relative aspect-[9/16] overflow-hidden rounded-2xl bg-gray-100">
                        <img src="assets/reel1.jpeg" alt="Instagram 1"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" />
                        <div class="pointer-events-none absolute inset-0 bg-black/0 transition group-hover:bg-black/20">
                        </div>
                    </a>

                    <!-- CARD 2 -->
                    <a href="https://www.instagram.com/reel/DVL39aNDiqh/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA=="
                        target="_blank" rel="noopener"
                        class="group relative aspect-[9/16] overflow-hidden rounded-2xl bg-gray-100">
                        <img src="assets/reel2.jpeg" alt="Instagram 2"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" />
                        <div class="pointer-events-none absolute inset-0 bg-black/0 transition group-hover:bg-black/20">
                        </div>
                    </a>

                    <!-- CARD 3 -->
                    <a href="https://www.instagram.com/reel/DVGulxwip4p/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==3"
                        target="_blank" rel="noopener"
                        class="group relative aspect-[9/16] overflow-hidden rounded-2xl bg-gray-100">
                        <img src="assets/reel3.jpeg" alt="Instagram 3"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" />
                        <div class="pointer-events-none absolute inset-0 bg-black/0 transition group-hover:bg-black/20">
                        </div>
                    </a>

                    <!-- CARD 4 -->
                    <a href="https://www.instagram.com/reel/DU_AE8oATO0/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA=="
                        target="_blank" rel="noopener"
                        class="group relative aspect-[9/16] overflow-hidden rounded-2xl bg-gray-100">
                        <img src="assets/reel4.jpeg" alt="Instagram 4"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" />
                        <div class="pointer-events-none absolute inset-0 bg-black/0 transition group-hover:bg-black/20">
                        </div>
                    </a>

                    <!-- CARD 5 -->
                    <a href="https://www.instagram.com/p/DU8bQKMiv77/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA=="
                        target="_blank" rel="noopener"
                        class="group relative aspect-[9/16] overflow-hidden rounded-2xl bg-gray-100">
                        <img src="assets/reel5.jpeg" alt="Instagram 5"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" />
                        <div class="pointer-events-none absolute inset-0 bg-black/0 transition group-hover:bg-black/20">
                        </div>
                    </a>

                </div>

                <!-- Right Arrow (only when slider mode) -->
                <button id="igNext" class="hidden sm:flex items-center justify-center absolute right-2 sm:-right-3 top-1/2 -translate-y-1/2 z-10
  h-10 w-10 rounded-full bg-white shadow border border-gray-200">
                    ›
                </button>
            </div>

            <p id="igHint" class="mt-3 hidden text-xs text-gray-500 sm:hidden">Swipe to explore →</p>
        </div>
    </section>

    <script>
        (function () {
            const track = document.getElementById("igTrack");
            const prev = document.getElementById("igPrev");
            const next = document.getElementById("igNext");
            const hint = document.getElementById("igHint");

            if (!track) return;

            const cards = track.querySelectorAll("a").length;

            // If 4 or less => keep grid (no slider)
            if (cards <= 4) return;

            // Slider mode
            track.className =
                "flex gap-4 overflow-x-auto pb-2 snap-x snap-mandatory " +
                "[-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden";

            // Make cards fixed width for slider (desktop shows 4 at a time)
            track.querySelectorAll("a").forEach((card) => {
                card.classList.add("snap-start", "shrink-0", "w-72", "sm:w-[calc((100%-3rem)/4)]");
            });

            // Show arrows (desktop) + hint (mobile)
            prev.classList.remove("hidden");
            next.classList.remove("hidden");
            hint.classList.remove("hidden");

            const scrollByOne = () => {
                const first = track.querySelector("a");
                if (!first) return 300;
                const gap = 16; // tailwind gap-4
                return first.getBoundingClientRect().width + gap;
            };

            prev.addEventListener("click", () => {
                track.scrollBy({ left: -scrollByOne(), behavior: "smooth" });
            });

            next.addEventListener("click", () => {
                track.scrollBy({ left: scrollByOne(), behavior: "smooth" });
            });
        })();
    </script>



    <?php include 'inc/footer.php'; ?>



    <script>

        function loadVideo() {

            const placeholder = document.getElementById('video-placeholder');

            const player = document.getElementById('video-player');

            const videoId = 'dQw4w9WgXcQ'; // Placeholder YouTube ID



            placeholder.classList.add('hidden');

            player.classList.remove('hidden');



            player.innerHTML = `

                <iframe 

                    class="w-full h-full" 

                    src="assets/banner.mp4" 

                    frameborder="0" 

                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 

                    allowfullscreen>

                </iframe>

            `;

        }

    </script>





    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const swiper = new Swiper('.heroSwiper', {

                effect: 'fade',

                fadeEffect: {

                    crossFade: true

                },

                autoplay: {

                    delay: 5000,

                    disableOnInteraction: false,

                    pauseOnMouseEnter: true

                },

                loop: true,

                pagination: {

                    el: '.swiper-pagination',

                    clickable: true,

                },

                navigation: {

                    nextEl: '.swiper-button-next',

                    prevEl: '.swiper-button-prev',

                },

                touchEventsTarget: 'container',

                grabCursor: true,

                speed: 1000

            });

        });

    </script>

    <script src="assets/js/global-init.js"></script>
    
<div id="imageModal" class="fixed inset-0 bg-black/80 flex items-center justify-center hidden z-[9999]">

    <div class="relative max-w-5xl w-full px-4">

        <button id="closeModal"
            class="absolute -top-12 right-4 text-white text-5xl font-bold hover:text-gray-300 transition">
            &times;
        </button>

        <img id="modalImage"
            src=""
            class="w-full max-h-[85vh] object-contain rounded-lg shadow-2xl">

    </div>

</div>

<script src="assets/js/global-init.js"></script>
<script>

const images = document.querySelectorAll('.achievement-img');
const modal = document.getElementById('imageModal');
const modalImg = document.getElementById('modalImage');
const closeModal = document.getElementById('closeModal');

images.forEach(img => {

    img.addEventListener('click', function(){

        modal.classList.remove('hidden');
        modalImg.src = this.src;

    });

});

closeModal.addEventListener('click', function(){

    modal.classList.add('hidden');

});

modal.addEventListener('click', function(e){

    if(e.target === modal){

        modal.classList.add('hidden');

    }

});

</script>
</body>



</html>