<?php 
$pageTitle = 'Contact Us - Diagnostic Spine Care';
ob_start(); ?>
    <style>
        .hero-banner {
            background-color: #005fa9;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="20" viewBox="0 0 100 20"><path d="M0 10 Q 25 20 50 10 T 100 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>');
            background-repeat: repeat;
        }

        .wavy-strip {
            background-color: #0086c9;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="20" viewBox="0 0 100 20"><path d="M0 10 Q 25 20 50 10 T 100 10" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="0.5"/></svg>');
        }

        .nav-link-active {
            border-bottom: 2px solid white;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #0086c9;
            box-shadow: 0 0 0 1px rgba(0, 134, 201, 0.1);
        }

        .btn-style {
            transition: all 0.3s ease;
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

            <h1 class="font-serif text-4xl md:text-6xl font-medium tracking-tight">Contact Us</h1>

        </div>

    </section>



    <!-- Main Contact Section -->

    <section class="py-24 px-4 sm:px-12 lg:px-24 bg-white">

        <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-16 lg:gap-24">



            <!-- Left Side: Contact Form -->

            <div class="w-full md:w-3/5">

                <form class="space-y-6 ajax-enquiry-form">

                    <div class="space-y-2">

                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500">Full Name</label>

                        <input type="text" name="name" required
                            class="w-full border border-gray-300 py-3 px-4 text-[15px] font-light focus:border-[#0086c9] transition-all"
                            placeholder="Enter your full name">

                    </div>

                    <div class="space-y-2">

                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500">Phone

                            Number</label>

                        <!--<input type="tel" name="phone" required-->
                        <!--    class="w-full border border-gray-300 py-3 px-4 text-[15px] font-light focus:border-[#0086c9] transition-all"-->
                        <!--    placeholder="(555) 000-0000">-->
                            <input 
        type="tel" 
        name="phone" 
        required
        minlength="10"
        maxlength="15"
        pattern="[0-9]{10,15}"
        inputmode="numeric"
oninput="this.value=this.value.replace(/[^0-9]/g,'')"
        class="w-full border border-gray-300 py-3 px-4 text-[15px] font-light focus:border-[#0086c9] transition-all"
        placeholder="Enter phone number">

                    </div>

                    <div class="space-y-2">

                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500">Select

                            Insurance</label>

                        <select name="insurance" required
                            class="w-full border border-gray-300 py-3 px-4 text-[15px] font-light focus:border-[#0086c9] transition-all appearance-none bg-[url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'%23999\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 9l-7 7-7-7\'/></svg>')] bg-[length:20px] bg-[right_1rem_center] bg-no-repeat">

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

                    <div class="space-y-2">

                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500">Write your pain

                            concern</label>

                        <textarea name="concern" required rows="6"
                            class="w-full border border-gray-300 py-3 px-4 text-[15px] font-light focus:border-[#0086c9] transition-all resize-none"
                            placeholder="Describe your concern..."></textarea>

                    </div>

                    <div class="pt-2">

                        <label class="flex items-start gap-3 cursor-pointer group">

                            <div class="relative flex items-center mt-1">

                                <input type="checkbox" required
                                    class="w-5 h-5 rounded border-gray-200 text-[#0086c9] focus:ring-[#0086c9] cursor-pointer">

                            </div>

                            <span
                                class="text-[11px] text-gray-400 font-light leading-snug group-hover:text-gray-600 transition uppercase tracking-tighter">

                                By opting into SMS from a web form or other medium, you
are agreeing to receive SMS messages from DISC
Diagnostic and Interventional Spine Center. This includes SMS messages for apppointment scheduling, appoitment confirmation and account notification. Message frequency varies. Message and data rates may apply. Please refer to our <a href="privacy-policy"
                                    class="text-[#0086c9] hover:underline font-bold">privacy policy</a> for more details.   Message HELP for help. Reply STOP to any message to opt out.
 

                            </span>

                        </label>

                    </div>

                    <button type="submit"
                        class="bg-[#0e3a5f] text-white px-12 py-4 text-[12px] font-bold tracking-[0.2em] uppercase hover:bg-[#0086c9] transition-all shadow-lg active:scale-95">Schedule My Consultation</button>

                </form>

            </div>



            <!-- Right Side: Contact Info -->

            <div class="w-full md:w-2/5 space-y-12">

                <div>

                    <h3 class="font-serif text-[#0e3a5f] text-3xl mb-6 font-medium">Contact Details</h3>

                    <div class="w-12 h-1 bg-[#0086c9] mb-8 opacity-80"></div>



                    <div class="space-y-6 text-[15px] sm:text-[16px] leading-relaxed">

                        <div class="flex items-start gap-4">

                            <svg class="w-5 h-5 text-[#0086c9] mt-1 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">

                                <path
                                    d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z">

                                </path>

                            </svg>

                            <div>

                                <p class="text-xs font-bold uppercase tracking-widest text-[#0e3a5f] mb-1">Phone Number

                                </p>

                                <p class="text-gray-500 font-light"><a href="tel:+16319568354">+1 (631) 956-8354</a></p>

                            </div>
                            

                        </div>
                        
                         <div class="flex items-start gap-4">
                         <svg class="w-5 h-5 text-[#0086c9] flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>

                        </svg>

                        <a href="mailto:info@diagnosticspinecare.com"
                            class="hover:text-[#0086c9] transition duration-300 break-all">info@diagnosticspinecare.com</a>
			</div>
			 <div class="flex items-start gap-4">
                        <svg class="w-5 h-5 text-[#0086c9] flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>

                        </svg>

                        <a href="mailto:newyorkpaindoc@gmail.com"
                            class="hover:text-[#0086c9] transition duration-300 break-all">newyorkpaindoc@gmail.com</a>
			</div>

                    </div>

                </div>



                <div>

                    <h4 class="text-xs font-bold uppercase tracking-widest text-[#0e3a5f] mb-6">Our Locations</h4>

                    <div class="space-y-6">

                        <!-- Location 1 -->

                        <div
                            class="bg-gray-50 p-6 rounded-2xl border border-gray-100/50 hover:border-[#0086c9]/30 transition-all group shadow-sm">

                            <div class="flex items-center gap-3 mb-3">

                                <div
                                    class="w-8 h-8 bg-[#0086c9]/10 rounded-full flex items-center justify-center text-[#0086c9] group-hover:bg-[#0086c9] group-hover:text-white transition-all">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">

                                        </path>

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>

                                    </svg>

                                </div>

                                <span class="font-serif text-[#0e3a5f] text-lg">Brentwood Office</span>

                            </div>

                            <p class="text-gray-500 font-light text-[14px] leading-relaxed">652 Suffolk

                                Ave,<br>Brentwood, NY 11717</p>

                        </div>

                        <!-- Location 2 -->

                        <div
                            class="bg-gray-50 p-6 rounded-2xl border border-gray-100/50 hover:border-[#0086c9]/30 transition-all group shadow-sm">

                            <div class="flex items-center gap-3 mb-3">

                                <div
                                    class="w-8 h-8 bg-[#0086c9]/10 rounded-full flex items-center justify-center text-[#0086c9] group-hover:bg-[#0086c9] group-hover:text-white transition-all">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">

                                        </path>

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>

                                    </svg>

                                </div>

                                <span class="font-serif text-[#0e3a5f] text-lg">Melville Office</span>

                            </div>

                            <p class="text-gray-500 font-light text-[14px] leading-relaxed">1 Arrowwood Ln,<br>Melville,

                                NY 11747</p>

                        </div>

                    </div>

                </div>



                <div>

                    <h4 class="text-xs font-bold uppercase tracking-widest text-[#0e3a5f] mb-6">Office Hours</h4>

                    <div
                        class="flex justify-between items-center text-gray-500 font-light text-[15px] border-b border-gray-100 py-3">

                        <span>Monday - Friday</span>

                        <span>9:00 AM - 5:00 PM</span>

                    </div>

                    <div
                        class="flex justify-between items-center text-gray-500 font-light text-[15px] border-b border-gray-100 py-3">

                        <span>Saturday - Sunday</span>

                        <span class="text-[#d32128]/60 font-medium">Closed</span>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Clinic Locations Grid Section -->
    <section class="py-24 px-4 sm:px-12 lg:px-24 bg-gray-50/50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="font-serif text-3xl md:text-5xl text-[#0e3a5f] mb-6 font-medium">Visit Our Offices</h2>
                <div class="w-20 h-1 bg-[#0086c9] mx-auto opacity-80"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
                <!-- Location 1: Brentwood -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-500 group">
                    <div class="p-8 pb-4">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-[#0086c9]/10 rounded-2xl flex items-center justify-center text-[#0086c9] group-hover:bg-[#0086c9] group-hover:text-white transition-all transform group-hover:rotate-12">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-serif text-[#0e3a5f] text-2xl font-medium">Brentwood Office</h3>
                                <p class="text-gray-500 font-light text-sm">652 Suffolk Ave, Brentwood, NY 11717</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="w-full h-[300px] border-y border-gray-100">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3021.056027352345!2d-73.2427552!3d40.7816431!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89e8336332ec9353%3A0xc3f8e60b2eb5959c!2s652%20Suffolk%20Ave%2C%20Brentwood%2C%20NY%2011717%2C%20USA!5e0!3m2!1sen!2sin!4v1772354890251!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <div class="p-8 space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="flex text-yellow-400">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-5 h-5 fill-current text-gray-200" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                </div>
                                <span class="font-bold text-[#0e3a5f] text-sm">4.8 / 5</span>
                            </div>
                            <span class="text-xs text-gray-400 font-medium uppercase tracking-widest">120+ Reviews</span>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="p-4 bg-gray-50 rounded-xl italic text-gray-500 text-sm font-light relative">
                                "Wonderful experience! Dr. Anil and his staff were incredibly professional and attentive to my concerns."
                            </div>
                            <div class="p-4 bg-gray-50 rounded-xl italic text-gray-500 text-sm font-light relative">
                                "The Brentwood office is clean, modern, and the wait times are minimal. Highly recommend!"
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location 2: Melville -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-500 group">
                    <div class="p-8 pb-4">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-[#0086c9]/10 rounded-2xl flex items-center justify-center text-[#0086c9] group-hover:bg-[#0086c9] group-hover:text-white transition-all transform group-hover:-rotate-12">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-serif text-[#0e3a5f] text-2xl font-medium">Melville Office</h3>
                                <p class="text-gray-500 font-light text-sm">1 Arrowwood Ln, Melville, NY 11747</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="w-full h-[300px] border-y border-gray-100">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3020.150271506079!2d-73.4113732!3d40.8026915!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89e82970da8063bb%3A0x336e2adb1375e5d1!2s1%20Arrowwood%20Ln%2C%20Melville%2C%20NY%2011747%2C%20USA!5e0!3m2!1sen!2sin!4v1772283952072!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <div class="p-8 space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="flex text-yellow-400">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                </div>
                                <span class="font-bold text-[#0e3a5f] text-sm">5.0 / 5</span>
                            </div>
                            <span class="text-xs text-gray-400 font-medium uppercase tracking-widest">95+ Reviews</span>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="p-4 bg-gray-50 rounded-xl italic text-gray-500 text-sm font-light relative">
                                "The Melville office is very convenient and the staff is always welcoming. Dr. Anil is the best!"
                            </div>
                            <div class="p-4 bg-gray-50 rounded-xl italic text-gray-500 text-sm font-light relative">
                                "Quick and easy appointment scheduling. I felt heard and cared for throughout the entire process."
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- CTA Strip -->

    <section class="bg-[#0086c9] wavy-strip py-16 px-4 md:px-8 text-white">

        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8 px-4">

            <div class="text-center md:text-left">

                <h3 class="font-serif text-3xl md:text-4xl mb-2 font-medium">We Are Here To Help!</h3>

                <p class="text-white/80 font-light text-[15px] md:text-[16px]">Contact us today to learn how we can help

                    you feel your best!</p>

            </div>

            <div class="flex flex-col md:flex-row items-center gap-8 lg:gap-16">

                <div class="text-center md:text-right">

                    <p class="font-serif text-3xl md:text-4xl font-medium">Call <a href="tel:+16319568354"
                            class="hover:text-[#0e3a5f] transition">+1 (631) 956-8354</a></p>

                </div>

                <a href="contact"
                    class="bg-white text-[#0086c9] px-8 py-3 text-[11px] font-bold tracking-[0.2em] uppercase hover:bg-[#0e3a5f] hover:text-white transition-all flex items-center gap-2">Contact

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