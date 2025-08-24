        <!-- Contact Section -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="grid lg:grid-cols-2 gap-16 items-start"
                    dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                    
                    <!-- Contact Form -->
                    <div class="{{ app()->getLocale() === 'ar' ? 'order-2' : 'order-1' }}">
                        <form class="space-y-6 bg-[#EFF2F5] p-10 ">
                            <div class=" text-center lg:text-left">
                                <h2 class="text-3xl md:text-4xl font-black text-[#10335d] mb-6 
                                    @if(app()->getLocale() == 'ar') text-right @endif">
                                    {{ __('enter_details_now') }}
                                </h2>
                            </div>
                            <!-- Full Name -->
                            <div>
                                <label class="block text-sm  text-gray-700 mb-2 font-black">{{ __('full_name') }}</label>
                                <input type="text" placeholder="{{ __('enter_full_name') }}"
                                    class="w-full px-4 py-3 bg-[#FFFFFF] rounded-2xl focus:ring-2   focus:ring-[#a47a61] focus:border-transparent">
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-black text-gray-700 mb-2">{{ __('email') }}</label>
                                <input type="email" placeholder="{{ __('enter_email') }}"
                                    class="w-full px-4 py-3  bg-[#FFFFFF] rounded-2xl focus:ring-2 focus:ring-[#a47a61] focus:border-transparent">
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-sm font-black text-gray-700 mb-2">{{ __('phone_number') }}</label>
                                <input type="tel" placeholder="{{ __('enter_phone') }}"
                                    class="w-full px-4 py-3  bg-[#FFFFFF] rounded-2xl focus:ring-2 focus:ring-[#a47a61] focus:border-transparent">
                            </div>

                            <!-- Service Required -->
                            <div>
                                <label class="block text-sm font-black text-gray-700 mb-2">{{ __('required_service') }}</label>
                                <select
                                    class="w-full px-4 py-3  bg-[#FFFFFF] rounded-2xl focus:ring-2 focus:ring-[#a47a61] focus:border-transparent">
                                    <option>{{ __('select_service') }}</option>
                                    <option>{{ __('tourist_visas') }}</option>
                                    <option>{{ __('medical_visas') }}</option>
                                    <option>{{ __('study_visas') }}</option>
                                    <option>{{ __('official_visas') }}</option>
                                    <option>{{ __('intl_driving_license') }}</option>
                                    <option>{{ __('passport_renewal') }}</option>
                                </select>
                            </div>

                            <!-- Message -->
                            <div>
                                <label class="block text-sm font-black text-gray-700 mb-2">{{ __('message') }}</label>
                                <textarea rows="4" placeholder="{{ __('write_message') }}"
                                    class="w-full px-4 py-3  bg-[#FFFFFF] rounded-2xl focus:ring-2 focus:ring-[#a47a61] focus:border-transparent"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                class="w-full bg-[#CA7847] text-white py-3 rounded-lg font-medium hover:bg-[#0d2a4a] transition-colors">
                                {{ __('send_request_now') }}
                            </button>
                        </form>
                    </div>

                    <!-- Contact Info -->
                    <div class="{{ app()->getLocale() === 'ar' ? 'order-1' : 'order-2' }}">
                        <div class="mb-12">
                            <div class="inline-flex items-center bg-blue-50 px-4 py-2 rounded-full mb-6">
                                <span class="text-sm font-medium text-[#CA7847]">{{ __('contact') }}</span>
                            </div>
                            <h2 class="text-3xl md:text-4xl font-bold text-[#10335d] mb-6">
                                {{ __('here_to_help_title') }}
                            </h2>
                        </div>

                        <div class="space-y-2 ">
                            <!-- Address -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-[#F8EEE8] rounded-2xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-[#CA7847] " fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-2">{{ __('address') }}</h3>
                                    <p class="text-gray-600">{{ __('address_details') }}</p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-[#F8EEE8] rounded-2xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-[#CA7847]" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-2">{{ __('phone_number') }}</h3>
                                    <p class="text-gray-600">+971 4 123 4567</p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-[#F8EEE8] rounded-2xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-[#CA7847]" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-2">{{ __('email') }}</h3>
                                    <p class="text-gray-600">info@arshmosafir.com</p>
                                </div>
                            </div>
                        </div>

                        <!-- Map -->
                        <div class="mt-10 rounded-xl overflow-hidden shadow-lg">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3453.9737512663764!2d31.201571899999998!3d30.037610899999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1458470054336e6f%3A0x5fbe28c6376eb6df!2sPrameg%20Software%20Development!5e0!3m2!1sen!2seg!4v1755738144977!5m2!1sen!2seg" 
                                class="w-full aspect-video" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>