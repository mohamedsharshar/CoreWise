<?php $__env->startSection('title', __('dashboard.hr_dashboard')); ?>
<?php $__env->startSection('page_title', __('dashboard.hr_dashboard')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .hr-page {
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
        box-shadow: 0 8px 20px rgba(0, 131, 143, 0.07);
        border-color: #d1ecee;
    }

    .quick-action::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #00838f, #00bcd4);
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
        color: #00838f;
    }

    /* ===== Pending Item ===== */
    .pending-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 18px;
        border-radius: 14px;
        border: 1px solid transparent;
        transition: all 0.25s ease;
    }

    .pending-item:hover {
        transform: translateX(-3px);
    }

    .pending-badge {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #fff;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(239, 68, 68, 0.25);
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

    /* ===== Calendar ===== */
    .cal-day {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .cal-day:hover {
        background: #f0fdfa;
        color: #00838f;
    }

    .cal-day.today {
        background: linear-gradient(135deg, #00838f 0%, #00acc1 100%);
        color: #fff;
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(0, 131, 143, 0.3);
    }

    /* ===== Summary Stat ===== */
    .summary-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-radius: 12px;
        transition: all 0.2s ease;
    }

    .summary-stat:hover {
        transform: translateX(-3px);
    }

    .summary-stat .ss-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    /* ===== Table ===== */
    .emp-tbl thead th {
        padding: 16px 22px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        white-space: nowrap;
        background: #fafbfc;
    }

    .emp-tbl tbody td {
        padding: 18px 22px;
        vertical-align: middle;
    }

    .emp-tbl tbody tr {
        transition: background 0.2s ease;
    }

    .emp-tbl tbody tr:hover {
        background: #f7fffe;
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
$recentEmployees = \App\Models\User::where('company_id', auth()->user()->company_id)
->orderBy('created_at', 'desc')
->limit(5)
->get();
?>

<div class="hr-page px-4 py-6">

    
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

        <div class="stat-card fade-in fade-in-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-semibold mb-2">إجمالي الموظفين</p>
                    <p class="number text-gray-800 num-font"><?php echo e($totalEmployees); ?></p>
                    <p class="text-xs text-gray-400 mt-2">موظف في الشركة</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-blue-500 to-blue-600 text-white">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <div class="stat-card fade-in fade-in-2">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-semibold mb-2">الموظفين النشطين</p>
                    <p class="number text-emerald-600 num-font"><?php echo e($activeEmployees); ?></p>
                    <p class="text-xs text-gray-400 mt-2"><?php echo e($activeRate); ?>% من الإجمالي</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-emerald-500 to-emerald-600 text-white">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>
        </div>

        <div class="stat-card fade-in fade-in-3">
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

        <div class="stat-card fade-in fade-in-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-semibold mb-2">في إجازة اليوم</p>
                    <p class="number text-orange-500 num-font"><?php echo e($onLeaveToday); ?></p>
                    <p class="text-xs text-gray-400 mt-2">موظف في إجازة</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-orange-400 to-orange-500 text-white">
                    <i class="fa-solid fa-umbrella-beach"></i>
                </div>
            </div>
        </div>

    </div>

    
    <div class="mb-8 fade-in fade-in-4">
        <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <span class="w-1 h-5 rounded-full bg-gradient-to-b from-teal-500 to-cyan-500 inline-block"></span>
            إجراءات سريعة
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            <a href="<?php echo e(route('dashboard.candidates')); ?>" class="quick-action">
                <div class="qa-icon bg-purple-100 text-purple-600">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div class="qa-info flex-1">
                    <h4>المرشحين</h4>
                    <p class="qa-num text-purple-600 num-font"><?php echo e($candidatesCount); ?></p>
                    <p class="qa-sub">مرشح نشط</p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>

            <a href="<?php echo e(route('hr.ats.index')); ?>" class="quick-action">
                <div class="qa-icon bg-indigo-100 text-indigo-600">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div class="qa-info flex-1">
                    <h4>نظام تتبع المتقدمين</h4>
                    <p class="qa-num text-indigo-600 num-font"><?php echo e(\App\Models\Applicant::where('company_id', auth()->user()->company_id)->count()); ?></p>
                    <p class="qa-sub">متقدم</p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>

            <a href="<?php echo e(route('hr.documents.index')); ?>" class="quick-action">
                <div class="qa-icon bg-blue-100 text-blue-600">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
                <div class="qa-info flex-1">
                    <h4>المستندات</h4>
                    <p class="qa-num text-blue-600 num-font"><?php echo e($documentsCount); ?></p>
                    <p class="qa-sub">مستند موظف</p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>

            <a href="<?php echo e(route('dashboard.attendance')); ?>" class="quick-action">
                <div class="qa-icon bg-teal-100 text-teal-600">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="qa-info flex-1">
                    <h4>الحضور والانصراف</h4>
                    <p class="qa-num text-teal-600 num-font"><?php echo e($presentToday); ?></p>
                    <p class="qa-sub">حاضر اليوم</p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>

            <a href="<?php echo e(route('dashboard.calendar')); ?>" class="quick-action">
                <div class="qa-icon bg-pink-100 text-pink-600">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <div class="qa-info flex-1">
                    <h4>الاجتماعات</h4>
                    <p class="qa-num text-pink-600 num-font"><?php echo e(\Carbon\Carbon::now()->format('d')); ?></p>
                    <p class="qa-sub"><?php echo e(\Carbon\Carbon::now()->locale('ar')->translatedFormat('F Y')); ?></p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('hr.payroll.transactions')): ?>
            <a href="<?php echo e(route('hr.payroll.transactions')); ?>" class="quick-action">
                <div class="qa-icon bg-emerald-100 text-emerald-600">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <div class="qa-info flex-1">
                    <h4>الرواتب</h4>
                    <p class="qa-sub" style="margin-top:4px;">إدارة الرواتب والمعاملات المالية</p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8 fade-in fade-in-5">

        
        <div class="lg:col-span-3">
            <div class="white-card h-full flex flex-col">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-blue-500 to-purple-500"></span>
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
                        'candidate' => ['color' => 'text-purple-600', 'bg' => 'bg-purple-50', 'icon' => 'fa-user-plus', 'label' => 'مرشح'],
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

        
        <div class="lg:col-span-2 flex flex-col gap-6">

            
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-red-400 to-orange-500"></span>
                        طلبات معلقة
                    </h3>
                    <span class="text-sm font-extrabold num-font <?php echo e(($pendingLeaveRequests + $pendingDocuments) > 0 ? 'text-red-500' : 'text-emerald-500'); ?>">
                        <?php echo e($pendingLeaveRequests + $pendingDocuments); ?>

                    </span>
                </div>
                <div class="card-body">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingLeaveRequests > 0 || $pendingDocuments > 0): ?>
                    <div class="space-y-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingLeaveRequests > 0): ?>
                        <a href="<?php echo e(route('dashboard.attendance')); ?>" class="pending-item bg-orange-50/70 border-orange-100 hover:border-orange-300 block">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center">
                                    <i class="fa-solid fa-calendar-xmark"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-sm text-gray-800">طلبات إجازة</p>
                                    <p class="text-xs text-gray-400">بانتظار المراجعة</p>
                                </div>
                            </div>
                            <span class="pending-badge"><?php echo e($pendingLeaveRequests); ?></span>
                        </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingDocuments > 0): ?>
                        <a href="<?php echo e(route('hr.documents.index')); ?>" class="pending-item bg-blue-50/70 border-blue-100 hover:border-blue-300 block">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <i class="fa-solid fa-file-circle-exclamation"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-sm text-gray-800">مستندات معلقة</p>
                                    <p class="text-xs text-gray-400">بانتظار المراجعة</p>
                                </div>
                            </div>
                            <span class="pending-badge" style="background:linear-gradient(135deg,#3b82f6,#2563eb);box-shadow:0 3px 10px rgba(59,130,246,0.25);"><?php echo e($pendingDocuments); ?></span>
                        </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="flex items-center gap-4 py-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-circle-check text-2xl text-emerald-400"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-700 text-sm">رائع! لا توجد طلبات معلقة</p>
                            <p class="text-xs text-gray-400 mt-0.5">جميع الطلبات تمت معالجتها</p>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div class="white-card">
                <div class="card-body" style="padding: 22px;">
                    <?php
                    $now = \Carbon\Carbon::now();
                    $monthAr = $now->locale('ar')->translatedFormat('F Y');
                    $startOfMonth = $now->copy()->startOfMonth();
                    $startDay = $startOfMonth->dayOfWeek;
                    $daysInMonth = $now->daysInMonth;
                    $today = $now->day;
                    ?>
                    <div class="flex items-center justify-between mb-5">
                        <button class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-lg transition">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                        <h3 class="font-bold text-gray-800 num-font text-sm"><?php echo e($monthAr); ?></h3>
                        <button class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-lg transition">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-7 gap-1 text-center mb-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['أح', 'إث', 'ثل', 'أر', 'خم', 'جم', 'سب']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <span class="text-[10px] text-gray-400 font-bold"><?php echo e($d); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <div class="grid grid-cols-7 gap-1 num-font place-items-center">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $startDay; $i++): ?>
                            <div>
                    </div>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($day = 1; $day <= $daysInMonth; $day++): ?>
                        <div class="cal-day <?php echo e($day == $today ? 'today' : ''); ?>"><?php echo e($day); ?>

                </div>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="white-card">
        <div class="card-body" style="padding: 22px;">
            <h3 class="font-bold text-gray-700 text-sm mb-4">ملخص سريع</h3>
            <div class="space-y-3">
                <div class="summary-stat bg-teal-50/60">
                    <div class="flex items-center gap-3">
                        <div class="ss-icon bg-teal-100 text-teal-600"><i class="fa-solid fa-chart-line"></i></div>
                        <span class="text-sm text-gray-600">نسبة الحضور</span>
                    </div>
                    <span class="font-extrabold text-teal-600 num-font text-base"><?php echo e($attendanceRate); ?>%</span>
                </div>
                <div class="summary-stat bg-orange-50/60">
                    <div class="flex items-center gap-3">
                        <div class="ss-icon bg-orange-100 text-orange-600"><i class="fa-solid fa-hourglass-half"></i></div>
                        <span class="text-sm text-gray-600">طلبات معلقة</span>
                    </div>
                    <span class="font-extrabold text-orange-600 num-font text-base"><?php echo e($pendingLeaveRequests + $pendingDocuments); ?></span>
                </div>
                <div class="summary-stat bg-blue-50/60">
                    <div class="flex items-center gap-3">
                        <div class="ss-icon bg-blue-100 text-blue-600"><i class="fa-solid fa-file-lines"></i></div>
                        <span class="text-sm text-gray-600">إجمالي المستندات</span>
                    </div>
                    <span class="font-extrabold text-blue-600 num-font text-base"><?php echo e($documentsCount); ?></span>
                </div>
                <div class="summary-stat bg-purple-50/60">
                    <div class="flex items-center gap-3">
                        <div class="ss-icon bg-purple-100 text-purple-600"><i class="fa-solid fa-user-tie"></i></div>
                        <span class="text-sm text-gray-600">المرشحين النشطين</span>
                    </div>
                    <span class="font-extrabold text-purple-600 num-font text-base"><?php echo e($candidatesCount); ?></span>
                </div>
            </div>
        </div>
    </div>

