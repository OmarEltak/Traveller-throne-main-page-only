<footer class="relative bg-blue-900 text-white overflow-hidden">
    <!-- Background Images -->
    <div class="absolute inset-0">
        <img class="absolute w-full h-full object-cover opacity-40 mix-blend-soft-light" 
             src="https://api.builder.io/api/v1/image/assets/TEMP/23be34d21934b035b30711db6d735f5c1107120f?width=2882" 
             alt="">
        <img class="absolute w-full h-full object-cover opacity-30 mix-blend-soft-light" 
             src="https://api.builder.io/api/v1/image/assets/TEMP/f9ea6391b4cfed1ccaa96f752efe214b5ebe9e79?width=3084" 
             alt="">
    </div>

    <!-- Decorative blur elements -->
    <div class="absolute -top-32 -right-32 w-96 h-96 bg-orange-500 rounded-full opacity-80 blur-3xl"></div>
    <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-orange-500 rounded-full opacity-80 blur-3xl"></div>

    <div class="relative z-10 px-4 sm:px-6 lg:px-24 py-12 lg:py-16">
        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 mb-12">
            
            <!-- Company Info Section -->
            <div class="lg:col-span-1 space-y-4 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                <div class="mb-6">
                    <img class="w-28 h-20 object-contain {{ app()->getLocale() === 'ar' ? 'ml-auto' : 'mr-auto md:mr-0' }}" 
                         src="https://api.builder.io/api/v1/image/assets/TEMP/f49275a2abf25779f59ba33873c87ef68616296e?width=230" 
                         alt="{{ __('title') }}">
                </div>
                <p class="text-white text-base leading-relaxed max-w-xs">
                    {{ __('footer_description') }}
                </p>
                
                <!-- Social Media Icons -->
                <div class="flex items-center gap-4 {{ app()->getLocale() === 'ar' ? 'justify-end' : 'justify-start' }}">
                    <!-- Facebook -->
                    <a href="#" class="social-icon bg-orange-600 hover:bg-orange-700">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    
                    <!-- Instagram -->
                    <a href="#" class="social-icon bg-orange-600 hover:bg-orange-700">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.621 5.367 11.988 11.988 11.988s11.987-5.367 11.987-11.988C24.004 5.367 18.637.001 12.017.001zM8.449 16.988c-1.297 0-2.448-.596-3.205-1.529l1.703-1.703c.389.389.925.629 1.502.629.577 0 1.113-.24 1.502-.629.389-.389.629-.925.629-1.502s-.24-1.113-.629-1.502c-.389-.389-.925-.629-1.502-.629s-1.113.24-1.502.629l-1.703-1.703c.757-.933 1.908-1.529 3.205-1.529 2.297 0 4.159 1.862 4.159 4.159s-1.862 4.159-4.159 4.159z"/>
                        </svg>
                    </a>
                    
                    <!-- TikTok -->
                    <a href="#" class="social-icon bg-orange-600 hover:bg-orange-700">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-.88-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/>
                        </svg>
                    </a>
                    
                    <!-- Snapchat -->
                    <a href="#" class="social-icon bg-orange-600 hover:bg-orange-700">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.621 5.367 11.988 11.988 11.988s11.987-5.367 11.987-11.988C24.004 5.367 18.637.001 12.017.001zm5.539 18.114c-.674.126-1.316-.474-1.977-.474-.318 0-.644.071-.973.186-1.316.458-2.677.458-3.993 0-.329-.115-.655-.186-.973-.186-.661 0-1.303.6-1.977.474-.317-.06-.517-.306-.517-.614 0-1.011.644-1.524 1.329-1.905.686-.381 1.329-.762 1.329-1.677 0-.915-.643-1.296-1.329-1.677C7.789 13.86 7.145 13.347 7.145 12.336c0-.308.2-.554.517-.614.674-.126 1.316.474 1.977.474.318 0 .644-.071.973-.186 1.316-.458 2.677-.458 3.993 0 .329.115.655.186.973.186.661 0 1.303-.6 1.977-.474.317.06.517.306.517.614 0 1.011-.644 1.524-1.329 1.905-.686.381-1.329.762-1.329 1.677 0 .915.643 1.296 1.329 1.677.685.381 1.329.894 1.329 1.905 0 .308-.2.554-.517.614z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links Section -->
            <div class="space-y-4 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                <h3 class="footer-heading">{{ __('quick_links') }}</h3>
                <nav class="space-y-3">
                    <a href="#" class="footer-link">{{ __('home') }}</a>
                    <a href="#" class="footer-link">{{ __('about') }}</a>
                    <a href="#" class="footer-link">{{ __('vision') }}</a>
                    <a href="#" class="footer-link">{{ __('services') }}</a>
                    <a href="#" class="footer-link">{{ __('partners') }}</a>
                </nav>
            </div>

            <!-- Services Section -->
            <div class="space-y-4 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                <h3 class="footer-heading">{{ __('services') }}</h3>
                <nav class="space-y-3">
                    <a href="#" class="footer-link">{{ __('tourist_visas') }}</a>
                    <a href="#" class="footer-link">{{ __('medical_visas') }}</a>
                    <a href="#" class="footer-link">{{ __('study_visas') }}</a>
                    <a href="#" class="footer-link">{{ __('official_visas') }}</a>
                    <a href="#" class="footer-link">{{ __('intl_driving_license') }}</a>
                    <a href="#" class="footer-link">{{ __('passport_renewal') }}</a>
                </nav>
            </div>

            <!-- Newsletter Section -->
            <div class="space-y-4 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                <h3 class="footer-heading">{{ __('newsletter') }}</h3>
                <p class="text-white text-sm leading-relaxed mb-4 max-w-xs">
                    {{ __('newsletter_desc') }}
                </p>
                
                <!-- Newsletter Form -->
                <form class="newsletter-form">
                    <div class="flex bg-white rounded-2xl p-2">
                        <input type="email" 
                               placeholder="{{ __('email_placeholder') }}" 
                               class="newsletter-input {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                        <button type="submit" class="newsletter-button">
                            {{ __('send') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>

        <!-- Divider Line -->
        <div class="w-full h-px bg-gradient-to-r from-transparent via-orange-500 to-transparent mb-8"></div>

        <!-- Copyright -->
        <div class="text-center">
            <p class="text-white text-sm">
                {{ __('copyright') }}
            </p>
        </div>
    </div>
</footer>

<style>
    /* Footer Styles */
    .footer-heading {
        @apply text-white font-bold text-xl mb-4;
        font-family: {{ app()->getLocale() === 'ar' ? "'IBM Plex Sans Arabic', sans-serif" : "'Inter', sans-serif" }};
    }
    
    .footer-link {
        @apply block text-white text-base hover:text-orange-300 transition-colors duration-200 leading-relaxed;
    }
    
    .social-icon {
        @apply w-10 h-10 rounded-full flex items-center justify-center text-white transition-all duration-300 hover:scale-110 hover:shadow-lg;
    }
    
    .newsletter-form {
        @apply w-full max-w-sm {{ app()->getLocale() === 'ar' ? 'mr-auto md:mr-0' : 'ml-auto md:ml-0' }};
    }
    
    .newsletter-input {
        @apply flex-1 bg-transparent text-gray-600 placeholder-gray-400 text-sm focus:outline-none px-4 py-2;
        font-family: {{ app()->getLocale() === 'ar' ? "'IBM Plex Sans Arabic', sans-serif" : "'Inter', sans-serif" }};
    }
    
    .newsletter-button {
        @apply bg-orange-600 hover:bg-orange-700 text-white px-6 py-2 rounded-xl text-sm font-medium transition-all duration-300 hover:shadow-lg flex-shrink-0;
        font-family: {{ app()->getLocale() === 'ar' ? "'IBM Plex Sans Arabic', sans-serif" : "'Inter', sans-serif" }};
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .footer-heading {
            @apply text-lg;
        }
        
        .footer-link {
            @apply text-sm;
        }
        
        .newsletter-form {
            @apply max-w-full;
        }
    }
    
    /* RTL Support */
    [dir="rtl"] .newsletter-form {
        direction: rtl;
    }
    
    [dir="rtl"] .newsletter-input {
        text-align: right;
    }
</style>
