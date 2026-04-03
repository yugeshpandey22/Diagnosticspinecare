<?php 
$pageTitle = 'Pain Condition Detail - Diagnostic Spine Care';
ob_start(); ?>
    <style>
        .watermark {
            opacity: 0.03;
            pointer-events: none;
        }

        .cta-gradient {
            background: linear-gradient(135deg, #0e3a5f 0%, #0086c9 100%);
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
        <div class="h-[400px] md:h-[650px] overflow-hidden">
            <img src="https://placehold.co/1200x800?text=Pain+Condition+Image" alt="Pain Condition"
                class="w-full h-full object-cover">
        </div>
        <div class="bg-[#fcfcfc] flex flex-col justify-center px-10 py-16 md:px-24 relative overflow-hidden">
            <div class="absolute inset-0 flex items-center justify-center watermark">
                <img src="https://diagnosticspinecare.com/images/footer-log.png" alt="Watermark" class="w-[80%] h-auto">
            </div>
            <div class="relative z-10 text-center md:text-left">
                <h1 class="font-serif text-[#0e3a5f] text-4xl md:text-6xl font-medium leading-tight mb-12">
                    Chronic Cervical Pain
                </h1>
                <div class="flex justify-center md:justify-start">
                    <svg class="w-12 h-12 text-[#0086c9] animate-bounce" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 14l-7 7-7-7m14-8l-7 7-7-7">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-16">

            <!-- Left Contact Form Card -->
            <aside class="lg:col-span-4">
                <div class="bg-white p-8 shadow-[0_15px_40px_rgba(0,0,0,0.08)] border-t-4 border-[#0086c9]">
                    <h3 class="font-serif text-[#0e3a5f] text-2xl mb-8 font-medium">Have a question?</h3>
                    <form class="space-y-6 ajax-enquiry-form">
                        <div class="space-y-1">
                            <input type="text" name="name" required placeholder="Full Name"
                                class="w-full px-4 py-3 border border-gray-200 focus:outline-none focus:border-[#0086c9] bg-white text-sm">
                        </div>
                        <div class="space-y-1">
                            <input type="tel" name="phone" required placeholder="Phone Number"
                                class="w-full px-4 py-3 border border-gray-200 focus:outline-none focus:border-[#0086c9] bg-white text-sm">
                        </div>
                        <div class="space-y-1">
                            <select name="insurance" required
                                class="w-full px-4 py-3 border border-gray-200 focus:outline-none focus:border-[#0086c9] bg-white text-sm text-gray-400 appearance-none bg-[url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'%23999\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 9l-7 7-7-7\'/></svg>')] bg-[length:20px] bg-[right_1rem_center] bg-no-repeat">
                                <option value="" disabled selected>--Select Insurance--</option>
                                <option value="Aetna">Aetna</option>
                                <option value="Blue Cross Blue Shield">Blue Cross Blue Shield</option>
                                <option value="Cigna">Cigna</option>
                                <option value="Medicare">Medicare</option>
                                <option value="UnitedHealthcare">UnitedHealthcare</option>
                                <option value="GHI / EmblemHealth">GHI / EmblemHealth</option>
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
                                    reply help for more information. see our <a href="#"
                                        class="text-[#0086c9] hover:underline font-bold">privacy policy</a>
                                </span>
                            </label>
                        </div>
                        <button type="submit"
                            class="w-full bg-[#0b5ca1] text-white py-4 font-bold text-xs tracking-[0.2em] uppercase hover:bg-[#0e3a5f] transition shadow-lg">Submit</button>
                    </form>
                </div>
            </aside>

            <!-- Right Article + FAQ -->
            <main class="lg:col-span-8">
                <div class="prose prose-slate max-w-none mb-16">
                    <p class="text-gray-500 text-lg leading-relaxed mb-8 font-light italic">
                        Cervical pain is pain in the neck which can be caused by numerous spinal issues. It is one of
                        the most common medical conditions worldwide and can be extremely debilitating for patients.
                    </p>
                    <h4 class="font-serif text-[#0e3a5f] text-2xl mb-6 font-medium">What is Cervical Pain?</h4>
                    <p class="text-gray-500 mb-8 leading-relaxed font-light">
                        Chronic cervical pain usually results from abnormalities in the soft tissues – the muscles,
                        ligaments, and nerves – as well as in the vertebrae and the joints of the spine. The most common
                        causes are inflammatory diseases, injuries, or mechanical/medical issues such as disc
                        herniations or spinal stenosis.
                    </p>
                    <p class="text-gray-500 mb-8 leading-relaxed font-light">
                        Our approach focuses on identifying the root cause of your neck pain and providing targeted,
                        minimally invasive treatments to restore mobility and quality of life.
                    </p>
                </div>

                <!-- FAQ Section -->
                <div class="space-y-4">
                    <h4 class="font-serif text-[#0e3a5f] text-2xl mb-8 font-medium">Frequently Asked Questions</h4>

                    <div class="border border-gray-100 p-6 bg-[#fcfcfc]">
                        <h5 class="font-bold text-[#0e3a5f] mb-3 flex items-center gap-3">
                            <span class="text-[#0086c9]">+</span> How is cervical pain diagnosed?
                        </h5>
                        <p class="text-gray-500 text-sm font-light pl-6">Diagnosis typically involves a physical
                            examination followed by imaging such as X-rays, MRI, or CT scans to identify specific
                            structural issues.</p>
                    </div>

                    <div class="border border-gray-100 p-6 bg-[#fcfcfc]">
                        <h5 class="font-bold text-[#0e3a5f] mb-3 flex items-center gap-3">
                            <span class="text-[#0086c9]">+</span> What are common treatment options?
                        </h5>
                        <p class="text-gray-500 text-sm font-light pl-6">Treatments range from physical therapy and
                            medication to interventional procedures like epidural steroid injections or facet joint
                            ablation.</p>
                    </div>

                    <div class="border border-gray-100 p-6 bg-[#fcfcfc]">
                        <h5 class="font-bold text-[#0e3a5f] mb-3 flex items-center gap-3">
                            <span class="text-[#0086c9]">+</span> Is surgery always necessary?
                        </h5>
                        <p class="text-gray-500 text-sm font-light pl-6">No, surgery is often a last resort. Many
                            patients find significant relief through conservative and interventional pain management.
                        </p>
                    </div>
                </div>
            </main>
        </div>
    </section>

    <!-- Previous / Next Navigation Strip -->
    <section class="bg-[#0e3a5f] text-white">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row divide-y md:divide-y-0 md:divide-x divide-white/10">
            <a href="#" class="flex-1 px-10 py-12 flex items-center justify-between hover:bg-white/5 transition group">
                <div class="flex items-center gap-6">
                    <svg class="w-8 h-8 opacity-20 group-hover:opacity-100 transition" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.3em] font-black opacity-40 mb-1">Previous Condition
                        </p>
                        <h4 class="font-serif text-xl font-medium">Lower Back Pain</h4>
                    </div>
                </div>
            </a>
            <a href="#"
                class="flex-1 px-10 py-12 flex items-center justify-between text-right hover:bg-white/5 transition group">
                <div class="flex items-center gap-6 flex-row-reverse w-full">
                    <svg class="w-8 h-8 opacity-20 group-hover:opacity-100 transition" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.3em] font-black opacity-40 mb-1">Next Condition</p>
                        <h4 class="font-serif text-xl font-medium">Sacroiliac Joint Pain</h4>
                    </div>
                </div>
            </a>
        </div>
    </section>

    <!-- CTA Help Banner -->
    <section class="cta-gradient py-20 text-white">
        <div
            class="max-w-7xl mx-auto px-6 flex flex-col lg:flex-row items-center justify-between gap-12 text-center lg:text-left">
            <div>
                <h3 class="font-serif text-4xl mb-4 font-medium">We Are Here To Help!</h3>
                <p class="text-base opacity-80 font-light max-w-xl">Contact us today to learn how we can help you feel
                    your best!</p>
            </div>
            <div class="flex flex-col md:flex-row items-center gap-10">
                <div>
                    <p class="text-[10px] uppercase tracking-[0.25em] opacity-60 font-black mb-2">Direct Line</p>
                    <p class="font-serif text-4xl"><a href="tel:6319568354" class="hover:text-white/80 transition">(631)
                            956-8354</a></p>
                </div>
                <a href="contact.php"
                    class="bg-white text-[#0e3a5f] px-12 py-5 text-[12px] font-black tracking-[0.3em] uppercase hover:bg-[#0e3a5f] hover:text-white transition shadow-2xl">Contact
                    Us</a>
            </div>
        </div>
    </section>

    <?php include 'inc/footer.php'; ?>
    <script src="assets/js/global-init.js"></script>
</body>

</html>