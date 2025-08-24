<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('title') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>

    
    <!-- Arabic & English Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

     <!-- Swiper JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<body class="m-0 p-0 font-['IBM_Plex_Sans_Arabic'] {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
    <style>
        button:hover {
            cursor: pointer;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            border-color: #A47A61;
        }
    </style>
    <div class="relative w-full min-h-screen overflow-hidden mx-auto bg-white">
        <!-- Header Section -->
        <section class="relative w-full h-screen overflow-hidden bg-gradient-to-br from-[#10335d] to-[#1a4570]">
            <!-- Background ellipses -->
            <div class="absolute -top-1/2 -left-1/5 w-2/5 h-[92.8%] rounded-full bg-[#ca7847] blur-[161px] opacity-70"></div>
            <div class="absolute top-1/2 right-1/5 w-2/5 h-[92.8%] rounded-full bg-[#ca7847] blur-[161px] opacity-70"></div>

            <!-- Background image -->
            <div class="absolute inset-0">
                <!-- Your original image will be loaded here -->
                <img src="{{ asset('images/Frame 2.webp') }}" class="w-full h-full object-cover object-center sm:object-top md:object-center lg:object-bottom" alt="Background">
            </div>

            <!-- Navigation -->
            <nav class="absolute top-8 left-1/2 transform -translate-x-1/2 w-5/6 bg-white rounded-3xl px-6 py-4 flex items-center justify-between z-10 shadow-md">
                <!-- Logo -->
                <div class="flex items-center space-x-4 rtl:space-x-reverse">
                    <img src="{{ asset('images/traveller-throne2.webp') }}" 
                        alt="Logo" 
                        class="h-12 w-auto object-contain transition-transform duration-300 hover:scale-105">
                </div>

                <!-- Desktop Navigation -->
                <div class=" custom:hidden flex items-center gap-8">
                    <a href="#" class="nav-link-active font-bold">{{ __('home') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('about') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('vision') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('services') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('partners') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('contact') }}</a>
                </div>

                <!-- Desktop Right Section -->
                <div class=" custom:hidden flex items-center gap-4 ">
                    <div class="language-switcher flex gap-2 text-sm font-medium">
                        @if(app()->getLocale() === 'ar')
                            <a href="{{ route('language.switch', 'en') }}" class="text-gray-600 hover:text-primary">EN</a>
                        @else
                            <a href="{{ route('language.switch', 'ar') }}" class="text-gray-600 hover:text-primary">عربي</a>
                        @endif
                    </div>

                    <button class="btn-primary flex items-center gap-2 px-8! py-3! ">
                        {{ __('start_journey') }}
                        <img src="{{ asset('images/right-arrow.svg') }}" alt="Arrow" class="w-5 h-5 object-contain">
                    </button>
                </div>

                <!-- Hamburger Button -->
                <button id="hamburger-btn" class="custom:flex hidden  items-center text-gray-700 focus:outline-none">
                    <!-- Hamburger icon -->
                    <svg id="hamburger-icon" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <!-- Close icon (hidden by default) -->
                    <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </nav>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="mobile-menu absolute top-20 left-0 w-full bg-white shadow-lg rounded-2xl p-6 custom-hidden z-20">
                <div class="flex flex-col items-center gap-4">
                    <a href="#" class="nav-link-active font-bold">{{ __('home') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('about') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('vision') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('services') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('partners') }}</a>
                    <a href="#" class="nav-link font-bold">{{ __('contact') }}</a>

                    <div class="language-switcher flex gap-2 text-sm font-medium mt-4">
                        <a href="{{ route('language.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'text-primary font-semibold' : 'text-gray-600 hover:text-primary' }}">عربي</a>
                        <span class="text-gray-400">|</span>
                        <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'text-primary font-semibold' : 'text-gray-600 hover:text-primary' }}">EN</a>
                    </div>

                    <button class="btn-primary w-full mt-4 flex items-center justify-center gap-2">
                        {{ __('start_journey') }}
                        <!-- Your original arrow icon will be loaded here -->
                        <img src="{{ asset('images/right-arrow.svg') }}" alt="Arrow" class="w-5 h-5 object-contain">
                    </button>
                </div>
            </div>

            <!-- Hero Content -->
            <div class="absolute inset-0 flex items-center justify-center z-5">
                <div class="text-center max-w-4xl px-6">
                    <p class="text-2xl md:text-3xl lg:text-4xl font-bold text-white mb-4">
                        {{ __('greeting') }}
                    </p>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-8">
                        {{ __('title') }}
                    </h2>
                    <p class="text-lg md:text-3xl text-white mb-5 max-w-3xl mx-auto">
                        {{ __('subtitle') }}
                    </p>
                    <p class="text-base md:text-lg text-white mb-12 max-w-3xl mx-auto opacity-90">
                        {{ __('description') }}
                    </p>
                    
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <button class="bg-[#a47a61] text-white px-8 py-3 rounded-full font-medium hover:bg-[#8a6551] transition-colors btn-primary flex items-center gap-2">
                             <img src="{{ asset('images/right-arrow.svg') }}" alt="Arrow" class="w-6 h-6 object-contain">
                             {{ __('start_journey') }}
                         </button>
                        <button class="border border-[#a47a61] px-8 py-3 rounded-full bg-white text-[#a47a61] font-medium hover:shadow-2xl hover:brightness-90 transition-colors flex items-center gap-2">
                            <img src="{{ asset('images/Frame (100).webp') }}" alt="Arrow" class="w-6 h-6 object-contain">
                            {{ __('contact_us') }}
                        </button>
                    </div>
                </div>
            </div>
            <style>
                    .nav-link {
                        color: #4B5563;
                        transition: color 0.3s;
                    }
                    .nav-link:hover {
                        color: #A47A61;
                    }
                    .nav-link-active {
                        color: #A47A61;
                    }
                    .btn-primary {
                        background-color: #A47A61;
                        color: white;
                        padding: 0.5rem 1.5rem;
                        border-radius: 9999px;
                        font-weight: 500;
                        transition: background-color 0.3s;
                    }
                    .btn-primary:hover {
                        background-color: #8a6551;
                    }
                    .mobile-menu {
                        display: none;
                        animation: fadeIn 0.3s ease-out forwards;
                    }
                    .mobile-menu.active {
                        display: block;
                    }
                    @keyframes fadeIn {
                        from { opacity: 0; transform: translateY(-10px); }
                        to { opacity: 1; transform: translateY(0); }
                    }
                    [x-cloak] { display: none !important; }

                    /* The breakpoint */
                    @media (max-width: 956px) {
                        .custom\:hidden {
                            display: none;
                        }
                        .custom\:flex {
                            display: flex;
                        }
                    }
            </style>
        </section>


    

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


        <div class="bg-[#10335D] w-full h-64"></div>
    

        {{-- <!-- Mission & Vision Section -->
        <section class="py-20 bg-gradient-to-r from-[#10335d] to-[#1a4570] relative overflow-hidden">
            <!-- Background patterns -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-64 h-64 bg-[#ca7847] rounded-full -translate-x-32 -translate-y-32"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-[#ca7847] rounded-full translate-x-48 translate-y-48"></div>
            </div>
            
            <div class="container mx-auto px-6 relative">
                <div class="grid md:grid-cols-2 -mt-52 z-10 relative">
                    <!-- Mission -->
                    <div class="text-center bg-[#D3D9DF] rounded-3xl border-white border-12 p-10">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-6">
                            
                        </div>
                        <h3 class="text-2xl font-bold  mb-4">{{ __('our_mission') }}</h3>
                        <p class=" opacity-90 leading-relaxed">
                            {{ __('mission_description') }}
                        </p>
                    </div>
                    
                    <!-- Vision -->
                    <div class="text-center bg-[#D3D9DF] rounded-3xl  border-white border-12 p-10">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-6">
                            
                        </div>
                        <h3 class="text-2xl font-bold  mb-4">{{ __('our_vision') }}</h3>
                        <p class=" opacity-90 leading-relaxed">
                            {{ __('vision_description') }}
                        </p>
                    </div>
                </div>
            </div>
        </section> --}}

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



        <!-- Footer -->
        <footer class=" w-full min-w-screen  text-white relative overflow-hidden bg-cover bg-center" style="background-image: url('{{ asset('images/Frame 1063.webp') }}');">

            <div class="container mx-auto px-6 py-16 relative z-10">
                <div class="grid lg:grid-cols-4 gap-12">
                    <!-- Company Info -->
                    <div class="lg:col-span-2">
                                <img src="{{ asset('images/traveller-throne.webp') }}" class="h-21 w-auto mb-1 object-contain transition-transform duration-300 hover:scale-105" alt="">
                        <p class="text-white opacity-90 mb-8 max-w-2xs">
                            {{ __('footer_description') }}
                        </p>
                        
                        <!-- Social Links -->
                        <div class="flex gap-4 ">
                            <!-- Facebook -->
                            <a href="#" class="w-9 h-9 bg-[#CA7847] bg-opacity-20 rounded-2xl flex items-center justify-center hover:bg-opacity-30 transition-colors hover:bg-[#cc6225]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M240 363.3L240 576L356 576L356 363.3L442.5 363.3L460.5 265.5L356 265.5L356 230.9C356 179.2 376.3 159.4 428.7 159.4C445 159.4 458.1 159.8 465.7 160.6L465.7 71.9C451.4 68 416.4 64 396.2 64C289.3 64 240 114.5 240 223.4L240 265.5L174 265.5L174 363.3L240 363.3z"/></svg>
                            </a>

                            <!-- Instagram -->
                            <a href="#" class="w-9 h-9 bg-[#CA7847] bg-opacity-20 rounded-2xl flex items-center justify-center hover:bg-opacity-30 transition-colors hover:bg-[#cc6225]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M320.3 205C256.8 204.8 205.2 256.2 205 319.7C204.8 383.2 256.2 434.8 319.7 435C383.2 435.2 434.8 383.8 435 320.3C435.2 256.8 383.8 205.2 320.3 205zM319.7 245.4C360.9 245.2 394.4 278.5 394.6 319.7C394.8 360.9 361.5 394.4 320.3 394.6C279.1 394.8 245.6 361.5 245.4 320.3C245.2 279.1 278.5 245.6 319.7 245.4zM413.1 200.3C413.1 185.5 425.1 173.5 439.9 173.5C454.7 173.5 466.7 185.5 466.7 200.3C466.7 215.1 454.7 227.1 439.9 227.1C425.1 227.1 413.1 215.1 413.1 200.3zM542.8 227.5C541.1 191.6 532.9 159.8 506.6 133.6C480.4 107.4 448.6 99.2 412.7 97.4C375.7 95.3 264.8 95.3 227.8 97.4C192 99.1 160.2 107.3 133.9 133.5C107.6 159.7 99.5 191.5 97.7 227.4C95.6 264.4 95.6 375.3 97.7 412.3C99.4 448.2 107.6 480 133.9 506.2C160.2 532.4 191.9 540.6 227.8 542.4C264.8 544.5 375.7 544.5 412.7 542.4C448.6 540.7 480.4 532.5 506.6 506.2C532.8 480 541 448.2 542.8 412.3C544.9 375.3 544.9 264.5 542.8 227.5zM495 452C487.2 471.6 472.1 486.7 452.4 494.6C422.9 506.3 352.9 503.6 320.3 503.6C287.7 503.6 217.6 506.2 188.2 494.6C168.6 486.8 153.5 471.7 145.6 452C133.9 422.5 136.6 352.5 136.6 319.9C136.6 287.3 134 217.2 145.6 187.8C153.4 168.2 168.5 153.1 188.2 145.2C217.7 133.5 287.7 136.2 320.3 136.2C352.9 136.2 423 133.6 452.4 145.2C472 153 487.1 168.1 495 187.8C506.7 217.3 504 287.3 504 319.9C504 352.5 506.7 422.6 495 452z"/></svg>
                            </a>

                            <!-- TikTok -->
                            <a href="#" class="w-9 h-9 bg-[#CA7847] bg-opacity-20 rounded-2xl flex items-center justify-center hover:bg-opacity-30 transition-colors hover:bg-[#cc6225]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M544.5 273.9C500.5 274 457.5 260.3 421.7 234.7L421.7 413.4C421.7 446.5 411.6 478.8 392.7 506C373.8 533.2 347.1 554 316.1 565.6C285.1 577.2 251.3 579.1 219.2 570.9C187.1 562.7 158.3 545 136.5 520.1C114.7 495.2 101.2 464.1 97.5 431.2C93.8 398.3 100.4 365.1 116.1 336C131.8 306.9 156.1 283.3 185.7 268.3C215.3 253.3 248.6 247.8 281.4 252.3L281.4 342.2C266.4 337.5 250.3 337.6 235.4 342.6C220.5 347.6 207.5 357.2 198.4 369.9C189.3 382.6 184.4 398 184.5 413.8C184.6 429.6 189.7 444.8 199 457.5C208.3 470.2 221.4 479.6 236.4 484.4C251.4 489.2 267.5 489.2 282.4 484.3C297.3 479.4 310.4 469.9 319.6 457.2C328.8 444.5 333.8 429.1 333.8 413.4L333.8 64L421.8 64C421.7 71.4 422.4 78.9 423.7 86.2C426.8 102.5 433.1 118.1 442.4 131.9C451.7 145.7 463.7 157.5 477.6 166.5C497.5 179.6 520.8 186.6 544.6 186.6L544.6 274z"/></svg>
                            </a>

                            <!-- Snapchat -->
                            <a href="#" class="w-9 h-9 bg-[#CA7847] bg-opacity-20 rounded-2xl flex items-center justify-center hover:bg-opacity-30 transition-colors hover:bg-[#cc6225]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M561.1 430.6C557.7 421.4 551.3 416.5 544 412.4C542.6 411.6 541.4 410.9 540.3 410.5C538.1 409.4 535.9 408.3 533.7 407.1C510.9 395 493.1 379.8 480.7 361.7C477.2 356.6 474.1 351.2 471.6 345.6C470.5 342.6 470.6 340.9 471.4 339.3C472.2 338.1 473.1 337.1 474.3 336.3C478.2 333.7 482.3 331.1 485 329.3C489.9 326.1 493.8 323.6 496.2 321.9C505.6 315.4 512.1 308.4 516.2 300.6C519.1 295.2 520.7 289.3 521.1 283.2C521.5 277.1 520.5 271 518.3 265.4C512.1 249.1 496.7 239 478 239C474.1 239 470.1 239.4 466.3 240.2C465.3 240.4 464.2 240.7 463.2 240.9C463.4 229.7 463.1 218 462.1 206.4C458.6 165.6 444.3 144.3 429.4 127.2C419.9 116.5 408.7 107.5 396.2 100.5C373.6 87.6 348 81.1 320.1 81.1C292.2 81.1 266.7 87.6 244.1 100.5C231.6 107.5 220.4 116.6 210.8 127.3C195.9 144.3 181.6 165.7 178.1 206.5C177.1 218.1 176.9 229.9 177 241C176 240.7 175 240.5 173.9 240.3C170 239.5 166.1 239.1 162.2 239.1C143.5 239.1 128.1 249.2 121.9 265.5C119.7 271.2 118.7 277.3 119.1 283.3C119.5 289.3 121.1 295.3 124 300.7C128.1 308.5 134.7 315.4 144 322C146.5 323.7 150.4 326.2 155.2 329.4C157.8 331.1 161.7 333.6 165.5 336.1C166.8 337 167.9 338.1 168.8 339.4C169.6 341 169.6 342.8 168.4 346C165.9 351.5 162.9 356.8 159.5 361.8C147.4 379.5 130.1 394.4 108.1 406.4C96.4 412.6 84.2 416.7 79.1 430.7C75.2 441.2 77.8 453.2 87.6 463.3C91.2 467.1 95.4 470.2 100 472.7C109.6 478 119.8 482 130.3 484.8C132.5 485.4 134.6 486.3 136.4 487.5C140 490.6 139.5 495.4 144.2 502.3C146.6 505.9 149.6 509 153.2 511.4C163.2 518.3 174.5 518.8 186.4 519.2C197.2 519.6 209.4 520.1 223.3 524.7C229.1 526.6 235.1 530.3 242 534.6C258.7 544.9 281.6 558.9 319.8 558.9C358 558.9 381.1 544.8 397.9 534.5C404.8 530.3 410.8 526.6 416.4 524.7C430.3 520.1 442.6 519.6 453.3 519.2C465.2 518.7 476.5 518.3 486.5 511.4C490.7 508.5 494.2 504.7 496.7 500.2C500.1 494.4 500.1 490.3 503.3 487.4C505.1 486.2 507 485.3 509.1 484.8C519.8 482 530.1 477.9 539.9 472.6C544.8 470 549.2 466.5 552.9 462.4L553 462.2C562.2 452.3 564.5 440.7 560.8 430.4zM527.1 448.9C506.4 460.4 492.6 459.1 481.8 466C472.7 471.9 478.1 484.5 471.5 489.1C463.4 494.7 439.3 488.7 408.3 499C382.7 507.5 366.3 531.8 320.3 531.8C274.3 531.8 258.3 507.5 232.2 498.9C201.2 488.6 177.1 494.7 169 489C162.4 484.4 167.8 471.8 158.7 465.9C148 459 134.2 460.2 113.4 448.8C100.2 441.5 107.7 437 112.1 434.9C187.2 398.5 199.2 342.3 199.8 338.2C200.4 333.2 201.2 329.2 195.6 324.1C190.2 319.1 166.4 304.4 159.8 299.8C148.9 292.2 144.1 284.5 147.6 275.2C150.1 268.7 156.1 266.3 162.5 266.3C164.5 266.3 166.5 266.5 168.5 267C180.5 269.6 192.2 275.6 198.9 277.2C199.7 277.4 200.5 277.5 201.4 277.5C205 277.5 206.3 275.7 206 271.6C205.2 258.5 203.4 232.9 205.4 209C208.2 176.1 218.8 159.8 231.4 145.4C237.5 138.5 265.9 108.4 320.3 108.4C374.7 108.4 403 138.2 409 145.1C421.6 159.5 432.2 175.8 435 208.7C437.1 232.6 435.3 258.2 434.4 271.3C434.1 275.6 435.4 277.2 439 277.2C439.8 277.2 440.7 277.1 441.5 276.9C448.2 275.3 459.9 269.3 471.9 266.7C473.9 266.3 475.9 266 477.9 266C484.3 266 490.3 268.5 492.8 274.9C496.3 284.3 491.6 291.9 480.6 299.5C474 304.1 450.2 318.8 444.8 323.8C439.2 328.9 440 332.9 440.6 338C441.1 342.2 453.1 398.4 528.3 434.7C532.7 436.9 540.2 441.4 527 448.8z"/></svg>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div>
                        <h3 class="text-lg font-semibold mb-6">{{ __('quick_links') }}</h3>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('home') }}</a></li>
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('about') }}</a></li>
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('vision') }}</a></li>
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('services') }}</a></li>
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('partners') }}</a></li>
                        </ul>
                    </div>
                    
                    <!-- Services -->
                    <div>
                        <h3 class="text-lg font-semibold mb-6">{{ __('services') }}</h3>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('tourist_visas') }}</a></li>
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('medical_visas') }}</a></li>
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('study_visas') }}</a></li>
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('official_visas') }}</a></li>
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('intl_driving_license') }}</a></li>
                            <li><a href="#" class="text-white opacity-80 hover:opacity-100 transition-opacity">{{ __('passport_renewal') }}</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Copyright -->
                <div class="mt-2 pt-8 text-center relative z-10">
                    <img src="{{ asset('images/Line 1.png') }}" alt="">
                    <p class="text-white opacity-80 mt-8">{{ __('copyright') }}</p>
                </div>
            </div>
        </footer>

    </div>
     <script>
        // Hamburger menu
        document.addEventListener('DOMContentLoaded', function() {
            const hamburgerBtn = document.getElementById('hamburger-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const hamburgerIcon = document.getElementById('hamburger-icon');
            const closeIcon = document.getElementById('close-icon');
            
            hamburgerBtn.addEventListener('click', function() {
                // Toggle mobile menu
                mobileMenu.classList.toggle('active');
                
                // Toggle icons
                if (mobileMenu.classList.contains('active')) {
                    hamburgerIcon.classList.add('hidden');
                    closeIcon.classList.remove('hidden');
                } else {
                    hamburgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                }
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                const isClickInsideMenu = mobileMenu.contains(event.target);
                const isClickOnHamburger = hamburgerBtn.contains(event.target);
                
                if (!isClickInsideMenu && !isClickOnHamburger && mobileMenu.classList.contains('active')) {
                    mobileMenu.classList.remove('active');
                    hamburgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                }
            });
            
            // Close menu when a link is clicked
            const mobileLinks = mobileMenu.querySelectorAll('a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', function() {
                    mobileMenu.classList.remove('active');
                    hamburgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                });
            });
        });
    </script>
</body>
</html>
