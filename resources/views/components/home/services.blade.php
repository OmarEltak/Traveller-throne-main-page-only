        <div class="bg-[#10335D] w-full h-64"></div>
    

        <!-- Services Section -->
        <section class="py-20 bg-[#10335d] relative overflow-hidden">

            <!-- Background image -->
            <div class="absolute inset-0 opacity-30">

                <img src="{{ asset('images/Frame 24.webp') }}" class="w-full h-full object-cover" alt="Services background">
            </div>
            
            <div class="container mx-auto px-6 lg:px-1 relative">
                <div class="text-center mb-16 ">
                    <div class="inline-flex items-center bg-[#404040] bg-opacity-50 px-4 py-2 rounded-full mb-6">
                        <span class="text-sm font-medium text-white">{{ __('services') }}</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6 lg:max-w-[60vw] mx-auto">
                        {{ __('comprehensive_services_title') }}
                    </h2>
                </div>
                
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Visa Services -->
                    <div class="bg-white bg-opacity-95 rounded-3xl p-8 hover:shadow-lg transition-shadow hover:brightness-102 hover:-translate-y-1 ">
                        <div class=" rounded-2xl p-6 mb-6">
                            <img src="{{ asset('images/Frame 29.webp') }}" class="w-full h-32 object-cover rounded-lg" alt="Visa services">
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-4">{{ __('visa_services') }}</h3>
                        <p class="text-gray-600 mb-6 ">{{ __('visa_services_desc') }}</p>

                        <div class="space-y-3 grid-cols-2 grid">
                            <div class="flex items-start gap-1">
                                <img src="{{ asset('images/Frame.png') }}" alt="">
                                <span class="text-sm text-gray-600">{{ __('tourist_visas') }}</span>

                            </div>
                            <div class="flex items-start gap-1">
                                <img src="{{ asset('images/Frame.png') }}" alt="">
                                <span class="text-sm text-gray-600">{{ __('medical_visas') }}</span>
   
                            </div>
                            <div class="flex items-start gap-1">
                                <img src="{{ asset('images/Frame.png') }}" alt="">
                                <span class="text-sm text-gray-600">{{ __('study_visas') }}</span>
                            </div>
                            <div class="flex items-start gap-1">
                                <img src="{{ asset('images/Frame.png') }}" alt="">
                                <span class="text-sm text-gray-600">{{ __('official_visas') }}</span>
                            </div>
                            <div class="flex items-start gap-1">
                                <img src="{{ asset('images/Frame.png') }}" alt="">
                                <span class="text-sm text-gray-600">{{ __('passport_renewal') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- International Driving License -->
                    <div class="bg-white bg-opacity-95 rounded-3xl p-8 hover:shadow-lg transition-shadow hover:brightness-102 hover:-translate-y-1 ">
                        <div class=" rounded-2xl p-6 mb-6 ">
                            <img src="{{ asset('images/Frame 29-1.webp') }}" class="w-full h-32 object-cover rounded-lg" alt="International driving license">
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-4">{{ __('intl_driving_license') }}</h3>

                        <div class="flex items-start gap-1">
                            <img src="{{ asset('images/Frame.png') }}" alt="">
                            <p class="text-gray-600 mb-6">{{ __('intl_driving_license_desc') }}</p>
                        </div>

                        <div class="flex items-start gap-1">
                            <img src="{{ asset('images/Frame.png') }}" alt="">
                            <p class="text-gray-600 mb-6">{{ __('passport_renewal_for_foreigners_desc') }}</p>
                        </div>

                        <div class="flex items-start gap-1">
                            <img src="{{ asset('images/Frame.png') }}" alt="">
                            <p class="text-sm text-gray-600">{{ __('passport_renewal_foreigners_desc') }}</p>
                        </div>
                    </div>
                    
                    <!-- Documentation Services -->
                    <div class="bg-white bg-opacity-95 rounded-3xl p-8 hover:shadow-lg transition-shadow hover:brightness-102 hover:-translate-y-1 ">
                        <div class=" rounded-2xl p-6 mb-6">
                            <img src="{{ asset('images/Frame 29-2.webp') }}" class="w-full h-32 object-cover rounded-lg" alt="Documentation services">
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-4">{{ __('documentation_certification') }}</h3>
                        <div class="flex items-start gap-1">
                            <img src="{{ asset('images/Frame.png') }}" alt="">
                            <p class="text-gray-600">{{ __('documentation_certification_desc') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>