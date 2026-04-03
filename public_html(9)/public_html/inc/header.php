<div
    class="marquee-container overflow-hidden whitespace-nowrap bg-[#0e3a5f] text-white py-1.5 text-[10px] md:text-[11px] tracking-[0.2em] uppercase font-bold border-b border-white/10 relative z-[10]">

    <div class="marquee-content inline-flex">
        <span class="px-8 font-normal">Call Now | Multiple Locations | Pain Relief Specialists | Book Appointment Today</span>
        <span class="px-8 font-normal" aria-hidden="true">Call Now | Multiple Locations | Pain Relief Specialists | Book Appointment Today</span>
        <span class="px-8 font-normal" aria-hidden="true">Call Now | Multiple Locations | Pain Relief Specialists | Book Appointment Today</span>
        <span class="px-8 font-normal" aria-hidden="true">Call Now | Multiple Locations | Pain Relief Specialists | Book Appointment Today</span>
    </div>

</div>

<style>
    @keyframes marquee-ltr {
        0% { transform: translateX(-50%); }
        100% { transform: translateX(0); }
    }

    .marquee-content { animation: marquee-ltr 40s linear infinite; }
    .marquee-container:hover .marquee-content { animation-play-state: paused; }

    /* Sticky Marquee and Header Offset */
    .marquee-container {
        position: sticky;
        top: 0;
        z-index: 1001;
    }

    header {
        top: 29px !important;
    }

    @media (max-width: 768px) {
        header {
            top: 27px !important;
        }
    }

    .nav-link-active { border-bottom: 2px solid white; }
</style>

<?php
include_once "back-end/config.php";

// Get Active Categories and their services
$navCategories = mysqli_query($conn, "SELECT id, name FROM categories WHERE status = 1 ORDER BY id ASC");
$activePage = basename($_SERVER['PHP_SELF']);
?>

