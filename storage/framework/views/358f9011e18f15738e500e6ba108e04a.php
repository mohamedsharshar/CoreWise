<aside class="bg-[#f3f6fc] flex flex-col py-6 shrink-0 z-20 transition-all duration-300 relative <?php echo e($isOpen ? 'w-64 px-4' : 'w-20 px-2'); ?> h-screen overflow-hidden" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
    <style>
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
    <!-- Brand -->
    <div class="mb-8 <?php echo e($isOpen ? 'px-2' : 'px-0'); ?>">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?>
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
                <img src="<?php echo e(asset('images/logo.svg')); ?>" alt="HR Genie Logo" class="w-10 h-10">
                <span class="text-xl font-black text-gray-800 whitespace-nowrap">
                    HR<span class="text-[#00838f]">Genie</span>
                </span>
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('home')); ?>" class="w-10 h-10 mx-auto flex items-center justify-center hover:scale-105 transition-transform">
                <img src="<?php echo e(asset('images/logo.svg')); ?>" alt="HR Genie Logo" class="w-10 h-10">
            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Toggle Button -->
    <button wire:click="toggle" class="absolute top-6 <?php echo e(app()->getLocale() == 'ar' ? 'left-2' : 'right-2'); ?> w-8 h-8 rounded-lg bg-white shadow-md flex items-center justify-center text-gray-600 hover:text-teal-600 hover:scale-105 transition-all z-30">
        <i class="text-sm <?php echo e($isOpen ? 'fa-solid fa-angles-' . (app()->getLocale() == 'ar' ? 'right' : 'left') : 'fa-solid fa-bars'); ?>"></i>
    </button>

    <!-- Menu -->
    <nav class="flex-1 flex flex-col gap-2 overflow-y-auto sidebar-scroll <?php echo e(app()->getLocale() == 'ar' ? 'pl-2' : 'pr-2'); ?> pb-4">
        <a href="<?php echo e(route('home')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" title="<?php echo e(__('navbar.home')); ?>">
            <i class="fa-solid fa-house text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('navbar.home')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        
        
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access-admin-dashboard')): ?>
            <a href="<?php echo e(route('dashboard.admin')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.admin') || request()->routeIs('admin.*') ? 'active' : ''); ?>" title="لوحة تحكم المدير">
                <i class="fa-solid fa-shield-halved text-lg"></i>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span>لوحة تحكم المدير</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>
        <?php endif; ?>
        
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access-hr-dashboard')): ?>
            <a href="<?php echo e(route('dashboard.hr')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.hr') || (request()->routeIs('dashboard') && !request()->routeIs('dashboard.admin')) ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.dashboard')); ?>">
                <i class="fa-solid fa-table-columns text-lg"></i>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.nav.dashboard')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>
        <?php else: ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('access-admin-dashboard')): ?>
            <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.dashboard')); ?>">
                <i class="fa-solid fa-table-columns text-lg"></i>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.nav.dashboard')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>
            <?php endif; ?>
        <?php endif; ?>
        
        <a href="<?php echo e(route('dashboard.jobs')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.jobs*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.jobs')); ?>">
            <i class="fa-solid fa-list-check text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.nav.jobs')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        
        <a href="<?php echo e(route('dashboard.attendance')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.attendance*') && !request()->routeIs('hr.attendance.*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.attendance')); ?>">
            <i class="fa-regular fa-clock text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.attendance')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        
        
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access-admin-dashboard')): ?>
        <a href="<?php echo e(route('admin.attendance.management')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('admin.attendance.*') ? 'active' : ''); ?>" title="إدارة حضور الموظفين">
            <i class="fa-solid fa-clipboard-user text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span>إدارة حضور الموظفين</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        <?php endif; ?>
        
        
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-candidates')): ?>
        <a href="<?php echo e(route('dashboard.candidates')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.candidates*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.candidates')); ?>">
            <i class="fa-regular fa-user text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.nav.candidates')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        <?php endif; ?>
        
        
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-candidates')): ?>
        <a href="<?php echo e(route('hr.ats.index')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('hr.ats.*') ? 'active' : ''); ?>" title="نظام تتبع المتقدمين">
            <i class="fa-solid fa-user-check text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span>نظام تتبع المتقدمين (ATS)</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        <?php endif; ?>
        
        <a href="<?php echo e(route('dashboard.chat')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.chat*') ? 'active' : ''); ?> relative" title="<?php echo e(app()->getLocale() == 'ar' ? 'HR Genie (الشات بوت)' : 'HR Genie (Chatbot)'); ?>">
            <i class="fa-solid fa-robot text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?>
                <span><?php echo e(app()->getLocale() == 'ar' ? 'HR Genie (الشات بوت)' : 'HR Genie (Chatbot)'); ?></span>
                <span id="sidebar-chat-badge" class="hidden absolute top-1 <?php echo e(app()->getLocale() == 'ar' ? 'left-1' : 'right-1'); ?> bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold"></span>
            <?php else: ?>
                <span id="sidebar-chat-badge-icon" class="hidden absolute -top-1 -<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold"></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        <a href="<?php echo e(route('dashboard.ocr')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.ocr*') ? 'active' : ''); ?>" title="OCR">
            <i class="fa-solid fa-file-image text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span>OCR</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        
        <a href="<?php echo e(route('dashboard.calendar')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.calendar*') ? 'active' : ''); ?>" title="<?php echo e(__('calendar.title')); ?>">
            <i class="fa-regular fa-calendar text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('calendar.title')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        
        
        <a href="<?php echo e(route('payroll.index')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('payroll.*') && !request()->routeIs('hr.payroll.*') ? 'active' : ''); ?>" title="<?php echo e(__('payroll.my_salary')); ?>">
            <i class="fa-solid fa-money-bill-wave text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('payroll.my_salary')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        
        
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access-admin-dashboard')): ?>
        <a href="<?php echo e(route('admin.payroll.transactions')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('admin.payroll.*') ? 'active' : ''); ?>" title="إدارة الرواتب">
            <i class="fa-solid fa-money-check-dollar text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span>إدارة الرواتب</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        <?php endif; ?>
        
        <a href="<?php echo e(route('dashboard.file-manager')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.file-manager*') || request()->routeIs('dashboard.folders*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.file_manager')); ?>">
            <i class="fa-regular fa-folder text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.file_manager')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        
        
        <a href="<?php echo e(route('documents.index')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('documents.index') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.my_documents')); ?>">
            <i class="fa-solid fa-file-lines text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.my_documents')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        
        
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-employees')): ?>
        <a href="<?php echo e(route('hr.documents.index')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('hr.documents*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.employee_documents')); ?>">
            <i class="fa-solid fa-file-contract text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.employee_documents')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        <?php endif; ?>
        
        
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view-reports')): ?>
        <a href="#" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?>" title="<?php echo e(__('dashboard.reports')); ?>">
            <i class="fa-solid fa-chart-pie text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.reports')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        <?php endif; ?>
    </nav>

    <!-- Bottom Actions -->
    <div class="mt-auto flex flex-col gap-2 pt-4 border-t border-gray-200">
        <a href="#" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?>" title="<?php echo e(__('dashboard.help')); ?>">
            <i class="fa-regular fa-circle-question text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.help')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
        <a href="<?php echo e(route('dashboard.settings')); ?>" class="sidebar-item-<?php echo e($isOpen ? 'text' : 'icon'); ?> <?php echo e(request()->routeIs('dashboard.settings*') ? 'active' : ''); ?>" title="<?php echo e(__('dashboard.nav.settings')); ?>">
            <i class="fa-solid fa-gear text-lg"></i>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?><span><?php echo e(__('dashboard.nav.settings')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>
    </div>
</aside>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/livewire/sidebar.blade.php ENDPATH**/ ?>