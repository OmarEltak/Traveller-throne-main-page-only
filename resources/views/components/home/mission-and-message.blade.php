        <!-- (Mission & Message) -->
        <div class="relative z-20 -mt-32"> <!-- pull upwards -->
            <div class="container mx-auto px-6 grid md:grid-cols-2 w-11/12 -mb-48">
                <!-- Message -->
                <div class="text-center bg-[#D3D9DF] rounded-4xl border-white border-12 p-10 shadow-xl hover:shadow-lg transition-shadow hover:brightness-102 hover:-translate-y-1 ">
                    <img src="{{ asset('images/Group 111.webp') }}" alt="Vision Icon" class="w-20 h-20 mx-auto mb-6">
                    <h3 class="text-3xl font-bold mb-4">{{ __('our_vision') }}</h3>
                    <p class="opacity-90 leading-relaxed">{{ __('vision_description') }}</p>
                </div>

                <!-- Mission -->
                <div class="text-center bg-[#D3D9DF] rounded-4xl border-white border-12 p-10 shadow-xl hover:shadow-lg transition-shadow hover:brightness-102 hover:-translate-y-1">
                    <img src="{{ asset('images/Group 1.webp') }}" alt="Mission Icon" class="w-20 h-20 mx-auto mb-6">
                    <h3 class="text-3xl font-bold mb-4">{{ __('our_mission') }}</h3>
                    <p class="opacity-90 leading-relaxed">{{ __('mission_description') }}</p>
                </div>

            </div>
        </div>
