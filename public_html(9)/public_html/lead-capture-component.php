<!-- Reusable Global Lead Capture Component -->
<div id="lead-capture-container" class="relative z-[100]">
    <!-- Trigger Button -->
    <button id="lead-form-trigger"
        class="fixed bottom-6 left-6 w-14 h-14 bg-[#0e3a5f] text-white rounded-full premium-shadow flex items-center justify-center hover:bg-[#0086c9] transition-all transform hover:scale-110 group z-[101]">
        <svg class="w-7 h-7 animate-pulse group-hover:scale-110 transition" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
            </path>
        </svg>
    </button>

    <!-- Slide-in Panel -->
    <div id="lead-form-panel"
        class="fixed inset-y-0 left-0 w-full md:w-[400px] bg-white shadow-[0_0_60px_rgba(0,0,0,0.15)] transform -translate-x-full opacity-0 transition-all duration-500 ease-in-out z-[102] flex flex-col
               max-md:inset-x-0 max-md:bottom-0 max-md:top-auto max-md:rounded-t-[30px] max-md:translate-x-0 max-md:translate-y-full max-md:pb-10">

        <!-- Header -->
        <div class="p-8 pb-4 flex justify-between items-center bg-[#fcfdfd] md:bg-white rounded-t-[30px]">
            <div>
                <h3 class="font-serif text-[#0e3a5f] text-2xl font-medium">Get in Touch</h3>
                <p class="text-[10px] uppercase font-black tracking-widest text-gray-400 mt-1">Safe & Confidential</p>
            </div>
            <button onclick="closeLeadForm()" class="text-gray-300 hover:text-[#0e3a5f] transition-colors p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Form Body -->
        <div class="px-8 pb-10 overflow-y-auto">
            <p class="text-gray-500 text-sm font-light mb-8 leading-relaxed">
                Have questions about your recovery? Our patient care team is here to assist you with a personalized care
                plan.
            </p>

            <form id="lead-capture-form" class="space-y-4 ajax-enquiry-form">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Full Name</label>
                    <input type="text" name="name" required
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm"
                        placeholder="John Doe">
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Phone
                        Number</label>
                    <input type="tel" name="phone" required
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm"
                        placeholder="(555) 000-0000">
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Email Address</label>
                    <input type="email" name="email"
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm"
                        placeholder="john@example.com">
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Insurance</label>
                    <select name="insurance" required
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm text-gray-500 appearance-none bg-[url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'%23999\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 9l-7 7-7-7\'/></svg>')] bg-[length:20px] bg-[right_1.25rem_center] bg-no-repeat">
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
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Write your pain
                        concern</label>
                    <textarea name="concern" required rows="3"
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:border-[#0086c9] focus:bg-white transition text-sm resize-none"
                        placeholder="Describe your concern..."></textarea>
                </div>

                <div class="pt-2">
                    <label class="flex items-start gap-3 cursor-pointer group">
                        <div class="relative flex items-center mt-1">
                            <input type="checkbox" required
                                class="w-5 h-5 rounded border-gray-200 text-[#0086c9] focus:ring-[#0086c9] cursor-pointer">
                        </div>
                        <span
                            class="text-[10px] text-gray-400 font-light leading-snug group-hover:text-gray-600 transition uppercase tracking-tighter">
                            by providing a telephone number and submitting the form you are consenting to be contacted
                            by sms text message from diagnostic spine care. message frequency may vary. message & data
                            rates may apply. reply stop to opt-out of further messaging. reply help for more
                            information. see our <a href="#" class="text-[#0086c9] hover:underline font-bold">privacy
                                policy</a>
                        </span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-[#0e3a5f] text-white py-5 rounded-2xl font-bold text-xs tracking-[0.2em] uppercase transition hover:bg-[#0086c9] shadow-xl mt-4">
                    Submit
                </button>
            </form>

            <!-- Success Message -->
            <div id="lead-success" class="hidden text-center py-10 space-y-6">
                <div class="w-20 h-20 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h4 class="font-serif text-[#0e3a5f] text-2xl font-medium">Thank you!</h4>
                <p class="text-gray-500 font-light px-4">Our patient care team has received your message and will
                    contact you shortly.</p>
                <button onclick="closeLeadForm()"
                    class="text-[#0086c9] font-bold text-[10px] uppercase tracking-widest">Back to site</button>
            </div>
        </div>
    </div>
</div>

<script>
    const leadPanel = document.getElementById('lead-form-panel');
    const leadTrigger = document.getElementById('lead-form-trigger');
    const leadForm = document.getElementById('lead-capture-form');
    const successMsg = document.getElementById('lead-success');

    function openLeadForm() {
        if (window.innerWidth >= 768) {
            leadPanel.style.transform = 'translateX(0)';
        } else {
            leadPanel.style.transform = 'translateY(0)';
        }
        leadPanel.style.opacity = '1';
        leadTrigger.classList.add('opacity-0', 'pointer-events-none');
    }

    function closeLeadForm() {
        if (window.innerWidth >= 768) {
            leadPanel.style.transform = 'translateX(-100%)';
        } else {
            leadPanel.style.transform = 'translateY(100%)';
        }
        leadPanel.style.opacity = '0';
        setTimeout(() => {
            leadTrigger.classList.remove('opacity-0', 'pointer-events-none');
            // Reset success message after closure
            leadForm.classList.remove('hidden');
            successMsg.classList.add('hidden');
        }, 500);

        sessionStorage.setItem('leadFormDismissed', 'true');
    }

    // Auto-open logic
    window.addEventListener('DOMContentLoaded', () => {
        if (!sessionStorage.getItem('leadFormDismissed')) {
            setTimeout(openLeadForm, 6000);
        }
    });

    // Manual toggle
    leadTrigger.addEventListener('click', openLeadForm);
</script>

<style>
    .premium-shadow {
        box-shadow: 0 20px 50px -12px rgba(14, 58, 95, 0.2);
    }
</style>
