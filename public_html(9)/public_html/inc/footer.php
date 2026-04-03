<footer class="bg-[#0e3a5f] text-white pt-20 pb-0">

    <div class="max-w-7xl mx-auto px-6 pb-16">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

            <!-- Left Section: Logo & Description -->

            <div class="space-y-6">

                <?php

                $row = mysqli_fetch_assoc(mysqli_query(
                    $conn,

                    "SELECT image FROM site_logo WHERE logo_type='footer_logo' AND status=1 LIMIT 1"
                ));

                ?>



                <a href="index.php" class="inline-block">

                    <img class="h-16 w-auto" src="back-end/uploads/logo/<?= $row['image'] ?? 'no-image.png' ?>"
                        alt="Anil Spine Care Logo">

                </a>

                <p class="text-gray-300 text-sm leading-relaxed max-w-xs font-light">

                    Providing comprehensive and interventional pain management services. We are dedicated to treating
                    every patient with dignity, compassion and understanding.

                </p>

            </div>



            <!-- Center Section: User Links -->

            <div class="lg:pl-8">

                <h4 class="font-serif text-xl font-medium mb-8 relative inline-block">

                    User Links

                    <span class="absolute -bottom-2 left-0 w-12 h-0.5 bg-[#0086c9]"></span>

                </h4>

                <ul class="space-y-4 text-sm font-light text-gray-300">

                    <li><a href="about.php"
                            class="hover:text-[#0086c9] transition duration-300 flex items-center gap-2">About Us</a>
                    </li>

                     <li><a href="services" class="hover:text-[#0086c9] transition duration-300 flex items-center gap-2">Services</a></li>


                    <li><a href="privacy-policy.php" class="hover:text-[#0086c9] transition duration-300 flex items-center gap-2">Privacy
                            Policy</a></li>

                    <li><a href="terms-and-conditions.php" class="hover:text-[#0086c9] transition duration-300 flex items-center gap-2">Terms &
                            Conditions</a></li>

                </ul>

            </div>



            <!-- Right Section: Contact -->

            <div class="lg:pl-4">

                <h4 class="font-serif text-xl font-medium mb-8 relative inline-block">

                    Contact Us

                    <span class="absolute -bottom-2 left-0 w-12 h-0.5 bg-[#0086c9]"></span>

                </h4>

                <ul class="space-y-5 text-sm font-light text-gray-300">

                    <li class="flex items-start gap-3">

                        <svg class="w-5 h-5 text-[#0086c9] flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                            </path>

                        </svg>

                        <a href="tel:+1 6319568354" class="hover:text-[#0086c9] transition duration-300">+1 (631) 956-8354</a>

                    </li>

                    <li class="flex items-start gap-3">

                        <svg class="w-5 h-5 text-[#0086c9] flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>

                        </svg>

                        <a href="mailto:newyorkpaindoc@gmail.com"
                            class="hover:text-[#0086c9] transition duration-300 break-all">newyorkpaindoc@gmail.com</a>

                    </li>
                    <li class="flex items-start gap-3">

                        <svg class="w-5 h-5 text-[#0086c9] flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>

                        </svg>

                        <a href="mailto:info@diagnosticspinecare.com"
                            class="hover:text-[#0086c9] transition duration-300 break-all">info@diagnosticspinecare.com</a>

                    </li>


                    <li class="flex items-start gap-3">

                        <svg class="w-5 h-5 text-[#0086c9] flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>

                        </svg>

                        <span>652 Suffolk Ave,<br>Brentwood, NY 11717</span>

                    </li>

                    <li class="flex items-start gap-3">

                        <svg class="w-5 h-5 text-[#0086c9] flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>

                        </svg>

                        <span>1 Arrowwood Ln,<br>Melville, NY 11747</span>

                    </li>

                </ul>

            </div>



            <!-- Social Media Icons -->

            <div class="text-white">
                <div class="">
                    <a href="https://cosmomdspa.com/" class="inline-block px-10 py-3 bg-gray-200 text-[#000000] text-lg font-medium 
                  rounded-full shadow-md hover:bg-white hover:shadow-lg 
                  transition-all duration-300">
                        Cosmo MD Spa
                    </a>
                </div>

                <!-- Heading -->
                <h4 class=" mt-6 font-serif text-xl font-medium mb-8 relative inline-block">
                    Follow Us
                    <span class="absolute -bottom-2 left-0 w-12 h-0.5 bg-[#0086c9]"></span>
                </h4>

                <!-- Social Icons -->
                <div class="flex gap-4">

                    <!-- Facebook -->
                    <a href="https://www.facebook.com/zeropainmd" target="_blank" class="w-10 h-10 border border-white/20 rounded-full flex items-center justify-center 
                   text-white hover:bg-[#0086c9] hover:border-[#0086c9] 
                   transition duration-300">

                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                        </svg>

                    </a>

                    <!-- Instagram -->
                    <a href="https://www.instagram.com/dignosticspinecare/" target="_blank" class="w-10 h-10 border border-white/20 rounded-full flex items-center justify-center 
                   text-white hover:bg-[#E1306C] hover:border-[#E1306C] 
                   transition duration-300">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                            <path
                                d="M7.75 2C4.57 2 2 4.57 2 7.75v8.5C2 19.43 4.57 22 7.75 22h8.5C19.43 22 22 19.43 22 16.25v-8.5C22 4.57 19.43 2 16.25 2h-8.5zm0 2h8.5C18.55 4 20 5.45 20 7.75v8.5c0 2.3-1.45 3.75-3.75 3.75h-8.5C5.45 20 4 18.55 4 16.25v-8.5C4 5.45 5.45 4 7.75 4zm4.25 2.5A5.75 5.75 0 1 0 17.75 12 5.76 5.76 0 0 0 12 6.5zm0 2A3.75 3.75 0 1 1 8.25 12 3.75 3.75 0 0 1 12 8.5zm5.25-2.25a1.25 1.25 0 1 0 1.25 1.25A1.25 1.25 0 0 0 17.25 6.25z" />
                        </svg>

                    </a>

                </div>

                <!-- CTA Button -->


            </div>

        </div>

    </div>



    <!-- Bottom Copyright Bar -->

    <div
        class="border-t border-white/10 bg-[#0b3152] py-6 text-center text-[11px] uppercase tracking-[0.3em] text-gray-400 font-medium">

        <p>
    &copy; <?= date('Y') ?> Diagnostic Spine Care. All Rights Reserved. 
    Designed by 
    <a href="https://dmarketingpro.com" target="_blank" class="text-white">
        dmarketing pro
    </a>
</p>

    </div>

</footer>