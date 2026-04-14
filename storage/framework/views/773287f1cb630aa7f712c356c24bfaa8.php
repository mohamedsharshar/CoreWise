<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>HR Genie - <?php echo e(__('profile.title')); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>">

    <!-- Fonts: Almarai + Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --color-primary: #00838f;
            --color-primary-light: #e0f7fa;
            --color-text: #1f2937;
        }

        body {
            font-family: 'Almarai', sans-serif;
            background-color: #f8fafc;
            color: var(--color-text);
        }

        /* Number Font */
        .num-font { font-family: 'Inter', sans-serif; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Aurora Background Effect */
        .profile-bg {
            position: absolute; top: 0; left: 0; width: 100%; height: 300px;
            background: linear-gradient(135deg, #00838f 0%, #006064 100%);
            overflow: hidden; z-index: 0;
            border-bottom-right-radius: 50px;
            border-bottom-left-radius: 50px;
        }
        .bg-pattern {
            position: absolute; inset: 0; opacity: 0.1;
            background-image: radial-gradient(#fff 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* Glass Card */
        .glass-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* Tabs Active State */
        .tab-btn {
            transition: all 0.2s ease;
        }
        .tab-btn.active {
            color: var(--color-primary);
            border-bottom: 2px solid var(--color-primary);
            background-color: var(--color-primary-light);
        }

        /* Tab Content */
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body class="bg-slate-50 relative min-h-screen pb-12">

    
    <?php echo $__env->make('components.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Colored Header Background -->
    <div class="profile-bg shadow-lg">
        <div class="bg-pattern"></div>
        <!-- Decorative blobs -->
        <div class="absolute top-[-50%] <?php echo e(app()->getLocale() == 'ar' ? 'right-[-10%]' : 'left-[-10%]'); ?> w-[500px] h-[500px] bg-white opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-20%] <?php echo e(app()->getLocale() == 'ar' ? 'left-[-10%]' : 'right-[-10%]'); ?> w-[300px] h-[300px] bg-teal-300 opacity-10 rounded-full blur-3xl"></div>
    </div>

    <!-- Main Content Container -->
    <div class="relative z-10 container mx-auto px-4 mt-8">

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="mb-6 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3" id="success-alert">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Top Profile Header Card -->
        <div class="glass-card p-6 mb-6 flex flex-col md:flex-row items-center md:items-end gap-6 relative overflow-hidden">

            <!-- Avatar -->
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('avatar-upload', []);

$key = null;
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3972699980-0', $key);

$__html = app('livewire')->mount($__name, $__params, $key, $__componentSlots);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
if (isset($__slots)) unset($__slots);
?>

            <!-- Basic Info -->
            <div class="flex-1 text-center md:<?php echo e(app()->getLocale() == 'ar' ? 'text-right' : 'text-left'); ?> mb-2">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-1"><?php echo e($user->name); ?></h1>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->job_title): ?>
                    <p class="text-[#00838f] font-bold text-lg mb-1">
                        <?php echo e($user->job_title); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->job_title_en): ?>
                            (<?php echo e($user->job_title_en); ?>)
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="flex flex-wrap justify-center md:<?php echo e(app()->getLocale() == 'ar' ? 'justify-start' : 'justify-start'); ?> gap-4 text-sm text-gray-500 mt-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->department): ?>
                        <span class="flex items-center gap-1"><i class="fa-regular fa-building"></i> <?php echo e($user->department); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->city && $user->country): ?>
                        <span class="flex items-center gap-1"><i class="fa-solid fa-location-dot"></i> <?php echo e($user->city); ?>، <?php echo e($user->country); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->hire_date): ?>
                        <span class="flex items-center gap-1">
                            <i class="fa-regular fa-calendar"></i>
                            <?php echo e(__('profile.joined_since')); ?>:
                            <span class="num-font"><?php echo e($user->hire_date->format('Y')); ?></span>
                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-3 mb-2">
                <a href="<?php echo e(route('profile.edit')); ?>" class="bg-[#00838f] hover:bg-[#006064] text-white font-bold py-2 px-6 rounded-lg shadow-md transition">
                    <i class="fa-solid fa-pen-to-square <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i> <?php echo e(__('profile.edit')); ?>

                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Sidebar -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Contact Info Card -->
                <div class="glass-card p-6">
                    <div class="flex items-center justify-between mb-4 border-b pb-2">
                        <h3 class="font-bold text-lg"><?php echo e(__('profile.contact_info')); ?></h3>
                        <a href="<?php echo e(route('profile.edit')); ?>" class="text-[#00838f] hover:text-[#006064] text-sm font-semibold flex items-center gap-1">
                            <i class="fa-solid fa-pen"></i>
                            <?php echo e(__('profile.edit')); ?>

                        </a>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-[#00838f] shrink-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400"><?php echo e(__('profile.email')); ?></p>
                                <p class="font-medium text-sm num-font"><?php echo e($user->email); ?></p>
                            </div>
                        </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->phone): ?>
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-[#00838f] shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400"><?php echo e(__('profile.phone')); ?></p>
                                <p class="font-medium text-sm num-font" dir="ltr"><?php echo e($user->phone); ?></p>
                            </div>
                        </li>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->linkedin): ?>
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-[#00838f] shrink-0">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400"><?php echo e(__('profile.linkedin')); ?></p>
                                <a href="<?php echo e($user->linkedin); ?>" target="_blank" class="font-medium text-sm text-[#00838f] hover:underline"><?php echo e(basename($user->linkedin)); ?></a>
                            </div>
                        </li>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </div>

                <!-- Manager Card -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->manager): ?>
                <div class="glass-card p-6">
                    <h3 class="font-bold text-lg mb-4 border-b pb-2"><?php echo e(__('profile.direct_manager')); ?></h3>
                    <div class="flex items-center gap-3">
                        <img src="<?php echo e($user->manager->avatar_url); ?>" class="w-12 h-12 rounded-full border border-gray-200" alt="<?php echo e($user->manager->name); ?>">
                        <div>
                            <p class="font-bold text-sm"><?php echo e($user->manager->name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e($user->manager->job_title); ?></p>
                        </div>
                        <button class="<?php echo e(app()->getLocale() == 'ar' ? 'mr-auto' : 'ml-auto'); ?> text-gray-400 hover:text-[#00838f]" title="<?php echo e(__('profile.message')); ?>">
                            <i class="fa-solid fa-comment-dots"></i>
                        </button>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Skills Card -->
                <div class="glass-card p-6">
                    <div class="flex items-center justify-between mb-4 border-b pb-2">
                        <h3 class="font-bold text-lg"><?php echo e(__('profile.skills')); ?></h3>
                        <button onclick="openSkillsModal()" class="text-[#00838f] hover:text-[#006064] text-sm font-semibold flex items-center gap-1">
                            <i class="fa-solid fa-pen"></i>
                            <?php echo e(__('profile.edit')); ?>

                        </button>
                    </div>
                    <div id="skills-display">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->skills && count($user->skills) > 0): ?>
                            <?php
                                $displaySkills = array_slice($user->skills, 0, 5);
                                $remainingCount = count($user->skills) - 5;
                            ?>
                            <div class="flex flex-wrap gap-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $displaySkills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <span class="skill-display-tag px-4 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-700 hover:bg-teal-50 hover:text-[#00838f] transition cursor-default"><?php echo e($skill); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($remainingCount > 0): ?>
                                    <button class="px-4 py-2 bg-[#00838f] text-white rounded-full text-sm font-semibold hover:bg-[#006064] transition" onclick="toggleAllSkills()">
                                        +<?php echo e($remainingCount); ?> <?php echo e(__('profile.more_skills')); ?>

                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($remainingCount > 0): ?>
                                <div id="all-skills" class="hidden flex-wrap gap-2 mt-3 pt-3 border-t border-dashed">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($user->skills, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <span class="skill-display-tag px-4 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-700 hover:bg-teal-50 hover:text-[#00838f] transition cursor-default"><?php echo e($skill); ?></span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php else: ?>
                            <p class="text-gray-400 text-sm" id="no-skills-msg"><?php echo e(__('profile.no_skills')); ?></p>
                            <button onclick="openSkillsModal()" class="inline-flex items-center gap-2 mt-3 text-sm text-[#00838f] hover:underline">
                                <i class="fa-solid fa-plus"></i>
                                <?php echo e(__('profile.add_skills')); ?>

                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- Main Content -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Quick Stats Row -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Vacation Balance -->
                    <div class="glass-card p-4 flex items-center justify-between border-b-4 border-b-[#00838f]">
                        <div>
                            <p class="text-gray-500 text-xs font-bold mb-1"><?php echo e(__('profile.vacation_balance')); ?></p>
                            <h4 class="text-2xl font-black text-gray-800 num-font"><?php echo e($user->vacation_balance ?? 0); ?> <span class="text-sm font-normal text-gray-400"><?php echo e(__('profile.days')); ?></span></h4>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-teal-50 flex items-center justify-center text-[#00838f] text-xl">
                            <i class="fa-solid fa-umbrella-beach"></i>
                        </div>
                    </div>
                    <!-- Next Salary -->
                    <div class="glass-card p-4 flex items-center justify-between border-b-4 border-b-purple-500">
                        <div>
                            <p class="text-gray-500 text-xs font-bold mb-1"><?php echo e(__('profile.next_salary')); ?></p>
                            <h4 class="text-2xl font-black text-gray-800 num-font">
                                <?php echo e(now()->endOfMonth()->format('d')); ?>

                                <span class="text-sm font-normal text-gray-400"><?php echo e(now()->translatedFormat('F')); ?></span>
                            </h4>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 text-xl">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>
                    </div>
                    <!-- Pending Tasks -->
                    <div class="glass-card p-4 flex items-center justify-between border-b-4 border-b-orange-400">
                        <div>
                            <p class="text-gray-500 text-xs font-bold mb-1"><?php echo e(__('profile.pending_tasks')); ?></p>
                            <h4 class="text-2xl font-black text-gray-800 num-font"><?php echo e($pendingTasks ?? 0); ?></h4>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 text-xl">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                    </div>
                </div>

                <!-- Tabs Navigation -->
                <div class="glass-card px-2 overflow-x-auto">
                    <nav class="flex gap-4 min-w-max" id="profile-tabs">
                        <button class="tab-btn px-6 py-4 text-sm font-bold active transition" data-tab="overview"><?php echo e(__('profile.tabs.overview')); ?></button>
                        <button class="tab-btn px-6 py-4 text-sm font-bold text-gray-500 hover:text-[#00838f] transition" data-tab="personal"><?php echo e(__('profile.tabs.personal_info')); ?></button>
                        <button class="tab-btn px-6 py-4 text-sm font-bold text-gray-500 hover:text-[#00838f] transition" data-tab="job"><?php echo e(__('profile.tabs.job_salary')); ?></button>
                    </nav>
                </div>

                <!-- Tab Contents -->
                <div class="space-y-6">

                    <!-- Overview Tab -->
                    <div class="tab-content active" id="tab-overview">
                        <?php echo $__env->make('profile.partials.overview', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                    <!-- Personal Info Tab -->
                    <div class="tab-content" id="tab-personal">
                        <?php echo $__env->make('profile.partials.personal-info', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                    <!-- Job & Salary Tab -->
                    <div class="tab-content" id="tab-job">
                        <?php echo $__env->make('profile.partials.job-info', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Skills Edit Modal -->
    <div id="skills-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-start justify-center min-h-screen pt-20 px-4 pb-20 text-center sm:block sm:p-0 sm:pt-20">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeSkillsModal()"></div>

            <!-- Modal panel -->
            <div class="relative inline-block align-top bg-white rounded-2xl text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg sm:w-full">
                <div class="bg-white px-6 pt-6 pb-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-900" id="modal-title">
                            <i class="fa-solid fa-lightbulb text-[#00838f] <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('profile.edit_skills')); ?>

                        </h3>
                        <button onclick="closeSkillsModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-times text-xl"></i>
                        </button>
                    </div>

                    <!-- Add skill input -->
                    <div class="flex gap-2 mb-4">
                        <input type="text" id="modal-skill-input" class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f]/20" placeholder="<?php echo e(__('profile.skills_placeholder')); ?>" onkeypress="if(event.key==='Enter'){event.preventDefault();addSkillFromModal();}">
                        <button type="button" onclick="addSkillFromModal()" class="px-4 py-3 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>

                    <!-- Skills container -->
                    <div id="modal-skills-container" class="flex flex-wrap gap-2 min-h-[100px] max-h-[250px] overflow-y-auto p-3 bg-gray-50 rounded-xl border border-gray-200">
                        <!-- Skills will be rendered here -->
                    </div>

                    <p class="text-xs text-gray-400 mt-2"><?php echo e(__('profile.skills_hint')); ?></p>
                </div>

                <div class="bg-gray-50 px-6 py-4 flex flex-col-reverse sm:flex-row justify-end gap-3">
                    <button type="button" onclick="closeSkillsModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-semibold">
                        <?php echo e(__('profile.cancel')); ?>

                    </button>
                    <button type="button" onclick="saveSkills()" id="save-skills-btn" class="px-6 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold flex items-center justify-center gap-2">
                        <i class="fa-solid fa-check"></i>
                        <?php echo e(__('profile.save')); ?>

                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Skills management
        let modalSkills = <?php echo json_encode($user->skills ?? [], 15, 512) ?>;
        if (!Array.isArray(modalSkills)) modalSkills = [];

        function openSkillsModal() {
            document.getElementById('skills-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            renderModalSkills();
            setTimeout(() => document.getElementById('modal-skill-input').focus(), 100);
        }

        function closeSkillsModal() {
            document.getElementById('skills-modal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        function renderModalSkills() {
            const container = document.getElementById('modal-skills-container');
            if (modalSkills.length === 0) {
                container.innerHTML = '<p class="text-gray-400 text-sm w-full text-center py-4"><?php echo e(__("profile.no_skills_added")); ?></p>';
            } else {
                container.innerHTML = modalSkills.map(skill => `
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-[#e0f7fa] text-[#00838f] rounded-full text-sm font-semibold" data-skill="${skill}">
                        ${skill}
                        <button type="button" onclick="removeSkillFromModal(this)" class="w-5 h-5 rounded-full bg-[#00838f]/20 hover:bg-red-500 hover:text-white flex items-center justify-center transition">
                            <i class="fa-solid fa-times text-xs"></i>
                        </button>
                    </span>
                `).join('');
            }
        }

        function addSkillFromModal() {
            const input = document.getElementById('modal-skill-input');
            const skill = input.value.trim();

            if (skill && !modalSkills.includes(skill)) {
                modalSkills.push(skill);
                renderModalSkills();
                input.value = '';
            }
            input.focus();
        }

        function removeSkillFromModal(button) {
            const tag = button.closest('[data-skill]');
            const skill = tag.dataset.skill;
            modalSkills = modalSkills.filter(s => s !== skill);
            renderModalSkills();
        }

        function saveSkills() {
            const btn = document.getElementById('save-skills-btn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <?php echo e(__("profile.saving")); ?>...';

            console.log('Saving skills:', modalSkills);
            console.log('URL:', '<?php echo e(route("profile.skills.update")); ?>');

            fetch('<?php echo e(route("profile.skills.update")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ skills: modalSkills })
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error('HTTP error! status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    // Update the display
                    updateSkillsDisplay();
                    closeSkillsModal();
                    showSuccessMessage(data.message);
                } else {
                    showErrorMessage(data.message || '<?php echo e(__("profile.error_saving")); ?>');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showErrorMessage('<?php echo e(__("profile.error_saving")); ?>: ' + error.message);
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-check"></i> <?php echo e(__("profile.save")); ?>';
            });
        }

        function updateSkillsDisplay() {
            const container = document.getElementById('skills-display');
            const allSkillsContainer = document.getElementById('all-skills');

            if (modalSkills.length === 0) {
                container.innerHTML = `
                    <p class="text-gray-400 text-sm" id="no-skills-msg"><?php echo e(__('profile.no_skills')); ?></p>
                    <button onclick="openSkillsModal()" class="inline-flex items-center gap-2 mt-3 text-sm text-[#00838f] hover:underline">
                        <i class="fa-solid fa-plus"></i>
                        <?php echo e(__('profile.add_skills')); ?>

                    </button>
                `;
            } else {
                const displaySkills = modalSkills.slice(0, 5);
                const remainingCount = modalSkills.length - 5;

                let html = '<div class="flex flex-wrap gap-2">';
                displaySkills.forEach(skill => {
                    html += `<span class="skill-display-tag px-4 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-700 hover:bg-teal-50 hover:text-[#00838f] transition cursor-default">${skill}</span>`;
                });

                if (remainingCount > 0) {
                    html += `<button class="px-4 py-2 bg-[#00838f] text-white rounded-full text-sm font-semibold hover:bg-[#006064] transition" onclick="toggleAllSkills()">+${remainingCount} <?php echo e(__('profile.more_skills')); ?></button>`;
                }
                html += '</div>';

                if (remainingCount > 0) {
                    html += '<div id="all-skills" class="hidden flex-wrap gap-2 mt-3 pt-3 border-t border-dashed">';
                    modalSkills.slice(5).forEach(skill => {
                        html += `<span class="skill-display-tag px-4 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-700 hover:bg-teal-50 hover:text-[#00838f] transition cursor-default">${skill}</span>`;
                    });
                    html += '</div>';
                }

                container.innerHTML = html;
            }
        }

        function showSuccessMessage(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'fixed top-4 left-1/2 transform -translate-x-1/2 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3';
            alertDiv.innerHTML = `
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>${message}</span>
            `;
            document.body.appendChild(alertDiv);

            setTimeout(() => {
                alertDiv.style.opacity = '0';
                alertDiv.style.transition = 'opacity 0.5s';
                setTimeout(() => alertDiv.remove(), 500);
            }, 3000);
        }

        function showErrorMessage(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'fixed top-4 left-1/2 transform -translate-x-1/2 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3';
            alertDiv.innerHTML = `
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>${message}</span>
            `;
            document.body.appendChild(alertDiv);

            setTimeout(() => {
                alertDiv.style.opacity = '0';
                alertDiv.style.transition = 'opacity 0.5s';
                setTimeout(() => alertDiv.remove(), 500);
            }, 3000);
        }

        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active from all tabs
                document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

                // Add active to clicked tab
                this.classList.add('active');
                document.getElementById('tab-' + this.dataset.tab).classList.add('active');
            });
        });

        // Toggle all skills visibility
        function toggleAllSkills() {
            const container = document.getElementById('all-skills');
            if (container) {
                container.classList.toggle('hidden');
                container.classList.toggle('flex');
            }
        }

        // Auto-hide success message
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                setTimeout(() => successAlert.remove(), 500);
            }, 3000);
        }
    </script>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\profile\index.blade.php ENDPATH**/ ?>