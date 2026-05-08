<?php $__env->startSection('title', __('pages.reports.title')); ?>
<?php $__env->startSection('page_title', __('pages.reports.title')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .reports-shell {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .reports-hero {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        padding: 1.5rem;
        color: #f8fafc;
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.16), transparent 34%),
            linear-gradient(135deg, #0b2239 0%, #0b4d63 52%, #0d8d98 100%);
        box-shadow: 0 24px 60px rgba(11, 34, 57, 0.22);
    }

    .reports-hero::after {
        content: '';
        position: absolute;
        inset-inline-end: -70px;
        inset-block-end: -90px;
        width: 210px;
        height: 210px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
    }

    .reports-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfd 100%);
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 26px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
    }

    .reports-metric {
        border-radius: 22px;
        border: 1px solid rgba(226, 232, 240, 0.95);
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfd 100%);
        padding: 1.1rem;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
    }

    .reports-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .reports-admin-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .reports-admin-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }

    .reports-admin-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.14);
    }

    .reports-admin-btn--csv {
        background: #eef2ff;
        color: #4338ca;
        border-color: #c7d2fe;
    }

    .reports-admin-btn--pdf {
        background: #ecfeff;
        color: #0e7490;
        border-color: #a5f3fc;
    }

    .reports-admin-btn--print {
        background: #fef9c3;
        color: #854d0e;
        border-color: #fde68a;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $exportParams = [
        'month' => $month,
        'scope' => $reportScope ?? 'employees',
    ];
    if (($reportScope ?? '') === 'user' && !empty($reportUserId)) {
        $exportParams['user_id'] = $reportUserId;
    }
?>

