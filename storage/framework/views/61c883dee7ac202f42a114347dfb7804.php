

<?php $__env->startSection('title', 'لوحة تحكم المدير'); ?>
<?php $__env->startSection('page_title', 'لوحة تحكم المدير'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .admin-page {
        width: 100%;
    }

    /* ===== Stat Card ===== */
    .stat-card {
        background: #fff;
        border-radius: 18px;
        padding: 28px 24px;
        border: 1px solid #eef2f7;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.06);
    }

    .stat-card .icon-box {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stat-card .number {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.5px;
    }

    /* ===== White Card ===== */
    .white-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #eef2f7;
        overflow: hidden;
    }

    .card-header {
        padding: 22px 26px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f5f7fa;
    }

    .card-header h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header h3 .dot {
        width: 4px;
        height: 20px;
        border-radius: 3px;
    }

    .card-body {
        padding: 22px 26px;
    }

    /* ===== Quick Action ===== */
    .quick-action {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #fff;
        border: 1px solid #eef2f7;
        border-radius: 16px;
        padding: 20px 22px;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .quick-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.1);
        border-color: #e9d5ff;
    }

    .quick-action::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #8b5cf6, #a78bfa);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .quick-action:hover::before {
        transform: scaleX(1);
    }

    .quick-action .qa-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .quick-action:hover .qa-icon {
        transform: scale(1.1);
    }

    .quick-action .qa-info h4 {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 2px;
    }

    .quick-action .qa-num {
        font-size: 1.4rem;
        font-weight: 800;
        line-height: 1;
    }

    .quick-action .qa-sub {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 2px;
    }

    .quick-action .arrow {
        margin-right: auto;
        color: #d1d5db;
        font-size: 14px;
        transition: transform 0.3s ease;
    }

    .quick-action:hover .arrow {
        transform: translateX(-4px);
        color: #8b5cf6;
    }

    /* ===== Activity ===== */
    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 14px 0;
        position: relative;
    }

    .activity-item:not(:last-child) {
        border-bottom: 1px solid #f8fafc;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 14px;
    }

    .activity-badge {
        padding: 3px 10px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 700;
        flex-shrink: 0;
    }

    /* ===== Animations ===== */
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        opacity: 0;
    }

    .fade-in-1 {
        animation-delay: 0.05s;
    }

    .fade-in-2 {
        animation-delay: 0.1s;
    }

    .fade-in-3 {
        animation-delay: 0.15s;
    }

    .fade-in-4 {
        animation-delay: 0.2s;
    }

    .fade-in-5 {
        animation-delay: 0.25s;
    }

    /* ===== Scrollbar ===== */
    .nice-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .nice-scroll::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 5px;
    }

    .nice-scroll {
        scrollbar-width: thin;
        scrollbar-color: #e2e8f0 transparent;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
$attendanceRate = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100) : 0;
$activeRate = $totalEmployees > 0 ? round(($activeEmployees / $totalEmployees) * 100) : 0;
?>

