        <!-- Partners Section -->
        <section class="py-20 bg-white overflow-hidden">
            <div class="container mx-auto px-6">
            <div class="text-center mb-16">
            <div class="inline-flex items-center bg-[#f8eee8] px-4 py-2 rounded-full mb-6">
            <span class="text-sm font-medium text-[#10335d]">{{ __('partners') }}</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-bold text-[#10335d] mb-6">
            {{ __('proud_partnerships_title') }}
            </h2>
            </div>

            <!-- Logo Slider Section -->
            <section class="py-12 bg-white">
                <div class="container mx-auto px-4">
                    
                    <!-- Swiper Container -->
                    <div class="swiper logoSwiper">
                        <div class="swiper-wrapper">
                            <!-- Logo Slides -->
                            <div class="swiper-slide">
                                <img src="{{asset('images/Frame 1019.webp')}}" alt="GlobalBank" class="h-12 md:h-16 object-contain">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{asset('images/Frame 1020.webp')}}" alt="Epicurious" class="h-12 md:h-16 object-contain">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{asset('images/Frame 1021.webp')}}" alt="Boltshift" class="h-12 md:h-16 object-contain">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{asset('images/Frame 1022.webp')}}" alt="Partner 4" class="h-12 md:h-16 object-contain">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{asset('images/Frame 1023.webp')}}" alt="Lightbox" class="h-12 md:h-16 object-contain">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{asset('images/Frame 1024.webp')}}" alt="Partner 6" class="h-12 md:h-16 object-contain">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{asset('images/Frame 1025.webp')}}" alt="Partner 6" class="h-12 md:h-16 object-contain">
                            </div>
                            <div class="swiper-slide">
                                <img src="{{asset('images/Frame 1026.webp')}}" alt="Partner 6" class="h-12 md:h-16 object-contain">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Swiper js --}}
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Initialize Swiper
                    var swiper = new Swiper(".logoSwiper", {
                        slidesPerView: 2,
                        spaceBetween: 20,
                        loop: true,
                        autoplay: {
                            delay: 2000,
                            disableOnInteraction: false,
                        },
                        breakpoints: {
                            640: {
                                slidesPerView: 3,
                                spaceBetween: 30,
                            },
                            768: {
                                slidesPerView: 4,
                                spaceBetween: 40,
                            },
                            1024: {
                                slidesPerView: 5,
                                spaceBetween: 50,
                            },
                        },
                    });
                });
            </script>
            
            {{-- Swiper Css --}}
            <style>
                .swiper {
                    width: 100%;
                    padding: 30px 0;
                }
                .swiper-slide {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100px;
                }
                .swiper-slide img {
                    max-height: 60px;
                    width: auto;
                    filter: grayscale(100%);
                    opacity: 0.7;
                    transition: all 0.3s ease;
                }
                .swiper-slide img:hover {
                    filter: grayscale(0%);
                    opacity: 1;
                    transform: scale(1.05);
                }
            </style>
        </section>