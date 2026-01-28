<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('home.title') }}</title>
    
    @vite(['resources/css/app.css', 'resources/css/home.css', 'resources/js/app.js'])
    
    <!-- Google Fonts - Almarai & Reenie Beanie -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Reenie+Beanie&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="flex flex-col min-h-screen text-gray-800">
    
    {{-- Success Message --}}
    @if (session('success'))
        <div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 animate-fade-in">
            <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const element = document.querySelector('.animate-fade-in');
                if (element) {
                    element.style.opacity = '0';
                    setTimeout(() => element.remove(), 500);
                }
            }, 3000);
        </script>
    @endif
    
    {{-- Video Background --}}
    <div class="hero-video-bg">
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="https://ux4x.com/clients/zenhr/assets/new-landingpage/hero/home-hero-desktop.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
    </div>
    
    {{-- Include Navbar Component --}}
    @include('components.navbar')
    
    {{-- Hero Content --}}
    <main class="hero-section w-full max-w-7xl mx-auto px-4">
        
        {{-- Trust Badge --}}
        <div class="hero-trust-badge">
            <div class="hero-trust-platforms">
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693a8fbf1696f5773c80294c_Capterra.svg" alt="Capterra">
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693a8fbf34d6b0c31dac93ec_G2.svg" alt="G2">
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693a8fbfa3a22a60cd8f3e9a_GetApp.svg" alt="GetApp">
            </div>
            <div class="w-px h-4 bg-gray-300 mx-1"></div>
            <div class="hero-trust-rating">
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693a8fbf659ba69c161908ce_star.svg" class="hero-trust-star" alt="Star">
                <span>{{ __('home.trust_badge.rating') }}</span>
            </div>
        </div>
        
        {{-- Headline --}}
        <h1 class="hero-headline">
            {{ __('home.hero.headline') }} <span class="text-[#00838f]">{{ __('home.hero.headline_highlight') }}</span>
        </h1>
        
        {{-- Subheadline with Arrow --}}
        <div class="hero-subheadline-wrap">
            <p class="hero-subheadline">
                {{ __('home.hero.subheadline') }}
            </p>
            
            {{-- Arrow pointing to the green button --}}
            <div class="arrow-container">
                <span class="hero-handwritten-text">{{ __('home.hero.handwritten_text') }}</span>
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693b63c7327181d2f7936f87_handwritten-arrow.webp" class="hero-handwritten-arrow" alt="Arrow">
            </div>
        </div>
        
        {{-- CTA Buttons --}}
        <div class="hero-ctas">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">
                    <span>{{ __('home.hero.cta_dashboard') }}</span>
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/692dab1030b3651c5722aa4a_chevron-right.svg" width="24" height="24" class="transform rotate-180" alt="arrow">
                </a>
                <a href="#features" class="btn-secondary">
                    <span>{{ __('home.hero.cta_features') }}</span>
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/69304b5b0c3b8769f33956cd_chevron-right-black.svg" width="24" height="24" class="transform rotate-180" alt="arrow">
                </a>
            @else
                <a href="{{ route('register') }}" class="btn-primary">
                    <span>{{ __('home.hero.cta_demo') }}</span>
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/692dab1030b3651c5722aa4a_chevron-right.svg" width="24" height="24" class="transform rotate-180" alt="arrow">
                </a>
                <a href="#pricing" class="btn-secondary">
                    <span>{{ __('home.hero.cta_pricing') }}</span>
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/69304b5b0c3b8769f33956cd_chevron-right-black.svg" width="24" height="24" class="transform rotate-180" alt="arrow">
                </a>
            @endauth
        </div>
        
        {{-- Features --}}
        <div class="hero-features">
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693bf723f86d331c2794a64e_checkmark.svg" width="18" height="18" alt="check">
                </div>
                <span>{{ __('home.hero.feature_support') }}</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693bf723f86d331c2794a64e_checkmark.svg" width="18" height="18" alt="check">
                </div>
                <span>{{ __('home.hero.feature_no_card') }}</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693bf723f86d331c2794a64e_checkmark.svg" width="18" height="18" alt="check">
                </div>
                <span>{{ __('home.hero.feature_mena') }}</span>
            </div>
        </div>
        
    </main>

</body>
</html>
