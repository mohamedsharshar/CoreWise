<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>HR Genie - نظام إدارة الموارد البشرية الذكي | حلول HR متكاملة في مصر</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="نظام إدارة الموارد البشرية الذكي HR Genie - حلول متكاملة للرواتب، الحضور، والأداء مصممة لتنمو مع طموح شركتك. امتثال كامل لقوانين العمل المصرية والعربية.">
    <meta name="keywords" content="نظام موارد بشرية, HR, إدارة الموظفين, الرواتب, الحضور والانصراف, نظام HR مصري, برنامج موارد بشرية, نظام رواتب, إدارة الحضور, تقييم الأداء, توظيف, ATS, نظام HR سحابي">
    <meta name="author" content="HR Genie">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="language" content="Arabic">
    <meta name="revisit-after" content="7 days">
    <meta name="geo.region" content="EG">
    <meta name="geo.placename" content="Egypt">
    <meta name="rating" content="general">
    <meta name="distribution" content="global">
    <meta name="theme-color" content="#00838f">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="HR Genie - نظام إدارة الموارد البشرية الذكي | حلول HR متكاملة">
    <meta property="og:description" content="منصة الموارد البشرية الذكية التي تحقق أمنياتك الإدارية. حلول متكاملة للرواتب، الحضور، والأداء. امتثال كامل لقوانين العمل في مصر والدول العربية.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(url('/')); ?>">
    <meta property="og:image" content="<?php echo e(asset('images/og-image.jpg')); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="HR Genie - نظام إدارة الموارد البشرية">
    <meta property="og:locale" content="ar_EG">
    <meta property="og:locale:alternate" content="en_US">
    <meta property="og:site_name" content="HR Genie">
    <meta property="og:updated_time" content="<?php echo e(now()->toIso8601String()); ?>">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@HRGenie">
    <meta name="twitter:creator" content="@HRGenie">
    <meta name="twitter:title" content="HR Genie - نظام إدارة الموارد البشرية الذكي">
    <meta name="twitter:description" content="منصة الموارد البشرية الذكية التي تحقق أمنياتك الإدارية. حلول متكاملة للرواتب، الحضور، والأداء.">
    <meta name="twitter:image" content="<?php echo e(asset('images/og-image.jpg')); ?>">
    <meta name="twitter:image:alt" content="HR Genie - نظام إدارة الموارد البشرية">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">
    
    <!-- Alternate Languages -->
    <link rel="alternate" hreflang="ar" href="<?php echo e(url('/')); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo e(url('/')); ?>?lang=en">
    <link rel="alternate" hreflang="x-default" href="<?php echo e(url('/')); ?>">
    
    <!-- Humans.txt -->
    <link type="text/plain" rel="author" href="<?php echo e(asset('humans.txt')); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/apple-touch-icon.png')); ?>">
    <link rel="manifest" href="<?php echo e(asset('manifest.json')); ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="HR Genie">

    <!-- Preconnect for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://cdn.prod.website-files.com">
    <link rel="dns-prefetch" href="https://ux4x.com">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Vite Assets -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <!-- Inline Critical CSS -->
    <style>
        body {
            font-family: "Almarai", sans-serif;
            margin: 0;
            overflow-x: hidden;
            background-color: #ffffff;
        }
    </style>

    <!-- Google Fonts - Almarai, Aref Ruqaa & Reenie Beanie -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Aref+Ruqaa:wght@400;700&family=Reenie+Beanie&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "SoftwareApplication",
        "name": "HR Genie",
        "applicationCategory": "BusinessApplication",
        "applicationSubCategory": "Human Resources Management",
        "operatingSystem": "Web, iOS, Android",
        "offers": {
            "@type": "Offer",
            "price": "0",
            "priceCurrency": "EGP",
            "availability": "https://schema.org/InStock",
            "priceValidUntil": "<?php echo e(now()->addYear()->format('Y-m-d')); ?>"
        },
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "4.8",
            "ratingCount": "300",
            "bestRating": "5",
            "worstRating": "1"
        },
        "description": "نظام إدارة الموارد البشرية الذكي - حلول متكاملة للرواتب، الحضور، والأداء. امتثال كامل لقوانين العمل المصرية والعربية.",
        "url": "<?php echo e(url('/')); ?>",
        "image": "<?php echo e(asset('images/logo.svg')); ?>",
        "author": {
            "@type": "Organization",
            "name": "HR Genie"
        },
        "provider": {
            "@type": "Organization",
            "name": "HR Genie",
            "url": "<?php echo e(url('/')); ?>"
        },
        "featureList": [
            "إدارة الرواتب",
            "نظام الحضور والانصراف",
            "إدارة الموظفين",
            "تقييم الأداء",
            "نظام التوظيف ATS",
            "التقارير والتحليلات",
            "الامتثال القانوني"
        ],
        "inLanguage": ["ar", "en"],
        "availableLanguage": ["Arabic", "English"]
    }
    </script>
    
    <!-- Organization Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "HR Genie",
        "url": "<?php echo e(url('/')); ?>",
        "logo": "<?php echo e(asset('images/logo.svg')); ?>",
        "description": "نظام إدارة الموارد البشرية الذكي",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "EG",
            "addressRegion": "Cairo"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "Customer Service",
            "availableLanguage": ["Arabic", "English"]
        },
        "sameAs": [
            "https://www.facebook.com/HRGenie",
            "https://twitter.com/HRGenie",
            "https://www.linkedin.com/company/hrgenie"
        ]
    }
    </script>
    
    <!-- WebSite Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "HR Genie",
        "url": "<?php echo e(url('/')); ?>",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "<?php echo e(url('/')); ?>/search?q={search_term_string}",
            "query-input": "required name=search_term_string"
        },
        "inLanguage": "ar"
    }
    </script>