</div>

</div>


<div class="white-card fade-in fade-in-5">
    <div class="card-header">
        <h3>
            <span class="dot bg-gradient-to-b from-teal-500 to-cyan-500"></span>
            أحدث الموظفين
        </h3>
        <a href="#" class="text-sm font-bold text-teal-600 hover:text-teal-800 transition flex items-center gap-1.5 group">
            عرض الكل
            <i class="fa-solid fa-arrow-left text-xs group-hover:-translate-x-1 transition-transform"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-right emp-tbl">
            <thead>
                <tr>
                    <th class="text-center">إجراءات</th>
                    <th class="text-center">الحالة</th>
                    <th class="text-center">تاريخ الانضمام</th>
                    <th class="text-center">القسم</th>
                    <th class="text-center">الوظيفة</th>
                    <th class="text-right">الموظف</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <tr class="group">
                    <td class="text-center">
                        <div class="flex items-center justify-center gap-2 opacity-30 group-hover:opacity-100 transition">
                            <a href="#" class="text-teal-600 hover:bg-teal-50 p-2 rounded-lg transition">
                                <i class="fa-regular fa-pen-to-square text-sm"></i>
                            </a>
                            <button class="text-red-400 hover:bg-red-50 p-2 rounded-lg transition">
                                <i class="fa-regular fa-trash-can text-sm"></i>
                            </button>
                        </div>
                    </td>
                    <td class="text-center">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($emp->employment_status == 'active'): ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            نشط
                        </span>
                        <?php else: ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-gray-50 text-gray-500 border border-gray-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                            غير نشط
                        </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td class="text-center text-sm text-gray-400 num-font"><?php echo e($emp->created_at->format('d M Y')); ?></td>
                    <td class="text-center text-sm text-gray-600 font-medium"><?php echo e($emp->department ?? 'غير محدد'); ?></td>
                    <td class="text-center">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold text-blue-600 bg-blue-50">
                            <i class="fa-solid fa-briefcase text-[10px]"></i>
                            <?php echo e($emp->job_title ?? 'موظف'); ?>

                        </span>
                    </td>
                    <td class="text-right">
                        <div class="flex items-center justify-end gap-3">
                            <div>
                                <p class="text-sm font-bold text-gray-800"><?php echo e($emp->name); ?></p>
                                <p class="text-xs text-gray-400 num-font"><?php echo e($emp->email); ?></p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-400 to-teal-600 text-white flex items-center justify-center font-bold text-xs flex-shrink-0 shadow-sm">
                                <?php echo e(strtoupper(mb_substr($emp->name, 0, 2))); ?>

                            </div>
                        </div>
                    </td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mb-3">
                                <i class="fa-solid fa-users text-3xl text-gray-200"></i>
                            </div>
                            <p class="text-sm text-gray-500 font-medium">لا يوجد موظفين بعد</p>
                            <p class="text-xs text-gray-400 mt-1">ابدأ بإضافة موظفين جدد</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentEmployees->count() > 0): ?>
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/30">
        <span class="text-xs text-gray-400 font-medium">عرض <?php echo e($recentEmployees->count()); ?> من أصل <?php echo e($totalEmployees); ?> موظف</span>
        <div class="flex gap-1">
            <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400 hover:border-teal-500 hover:text-teal-600 transition text-xs">
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </button>
            <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-teal-600 text-white font-bold text-xs shadow-md">1</button>
            <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400 hover:border-teal-500 hover:text-teal-600 transition text-xs">
                <i class="fa-solid fa-chevron-left text-[10px]"></i>
            </button>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/dashboard.blade.php ENDPATH**/ ?>