<div class="reports-shell">
    <section class="reports-hero">
        <div class="relative z-10 flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
            <div class="max-w-3xl">
                <div class="reports-pill mb-3">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span><?php echo e(__('pages.reports.filters_caption')); ?></span>
                </div>
                <h1 class="text-3xl font-black sm:text-4xl"><?php echo e(__('pages.reports.title')); ?></h1>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-100/90 sm:text-base">
                    <?php echo e(__('pages.reports.subtitle')); ?>

                </p>
            </div>

            <form method="GET" class="flex flex-col gap-3 rounded-3xl bg-white/10 p-4 backdrop-blur sm:flex-row sm:items-end">
                <label class="flex flex-col gap-2 text-sm font-semibold text-white">
                    <span><?php echo e(__('pages.reports.month_label')); ?></span>
                    <input
                        type="month"
                        name="month"
                        value="<?php echo e($month); ?>"
                        class="min-w-[220px] rounded-2xl border border-white/15 bg-white/90 px-4 py-3 text-slate-900 shadow-sm focus:border-white focus:outline-none focus:ring-2 focus:ring-white/30"
                    >
                </label>
                <button type="submit" class="rounded-2xl bg-white px-5 py-3 text-sm font-bold text-[#0b4d63] transition hover:bg-slate-100">
                    <?php echo e(__('pages.reports.apply')); ?>

                </button>
            </form>
        </div>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($canManageReports)): ?>
        <section class="reports-card p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-900">إدارة تقارير الحضور</h2>
                    <p class="mt-1 text-sm text-slate-500">اختار نطاق التقرير وحدد الشهر علشان تنزله أو تطبعه.</p>
                </div>
            </div>

            <form method="GET" action="<?php echo e(route('dashboard.reports')); ?>" class="mt-5 grid gap-4 md:grid-cols-4 md:items-end">
                <label class="flex flex-col gap-2 text-sm font-semibold text-slate-600">
                    الشهر
                    <input
                        type="month"
                        name="month"
                        value="<?php echo e($month); ?>"
                        class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-slate-900 shadow-sm focus:border-slate-300 focus:outline-none"
                    >
                </label>

                <label class="flex flex-col gap-2 text-sm font-semibold text-slate-600">
                    نطاق التقرير
                    <select
                        name="scope"
                        id="admin-report-scope"
                        class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-slate-900 shadow-sm focus:border-slate-300 focus:outline-none"
                    >
                        <option value="employees" <?php echo e(($reportScope ?? 'employees') === 'employees' ? 'selected' : ''); ?>>كل الموظفين</option>
                        <option value="hr" <?php echo e(($reportScope ?? '') === 'hr' ? 'selected' : ''); ?>>كل HR</option>
                        <option value="user" <?php echo e(($reportScope ?? '') === 'user' ? 'selected' : ''); ?>>موظف/HR محدد</option>
                    </select>
                </label>

                <label id="admin-report-user" class="flex flex-col gap-2 text-sm font-semibold text-slate-600">
                    اختيار موظف
                    <select
                        name="user_id"
                        class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-slate-900 shadow-sm focus:border-slate-300 focus:outline-none"
                    >
                        <option value="">اختر موظف</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $reportUsers ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reportUser): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($reportUser->id); ?>" <?php echo e((string) ($reportUserId ?? '') === (string) $reportUser->id ? 'selected' : ''); ?>>
                                <?php echo e($reportUser->name); ?><?php echo e($reportUser->job_title ? ' - ' . $reportUser->job_title : ''); ?>

                            </option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </label>

                <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-slate-800">
                    تحديث التقرير
                </button>
            </form>

            <div class="reports-admin-actions mt-5">
                <a href="<?php echo e(route('dashboard.reports.attendance.export', array_merge($exportParams, ['format' => 'csv']))); ?>" class="reports-admin-btn reports-admin-btn--csv">
                    <i class="fa-solid fa-file-csv"></i>
                    تحميل CSV
                </a>
                <a href="<?php echo e(route('dashboard.reports.attendance.export', array_merge($exportParams, ['format' => 'pdf']))); ?>" class="reports-admin-btn reports-admin-btn--pdf">
                    <i class="fa-solid fa-file-pdf"></i>
                    تحميل PDF
                </a>
                <a href="<?php echo e(route('dashboard.reports.attendance.print', $exportParams)); ?>" target="_blank" class="reports-admin-btn reports-admin-btn--print">
                    <i class="fa-solid fa-print"></i>
                    طباعة
                </a>
            </div>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <article class="reports-metric">
            <p class="text-sm font-semibold text-slate-500"><?php echo e(__('pages.reports.summary.employees')); ?></p>
            <p class="mt-3 text-3xl font-black text-slate-900"><?php echo e(number_format($overview['active_employees'])); ?></p>
            <p class="mt-2 text-sm text-slate-500">
                <?php echo e(__('pages.reports.total_employees')); ?>: <?php echo e(number_format($overview['total_employees'])); ?>

                • <?php echo e(__('pages.reports.new_hires')); ?>: <?php echo e(number_format($overview['new_hires'])); ?>

            </p>
        </article>

        <article class="reports-metric">
            <p class="text-sm font-semibold text-slate-500"><?php echo e(__('pages.reports.summary.attendance_rate')); ?></p>
            <p class="mt-3 text-3xl font-black text-slate-900"><?php echo e(number_format($overview['attendance_rate'], 1)); ?>%</p>
            <p class="mt-2 text-sm text-slate-500">
                <?php echo e(__('pages.reports.present_days')); ?>: <?php echo e(number_format($attendanceMetrics['present_days'])); ?>

                • <?php echo e(__('pages.reports.working_days')); ?>: <?php echo e(number_format($overview['working_days'])); ?>

            </p>
        </article>

        <article class="reports-metric">
            <p class="text-sm font-semibold text-slate-500"><?php echo e(__('pages.reports.summary.leave_days')); ?></p>
            <p class="mt-3 text-3xl font-black text-slate-900"><?php echo e(number_format($overview['approved_leave_days'], 1)); ?></p>
            <p class="mt-2 text-sm text-slate-500">
                <?php echo e(__('pages.reports.pending_requests')); ?>: <?php echo e(number_format($leaveMetrics['pending_requests'])); ?>

                • <?php echo e(__('pages.reports.approved_requests')); ?>: <?php echo e(number_format($leaveMetrics['approved_requests'])); ?>

            </p>
        </article>

        <article class="reports-metric">
            <p class="text-sm font-semibold text-slate-500"><?php echo e(__('pages.reports.summary.completion_rate')); ?></p>
            <p class="mt-3 text-3xl font-black text-slate-900"><?php echo e(number_format($overview['task_completion_rate'], 1)); ?>%</p>
            <p class="mt-2 text-sm text-slate-500">
                <?php echo e(__('pages.reports.open_tasks_label')); ?>: <?php echo e(number_format($taskMetrics['open_tasks'])); ?>

                • <?php echo e(__('pages.reports.overdue_tasks')); ?>: <?php echo e(number_format($taskMetrics['overdue_tasks'])); ?>

            </p>
        </article>
    </section>

    <section class="reports-card p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-slate-900">معلومات التقرير</h2>
                <p class="mt-1 text-sm text-slate-500">ملخص سريع للشهر المحدد.</p>
            </div>
        </div>
        <?php
            $scopeLabel = ($reportScope ?? 'employees') === 'hr'
                ? 'كل HR'
                : (($reportScope ?? 'employees') === 'user' ? 'موظف محدد' : 'كل الموظفين');
            $reportMonthLabel = \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y');
        ?>
        <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">الشهر</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font"><?php echo e($reportMonthLabel); ?></p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">نطاق التقرير</p>
                <p class="mt-2 text-lg font-black text-slate-900"><?php echo e($scopeLabel); ?></p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">الموظفون النشطون</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font"><?php echo e(number_format($overview['active_employees'])); ?></p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">أيام العمل</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font"><?php echo e(number_format($overview['working_days'])); ?></p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">نسبة الحضور</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font"><?php echo e(number_format($overview['attendance_rate'], 1)); ?>%</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">الحضور / التأخير / الغياب</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font">
                    <?php echo e(number_format($attendanceMetrics['present_days'])); ?> / <?php echo e(number_format($attendanceMetrics['late_days'])); ?> / <?php echo e(number_format($attendanceMetrics['absent_days'])); ?>

                </p>
            </div>
        </div>
    </section>

    <section class="reports-card p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-slate-900"><?php echo e(__('pages.reports.sections.attendance')); ?></h2>
                <p class="mt-1 text-sm text-slate-500"><?php echo e(__('pages.reports.attendance_caption')); ?></p>
            </div>
            <div class="rounded-2xl bg-[#eef9fb] px-4 py-2 text-sm font-bold text-[#0b7d88]">
                <?php echo e(__('pages.reports.average_hours')); ?>: <?php echo e(number_format($attendanceMetrics['average_hours'], 1)); ?>

            </div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-2xl bg-emerald-50 p-4">
                <p class="text-sm font-semibold text-emerald-700"><?php echo e(__('pages.reports.present_days')); ?></p>
                <p class="mt-2 text-3xl font-black text-emerald-900"><?php echo e(number_format($attendanceMetrics['present_days'])); ?></p>
            </div>
            <div class="rounded-2xl bg-amber-50 p-4">
                <p class="text-sm font-semibold text-amber-700"><?php echo e(__('pages.reports.late_days')); ?></p>
                <p class="mt-2 text-3xl font-black text-amber-900"><?php echo e(number_format($attendanceMetrics['late_days'])); ?></p>
            </div>
            <div class="rounded-2xl bg-rose-50 p-4">
                <p class="text-sm font-semibold text-rose-700"><?php echo e(__('pages.reports.absent_days')); ?></p>
                <p class="mt-2 text-3xl font-black text-rose-900"><?php echo e(number_format($attendanceMetrics['absent_days'])); ?></p>
            </div>
            <div class="rounded-2xl bg-sky-50 p-4">
                <p class="text-sm font-semibold text-sky-700"><?php echo e(__('pages.reports.total_hours')); ?></p>
                <p class="mt-2 text-3xl font-black text-sky-900"><?php echo e(number_format($attendanceMetrics['total_hours'], 1)); ?></p>
            </div>
            <div class="rounded-2xl bg-violet-50 p-4">
                <p class="text-sm font-semibold text-violet-700"><?php echo e(__('pages.reports.overtime_hours')); ?></p>
                <p class="mt-2 text-3xl font-black text-violet-900"><?php echo e(number_format($attendanceMetrics['overtime_hours'], 1)); ?></p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-700"><?php echo e(__('pages.reports.summary.tracked_hours')); ?></p>
                <p class="mt-2 text-3xl font-black text-slate-900"><?php echo e(number_format($overview['tracked_hours'], 1)); ?></p>
            </div>
        </div>
    </section>
</div>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($canManageReports)): ?>
<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const scopeSelect = document.getElementById('admin-report-scope');
        const userField = document.getElementById('admin-report-user');

        function toggleUserField() {
            if (!scopeSelect || !userField) {
                return;
            }

            userField.style.display = scopeSelect.value === 'user' ? 'flex' : 'none';
        }

        if (scopeSelect) {
            scopeSelect.addEventListener('change', toggleUserField);
        }

        toggleUserField();
    })();
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/pages/reports.blade.php ENDPATH**/ ?>