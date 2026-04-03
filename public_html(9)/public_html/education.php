<?php 
$pageTitle = 'Education - Diagnostic Spine Care';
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

        .card-style {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-style:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .aspect-card {
            aspect-ratio: 4/3;
        }

        .aspect-doc {
            aspect-ratio: 1 / 1.414;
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
            <h1 class="font-serif text-4xl md:text-6xl font-medium tracking-tight">Education</h1>
        </div>
    </section>

    <!-- Education Cards Section -->
    <section class="py-20 md:py-24 px-4 sm:px-12 lg:px-24 bg-white">
        <div class="max-w-[1280px] mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">

            <!-- Card 1 -->
            <div class="card-style bg-white overflow-hidden shadow-sm border border-gray-50 flex flex-col">
                <div class="aspect-card overflow-hidden">
                    <img src="assets/shutterstock1.jpg" class="w-full h-full object-cover">
                </div>
                <div
                    class="bg-[#0086c9] text-white py-4 px-6 text-center text-[13px] md:text-[14px] font-bold tracking-wide uppercase leading-tight min-h-[65px] flex items-center justify-center">
                    PRP & Adult Stem Cell Therapy
                </div>
            </div>

            <!-- Card 2 -->
            <div class="card-style bg-white overflow-hidden shadow-sm border border-gray-50 flex flex-col">
                <div class="aspect-card overflow-hidden">
                    <img src="assets/Diagnostic-1.jpg" class="w-full h-full object-cover">
                </div>
                <div
                    class="bg-[#0086c9] text-white py-4 px-6 text-center text-[13px] md:text-[14px] font-bold tracking-wide uppercase leading-tight min-h-[65px] flex items-center justify-center">
                    Platelet Rich Plasma - PRP
                </div>
            </div>

            <!-- Card 3 -->
            <div class="card-style bg-white overflow-hidden shadow-sm border border-gray-50 flex flex-col">
                <div class="aspect-card overflow-hidden">
                    <img src="assets/Patient Resources1.jpg" class="w-full h-full object-cover">
                </div>
                <div
                    class="bg-[#0086c9] text-white py-4 px-6 text-center text-[13px] md:text-[14px] font-bold tracking-wide uppercase leading-tight min-h-[65px] flex items-center justify-center">
                    Sacro-Iliac Joint Injection
                </div>
            </div>

            <!-- Card 4 -->
            <div class="card-style bg-white overflow-hidden shadow-sm border border-gray-50 flex flex-col">
                <div class="aspect-card overflow-hidden">
                    <img src="assets/shutterstock-2.jpg" class="w-full h-full object-cover">
                </div>
                <div
                    class="bg-[#0086c9] text-white py-4 px-6 text-center text-[13px] md:text-[14px] font-bold tracking-wide uppercase leading-tight min-h-[65px] flex items-center justify-center">
                    Spinal Stenosis
                </div>
            </div>

            <!-- Card 5 -->
            <div class="card-style bg-white overflow-hidden shadow-sm border border-gray-50 flex flex-col">
                <div class="aspect-card overflow-hidden">
                    <img src="assets/Patient Resources.jpg" class="w-full h-full object-cover">
                </div>
                <div
                    class="bg-[#0086c9] text-white py-4 px-6 text-center text-[13px] md:text-[14px] font-bold tracking-wide uppercase leading-tight min-h-[65px] flex items-center justify-center">
                    Facet Joint / Nerve Injections
                </div>
            </div>

            <!-- Card 6 -->
            <div class="card-style bg-white overflow-hidden shadow-sm border border-gray-50 flex flex-col">
                <div class="aspect-card overflow-hidden">
                    <img src="assets/shutterstock-3.jpg" class="w-full h-full object-cover">
                </div>
                <div
                    class="bg-[#0086c9] text-white py-4 px-6 text-center text-[13px] md:text-[14px] font-bold tracking-wide uppercase leading-tight min-h-[65px] flex items-center justify-center">
                    Disc Herniation / Sciatica
                </div>
            </div>

            <!-- Card 7 -->
            <div class="card-style bg-white overflow-hidden shadow-sm border border-gray-50 flex flex-col">
                <div class="aspect-card overflow-hidden">
                    <img src="assets/front-deskx.jpg" class="w-full h-full object-cover">
                </div>
                <div
                    class="bg-[#0086c9] text-white py-4 px-6 text-center text-[13px] md:text-[14px] font-bold tracking-wide uppercase leading-tight min-h-[65px] flex items-center justify-center">
                    Risks of Using Opioids
                </div>
            </div>

        </div>
    </section>

    <!-- Document Library Section -->
    <section class="pb-24 px-4 sm:px-12 lg:px-24 bg-white">
        <div
            class="max-w-[1280px] mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16 justify-center">

            <!-- Document 1 -->
            <div
                class="card-style bg-white border border-gray-100 shadow-sm aspect-doc overflow-hidden p-6 flex flex-col items-center">
                <div
                    class="w-full h-full bg-gray-50 border border-gray-200 flex flex-col p-4 opacity-80 pointer-events-none">
                    <div class="flex items-center gap-2 mb-4 border-b pb-2">
                        <div class="w-8 h-8 rounded-full bg-blue-100"></div>
                        <div class="flex-1 space-y-1">
                            <div class="h-2 w-16 bg-gray-300 rounded"></div>
                            <div class="h-1.5 w-10 bg-gray-200 rounded"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="h-2 w-full bg-gray-200 rounded"></div>
                        <div class="h-2 w-[90%] bg-gray-200 rounded"></div>
                        <div class="h-2 w-[95%] bg-gray-200 rounded"></div>
                        <div class="h-2 w-[85%] bg-gray-200 rounded"></div>
                        <div class="h-20 w-full bg-gray-100 rounded mt-4"></div>
                    </div>
                </div>
            </div>

            <!-- Document 2 -->
            <div
                class="card-style bg-white border border-gray-100 shadow-sm aspect-doc overflow-hidden p-6 flex flex-col items-center">
                <div
                    class="w-full h-full bg-gray-50 border border-gray-200 flex flex-col p-4 opacity-80 pointer-events-none">
                    <div class="h-4 w-24 bg-blue-600/10 mb-6 rounded mx-auto"></div>
                    <div class="space-y-2">
                        <div class="h-2 w-full bg-gray-200 rounded"></div>
                        <div class="h-2 w-[80%] bg-gray-200 rounded"></div>
                        <div class="h-20 w-full bg-gray-100 rounded mt-4"></div>
                        <div class="h-2 w-full bg-gray-200 rounded mt-4"></div>
                        <div class="h-2 w-[90%] bg-gray-200 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Document 3 -->
            <div
                class="card-style bg-white border border-gray-100 shadow-sm aspect-doc overflow-hidden p-6 flex flex-col items-center">
                <div
                    class="w-full h-full bg-gray-50 border border-gray-200 flex flex-col p-4 opacity-80 pointer-events-none">
                    <div class="h-3 w-1/2 bg-gray-300 mb-4 rounded"></div>
                    <div
                        class="h-40 w-full border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center mb-4">
                        <div class="w-12 h-12 bg-gray-100 rounded"></div>
                    </div>
                    <div class="h-2 w-full bg-gray-200 rounded"></div>
                </div>
            </div>

            <!-- Document 4 -->
            <div
                class="card-style bg-white border border-gray-100 shadow-sm aspect-doc overflow-hidden p-6 flex flex-col items-center">
                <div
                    class="w-full h-full bg-gray-50 border border-gray-200 flex flex-col p-4 opacity-80 pointer-events-none">
                    <div class="flex justify-between mb-4">
                        <div class="w-4 h-4 bg-blue-200 rounded"></div>
                        <div class="w-4 h-4 bg-blue-200 rounded"></div>
                    </div>
                    <div class="space-y-3">
                        <div class="h-4 w-full bg-gray-300 rounded mb-4"></div>
                        <div class="h-2 w-full bg-gray-100 rounded"></div>
                        <div class="h-2 w-full bg-gray-100 rounded"></div>
                        <div class="h-2 w-full bg-gray-100 rounded"></div>
                        <div class="h-2 w-full bg-gray-100 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Document 5 -->
            <div
                class="card-style bg-white border border-gray-100 shadow-sm aspect-doc overflow-hidden p-6 flex flex-col items-center">
                <div
                    class="w-full h-full bg-gray-50 border border-gray-200 flex flex-col p-4 opacity-80 pointer-events-none">
                    <div class="h-32 w-full bg-gray-200 rounded mb-6"></div>
                    <div class="space-y-2">
                        <div class="h-2 w-full bg-gray-300 rounded"></div>
                        <div class="h-2 w-full bg-gray-300 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Document 6 -->
            <div
                class="card-style bg-white border border-gray-100 shadow-sm aspect-doc overflow-hidden p-6 flex flex-col items-center">
                <div
                    class="w-full h-full bg-gray-50 border border-gray-200 flex flex-col p-4 opacity-80 pointer-events-none">
                    <div class="h-4 w-3/4 bg-gray-400/20 mb-4 rounded"></div>
                    <div class="h-64 w-full bg-white border border-gray-100 rounded p-4 flex flex-col gap-4">
                        <div class="h-2 w-full bg-gray-100 rounded"></div>
                        <div class="h-2 w-full bg-gray-100 rounded"></div>
                        <div class="h-2 w-full bg-gray-100 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Document 7 -->
            <div
                class="card-style bg-white border border-gray-100 shadow-sm aspect-doc overflow-hidden p-6 flex flex-col items-center">
                <div
                    class="w-full h-full bg-gray-50 border border-gray-200 flex flex-col p-4 opacity-80 pointer-events-none">
                    <div class="h-8 w-8 bg-blue-100 mb-6 rounded-lg"></div>
                    <div class="space-y-1 mb-8">
                        <div class="h-2 w-full bg-gray-300 rounded"></div>
                        <div class="h-2 w-3/4 bg-gray-200 rounded"></div>
                    </div>
                    <div class="h-48 w-full bg-gray-100 rounded"></div>
                </div>
            </div>

            <!-- Document 8 -->
            <div
                class="card-style bg-white border border-gray-100 shadow-sm aspect-doc overflow-hidden p-6 flex flex-col items-center">
                <div
                    class="w-full h-full bg-gray-50 border border-gray-200 flex flex-col p-4 opacity-80 pointer-events-none">
                    <div class="h-4 w-full bg-gray-300 mb-12 rounded"></div>
                    <div class="h-2 w-full bg-gray-200 mb-2 rounded"></div>
                    <div class="h-2 w-full bg-gray-200 mb-2 rounded"></div>
                    <div class="h-2 w-full bg-gray-200 mb-2 rounded"></div>
                    <div class="h-2 w-full bg-gray-200 mb-2 rounded"></div>
                </div>
            </div>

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
                    <p class="font-serif text-3xl md:text-4xl font-medium">Call <a href="tel:6319568354"
                            class="hover:text-[#0e3a5f] transition">(631) 956-8354</a></p>
                </div>
                <a href="#"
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
