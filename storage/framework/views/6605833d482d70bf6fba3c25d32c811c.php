<aside id="dashboard-sidebar" class="dashboard-sidebar-shell fixed lg:sticky inset-y-0 lg:inset-auto lg:top-0 <?php echo e(app()->getLocale() == 'ar' ? 'right-0 lg:right-auto' : 'left-0 lg:left-auto'); ?> flex flex-col py-5 lg:py-6 shrink-0 z-40 lg:z-20 transition-all duration-300 ease-out h-screen overflow-visible w-[min(82vw,18rem)] px-4 <?php echo e(app()->getLocale() == 'ar' ? 'translate-x-full lg:translate-x-0' : '-translate-x-full lg:translate-x-0'); ?> lg:w-64 lg:px-4" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
    <style>
        .dashboard-sidebar-shell {
            background:
                radial-gradient(circle at top, rgba(13, 141, 152, 0.08), transparent 26%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.72) 0%, rgba(244, 248, 252, 0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 32px;
        }

        @media (min-width: 1024px) {
            .dashboard-sidebar-shell {
                border-radius: 0;
                border-left: 1px solid rgba(226, 232, 240, 0.7);
                border-right: 1px solid rgba(226, 232, 240, 0.7);
            }

            [dir="rtl"] .dashboard-sidebar-shell {
                border-left: 1px solid rgba(226, 232, 240, 0.7);
                border-right: none;
            }

            [dir="ltr"] .dashboard-sidebar-shell {
                border-right: 1px solid rgba(226, 232, 240, 0.7);
                border-left: none;
            }
        }

        .dashboard-sidebar-shell::before {
            content: '';
            position: absolute;
            inset: 10px;
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.55);
            pointer-events: none;
            opacity: 0.8;
        }

        @media (max-width: 1023px) {
            .dashboard-sidebar-shell {
                box-shadow: 0 22px 50px rgba(15, 23, 42, 0.18);
                overflow: hidden;
                visibility: hidden;
                pointer-events: none;
            }

            .dashboard-sidebar-shell::before {
                inset: 8px;
                border-radius: 24px;
            }

            [dir="rtl"] .dashboard-sidebar-shell {
                transform: translateX(calc(100% + 32px));
            }

            [dir="ltr"] .dashboard-sidebar-shell {
                transform: translateX(calc(-100% - 32px));
            }

            [dir="rtl"] .dashboard-sidebar-shell.is-mobile-open {
                transform: translateX(0);
                visibility: visible;
                pointer-events: auto;
            }

            [dir="ltr"] .dashboard-sidebar-shell.is-mobile-open {
                transform: translateX(0);
                visibility: visible;
                pointer-events: auto;
            }
        }

        @media (min-width: 1024px) {
            .dashboard-sidebar-shell {
                position: sticky !important;
                top: 0 !important;
                right: auto !important;
                bottom: auto !important;
                left: auto !important;
                transform: translateX(0) !important;
                height: 100vh !important;
            }
        }

        .dashboard-sidebar-brand {
            position: relative;
            z-index: 1;
        }

        .dashboard-sidebar-menu {
            position: relative;
            z-index: 1;
        }

        .dashboard-sidebar-footer {
            position: relative;
            z-index: 1;
            border-top: 1px solid rgba(203, 213, 225, 0.7);
        }

        .dashboard-sidebar-content {
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: opacity 0.2s ease;
        }

        .dashboard-sidebar-mobile-tools {
            position: relative;
            z-index: 1;
            display: none;
            margin: 0 0 1rem;
            padding: 0 0.5rem 1rem;
            border-bottom: 1px solid rgba(203, 213, 225, 0.7);
        }

        .dashboard-sidebar-mobile-user {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.95rem 1rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 14px 26px rgba(15, 23, 42, 0.08);
        }

        .dashboard-sidebar-mobile-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin-top: 0.85rem;
        }

        .dashboard-sidebar-mobile-action {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            min-height: 50px;
            padding: 0.85rem 1rem;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid rgba(226, 232, 240, 0.95);
            color: #334155;
            font-size: 0.92rem;
            font-weight: 700;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }

        .dashboard-sidebar-mobile-action:hover {
            color: #0b7d88;
            border-color: rgba(13, 148, 136, 0.22);
            transform: translateY(-1px);
            box-shadow: 0 14px 24px rgba(15, 23, 42, 0.08);
        }

        .dashboard-sidebar-mobile-action.active {
            color: #0b7d88;
            background: linear-gradient(135deg, rgba(13, 148, 136, 0.12) 0%, rgba(255, 255, 255, 0.94) 100%);
            border-color: rgba(13, 148, 136, 0.22);
        }

        .dashboard-sidebar-mobile-badge {
            position: absolute;
            top: 8px;
            <?php echo e(app()->getLocale() == 'ar' ? 'left: 10px;' : 'right: 10px;'); ?>

            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 999px;
            background: #ef4444;
            color: #ffffff;
            font-size: 0.68rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
            box-shadow: 0 8px 18px rgba(239, 68, 68, 0.2);
        }

        .dashboard-sidebar-mobile-langs {
            display: flex;
            gap: 0.55rem;
            margin-top: 0.85rem;
        }

        .dashboard-sidebar-mobile-lang {
            flex: 1 1 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(226, 232, 240, 0.92);
            color: #475569;
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }

        .dashboard-sidebar-mobile-lang:hover {
            color: #0b7d88;
            border-color: rgba(13, 148, 136, 0.22);
        }

        .dashboard-sidebar-mobile-lang.active {
            color: #ffffff;
            background: linear-gradient(135deg, #132338 0%, #0f2f46 100%);
            border-color: rgba(15, 23, 42, 0.08);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.12);
        }

        /* Sidebar Scrollbar */
        .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(11, 125, 136, 0.55) transparent;
            scrollbar-gutter: stable;
            overscroll-behavior: contain;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 10px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
            border-radius: 999px;
            margin-block: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            min-height: 42px;
            border-radius: 999px;
            border: 2px solid rgba(255, 255, 255, 0.82);
            background: linear-gradient(180deg, rgba(11, 125, 136, 0.9) 0%, rgba(15, 23, 42, 0.45) 100%);
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.16);
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, rgba(9, 105, 114, 0.95) 0%, rgba(15, 23, 42, 0.62) 100%);
        }

        .sidebar-scroll::-webkit-scrollbar-corner {
            background: transparent;
        }

        @media (max-width: 1023px) {
            .dashboard-sidebar-mobile-tools {
                display: block;
            }
        }
    </style>
    <div class="dashboard-sidebar-content lg:opacity-100 lg:pointer-events-auto">
        <!-- Brand -->
        <div class="dashboard-sidebar-brand mb-7 lg:mb-8 px-2">
            <div class="flex items-center justify-between gap-3">
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 min-w-0">
                    <img src="<?php echo e(asset('images/logo.svg')); ?>" alt="HR Genie Logo" class="w-10 h-10">
                    <span class="text-xl font-black text-gray-800 whitespace-nowrap">
                        HR<span class="text-[#00838f]">Genie</span>
                    </span>
                </a>
                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white/90 text-slate-600 shadow-sm transition hover:text-[#0b7d88] lg:hidden" data-dashboard-sidebar-close aria-label="Close sidebar">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>
        </div>

        <div class="dashboard-sidebar-mobile-tools lg:hidden">
            <div class="dashboard-sidebar-mobile-user">
                <img src="<?php echo e(Auth::user()->avatar_url); ?>"
                     alt="<?php echo e(Auth::user()->name); ?>"
                     class="w-12 h-12 rounded-full border-2 border-white shadow-md object-cover shrink-0">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-extrabold text-slate-800 truncate"><?php echo e(Auth::user()->name); ?></p>
                    <p class="text-xs text-slate-500 truncate"><?php echo e(Auth::user()->email); ?></p>
                </div>
            </div>

            <div class="dashboard-sidebar-mobile-actions">
                <a href="<?php echo e(route('notifications.index')); ?>"
                   class="dashboard-sidebar-mobile-action <?php echo e(request()->routeIs('notifications.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-bell text-base"></i>
                    <span><?php echo e(__('dashboard.notifications')); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mobileUnreadNotifications > 0): ?>
                        <span class="dashboard-sidebar-mobile-badge"><?php echo e($mobileUnreadNotifications > 9 ? '9+' : $mobileUnreadNotifications); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>

                <a href="<?php echo e(route('profile.index')); ?>"
                   class="dashboard-sidebar-mobile-action <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
                    <i class="fa-regular fa-user text-base"></i>
                    <span><?php echo e(__('dashboard.nav.profile')); ?></span>
                </a>
            </div>

            <div class="dashboard-sidebar-mobile-langs">
                <a href="<?php echo e(route('locale.switch', 'ar')); ?>"
                   class="dashboard-sidebar-mobile-lang <?php echo e(app()->getLocale() == 'ar' ? 'active' : ''); ?>">
                    AR
                </a>
                <a href="<?php echo e(route('locale.switch', 'en')); ?>"
                   class="dashboard-sidebar-mobile-lang <?php echo e(app()->getLocale() == 'en' ? 'active' : ''); ?>">
                    EN
                </a>
                <a href="<?php echo e(route('locale.switch', 'fr')); ?>"
                   class="dashboard-sidebar-mobile-lang <?php echo e(app()->getLocale() == 'fr' ? 'active' : ''); ?>">
                    FR
                </a>
            </div>
        </div>

        <!-- Menu -->
        <nav class="dashboard-sidebar-menu flex-1 flex flex-col gap-2 overflow-y-auto sidebar-scroll <?php echo e(app()->getLocale() == 'ar' ? 'pl-2' : 'pr-2'); ?> pb-4">
            <?php
                $sidebarUser = Auth::user();
                $isAdmin = $sidebarUser?->hasRole(['admin', 'super-admin']) ?? false;
                $isHr = !$isAdmin && ($sidebarUser?->hasRole('hr') ?? false);
                $isFileManager = !$isAdmin && !$isHr && ($sidebarUser?->hasRole('file_manager') ?? false);
                $isEmployee = $sidebarUser && !$isAdmin && !$isHr;
                $atsRoutePrefix = $isAdmin ? 'admin.ats' : 'hr.ats';
                $candidatesRoute = $isAdmin ? 'admin.candidates' : 'hr.candidates';
            ?>

            <a href="<?php echo e(route('home')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" title="<?php echo e(__('navbar.home')); ?>">
                <i class="fa-solid fa-house text-lg"></i>
                <span><?php echo e(__('navbar.home')); ?></span>
            </a>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdmin): ?>
                <a href="<?php echo e(route('dashboard.admin')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.admin') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.admin_dashboard')); ?>">
                    <i class="fa-solid fa-shield-halved text-lg"></i>
                    <span><?php echo e(__('dashboard.admin_dashboard')); ?></span>
                </a>
            <?php elseif($isHr): ?>
                <a href="<?php echo e(route('dashboard.hr')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.hr') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.hr_dashboard')); ?>">
                    <i class="fa-solid fa-briefcase text-lg"></i>
                    <span><?php echo e(__('dashboard.hr_dashboard')); ?></span>
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.dashboard')); ?>">
                    <i class="fa-solid fa-table-columns text-lg"></i>
                    <span><?php echo e(__('dashboard.nav.dashboard')); ?></span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isAdmin): ?>
            <a href="<?php echo e(route('dashboard.attendance')); ?>"
               class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.attendance*') ? 'active' : ''); ?>"
               title="<?php echo e(__('dashboard.attendance')); ?>">
                <i class="fa-regular fa-clock text-lg"></i>
                <span><?php echo e(__('dashboard.attendance')); ?></span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdmin): ?>
            <a href="<?php echo e(route('admin.attendance.management')); ?>"
               class="sidebar-item-text <?php echo e(request()->routeIs('admin.attendance.*') ? 'active' : ''); ?>"
               title="<?php echo e(__('dashboard.nav.attendance_management')); ?>">
                <i class="fa-solid fa-clipboard-user text-lg"></i>
                <span><?php echo e(__('dashboard.nav.attendance_management')); ?></span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <a href="<?php echo e(route('dashboard.jobs')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.jobs*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.jobs')); ?>">
                <i class="fa-solid fa-list-check text-lg"></i>
                <span><?php echo e(__('dashboard.nav.jobs')); ?></span>
            </a>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isHr || $isAdmin): ?>
            <a href="<?php echo e(route($candidatesRoute)); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('hr.candidates*') || request()->routeIs('admin.candidates*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.candidates')); ?>">
                <i class="fa-regular fa-user text-lg"></i>
                <span><?php echo e(__('dashboard.nav.candidates')); ?></span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isHr || $isAdmin): ?>
            <a href="<?php echo e(route($atsRoutePrefix . '.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('hr.ats.*') || request()->routeIs('admin.ats.*') ? 'active' : ''); ?>" title="<?php echo e(__('ats.sidebar_label')); ?>">
                <i class="fa-solid fa-user-check text-lg"></i>
                <span><?php echo e(__('ats.sidebar_label')); ?></span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <a href="<?php echo e(route('dashboard.chat')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.chat*') ? 'active' : ''); ?> relative" title="<?php echo e(__('navbar.chat')); ?>">
                <i class="fa-solid fa-comments text-lg"></i>
                <span><?php echo e(__('navbar.chat')); ?></span>
                <span id="sidebar-chat-badge" class="hidden absolute top-1 <?php echo e(app()->getLocale() == 'ar' ? 'left-1' : 'right-1'); ?> bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold"></span>
            </a>

            <a href="<?php echo e(route('dashboard.calendar')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.calendar*') ? 'active' : ''); ?>" title="<?php echo e(__('calendar.title')); ?>">
                <i class="fa-regular fa-calendar text-lg"></i>
                <span><?php echo e(__('calendar.title')); ?></span>
            </a>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isAdmin): ?>
                <a href="<?php echo e(route('dashboard.file-manager')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.file-manager*') || request()->routeIs('dashboard.folders*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.file_manager')); ?>">
                    <i class="fa-regular fa-folder text-lg"></i>
                    <span><?php echo e(__('dashboard.file_manager')); ?></span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdmin): ?>
                <a href="<?php echo e(route('dashboard.employee-documents.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.employee-documents*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.employee_documents')); ?>">
                    <i class="fa-solid fa-file-contract text-lg"></i>
                    <span><?php echo e(__('dashboard.employee_documents')); ?></span>
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('documents.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('documents.index') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.my_documents')); ?>">
                    <i class="fa-solid fa-file-lines text-lg"></i>
                    <span><?php echo e(__('dashboard.my_documents')); ?></span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', \App\Models\Asset::class)): ?>
                <a href="<?php echo e(route('admin.assets.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('admin.assets.*') ? 'active' : ''); ?>" title="<?php echo e(__('hr_assets.sidebar_label')); ?>">
                    <i class="fa-solid fa-boxes-stacked text-lg"></i>
                    <span><?php echo e(__('hr_assets.sidebar_label')); ?></span>
                </a>
            <?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isHr || $isFileManager): ?>
                <a href="<?php echo e(route('dashboard.employee-documents.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.employee-documents*') || request()->routeIs('hr.documents*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.employee_documents')); ?>">
                    <i class="fa-solid fa-file-contract text-lg"></i>
                    <span><?php echo e(__('dashboard.employee_documents')); ?></span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEmployee): ?>
            <a href="<?php echo e(route('payroll.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('payroll.*') && !request()->routeIs('admin.payroll.*') ? 'active' : ''); ?>" title="<?php echo e(__('payroll.my_salary')); ?>">
                <i class="fa-solid fa-money-bill-wave text-lg"></i>
                <span><?php echo e(__('payroll.my_salary')); ?></span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdmin): ?>
            <a href="<?php echo e(route('admin.payroll.transactions')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('admin.payroll.*') ? 'active' : ''); ?>" title="<?php echo e(__('payroll.payroll_management')); ?>">
                <i class="fa-solid fa-money-check-dollar text-lg"></i>
                <span><?php echo e(__('payroll.payroll_management')); ?></span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <a href="<?php echo e(route('dashboard.ocr')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.ocr*') ? 'active' : ''); ?>" title="OCR">
                <i class="fa-solid fa-file-image text-lg"></i>
                <span>OCR</span>
            </a>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAdmin): ?>
            <a href="<?php echo e(route('admin.reports.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('admin.reports.*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.reports')); ?>">
                <i class="fa-solid fa-chart-pie text-lg"></i>
                <span><?php echo e(__('dashboard.reports')); ?></span>
            </a>
            <?php elseif($isHr): ?>
            <a href="<?php echo e(route('dashboard.reports')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.reports') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.reports')); ?>">
                <i class="fa-solid fa-chart-pie text-lg"></i>
                <span><?php echo e(__('dashboard.reports')); ?></span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>

        <!-- Bottom Actions -->
        <div class="dashboard-sidebar-footer mt-auto flex flex-col gap-2 pt-4">
            <a href="<?php echo e(route('help')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('help') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.help')); ?>">
                <i class="fa-regular fa-circle-question text-lg"></i>
                <span><?php echo e(__('dashboard.help')); ?></span>
            </a>
            <a href="<?php echo e(route('dashboard.settings')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.settings*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.settings')); ?>">
                <i class="fa-solid fa-gear text-lg"></i>
                <span><?php echo e(__('dashboard.nav.settings')); ?></span>
            </a>
        </div>
    </div>
</aside>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/livewire/sidebar.blade.php ENDPATH**/ ?>