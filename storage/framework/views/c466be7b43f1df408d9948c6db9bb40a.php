<aside id="dashboard-sidebar" class="dashboard-sidebar-shell fixed lg:relative inset-y-0 lg:inset-auto <?php echo e(app()->getLocale() == 'ar' ? 'right-0 lg:right-auto' : 'left-0 lg:left-auto'); ?> flex flex-col py-5 lg:py-6 shrink-0 z-40 lg:z-20 transition-all duration-300 ease-out h-screen overflow-visible w-[min(82vw,18rem)] px-4 <?php echo e(app()->getLocale() == 'ar' ? 'translate-x-full lg:translate-x-0' : '-translate-x-full lg:translate-x-0'); ?> lg:w-64 lg:px-4" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
    <style>
        .dashboard-sidebar-shell {
            background:
                radial-gradient(circle at top, rgba(13, 141, 152, 0.08), transparent 26%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.72) 0%, rgba(244, 248, 252, 0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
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
                position: relative !important;
                top: auto !important;
                right: auto !important;
                bottom: auto !important;
                left: auto !important;
                transform: translateX(0) !important;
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

        /* Custom Scrollbar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #e5e7eb;
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #00838f 0%, #006064 100%);
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #006064 0%, #004d40 100%);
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

        <!-- Menu -->
        <nav class="dashboard-sidebar-menu flex-1 flex flex-col gap-2 overflow-y-auto sidebar-scroll <?php echo e(app()->getLocale() == 'ar' ? 'pl-2' : 'pr-2'); ?> pb-4">
            <a href="<?php echo e(route('home')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" title="<?php echo e(__('navbar.home')); ?>">
                <i class="fa-solid fa-house text-lg"></i>
                <span><?php echo e(__('navbar.home')); ?></span>
            </a>

            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access-admin-dashboard')): ?>
                <a href="<?php echo e(route('dashboard.admin')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.admin') || request()->routeIs('admin.*') ? 'active' : ''); ?>" title="ظ„ظˆط­ط© طھط­ظƒظ… ط§ظ„ظ…ط¯ظٹط±">
                    <i class="fa-solid fa-shield-halved text-lg"></i>
                    <span>ظ„ظˆط­ط© طھط­ظƒظ… ط§ظ„ظ…ط¯ظٹط±</span>
                </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access-hr-dashboard')): ?>
                <a href="<?php echo e(route('dashboard.hr')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.hr') || (request()->routeIs('dashboard') && !request()->routeIs('dashboard.admin')) ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.dashboard')); ?>">
                    <i class="fa-solid fa-table-columns text-lg"></i>
                    <span><?php echo e(__('dashboard.nav.dashboard')); ?></span>
                </a>
            <?php else: ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('access-admin-dashboard')): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.dashboard')); ?>">
                    <i class="fa-solid fa-table-columns text-lg"></i>
                    <span><?php echo e(__('dashboard.nav.dashboard')); ?></span>
                </a>
                <?php endif; ?>
            <?php endif; ?>

            <a href="<?php echo e(route('dashboard.attendance')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.attendance*') && !request()->routeIs('hr.attendance.*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.attendance')); ?>">
                <i class="fa-regular fa-clock text-lg"></i>
                <span><?php echo e(__('dashboard.attendance')); ?></span>
            </a>

            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access-admin-dashboard')): ?>
            <a href="<?php echo e(route('admin.attendance.management')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('admin.attendance.*') ? 'active' : ''); ?>" title="ط¥ط¯ط§ط±ط© ط­ط¶ظˆط± ط§ظ„ظ…ظˆط¸ظپظٹظ†">
                <i class="fa-solid fa-clipboard-user text-lg"></i>
                <span>ط¥ط¯ط§ط±ط© ط­ط¶ظˆط± ط§ظ„ظ…ظˆط¸ظپظٹظ†</span>
            </a>
            <?php endif; ?>

            <a href="<?php echo e(route('dashboard.jobs')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.jobs*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.jobs')); ?>">
                <i class="fa-solid fa-list-check text-lg"></i>
                <span><?php echo e(__('dashboard.nav.jobs')); ?></span>
            </a>

            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-candidates')): ?>
            <a href="<?php echo e(route('dashboard.candidates')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.candidates*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.candidates')); ?>">
                <i class="fa-regular fa-user text-lg"></i>
                <span><?php echo e(__('dashboard.nav.candidates')); ?></span>
            </a>
            <?php endif; ?>

            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-candidates')): ?>
            <a href="<?php echo e(route('hr.ats.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('hr.ats.*') ? 'active' : ''); ?>" title="ظ†ط¸ط§ظ… طھطھط¨ط¹ ط§ظ„ظ…طھظ‚ط¯ظ…ظٹظ†">
                <i class="fa-solid fa-user-check text-lg"></i>
                <span>ظ†ط¸ط§ظ… طھطھط¨ط¹ ط§ظ„ظ…طھظ‚ط¯ظ…ظٹظ† (ATS)</span>
            </a>
            <?php endif; ?>

            <a href="<?php echo e(route('dashboard.chat')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.chat*') ? 'active' : ''); ?> relative" title="<?php echo e(__('navbar.chat')); ?>">
                <i class="fa-solid fa-comments text-lg"></i>
                <span><?php echo e(__('navbar.chat')); ?></span>
                <span id="sidebar-chat-badge" class="hidden absolute top-1 <?php echo e(app()->getLocale() == 'ar' ? 'left-1' : 'right-1'); ?> bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold"></span>
            </a>

            <a href="<?php echo e(route('dashboard.calendar')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.calendar*') ? 'active' : ''); ?>" title="<?php echo e(__('calendar.title')); ?>">
                <i class="fa-regular fa-calendar text-lg"></i>
                <span><?php echo e(__('calendar.title')); ?></span>
            </a>

            <a href="<?php echo e(route('dashboard.file-manager')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.file-manager*') || request()->routeIs('dashboard.folders*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.file_manager')); ?>">
                <i class="fa-regular fa-folder text-lg"></i>
                <span><?php echo e(__('dashboard.file_manager')); ?></span>
            </a>

            
            <a href="<?php echo e(route('documents.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('documents.index') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.my_documents')); ?>">
                <i class="fa-solid fa-file-lines text-lg"></i>
                <span><?php echo e(__('dashboard.my_documents')); ?></span>
            </a>

            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-employees')): ?>
            <a href="<?php echo e(route('hr.documents.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('hr.documents*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.employee_documents')); ?>">
                <i class="fa-solid fa-file-contract text-lg"></i>
                <span><?php echo e(__('dashboard.employee_documents')); ?></span>
            </a>
            <?php endif; ?>

            
            <a href="<?php echo e(route('payroll.index')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('payroll.*') && !request()->routeIs('hr.payroll.*') ? 'active' : ''); ?>" title="<?php echo e(__('payroll.my_salary')); ?>">
                <i class="fa-solid fa-money-bill-wave text-lg"></i>
                <span><?php echo e(__('payroll.my_salary')); ?></span>
            </a>

            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access-admin-dashboard')): ?>
            <a href="<?php echo e(route('admin.payroll.transactions')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('admin.payroll.*') ? 'active' : ''); ?>" title="ط¥ط¯ط§ط±ط© ط§ظ„ط±ظˆط§طھط¨">
                <i class="fa-solid fa-money-check-dollar text-lg"></i>
                <span>ط¥ط¯ط§ط±ط© ط§ظ„ط±ظˆط§طھط¨</span>
            </a>
            <?php endif; ?>

            <a href="<?php echo e(route('dashboard.ocr')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.ocr*') ? 'active' : ''); ?>" title="OCR">
                <i class="fa-solid fa-file-image text-lg"></i>
                <span>OCR</span>
            </a>

            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view-reports')): ?>
            <a href="<?php echo e(route('dashboard.reports')); ?>" class="sidebar-item-text <?php echo e(request()->routeIs('dashboard.reports') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.reports')); ?>">
                <i class="fa-solid fa-chart-pie text-lg"></i>
                <span><?php echo e(__('dashboard.reports')); ?></span>
            </a>
            <?php endif; ?>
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
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\livewire\sidebar.blade.php ENDPATH**/ ?>