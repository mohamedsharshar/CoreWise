<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo e(__('home.title')); ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <!-- Google Fonts - Almarai, Aref Ruqaa & Reenie Beanie -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Aref+Ruqaa:wght@400;700&family=Reenie+Beanie&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="flex flex-col min-h-screen text-gray-800">

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 animate-fade-in">
            <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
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
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/welcome.blade.php ENDPATH**/ ?>