        <!-- About Section -->
        <section class="relative py-20 bg-white pb-60">
            <div class="container mx-auto px-6">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <!-- Content -->
                    <div class="order-2 lg:order-1">
                        <div class="inline-flex items-center bg-[#f8eee8] px-4 py-2 rounded-full mb-6">
                            <span class="text-sm font-medium text-[#10335d]">{{ __('about') }}</span>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold text-[#10335d] mb-6">
                            {{ __('wide_experience_travel') }}
                        </h2>
                        <p class="text-lg text-[#516e8b] leading-relaxed">
                            {{ __('company_description') }}
                        </p>
                        <!-- Stats -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-10">

                             <!-- Card 1 -->
                            <div class="bg-[#f8eee8] rounded-3xl p-6 flex items-center space-x-4 hover:shadow-lg transition-shadow hover:opacity-90 stats-card hover:border-1">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                                    <img src="{{ asset('images/Vector-1.png') }}" alt="" class="w-8 h-8">
                                </div>
                                <div>
                                    <h3 class="text-2xl md:text-3xl font-bold text-[#10335d]">15+</h3>
                                    <p class="text-sm md:text-base text-[#516e8b]">{{ __('years_experience') }}</p>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="bg-[#f8eee8] rounded-3xl p-6 flex items-center space-x-4 hover:shadow-lg transition-shadow hover:opacity-90 stats-card hover:border-1">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                                    <img src="{{ asset('images/Vector.png') }}" alt="" class="w-8 h-8">
                                </div>
                                <div>
                                    <h3 class="text-2xl md:text-3xl font-bold text-[#10335d]">50K+</h3>
                                    <p class="text-sm md:text-base text-[#516e8b]">{{ __('happy_clients') }}</p>
                                </div>
                            </div>



                            <!-- Card 3 -->
                            <div class="bg-[#f8eee8] rounded-3xl p-6 flex items-center space-x-4 hover:shadow-lg transition-shadow hover:opacity-90 stats-card hover:border-1">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                                    <img src="{{ asset('images/Vector-2.png') }}" alt="" class="w-8 h-8">
                                </div>
                                <div>
                                    <h3 class="text-2xl md:text-3xl font-bold text-[#10335d]">120+</h3>
                                    <p class="text-sm md:text-base text-[#516e8b]">{{ __('countries_worldwide') }}</p>
                                </div>
                            </div>

                            <!-- Card 4 -->
                            <div class="bg-[#f8eee8] rounded-3xl p-6 flex items-center space-x-4 hover:shadow-lg transition-shadow hover:opacity-90 stats-card hover:border-1">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center">
                                    <img src="{{ asset('images/Group.png') }}" alt="" class="w-8 h-8">
                                </div>
                                <div>
                                    <h3 class="text-2xl md:text-3xl font-bold text-[#10335d]">50+</h3>
                                    <p class="text-sm md:text-base text-[#516e8b]">{{ __('specialized_employees') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- image traveller throne -->
                    <div class="order-1 lg:order-2 w-full h-full">
                        <img src="{{ asset('images/Frame 10.webp') }}" alt="Gallery Image" class="w-full h-full object-cover rounded-lg ">
                    </div>
                </div>
            </div>
        </section>