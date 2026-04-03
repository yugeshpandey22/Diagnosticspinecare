/**

 * Anil Patil Spine & Pain - Global Features Initialization

 * Handles injection of Floating Contact Buttons and Auto Slide-in Lead Form.

 */



(function () {
    if (window.leadFormInitialized) return;
    window.leadFormInitialized = true;

    // 1. Create and Inject Global Styles

    const style = document.createElement('style');

    style.innerHTML = `

        @keyframes custom-pulse {

            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 134, 201, 0.4); }

            70% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(0, 134, 201, 0); }

            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 134, 201, 0); }

        }

        .animate-custom-pulse {

            animation: custom-pulse 2s infinite;

        }

        .premium-shadow-lg {

            box-shadow: 0 25px 60px -12px rgba(14, 58, 95, 0.25);

        }

        .lead-form-overlay {

            position: fixed;

            inset: 0;

            background: rgba(0, 0, 0, 0.45);

            z-index: 500;

            opacity: 0;

            visibility: hidden;

            transition: all 0.5s ease;

            pointer-events: none;

        }

        .lead-form-overlay.active {

            opacity: 1;

            visibility: visible;

            pointer-events: auto;

        }

        #global-contact-buttons {
            z-index: 9999 !important;
            pointer-events: auto !important;
        }

    `;

    document.head.appendChild(style);



    // 2. Define Components HTML

    const globalComponentsHTML = `

        <!-- Floating Contact Buttons -->

        <div class="fixed bottom-6 right-6 flex flex-col gap-4 z-[400]" id="global-contact-buttons">

            <!-- Email -->

            <a href="mailto:newyorkpaindoc@gmail.com"
onclick="window.open('https://mail.google.com/mail/?view=cm&fs=1&to=newyorkpaindoc@gmail.com','_blank');"
class="w-14 h-14 bg-white text-[#0e3a5f] rounded-full premium-shadow-lg flex items-center justify-center hover:bg-[#0e3a5f] hover:text-white transition-all transform hover:scale-110 group shadow-xl">

    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
    </svg>

</a>

            <a href="tel:+16319568354" class="w-14 h-14 bg-[#0086c9] text-white rounded-full premium-shadow-lg flex items-center justify-center hover:bg-[#0e3a5f] transition-all transform hover:scale-110 group animate-custom-pulse shadow-xl">

                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>

            </a>

            <!-- WhatsApp -->

  

        </div>



        <!-- Global Modal Overlay -->

        <div id="lead-form-overlay" class="lead-form-overlay"></div>



        <!-- Global Lead Capture Modal Form -->

        <div id="lead-capture-container" class="relative z-[501]">

            <!-- Form Re-open Trigger -->

            <button id="lead-form-trigger" 

                class="fixed bottom-6 left-6 w-14 h-14 bg-[#0e3a5f] text-white rounded-full premium-shadow-lg flex items-center justify-center hover:bg-[#0086c9] transition-all transform hover:scale-110 group z-[51] shadow-xl">

                <svg class="w-7 h-7 animate-pulse group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>

            </button>



            <!-- Popup Modal Panel -->

            <div id="lead-form-panel" 

                class="fixed bottom-6 left-6 w-full md:w-[420px] bg-white rounded-[24px] shadow-[0_20px_60px_rgba(0,0,0,0.15)] transform translate-y-[calc(100%+40px)] opacity-0 transition-all duration-700 ease-in-out z-[52] flex flex-col overflow-hidden pointer-events-auto

                       max-md:inset-x-0 max-md:bottom-0 max-md:left-0 max-md:rounded-t-[30px] max-md:rounded-b-none max-md:translate-y-full">

                

                <!-- Panel Header -->

                <div class="p-8 pb-4 flex justify-between items-center bg-gray-50/50">

                    <div>

                        <h3 class="font-serif text-[#0e3a5f] text-2xl font-medium">Contact Us</h3>

                        <p class="text-[10px] uppercase font-black tracking-widest text-gray-400 mt-1">Safe & Confidential</p>

                    </div>

                    <button id="lead-form-close" class="text-gray-300 hover:text-[#0e3a5f] transition-colors p-2">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>

                    </button>

                </div>



                <!-- Form Content -->

                <div class="px-8 pb-8 pt-4 overflow-y-auto max-h-[80vh]">

                    <form id="lead-capture-form" class="space-y-4">

                        <div class="space-y-1">

                            <input type="text" name="name" required placeholder="Full Name" class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm">

                        </div>

                        <div class="space-y-1">

                    <input 
type="text"
name="phone"
required
placeholder="Phone Number"
maxlength="15"
inputmode="numeric"
oninput="this.value=this.value.replace(/[^0-9]/g,'')"
class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm">

                        </div>

                        <div class="space-y-1">

                            <input type="email" name="email" placeholder="Email Address (Optional)" class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm">

                        </div>

                        <div class="space-y-1">

                            <textarea name="concern" required rows="3" placeholder="Write your pain concern" class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm resize-none"></textarea>

                        </div>

                        <div class="space-y-1">

                            <select name="insurance" required class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm text-gray-500 appearance-none bg-[url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'%23999\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 9l-7 7-7-7\'/></svg>')] bg-[length:20px] bg-[right_1.25rem_center] bg-no-repeat">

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

                        

                        <div class="pt-2">

                            <label class="flex items-start gap-3 cursor-pointer group">

                                <div class="relative flex items-center mt-1">

                                    <input type="checkbox" required class="w-5 h-5 rounded border-gray-200 text-[#0086c9] focus:ring-[#0086c9] cursor-pointer">

                                </div>

                                <span class="text-[10px] text-gray-400 font-light leading-snug group-hover:text-gray-600 transition uppercase tracking-tighter">

                                    by providing a telephone number and submitting the form you are consenting to be contacted by sms text message from diagnostic spine care. message frequency may vary. message & data rates may apply. reply stop to opt-out of further messaging. reply help for more information. see our <a href="privacy-policy" class="text-[#0086c9] hover:underline font-bold">privacy policy</a>

                                </span>

                            </label>

                        </div>

                        

                        <button type="submit" id="lead-submit-btn" class="w-full bg-[#0e3a5f] text-white py-5 rounded-2xl font-bold text-xs tracking-[0.2em] uppercase transition hover:bg-[#0086c9] shadow-xl mt-4">Submit</button>

                    </form>



                    <!-- Success State -->

                    <div id="lead-success-msg" class="hidden text-center py-10">

                        <div class="w-20 h-20 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6">

                            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>

                        </div>

                        <h4 id="lead-status-title" class="font-serif text-[#0e3a5f] text-2xl font-medium mb-4">Thank you!</h4>

                        <p id="lead-status-desc" class="text-gray-500 font-light text-sm">Our patient care team has received your message and will contact you shortly.</p>

                        <button onclick="location.reload()" class="mt-8 text-[10px] uppercase tracking-widest text-[#0086c9] hover:underline">Close</button>

                    </div>

                </div>

            </div>

        </div>

    `;



    // 3. Inject HTML into Body

    const container = document.createElement('div');

    container.innerHTML = globalComponentsHTML;

    document.body.appendChild(container);



    // 4. Logic Implementation

    const panel = document.getElementById('lead-form-panel');

    const overlay = document.getElementById('lead-form-overlay');

    const trigger = document.getElementById('lead-form-trigger');

    const closeBtn = document.getElementById('lead-form-close');

    const contactModalForm = document.getElementById('lead-capture-form');

    const successMsg = document.getElementById('lead-success-msg');

    const submitBtn = document.getElementById('lead-submit-btn');



    function openPanel() {

        panel.style.transform = 'translateY(0)';

        panel.style.opacity = '1';

        overlay.classList.add('active');

        trigger.classList.add('opacity-0', 'pointer-events-none');

    }



    function closePanel() {

        if (window.innerWidth >= 768) {

            panel.style.transform = 'translateY(calc(100% + 40px))';

        } else {

            panel.style.transform = 'translateY(100%)';

        }

        panel.style.opacity = '0';

        overlay.classList.remove('active');

        setTimeout(() => {

            trigger.classList.remove('opacity-0', 'pointer-events-none');

        }, 500);

        sessionStorage.setItem('leadFormDismissed', 'true');

    }



    // Event Listeners

    trigger.addEventListener('click', openPanel);

    closeBtn.addEventListener('click', closePanel);

    overlay.addEventListener('click', closePanel);



    // ESC Key listener

    document.addEventListener('keydown', (e) => {

        if (e.key === 'Escape' && overlay.classList.contains('active')) {

            closePanel();

        }

    });



    // Handle AJAX Form Submission

    const handleFormSubmit = (formElement, statusTitle, statusDesc, btnElement, isModal = false) => {

        formElement.addEventListener('submit', (e) => {

            e.preventDefault();



            const originalBtnText = btnElement.innerText;

            btnElement.disabled = true;

            btnElement.innerText = 'Sending...';



            const formData = new FormData(formElement);

            formData.append('source_url', window.location.href);



            fetch('PHPMailer/enquiry.php', {

                method: 'POST',

                body: formData

            })

                .then(response => response.json())

                .then(data => {

                    if (data.status === 'success') {

                        if (isModal) {

                            formElement.classList.add('hidden');

                            successMsg.classList.remove('hidden');

                            setTimeout(closePanel, 5000);

                        } else {

                            // For page-level forms

                            formElement.outerHTML = `

                            <div class="text-center py-12 px-8 bg-gray-50 rounded-2xl border border-gray-100 shadow-sm animate-fade-in">

                                <div class="w-16 h-16 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6">

                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>

                                </div>

                                <h3 class="font-serif text-[#0e3a5f] text-3xl font-medium mb-4">Thank You!</h3>

                                <p class="text-gray-500 font-light">Your message has been sent successfully. We will contact you soon.</p>

                                <button onclick="location.reload()" class="mt-8 text-xs font-bold uppercase tracking-widest text-[#0086c9] hover:underline">Send another enquiry</button>

                            </div>

                        `;

                        }

                    } else {

                        alert(data.message || 'Something went wrong. Please try again.');

                        btnElement.disabled = false;

                        btnElement.innerText = originalBtnText;

                    }

                })

                .catch(error => {

                    console.error('Error:', error);

                    alert('Could not connect to the server. Please check your connection.');

                    btnElement.disabled = false;

                    btnElement.innerText = originalBtnText;

                });

        });

    };



    if (contactModalForm && submitBtn) {

        handleFormSubmit(contactModalForm, null, null, submitBtn, true);

    }



    // Auto-bind any forms with class 'ajax-enquiry-form'

    document.querySelectorAll('.ajax-enquiry-form').forEach(form => {

        const btn = form.querySelector('button[type="submit"]');

        if (btn) handleFormSubmit(form, null, null, btn, false);

    });



    // Auto-open after 5.5s (only once per session)

    function initAutoOpen() {

        if (!sessionStorage.getItem('leadFormDismissed')) {

            setTimeout(openPanel, 5500);

        }

    }



    if (document.readyState === 'complete') {

        initAutoOpen();

    } else {

        window.addEventListener('load', initAutoOpen);

    }



})();