</head>

<body class="flex flex-col min-h-screen text-gray-800">

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 animate-fade-in">
        <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?php echo e(session('success')); ?></span>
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
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="hero-video-bg">
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="https://ux4x.com/clients/zenhr/assets/new-landingpage/hero/home-hero-desktop.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
    </div>

    
    <?php echo $__env->make('components.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <main class="hero-section w-full max-w-7xl mx-auto px-4">

        
        <div class="hero-trust-badge">
            <div class="hero-trust-platforms">
                <img src="/images/MNU-removebg-preview.png" alt="Capterra">
                <img src="/images/Ai.jpg" alt="G2">
                <img src="/images/menufia.jpg" alt="GetApp">
            </div>
            <div class="w-px h-4 bg-gray-300 mx-1"></div>
            <div class="hero-trust-rating">
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693a8fbf659ba69c161908ce_star.svg" class="hero-trust-star" alt="Star">
                <span><?php echo e(__('home.trust_badge.rating')); ?></span>
            </div>
        </div>

        
        <h1 class="hero-headline">
            <?php echo e(__('home.hero.headline')); ?> <span class="text-[#00838f]"><?php echo e(__('home.hero.headline_highlight')); ?></span>
        </h1>

        
        <div class="hero-subheadline-wrap">
            <p class="hero-subheadline">
                <?php echo e(__('home.hero.subheadline')); ?>

            </p>

            
            <div class="arrow-container">
                <span class="hero-handwritten-text"><?php echo e(__('home.hero.handwritten_text')); ?></span>
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693b63c7327181d2f7936f87_handwritten-arrow.webp" class="hero-handwritten-arrow" alt="Arrow">
            </div>
        </div>

        
        <div class="hero-ctas">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('dashboard')); ?>" class="btn-primary">
                <span><?php echo e(__('home.hero.cta_dashboard')); ?></span>
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/692dab1030b3651c5722aa4a_chevron-right.svg" width="24" height="24" class="transform rotate-180" alt="arrow">
            </a>
            <a href="#features" class="btn-secondary">
                <span><?php echo e(__('home.hero.cta_features')); ?></span>
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/69304b5b0c3b8769f33956cd_chevron-right-black.svg" width="24" height="24" class="transform rotate-180" alt="arrow">
            </a>
            <?php else: ?>
            <a href="<?php echo e(route('register')); ?>" class="btn-primary">
                <span><?php echo e(__('home.hero.cta_demo')); ?></span>
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/692dab1030b3651c5722aa4a_chevron-right.svg" width="24" height="24" class="transform rotate-180" alt="arrow">
            </a>
            <a href="#pricing" class="btn-secondary">
                <span><?php echo e(__('home.hero.cta_pricing')); ?></span>
                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/69304b5b0c3b8769f33956cd_chevron-right-black.svg" width="24" height="24" class="transform rotate-180" alt="arrow">
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="hero-features">
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693bf723f86d331c2794a64e_checkmark.svg" width="18" height="18" alt="check">
                </div>
                <span><?php echo e(__('home.hero.feature_support')); ?></span>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693bf723f86d331c2794a64e_checkmark.svg" width="18" height="18" alt="check">
                </div>
                <span><?php echo e(__('home.hero.feature_no_card')); ?></span>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/693bf723f86d331c2794a64e_checkmark.svg" width="18" height="18" alt="check">
                </div>
                <span><?php echo e(__('home.hero.feature_mena')); ?></span>
            </div>
        </div>

    </main>

    
    <div class="bg-white relative z-20">
        
        <section class="compliance-section">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <p class="text-[#00838f] font-bold text-sm mb-2 tracking-wide"><?php echo e(__('home.compliance.subtitle')); ?></p>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 leading-tight"><?php echo e(__('home.compliance.title')); ?></h2>
                <div class="hidden md:flex justify-center gap-4 mt-8">
                    <button class="scroll-btn scroll-left w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center text-gray-500 hover:border-[#00838f] hover:text-[#00838f] transition">
                        <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>"></i>
                    </button>
                    <button class="scroll-btn scroll-right w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center text-gray-500 hover:border-[#00838f] hover:text-[#00838f] transition">
                        <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>"></i>
                    </button>
                </div>
            </div>

            <div class="cards-scroll-container">
                
                <div class="country-card">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050da4bd408ef8efa17a_saudi-flag-32.webp" alt="Saudi Arabia" class="w-8 h-8 rounded-full shadow-sm object-cover">
                            <span class="font-bold text-gray-500 text-sm"><?php echo e(__('navbar.countries.saudi')); ?></span>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 mb-4 leading-snug"><?php echo e(__('home.compliance.saudi.title')); ?></h3>
                        <ul class="card-list">
                            <li><?php echo e(__('home.compliance.saudi.feature1')); ?></li>
                            <li><?php echo e(__('home.compliance.saudi.feature2')); ?></li>
                            <li><?php echo e(__('home.compliance.saudi.feature3')); ?></li>
                            <li><?php echo e(__('home.compliance.saudi.feature4')); ?></li>
                        </ul>
                    </div>
                    <button class="w-full mt-6 border border-gray-300 py-3 rounded-full font-bold text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2 group">
                        <?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-xs group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-1' : '-translate-x-1'); ?> transition-transform"></i>
                    </button>
                </div>

                
                <div class="country-card">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050ea0f413f2695ebc39_uae-flag-32.webp" alt="UAE" class="w-8 h-8 rounded-full shadow-sm object-cover">
                            <span class="font-bold text-gray-500 text-sm"><?php echo e(__('navbar.countries.uae')); ?></span>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 mb-4 leading-snug"><?php echo e(__('home.compliance.uae.title')); ?></h3>
                        <ul class="card-list">
                            <li><?php echo e(__('home.compliance.uae.feature1')); ?></li>
                            <li><?php echo e(__('home.compliance.uae.feature2')); ?></li>
                            <li><?php echo e(__('home.compliance.uae.feature3')); ?></li>
                            <li><?php echo e(__('home.compliance.uae.feature4')); ?></li>
                        </ul>
                    </div>
                    <button class="w-full mt-6 border border-gray-300 py-3 rounded-full font-bold text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2 group">
                        <?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-xs group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-1' : '-translate-x-1'); ?> transition-transform"></i>
                    </button>
                </div>

                
                <div class="country-card">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d809a3e529cea2377_egypt-flag-32.webp" alt="Egypt" class="w-8 h-8 rounded-full shadow-sm object-cover">
                            <span class="font-bold text-gray-500 text-sm"><?php echo e(__('navbar.countries.egypt')); ?></span>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 mb-4 leading-snug"><?php echo e(__('home.compliance.egypt.title')); ?></h3>
                        <ul class="card-list">
                            <li><?php echo e(__('home.compliance.egypt.feature1')); ?></li>
                            <li><?php echo e(__('home.compliance.egypt.feature2')); ?></li>
                            <li><?php echo e(__('home.compliance.egypt.feature3')); ?></li>
                            <li><?php echo e(__('home.compliance.egypt.feature4')); ?></li>
                        </ul>
                    </div>
                    <button class="w-full mt-6 border border-gray-300 py-3 rounded-full font-bold text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2 group">
                        <?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-xs group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-1' : '-translate-x-1'); ?> transition-transform"></i>
                    </button>
                </div>

                
                <div class="country-card">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d1c7325da5123cca9_iraq-flag-32.webp" alt="Iraq" class="w-8 h-8 rounded-full shadow-sm object-cover">
                            <span class="font-bold text-gray-500 text-sm"><?php echo e(__('navbar.countries.iraq')); ?></span>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 mb-4 leading-snug"><?php echo e(__('home.compliance.iraq.title')); ?></h3>
                        <ul class="card-list">
                            <li><?php echo e(__('home.compliance.iraq.feature1')); ?></li>
                            <li><?php echo e(__('home.compliance.iraq.feature2')); ?></li>
                            <li><?php echo e(__('home.compliance.iraq.feature3')); ?></li>
                            <li><?php echo e(__('home.compliance.iraq.feature4')); ?></li>
                        </ul>
                    </div>
                    <button class="w-full mt-6 border border-gray-300 py-3 rounded-full font-bold text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2 group">
                        <?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-xs group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-1' : '-translate-x-1'); ?> transition-transform"></i>
                    </button>
                </div>

                
                <div class="country-card">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d75eaf45083632b30_jordan-flag-32.webp" alt="Jordan" class="w-8 h-8 rounded-full shadow-sm object-cover">
                            <span class="font-bold text-gray-500 text-sm"><?php echo e(__('navbar.countries.jordan')); ?></span>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 mb-4 leading-snug"><?php echo e(__('home.compliance.jordan.title')); ?></h3>
                        <ul class="card-list">
                            <li><?php echo e(__('home.compliance.jordan.feature1')); ?></li>
                            <li><?php echo e(__('home.compliance.jordan.feature2')); ?></li>
                            <li><?php echo e(__('home.compliance.jordan.feature3')); ?></li>
                            <li><?php echo e(__('home.compliance.jordan.feature4')); ?></li>
                        </ul>
                    </div>
                    <button class="w-full mt-6 border border-gray-300 py-3 rounded-full font-bold text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2 group">
                        <?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-xs group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-1' : '-translate-x-1'); ?> transition-transform"></i>
                    </button>
                </div>

                
                <div class="country-card">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d608741b4a2232cd0_kuwait-flag-32.webp" alt="Kuwait" class="w-8 h-8 rounded-full shadow-sm object-cover">
                            <span class="font-bold text-gray-500 text-sm"><?php echo e(__('navbar.countries.kuwait')); ?></span>
                        </div>
                        <h3 class="text-xl font-black text-gray-800 mb-4 leading-snug"><?php echo e(__('home.compliance.kuwait.title')); ?></h3>
                        <ul class="card-list">
                            <li><?php echo e(__('home.compliance.kuwait.feature1')); ?></li>
                            <li><?php echo e(__('home.compliance.kuwait.feature2')); ?></li>
                            <li><?php echo e(__('home.compliance.kuwait.feature3')); ?></li>
                            <li><?php echo e(__('home.compliance.kuwait.feature4')); ?></li>
                        </ul>
                    </div>
                    <button class="w-full mt-6 border border-gray-300 py-3 rounded-full font-bold text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2 group">
                        <?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-xs group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-1' : '-translate-x-1'); ?> transition-transform"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    
    <section class="features-container py-20 relative z-10">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <div class="lg:col-span-4 lg:sticky lg:top-32 h-fit">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">
                        <?php echo e(__('home.features.title')); ?> <br>
                        <span class="text-[#00838f]"><?php echo e(__('home.features.title_highlight')); ?></span>
                    </h2>
                    <p class="text-gray-500 text-lg mb-8 leading-relaxed">
                        <?php echo e(__('home.features.description')); ?>

                    </p>
                </div>

                
                <div class="lg:col-span-8 space-y-6">
                    
                    <div class="feature-card-large bg-[#155e75] rounded-[40px] p-12 text-white relative overflow-hidden shadow-xl transition-all hover:shadow-2xl">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="text-3xl font-bold"><?php echo e(__('home.features.payroll.title')); ?></h3>
                            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl">
                                🗓️
                            </div>
                        </div>
                        <p class="text-teal-100 text-lg mb-10 max-w-xl leading-relaxed">
                            <?php echo e(__('home.features.payroll.description')); ?>

                        </p>
                        <div class="flex justify-end">
                            <button onclick="openFeatureModal('payroll')" class="feature-btn bg-white/20 backdrop-blur-md border border-white/30 text-white px-6 py-3 rounded-full font-bold text-sm transition-all hover:bg-white hover:text-gray-900">
                                <?php echo e(__('home.features.explore')); ?>

                            </button>
                        </div>
                    </div>

                    
                    <div class="feature-card-large bg-[#5c6ac4] rounded-[40px] p-12 text-white relative overflow-hidden shadow-xl transition-all hover:shadow-2xl">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="text-3xl font-bold"><?php echo e(__('home.features.time.title')); ?></h3>
                            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl">
                                ⏰
                            </div>
                        </div>
                        <p class="text-indigo-100 text-lg mb-10 max-w-xl leading-relaxed">
                            <?php echo e(__('home.features.time.description')); ?>

                        </p>
                        <div class="flex justify-end">
                            <button onclick="openFeatureModal('time')" class="feature-btn bg-white/20 backdrop-blur-md border border-white/30 text-white px-6 py-3 rounded-full font-bold text-sm transition-all hover:bg-white hover:text-gray-900">
                                <?php echo e(__('home.features.explore')); ?>

                            </button>
                        </div>
                    </div>

                    
                    <div class="feature-card-large bg-[#1e3a8a] rounded-[40px] p-12 text-white relative overflow-hidden shadow-xl transition-all hover:shadow-2xl">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="text-3xl font-bold"><?php echo e(__('home.features.employee.title')); ?></h3>
                            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl">
                                👥
                            </div>
                        </div>
                        <p class="text-blue-100 text-lg mb-10 max-w-xl leading-relaxed">
                            <?php echo e(__('home.features.employee.description')); ?>

                        </p>
                        <div class="flex justify-end">
                            <button onclick="openFeatureModal('employee')" class="feature-btn bg-white/20 backdrop-blur-md border border-white/30 text-white px-6 py-3 rounded-full font-bold text-sm transition-all hover:bg-white hover:text-gray-900">
                                <?php echo e(__('home.features.explore')); ?>

                            </button>
                        </div>
                    </div>

                    
                    <div class="feature-card-large bg-[#9333ea] rounded-[40px] p-12 text-white relative overflow-hidden shadow-xl transition-all hover:shadow-2xl">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="text-3xl font-bold"><?php echo e(__('home.features.reports.title')); ?></h3>
                            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl">
                                📊
                            </div>
                        </div>
                        <p class="text-purple-100 text-lg mb-10 max-w-xl leading-relaxed">
                            <?php echo e(__('home.features.reports.description')); ?>

                        </p>
                        <div class="flex justify-end">
                            <button onclick="openFeatureModal('reports')" class="feature-btn bg-white/20 backdrop-blur-md border border-white/30 text-white px-6 py-3 rounded-full font-bold text-sm transition-all hover:bg-white hover:text-gray-900">
                                <?php echo e(__('home.features.explore')); ?>

                            </button>
                        </div>
                    </div>

                    
                    <div class="feature-card-large bg-[#DEFBFD] rounded-[40px] p-12  relative overflow-hidden shadow-xl transition-all hover:shadow-2xl">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="text-3xl font-bold text-[#155E75]"><?php echo e(__('home.features.recruitment.title')); ?></h3>
                            <div class="w-16 h-16 bg-[#155E75] rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-[#155E75] text-lg mb-10 max-w-xl leading-relaxed">
                            <?php echo e(__('home.features.recruitment.description')); ?>

                        </p>
                        <div class="flex justify-end">
                            <button onclick="openFeatureModal('recruitment')" class="feature-btn bg-[#dfe6f9] backdrop-blur-md border border-white/30 text-[#155E75] px-6 py-3 rounded-full font-bold text-sm transition-all hover:bg-white hover:text-gray-900">
                                <?php echo e(__('home.features.explore')); ?>

                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-24 relative overflow-hidden" style="background-color: #DFE6F9;">
        
        <div class="absolute inset-0 opacity-30" style="background-image: url('<?php echo e(file_exists(public_path('images/mobile_bg.png')) ? asset('images/mobile_bg.png') : asset('images/mobile_bg.svg')); ?>'); background-size: cover; background-position: center; background-repeat: no-repeat;"></div>
        
        
        <div class="absolute top-1/4 <?php echo e(app()->getLocale() == 'ar' ? 'right-0' : 'left-0'); ?> w-72 h-72 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-1/4 <?php echo e(app()->getLocale() == 'ar' ? 'left-0' : 'right-0'); ?> w-72 h-72 bg-teal-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <span class="text-[#00838f] font-bold text-sm bg-white px-4 py-1.5 rounded-full border border-teal-100 shadow-sm mb-4 inline-block">
                    تطبيق الجوال
                </span>
                <h2 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">
                    إدارة الموارد البشرية <br>
                    <span class="text-[#00838f] relative inline-block">
                        في جيبك
                        <svg class="absolute w-full h-3 -bottom-1 <?php echo e(app()->getLocale() == 'ar' ? 'right-0' : 'left-0'); ?> text-yellow-300 opacity-60" viewBox="0 0 100 10" preserveAspectRatio="none">
                            <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" />
                        </svg>
                    </span>
                </h2>
                <p class="text-gray-500 text-lg">
                    امنح موظفيك القوة لإدارة مهامهم، تسجيل حضورهم، ورفع طلباتهم من أي مكان وفي أي وقت.
                </p>
            </div>

            
            <div class="relative h-[600px] md:h-[700px] flex justify-center items-center mt-24">
                
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] border border-gray-200 rounded-full opacity-50 hidden md:block"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] border border-gray-100 rounded-full opacity-50 hidden md:block"></div>

                
                <div class="absolute left-1/2 <?php echo e(app()->getLocale() == 'ar' ? 'translate-x-[60%]' : '-translate-x-[160%]'); ?> top-10 md:top-20 w-64 md:w-72 transform <?php echo e(app()->getLocale() == 'ar' ? 'rotate-6' : '-rotate-6'); ?> transition duration-500 hover:-translate-y-4 hover:z-30 z-10 hidden md:block group">
                    <div class="bg-gray-900 rounded-[3rem] p-3 shadow-2xl border-4 border-gray-200 h-[580px] relative overflow-hidden">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-6 bg-gray-900 rounded-b-xl z-20"></div>
                        <img src="<?php echo e(asset('images/mobile_img1.png')); ?>" alt="Dashboard Screen" class="w-full h-full object-cover rounded-[2.5rem] brightness-95 group-hover:brightness-100 transition">
                    </div>
                    
                    <div class="absolute -top-12 <?php echo e(app()->getLocale() == 'ar' ? '-right-10' : '-left-10'); ?> w-48 text-center hidden lg:block">
                        <p class="font-['Aref_Ruqaa'] text-xl text-gray-700 transform <?php echo e(app()->getLocale() == 'ar' ? 'rotate-12' : '-rotate-12'); ?>">
                            لوحة تحكم شاملة
                        </p>
                        <svg class="w-12 h-12 text-gray-400 mx-auto transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                    </div>
                </div>

                
                <div class="absolute left-1/2 <?php echo e(app()->getLocale() == 'ar' ? '-translate-x-[160%]' : 'translate-x-[60%]'); ?> top-10 md:top-20 w-64 md:w-72 transform <?php echo e(app()->getLocale() == 'ar' ? '-rotate-6' : 'rotate-6'); ?> transition duration-500 hover:-translate-y-4 hover:z-30 z-10 hidden md:block group">
                    <div class="bg-gray-900 rounded-[3rem] p-3 shadow-2xl border-4 border-gray-200 h-[580px] relative overflow-hidden">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-6 bg-gray-900 rounded-b-xl z-20"></div>
                        <img src="<?php echo e(asset('images/mobile_img3.png')); ?>" alt="OCR Screen" class="w-full h-full object-cover rounded-[2.5rem] brightness-95 group-hover:brightness-100 transition">
                    </div>
                    
                    <div class="absolute -bottom-10 <?php echo e(app()->getLocale() == 'ar' ? '-left-10' : '-right-10'); ?> w-48 text-center hidden lg:block">
                        <svg class="w-12 h-12 text-gray-400 mx-auto transform -rotate-90 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                        <p class="font-['Aref_Ruqaa'] text-xl text-gray-700 transform <?php echo e(app()->getLocale() == 'ar' ? '-rotate-6' : 'rotate-6'); ?>">
                            مسح المستندات ذكياً
                        </p>
                    </div>
                </div>

                
                <div class="relative z-40 w-72 md:w-80 transform transition duration-500 hover:scale-105 hover:z-50">
                    <div class="bg-gray-900 rounded-[3.5rem] p-3 shadow-2xl border-[6px] border-gray-300 h-[650px] relative overflow-hidden ring-4 ring-gray-100/50">
                        
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-40 h-7 bg-gray-900 rounded-b-2xl z-20 flex justify-center items-center gap-2">
                            <div class="w-16 h-1.5 bg-gray-800 rounded-full"></div>
                            <div class="w-1.5 h-1.5 bg-blue-900 rounded-full"></div>
                        </div>
                        
                        <img src="<?php echo e(asset('images/mobile_img2.png')); ?>" alt="Attendance Screen" class="w-full h-full object-cover rounded-[3rem]">
                        
                        
                        <div class="absolute top-24 <?php echo e(app()->getLocale() == 'ar' ? '-left-16' : '-right-16'); ?> bg-yellow-400 text-yellow-900 font-black text-sm p-4 rounded-full shadow-lg transform <?php echo e(app()->getLocale() == 'ar' ? '-rotate-12' : 'rotate-12'); ?> hidden md:flex flex-col items-center justify-center w-24 h-24 border-4 border-white z-30 font-['Aref_Ruqaa'] leading-none text-center">
                            <span>سهل</span>
                            <span class="text-lg">وسريع</span>
                        </div>
                    </div>
                    
                    
                    <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-64 text-center hidden lg:block z-50">
                        <p class="font-['Aref_Ruqaa'] text-2xl text-[#00838f] mb-2">تسجيل الحضور</p>
                        <p class="text-xs text-gray-500 mb-2">بضغطة زر واحدة مع تحديد الموقع الجغرافي</p>
                        <svg class="w-16 h-16 text-gray-300 mx-auto transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                    </div>
                </div>
            </div>

            
            <div class="flex justify-center gap-4 mt-12">
                <button class="bg-gray-900 text-white px-6 py-3 rounded-xl flex items-center gap-3 hover:bg-gray-800 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fa-brands fa-apple text-3xl"></i>
                    <div class="text-left">
                        <p class="text-[10px] uppercase tracking-wider text-gray-400">Download on the</p>
                        <p class="font-bold text-sm leading-none">App Store</p>
                    </div>
                </button>
                <button class="bg-white text-gray-900 border border-gray-200 px-6 py-3 rounded-xl flex items-center gap-3 hover:bg-gray-50 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fa-brands fa-google-play text-2xl text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-green-500"></i>
                    <div class="text-left">
                        <p class="text-[10px] uppercase tracking-wider text-gray-500">GET IT ON</p>
                        <p class="font-bold text-sm leading-none">Google Play</p>
                    </div>
                </button>
            </div>
        </div>
    </section>

    
    <section class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4">
            
            <div class="text-center mb-16 max-w-4xl mx-auto">
                <h2 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">
                    خدمات دعم ما بعد البيع احترافية
                    <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-teal-600">
                        وبمعايير عالمية
                    </span>
                </h2>
                <p class="text-gray-500 text-lg leading-relaxed font-medium">
                    مع ZenHR، ستحصل على دعم مستمر يرافقك في كل مرحلة. نوفر لك تهيئة عملية للنظام، وتدريب مخصص، واستجابات سريعة لكل طلب، لتمكن فريقك من التركيز على ما يهم فعلاً.
                </p>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="group relative h-[450px] rounded-[3rem] overflow-hidden shadow-lg cursor-pointer transform transition duration-500 hover:-translate-y-2">
                    
                    <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=800&q=80" 
                         alt="CSAT" 
                         class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-110 filter brightness-50 group-hover:brightness-75">
                    
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                    
                    
                    <div class="absolute bottom-0 left-0 w-full p-10 text-center text-white">
                        
                        <div class="mb-4 flex justify-center">
                            <i class="fa-solid fa-gauge-high text-5xl text-teal-400"></i>
                        </div>
                        
                        
                        <h3 class="text-6xl font-black mb-2 font-[Inter] tracking-tighter">95%</h3>
                        
                        
                        <p class="text-xl font-bold opacity-90">نسبة CSAT</p>
                    </div>
                </div>

                
                <div class="group relative h-[450px] rounded-[3rem] overflow-hidden shadow-lg cursor-pointer transform transition duration-500 hover:-translate-y-2">
                    
                    <img src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=800&q=80" 
                         alt="Support Agent" 
                         class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-110 filter brightness-50 group-hover:brightness-75">
                    
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                    
                    
                    <div class="absolute bottom-0 left-0 w-full p-10 text-center text-white">
                        
                        <div class="mb-4 flex justify-center">
                            <i class="fa-solid fa-headset text-5xl text-teal-400"></i>
                        </div>
                        
                        
                        <h3 class="text-6xl font-black mb-2 font-[Almarai]">3 دقائق</h3>
                        
                        
                        <p class="text-xl font-bold opacity-90">متوسط وقت الاستجابة</p>
                    </div>
                </div>

                
                <div class="group relative h-[450px] rounded-[3rem] overflow-hidden shadow-lg cursor-pointer transform transition duration-500 hover:-translate-y-2">
                    
                    <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80" 
                         alt="24/7 Support" 
                         class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-110 filter brightness-50 group-hover:brightness-75">
                    
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                    
                    
                    <div class="absolute bottom-0 left-0 w-full p-10 text-center text-white">
                        
                        <div class="mb-4 flex justify-center">
                            <i class="fa-solid fa-comments text-5xl text-teal-400"></i>
                        </div>
                        
                        
                        <h3 class="text-6xl font-black mb-2 font-[Inter]">7/24</h3>
                        
                        
                        <p class="text-xl font-bold opacity-90">دعم ما بعد البيع</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <div id="featureModal" class="fixed top-0 left-0 w-full h-full bg-black/60 z-50 backdrop-blur-sm items-center justify-center p-5 hidden">
        <div class="detailed-feature-card text-[#155E75] rounded-[30px] w-full max-w-[1100px] max-h-[90vh] overflow-y-auto relative shadow-2xl p-8 md:p-12">
            
            <button onclick="closeFeatureModal()" class="absolute top-6 <?php echo e(app()->getLocale() == 'ar' ? 'left-6' : 'right-6'); ?> w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            
            <div id="modalContent"></div>
        </div>
    </div>

    <script>
        // Horizontal scroll for compliance cards
        const scrollContainer = document.querySelector('.cards-scroll-container');
        const scrollLeft = document.querySelector('.scroll-left');
        const scrollRight = document.querySelector('.scroll-right');
        const isRTL = document.documentElement.dir === 'rtl';

        if (scrollLeft && scrollRight && scrollContainer) {
            scrollLeft.addEventListener('click', () => {
                scrollContainer.scrollBy({
                    left: isRTL ? 350 : -350,
                    behavior: 'smooth'
                });
            });

            scrollRight.addEventListener('click', () => {
                scrollContainer.scrollBy({
                    left: isRTL ? -350 : 350,
                    behavior: 'smooth'
                });
            });
        }

        // Feature Modal Functions
        const featureData = {
            payroll: {
                icon: 'fa-money-check-dollar',
                title: '<?php echo e(__("home.features.payroll.title")); ?>',
                description: '<?php echo e(__("home.features.payroll.modal_description")); ?>',
                color: '#155e75', // Teal color
                subFeatures: [{
                        title: '<?php echo e(__("home.features.payroll.sub1_title")); ?>',
                        description: '<?php echo e(__("home.features.payroll.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.payroll.sub2_title")); ?>',
                        description: '<?php echo e(__("home.features.payroll.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.payroll.sub3_title")); ?>',
                        description: '<?php echo e(__("home.features.payroll.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.payroll.sub4_title")); ?>',
                        description: '<?php echo e(__("home.features.payroll.sub4_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.payroll.sub5_title")); ?>',
                        description: '<?php echo e(__("home.features.payroll.sub5_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.payroll.sub6_title")); ?>',
                        description: '<?php echo e(__("home.features.payroll.sub6_desc")); ?>'
                    }
                ]
            },
            time: {
                icon: 'fa-clock',
                title: '<?php echo e(__("home.features.time.title")); ?>',
                description: '<?php echo e(__("home.features.time.modal_description")); ?>',
                color: '#5c6ac4', // Indigo color
                subFeatures: [{
                        title: '<?php echo e(__("home.features.time.sub1_title")); ?>',
                        description: '<?php echo e(__("home.features.time.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.time.sub2_title")); ?>',
                        description: '<?php echo e(__("home.features.time.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.time.sub3_title")); ?>',
                        description: '<?php echo e(__("home.features.time.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.time.sub4_title")); ?>',
                        description: '<?php echo e(__("home.features.time.sub4_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.time.sub5_title")); ?>',
                        description: '<?php echo e(__("home.features.time.sub5_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.time.sub6_title")); ?>',
                        description: '<?php echo e(__("home.features.time.sub6_desc")); ?>'
                    }
                ]
            },
            employee: {
                icon: 'fa-users',
                title: '<?php echo e(__("home.features.employee.title")); ?>',
                description: '<?php echo e(__("home.features.employee.modal_description")); ?>',
                color: '#1e3a8a', // Dark blue color
                subFeatures: [{
                        title: '<?php echo e(__("home.features.employee.sub1_title")); ?>',
                        description: '<?php echo e(__("home.features.employee.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.employee.sub2_title")); ?>',
                        description: '<?php echo e(__("home.features.employee.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.employee.sub3_title")); ?>',
                        description: '<?php echo e(__("home.features.employee.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.employee.sub4_title")); ?>',
                        description: '<?php echo e(__("home.features.employee.sub4_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.employee.sub5_title")); ?>',
                        description: '<?php echo e(__("home.features.employee.sub5_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.employee.sub6_title")); ?>',
                        description: '<?php echo e(__("home.features.employee.sub6_desc")); ?>'
                    }
                ]
            },
            reports: {
                icon: 'fa-chart-line',
                title: '<?php echo e(__("home.features.reports.title")); ?>',
                description: '<?php echo e(__("home.features.reports.modal_description")); ?>',
                color: '#9333ea', // Purple color
                subFeatures: [{
                        title: '<?php echo e(__("home.features.reports.sub1_title")); ?>',
                        description: '<?php echo e(__("home.features.reports.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.reports.sub2_title")); ?>',
                        description: '<?php echo e(__("home.features.reports.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.reports.sub3_title")); ?>',
                        description: '<?php echo e(__("home.features.reports.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.reports.sub4_title")); ?>',
                        description: '<?php echo e(__("home.features.reports.sub4_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.reports.sub5_title")); ?>',
                        description: '<?php echo e(__("home.features.reports.sub5_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.reports.sub6_title")); ?>',
                        description: '<?php echo e(__("home.features.reports.sub6_desc")); ?>'
                    }
                ]
            },
            recruitment: {
                icon: 'fa-user-plus',
                title: '<?php echo e(__("home.features.recruitment.title")); ?>',
                description: '<?php echo e(__("home.features.recruitment.modal_description")); ?>',
                color: '#DEFBFD', // Teal color
                subFeatures: [{
                        title: '<?php echo e(__("home.features.recruitment.sub1_title")); ?>',
                        description: '<?php echo e(__("home.features.recruitment.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.recruitment.sub2_title")); ?>',
                        description: '<?php echo e(__("home.features.recruitment.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.recruitment.sub3_title")); ?>',
                        description: '<?php echo e(__("home.features.recruitment.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.recruitment.sub4_title")); ?>',
                        description: '<?php echo e(__("home.features.recruitment.sub4_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.recruitment.sub5_title")); ?>',
                        description: '<?php echo e(__("home.features.recruitment.sub5_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.features.recruitment.sub6_title")); ?>',
                        description: '<?php echo e(__("home.features.recruitment.sub6_desc")); ?>'
                    }
                ]
            }
        };

        function openFeatureModal(featureType) {
            const modal = document.getElementById('featureModal');
            const modalContent = document.getElementById('modalContent');
            const modalCard = modal.querySelector('.detailed-feature-card');
            const feature = featureData[featureType];

            if (!feature) return;

            // Change modal background color based on feature
            modalCard.style.backgroundColor = feature.color;

            // Special styling for recruitment (light background)
            const isLightBg = featureType === 'recruitment';
            const textColor = isLightBg ? '#155E75' : 'white';
            const iconBgColor = isLightBg ? '#155E75' : 'white/10';
            const iconColor = isLightBg ? 'white' : 'teal-200';
            const descColor = isLightBg ? '#155E75' : 'teal-100';
            const cardBorder = isLightBg ? '#155E75/20' : 'white/15';
            const cardBg = isLightBg ? '#155E75/5' : 'white/5';
            const cardHoverBg = isLightBg ? '#155E75/10' : 'white/10';
            const cardHoverBorder = isLightBg ? '#155E75/40' : 'white/30';
            const linkColor = isLightBg ? '#155E75' : 'teal-300';

            // Build modal content
            let subFeaturesHTML = '';
            feature.subFeatures.forEach(sub => {
                subFeaturesHTML += `
                    <div class="sub-feature-card rounded-2xl p-6 transition-all hover:-translate-y-1 cursor-pointer" style="border: 1px solid ${cardBorder}; background-color: ${cardBg};" onmouseover="this.style.backgroundColor='${cardHoverBg}'; this.style.borderColor='${cardHoverBorder}';" onmouseout="this.style.backgroundColor='${cardBg}'; this.style.borderColor='${cardBorder}';">
                        <h4 class="text-xl font-bold mb-3 transition" style="color: ${textColor};">${sub.title}</h4>
                        <p class="text-sm mb-6 leading-relaxed" style="color: ${descColor};">${sub.description}</p>
                        <div class="flex items-center gap-2 text-xs font-bold" style="color: ${linkColor};">
                            <span><?php echo e(__("home.features.read_more")); ?></span>
                            <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>"></i>
                        </div>
                    </div>
                `;
            });

            modalContent.innerHTML = `
                <div class="flex flex-col md:flex-row gap-6 mb-12 mt-4">
                    <div class="w-20 h-20 rounded-2xl flex items-center justify-center shrink-0" style="background-color: ${isLightBg ? '#155E75' : 'rgba(255,255,255,0.1)'}; border: 1px solid ${isLightBg ? '#155E75' : 'rgba(255,255,255,0.2)'};">
                        <i class="fa-solid ${feature.icon} text-4xl" style="color: ${isLightBg ? 'white' : '#5eead4'};"></i>
                    </div>
                    <div class="max-w-2xl">
                        <h2 class="text-3xl font-bold mb-4" style="color: ${textColor};">${feature.title}</h2>
                        <p class="text-lg leading-relaxed" style="color: ${descColor};">${feature.description}</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    ${subFeaturesHTML}
                </div>
            `;

            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeFeatureModal() {
            const modal = document.getElementById('featureModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close on clicking outside
        document.getElementById('featureModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeFeatureModal();
            }
        });
    </script>
    </div>
    

</body>

</html><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/welcome.blade.php ENDPATH**/ ?>