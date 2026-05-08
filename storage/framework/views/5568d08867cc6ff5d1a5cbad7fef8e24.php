<?php $__env->startSection('title', __('payroll.calculate_payroll')); ?>
<?php $__env->startSection('page_title', __('payroll.payroll_management')); ?>

<?php $__env->startSection('content'); ?>
<div class="payroll-page-wrapper">

    
    <div id="toast" class="toast-notification hidden">
        <div class="toast-content">
            <i id="toast-icon" class="fa-solid fa-check-circle"></i>
            <span id="toast-message"></span>
        </div>
        <button onclick="closeToast()" class="toast-close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    
    <?php echo $__env->make('hr.payroll._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="payroll-content-card">
        <div class="payroll-page-header">
            <div class="payroll-page-title-area">
                <h3 class="payroll-page-title"><?php echo e(__('payroll.calculate_payroll')); ?></h3>
                <p class="payroll-page-breadcrumb"><?php echo e(__('payroll.payroll_management')); ?></p>
            </div>
        </div>
    </div>

    
    <div class="payroll-content-card">
        <form action="<?php echo e(route('admin.payroll.calculate.process')); ?>" method="POST" id="calculateForm">
            <?php echo csrf_field(); ?>

            <div class="payroll-form-grid">
                
                <div class="payroll-form-group">
                    <label class="payroll-form-label">
                        <i class="fa-solid fa-calendar"></i>
                        <?php echo e(__('payroll.select_period')); ?>

                    </label>
                    <input type="month" name="period" class="payroll-form-input"
                        value="<?php echo e(date('Y-m')); ?>" required>
                </div>

                
                <div class="payroll-form-group">
                    <label class="payroll-form-label">
                        <i class="fa-solid fa-building"></i>
                        <?php echo e(__('payroll.branch')); ?>

                    </label>
                    <select name="branch_id" class="payroll-form-input">
                        <option value=""><?php echo e(__('payroll.all_branches')); ?></option>
                        
                    </select>
                </div>

                
                <div class="payroll-form-group">
                    <label class="payroll-form-label">
                        <i class="fa-solid fa-sitemap"></i>
                        <?php echo e(__('payroll.department')); ?>

                    </label>
                    <select name="department" class="payroll-form-input">
                        <option value=""><?php echo e(__('payroll.all_departments')); ?></option>
                        
                    </select>
                </div>
            </div>

            
            <div class="payroll-form-group">
                <label class="payroll-form-label">
                    <i class="fa-solid fa-users"></i>
                    <?php echo e(__('payroll.select_employees_optional')); ?>

                </label>
                <select name="user_ids[]" class="payroll-form-input" multiple id="employeeSelect">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($employee->id); ?>">
                            <?php echo e($employee->name); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->employeeSalary): ?>
                                (<?php echo e(number_format($employee->employeeSalary->basic_salary, 0)); ?>)
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
                <small class="payroll-form-hint"><?php echo e(__('payroll.all_employees')); ?></small>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingTransactions->count() > 0): ?>
            <div class="payroll-warning-box">
                <i class="fa-solid fa-exclamation-triangle"></i>
                <div>
                    <strong><?php echo e(__('payroll.pending_transactions_warning', ['count' => $pendingTransactions->count()])); ?></strong>
                    <div class="payroll-pending-list">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pendingTransactions->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <?php
                                $isPositiveType = in_array($transaction->type, ['income', 'allowance', 'bonus'], true);
                            ?>
                            <div class="payroll-pending-item">
                                <?php echo e($transaction->user->name); ?> -
                                <?php echo e($isPositiveType ? '+' : '-'); ?><?php echo e(number_format($transaction->amount, 2)); ?>

                                (<?php echo e($transaction->category); ?>)
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($pendingTransactions->count() > 5): ?>
                            <div class="payroll-pending-more">
                                +<?php echo e($pendingTransactions->count() - 5); ?> <?php echo e(__('payroll.additional')); ?>

                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <label class="payroll-checkbox-label">
                        <input type="checkbox" name="move_pending" value="1">
                        <?php echo e(__('payroll.move_pending_to_next_month')); ?>

                    </label>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="payroll-form-actions">
                <button type="submit" class="payroll-submit-btn">
                    <i class="fa-solid fa-calculator"></i>
                    <?php echo e(__('payroll.start_calculation')); ?>

                </button>
            </div>
        </form>
    </div>

    
    <div class="payroll-stats-grid">
        <div class="payroll-stat-card">
            <div class="payroll-stat-icon payroll-stat-icon-blue">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="payroll-stat-content">
                <div class="payroll-stat-value"><?php echo e($employees->count()); ?></div>
                <div class="payroll-stat-label"><?php echo e(__('payroll.employee_count')); ?></div>
            </div>
        </div>

        <div class="payroll-stat-card">
            <div class="payroll-stat-icon payroll-stat-icon-green">
                <i class="fa-solid fa-check-circle"></i>
            </div>
            <div class="payroll-stat-content">
                <div class="payroll-stat-value"><?php echo e($employees->whereNotNull('employeeSalary')->count()); ?></div>
                <div class="payroll-stat-label"><?php echo e(__('payroll.employee_salaries')); ?></div>
            </div>
        </div>

        <div class="payroll-stat-card">
            <div class="payroll-stat-icon payroll-stat-icon-orange">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="payroll-stat-content">
                <div class="payroll-stat-value"><?php echo e($pendingTransactions->count()); ?></div>
                <div class="payroll-stat-label"><?php echo e(__('payroll.pending')); ?></div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .payroll-page-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .payroll-content-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        padding: 1.75rem;
    }

    .payroll-page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }

    .payroll-page-title-area {
        text-align: right;
    }

    .payroll-page-title {
        font-size: 1.45rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        line-height: 1.3;
    }

    .payroll-page-breadcrumb {
        font-size: 0.82rem;
        color: #00838f;
        margin-top: 4px;
        font-weight: 500;
    }

    .payroll-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .payroll-form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .payroll-form-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .payroll-form-label i {
        color: #00838f;
        font-size: 0.85rem;
    }

    .payroll-form-input {
        padding: 0.75rem 1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all 0.2s;
        background: #ffffff;
    }

    .payroll-form-input:focus {
        outline: none;
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
    }

    .payroll-form-hint {
        font-size: 0.8rem;
        color: #6b7280;
    }

    .payroll-warning-box {
        background: linear-gradient(135deg, #fff7ed, #fef3c7);
        border: 1.5px solid #fbbf24;
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .payroll-warning-box i {
        color: #f59e0b;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .payroll-pending-list {
        margin: 0.75rem 0;
        padding: 0.75rem;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 8px;
        font-size: 0.85rem;
    }

    .payroll-pending-item {
        padding: 0.4rem 0;
        border-bottom: 1px solid rgba(251, 191, 36, 0.2);
    }

    .payroll-pending-item:last-child {
        border-bottom: none;
    }

    .payroll-pending-more {
        color: #f59e0b;
        font-weight: 600;
        margin-top: 0.5rem;
    }

    .payroll-checkbox-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.75rem;
        cursor: pointer;
        font-weight: 500;
    }

    .payroll-form-actions {
        display: flex;
        justify-content: center;
        margin-top: 1.5rem;
    }

    .payroll-submit-btn {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        padding: 0.9rem 2.5rem;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .payroll-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 131, 143, 0.4);
    }

    .payroll-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.25rem;
    }

    .payroll-stat-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .payroll-stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .payroll-stat-icon-blue {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
    }

    .payroll-stat-icon-green {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #047857;
    }

    .payroll-stat-icon-orange {
        background: linear-gradient(135deg, #fed7aa, #fdba74);
        color: #c2410c;
    }

    .payroll-stat-content {
        flex: 1;
        text-align: right;
    }

    .payroll-stat-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1a202c;
        line-height: 1;
    }

    .payroll-stat-label {
        font-size: 0.85rem;
        color: #6b7280;
        margin-top: 0.4rem;
        font-weight: 500;
    }

    .toast-notification {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        z-index: 9999;
        min-width: 300px;
        transition: all 0.3s;
    }

    .toast-notification.hidden {
        opacity: 0;
        pointer-events: none;
        transform: translateX(-50%) translateY(-20px);
    }

    .toast-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
    }

    .toast-content i {
        font-size: 1.25rem;
    }

    .toast-notification.success #toast-icon {
        color: #10b981;
    }

    .toast-notification.error #toast-icon {
        color: #ef4444;
    }

    .toast-close {
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0.25rem;
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .payroll-form-grid {
            grid-template-columns: 1fr;
        }

        .payroll-stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');

        toast.className = `toast-notification ${type}`;
        toastMessage.textContent = message;

        setTimeout(() => toast.classList.remove('hidden'), 100);
        setTimeout(() => toast.classList.add('hidden'), 5000);
    }

    function closeToast() {
        document.getElementById('toast').classList.add('hidden');
    }

    <?php if(session('success')): ?>
        showToast('<?php echo e(session('success')); ?>', 'success');
    <?php endif; ?>

    <?php if(session('error')): ?>
        showToast('<?php echo e(session('error')); ?>', 'error');
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/hr/payroll/calculate.blade.php ENDPATH**/ ?>