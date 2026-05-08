<?php $__env->startSection('title', __('dashboard.hr_dashboard')); ?>
<?php $__env->startSection('page_title', __('dashboard.hr_dashboard')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .hr-page {
        width: 100%;
    }

    .hr-dashboard-compact {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .hr-dashboard-compact .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 16px;
        border: 1px solid #e9eff5;
        transition: all 0.22s ease;
    }

    .hr-dashboard-compact .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
    }

    .hr-dashboard-compact .icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .hr-dashboard-compact .number {
        font-size: 1.7rem;
        line-height: 1;
        font-weight: 800;
    }

    .hr-dashboard-compact .white-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e9eff5;
        overflow: hidden;
    }

    .hr-dashboard-compact .card-header {
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f1f5f9;
    }

    .hr-dashboard-compact .card-header h3 {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        font-size: 0.95rem;
        font-weight: 800;
        color: #1e293b;
    }

    .hr-dashboard-compact .card-header h3 .dot {
        width: 4px;
        height: 18px;
        border-radius: 999px;
    }

    .hr-dashboard-compact .card-body {
        padding: 12px 16px;
    }

    .hr-dashboard-compact .quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid #e9eff5;
        background: #fff;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .hr-dashboard-compact .quick-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 7px 20px rgba(13, 148, 136, 0.08);
        border-color: #d3ecee;
    }

    .hr-dashboard-compact .quick-action .qa-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .hr-dashboard-compact .quick-action .qa-info h4 {
        margin: 0 0 2px;
        font-size: 0.8rem;
        color: #334155;
        font-weight: 800;
    }

    .hr-dashboard-compact .quick-action .qa-num {
        margin: 0;
        font-size: 1.2rem;
        line-height: 1;
        font-weight: 800;
    }

    .hr-dashboard-compact .quick-action .qa-sub {
        margin: 2px 0 0;
        font-size: 0.68rem;
        color: #94a3b8;
    }

    .hr-dashboard-compact .quick-action .arrow {
        margin-right: auto;
        color: #cbd5e1;
        font-size: 13px;
    }

    .hr-dashboard-compact .compact-scroll {
        max-height: 290px;
        overflow-y: auto;
    }

    .hr-dashboard-compact .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 0;
    }

    .hr-dashboard-compact .activity-item:not(:last-child) {
        border-bottom: 1px solid #f8fafc;
    }

    .hr-dashboard-compact .activity-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }

    .hr-dashboard-compact .activity-badge {
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .hr-dashboard-compact .pending-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 12px;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }

    .hr-dashboard-compact .pending-item:hover {
        transform: translateY(-1px);
    }

    .hr-dashboard-compact .pending-badge {
        min-width: 26px;
        height: 26px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 8px;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.28);
    }

    .hr-dashboard-compact .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
    }

    .hr-dashboard-compact .summary-row .ss-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 12px;
    }

    .hr-dashboard-compact .employees-table-wrap {
        max-height: 330px;
        overflow: auto;
    }

    .hr-dashboard-compact .emp-tbl thead th {
        padding: 11px 14px;
        font-size: 0.7rem;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        white-space: nowrap;
        background: #fafbfc;
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .hr-dashboard-compact .emp-tbl tbody td {
        padding: 10px 14px;
        vertical-align: middle;
    }

    .hr-dashboard-compact .nice-scroll::-webkit-scrollbar {
        width: 5px;
        height: 6px;
    }

    .hr-dashboard-compact .nice-scroll::-webkit-scrollbar-thumb {
        background: #d8e2ec;
        border-radius: 8px;
    }

    .hr-dashboard-compact .nice-scroll {
        scrollbar-width: thin;
        scrollbar-color: #d8e2ec transparent;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
$attendanceRate = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100) : 0;
$activeRate = $totalEmployees > 0 ? round(($activeEmployees / $totalEmployees) * 100) : 0;
$pendingTotal = $pendingLeaveRequests + $pendingDocuments;
$recentEmployees = \App\Models\User::where('company_id', auth()->user()->company_id)
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();
?>

<div class="hr-page hr-dashboard-compact px-2 sm:px-3 py-2">

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3">
        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">إجمالي الموظفين</p>
                    <p class="number text-gray-800 num-font"><?php echo e($totalEmployees); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1">داخل الشركة</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-blue-500 to-blue-600 text-white">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">الموظفين النشطين</p>
                    <p class="number text-emerald-600 num-font"><?php echo e($activeEmployees); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1"><?php echo e($activeRate); ?>% من الإجمالي</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-emerald-500 to-emerald-600 text-white">
                    <i class="fa-solid fa-user-check"></i>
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
                    <p class="text-[11px] text-gray-500 font-bold mb-1">في إجازة اليوم</p>
                    <p class="number text-orange-500 num-font"><?php echo e($onLeaveToday); ?></p>
                    <p class="text-[10px] text-gray-400 mt-1">موظف</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-orange-400 to-orange-500 text-white">
                    <i class="fa-solid fa-umbrella-beach"></i>
                </div>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-sm font-extrabold text-gray-800 mb-2.5 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-gradient-to-b from-teal-500 to-cyan-500 inline-block"></span>
            اختصارات سريعة
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
            <a href="<?php echo e(route('dashboard.candidates')); ?>" class="quick-action">
                <div class="qa-icon bg-purple-100 text-purple-600">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div class="qa-info flex-1 min-w-0">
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
                <div class="qa-info flex-1 min-w-0">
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
                <div class="qa-info flex-1 min-w-0">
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
                <div class="qa-info flex-1 min-w-0">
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
                <div class="qa-info flex-1 min-w-0">
                    <h4>الاجتماعات</h4>
                    <p class="qa-num text-pink-600 num-font"><?php echo e(\Carbon\Carbon::now()->format('d')); ?></p>
                    <p class="qa-sub"><?php echo e(\Carbon\Carbon::now()->locale('ar')->translatedFormat('F Y')); ?></p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('admin.payroll.transactions')): ?>
            <a href="<?php echo e(route('admin.payroll.transactions')); ?>" class="quick-action">
                <div class="qa-icon bg-emerald-100 text-emerald-600">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <div class="qa-info flex-1 min-w-0">
                    <h4>الرواتب</h4>
                    <p class="qa-sub" style="margin-top: 4px;">إدارة الرواتب والمعاملات</p>
                </div>
                <i class="fa-solid fa-arrow-left arrow"></i>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-3">
        <div class="xl:col-span-2 white-card">
            <div class="card-header">
                <h3>
                    <span class="dot bg-gradient-to-b from-blue-500 to-purple-500"></span>
                    النشاطات الأخيرة
                </h3>
                <span class="text-[11px] font-bold text-gray-400 bg-gray-50 px-2.5 py-1 rounded-full">آخر 7 أيام</span>
            </div>

            <div class="card-body">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentActivities->count() > 0): ?>
                <div class="compact-scroll nice-scroll">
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

        <div class="xl:col-span-1 flex flex-col gap-3">
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-red-400 to-orange-500"></span>
                        طلبات معلقة
                    </h3>
                    <span class="text-sm font-extrabold num-font <?php echo e($pendingTotal > 0 ? 'text-red-500' : 'text-emerald-500'); ?>"><?php echo e($pendingTotal); ?></span>
                </div>

                <div class="card-body">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingTotal > 0): ?>
                    <div class="space-y-2.5">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingLeaveRequests > 0): ?>
                        <a href="<?php echo e(route('dashboard.attendance')); ?>" class="pending-item bg-orange-50/70 border-orange-100 hover:border-orange-300 block">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                                    <i class="fa-solid fa-calendar-xmark text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-xs text-gray-800">طلبات إجازة</p>
                                    <p class="text-[10px] text-gray-400">بانتظار المراجعة</p>
                                </div>
                            </div>
                            <span class="pending-badge"><?php echo e($pendingLeaveRequests); ?></span>
                        </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingDocuments > 0): ?>
                        <a href="<?php echo e(route('hr.documents.index')); ?>" class="pending-item bg-blue-50/70 border-blue-100 hover:border-blue-300 block">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <i class="fa-solid fa-file-circle-exclamation text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-xs text-gray-800">مستندات معلقة</p>
                                    <p class="text-[10px] text-gray-400">بانتظار المراجعة</p>
                                </div>
                            </div>
                            <span class="pending-badge" style="background: linear-gradient(135deg, #3b82f6, #2563eb); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.28);"><?php echo e($pendingDocuments); ?></span>
                        </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="flex items-center gap-3 py-2">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-circle-check text-emerald-400"></i>
                        </div>
                        <div>
                            <p class="font-bold text-xs text-gray-700">لا توجد طلبات معلقة</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">كل الطلبات تمت مراجعتها</p>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-teal-500 to-cyan-500"></span>
                        ملخص سريع
                    </h3>
                </div>

                <div class="card-body space-y-2.5">
                    <div class="summary-row bg-teal-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-teal-100 text-teal-600"><i class="fa-solid fa-chart-line"></i></div>
                            <span class="text-xs text-gray-600">نسبة الحضور</span>
                        </div>
                        <span class="font-extrabold text-teal-600 num-font text-sm"><?php echo e($attendanceRate); ?>%</span>
                    </div>

                    <div class="summary-row bg-blue-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-blue-100 text-blue-600"><i class="fa-solid fa-file-lines"></i></div>
                            <span class="text-xs text-gray-600">إجمالي المستندات</span>
                        </div>
                        <span class="font-extrabold text-blue-600 num-font text-sm"><?php echo e($documentsCount); ?></span>
                    </div>

                    <div class="summary-row bg-purple-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-purple-100 text-purple-600"><i class="fa-solid fa-user-tie"></i></div>
                            <span class="text-xs text-gray-600">المرشحين النشطين</span>
                        </div>
                        <span class="font-extrabold text-purple-600 num-font text-sm"><?php echo e($candidatesCount); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="white-card">
        <div class="card-header">
            <h3>
                <span class="dot bg-gradient-to-b from-teal-500 to-cyan-500"></span>
                أحدث الموظفين
            </h3>
            <a href="#" class="text-[11px] font-bold text-teal-600 hover:text-teal-800 transition">عرض الكل</a>
        </div>

        <div class="employees-table-wrap nice-scroll">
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
                    <tr class="group hover:bg-[#f8fffe]">
                        <td class="text-center">
                            <div class="flex items-center justify-center gap-1.5 opacity-40 group-hover:opacity-100 transition">
                                <a href="#" class="text-teal-600 hover:bg-teal-50 p-1.5 rounded-md transition">
                                    <i class="fa-regular fa-pen-to-square text-xs"></i>
                                </a>
                                <button class="text-red-400 hover:bg-red-50 p-1.5 rounded-md transition">
                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </td>

                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($emp->employment_status == 'active'): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                نشط
                            </span>
                            <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-50 text-gray-500 border border-gray-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                غير نشط
                            </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>

                        <td class="text-center text-[11px] text-gray-400 num-font"><?php echo e($emp->created_at->format('d M Y')); ?></td>
                        <td class="text-center text-xs text-gray-600 font-medium"><?php echo e($emp->department ?? 'غير محدد'); ?></td>

                        <td class="text-center">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold text-blue-600 bg-blue-50">
                                <i class="fa-solid fa-briefcase text-[9px]"></i>
                                <?php echo e($emp->job_title ?? 'موظف'); ?>

                            </span>
                        </td>

                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2.5">
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-gray-800"><?php echo e($emp->name); ?></p>
                                    <p class="text-[10px] text-gray-400 num-font"><?php echo e($emp->email); ?></p>
                                </div>
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-teal-400 to-teal-600 text-white flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                                    <?php echo e(strtoupper(mb_substr($emp->name, 0, 2))); ?>

                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center mb-2.5">
                                    <i class="fa-solid fa-users text-xl text-gray-200"></i>
                                </div>
                                <p class="text-xs text-gray-500 font-medium">لا يوجد موظفين بعد</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/hr/dashboard.blade.php ENDPATH**/ ?>