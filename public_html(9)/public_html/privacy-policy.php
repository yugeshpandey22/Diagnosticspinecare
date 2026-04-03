<?php 
$pageTitle = 'Privacy Policy - Diagnostic Spine Care';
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

<main class="bg-gray-50 pt-16 pb-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        
        <!-- Page Header -->
        <header class="mb-12 text-center">
            <h1 class="text-4xl md:text-5xl font-serif text-[#0e3a5f] font-medium mb-4 tracking-tight">Privacy Policy</h1>
            <p class="text-sm uppercase tracking-[0.2em] text-[#0086c9] font-bold">Effective Date: <?= date('F d, Y') ?></p>
            <div class="mt-6 w-24 h-1 bg-[#0086c9] mx-auto"></div>
        </header>

        <article class="bg-white rounded-[32px] shadow-[0_20px_50px_rgba(14,58,95,0.08)] p-8 md:p-16 prose prose-slate max-w-none">
            
            <!-- Introduction -->
            <section class="mb-12">
                <h2 class="text-2xl font-serif text-[#0e3a5f] font-semibold mb-6 border-l-4 border-[#0086c9] pl-6">1. Introduction</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    <strong>Anil Patil MD PC</strong> values the privacy of your communication and is committed to safeguarding your contact and content data. We understand the sensitivity of personal health-related communications and maintain strict protocols to ensure your data remains secure. 
                </p>
                <div class="mt-4 p-4 bg-blue-50/50 rounded-xl border border-blue-100 flex items-start gap-3">
                    <svg class="w-6 h-6 text-[#0086c9] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <p class="text-sm text-[#0e3a5f] font-medium italic">We do not sell or share contact or content data with third parties.</p>
                </div>
            </section>

            <!-- Collection and Use -->
            <section class="mb-12">
                <h2 class="text-2xl font-serif text-[#0e3a5f] font-semibold mb-6 border-l-4 border-[#0086c9] pl-6">2. Collection and Use of Data</h2>
                <p class="text-gray-600 leading-relaxed mb-6">
                    When you communicate with Anil Patil MD PC via SMS, we may collect specific information to facilitate professional communication:
                </p>
                <div class="grid md:grid-cols-2 gap-4 mb-8">
                    <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="text-sm font-bold text-[#0e3a5f] uppercase tracking-wider mb-2">Data Types Collected</h3>
                        <ul class="space-y-2 text-gray-600 list-disc list-inside">
                            <li>Your personal phone number</li>
                            <li>The content of your messages</li>
                        </ul>
                    </div>
                    <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="text-sm font-bold text-[#0e3a5f] uppercase tracking-wider mb-2">Operational Use</h3>
                        <ul class="space-y-2 text-gray-600 list-disc list-inside">
                            <li>Responding to your inquiries</li>
                            <li>Providing customer support</li>
                        </ul>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed italic">
                    This information is used solely for responding to your messages and providing support and assistance. We will not use your data for any other purpose without your written consent.
                </p>
            </section>

            <!-- Protection -->
            <section class="mb-12">
                <h2 class="text-2xl font-serif text-[#0e3a5f] font-semibold mb-6 border-l-4 border-[#0086c9] pl-6">3. Protection of Data</h2>
                <p class="text-gray-600 leading-relaxed">
                    Anil Patil MD PC employs industry-standard security measures to protect data from unauthorized access, disclosure, alteration, or destruction. We utilize encrypted systems and administrative safeguards dedicated to ensuring the confidentiality and integrity of your communications.
                </p>
            </section>

            <!-- Disclosure -->
            <section class="mb-12">
                <h2 class="text-2xl font-serif text-[#0e3a5f] font-semibold mb-6 border-l-4 border-[#0086c9] pl-6">4. Disclosure of Data</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Anil Patil MD PC does not disclose contact or content data to third parties unless:
                </p>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3 p-4 bg-orange-50/30 rounded-xl border border-orange-100">
                        <svg class="w-5 h-5 text-orange-500 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span class="text-gray-700">Required by law (e.g., subpoenas or court orders).</span>
                    </li>
                    <li class="flex items-start gap-3 p-4 bg-orange-50/30 rounded-xl border border-orange-100">
                        <svg class="w-5 h-5 text-orange-500 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span class="text-gray-700">Necessary to protect the rights, property, or safety of Anil Patil MD PC, its users, or others.</span>
                    </li>
                </ul>
            </section>

            <!-- Your Rights -->
            <section class="mb-12">
                <h2 class="text-2xl font-serif text-[#0e3a5f] font-semibold mb-6 border-l-4 border-[#0086c9] pl-6">5. Your Rights</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    As a patient or user, you have specific rights regarding your personal information:
                </p>
                <ul class="list-disc list-inside space-y-2 text-gray-600 pl-4 mb-6">
                    <li>Access your contact or content data</li>
                    <li>Request corrections to inaccurate data</li>
                    <li>Request deletion of data (except where retention is required by law)</li>
                </ul>
                <p class="text-[#0e3a5f] font-semibold">
                    For assistance or to exercise your rights, please contact us at Anil Patil MD PC.
                </p>
            </section>

            <!-- Retention -->
            <section class="mb-12">
                <h2 class="text-2xl font-serif text-[#0e3a5f] font-semibold mb-6 border-l-4 border-[#0086c9] pl-6">6. Retention Policy</h2>
                <p class="text-gray-600 leading-relaxed">
                    We retain data based on legal requirements and operational needs. Data is securely deleted once it is no longer necessary for the purposes outlined in this policy or to comply with medical record retention laws.
                </p>
            </section>

            <!-- Changes -->
            <section class="mb-12">
                <h2 class="text-2xl font-serif text-[#0e3a5f] font-semibold mb-6 border-l-4 border-[#0086c9] pl-6">7. Changes to This Privacy Policy</h2>
                <p class="text-gray-600 leading-relaxed">
                    Anil Patil MD PC reserves the right to update or modify this Privacy Policy at any time. Changes will be effective immediately upon posting the revised policy on our website. We encourage you to review this policy periodically for updates.
                </p>
            </section>

            <!-- Contact Us -->
            <section class="p-8 bg-[#0e3a5f] rounded-3xl text-white">
                <h2 class="text-2xl font-serif font-semibold mb-6 underline decoration-[#0086c9] underline-offset-8">8. Contact Us</h2>
                <p class="mb-8 text-white/80 leading-relaxed">
                    If you have questions or concerns regarding this Privacy Policy or our privacy practices, please contact our administrative office:
                </p>
                <div class="space-y-4">
                    <div class="flex items-center gap-4 group cursor-pointer">
                        <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center group-hover:bg-[#0086c9] transition">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-widest text-[#0086c9] font-black">Email Support</p>
                            <a href="mailto:newyorkpaindoc@gmail.com" class="text-lg font-bold hover:underline">newyorkpaindoc@gmail.com</a>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 group cursor-pointer">
                        <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center group-hover:bg-[#0086c9] transition">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-widest text-[#0086c9] font-black">Call Us Directly</p>
                            <a href="tel:+16319568354" class="text-lg font-bold hover:underline">+1 (631) 956-8354</a>
                        </div>
                    </div>
                </div>
            </section>

        </article>

      
    </div>
</main>

    <!-- Tailwind CDN (only if Tailwind not already included) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Footer -->

    <?php include 'inc/footer.php'; ?>



    <script src="assets/js/global-init.js"></script>

</body>



</html>
