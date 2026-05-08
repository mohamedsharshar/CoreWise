

<?php $__env->startSection('title', __('payroll.payroll_runs')); ?>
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
                <h3 class="payroll-page-title"><?php echo e(__('payroll.payroll_runs')); ?></h3>
                <p class="payroll-page-breadcrumb"><?php echo e(__('payroll.payroll_management')); ?></p>
            </div>
        </div>

        
        <form method="GET" class="payroll-filter-section">
            <div class="payroll-search-grid">
                <select name="status" class="payroll-form-input">
                    <option value=""><?php echo e(__('payroll.status')); ?></option>
                    <option value="draft" <?php echo e(request('status') === 'draft' ? 'selected' : ''); ?>>
                        <?php echo e(__('payroll.draft')); ?>

                    </option>
                    <option value="approved" <?php echo e(request('status') === 'approved' ? 'selected' : ''); ?>>
                        <?php echo e(__('payroll.approved')); ?>

                    </option>
                    <option value="processing" <?php echo e(request('status') === 'processing' ? 'selected' : ''); ?>>
                        <?php echo e(__('payroll.processing')); ?>

                    </option>
                    <option value="paid" <?php echo e(request('status') === 'paid' ? 'selected' : ''); ?>>
                        <?php echo e(__('payroll.paid')); ?>

                    </option>
                </select>
                <button type="submit" class="payroll-filter-btn payroll-filter-btn-primary">
                    <i class="fa-solid fa-filter"></i>
                    <?php echo e(__('payroll.filter')); ?>

                </button>
            </div>
        </form>
    </div>

    
    <div class="payroll-table-card">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($runs->count() > 0): ?>
        <div class="payroll-table-wrapper">
            <table class="payroll-table">
                <thead>
                    <tr>
                        <th><?php echo e(__('payroll.edit')); ?></th>
                        <th><?php echo e(__('payroll.status')); ?></th>
                        <th><?php echo e(__('payroll.employee_count')); ?></th>
                        <th><?php echo e(__('payroll.total_net')); ?></th>
                        <th><?php echo e(__('payroll.payment_date')); ?></th>
                        <th class="text-right"><?php echo e(__('payroll.period')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $runs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $run): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="text-center">
                            <div class="payroll-table-actions">
                                <a href="<?php echo e(route('admin.payroll.runs.show', $run->id)); ?>" 
                                    class="payroll-action-btn payroll-action-view" 
                                    title="<?php echo e(__('payroll.view')); ?>">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($run->status === 'draft'): ?>
                                <form id="delete-form-<?php echo e($run->id); ?>" 
                                    action="<?php echo e(route('admin.payroll.runs.delete', $run->id)); ?>" 
                                    method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="button" onclick="confirmDelete(<?php echo e($run->id); ?>)" 
                                        class="payroll-action-btn payroll-action-delete" 
                                        title="<?php echo e(__('payroll.delete')); ?>">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="payroll-status-badge payroll-status-<?php echo e($run->status); ?>">
                                <?php echo e(__('payroll.' . $run->status)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-count-badge">
                                <i class="fa-solid fa-users"></i>
                                <?php echo e($run->employee_count); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount payroll-amount-net" dir="ltr">
                                <?php echo e(number_format($run->total_net, 2)); ?>

                            </span>
                        </td>
                        <td class="text-center" dir="ltr">
                            <?php echo e(\Carbon\Carbon::parse($run->payment_date)->format('Y-m-d')); ?>

                        </td>
                        <td class="text-right" dir="ltr">
                            <strong><?php echo e($run->period); ?></strong>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($runs->hasPages()): ?>
        <div class="payroll-pagination">
            <?php echo e($runs->links()); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php else: ?>
        <div class="payroll-empty-state">
            <div class="payroll-empty-icon">
                <i class="fa-solid fa-list-ul"></i>
            </div>
            <h3 class="payroll-empty-title"><?php echo e(__('payroll.no_runs')); ?></h3>
            <p class="payroll-empty-text">
                <?php echo e(__('payroll.calculate_payroll')); ?>

            </p>
            <a href="<?php echo e(route('admin.payroll.calculate')); ?>" class="payroll-empty-btn">
                <i class="fa-solid fa-calculator"></i>
                <?php echo e(__('payroll.calculate')); ?>

            </a>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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

    .payroll-filter-section {
        margin-top: 1rem;
    }

    .payroll-search-grid {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 1rem;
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

    .payroll-filter-btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }

    .payroll-filter-btn-primary {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
    }

    .payroll-filter-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .payroll-table-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        overflow: hidden;
    }

    .payroll-table-wrapper {
        overflow-x: auto;
    }

    .payroll-table {
        width: 100%;
        border-collapse: collapse;
    }

    .payroll-table thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    .payroll-table th {
        padding: 1rem;
        text-align: center;
        font-size: 0.85rem;
        font-weight: 700;
        color: #1a202c;
        border-bottom: 2px solid #e2e8f0;
    }

    .payroll-table th.text-right {
        text-align: right;
    }

    .payroll-table td {
        padding: 1rem;
        text-align: center;
        font-size: 0.9rem;
        color: #4a5568;
        border-bottom: 1px solid #f1f5f9;
    }

    .payroll-table td.text-right {
        text-align: right;
    }

    .payroll-table tbody tr:hover {
        background: #f8fafc;
    }

    .payroll-table-actions {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }

    .payroll-action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-size: 0.9rem;
    }

    .payroll-action-view {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
    }

    .payroll-action-view:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(30, 64, 175, 0.3);
    }

    .payroll-action-delete {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #dc2626;
    }

    .payroll-action-delete:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
    }

    .payroll-status-badge {
        padding: 0.4rem 0.9rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .payroll-status-draft {
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        color: #374151;
    }

    .payroll-status-approved {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #047857;
    }

    .payroll-status-processing {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
    }

    .payroll-status-paid {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
    }

    .payroll-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.9rem;
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        color: #0369a1;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .payroll-amount {
        font-weight: 700;
        font-size: 0.95rem;
    }

    .payroll-amount-net {
        color: #047857;
    }

    .payroll-empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }

    .payroll-empty-icon {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .payroll-empty-icon i {
        font-size: 2.5rem;
        color: #00838f;
    }

    .payroll-empty-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 0.5rem;
    }

    .payroll-empty-text {
        font-size: 1rem;
        color: #6b7280;
        margin: 0 0 1.5rem;
    }

    .payroll-empty-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.9rem 2rem;
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .payroll-empty-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 131, 143, 0.4);
    }

    .payroll-pagination {
        padding: 1.5rem;
        display: flex;
        justify-content: center;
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
        .payroll-search-grid {
            grid-template-columns: 1fr;
        }

        .payroll-table {
            font-size: 0.85rem;
        }

        .payroll-table th,
        .payroll-table td {
            padding: 0.75rem 0.5rem;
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

    function confirmDelete(runId) {
        if (confirm('<?php echo e(__('payroll.delete_confirm')); ?>')) {
            document.getElementById('delete-form-' + runId).submit();
        }
    }

    <?php if(session('success')): ?>
        showToast('<?php echo e(session('success')); ?>', 'success');
    <?php endif; ?>

    <?php if(session('error')): ?>
        showToast('<?php echo e(session('error')); ?>', 'error');
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/hr/payroll/runs.blade.php ENDPATH**/ ?>