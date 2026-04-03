<?php 
$pageTitle = 'Our Approach - Diagnostic Spine Care';
ob_start(); ?>
    <style>
        .hero-banner {
            background-color: #005fa9;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="20" viewBox="0 0 100 20"><path d="M0 10 Q 25 20 50 10 T 100 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>');
            background-repeat: repeat;
        }

        .nav-link-active {
            border-bottom: 2px solid white;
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

            <h1 class="font-serif text-4xl md:text-6xl font-medium tracking-tight">About Us</h1>

        </div>

    </section>



    <!-- We're Here for You Section -->
    <section class="py-20 md:py-24 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="font-serif text-4xl md:text-5xl text-[#0e3a5f] mb-8 font-medium">We're Here for You</h2>
            <div class="w-20 h-1 bg-[#0086c9] mx-auto mb-10"></div>
            <p class="text-gray-600 text-lg md:text-xl leading-relaxed font-light mb-8">
                The goal of our multidisciplinary, comprehensive Pain Center program is to help manage patients’ chronic pain and restore their functional capabilities. To decide on the best course of treatment, our neurologists, neurosurgeons, physiatrists and neuropsychologists conduct a thorough patient evaluation.
            </p>
            <p class="text-gray-500 text-base md:text-lg leading-relaxed font-light italic">
                This entails identification of the mechanisms of pain, its intensity and duration, and assessments of functional ability and quality of life. This is followed by a thorough physical examination along with any needed imaging.
            </p>
        </div>
    </section>

    <!-- Our Approach Content Section -->

<section class="py-12 md:py-16 px-4 sm:px-6 lg:px-8 bg-white overflow-hidden">

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-24 items-center">

        <!-- Content -->
        <div class="lg:pr-10">

            <h2 class="font-serif text-4xl md:text-5xl text-[#1a1a1a] mb-8 font-medium">
                Our Pain Management Approach
            </h2>

            <div class="w-20 h-0.5 bg-gray-100 mb-10"></div>

            <div class="space-y-6 text-gray-500 text-[15px] md:text-[16px] leading-[1.8] font-light">
                <p>
                    The ideal treatment for pain is to eliminate the underlying cause of your pain. Sometimes,
                    this is not possible, and treatment must concentrate on the symptoms.
                </p>

                <h3 class="text-[#0086c9] uppercase tracking-widest text-[11px] font-bold mt-8 mb-4">
                    The goals of our multidisciplinary approach:
                </h3>

                <ul class="space-y-4 pl-2">
                    <li class="flex items-start gap-4">
                        <svg class="w-5 h-5 text-[#0086c9] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <p>Manage your pain through medication trials and/or nerve block procedures</p>
                    </li>

                    <li class="flex items-start gap-4">
                        <svg class="w-5 h-5 text-[#0086c9] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <p>Strengthen your body with a wide variety of physical rehabilitation techniques</p>
                    </li>

                    <li class="flex items-start gap-4">
                        <svg class="w-5 h-5 text-[#0086c9] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <p>Empower you with psychological help for dealing with the negative consequences of chronic pain</p>
                    </li>

                    <li class="flex items-start gap-4">
                        <svg class="w-5 h-5 text-[#0086c9] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <p>Treat your whole person with dignity, compassion and understanding</p>
                    </li>
                </ul>
            </div>

        </div> <!-- ❗ ye closing div missing tha -->

        <!-- Image -->
        <div class="relative">
            <img src="assets/Approach.webp"
                 alt="Doctor providing care"
                 class="w-full h-auto shadow-[0_20px_50px_rgba(0,0,0,0.15)] rounded-sm grayscale-[0.2]">
        </div>

    </div>

</section>



    <!-- Our Mission Content Section -->

    <section class="py-12 md:py-16 px-4 sm:px-6 lg:px-8 bg-[#fdfdfd]">

        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-24 items-center">

            <div class="lg:order-2">

                <h2 class="font-serif text-4xl md:text-5xl text-[#1a1a1a] mb-8 font-medium">Our Mission</h2>

                <div class="w-20 h-0.5 bg-gray-100 mb-10"></div>

                <ul class="space-y-6 text-gray-500 text-[15px] md:text-[16px] leading-[1.8] font-light mb-12">

                    <li class="flex items-start gap-4">

                        <svg class="w-5 h-5 text-[#0086c9] mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>To apply the principles of evidence-based medicine in our practice</p>

                    </li>

                    <li class="flex items-start gap-4">

                        <svg class="w-5 h-5 text-[#0086c9] mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>To stay abreast of all scientific and technological advances as they pertain to pain

                            medicine</p>

                    </li>

                    <li class="flex items-start gap-4">

                        <svg class="w-5 h-5 text-[#0086c9] mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7">

                            </path>

                        </svg>

                        <p>To promote and develop new frontiers of pain medicine.</p>

                    </li>

                </ul>

                <a href="contact.php"
                    class="inline-block bg-[#0e3a5f] text-white px-10 py-4 text-[11px] font-bold tracking-[0.2em] uppercase hover:bg-[#0e3a5f] transition-all duration-300 shadow-lg">Contact

                    Us Today</a>

            </div>

            <div class="lg:order-1 relative">

                <img src="assets/Mission.webp" alt="Supportive care"
                    class="w-full h-auto shadow-[0_20px_50px_rgba(0,0,0,0.15)] rounded-sm">

            </div>

        </div>

    </section>


        <!-- Who Can Benefit Section -->
    <section class="py-20 md:py-32 px-4 sm:px-6 lg:px-8 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-16 lg:gap-24">
            <div class="relative group w-full lg:w-1/2">
                <img src="assets/shutterstock-3.jpg" alt="Who can benefit" class="w-full h-auto rounded-xl shadow-2xl transition duration-500 group-hover:scale-[1.02]">
            </div>
            <div class="w-full lg:w-1/2">
                <h2 class="font-serif text-4xl md:text-5xl text-[#0e3a5f] mb-8 font-medium">Who Can Benefit?</h2>
                <div class="w-20 h-1 bg-[#0086c9] mb-10"></div>
                <p class="text-gray-600 mb-10 font-light text-lg">You can benefit from the Pain Center's resources if:</p>
                <div class="grid grid-cols-1 gap-4">
                    <div class="flex items-center gap-4 p-5 bg-gray-50 rounded-2xl border border-gray-100 group hover:bg-white hover:shadow-xl transition-all duration-300">
                        <span class="w-10 h-10 rounded-full bg-[#0086c9] text-white flex items-center justify-center font-bold text-sm flex-shrink-0">01</span>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed">You have not responded to initial medical interventions for head or neck pain.</p>
                    </div>
                    <div class="flex items-center gap-4 p-5 bg-gray-50 rounded-2xl border border-gray-100 group hover:bg-white hover:shadow-xl transition-all duration-300">
                        <span class="w-10 h-10 rounded-full bg-[#0086c9] text-white flex items-center justify-center font-bold text-sm flex-shrink-0">02</span>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed">You have a pain condition that may respond to nerve block procedures.</p>
                    </div>
                    <div class="flex items-center gap-4 p-5 bg-gray-50 rounded-2xl border border-gray-100 group hover:bg-white hover:shadow-xl transition-all duration-300">
                        <span class="w-10 h-10 rounded-full bg-[#0086c9] text-white flex items-center justify-center font-bold text-sm flex-shrink-0">03</span>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed">Your pain cannot be attributed to a clear cause.</p>
                    </div>
                    <div class="flex items-center gap-4 p-5 bg-gray-50 rounded-2xl border border-gray-100 group hover:bg-white hover:shadow-xl transition-all duration-300">
                        <span class="w-10 h-10 rounded-full bg-[#0086c9] text-white flex items-center justify-center font-bold text-sm flex-shrink-0">04</span>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed">You desire a comprehensive and coordinated pain management program.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tailwind CDN (only if Tailwind not already included) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Our Achievements -->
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

<!-- Image Modal -->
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

    <!-- Footer -->

    <?php include 'inc/footer.php'; ?>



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
