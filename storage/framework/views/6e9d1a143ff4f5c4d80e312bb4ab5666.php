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

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>?v=<?php echo e(time()); ?>">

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

                    
                    <div class="feature-card-large bg-[#7c3aed] rounded-[40px] p-12 text-white relative overflow-hidden shadow-xl transition-all hover:shadow-2xl">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="text-3xl font-bold"><?php echo e(__('home.features.recruitment.title')); ?></h3>
                            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl">
                                🎯
                            </div>
                        </div>
                        <p class="text-purple-100 text-lg mb-10 max-w-xl leading-relaxed">
                            <?php echo e(__('home.features.recruitment.description')); ?>

                        </p>
                        <div class="flex justify-end">
                            <button onclick="openFeatureModal('recruitment')" class="feature-btn bg-white/20 backdrop-blur-md border border-white/30 text-white px-6 py-3 rounded-full font-bold text-sm transition-all hover:bg-white hover:text-gray-900">
                                <?php echo e(__('home.features.explore')); ?>

                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <div id="featureModal" class="fixed top-0 left-0 w-full h-full bg-black/60 z-50 backdrop-blur-sm items-center justify-center p-5 hidden">
        <div class="detailed-feature-card text-white rounded-[30px] w-full max-w-[1100px] max-h-[90vh] overflow-y-auto relative shadow-2xl p-8 md:p-12">
            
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
                color: '#7c3aed', // Violet color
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

            // Build modal content
            let subFeaturesHTML = '';
            feature.subFeatures.forEach(sub => {
                subFeaturesHTML += `
                    <div class="sub-feature-card border border-white/15 bg-white/5 rounded-2xl p-6 transition-all hover:bg-white/10 hover:border-white/30 hover:-translate-y-1 cursor-pointer">
                        <h4 class="text-xl font-bold mb-3 group-hover:text-teal-200 transition">${sub.title}</h4>
                        <p class="text-sm text-gray-300 mb-6 leading-relaxed">${sub.description}</p>
                        <div class="flex items-center gap-2 text-xs font-bold text-teal-300">
                            <span><?php echo e(__("home.features.read_more")); ?></span>
                            <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>"></i>
                        </div>
                    </div>
                `;
            });

            modalContent.innerHTML = `
                <div class="flex flex-col md:flex-row gap-6 mb-12 mt-4">
                    <div class="w-20 h-20 bg-white/10 rounded-2xl flex items-center justify-center shrink-0 border border-white/20">
                        <i class="fa-solid ${feature.icon} text-4xl text-teal-200"></i>
                    </div>
                    <div class="max-w-2xl">
                        <h2 class="text-3xl font-bold mb-4">${feature.title}</h2>
                        <p class="text-teal-100 text-lg leading-relaxed">${feature.description}</p>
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