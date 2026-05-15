<?php $__env->startSection('title', __('dashboard.admin_dashboard')); ?>
<?php $__env->startSection('page_title', __('dashboard.admin_dashboard')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .admin-page {
        width: 100%;
    }

    .admin-dashboard-compact {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .admin-dashboard-compact .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 16px;
        border: 1px solid #eceaf8;
        transition: all 0.22s ease;
    }

    .admin-dashboard-compact .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(76, 29, 149, 0.08);
    }

    .admin-dashboard-compact .icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .number {
        font-size: 1.7rem;
        line-height: 1;
        font-weight: 800;
    }

    .admin-dashboard-compact .white-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eceaf8;
        overflow: hidden;
    }

    .admin-dashboard-compact .card-header {
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f1f5f9;
    }

    .admin-dashboard-compact .card-header h3 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        font-weight: 800;
        color: #1e293b;
    }

    .admin-dashboard-compact .card-header h3 .dot {
        width: 4px;
        height: 18px;
        border-radius: 999px;
    }

    .admin-dashboard-compact .card-body {
        padding: 12px 16px;
    }

    .admin-dashboard-compact .quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid #eceaf8;
        background: #fafafa;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .admin-dashboard-compact .quick-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.1);
        border-color: #dfd2ff;
        background: #fff;
    }

    .admin-dashboard-compact .quick-action .qa-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .quick-action .qa-info h4 {
        margin: 0 0 2px;
        font-size: 0.8rem;
        color: #334155;
        font-weight: 800;
    }

    .admin-dashboard-compact .quick-action .qa-num {
        margin: 0;
        font-size: 1.2rem;
        line-height: 1;
        font-weight: 800;
    }

    .admin-dashboard-compact .quick-action .qa-sub {
        margin: 2px 0 0;
        font-size: 0.68rem;
        color: #94a3b8;
    }

    .admin-dashboard-compact .quick-action .arrow {
        margin-right: auto;
        color: #cbd5e1;
        font-size: 13px;
    }

    .admin-dashboard-compact .compact-scroll {
        max-height: 280px;
        overflow-y: auto;
    }

    .admin-dashboard-compact .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 0;
    }

    .admin-dashboard-compact .activity-item:not(:last-child) {
        border-bottom: 1px solid #f8fafc;
    }

    .admin-dashboard-compact .activity-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .activity-badge {
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
    }

    .admin-dashboard-compact .summary-row .ss-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .nice-scroll::-webkit-scrollbar {
        width: 5px;
        height: 6px;
    }

    .admin-dashboard-compact .nice-scroll::-webkit-scrollbar-thumb {
        background: #ddd6fe;
        border-radius: 8px;
    }

    .admin-dashboard-compact .nice-scroll {
        scrollbar-width: thin;
        scrollbar-color: #ddd6fe transparent;
    }

    /* Sidebar sticky height on xl */
    @media (min-width: 1280px) {
        .admin-sidebar-col {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
$attendanceRate = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100) : 0;
$pendingTotal = $pendingLeaveRequests + $pendingDocuments;
?>

<div class="admin-page admin-dashboard-compact px-2 sm:px-3 py-2">

    
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3">

        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">إجمالي الموظفين</p>
                    <p class="number text-gray-800 num-font"><?php echo e($totalEmployees); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1">داخل الشركة</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-purple-500 to-purple-600 text-white">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">حاضر اليوم</p>
                    <p class="number text-teal-600 num-font"><?php echo e($presentToday); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1"><?php echo e($attendanceRate); ?>% نسبة الحضور</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-teal-500 to-teal-600 text-white">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">الرواتب هذا الشهر</p>
                    <p class="number text-emerald-600 num-font"><?php echo e(number_format($currentMonthPayroll, 0)); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1">جنيه مصري</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-emerald-500 to-emerald-600 text-white">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">طلبات معلقة</p>
                    <p class="number text-orange-500 num-font"><?php echo e($pendingTotal); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1">بانتظار المراجعة</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-orange-400 to-orange-500 text-white">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
        </div>

    </div>

    
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-3 items-start">

        
        <div class="xl:col-span-2 flex flex-col gap-3">

            
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-purple-500 to-violet-500"></span>
                        اختصارات المدير
                    </h3>
                    <span class="text-[11px] font-bold text-gray-400 bg-gray-50 px-2.5 py-1 rounded-full">
                        <?php echo e($totalEmployees); ?> موظف
                    </span>
                </div>

                <div class="card-body">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">

                        <a href="<?php echo e(route('admin.attendance.management')); ?>" class="quick-action">
                            <div class="qa-icon bg-teal-100 text-teal-600">
                                <i class="fa-solid fa-clipboard-user"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>إدارة الحضور</h4>
                                <p class="qa-num text-teal-600 num-font"><?php echo e($presentToday); ?></p>
                                <p class="qa-sub">حاضر اليوم</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="<?php echo e(route('admin.payroll.transactions')); ?>" class="quick-action">
                            <div class="qa-icon bg-emerald-100 text-emerald-600">
                                <i class="fa-solid fa-money-check-dollar"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>إدارة الرواتب</h4>
                                <p class="qa-num text-emerald-600 num-font"><?php echo e($totalPayrollRuns); ?></p>
                                <p class="qa-sub">دورة رواتب</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="<?php echo e(route('admin.payroll.salaries')); ?>" class="quick-action">
                            <div class="qa-icon bg-blue-100 text-blue-600">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>رواتب الموظفين</h4>
                                <p class="qa-num text-blue-600 num-font"><?php echo e($totalEmployees); ?></p>
                                <p class="qa-sub">موظف</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="<?php echo e(route('admin.payroll.overtime')); ?>" class="quick-action">
                            <div class="qa-icon bg-indigo-100 text-indigo-600">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>ساعات إضافية</h4>
                                <p class="qa-sub" style="margin-top: 4px;">إدارة الساعات الإضافية</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="<?php echo e(route('admin.payroll.calculate')); ?>" class="quick-action">
                            <div class="qa-icon bg-purple-100 text-purple-600">
                                <i class="fa-solid fa-calculator"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>حساب الرواتب</h4>
                                <p class="qa-num text-purple-600 num-font"><?php echo e($pendingPayrollRuns); ?></p>
                                <p class="qa-sub">معلق</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="<?php echo e(route('admin.payroll.runs')); ?>" class="quick-action">
                            <div class="qa-icon bg-pink-100 text-pink-600">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>دورات الرواتب</h4>
                                <p class="qa-num text-pink-600 num-font"><?php echo e($totalPayrollRuns); ?></p>
                                <p class="qa-sub">دورة</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                    </div>
                </div>
            </div>

            
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-purple-500 to-violet-500"></span>
                        النشاطات الأخيرة
                    </h3>
                    <span class="text-[11px] font-bold text-gray-400 bg-gray-50 px-2.5 py-1 rounded-full">آخر 7 أيام</span>
                </div>

                <div class="card-body">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentActivities->count() > 0): ?>
                    <div class="compact-scroll nice-scroll">
                        <?php
                        $actConfig = [
                        'attendance' => ['color' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'icon' => 'fa-clock',        'label' => 'حضور'],
                        'leave'      => ['color' => 'text-orange-600',  'bg' => 'bg-orange-50',  'icon' => 'fa-calendar-xmark','label' => 'إجازة'],
                        'document'   => ['color' => 'text-blue-600',    'bg' => 'bg-blue-50',    'icon' => 'fa-file-alt',      'label' => 'مستند'],
                        ];
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php $ac = $actConfig[$activity->type] ?? ['color'=>'text-gray-600','bg'=>'bg-gray-50','icon'=>'fa-circle','label'=>$activity->type]; ?>
                        <div class="activity-item">
                            <div class="activity-icon <?php echo e($ac['bg']); ?> <?php echo e($ac['color']); ?>">
                                <i class="fa-solid <?php echo e($ac['icon']); ?>"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm font-bold text-gray-800 mb-0.5"><?php echo e($activity->title); ?></p>
                                <p class="text-[11px] text-gray-500 leading-relaxed"><?php echo e($activity->description); ?></p>
                                <p class="text-[10px] text-gray-400 num-font mt-1">
                                    <i class="fa-regular fa-clock ml-1"></i>
                                    <?php echo e($activity->created_at->diffForHumans()); ?>

                                </p>
                            </div>
                            <span class="activity-badge <?php echo e($ac['bg']); ?> <?php echo e($ac['color']); ?>"><?php echo e($ac['label']); ?></span>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="flex flex-col items-center justify-center py-8 text-center">
                        <div class="w-14 h-14 rounded-xl bg-gray-50 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-clock-rotate-left text-2xl text-gray-200"></i>
                        </div>
                        <p class="font-bold text-gray-600 text-sm mb-1">لا توجد نشاطات حديثة</p>
                        <p class="text-xs text-gray-400">ستظهر هنا عند إضافة أي نشاط جديد</p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

        </div>

        
        <div class="admin-sidebar-col xl:col-span-1">

            
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-red-400 to-orange-500"></span>
                        تحتاج مراجعة
                    </h3>
                    <span class="text-sm font-extrabold num-font <?php echo e($pendingTotal > 0 ? 'text-red-500' : 'text-emerald-500'); ?>">
                        <?php echo e($pendingTotal); ?>

                    </span>
                </div>

                <div class="card-body space-y-2.5">
                    <div class="summary-row bg-orange-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-orange-100 text-orange-600">
                                <i class="fa-solid fa-calendar-xmark"></i>
                            </div>
                            <span class="text-xs text-gray-600">طلبات الإجازة المعلقة</span>
                        </div>
                        <span class="font-extrabold text-orange-600 num-font text-sm"><?php echo e($pendingLeaveRequests); ?></span>
                    </div>

                    <div class="summary-row bg-blue-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-blue-100 text-blue-600">
                                <i class="fa-solid fa-file-circle-exclamation"></i>
                            </div>
                            <span class="text-xs text-gray-600">مستندات معلقة</span>
                        </div>
                        <span class="font-extrabold text-blue-600 num-font text-sm"><?php echo e($pendingDocuments); ?></span>
                    </div>

                    <div class="summary-row bg-red-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-red-100 text-red-600">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>
                            <span class="text-xs text-gray-600">معاملات مالية معلقة</span>
                        </div>
                        <span class="font-extrabold text-red-600 num-font text-sm"><?php echo e($pendingTransactions); ?></span>
                    </div>
                </div>
            </div>

            
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-emerald-500 to-cyan-500"></span>
                        ملخص سريع
                    </h3>
                </div>

                <div class="card-body space-y-2.5">
                    <div class="summary-row bg-emerald-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-emerald-100 text-emerald-600">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>
                            <span class="text-xs text-gray-600">دورات الرواتب</span>
                        </div>
                        <span class="font-extrabold text-emerald-600 num-font text-sm"><?php echo e($totalPayrollRuns); ?></span>
                    </div>

                    <div class="summary-row bg-purple-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-purple-100 text-purple-600">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <span class="text-xs text-gray-600">نسبة الحضور</span>
                        </div>
                        <span class="font-extrabold text-purple-600 num-font text-sm"><?php echo e($attendanceRate); ?>%</span>
                    </div>

                    <div class="summary-row bg-cyan-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-cyan-100 text-cyan-600">
                                <i class="fa-solid fa-exchange-alt"></i>
                            </div>
                            <span class="text-xs text-gray-600">إجمالي المعاملات المالية</span>
                        </div>
                        <span class="font-extrabold text-cyan-600 num-font text-sm"><?php echo e($totalTransactions); ?></span>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>