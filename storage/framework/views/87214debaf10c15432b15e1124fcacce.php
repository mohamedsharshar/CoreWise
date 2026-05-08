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
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('images/logo2.png'))): ?>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo2.png')); ?>">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('images/logo2.png'))): ?>
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/logo2.png')); ?>">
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

        .wam-hero-shell {
            background-color: #020813;
            background-image:
                radial-gradient(circle at 15% 50%, rgba(45, 212, 191, 0.12), transparent 40%),
                radial-gradient(circle at 85% 30%, rgba(14, 165, 233, 0.15), transparent 40%),
                radial-gradient(circle at 50% 80%, rgba(14, 116, 144, 0.1), transparent 50%);
            background-size: 150% 150%;
            animation: pulseGlow 15s ease-in-out infinite alternate;
        }

        @keyframes pulseGlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .wam-hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 4rem 4rem, 4rem 4rem;
            opacity: 0.52;
            pointer-events: none;
        }

        .wam-hero-canvas-wrap {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
        }

        .wam-hero-canvas {
            width: 100%;
            height: 100%;
            display: block;
            opacity: 0.96;
            filter: drop-shadow(0 12px 38px rgba(255, 255, 255, 0.12));
        }

        @media (max-width: 768px) {
            .wam-hero-canvas {
                opacity: 0.78;
            }
        }

        .wam-grid {
            display: grid;
            grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
            gap: 3rem;
            align-items: center;
        }

        .wam-glass-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 24px 60px rgba(2, 12, 20, 0.25);
        }

        .wam-stage {
            position: relative;
            min-height: 470px;
        }

        .wam-stage::before {
            content: "";
            position: absolute;
            inset: 8% 8% 8% 18%;
            border-radius: 2.35rem;
            background: linear-gradient(145deg, rgba(236, 251, 252, 0.96), rgba(204, 241, 243, 0.82));
            box-shadow: 0 36px 96px rgba(0, 0, 0, 0.22);
        }

        .wam-stage::after {
            content: "";
            position: absolute;
            inset: 17% 14% 14% 31%;
            border: 1px solid rgba(255, 255, 255, 0.26);
            border-radius: 2rem;
            pointer-events: none;
        }

        .wam-orbit {
            position: absolute;
            border-radius: 9999px;
            filter: blur(10px);
            opacity: 0.55;
        }

        .wam-product-card {
            position: relative;
            overflow: hidden;
            max-width: 36rem;
            margin-inline: auto;
            border-radius: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.58);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.84), rgba(255, 255, 255, 0.64));
            box-shadow: 0 24px 60px rgba(8, 38, 56, 0.22);
        }

        .wam-product-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, rgba(255, 255, 255, 0.7), rgba(236, 253, 255, 0.24)),
                url('<?php echo e(asset('images/694146bcb972221e7607484c_ess-desktop-bg.webp')); ?>') center/cover no-repeat;
            opacity: 0.92;
        }

        .wam-device-hero {
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .wam-device-hero img,
        .wam-device-hero video {
            width: 100%;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 24px 50px rgba(7, 35, 49, 0.18));
            transform: scale(0.96);
        }

        @media (max-width: 1180px) {
            .wam-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .wam-stage {
                min-height: 440px;
            }

            .wam-device-hero {
                min-height: 12rem;
                max-height: 13.5rem;
            }
        }

        @media (max-width: 640px) {
            .wam-stage {
                min-height: 390px;
            }

            .wam-stage::before {
                inset: 8% 0 3%;
                border-radius: 2.2rem;
            }

            .wam-stage::after {
                display: none;
            }

            .wam-device-hero {
                min-height: 10.5rem;
                max-height: 12rem;
            }
        }

        .mobile-focus-section {
            position: relative;
            isolation: isolate;
            background:
                radial-gradient(circle at 62% 48%, rgba(31, 171, 164, 0.15), transparent 22%),
                radial-gradient(circle at 18% 72%, rgba(10, 126, 162, 0.16), transparent 34%),
                radial-gradient(circle at 82% 18%, rgba(8, 97, 128, 0.18), transparent 34%),
                #05141b;
        }

        .mobile-focus-stage {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .mobile-focus-canvas {
            width: 100%;
            height: 100%;
            display: block;
            opacity: 0.92;
        }

        .mobile-focus-section::before {
            content: "";
            position: absolute;
            inset: -8%;
            background:
                radial-gradient(circle at 64% 48%, rgba(94, 224, 208, 0.12), transparent 18%),
                radial-gradient(circle at 48% 50%, rgba(255, 255, 255, 0.05), transparent 36%);
            filter: blur(18px);
            opacity: 0.9;
            pointer-events: none;
            z-index: 1;
        }

        .mobile-focus-section::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(180deg, rgba(4, 17, 23, 0.06), rgba(4, 17, 23, 0.24)),
                radial-gradient(circle at 28% 38%, rgba(255, 255, 255, 0.04), transparent 46%),
                radial-gradient(circle at 74% 58%, rgba(255, 255, 255, 0.04), transparent 44%);
            opacity: 1;
            pointer-events: none;
            z-index: 1;
        }

        .mobile-focus-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
            gap: 4.5rem;
            align-items: center;
        }

        .mobile-focus-copy h2 {
            letter-spacing: -0.03em;
        }

        .mobile-phone-stack {
            position: relative;
            width: min(92vw, 360px);
            height: min(186vw, 700px);
            max-height: 620px;
            margin-inline: auto;
        }

        .mobile-phone-layer {
            position: absolute;
            inset: 0;
            border-radius: 3.2rem;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: linear-gradient(165deg, rgba(29, 57, 67, 0.72), rgba(8, 28, 36, 0.72));
            box-shadow: 0 26px 55px rgba(1, 9, 13, 0.34);
        }

        .mobile-phone-layer--deep {
            transform: translate(-44px, 42px);
            opacity: 0.55;
        }

        [dir="rtl"] .mobile-phone-layer--deep {
            transform: translate(44px, 42px);
        }

        .mobile-phone-layer--mid {
            transform: translate(-22px, 20px);
            opacity: 0.72;
        }

        [dir="rtl"] .mobile-phone-layer--mid {
            transform: translate(22px, 20px);
        }

        .mobile-phone-main {
            position: absolute;
            inset: 0;
            border-radius: 3.2rem;
            border: 1px solid rgba(201, 238, 245, 0.48);
            box-shadow: 0 34px 70px rgba(0, 8, 12, 0.58);
            background: linear-gradient(180deg, rgba(5, 20, 27, 0.95), rgba(8, 24, 31, 0.96));
            overflow: hidden;
            padding: 10px;
        }

        .mobile-phone-main::before {
            content: "";
            position: absolute;
            width: 38%;
            height: 8px;
            border-radius: 999px;
            top: 9px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(163, 214, 223, 0.45);
            z-index: 2;
        }

        .mobile-phone-screen {
            width: 100%;
            height: 100%;
            border-radius: 2.75rem;
            overflow: hidden;
            background-image: url('<?php echo e(asset('images/mobile_img2.png')); ?>');
            background-size: cover;
            background-position: center top;
            position: relative;
        }

        .mobile-phone-screen::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.02) 45%, rgba(0, 0, 0, 0.12));
            pointer-events: none;
        }

        @media (max-width: 1200px) {
            .mobile-focus-grid {
                gap: 3.25rem;
            }
        }

        @media (max-width: 992px) {
            .mobile-focus-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .mobile-focus-copy {
                text-align: center;
                max-width: 48rem;
                margin-inline: auto;
            }

            .mobile-focus-copy p {
                margin-inline: auto;
            }

            .mobile-focus-copy .mobile-cta-wrap {
                justify-content: center;
            }

            .mobile-phone-stack {
                max-height: 580px;
            }
        }

        @media (max-width: 640px) {
            .mobile-focus-canvas {
                opacity: 0.84;
            }

            .mobile-focus-section::before {
                opacity: 0.72;
            }

            .mobile-phone-stack {
                width: min(88vw, 300px);
                max-height: 540px;
            }

            .mobile-phone-layer--deep {
                transform: translate(-22px, 24px);
            }

            .mobile-phone-layer--mid {
                transform: translate(-12px, 12px);
            }

            [dir="rtl"] .mobile-phone-layer--deep {
                transform: translate(22px, 24px);
            }

            [dir="rtl"] .mobile-phone-layer--mid {
                transform: translate(12px, 12px);
            }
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

    
    <?php ($isArabic = app()->getLocale() == 'ar'); ?>
    <header class="relative overflow-hidden wam-hero-shell">
        <div class="wam-hero-grid"></div>
        <div class="wam-hero-canvas-wrap" aria-hidden="true">
            <canvas id="heroParticleCanvas" class="wam-hero-canvas"></canvas>
        </div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(255,255,255,0.08),transparent_34%)] opacity-80"></div>
        <div class="absolute top-24 <?php echo e($isArabic ? '-right-20' : '-left-20'); ?> h-72 w-72 rounded-full border border-white/10 bg-white/5 blur-3xl"></div>
        <div class="absolute bottom-8 <?php echo e($isArabic ? '-left-24' : '-right-24'); ?> h-80 w-80 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 pb-20 pt-20 lg:pb-24 lg:pt-24">
            <div class="wam-grid">
                <div class="flex flex-col gap-7 <?php echo e($isArabic ? 'items-end text-right' : 'items-start text-left'); ?>">
                    <div class="space-y-5">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-bold uppercase tracking-[0.28em] text-cyan-100/80">
                            <i class="fa-solid fa-sparkles text-[11px] text-cyan-300"></i>
                            <?php echo e($isArabic ? 'منصة تشغيل الموارد البشرية' : 'HR Operations Platform'); ?>

                        </span>
                        <h1 class="max-w-2xl text-5xl font-black leading-[1.02] tracking-tight text-white sm:text-6xl xl:text-7xl">
                            <?php echo e(__('home.hero.headline')); ?>

                            <span class="gradient-text relative mt-3 block">
                                <?php echo e(__('home.hero.headline_highlight')); ?>

                                <svg class="absolute <?php echo e($isArabic ? 'right-0' : 'left-0'); ?> -bottom-3 h-4 w-full max-w-[18rem] text-cyan-300/70" viewBox="0 0 100 10" preserveAspectRatio="none">
                                    <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" />
                                </svg>
                            </span>
                        </h1>
                        <p class="max-w-xl text-base leading-8 text-slate-300 lg:text-lg">
                            <?php echo e(__('home.hero.subheadline')); ?>

                        </p>
                    </div>

                    <div class="flex w-full flex-col gap-3 sm:flex-row <?php echo e($isArabic ? 'sm:justify-end' : 'sm:justify-start'); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center justify-center gap-3 rounded-2xl bg-white px-7 py-4 text-base font-black text-slate-900 transition hover:-translate-y-1 hover:bg-cyan-50">
                            <?php echo e(__('home.hero.cta_dashboard')); ?>

                            <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i>
                        </a>
                        <button type="button" onclick="openHeroVideoModal()" class="inline-flex items-center justify-center gap-3 rounded-2xl border border-white/20 bg-white/5 px-7 py-4 text-base font-black text-white transition hover:-translate-y-1 hover:border-cyan-300/40 hover:bg-white/10">
                            <i class="fa-solid fa-play text-cyan-300"></i>
                            <?php echo e(__('home.hero.cta_features')); ?>

                        </button>
                        <?php else: ?>
                        <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center justify-center gap-3 rounded-2xl bg-white px-7 py-4 text-base font-black text-slate-900 transition hover:-translate-y-1 hover:bg-cyan-50">
                            <?php echo e(__('home.hero.cta_demo')); ?>

                            <i class="fa-solid fa-arrow-<?php echo e($isArabic ? 'right' : 'left'); ?>"></i>
                        </a>
                        <a href="#pricing" class="inline-flex items-center justify-center gap-3 rounded-2xl border border-white/20 bg-white/5 px-7 py-4 text-base font-black text-white transition hover:-translate-y-1 hover:border-cyan-300/40 hover:bg-white/10">
                            <i class="fa-solid fa-play text-cyan-300"></i>
                            <?php echo e(__('home.hero.cta_pricing')); ?>

                        </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>


                </div>

                <div class="wam-stage">
                    <div class="wam-orbit <?php echo e($isArabic ? 'right-10' : 'left-10'); ?> top-12 h-40 w-40 bg-cyan-200/40"></div>
                    <div class="wam-orbit <?php echo e($isArabic ? 'left-0' : 'right-0'); ?> bottom-8 h-56 w-56 bg-amber-200/30"></div>

                    <div class="relative z-10 px-0 pt-6 sm:px-6 sm:pt-8">
                        <div class="wam-product-card p-4 sm:p-5">
                            <div class="relative z-10">
                                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#0b7d88] shadow-lg shadow-[#0b7d88]/20">
                                            <img src="<?php echo e(asset('images/logo2.png')); ?>" alt="HR Genie" class="h-7 w-7 rounded-full object-contain">
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#0b7d88]/70"><?php echo e($isArabic ? 'لوحة المنتج' : 'Product canvas'); ?></p>
                                            <p class="text-base font-black text-slate-900">HR Genie</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700"><?php echo e($isArabic ? 'تشغيل مباشر' : 'Live now'); ?></span>
                                </div>

                                <div class="grid items-start gap-6 grid-cols-1">
                                    <div class="wam-device-hero rounded-[1.75rem] bg-[linear-gradient(180deg,#082b3a,#062230)] p-3 shadow-[0_24px_60px_rgba(8,35,49,0.18)]">
                                        <video autoplay loop muted playsinline class="rounded-[1.5rem]">
                                            <source src="<?php echo e(asset('home_page_card_video.mp4')); ?>" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>

                                    <div class="space-y-3 rounded-[1.75rem] border border-white/70 bg-white/90 p-3 shadow-[0_20px_50px_rgba(15,23,42,0.1)]">
                                        <div>
                                            <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#0b7d88]/60"><?php echo e($isArabic ? 'مركز التشغيل' : 'Execution hub'); ?></p>
                                            <h3 class="mt-1 text-[1.5rem] font-black leading-tight text-slate-900">
                                                <?php echo e($isArabic ? 'شغّل الرواتب والحضور من شاشة واحدة واضحة' : 'Run payroll and attendance from one clear workspace'); ?>

                                            </h3>
                                            <p class="mt-1 text-sm leading-6 text-slate-600">
                                                <?php echo e($isArabic ? 'واجهة بسيطة تعطيك أهم العمليات اليومية بدون ازدحام أو تفاصيل مشتتة.' : 'A simple workspace that keeps the most important daily actions clear and visible.'); ?>

                                            </p>
                                        </div>

                                        <div class="grid grid-cols-3 gap-2">
                                            <div class="rounded-[1.1rem] bg-[#ecf8f9] p-2 text-center">
                                                <p class="text-xs font-bold text-[#0b7d88]/70"><?php echo e($isArabic ? 'العمليات' : 'Ops'); ?></p>
                                                <p class="mt-1 text-[1.4rem] font-black text-slate-900">94%</p>
                                            </div>
                                            <div class="rounded-[1.1rem] bg-slate-100 p-2 text-center">
                                                <p class="text-xs font-bold text-slate-500"><?php echo e($isArabic ? 'المهام' : 'Tasks'); ?></p>
                                                <p class="mt-1 text-[1.4rem] font-black text-slate-900">18</p>
                                            </div>
                                            <div class="rounded-[1.1rem] bg-sky-50 p-2 text-center">
                                                <p class="text-xs font-bold text-sky-700/70"><?php echo e($isArabic ? 'الاستجابة' : 'Response'); ?></p>
                                                <p class="mt-1 text-[1.4rem] font-black text-slate-900">3m</p>
                                            </div>
                                        </div>

                                        <div class="grid gap-2 sm:grid-cols-2">
                                            <div class="flex items-start gap-2.5 rounded-[1.1rem] border border-slate-200/70 bg-white/75 p-2.5">
                                                <div class="mt-0.5 flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-2xl bg-[#ecf8f9] text-[#0b7d88]">
                                                    <i class="fa-solid fa-money-check-dollar"></i>
                                                </div>
                                                <div>
                                                    <p class="text-[13px] font-black text-slate-900"><?php echo e(__('home.features.payroll.title')); ?></p>
                                                    <p class="text-xs leading-5 text-slate-500"><?php echo e($isArabic ? 'رواتب وبدلات وخصومات في مسار واحد.' : 'Payroll and deductions in one flow.'); ?></p>
                                                </div>
                                            </div>

                                            <div class="flex items-start gap-2.5 rounded-[1.1rem] border border-slate-200/70 bg-white/75 p-2.5">
                                                <div class="mt-0.5 flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-700">
                                                    <i class="fa-solid fa-user-check"></i>
                                                </div>
                                                <div>
                                                    <p class="text-[13px] font-black text-slate-900"><?php echo e(__('home.features.time.title')); ?></p>
                                                    <p class="text-xs leading-5 text-slate-500"><?php echo e($isArabic ? 'متابعة الحضور والانصراف وساعات العمل بوضوح.' : 'Track attendance and work hours clearly.'); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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

        
        <section class="mobile-focus-section py-24 overflow-hidden text-white">
            <div class="mobile-focus-stage" aria-hidden="true">
                <canvas id="mobileFocusCanvas" class="mobile-focus-canvas"></canvas>
            </div>
            <div class="max-w-7xl mx-auto px-4 relative">
                <div class="mobile-focus-grid">
                    
                    <div class="relative <?php echo e(app()->getLocale() == 'ar' ? 'lg:ml-8' : 'lg:mr-8'); ?>">
                        <div class="mobile-phone-stack">
                            <div class="mobile-phone-layer mobile-phone-layer--deep"></div>
                            <div class="mobile-phone-layer mobile-phone-layer--mid"></div>
                            <div class="mobile-phone-main">
                                <div class="mobile-phone-screen"></div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="mobile-focus-copy <?php echo e(app()->getLocale() == 'ar' ? 'text-right' : 'text-left'); ?>">
                        <div class="inline-flex items-center px-5 py-2 rounded-full border border-white/20 bg-white/5 text-sm font-bold text-slate-300 mb-7">
                            <?php echo e(__('home.mobile.badge')); ?>

                        </div>
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black mb-6 leading-[1.05]">
                            <?php echo e(__('home.mobile.title')); ?>

                            <span class="block text-cyan-100/90"><?php echo e(__('home.mobile.subtitle')); ?></span>
                        </h2>
                        <p class="text-slate-300/90 text-lg mb-10 max-w-xl leading-relaxed">
                            <?php echo e(__('home.mobile.description')); ?>

                        </p>
                        <div class="mobile-cta-wrap flex flex-wrap gap-4">
                            <button class="bg-white text-slate-900 px-6 py-3.5 rounded-xl flex items-center gap-3 hover:bg-slate-200 transition font-black text-sm shadow-lg shadow-cyan-950/20">
                                <i class="fa-brands fa-apple text-xl"></i> <?php echo e(__('home.mobile.app_store')); ?>

                            </button>
                            <button class="bg-transparent border border-slate-500/70 text-white px-6 py-3.5 rounded-xl flex items-center gap-3 hover:bg-white/10 transition font-black text-sm">
                                <i class="fa-brands fa-android text-xl"></i> <?php echo e(__('home.mobile.play_store')); ?>

                            </button>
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

    
    <div id="heroVideoModal" class="fixed inset-0 z-[110] hidden items-center justify-center bg-slate-950/85 p-4 opacity-0 backdrop-blur-sm transition-opacity duration-300">
        <div id="heroVideoModalInner" class="relative w-full max-w-6xl scale-95 transform overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950 shadow-2xl transition-transform duration-300">
            <button type="button" onclick="closeHeroVideoModal()" class="absolute top-5 <?php echo e(app()->getLocale() == 'ar' ? 'left-5' : 'right-5'); ?> z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <div class="border-b border-white/10 px-6 py-5 text-white">
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-200/70"><?php echo e(app()->getLocale() == 'ar' ? 'عرض سريع' : 'Quick Preview'); ?></p>
                <h2 class="mt-2 text-2xl font-black"><?php echo e(app()->getLocale() == 'ar' ? 'فيديو تعريفي كامل للمنصة' : 'Full platform overview video'); ?></h2>
            </div>
            <div class="bg-black">
                <video id="heroVideoModalPlayer" class="aspect-video w-full bg-black" controls playsinline preload="metadata">
                    <source src="<?php echo e(asset('HR_Vedio.mp4')); ?>" type="video/mp4">
                </video>
            </div>
        </div>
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

    <?php if (isset($component)) { $__componentOriginal2702f386a0a6c0cb365c22db0bdb7e06 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2702f386a0a6c0cb365c22db0bdb7e06 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.public-footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('public-footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2702f386a0a6c0cb365c22db0bdb7e06)): ?>
<?php $attributes = $__attributesOriginal2702f386a0a6c0cb365c22db0bdb7e06; ?>
<?php unset($__attributesOriginal2702f386a0a6c0cb365c22db0bdb7e06); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2702f386a0a6c0cb365c22db0bdb7e06)): ?>
<?php $component = $__componentOriginal2702f386a0a6c0cb365c22db0bdb7e06; ?>
<?php unset($__componentOriginal2702f386a0a6c0cb365c22db0bdb7e06); ?>
<?php endif; ?>

    
    <script>
        // Hero particle field inspired by the reference interaction.
        (function initHeroParticleField() {
            const heroCanvas = document.getElementById('heroParticleCanvas');
            const heroShell = document.querySelector('.wam-hero-shell');
            if (!heroCanvas || !heroShell) return;

            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reducedMotion) return;

            const ctx = heroCanvas.getContext('2d');
            if (!ctx) return;

            const TWO_PI = Math.PI * 2;
            let points = [];
            let rafId = null;
            let phase = 0;
            let width = 0;
            let height = 0;
            let dpr = 1;
            let pointerX = 0;
            let pointerY = 0;
            let displayPointerX = 0;
            let displayPointerY = 0;
            let targetRotX = 0;
            let targetRotY = 0;
            let rotX = 0;
            let rotY = 0;
            let pointerActive = false;
            let lastInteractionAt = 0;
            let autoFloatX = 0;
            let autoFloatY = 0;
            let autoVelocityX = 0;
            let autoVelocityY = 0;
            let lastFrameAt = 0;
            const autoSeedA = Math.random() * TWO_PI;
            const autoSeedB = Math.random() * TWO_PI;
            const autoSeedC = Math.random() * TWO_PI;
            const autoSeedD = Math.random() * TWO_PI;
            const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

            const buildPoints = () => {
                const densityStep = width <= 768 ? 17 : 15;
                const cols = Math.max(64, Math.ceil((width * 1.2) / densityStep));
                const rows = Math.max(48, Math.ceil((height * 1.45) / densityStep));
                const generated = [];

                for (let i = 0; i < cols; i += 1) {
                    for (let j = 0; j < rows; j += 1) {
                        generated.push({
                            xNorm: i / Math.max(cols - 1, 1),
                            yNorm: j / Math.max(rows - 1, 1),
                            noise: Math.random() * 0.5
                        });
                    }
                }

                points = generated;
            };

            const resize = () => {
                width = heroShell.clientWidth;
                height = heroShell.clientHeight;
                dpr = Math.min(window.devicePixelRatio || 1, 1.75);
                heroCanvas.width = Math.max(1, Math.floor(width * dpr));
                heroCanvas.height = Math.max(1, Math.floor(height * dpr));
                heroCanvas.style.width = `${width}px`;
                heroCanvas.style.height = `${height}px`;
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                buildPoints();

                if (!pointerX && !pointerY) {
                    pointerX = width * 0.5;
                    pointerY = height * 0.5;
                }

                if (!displayPointerX && !displayPointerY) {
                    displayPointerX = pointerX;
                    displayPointerY = pointerY;
                }

                const paddingX = Math.min(width * 0.18, 170);
                const paddingY = Math.min(height * 0.2, 145);
                autoFloatX = clamp(autoFloatX || displayPointerX || (width * 0.5), paddingX, width - paddingX);
                autoFloatY = clamp(autoFloatY || displayPointerY || (height * 0.5), paddingY, height - paddingY);
            };

            const rotateX = (x, y, z, angle) => {
                const c = Math.cos(angle);
                const s = Math.sin(angle);
                return {
                    x,
                    y: y * c - z * s,
                    z: y * s + z * c
                };
            };

            const rotateY = (x, y, z, angle) => {
                const c = Math.cos(angle);
                const s = Math.sin(angle);
                return {
                    x: x * c + z * s,
                    y,
                    z: -x * s + z * c
                };
            };

            const onPointerMove = (event) => {
                const rect = heroShell.getBoundingClientRect();
                pointerX = event.clientX - rect.left;
                pointerY = event.clientY - rect.top;
                pointerActive = true;
                lastInteractionAt = performance.now();
            };

            const onPointerLeave = () => {
                pointerActive = false;
            };

            const render = () => {
                if (document.visibilityState === 'hidden') {
                    rafId = requestAnimationFrame(render);
                    return;
                }

                phase += 0.007;
                const now = performance.now();
                const frameDelta = lastFrameAt ? Math.min(2.2, (now - lastFrameAt) / 16.6667) : 1;
                lastFrameAt = now;
                const interactivePointer = pointerActive && ((now - lastInteractionAt) < 1100);
                const autoTime = now * 0.00018;
                const paddingX = Math.min(width * 0.18, 170);
                const paddingY = Math.min(height * 0.2, 145);

                if (interactivePointer) {
                    autoFloatX = clamp(displayPointerX || pointerX, paddingX, width - paddingX);
                    autoFloatY = clamp(displayPointerY || pointerY, paddingY, height - paddingY);
                    autoVelocityX = (autoVelocityX * 0.78) + ((pointerX - displayPointerX) * 0.014);
                    autoVelocityY = (autoVelocityY * 0.78) + ((pointerY - displayPointerY) * 0.014);
                } else {
                    const fieldX = (
                        Math.sin((autoFloatY / Math.max(height, 1)) * 5.6 + (autoTime * 1.38) + autoSeedA) +
                        Math.cos((autoFloatX / Math.max(width, 1)) * 4.1 - (autoTime * 0.94) + autoSeedC)
                    ) * 0.14;
                    const fieldY = (
                        Math.cos((autoFloatX / Math.max(width, 1)) * 5.0 + (autoTime * 1.18) + autoSeedB) +
                        Math.sin((autoFloatY / Math.max(height, 1)) * 3.6 - (autoTime * 0.86) + autoSeedD)
                    ) * 0.125;
                    const edgeForceX = autoFloatX < paddingX
                        ? (paddingX - autoFloatX) * 0.018
                        : (autoFloatX > (width - paddingX) ? -((autoFloatX - (width - paddingX)) * 0.018) : 0);
                    const edgeForceY = autoFloatY < paddingY
                        ? (paddingY - autoFloatY) * 0.018
                        : (autoFloatY > (height - paddingY) ? -((autoFloatY - (height - paddingY)) * 0.018) : 0);

                    autoVelocityX += (fieldX + edgeForceX) * frameDelta;
                    autoVelocityY += (fieldY + edgeForceY) * frameDelta;
                    autoVelocityX *= 0.944;
                    autoVelocityY *= 0.944;
                    autoFloatX = clamp(autoFloatX + (autoVelocityX * frameDelta), paddingX, width - paddingX);
                    autoFloatY = clamp(autoFloatY + (autoVelocityY * frameDelta), paddingY, height - paddingY);
                }

                const autoPointerX = autoFloatX;
                const autoPointerY = autoFloatY;
                const targetPointerX = interactivePointer ? pointerX : autoPointerX;
                const targetPointerY = interactivePointer ? pointerY : autoPointerY;
                displayPointerX += (targetPointerX - displayPointerX) * (interactivePointer ? 0.2 : 0.034);
                displayPointerY += (targetPointerY - displayPointerY) * (interactivePointer ? 0.2 : 0.034);
                const effectivePointerX = displayPointerX;
                const effectivePointerY = displayPointerY;

                targetRotY = ((effectivePointerX / Math.max(width, 1)) - 0.5) * 0.42;
                targetRotX = ((effectivePointerY / Math.max(height, 1)) - 0.5) * 0.26;
                rotY += (targetRotY - rotY) * 0.045;
                rotX += (targetRotX - rotX) * 0.045;

                const gridMinX = width * -0.1;
                const gridMaxX = width * 1.1;
                const gridMinY = height * -0.14;
                const gridMaxY = height * 1.22;
                const pointerRadius = Math.min(width, height) * 0.46;
                const pointerRadiusSq = pointerRadius * pointerRadius;
                const holeRadius = Math.min(width, height) * (width <= 768 ? 0.09 : 0.105);
                const holeSoftness = holeRadius * 0.68;
                const waveShiftX = Math.sin(phase * 0.7) * width * 0.018;
                const waveShiftY = Math.cos(phase * 0.6) * height * 0.014;

                ctx.clearRect(0, 0, width, height);

                for (let index = 0; index < points.length; index += 1) {
                    const point = points[index];
                    const gridX = gridMinX + point.xNorm * (gridMaxX - gridMinX) + waveShiftX;
                    const gridY = gridMinY + point.yNorm * (gridMaxY - gridMinY) + waveShiftY;

                    const waveA = Math.sin((point.xNorm * 8.1) + phase * 1.22 + point.noise);
                    const waveB = Math.cos((point.yNorm * 7.2) - phase * 0.94 + point.noise);
                    const waveMix = waveA + waveB;

                    const dx = gridX - effectivePointerX;
                    const dy = gridY - effectivePointerY;
                    const distSq = dx * dx + dy * dy;
                    const influenceRaw = distSq < pointerRadiusSq ? 1 - (distSq / pointerRadiusSq) : 0;
                    const influence = influenceRaw * influenceRaw;
                    const distance = Math.sqrt(distSq);

                    let holeMask = 1;
                    let ringBoost = 0;
                    let repel = 0;

                    const edge = (distance - holeRadius) / Math.max(holeSoftness, 1);
                    const smooth = Math.max(0, Math.min(1, edge));
                    holeMask = smooth * smooth * (3 - (2 * smooth));

                    const ringDelta = (distance - holeRadius) / Math.max(holeSoftness * 0.42, 1);
                    ringBoost = Math.exp(-(ringDelta * ringDelta));
                    repel = (1 - holeMask) * 0.16;

                    const localX = (point.xNorm - 0.5) * width * 0.92 + waveA * 9;
                    const localY = (point.yNorm - 0.5) * height * 0.84 + waveB * 7;
                    const localZ = waveMix * 24 + influence * 34;

                    const rx = rotateX(localX, localY, localZ, rotX);
                    const ry = rotateY(rx.x, rx.y, rx.z, rotY);

                    const drawX = gridX + (ry.x - localX) * 0.12 + (dx * repel) - (dx * influence * 0.02);
                    const drawY = gridY + (ry.y - localY) * 0.12 + (dy * repel) - (dy * influence * 0.016);
                    const baseSize = 0.62 + (waveMix + 2) * 0.34 + influence * 1.25;
                    const baseAlpha = Math.min(0.86, 0.2 + (waveMix + 2) * 0.085 + influence * 0.23);
                    const dotSize = Math.max(0.18, (baseSize * (0.08 + (0.92 * holeMask))) + (ringBoost * 0.24));
                    const alpha = Math.min(0.92, Math.max(0, (baseAlpha * holeMask) + (ringBoost * 0.08)));

                    ctx.beginPath();
                    ctx.arc(drawX, drawY, dotSize, 0, TWO_PI);
                    ctx.fillStyle = `rgba(236, 252, 255, ${alpha})`;
                    ctx.fill();
                }

                rafId = requestAnimationFrame(render);
            };

            resize();
            render();

            window.addEventListener('resize', resize);
            window.addEventListener('load', resize);
            heroShell.addEventListener('pointermove', onPointerMove);
            heroShell.addEventListener('pointerleave', onPointerLeave);
            heroShell.addEventListener('touchmove', (event) => {
                const firstTouch = event.touches && event.touches[0];
                if (!firstTouch) return;
                const rect = heroShell.getBoundingClientRect();
                pointerX = firstTouch.clientX - rect.left;
                pointerY = firstTouch.clientY - rect.top;
                pointerActive = true;
                lastInteractionAt = performance.now();
            }, {
                passive: true
            });
            heroShell.addEventListener('touchend', onPointerLeave);
            heroShell.addEventListener('touchcancel', onPointerLeave);

            let heroResizeObserver = null;
            if (typeof ResizeObserver !== 'undefined') {
                heroResizeObserver = new ResizeObserver(() => {
                    resize();
                });
                heroResizeObserver.observe(heroShell);
            }

            window.addEventListener('beforeunload', () => {
                if (rafId) cancelAnimationFrame(rafId);
                if (heroResizeObserver) heroResizeObserver.disconnect();
            });
        })();

        // Mobile app section perspective field inspired by the WorldQuant Foundry focus section.
        (function initMobileFocusField() {
            const section = document.querySelector('.mobile-focus-section');
            const canvas = document.getElementById('mobileFocusCanvas');
            const phoneStack = section ? section.querySelector('.mobile-phone-stack') : null;
            if (!section || !canvas) return;

            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const TWO_PI = Math.PI * 2;
            const clamp = (value, min, max) => Math.min(Math.max(value, min), max);
            const isRTLMobileField = document.documentElement.dir === 'rtl';
            let points = [];
            let width = 0;
            let height = 0;
            let dpr = 1;
            let rafId = null;
            let phase = 0;
            let focusX = 0;
            let focusY = 0;
            let lastFrameAt = 0;
            let mobileResizeObserver = null;
            const autoSeedA = Math.random() * TWO_PI;
            const autoSeedB = Math.random() * TWO_PI;
            const autoSeedC = Math.random() * TWO_PI;
            const autoSeedD = Math.random() * TWO_PI;

            const buildPoints = () => {
                const generated = [];
                const rings = width <= 768 ? 24 : 34;

                for (let ring = 0; ring < rings; ring += 1) {
                    const ringNorm = ring / Math.max(rings - 1, 1);
                    const segments = Math.round((width <= 768 ? 16 : 22) + (ringNorm * (width <= 768 ? 34 : 52)));

                    for (let segment = 0; segment < segments; segment += 1) {
                        generated.push({
                            ringNorm,
                            angle: (segment / Math.max(segments, 1)) * TWO_PI,
                            noise: Math.random() * TWO_PI,
                            angleJitter: (Math.random() - 0.5) * 0.035,
                            radiusJitter: (Math.random() - 0.5) * 0.028,
                            sizeBias: Math.random() * 0.42
                        });
                    }
                }

                points = generated;
            };

            const getFocusAnchor = () => {
                const sectionRect = section.getBoundingClientRect();

                if (!phoneStack) {
                    return {
                        x: width * (isRTLMobileField ? 0.7 : 0.3),
                        y: height * 0.5
                    };
                }

                const phoneRect = phoneStack.getBoundingClientRect();
                const targetX = (phoneRect.left - sectionRect.left) + (phoneRect.width * 0.5);
                const targetY = (phoneRect.top - sectionRect.top) + (phoneRect.height * 0.5);

                return {
                    x: clamp(targetX, width * 0.18, width * 0.82),
                    y: clamp(targetY, height * 0.22, height * 0.78)
                };
            };

            const resize = () => {
                width = section.clientWidth;
                height = section.clientHeight;
                dpr = Math.min(window.devicePixelRatio || 1, 1.75);
                canvas.width = Math.max(1, Math.floor(width * dpr));
                canvas.height = Math.max(1, Math.floor(height * dpr));
                canvas.style.width = `${width}px`;
                canvas.style.height = `${height}px`;
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                buildPoints();

                const anchor = getFocusAnchor();
                focusX = anchor.x;
                focusY = anchor.y;
            };

            const render = () => {
                if (document.visibilityState === 'hidden') {
                    rafId = requestAnimationFrame(render);
                    return;
                }

                const now = performance.now();
                const frameDelta = lastFrameAt ? Math.min(2.2, (now - lastFrameAt) / 16.6667) : 1;
                lastFrameAt = now;

                phase += reducedMotion ? 0.0012 : 0.0032;

                const anchor = getFocusAnchor();
                const driftX = Math.sin((phase * 0.48) + autoSeedA) * Math.min(width * 0.022, 20)
                    + Math.cos((phase * 0.23) + autoSeedC) * Math.min(width * 0.01, 9);
                const driftY = Math.cos((phase * 0.4) + autoSeedB) * Math.min(height * 0.026, 22)
                    + Math.sin((phase * 0.2) + autoSeedD) * Math.min(height * 0.01, 9);
                focusX += (((anchor.x + driftX) - focusX) * 0.042) * frameDelta;
                focusY += (((anchor.y + driftY) - focusY) * 0.042) * frameDelta;
                const radiusX = width <= 768 ? width * 0.94 : width * 0.86;
                const radiusY = height <= 640 ? height * 0.9 : height * 0.94;

                ctx.clearRect(0, 0, width, height);

                for (let index = 0; index < points.length; index += 1) {
                    const point = points[index];
                    const ringNorm = point.ringNorm;
                    const easedRing = Math.pow(Math.max(0, ringNorm + point.radiusJitter), 1.72);
                    const breathe = Math.sin((phase * 0.94) - (ringNorm * 5.4) + point.noise) * 0.042;
                    const angularBend = Math.sin((point.angle * 2.0) + (phase * 0.28) + point.noise) * (1 - ringNorm) * 0.065;
                    const angle = point.angle + point.angleJitter + angularBend;
                    const localRadiusX = easedRing * radiusX * (1 + breathe);
                    const localRadiusY = easedRing * radiusY * (1 + (breathe * 0.9));
                    const ovalWarpX = 1 + (Math.sin(point.angle + (ringNorm * 6.4) + (phase * 0.22) + autoSeedC) * 0.022);
                    const ovalWarpY = 1 + (Math.cos(point.angle - (ringNorm * 5.8) - (phase * 0.2) + autoSeedD) * 0.02);
                    const centerPull = (1 - ringNorm) * 0.04;
                    const x = focusX + (Math.cos(angle) * localRadiusX * ovalWarpX) + (Math.sin(point.angle + point.noise) * width * centerPull * 0.035);
                    const y = focusY + (Math.sin(angle) * localRadiusY * ovalWarpY * 0.92) + (Math.cos(point.angle - point.noise) * height * centerPull * 0.03);
                    const voidMask = clamp((ringNorm - 0.055) / 0.17, 0, 1);
                    const depthGlow = Math.pow(ringNorm, 1.18);
                    const dotSize = Math.max(0.45, (0.24 + (depthGlow * 2.7) + point.sizeBias) * (0.16 + (voidMask * 0.84)));
                    const alpha = Math.min(0.56, Math.max(0.03, (0.045 + (depthGlow * 0.31)) * voidMask));

                    if (x < -24 || x > (width + 24) || y < -24 || y > (height + 24)) continue;

                    ctx.beginPath();
                    ctx.arc(x, y, dotSize, 0, TWO_PI);
                    ctx.fillStyle = `rgba(223, 236, 241, ${alpha})`;
                    ctx.fill();
                }

                rafId = requestAnimationFrame(render);
            };

            resize();
            render();

            window.addEventListener('resize', resize);
            window.addEventListener('load', resize);

            if (typeof ResizeObserver !== 'undefined') {
                mobileResizeObserver = new ResizeObserver(() => {
                    resize();
                });
                mobileResizeObserver.observe(section);

                if (phoneStack) {
                    mobileResizeObserver.observe(phoneStack);
                }
            }

            window.addEventListener('beforeunload', () => {
                if (rafId) cancelAnimationFrame(rafId);
                if (mobileResizeObserver) mobileResizeObserver.disconnect();
            });
        })();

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

        // Hero video modal
        const heroSegmentVideo = document.getElementById('heroSegmentVideo');
        const heroVideoModal = document.getElementById('heroVideoModal');
        const heroVideoModalInner = document.getElementById('heroVideoModalInner');
        const heroVideoModalPlayer = document.getElementById('heroVideoModalPlayer');

        if (heroSegmentVideo) {
            const segmentStart = Number(heroSegmentVideo.dataset.start || 0);
            const segmentEndFallback = Number(heroSegmentVideo.dataset.end || 8);
            let segmentEnd = segmentEndFallback;

            const loopSegment = () => {
                heroSegmentVideo.currentTime = segmentStart;
                heroSegmentVideo.play().catch(() => {});
            };

            const setupSegment = () => {
                if (Number.isFinite(heroSegmentVideo.duration) && heroSegmentVideo.duration > 0) {
                    segmentEnd = Math.min(segmentEndFallback, heroSegmentVideo.duration);
                }

                if (segmentStart < segmentEnd) {
                    heroSegmentVideo.currentTime = segmentStart;
                }
            };

            if (heroSegmentVideo.readyState >= 1) {
                setupSegment();
            } else {
                heroSegmentVideo.addEventListener('loadedmetadata', setupSegment, {
                    once: true
                });
            }

            heroSegmentVideo.addEventListener('timeupdate', () => {
                if (heroSegmentVideo.currentTime >= segmentEnd) {
                    loopSegment();
                }
            });

            heroSegmentVideo.addEventListener('ended', loopSegment);
        }

        function openHeroVideoModal() {
            if (!heroVideoModal || !heroVideoModalPlayer) return;

            heroVideoModal.classList.remove('hidden');
            heroVideoModal.classList.add('flex');
            requestAnimationFrame(() => {
                heroVideoModal.classList.remove('opacity-0');
                heroVideoModalInner.classList.remove('scale-95');
                heroVideoModalInner.classList.add('scale-100');
            });

            if (heroSegmentVideo) {
                heroSegmentVideo.pause();
            }

            heroVideoModalPlayer.currentTime = 0;
            heroVideoModalPlayer.play().catch(() => {});
            document.body.style.overflow = 'hidden';
        }

        function closeHeroVideoModal() {
            if (!heroVideoModal || !heroVideoModalPlayer) return;

            heroVideoModal.classList.add('opacity-0');
            heroVideoModalInner.classList.remove('scale-100');
            heroVideoModalInner.classList.add('scale-95');
            heroVideoModalPlayer.pause();

            setTimeout(() => {
                heroVideoModal.classList.add('hidden');
                heroVideoModal.classList.remove('flex');
                document.body.style.overflow = 'auto';

                if (heroSegmentVideo) {
                    heroSegmentVideo.play().catch(() => {});
                }
            }, 300);
        }

        if (heroVideoModal) {
            heroVideoModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeHeroVideoModal();
                }
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (heroVideoModal && !heroVideoModal.classList.contains('hidden')) {
                    closeHeroVideoModal();
                }

                const featureModal = document.getElementById('featureModal');
                if (featureModal && !featureModal.classList.contains('hidden')) {
                    closeFeatureModal();
                }
            }
        });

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
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/welcome.blade.php ENDPATH**/ ?>