<!-- Header / Navbar -->
<header class="w-full sticky top-0 z-[200]">

    <!-- Main Nav -->
    <nav class="bg-[#0b5ca1] text-white py-2 border-t border-white/5 uppercase font-bold tracking-[0.15em] text-[11px]">
        <div class="max-w-7xl mx-auto px-8 flex items-center justify-between">
            <?php
            $row = mysqli_fetch_assoc(mysqli_query(
                $conn,
                "SELECT image FROM site_logo WHERE logo_type='header_logo' AND status=1 LIMIT 1"
            ));
            ?>

            <div class="flex-shrink-0">
                <a href="index.php">
                    <img class="h-14 w-auto mb-2" src="back-end/uploads/logo/<?= $row['image'] ?? 'no-image.png' ?>"
                        alt="Anil Spine Care Spine & Pain">
                </a>
            </div>

            <div class="hidden lg:flex items-center space-x-6">
                <a href="index.php" class="<?= ($activePage == 'index.php') ? 'nav-link-active' : '' ?> pb-1">Home</a>
                <a href="about.php" class="<?= ($activePage == 'about.php') ? 'nav-link-active' : '' ?> hover:text-[#0086c9] transition">About</a>

              

                <div class="group">
                    <a href="#" class="hover:text-[#0086c9] transition inline-flex items-center gap-2 pb-1 text-white">
                        Services
                        <svg class="w-3 h-3 translate-y-[1px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>
                    <!-- Mega Menu Dropdown (Full Width Flat List) -->
                    <div class="absolute left-0 w-full top-full pt-0 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-[200]">
                        <div class="bg-[#0b5ca1] shadow-2xl border-t border-white/10 py-12">
                            <div class="max-w-7xl mx-auto px-8">
                                <div class="grid grid-cols-3 gap-x-12">
                                    <?php 
                                    $all_services = mysqli_query($conn, "SELECT services_name FROM services WHERE status = 1 ORDER BY id ASC LIMIT 15");
                                    $services_list = [];
                                    while($s = mysqli_fetch_assoc($all_services)) {
                                        $services_list[] = $s['services_name'];
                                    }
                                    
                                    for ($col = 0; $col < 3; $col++) { ?>
                                        <div class="space-y-4">
                                            <div class="flex flex-col space-y-4">
                                                <?php 
                                                for ($i = $col * 5; $i < ($col + 1) * 5; $i++) { 
                                                    if (isset($services_list[$i])) { ?>
                                                        <a href="<?= create_slug($services_list[$i]) ?>" class="text-white/90 hover:text-[#0086c9] transition-colors duration-300 normal-case tracking-normal font-medium text-[15px] flex items-center gap-3 group/link">
                                                            <span class="w-2 h-0.5 bg-white/20 group-hover/link:bg-[#0086c9] transition-colors"></span>
                                                            <?= $services_list[$i] ?>
                                                        </a>
                                                    <?php }
                                                } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="blog.php" class="<?= ($activePage == 'blog.php') ? 'nav-link-active' : '' ?> hover:text-[#0086c9] transition">Blog</a>
                <a href="contact.php" class="<?= ($activePage == 'contact.php') ? 'nav-link-active' : '' ?> hover:text-[#0086c9] transition">Contact</a>
            </div>

            <div id="mobile-menu-button" class="lg:hidden text-white cursor-pointer relative z-[320] p-2 hover:bg-white/10 rounded-md transition-colors" style="pointer-events: auto;">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Backdrop -->
    <div id="mobile-menu-backdrop" class="fixed inset-0 bg-[#0e3a5f]/80 z-[998] opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>

    <!-- Mobile Menu Drawer Content -->
    <div id="mobile-menu"
        class="fixed inset-0 w-full h-full bg-[#0e3a5f] z-[999] transform translate-x-full transition-transform duration-500 ease-in-out lg:hidden overflow-y-auto">

        <div class="flex flex-col h-full px-8 pt-24 pb-32">
            <div class="fixed top-6 right-6 z-[1000]">
                <button id="close-menu" class="text-white p-2 hover:bg-white/10 rounded-full transition-colors">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex flex-col space-y-6 text-left uppercase tracking-[0.2em] font-bold text-lg">
                <a href="index.php" class="<?= ($activePage == 'index.php') ? 'text-[#0086c9]' : 'text-white' ?> hover:text-[#0086c9] transition inline-block py-2">Home</a>
                <a href="about.php" class="<?= ($activePage == 'about.php') ? 'text-[#0086c9]' : 'text-white' ?> hover:text-[#0086c9] transition inline-block py-2">About</a>

              
                <div class="mobile-dropdown space-y-4">
                    <div class="flex items-center justify-between py-2 cursor-pointer group mobile-dropdown-toggle">
                        <span class="text-white group-hover:text-[#0086c9] transition">Services</span>
                        <svg class="w-5 h-5 text-white transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                    <div class="mobile-dropdown-content overflow-hidden max-h-0 transition-all duration-300 ease-in-out flex flex-col space-y-4 border-l-2 border-white/10 ml-2 pl-4">
                        <?php 
                        mysqli_data_seek($all_services, 0);
                        while($s = mysqli_fetch_assoc($all_services)) { ?>
                            <a href="<?= create_slug($s['services_name']) ?>"
                               class="text-white/80 hover:text-[#0086c9] transition normal-case tracking-normal font-semibold text-base py-1">
                                <?= $s['services_name'] ?>
                            </a>
                        <?php } ?>
                    </div>
                </div>

                <a href="blog.php" class="<?= ($activePage == 'blog.php') ? 'text-[#0086c9]' : 'text-white' ?> hover:text-[#0086c9] transition inline-block py-2">Blog</a>
                <a href="contact.php" class="<?= ($activePage == 'contact.php') ? 'text-[#0086c9]' : 'text-white' ?> hover:text-[#0086c9] transition inline-block py-2">Contact</a>
            </div>

        </div>
    </div>

</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const closeMenuButton = document.getElementById('close-menu');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuBackdrop = document.getElementById('mobile-menu-backdrop');

        function toggleMenu(show) {
            if (show) {
                mobileMenu.classList.remove('translate-x-full');
                mobileMenuBackdrop.classList.remove('opacity-0', 'pointer-events-none');
                document.body.style.overflow = 'hidden';
                document.body.style.touchAction = 'none'; // Lock touch scroll
            } else {
                mobileMenu.classList.add('translate-x-full');
                mobileMenuBackdrop.classList.add('opacity-0', 'pointer-events-none');
                document.body.style.overflow = '';
                document.body.style.touchAction = '';
            }
        }

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                toggleMenu(true);
            });
        }

        if (closeMenuButton && mobileMenu) {
            closeMenuButton.addEventListener('click', function (e) {
                e.preventDefault();
                toggleMenu(false);
            });
        }

        // Handle Mobile Sub-menu Toggles
        const toggles = document.querySelectorAll('.mobile-dropdown-toggle');
        toggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const subMenu = this.nextElementSibling;
                const arrow = this.querySelector('svg');
                
                if (subMenu.style.maxHeight && subMenu.style.maxHeight !== '0px') {
                    subMenu.style.maxHeight = '0px';
                    arrow.style.transform = 'rotate(0deg)';
                } else {
                    subMenu.style.maxHeight = subMenu.scrollHeight + 'px';
                    arrow.style.transform = 'rotate(180deg)';
                }
            });
        });

        // Backdrop click handler
        if (mobileMenuBackdrop) {
            mobileMenuBackdrop.addEventListener('click', function () {
                toggleMenu(false);
            });
        }
    });
</script>