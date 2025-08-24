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