<div class="admin-page px-4 py-6">

    
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

        <div class="stat-card fade-in fade-in-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-semibold mb-2">إجمالي الموظفين</p>
                    <p class="number text-gray-800 num-font"><?php echo e($totalEmployees); ?></p>
                    <p class="text-xs text-gray-400 mt-2">موظف في الشركة</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-purple-500 to-purple-600 text-white">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <div class="stat-card fade-in fade-in-2">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-semibold mb-2">حاضر اليوم</p>
                    <p class="number text-teal-600 num-font"><?php echo e($presentToday); ?></p>
                    <p class="text-xs text-gray-400 mt-2"><?php echo e($attendanceRate); ?>% نسبة الحضور</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-teal-500 to-teal-600 text-white">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
            </div>
        </div>

        <div class="stat-card fade-in fade-in-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-semibold mb-2">الرواتب هذا الشهر</p>
                    <p class="number text-emerald-600 num-font"><?php echo e(number_format($currentMonthPayroll, 0)); ?></p>
                    <p class="text-xs text-gray-400 mt-2">جنيه مصري</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-emerald-500 to-emerald-600 text-white">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <div class="stat-card fade-in fade-in-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-semibold mb-2">طلبات معلقة</p>
                    <p class="number text-orange-500 num-font"><?php echo e($pendingLeaveRequests + $pendingDocuments); ?></p>
                    <p class="text-xs text-gray-400 mt-2">بانتظار المراجعة</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-orange-400 to-orange-500 text-white">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
        </div>

    </div>

    
    <div class="mb-8 fade-in fade-in-4">
        <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <span class="w-1 h-5 rounded-full bg-gradient-to-b from-purple-500 to-violet-500 inline-block"></span>
            إجراءات المدير السريعة
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            <a href="<?php echo e(route('admin.attendance.management')); ?>" class="quick-action">
                <div class="qa-icon bg-teal-100 text-teal-600">
                    <i class="fa-solid fa-clipboard-user"></i>
                </div>
                <div class="qa-info flex-1">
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
                <div class="qa-info flex-1">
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
                <div class="qa-info flex-1">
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
                <div class="qa-info flex-1">
                    <h4>ساعات إضافية</h4>
                    <p class="qa-sub" style="margin-top:4px;">إدارة الساعات الإضافية</p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>

            <a href="<?php echo e(route('admin.payroll.calculate')); ?>" class="quick-action">
                <div class="qa-icon bg-purple-100 text-purple-600">
                    <i class="fa-solid fa-calculator"></i>
                </div>
                <div class="qa-info flex-1">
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
                <div class="qa-info flex-1">
                    <h4>دورات الرواتب</h4>
                    <p class="qa-num text-pink-600 num-font"><?php echo e($totalPayrollRuns); ?></p>
                    <p class="qa-sub">دورة</p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>

        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8 fade-in fade-in-5">

        
        <div class="lg:col-span-2">
            <div class="white-card h-full flex flex-col">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-purple-500 to-violet-500"></span>
                        النشاطات الأخيرة
                    </h3>
                    <span class="text-xs font-semibold text-gray-400 bg-gray-50 px-3 py-1.5 rounded-full">آخر 7 أيام</span>
                </div>
                <div class="card-body flex-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentActivities->count() > 0): ?>
                    <div class="max-h-[440px] overflow-y-auto nice-scroll">
                        <?php
                        $actConfig = [
                        'attendance' => ['color' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'icon' => 'fa-clock', 'label' => 'حضور'],
                        'leave' => ['color' => 'text-orange-600', 'bg' => 'bg-orange-50', 'icon' => 'fa-calendar-xmark', 'label' => 'إجازة'],
                        'document' => ['color' => 'text-blue-600', 'bg' => 'bg-blue-50', 'icon' => 'fa-file-alt', 'label' => 'مستند'],
                        ];
                        ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php $ac = $actConfig[$activity->type] ?? ['color'=>'text-gray-600','bg'=>'bg-gray-50','icon'=>'fa-circle','label'=>$activity->type]; ?>
                        <div class="activity-item">
                            <div class="activity-icon <?php echo e($ac['bg']); ?> <?php echo e($ac['color']); ?>">
                                <i class="fa-solid <?php echo e($ac['icon']); ?>"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-800 mb-0.5"><?php echo e($activity->title); ?></p>
                                <p class="text-xs text-gray-500 leading-relaxed"><?php echo e($activity->description); ?></p>
                                <p class="text-xs text-gray-400 num-font mt-1.5">
                                    <i class="fa-regular fa-clock ml-1"></i>
                                    <?php echo e($activity->created_at->diffForHumans()); ?>

                                </p>
                            </div>
                            <span class="activity-badge <?php echo e($ac['bg']); ?> <?php echo e($ac['color']); ?>"><?php echo e($ac['label']); ?></span>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="flex flex-col items-center justify-center py-16">
                        <div class="w-20 h-20 rounded-2xl bg-gray-50 flex items-center justify-center mb-4">
                            <i class="fa-solid fa-clock-rotate-left text-4xl text-gray-200"></i>
                        </div>
                        <p class="font-bold text-gray-600 mb-1">لا توجد نشاطات حديثة</p>
                        <p class="text-sm text-gray-400">ستظهر النشاطات هنا عند إجراء أي عمليات</p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-1">
            <div class="white-card">
                <div class="card-body" style="padding: 22px;">
                    <h3 class="font-bold text-gray-700 text-sm mb-4">ملخص سريع</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-purple-50/60 rounded-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center">
                                    <i class="fa-solid fa-users text-sm"></i>
                                </div>
                                <span class="text-sm text-gray-600">إجمالي الموظفين</span>
                            </div>
                            <span class="font-extrabold text-purple-600 num-font text-base"><?php echo e($totalEmployees); ?></span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-teal-50/60 rounded-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-teal-100 text-teal-600 flex items-center justify-center">
                                    <i class="fa-solid fa-chart-line text-sm"></i>
                                </div>
                                <span class="text-sm text-gray-600">نسبة الحضور</span>
                            </div>
                            <span class="font-extrabold text-teal-600 num-font text-base"><?php echo e($attendanceRate); ?>%</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-emerald-50/60 rounded-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                    <i class="fa-solid fa-money-bill-wave text-sm"></i>
                                </div>
                                <span class="text-sm text-gray-600">دورات الرواتب</span>
                            </div>
                            <span class="font-extrabold text-emerald-600 num-font text-base"><?php echo e($totalPayrollRuns); ?></span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-blue-50/60 rounded-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <i class="fa-solid fa-exchange-alt text-sm"></i>
                                </div>
                                <span class="text-sm text-gray-600">المعاملات المالية</span>
                            </div>
                            <span class="font-extrabold text-blue-600 num-font text-base"><?php echo e($totalTransactions); ?></span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-orange-50/60 rounded-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                                    <i class="fa-solid fa-hourglass-half text-sm"></i>
                                </div>
                                <span class="text-sm text-gray-600">طلبات معلقة</span>
                            </div>
                            <span class="font-extrabold text-orange-600 num-font text-base"><?php echo e($pendingLeaveRequests + $pendingDocuments); ?></span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-red-50/60 rounded-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                                    <i class="fa-solid fa-file-invoice text-sm"></i>
                                </div>
                                <span class="text-sm text-gray-600">معاملات معلقة</span>
                            </div>
                            <span class="font-extrabold text-red-600 num-font text-base"><?php echo e($pendingTransactions); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>