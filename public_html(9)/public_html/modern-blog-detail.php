<?php 
$pageTitle = 'Modern Spine Care - Diagnostic Spine Care';
ob_start(); ?>
    <style>
        body {
            scroll-behavior: smooth;
        }

        .soft-gradient {
            background: linear-gradient(135deg, #f0f7fb 0%, #ffffff 100%);
        }

        .premium-shadow {
            box-shadow: 0 20px 50px -12px rgba(14, 58, 95, 0.08);
        }

        .faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
        }

        .faq-item.active .faq-content {
            max-height: 300px;
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }

        .timeline-dot::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 100%;
            width: 100%;
            height: 2px;
            background: #e5e7eb;
            transform: translateY(-50%);
        }

        .timeline-step:last-child .timeline-dot::after {
            display: none;
        }
    </style>
<?php 
$extraHead = ob_get_clean();
include 'inc/head.php'; 
?>

<body class="text-[#1a1a1a] bg-white overflow-x-hidden">

    <!-- Infinite Marquee Announcement Bar -->
    <div
        class="marquee-container overflow-hidden whitespace-nowrap bg-[#0e3a5f] text-white py-1.5 text-[10px] md:text-[11px] tracking-[0.2em] uppercase font-bold border-b border-white/10 relative z-50">
        <div class="marquee-content inline-flex">
            <span class="px-8 font-normal">Call Now | Multiple Locations | Pain Relief Specialists | Book
                Appointment
                Today</span>
            <span class="px-8 font-normal" aria-hidden="true">Call Now | Multiple Locations | Pain Relief
                Specialists
                | Book
                Appointment
                Today</span>
            <span class="px-8 font-normal" aria-hidden="true">Call Now | Multiple Locations | Pain Relief
                Specialists
                | Book
                Appointment
                Today</span>
            <span class="px-8 font-normal" aria-hidden="true">Call Now | Multiple Locations | Pain Relief
                Specialists
                | Book
                Appointment
                Today</span>
        </div>
    </div>

    <style>
        @keyframes marquee-ltr {
            0% {
                transform: translateX(-50%);
            }

            100% {
                transform: translateX(0);
            }
        }

        .marquee-content {
            animation: marquee-ltr 40s linear infinite;
        }

        .marquee-container:hover .marquee-content {
            animation-play-state: paused;
        }

        .nav-link-active {
            border-bottom: 2px solid white;
        }
    </style>

    <!-- Header / Navbar -->
    <header class="w-full sticky top-0 z-50">
        <nav
            class="bg-[#0b5ca1] text-white py-2 border-t border-white/5 uppercase font-bold tracking-[0.15em] text-[11px]">
            <div class="max-w-7xl mx-auto px-8 flex items-center justify-between">
                <div class="flex-shrink-0">
                    <a href="index.php">
                        <img class="h-14 w-auto mb-2" src="https://diagnosticspinecare.com/images/footer-log.png"
                            alt="Diagnostic Spine Care">
                    </a>
                </div>
                <div class="hidden lg:flex items-center space-x-6">
                    <a href="index.php" class="hover:text-[#0086c9] transition">Home</a>
                    <a href="about.php" class="hover:text-[#0086c9] transition flex items-center gap-1">About</a>
                    <a href="treatment.php" class="hover:text-[#0086c9] transition">Treatment Options</a>
                    <a href="pain-conditions.php" class="hover:text-[#0086c9] transition flex items-center gap-1">Pain
                        Conditions</a>
                    <a href="#" class="hover:text-[#0086c9] transition">Wellness</a>
                    <a href="education.php"
                        class="hover:text-[#0086c9] transition flex items-center gap-1">Resources</a>
                    <a href="blog.php" class="nav-link-active pb-1">Blog</a>
                    <a href="contact.php" class="hover:text-[#0086c9] transition flex items-center gap-1">Contact</a>
                </div>
                <div class="lg:hidden text-white cursor-pointer">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </div>
            </div>
        </nav>
    </header>

    <!-- Smart Hero -->
    <section class="soft-gradient pt-20 pb-32 px-4">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="space-y-8 order-2 lg:order-1 text-center lg:text-left">
                <div
                    class="inline-flex items-center gap-3 bg-white/50 backdrop-blur px-4 py-2 rounded-full premium-shadow">
                    <span class="w-2 h-2 bg-[#0086c9] rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#0e3a5f]">Expert Guidance</span>
                </div>
                <h1 class="font-serif text-[#0e3a5f] text-4xl md:text-6xl font-medium leading-[1.1]">
                    A New Era of <br class="hidden md:block"> Spine Care Excellence
                </h1>
                <p class="text-gray-500 text-lg md:text-xl font-light max-w-xl mx-auto lg:mx-0">
                    Understanding the path to recovery shouldn't be complicated. We're here to guide you back to the
                    life you love.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-8 pt-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-white premium-shadow">
                            <img src="assets/Diagnostic.jpg" alt="Dr. Diagnostic" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-bold text-[#0e3a5f]">Dr. Anil Spine Care</p>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">Spine & Pain
                                Specialist</p>
                        </div>
                    </div>
                    <div class="w-px h-10 bg-gray-200 hidden sm:block"></div>
                    <div class="text-left">
                        <p class="text-sm font-bold text-[#0e3a5f]">4 Min Read</p>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">Last Updated: Oct 2025
                        </p>
                    </div>
                </div>
                <div class="pt-10 flex justify-center lg:justify-start">
                    <a href="#content"
                        class="w-12 h-12 rounded-full border border-gray-100 flex items-center justify-center text-[#0086c9] transition-transform hover:translate-y-2 premium-shadow bg-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7-7-7">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="relative order-1 lg:order-2">
                <div class="absolute -inset-4 bg-[#0086c9]/10 rounded-[40px] blur-3xl -z-10"></div>
                <div class="rounded-[30px] overflow-hidden premium-shadow transform rotate-1">
                    <img src="https://placehold.co/800x1000?text=Patient+Comfort" alt="Relatable Medical Care"
                        class="w-full h-auto">
                </div>
                <div
                    class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl premium-shadow border border-gray-50 flex items-center gap-4 animate-bounce">
                    <div class="w-10 h-10 bg-[#f0f7fb] rounded-full flex items-center justify-center text-[#0086c9]">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Success Rate</p>
                        <p class="text-xl font-bold text-[#0e3a5f]">98% Patient Relief</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Strip -->
    <section class="max-w-7xl mx-auto px-4 -mt-16 relative z-20">
        <div
            class="bg-white rounded-3xl premium-shadow grid grid-cols-2 lg:grid-cols-4 p-8 border border-gray-50 divide-x divide-gray-100">
            <div class="p-4 text-center">
                <p class="text-3xl font-serif text-[#0086c9] mb-1 font-bold">15+</p>
                <p class="text-[11px] uppercase tracking-[0.2em] font-black text-gray-400">Years Experience</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-3xl font-serif text-[#0086c9] mb-1 font-bold">10k+</p>
                <p class="text-[11px] uppercase tracking-[0.2em] font-black text-gray-400">Patients Treated</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-3xl font-serif text-[#0086c9] mb-1 font-bold">High</p>
                <p class="text-[11px] uppercase tracking-[0.2em] font-black text-gray-400">Success Rate</p>
            </div>
            <div class="p-4 text-center">
                <div class="flex justify-center gap-2 mb-2">
                    <div class="w-4 h-4 bg-[#0e3a5f] rounded-xs"></div>
                    <div class="w-4 h-4 bg-[#0086c9] rounded-xs"></div>
                </div>
                <p class="text-[11px] uppercase tracking-[0.2em] font-black text-gray-400">All Major Insurances</p>
            </div>
        </div>
    </section>

    <!-- Symptom Visual Section -->
    <section id="content" class="py-32 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-20 space-y-4">
                <h2 class="font-serif text-[#0e3a5f] text-4xl md:text-5xl font-medium">Common Symptoms</h2>
                <p class="text-gray-400 text-lg font-light max-w-2xl mx-auto">Identifying your pain is the first step
                    toward lasting relief. Do any of these feel familiar?</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div
                    class="bg-[#fcfdfd] p-10 rounded-3xl border border-gray-50 premium-shadow group hover:bg-[#0e3a5f] transition-colors duration-500">
                    <div
                        class="w-16 h-16 bg-[#f0f7fb] rounded-2xl flex items-center justify-center text-[#0086c9] mb-8 group-hover:bg-white/10 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="font-serif text-[#0e3a5f] text-2xl mb-4 group-hover:text-white transition">Sharp Shooting
                        Pain</h3>
                    <p class="text-gray-500 font-light leading-relaxed group-hover:text-white/70 transition">Often felt
                        as an electric shock moving down the legs or arms during movement.</p>
                </div>
                <div
                    class="bg-[#fcfdfd] p-10 rounded-3xl border border-gray-50 premium-shadow group hover:bg-[#0e3a5f] transition-colors duration-500">
                    <div
                        class="w-16 h-16 bg-[#f0f7fb] rounded-2xl flex items-center justify-center text-[#0086c9] mb-8 group-hover:bg-white/10 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z" />
                        </svg>
                    </div>
                    <h3 class="font-serif text-[#0e3a5f] text-2xl mb-4 group-hover:text-white transition">Constant
                        Stiffness</h3>
                    <p class="text-gray-500 font-light leading-relaxed group-hover:text-white/70 transition">A dull ache
                        and limited range of motion that is usually worse in the morning.</p>
                </div>
                <div
                    class="bg-[#fcfdfd] p-10 rounded-3xl border border-gray-50 premium-shadow group hover:bg-[#0e3a5f] transition-colors duration-500">
                    <div
                        class="w-16 h-16 bg-[#f0f7fb] rounded-2xl flex items-center justify-center text-[#0086c9] mb-8 group-hover:bg-white/10 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="font-serif text-[#0e3a5f] text-2xl mb-4 group-hover:text-white transition">Localized
                        Weakness</h3>
                    <p class="text-gray-500 font-light leading-relaxed group-hover:text-white/70 transition">Difficulty
                        griping objects or feeling 'heavy' in specific muscle groups.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="pb-32 px-4">
        <div class="max-w-5xl mx-auto rounded-[40px] overflow-hidden premium-shadow relative group">
            <div id="video-placeholder" class="relative cursor-pointer" onclick="loadVideo()">
                <img src="https://placehold.co/1200x675?text=Procedure+Explanation+Video" alt="Video Thumbnail"
                    class="w-full aspect-video object-cover transition transform duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-[#0e3a5f]/20 flex items-center justify-center">
                    <button
                        class="w-24 h-24 bg-white/30 backdrop-blur-md border border-white/50 rounded-full flex items-center justify-center transition-all duration-300 group-hover:scale-110 pointer-events-none">
                        <svg class="w-10 h-10 text-white translate-x-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </button>
                </div>
            </div>
            <div id="video-player" class="hidden w-full aspect-video"></div>
        </div>
    </section>

    <!-- Story Content Blocks -->
    <section class="py-20 px-4">
        <div class="max-w-4xl mx-auto space-y-24">
            <div class="space-y-8">
                <h2 class="font-serif text-[#0e3a5f] text-3xl font-medium">Why it happens</h2>
                <div class="bg-[#f0f7fb] p-10 md:p-14 rounded-[30px] border border-white premium-shadow">
                    <p class="text-gray-600 font-light text-lg leading-relaxed mb-8">
                        Most chronic back pain isn't just a simple injury. It's often the result of complex
                        physiological changes in the spine, including disc degeneration, nerve compression, or joint
                        inflammation.
                    </p>
                    <p class="text-gray-600 font-light text-lg leading-relaxed">
                        When the central nervous system stays on high alert for too long, it can create a 'loop' of pain
                        that continues even after the initial physical cause has stabilized.
                    </p>
                </div>
            </div>

            <div class="space-y-8">
                <h2 class="font-serif text-[#0e3a5f] text-3xl font-medium">When to worry</h2>
                <div class="bg-white p-10 md:p-14 rounded-[30px] border border-red-50 premium-shadow">
                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <span
                                class="w-6 h-6 bg-red-50 text-red-500 rounded-full flex items-center justify-center flex-shrink-0 mt-1"><svg
                                    class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" />
                                </svg></span>
                            <p class="text-gray-600 font-light">Pain that wakes you up consistently in the middle of the
                                night.</p>
                        </li>
                        <li class="flex items-start gap-4">
                            <span
                                class="w-6 h-6 bg-red-50 text-red-500 rounded-full flex items-center justify-center flex-shrink-0 mt-1"><svg
                                    class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" />
                                </svg></span>
                            <p class="text-gray-600 font-light">Numbness or tingling that spreads to your extremities.
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Treatment Timeline -->
    <section class="py-32 bg-[#f9fbff]">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="font-serif text-[#0e3a5f] text-4xl text-center mb-24 font-medium">Your Path To Recovery</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="timeline-step text-center space-y-6 relative">
                    <div
                        class="timeline-dot w-16 h-16 bg-[#0086c9] text-white rounded-full flex items-center justify-center mx-auto relative z-10 premium-shadow text-xl font-bold">
                        1</div>
                    <div class="space-y-2">
                        <h4 class="font-bold text-[#0e3a5f]">Consultation</h4>
                        <p class="text-gray-400 text-[13px] font-light">Comprehensive diagnostic mapping of your pain.
                        </p>
                    </div>
                </div>
                <div class="timeline-step text-center space-y-6 relative">
                    <div
                        class="timeline-dot w-16 h-16 bg-[#0086c9] text-white rounded-full flex items-center justify-center mx-auto relative z-10 premium-shadow text-xl font-bold">
                        2</div>
                    <div class="space-y-2">
                        <h4 class="font-bold text-[#0e3a5f]">Diagnosis</h4>
                        <p class="text-gray-400 text-[13px] font-light">Identifying the precise physiological root
                            cause.</p>
                    </div>
                </div>
                <div class="timeline-step text-center space-y-6 relative">
                    <div
                        class="timeline-dot w-16 h-16 bg-[#0086c9] text-white rounded-full flex items-center justify-center mx-auto relative z-10 premium-shadow text-xl font-bold">
                        3</div>
                    <div class="space-y-2">
                        <h4 class="font-bold text-[#0e3a5f]">Procedure</h4>
                        <p class="text-gray-400 text-[13px] font-light">Minimally invasive targeted treatment protocol.
                        </p>
                    </div>
                </div>
                <div class="timeline-step text-center space-y-6 relative">
                    <div
                        class="timeline-dot w-16 h-16 bg-[#0086c9] text-white rounded-full flex items-center justify-center mx-auto relative z-10 premium-shadow text-xl font-bold">
                        4</div>
                    <div class="space-y-2">
                        <h4 class="font-bold text-[#0e3a5f]">Recovery</h4>
                        <p class="text-gray-400 text-[13px] font-light">Guided restoration of mobility and function.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Accordion -->
    <section class="py-32 px-4">
        <div class="max-w-3xl mx-auto">
            <h2 class="font-serif text-[#0e3a5f] text-4xl text-center mb-16 font-medium">Reassuring Answers</h2>
            <div class="space-y-4">
                <div class="faq-item bg-white rounded-2xl border border-gray-100 premium-shadow overflow-hidden">
                    <button class="w-full px-8 py-6 text-left flex justify-between items-center group"
                        onclick="toggleFaq(this)">
                        <span class="font-bold text-[#0e3a5f] group-hover:text-[#0086c9] transition">Will I need
                            long-term medication?</span>
                        <svg class="faq-icon w-6 h-6 text-[#0086c9] transition-transform duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="px-8 pb-8 text-gray-500 font-light leading-relaxed">Our goal is to reduce reliance
                            on medication by treating the source of your pain directly. Many patients are able to
                            significantly reduce or eliminate pain meds post-procedure.</div>
                    </div>
                </div>
                <div class="faq-item bg-white rounded-2xl border border-gray-100 premium-shadow overflow-hidden">
                    <button class="w-full px-8 py-6 text-left flex justify-between items-center group"
                        onclick="toggleFaq(this)">
                        <span class="font-bold text-[#0e3a5f] group-hover:text-[#0086c9] transition">Is the procedure
                            painful?</span>
                        <svg class="faq-icon w-6 h-6 text-[#0086c9] transition-transform duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div class="faq-content">
                        <div class="px-8 pb-8 text-gray-500 font-light leading-relaxed">We use local anesthesia and
                            light sedation to ensure you are comfortable throughout. Most procedures involve only a tiny
                            nick and minimal discomfort.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Doctor CTA Section -->
    <section class="py-20 px-4">
        <div
            class="max-w-7xl mx-auto bg-[#0e3a5f] rounded-[50px] overflow-hidden flex flex-col lg:flex-row items-center relative">
            <div class="lg:w-1/2 h-[500px] md:h-[600px] overflow-hidden">
                <img src="assets/Diagnostic.jpg" alt="Dr. Diagnostic" class="w-full h-full object-cover">
            </div>
            <div class="lg:w-1/2 p-12 md:p-20 space-y-8">
                <p class="text-[#0086c9] text-xs font-black uppercase tracking-[0.4em]">Expert Care</p>
                <h2 class="font-serif text-white text-4xl md:text-5xl font-medium leading-tight">You're in safe hands.
                </h2>
                <p class="text-white/70 font-light text-lg leading-relaxed">
                    With over 15 years specializing in interventional spine medicine, Dr. Anil Spine Care combines academic
                    excellence with a deeply human, compassionate approach to recovery.
                </p>
                <a href="contact.php"
                    class="inline-block bg-[#0086c9] text-white px-12 py-5 rounded-full font-bold text-xs tracking-[0.2em] uppercase hover:bg-white hover:text-[#0e3a5f] transition shadow-2xl">Book
                    My Consultation</a>
            </div>
            <!-- Trust badge overlay -->
            <div
                class="absolute top-10 right-10 hidden lg:block bg-white/10 backdrop-blur rounded-2xl p-6 border border-white/20">
                <p class="text-white font-serif text-2xl font-bold italic mb-1">C360 Certified</p>
                <p class="text-white/50 text-[10px] uppercase tracking-widest font-black">Spine Excellence Award</p>
            </div>
        </div>
    </section>

    <!-- Related Blogs -->
    <section class="py-32 px-4 bg-[#fcfdfd]">
        <div class="max-w-7xl mx-auto">
            <h2 class="font-serif text-[#0e3a5f] text-4xl text-center mb-16 font-medium">Continue Learning</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <a href="#"
                    class="group bg-white rounded-3xl overflow-hidden premium-shadow border border-gray-50 transition transform hover:-translate-y-2">
                    <div class="aspect-video overflow-hidden">
                        <img src="https://placehold.co/800x500?text=Spine+Health"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-8">
                        <p class="text-[10px] uppercase font-black tracking-widest text-[#0086c9] mb-4">Patient Life</p>
                        <h4 class="font-serif text-xl text-[#0e3a5f] mb-4">Ergonomics for Remote Work</h4>
                        <p class="text-gray-400 text-sm font-light mb-6">Simple changes to your home office that can
                            save your neck and back.</p>
                        <div
                            class="flex items-center gap-2 text-[#0086c9] font-bold text-[11px] uppercase tracking-widest">
                            Read More <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" />
                            </svg>
                        </div>
                    </div>
                </a>
                <a href="#"
                    class="group bg-white rounded-3xl overflow-hidden premium-shadow border border-gray-50 transition transform hover:-translate-y-2">
                    <div class="aspect-video overflow-hidden">
                        <img src="https://placehold.co/800x500?text=Procedure+Guide"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-8">
                        <p class="text-[10px] uppercase font-black tracking-widest text-[#0086c9] mb-4">Procedures</p>
                        <h4 class="font-serif text-xl text-[#0e3a5f] mb-4">What is Ablation Therapy?</h4>
                        <p class="text-gray-400 text-sm font-light mb-6">A deep dive into how we safely target and quiet
                            overactive pain nerves.</p>
                        <div
                            class="flex items-center gap-2 text-[#0086c9] font-bold text-[11px] uppercase tracking-widest">
                            Read More <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" />
                            </svg>
                        </div>
                    </div>
                </a>
                <a href="#"
                    class="group bg-white rounded-3xl overflow-hidden premium-shadow border border-gray-50 transition transform hover:-translate-y-2">
                    <div class="aspect-video overflow-hidden">
                        <img src="https://placehold.co/800x500?text=Patient+Success"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-8">
                        <p class="text-[10px] uppercase font-black tracking-widest text-[#0086c9] mb-4">Inspiration</p>
                        <h4 class="font-serif text-xl text-[#0e3a5f] mb-4">Patient Story: Return to Golf</h4>
                        <p class="text-gray-400 text-sm font-light mb-6">How Michael overcame years of SI joint pain to
                            win his local tournament.</p>
                        <div
                            class="flex items-center gap-2 text-[#0086c9] font-bold text-[11px] uppercase tracking-widest">
                            Read More <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" />
                            </svg>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Floating Appointment Button -->
    <a href="contact.php"
        class="fixed bottom-10 right-10 z-[100] bg-[#0086c9] text-white px-8 py-4 rounded-full font-bold text-xs tracking-[0.2em] uppercase premium-shadow transition transform hover:scale-105 hover:bg-[#0e3a5f] flex items-center gap-3">
        Book Appointment
        <span class="flex h-2 w-2 relative">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
        </span>
    </a>

    <!-- Footer (Reused) -->
    <footer class="bg-white pt-24 pb-12 px-4 text-center border-t border-gray-100">
        <div class="max-w-7xl mx-auto">
            <a href="index.php">
                <img class="h-20 w-auto mx-auto mb-10 opacity-90"
                    src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='250' height='80' viewBox='0 0 250 80'><path d='M20 10 Q 30 40 10 70' stroke='%230e3a5f' stroke-width='3' fill='none'/><text x='50' y='45' font-family='Playfair Display' font-size='28' fill='%230e3a5f' font-weight='bold'>DIAGNOSTIC</text><text x='50' y='65' font-family='Inter' font-size='12' fill='%230e3a5f' letter-spacing='2'>SPINE CARE</text></svg>"
                    alt="Diagnostic Spine Care">
            </a>

            <h2 class="font-serif text-[#0e3a5f] text-4xl md:text-5xl mb-6 font-medium">Call Us! <a
                    href="tel:6319568354" class="hover:text-[#0086c9] transition">(631) 956-8354</a></h2>
            <p class="text-[#0e3a5f]/60 font-bold text-sm tracking-widest uppercase mb-12">Email: <a
                    href="mailto:newyorkpaindoc@gmail.com"
                    class="hover:text-[#0086c9] transition lowercase">newyorkpaindoc@gmail.com</a></p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-20 max-w-4xl mx-auto text-left">
                <!-- Location 1 -->
                <div
                    class="bg-gray-50 p-8 rounded-2xl border border-gray-100 hover:border-[#0086c9]/30 transition-all group shadow-sm">
                    <div class="flex items-center gap-4 mb-4">
                        <div
                            class="w-10 h-10 bg-[#0086c9]/10 rounded-full flex items-center justify-center text-[#0086c9] group-hover:bg-[#0086c9] group-hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h4 class="font-serif text-[#0e3a5f] text-xl font-medium">Our Location</h4>
                    </div>
                    <p class="text-gray-500 font-light leading-relaxed">652 Suffolk Ave,<br>Brentwood, NY 11717</p>
                </div>
                <!-- Location 2 -->
                <div
                    class="bg-gray-50 p-8 rounded-2xl border border-gray-100 hover:border-[#0086c9]/30 transition-all group shadow-sm">
                    <div class="flex items-center gap-4 mb-4">
                        <div
                            class="w-10 h-10 bg-[#0086c9]/10 rounded-full flex items-center justify-center text-[#0086c9] group-hover:bg-[#0086c9] group-hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h4 class="font-serif text-[#0e3a5f] text-xl font-medium">Our Location</h4>
                    </div>
                    <p class="text-gray-500 font-light leading-relaxed">1 Arrowwood Ln,<br>Melville, NY 11747</p>
                </div>
            </div>

            <div class="flex justify-center gap-6 mb-20">
                <a href="#"
                    class="w-12 h-12 rounded-full border border-gray-100 flex items-center justify-center text-[#0086c9] hover:bg-[#0086c9] hover:text-white transition-all"><svg
                        class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                    </svg></a>
                <a href="#"
                    class="w-12 h-12 rounded-full border border-gray-100 flex items-center justify-center text-[#0086c9] hover:bg-[#0086c9] hover:text-white transition-all"><svg
                        class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2c5.514 0 10 4.486 10 10s-4.486 10-10 10-10-4.486-10-10 4.486-10 10-10zm0-2c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm-2 8c0 .552-.448 1-1 1s-1-.448-1-1 .448-1 1-1 1 .448 1 1zm0 3.5c0 .552-.448 1-1 1s-1-.448-1-1 .448-1 1-1 1 .448 1 1zm2.5-3.5c0 .552-.448 1-1 1s-1-.448-1-1 .448-1 1-1 1 .448 1 1zm0 3.5c0 .552-.448 1-1 1s-1-.448-1-1 .448-1 1-1 1 .448 1 1zm2.5-3.5c0 .552-.448 1-1 1s-1-.448-1-1 .448-1 1-1 1 .448 1 1zm0 3.5c0 .552-.448 1-1 1s-1-.448-1-1 .448-1 1-1 1 .448 1 1z" />
                    </svg></a>
                <a href="#"
                    class="w-12 h-12 rounded-full border border-gray-100 flex items-center justify-center text-[#0086c9] hover:bg-[#0086c9] hover:text-white transition-all"><svg
                        class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.332 3.608 1.308.975.975 1.245 2.242 1.308 3.608.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.062 1.366-.332 2.633-1.308 3.608-.975.975-2.242 1.245-3.608 1.308-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.366-.062-2.633-.332-3.608-1.308-.975-.975-1.245-2.242-1.308-3.608-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.062-1.366.332-2.633 1.308-3.608.975-.975 2.242-1.245 3.608-1.308 1.266-.058-1.646-.07 4.85-.07zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948s.014 3.667.072 4.947c.2 4.337 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072s3.667-.014 4.947-.072c4.337-.2 6.78-2.618 6.98-6.98.058-1.281.072-1.689.072-4.948s-.014-3.667-.072-4.947c-.2-4.337-2.618-6.78-6.98-6.98-1.281-.059-1.689-.073-4.948-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.162 6.162 6.162 6.162-2.759-6.162-6.162-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.791-4-4s1.791-4 4-4 4 1.791 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                    </svg></a>
            </div>
        </div>

        <div class="bg-[#0e3a5f] py-4 text-white text-[10px] md:text-[11px] uppercase tracking-[0.4em] font-black">
            <p>© 2025 Diagnostic Spine Care | Designed by dmarketingpro ®</p>
        </div>
    </footer>

    <script>
        function loadVideo() {
            const placeholder = document.getElementById('video-placeholder');
            const player = document.getElementById('video-player');
            placeholder.classList.add('hidden');
            player.classList.remove('hidden');
            player.innerHTML = `
                <video class="w-full h-full" controls autoplay>
                    <source src="assets/banner.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            `;
        }

        function toggleFaq(button) {
            const item = button.parentElement;
            const content = item.querySelector('.faq-content');
            const isActive = item.classList.contains('active');

            document.querySelectorAll('.faq-item').forEach(f => f.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        }
    </script>


    <script src="assets/js/global-init.js"></script>
</body>

</html>
