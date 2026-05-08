<?php $__env->startSection('title', 'إدارة التقارير'); ?>
<?php $__env->startSection('page_title', 'إدارة التقارير'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .admin-reports-shell {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .admin-reports-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e6ecf4;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        padding: 20px;
    }

    .admin-reports-title {
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
    }

    .admin-reports-subtitle {
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 4px;
    }

    .admin-reports-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .admin-reports-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }

    .admin-reports-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.12);
    }

    .admin-reports-btn--csv {
        background: #eef2ff;
        color: #4338ca;
        border-color: #c7d2fe;
    }

    .admin-reports-btn--pdf {
        background: #ecfeff;
        color: #0e7490;
        border-color: #a5f3fc;
    }

    .admin-reports-btn--print {
        background: #fef9c3;
        color: #854d0e;
        border-color: #fde68a;
    }

    .admin-reports-form {
        display: grid;
        gap: 16px;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        align-items: end;
    }

    .admin-reports-form label {
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #1f2937;
    }

    .admin-reports-form input,
    .admin-reports-form select {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px 12px;
        background: #f8fafc;
        font-weight: 600;
        color: #0f172a;
    }

    .admin-reports-form button {
        border-radius: 12px;
        padding: 10px 16px;
        font-weight: 700;
        background: #0f172a;
        color: #fff;
        border: none;
        cursor: pointer;
    }

    .admin-reports-note {
        background: #f1f5f9;
        border-radius: 14px;
        padding: 16px;
        font-size: 0.85rem;
        color: #475569;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $exportParams = [
        'month' => $month,
        'scope' => $scope,
    ];
    if ($scope === 'user' && $userId) {
        $exportParams['user_id'] = $userId;
    }
?>

<div class="admin-reports-shell">
    <section class="admin-reports-card">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="admin-reports-title">تقارير الحضور الشهرية</h2>
                <p class="admin-reports-subtitle">اختار نطاق التقرير وحدد الشهر علشان تنزله أو تطبعه.</p>
            </div>
        </div>

        <form method="GET" action="<?php echo e(route('admin.reports.index')); ?>" class="admin-reports-form mt-5">
            <label>
                الشهر
                <input type="month" name="month" value="<?php echo e($month); ?>">
            </label>

            <label>
                نطاق التقرير
                <select name="scope" id="report-scope">
                    <option value="employees" <?php echo e($scope === 'employees' ? 'selected' : ''); ?>>كل الموظفين</option>
                    <option value="hr" <?php echo e($scope === 'hr' ? 'selected' : ''); ?>>كل HR</option>
                    <option value="user" <?php echo e($scope === 'user' ? 'selected' : ''); ?>>موظف/HR محدد</option>
                </select>
            </label>

            <label id="report-user-field">
                اختيار موظف
                <select name="user_id">
                    <option value="">اختر موظف</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($user->id); ?>" <?php echo e((string) $userId === (string) $user->id ? 'selected' : ''); ?>>
                            <?php echo e($user->name); ?><?php echo e($user->job_title ? ' - ' . $user->job_title : ''); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </label>

            <button type="submit">تحديث التقرير</button>
        </form>

        <div class="admin-reports-actions mt-5">
            <a href="<?php echo e(route('admin.reports.attendance.export', array_merge($exportParams, ['format' => 'csv']))); ?>" class="admin-reports-btn admin-reports-btn--csv">
                <i class="fa-solid fa-file-csv"></i>
                تحميل CSV
            </a>
            <a href="<?php echo e(route('admin.reports.attendance.export', array_merge($exportParams, ['format' => 'pdf']))); ?>" class="admin-reports-btn admin-reports-btn--pdf">
                <i class="fa-solid fa-file-pdf"></i>
                تحميل PDF
            </a>
            <a href="<?php echo e(route('admin.reports.attendance.print', $exportParams)); ?>" target="_blank" class="admin-reports-btn admin-reports-btn--print">
                <i class="fa-solid fa-print"></i>
                طباعة
            </a>
        </div>
    </section>

    <section class="admin-reports-card">
        <h3 class="admin-reports-title">ملاحظات سريعة</h3>
        <div class="admin-reports-note mt-3">
            <p>تقرير الموظفين بيستبعد حسابات الإدارة تلقائيا.</p>
            <p>تقرير HR بيعرض كل حسابات الـ HR المسجلة في الشركة.</p>
            <p>للطباعة، التقرير هيتفتح في تبويب جديد وتقدر تطبعه مباشرة.</p>
        </div>
    </section>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const scopeSelect = document.getElementById('report-scope');
        const userField = document.getElementById('report-user-field');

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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/admin/reports.blade.php ENDPATH**/ ?>