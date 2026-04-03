<?php
// Send 404 Header
header("HTTP/1.1 404 Not Found");

$pageTitle = '404 - Page Not Found - Diagnostic Spine Care';
include 'inc/head.php';
include 'inc/header.php';
?>

<main class="bg-gray-50 py-24 md:py-32">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <div class="mb-8 flex justify-center">
            <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-12 h-12 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>
        
        <h1 class="text-7xl md:text-9xl font-serif text-[#0e3a5f] font-black mb-4">404</h1>
        <h2 class="text-2xl md:text-3xl font-serif text-gray-800 font-medium mb-6">Page Not Found</h2>
        <p class="text-gray-500 max-w-md mx-auto mb-10 text-lg leading-relaxed">
            The treatment or page you are looking for might have been moved, renamed, or is temporarily unavailable.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="index" class="w-full sm:w-auto bg-[#0086c9] text-white px-10 py-4 rounded-full font-bold uppercase tracking-widest text-xs hover:bg-[#0e3a5f] transition shadow-lg">
                Return Home
            </a>
            <a href="contact" class="w-full sm:w-auto bg-white text-[#0e3a5f] border border-gray-200 px-10 py-4 rounded-full font-bold uppercase tracking-widest text-xs hover:bg-gray-50 transition shadow-sm">
                Contact Support
            </a>
        </div>
    </div>
</main>

<script src="assets/js/global-init.js"></script>

<?php include 'inc/footer.php'; ?>
