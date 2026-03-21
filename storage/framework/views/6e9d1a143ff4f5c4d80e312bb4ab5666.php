<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('images/logo.svg'))): ?>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('images/apple-touch-icon.png'))): ?>
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/apple-touch-icon.png')); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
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

    <!-- Vite Assets -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <!-- Google Fonts - Almarai, Aref Ruqaa & Reenie Beanie -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Aref+Ruqaa:wght@400;700&family=Reenie+Beanie&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: "Almarai", sans-serif;
            background-color: #f8fafc;
            overflow-x: hidden;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #00838f;
        }

        /* Hide Scrollbar for Horizontal Scroll but keep functionality */
        .hide-scroll::-webkit-scrollbar {
            display: none;
        }

        .hide-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .gradient-text {
            background: linear-gradient(135deg, #00838f 0%, #0284c7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Bento Grid Hover Effects */
        .bento-card {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.4s ease;
        }

        .bento-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2);
        }

        .bento-icon-wrapper {
            transition: transform 0.5s ease;
        }

        .bento-card:hover .bento-icon-wrapper {
            transform: scale(1.1) rotate(5deg);
        }
    </style>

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

<body class="text-slate-800 antialiased selection:bg-primary selection:text-white">

    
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

    
    <?php echo $__env->make('components.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <header class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-white">
        
        <div class="absolute top-0 <?php echo e(app()->getLocale() == 'ar' ? 'right-0' : 'left-0'); ?> w-[500px] h-[500px] bg-teal-100/50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute top-20 <?php echo e(app()->getLocale() == 'ar' ? 'left-10' : 'right-10'); ?> w-[400px] h-[400px] bg-blue-100/50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob" style="animation-delay: 2s"></div>

        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-8 items-center">
                
                <div class="flex flex-col items-start space-y-8">
                    
                    <div class="inline-flex items-center gap-2 bg-slate-50 border border-slate-200 px-4 py-2 rounded-full shadow-sm">
                        <div class="flex <?php echo e(app()->getLocale() == 'ar' ? '-space-x-reverse' : ''); ?> -space-x-2">
                            <img src="/images/MNU-removebg-preview.png" class="w-8 h-8 rounded-full border-2 border-white object-cover" alt="User">
                            <img src="/images/Ai.jpg" class="w-8 h-8 rounded-full border-2 border-white object-cover" alt="User">
                            <img src="/images/menufia.jpg" class="w-8 h-8 rounded-full border-2 border-white object-cover" alt="User">
                        </div>
                        <span class="text-sm font-bold text-slate-600 <?php echo e(app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2'); ?>"><?php echo e(__('home.trust_badge.rating')); ?></span>
                        <div class="flex text-yellow-400 text-xs">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                    </div>

                    
                    <h1 class="text-5xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1]">
                        <?php echo e(__('home.hero.headline')); ?> <br>
                        <span class="gradient-text relative inline-block mt-2">
                            <?php echo e(__('home.hero.headline_highlight')); ?>

                            <svg class="absolute w-full h-4 -bottom-2 <?php echo e(app()->getLocale() == 'ar' ? 'right-0' : 'left-0'); ?> text-yellow-300 opacity-70 z-[-1]" viewBox="0 0 100 10" preserveAspectRatio="none">
                                <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" />
                            </svg>
                        </span>
                    </h1>

                    
                    <p class="text-lg lg:text-xl text-slate-600 max-w-lg leading-relaxed">
                        <?php echo e(__('home.hero.subheadline')); ?>

                    </p>

                    
                    <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto relative">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-2xl font-bold text-lg shadow-xl shadow-primary/20 transition-all hover:-translate-y-1 flex items-center justify-center gap-3">
                            <?php echo e(__('home.hero.cta_dashboard')); ?>

                            <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>"></i>
                        </a>
                        <a href="#features" class="bg-white border-2 border-slate-200 hover:border-slate-300 text-slate-700 px-8 py-4 rounded-2xl font-bold text-lg transition-all hover:bg-slate-50 flex items-center justify-center gap-3">
                            <i class="fa-solid fa-play text-primary"></i>
                            <?php echo e(__('home.hero.cta_features')); ?>

                        </a>
                        <?php else: ?>
                        <a href="<?php echo e(route('register')); ?>" class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-2xl font-bold text-lg shadow-xl shadow-primary/20 transition-all hover:-translate-y-1 flex items-center justify-center gap-3">
                            <?php echo e(__('home.hero.cta_demo')); ?>

                            <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>"></i>
                        </a>
                        <a href="#pricing" class="bg-white border-2 border-slate-200 hover:border-slate-300 text-slate-700 px-8 py-4 rounded-2xl font-bold text-lg transition-all hover:bg-slate-50 flex items-center justify-center gap-3">
                            <i class="fa-solid fa-play text-primary"></i>
                            <?php echo e(__('home.hero.cta_pricing')); ?>

                        </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        
                        <div class="absolute -bottom-10 <?php echo e(app()->getLocale() == 'ar' ? 'left-10' : 'right-10'); ?> hidden sm:flex items-center gap-2 text-primary opacity-80 transform <?php echo e(app()->getLocale() == 'ar' ? 'rotate-6' : '-rotate-6'); ?>">
                            <span class="font-handwriting text-xl"><?php echo e(__('home.hero.handwritten_text')); ?></span>
                            <svg class="w-8 h-8 transform <?php echo e(app()->getLocale() == 'ar' ? '' : 'rotate-180'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                            </svg>
                        </div>
                    </div>
                </div>

                
                <div class="relative w-full h-[500px] rounded-[3rem] overflow-hidden shadow-2xl shadow-primary/10 border-8 border-white animate-float">
                    <div class="absolute inset-0 bg-gradient-to-tr from-primary/80 to-blue-600/50 mix-blend-overlay z-10"></div>
                    <video class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline>
                        <source src="https://ux4x.com/clients/zenhr/assets/new-landingpage/hero/home-hero-desktop.mp4" type="video/mp4">
                    </video>
                    <div class="absolute bottom-6 <?php echo e(app()->getLocale() == 'ar' ? 'left-6' : 'right-6'); ?> z-20 glass-panel p-4 rounded-2xl flex items-center gap-4 animate-float-delayed">
                        <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center text-white text-xl shadow-lg shadow-green-500/30">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800"><?php echo e(__('home.hero.feature_support')); ?></p>
                            <p class="text-xs text-slate-500"><?php echo e(__('home.hero.feature_no_card')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    
    <div class="bg-white relative z-20">
        
        <section class="py-24 bg-slate-50 relative z-20 border-t border-slate-200/50">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                    <div>
                        <span class="text-primary font-bold text-sm tracking-widest uppercase mb-2 block"><?php echo e(__('home.compliance.subtitle')); ?></span>
                        <h2 class="text-3xl md:text-4xl font-black text-slate-900"><?php echo e(__('home.compliance.title')); ?></h2>
                    </div>
                    <div class="flex gap-3">
                        <button class="scroll-btn-right w-12 h-12 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-primary hover:text-white hover:border-primary transition-colors shadow-sm">
                            <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>"></i>
                        </button>
                        <button class="scroll-btn-left w-12 h-12 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-primary hover:text-white hover:border-primary transition-colors shadow-sm">
                            <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>"></i>
                        </button>
                    </div>
                </div>
                <div class="compliance-scroll-container flex gap-6 overflow-x-auto hide-scroll pb-8 snap-x">
                    
                    <div class="snap-start shrink-0 w-[320px] bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 relative group overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-green-500 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                        <div class="flex items-center gap-4 mb-8">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050da4bd408ef8efa17a_saudi-flag-32.webp" alt="Saudi" class="w-12 h-12 rounded-full object-cover border-2 border-slate-50 shadow-md">
                            <h3 class="text-2xl font-black text-slate-800"><?php echo e(__('navbar.countries.saudi')); ?></h3>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-green-500 mt-1"></i> <span><?php echo e(__('home.compliance.saudi.feature1')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-green-500 mt-1"></i> <span><?php echo e(__('home.compliance.saudi.feature2')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-green-500 mt-1"></i> <span><?php echo e(__('home.compliance.saudi.feature3')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-green-500 mt-1"></i> <span><?php echo e(__('home.compliance.saudi.feature4')); ?></span></li>
                        </ul>
                        <a href="<?php echo e(route('markets.show', ['page' => 'saudi'])); ?>" class="inline-flex items-center gap-2 text-primary font-bold group-hover:gap-3 transition-all"><?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-sm"></i></a>
                    </div>

                    
                    <div class="snap-start shrink-0 w-[320px] bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 relative group overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-red-500 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                        <div class="flex items-center gap-4 mb-8">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d809a3e529cea2377_egypt-flag-32.webp" alt="Egypt" class="w-12 h-12 rounded-full object-cover border-2 border-slate-50 shadow-md">
                            <h3 class="text-2xl font-black text-slate-800"><?php echo e(__('navbar.countries.egypt')); ?></h3>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-red-500 mt-1"></i> <span><?php echo e(__('home.compliance.egypt.feature1')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-red-500 mt-1"></i> <span><?php echo e(__('home.compliance.egypt.feature2')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-red-500 mt-1"></i> <span><?php echo e(__('home.compliance.egypt.feature3')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-red-500 mt-1"></i> <span><?php echo e(__('home.compliance.egypt.feature4')); ?></span></li>
                        </ul>
                        <a href="<?php echo e(route('markets.show', ['page' => 'egypt'])); ?>" class="inline-flex items-center gap-2 text-primary font-bold group-hover:gap-3 transition-all"><?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-sm"></i></a>
                    </div>

                    
                    <div class="snap-start shrink-0 w-[320px] bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 relative group overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-emerald-600 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                        <div class="flex items-center gap-4 mb-8">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050ea0f413f2695ebc39_uae-flag-32.webp" alt="UAE" class="w-12 h-12 rounded-full object-cover border-2 border-slate-50 shadow-md">
                            <h3 class="text-2xl font-black text-slate-800"><?php echo e(__('navbar.countries.uae')); ?></h3>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-emerald-600 mt-1"></i> <span><?php echo e(__('home.compliance.uae.feature1')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-emerald-600 mt-1"></i> <span><?php echo e(__('home.compliance.uae.feature2')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-emerald-600 mt-1"></i> <span><?php echo e(__('home.compliance.uae.feature3')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-emerald-600 mt-1"></i> <span><?php echo e(__('home.compliance.uae.feature4')); ?></span></li>
                        </ul>
                        <a href="<?php echo e(route('markets.show', ['page' => 'uae'])); ?>" class="inline-flex items-center gap-2 text-primary font-bold group-hover:gap-3 transition-all"><?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-sm"></i></a>
                    </div>

                    
                    <div class="snap-start shrink-0 w-[320px] bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 relative group overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-blue-600 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                        <div class="flex items-center gap-4 mb-8">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d608741b4a2232cd0_kuwait-flag-32.webp" alt="Kuwait" class="w-12 h-12 rounded-full object-cover border-2 border-slate-50 shadow-md">
                            <h3 class="text-2xl font-black text-slate-800"><?php echo e(__('navbar.countries.kuwait')); ?></h3>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-blue-600 mt-1"></i> <span><?php echo e(__('home.compliance.kuwait.feature1')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-blue-600 mt-1"></i> <span><?php echo e(__('home.compliance.kuwait.feature2')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-blue-600 mt-1"></i> <span><?php echo e(__('home.compliance.kuwait.feature3')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-blue-600 mt-1"></i> <span><?php echo e(__('home.compliance.kuwait.feature4')); ?></span></li>
                        </ul>
                        <a href="<?php echo e(route('markets.show', ['page' => 'kuwait'])); ?>" class="inline-flex items-center gap-2 text-primary font-bold group-hover:gap-3 transition-all"><?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-sm"></i></a>
                    </div>

                    
                    <div class="snap-start shrink-0 w-[320px] bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 relative group overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-red-600 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                        <div class="flex items-center gap-4 mb-8">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d1c7325da5123cca9_iraq-flag-32.webp" alt="Iraq" class="w-12 h-12 rounded-full object-cover border-2 border-slate-50 shadow-md">
                            <h3 class="text-2xl font-black text-slate-800"><?php echo e(__('navbar.countries.iraq')); ?></h3>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-red-600 mt-1"></i> <span><?php echo e(__('home.compliance.iraq.feature1')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-red-600 mt-1"></i> <span><?php echo e(__('home.compliance.iraq.feature2')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-red-600 mt-1"></i> <span><?php echo e(__('home.compliance.iraq.feature3')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-red-600 mt-1"></i> <span><?php echo e(__('home.compliance.iraq.feature4')); ?></span></li>
                        </ul>
                        <a href="<?php echo e(route('markets.show', ['page' => 'iraq'])); ?>" class="inline-flex items-center gap-2 text-primary font-bold group-hover:gap-3 transition-all"><?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-sm"></i></a>
                    </div>

                    
                    <div class="snap-start shrink-0 w-[320px] bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 relative group overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-indigo-600 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                        <div class="flex items-center gap-4 mb-8">
                            <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d75eaf45083632b30_jordan-flag-32.webp" alt="Jordan" class="w-12 h-12 rounded-full object-cover border-2 border-slate-50 shadow-md">
                            <h3 class="text-2xl font-black text-slate-800"><?php echo e(__('navbar.countries.jordan')); ?></h3>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-indigo-600 mt-1"></i> <span><?php echo e(__('home.compliance.jordan.feature1')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-indigo-600 mt-1"></i> <span><?php echo e(__('home.compliance.jordan.feature2')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-indigo-600 mt-1"></i> <span><?php echo e(__('home.compliance.jordan.feature3')); ?></span></li>
                            <li class="flex gap-3 items-start text-slate-600"><i class="fa-solid fa-circle-check text-indigo-600 mt-1"></i> <span><?php echo e(__('home.compliance.jordan.feature4')); ?></span></li>
                        </ul>
                        <a href="<?php echo e(route('markets.show', ['page' => 'jordan'])); ?>" class="inline-flex items-center gap-2 text-primary font-bold group-hover:gap-3 transition-all"><?php echo e(__('home.compliance.read_more')); ?> <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-sm"></i></a>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="py-24 bg-white relative z-10" id="features">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <span class="text-primary font-bold text-sm bg-teal-50 px-4 py-1.5 rounded-full inline-block mb-4"><?php echo e(__('home.features.subtitle')); ?></span>
                    <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-6 leading-tight"><?php echo e(__('home.features.title')); ?> <br> <span class="text-primary"><?php echo e(__('home.features.title_highlight')); ?></span></h2>
                    <p class="text-lg text-slate-600"><?php echo e(__('home.features.description')); ?></p>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 auto-rows-[280px]">
                    
                    <div class="bento-card col-span-1 md:col-span-2 lg:col-span-2 row-span-2 rounded-[2.5rem] p-10 relative overflow-hidden text-white flex flex-col justify-between group cursor-pointer" style="background-color: #0E3237;" onclick="openFeatureModal('payroll')">
                        <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-colors"></div>
                        <div>
                            <div class="bento-icon-wrapper w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-3xl mb-8 border border-white/10">
                                <i class="fa-solid fa-money-check-dollar text-teal-200"></i>
                            </div>
                            <h3 class="text-3xl font-black mb-4"><?php echo e(__('home.features.payroll.title')); ?></h3>
                            <p class="text-white/80 text-lg leading-relaxed max-w-md"><?php echo e(__('home.features.payroll.description')); ?></p>
                        </div>
                        <div class="flex justify-between items-end mt-8">
                            <span class="inline-flex items-center gap-2 text-sm font-bold bg-white/10 hover:bg-white/20 px-5 py-2.5 rounded-full backdrop-blur-md transition-colors border border-white/20"><?php echo e(__('home.features.explore')); ?> <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>"></i></span>
                        </div>
                    </div>

                    
                    <div class="bento-card col-span-1 lg:col-span-1 row-span-1 rounded-[2.5rem] p-8 relative overflow-hidden text-white flex flex-col justify-between group cursor-pointer" style="background-color: #183B3F;" onclick="openFeatureModal('time')">
                        <div>
                            <div class="bento-icon-wrapper w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-2xl mb-4">
                                <i class="fa-regular fa-clock text-teal-200"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-2"><?php echo e(__('home.features.time.title')); ?></h3>
                            <p class="text-white/80 text-sm line-clamp-2"><?php echo e(__('home.features.time.description')); ?></p>
                        </div>
                        <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> absolute bottom-8 <?php echo e(app()->getLocale() == 'ar' ? 'right-8' : 'left-8'); ?> text-white/50 group-hover:text-white group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-2' : '-translate-x-2'); ?> transition-all text-xl"></i>
                    </div>

                    
                    <div class="bento-card col-span-1 lg:col-span-1 row-span-1 rounded-[2.5rem] p-8 relative overflow-hidden text-white flex flex-col justify-between group cursor-pointer" style="background-color: #24464A;" onclick="openFeatureModal('employee')">
                        <div>
                            <div class="bento-icon-wrapper w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-2xl mb-4">
                                <i class="fa-solid fa-users text-teal-200"></i>
                            </div>
                            <h3 class="text-2xl font-bold mb-2"><?php echo e(__('home.features.employee.title')); ?></h3>
                            <p class="text-white/80 text-sm line-clamp-2"><?php echo e(__('home.features.employee.description')); ?></p>
                        </div>
                        <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> absolute bottom-8 <?php echo e(app()->getLocale() == 'ar' ? 'right-8' : 'left-8'); ?> text-white/50 group-hover:text-white group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-2' : '-translate-x-2'); ?> transition-all text-xl"></i>
                    </div>

                    
                    <div class="bento-card col-span-1 md:col-span-2 lg:col-span-2 row-span-1 rounded-[2.5rem] p-8 relative overflow-hidden flex flex-row items-center justify-between group cursor-pointer" style="background-color: #2F636A;" onclick="openFeatureModal('recruitment')">
                        <div class="max-w-[60%]">
                            <div class="bento-icon-wrapper w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center text-2xl mb-4 shadow-lg shadow-cyan-900/30">
                                <i class="fa-solid fa-user-plus text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2"><?php echo e(__('home.features.recruitment.title')); ?></h3>
                            <p class="text-white/80 text-sm"><?php echo e(__('home.features.recruitment.description')); ?></p>
                        </div>
                        <div class="w-32 h-32 bg-white rounded-full opacity-20 absolute <?php echo e(app()->getLocale() == 'ar' ? '-right-10' : '-left-10'); ?> -bottom-10 group-hover:scale-110 transition-transform"></div>
                        <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> absolute bottom-8 <?php echo e(app()->getLocale() == 'ar' ? 'right-8' : 'left-8'); ?> text-white/60 group-hover:text-white group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-2' : '-translate-x-2'); ?> transition-all text-xl relative z-10"></i>
                    </div>

                    
                    <div class="bento-card col-span-1 md:col-span-3 lg:col-span-4 row-span-1 rounded-[2.5rem] p-8 relative overflow-hidden text-white flex flex-col justify-center group cursor-pointer" style="background-color: #0E6F7B;" onclick="openFeatureModal('reports')">
                        <div class="relative z-10 flex items-center justify-between">
                            <div>
                                <div class="bento-icon-wrapper w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-2xl mb-4 backdrop-blur-md">
                                    <i class="fa-solid fa-chart-pie text-teal-200"></i>
                                </div>
                                <h3 class="text-2xl font-bold mb-1"><?php echo e(__('home.features.reports.title')); ?></h3>
                                <p class="text-white/80 text-sm"><?php echo e(__('home.features.reports.description')); ?></p>
                            </div>
                            <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-white/50 group-hover:text-white group-hover:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-2' : '-translate-x-2'); ?> transition-all text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="py-24 relative bg-[#0B1A1E] overflow-hidden text-white">
            <div class="max-w-7xl mx-auto px-4 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    
                    <div class="<?php echo e(app()->getLocale() == 'ar' ? 'text-right' : 'text-left'); ?>">
                        
                        <div class="inline-block px-4 py-1.5 rounded-full border border-white/20 bg-white/5 text-sm font-bold text-slate-300 mb-6"><?php echo e(__('home.mobile.badge')); ?></div>
                        
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black mb-6 leading-tight"><?php echo e(__('home.mobile.title')); ?><br><?php echo e(__('home.mobile.subtitle')); ?></h2>
                        
                        <p class="text-slate-400 text-lg mb-10 max-w-lg leading-relaxed"><?php echo e(__('home.mobile.description')); ?></p>
                        
                        <div class="flex flex-wrap gap-4">
                            
                            <button class="bg-white text-slate-900 px-6 py-3.5 rounded-xl flex items-center gap-3 hover:bg-slate-200 transition font-black text-sm">
                                <i class="fa-brands fa-apple text-xl"></i> <?php echo e(__('home.mobile.app_store')); ?>

                            </button>
                            
                            <button class="bg-transparent border border-slate-600 text-white px-6 py-3.5 rounded-xl flex items-center gap-3 hover:bg-white/10 transition font-black text-sm">
                                <i class="fa-brands fa-android text-xl"></i> <?php echo e(__('home.mobile.play_store')); ?>

                            </button>
                        </div>
                    </div>

                    
                    <div class="relative h-[600px] flex justify-center items-center <?php echo e(app()->getLocale() == 'ar' ? 'lg:ml-10' : 'lg:mr-10'); ?>">
                        <div class="relative w-[280px] h-[580px] md:w-[320px] md:h-[640px]">
                            
                            <div class="absolute inset-0 bg-[#1A272D] rounded-[3.5rem] border-[6px] border-[#27363C] transform <?php echo e(app()->getLocale() == 'ar' ? 'translate-x-[50px]' : '-translate-x-[50px]'); ?> translate-y-[25px] md:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-[90px]' : '-translate-x-[90px]'); ?> md:translate-y-[45px] z-0"></div>
                            
                            <div class="absolute inset-0 bg-[#152126] rounded-[3.5rem] border-[6px] border-[#27363C] transform <?php echo e(app()->getLocale() == 'ar' ? 'translate-x-[25px]' : '-translate-x-[25px]'); ?> translate-y-[12px] md:<?php echo e(app()->getLocale() == 'ar' ? 'translate-x-[45px]' : '-translate-x-[45px]'); ?> md:translate-y-[22px] z-10 shadow-[-10px_10px_20px_rgba(0,0,0,0.3)]"></div>
                            
                            <div class="absolute inset-0 z-20 bg-[#0B1A1E] rounded-[3.5rem] border-[6px] border-[#3E5259] shadow-[-20px_20px_50px_rgba(0,0,0,0.6)] overflow-hidden flex flex-col">
                                
                                <div class="flex-1 w-full h-full bg-cover bg-center bg-no-repeat" style="background-image: url('<?php echo e(asset('images/mobile_img2.png')); ?>'); background-size: cover; background-position: center;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="py-24 bg-white border-b border-slate-100">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-16 max-w-3xl mx-auto">
                    <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-6"><?php echo e(__('home.support.title')); ?> <span class="text-primary"><?php echo e(__('home.support.title_highlight')); ?></span></h2>
                    <p class="text-lg text-slate-600"><?php echo e(__('home.support.description')); ?></p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="bg-slate-50 border border-slate-100 rounded-[2rem] p-10 text-center hover:shadow-2xl hover:shadow-primary/5 hover:-translate-y-2 transition duration-300 group">
                        <div class="w-20 h-20 mx-auto bg-teal-100 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-face-smile text-3xl text-teal-600"></i>
                        </div>
                        <h3 class="text-6xl font-black gradient-text mb-4 font-sans">98%</h3>
                        <p class="text-xl font-bold text-slate-800 mb-2"><?php echo e(__('home.support.satisfaction')); ?></p>
                        <p class="text-sm text-slate-500"><?php echo e(__('home.support.satisfaction_note')); ?></p>
                    </div>

                    
                    <div class="bg-slate-50 border border-slate-100 rounded-[2rem] p-10 text-center hover:shadow-2xl hover:shadow-blue-500/5 hover:-translate-y-2 transition duration-300 group">
                        <div class="w-20 h-20 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-bolt text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-6xl font-black bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-500 mb-4 font-sans"><span class="text-4xl"><?php echo e(__('home.support.minutes')); ?></span> 3</h3>
                        <p class="text-xl font-bold text-slate-800 mb-2"><?php echo e(__('home.support.response_time')); ?></p>
                        <p class="text-sm text-slate-500"><?php echo e(__('home.support.response_note')); ?></p>
                    </div>

                    
                    <div class="bg-slate-50 border border-slate-100 rounded-[2rem] p-10 text-center hover:shadow-2xl hover:shadow-purple-500/5 hover:-translate-y-2 transition duration-300 group">
                        <div class="w-20 h-20 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-headset text-3xl text-purple-600"></i>
                        </div>
                        <h3 class="text-6xl font-black bg-clip-text text-transparent bg-gradient-to-r from-purple-600 to-pink-500 mb-4 font-sans">7/24</h3>
                        <p class="text-xl font-bold text-slate-800 mb-2"><?php echo e(__('home.support.availability')); ?></p>
                        <p class="text-sm text-slate-500"><?php echo e(__('home.support.availability_note')); ?></p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    
    <div id="featureModal" class="fixed inset-0 bg-slate-900/60 z-[100] backdrop-blur-sm flex items-center justify-center p-4 hidden opacity-0 transition-opacity duration-300">
        
        <div class="bg-white rounded-[2rem] w-full max-w-[1000px] max-h-[90vh] overflow-y-auto relative shadow-2xl transform scale-95 transition-transform duration-300" id="modalInner">
            
            <button onclick="closeFeatureModal()" class="absolute top-6 <?php echo e(app()->getLocale() == 'ar' ? 'left-6' : 'right-6'); ?> w-10 h-10 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 transition z-10">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            
            <div id="modalHeaderBg" class="pt-16 pb-12 px-8 md:px-12 text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-pattern opacity-10"></div>
                <div class="relative z-10 flex flex-col md:flex-row gap-6 items-start">
                    <div id="modalIconBox" class="w-20 h-20 rounded-[1.5rem] bg-white/20 backdrop-blur flex items-center justify-center text-4xl shrink-0 border border-white/30">
                        <i id="modalIcon" class="fa-solid fa-star"></i>
                    </div>
                    <div>
                        <h2 id="modalTitle" class="text-3xl md:text-4xl font-black mb-4">عنوان الوحدة</h2>
                        <p id="modalDesc" class="text-lg opacity-90 max-w-2xl leading-relaxed">وصف تفصيلي للوحدة يظهر هنا...</p>
                    </div>
                </div>
            </div>
            
            <div class="p-8 md:p-12 bg-slate-50">
                <h3 class="text-xl font-bold text-slate-800 mb-6 border-b border-slate-200 pb-2 inline-block"><?php echo e(__('home.modals.available_features')); ?></h3>
                <div id="modalFeaturesGrid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                </div>
            </div>
        </div>
    </div>

    
    <footer class="bg-[#0B1A1E] text-slate-300 pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 mb-16">
                
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-bold text-xl">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>
                        <span class="font-black text-2xl tracking-tight text-white">HR <span class="text-primary">Genie</span></span>
                    </div>
                    <p class="text-slate-400 leading-relaxed mb-8 max-w-sm text-sm"><?php echo e(__('home.footer.description')); ?></p>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all text-slate-400">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all text-slate-400">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all text-slate-400">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all text-slate-400">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>

                
                <div>
                    <h4 class="text-white font-bold mb-6 text-lg"><?php echo e(__('home.footer.product')); ?></h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="<?php echo e(route('solutions.show', ['page' => 'payroll'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.payroll')); ?></a></li>
                        <li><a href="<?php echo e(route('solutions.show', ['page' => 'attendance'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.attendance')); ?></a></li>
                        <li><a href="<?php echo e(route('solutions.show', ['page' => 'ats'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.ats')); ?></a></li>
                        <li><a href="<?php echo e(route('solutions.show', ['page' => 'mobile'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.mobile_app')); ?></a></li>
                        <li><a href="<?php echo e(route('solutions.show', ['page' => 'performance'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.performance')); ?></a></li>
                    </ul>
                </div>

                
                <div>
                    <h4 class="text-white font-bold mb-6 text-lg"><?php echo e(__('home.footer.resources')); ?></h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="<?php echo e(route('resources.show', ['page' => 'blog'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.blog')); ?></a></li>
                        <li><a href="<?php echo e(route('help')); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.help_center')); ?></a></li>
                        <li><a href="<?php echo e(route('resources.show', ['page' => 'regulations'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.regulations')); ?></a></li>
                        <li><a href="<?php echo e(route('resources.show', ['page' => 'guides'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.user_guide')); ?></a></li>
                    </ul>
                </div>

                
                <div>
                    <h4 class="text-white font-bold mb-6 text-lg"><?php echo e(__('home.footer.company')); ?></h4>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="<?php echo e(route('company.show', ['page' => 'about'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.about')); ?></a></li>
                        <li><a href="<?php echo e(route('company.show', ['page' => 'contact'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.contact')); ?></a></li>
                        <li><a href="<?php echo e(route('careers.index')); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.careers')); ?></a></li>
                        <li><a href="<?php echo e(route('company.show', ['page' => 'partners'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.partners')); ?></a></li>
                    </ul>
                </div>
            </div>

            
            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-slate-500 text-sm font-medium">© <?php echo e(date('Y')); ?> HR Genie. <?php echo e(__('home.footer.rights')); ?></p>
                <div class="flex gap-6 text-sm font-medium">
                    <a href="<?php echo e(route('terms')); ?>" class="text-slate-500 hover:text-white transition-colors"><?php echo e(__('home.footer.terms')); ?></a>
                    <a href="<?php echo e(route('privacy')); ?>" class="text-slate-500 hover:text-white transition-colors"><?php echo e(__('home.footer.privacy')); ?></a>
                    <a href="<?php echo e(route('security')); ?>" class="text-slate-500 hover:text-white transition-colors"><?php echo e(__('home.footer.security')); ?></a>
                </div>
            </div>
        </div>
    </footer>

    
    <script>
        // Horizontal scroll logic
        const scrollContainer = document.querySelector('.compliance-scroll-container');
        const scrollLeftBtn = document.querySelector('.scroll-btn-left');
        const scrollRightBtn = document.querySelector('.scroll-btn-right');
        const isRTL = document.documentElement.dir === 'rtl';

        if (scrollContainer && scrollLeftBtn && scrollRightBtn) {
            scrollLeftBtn.addEventListener('click', () => {
                scrollContainer.scrollBy({
                    left: isRTL ? 350 : -350,
                    behavior: 'smooth'
                });
            });
            scrollRightBtn.addEventListener('click', () => {
                scrollContainer.scrollBy({
                    left: isRTL ? -350 : 350,
                    behavior: 'smooth'
                });
            });
        }

        // Mock Data for Modal
        const featureData = {
            payroll: {
                icon: 'fa-money-check-dollar',
                title: '<?php echo e(__("home.features.payroll.title")); ?>',
                desc: '<?php echo e(__("home.features.payroll.description")); ?>',
                color: '#0E3237',
                subFeatures: [{
                        title: '<?php echo e(__("home.modals.payroll.sub1_title")); ?>',
                        desc: '<?php echo e(__("home.modals.payroll.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.payroll.sub2_title")); ?>',
                        desc: '<?php echo e(__("home.modals.payroll.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.payroll.sub3_title")); ?>',
                        desc: '<?php echo e(__("home.modals.payroll.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.payroll.sub4_title")); ?>',
                        desc: '<?php echo e(__("home.modals.payroll.sub4_desc")); ?>'
                    }
                ]
            },
            time: {
                icon: 'fa-clock',
                title: '<?php echo e(__("home.features.time.title")); ?>',
                desc: '<?php echo e(__("home.features.time.description")); ?>',
                color: '#183B3F',
                subFeatures: [{
                        title: '<?php echo e(__("home.modals.time.sub1_title")); ?>',
                        desc: '<?php echo e(__("home.modals.time.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.time.sub2_title")); ?>',
                        desc: '<?php echo e(__("home.modals.time.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.time.sub3_title")); ?>',
                        desc: '<?php echo e(__("home.modals.time.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.time.sub4_title")); ?>',
                        desc: '<?php echo e(__("home.modals.time.sub4_desc")); ?>'
                    }
                ]
            },
            employee: {
                icon: 'fa-users',
                title: '<?php echo e(__("home.features.employee.title")); ?>',
                desc: '<?php echo e(__("home.features.employee.description")); ?>',
                color: '#24464A',
                subFeatures: [{
                        title: '<?php echo e(__("home.modals.employee.sub1_title")); ?>',
                        desc: '<?php echo e(__("home.modals.employee.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.employee.sub2_title")); ?>',
                        desc: '<?php echo e(__("home.modals.employee.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.employee.sub3_title")); ?>',
                        desc: '<?php echo e(__("home.modals.employee.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.employee.sub4_title")); ?>',
                        desc: '<?php echo e(__("home.modals.employee.sub4_desc")); ?>'
                    }
                ]
            },
            recruitment: {
                icon: 'fa-user-plus',
                title: '<?php echo e(__("home.modals.recruitment.title")); ?>',
                desc: '<?php echo e(__("home.modals.recruitment.desc")); ?>',
                color: '#2F636A',
                subFeatures: [{
                        title: '<?php echo e(__("home.modals.recruitment.sub1_title")); ?>',
                        desc: '<?php echo e(__("home.modals.recruitment.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.recruitment.sub2_title")); ?>',
                        desc: '<?php echo e(__("home.modals.recruitment.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.recruitment.sub3_title")); ?>',
                        desc: '<?php echo e(__("home.modals.recruitment.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.recruitment.sub4_title")); ?>',
                        desc: '<?php echo e(__("home.modals.recruitment.sub4_desc")); ?>'
                    }
                ]
            },
            reports: {
                icon: 'fa-chart-pie',
                title: '<?php echo e(__("home.modals.reports.title")); ?>',
                desc: '<?php echo e(__("home.modals.reports.desc")); ?>',
                color: '#0E6F7B',
                subFeatures: [{
                        title: '<?php echo e(__("home.modals.reports.sub1_title")); ?>',
                        desc: '<?php echo e(__("home.modals.reports.sub1_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.reports.sub2_title")); ?>',
                        desc: '<?php echo e(__("home.modals.reports.sub2_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.reports.sub3_title")); ?>',
                        desc: '<?php echo e(__("home.modals.reports.sub3_desc")); ?>'
                    },
                    {
                        title: '<?php echo e(__("home.modals.reports.sub4_title")); ?>',
                        desc: '<?php echo e(__("home.modals.reports.sub4_desc")); ?>'
                    }
                ]
            }
        };

        function openFeatureModal(key) {
            const data = featureData[key];
            if (!data) return;

            const modal = document.getElementById('featureModal');
            const inner = document.getElementById('modalInner');
            document.getElementById('modalTitle').textContent = data.title;
            document.getElementById('modalDesc').textContent = data.desc;
            document.getElementById('modalHeaderBg').style.backgroundColor = data.color;
            document.getElementById('modalIcon').className = `fa-solid ${data.icon}`;

            const grid = document.getElementById('modalFeaturesGrid');
            grid.innerHTML = '';
            data.subFeatures.forEach(sub => {
                grid.innerHTML += `<div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center gap-3 mb-3">
                        <i class="fa-solid fa-check text-green-500"></i>
                        <h4 class="font-bold text-slate-800">${sub.title}</h4>
                    </div>
                    <p class="text-slate-600 text-sm">${sub.desc}</p>
                </div>`;
            });

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                inner.classList.remove('scale-95');
                inner.classList.add('scale-100');
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closeFeatureModal() {
            const modal = document.getElementById('featureModal');
            const inner = document.getElementById('modalInner');
            modal.classList.add('opacity-0');
            inner.classList.remove('scale-100');
            inner.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }, 300);
        }

        document.getElementById('featureModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeFeatureModal();
            }
        });
    </script>
</body>

</html>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/welcome.blade.php ENDPATH**/ ?>