<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>?v=<?php echo e(config('app.version', '1.0')); ?>">
    <link rel="shortcut icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>?v=<?php echo e(config('app.version', '1.0')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/logo.svg')); ?>?v=<?php echo e(config('app.version', '1.0')); ?>">

    
    <title><?php echo $__env->yieldContent('title', 'HR Genie - Smart HR Management'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'HR Genie - Intelligent Human Resources Management System for modern businesses.'); ?>">
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">

    
    <meta property="og:title" content="<?php echo $__env->yieldContent('title', 'HR Genie'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('meta_description', 'Intelligent HR Management System'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:image" content="<?php echo e(asset('images/logo.svg')); ?>">
    <meta property="og:locale" content="<?php echo e(app()->getLocale()); ?>">

    
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('title', 'HR Genie'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('meta_description', 'Intelligent HR Management System'); ?>">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>


    
    <style>
        /* For Webkit browsers (Chrome, Safari, Edge) */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #00838f;
            border-radius: 10px;
            transition: background 0.3s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #006064;
        }

        /* For Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: #00838f #f1f1f1;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen flex">
        
        <aside class="w-64 bg-white border-r hidden md:block">
            <div class="p-4 flex items-center gap-3">
                <img src="<?php echo e(asset('images/logo.svg')); ?>" alt="HR Genie Logo" class="w-10 h-10">
                <span class="font-bold text-xl">HR Genie</span>
            </div>
            <nav class="px-2 space-y-1">
                <?php
                    $layoutUser = Auth::user();
                    $layoutIsAdmin = $layoutUser?->hasRole(['admin', 'super-admin']) ?? false;
                    $layoutIsHr = !$layoutIsAdmin && ($layoutUser?->hasRole('hr') ?? false);
                    $layoutDashboardRoute = $layoutIsAdmin
                        ? route('dashboard.admin')
                        : ($layoutIsHr ? route('dashboard.hr') : route('dashboard'));
                    $layoutCandidatesRoute = $layoutIsAdmin
                        ? route('admin.candidates')
                        : route('hr.candidates');
                ?>
                <a href="<?php echo e($layoutDashboardRoute); ?>" class="block px-3 py-2 rounded hover:bg-gray-100"><?php echo e(__('dashboard.nav.dashboard')); ?></a>
                <a href="<?php echo e(route('dashboard.jobs')); ?>" class="block px-3 py-2 rounded hover:bg-gray-100"><?php echo e(__('dashboard.nav.jobs')); ?></a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($layoutIsHr || $layoutIsAdmin): ?>
                <a href="<?php echo e($layoutCandidatesRoute); ?>" class="block px-3 py-2 rounded hover:bg-gray-100"><?php echo e(__('dashboard.nav.candidates')); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <a href="<?php echo e(route('dashboard.chat')); ?>" class="block px-3 py-2 rounded hover:bg-gray-100"><?php echo e(__('dashboard.nav.chat')); ?></a>
                <a href="<?php echo e(route('dashboard.settings')); ?>" class="block px-3 py-2 rounded hover:bg-gray-100"><?php echo e(__('dashboard.nav.settings')); ?></a>
            </nav>
        </aside>

        
        <main class="flex-1">
            
            <header class="bg-white border-b">
                <div class="px-6 py-4 flex items-center justify-between">
                    <h1 class="text-lg font-semibold"><?php echo $__env->yieldContent('page_title', __('dashboard.nav.dashboard')); ?></h1>
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-600"><?php echo e(auth()->user()->name); ?></span>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="text-sm px-3 py-2 rounded bg-gray-900 text-white hover:opacity-90"><?php echo e(__('dashboard.nav.logout')); ?></button>
                        </form>
                    </div>
                </div>
            </header>

            <section class="p-6">
                <?php echo $__env->yieldContent('content'); ?>
            </section>
        </main>
    </div>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>

</html>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/layouts/app.blade.php ENDPATH**/ ?>