<?php $__env->startSection('title', __('payroll.run_details')); ?>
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

    
    <a href="<?php echo e(route('admin.payroll.runs')); ?>" class="payroll-back-btn">
        <i class="fa-solid fa-arrow-right"></i>
        <?php echo e(__('payroll.payroll_runs')); ?>

    </a>

    
    <div class="payroll-content-card">
        <div class="payroll-run-header">
            <div class="payroll-run-info">
                <h2 class="payroll-run-title">
                    <?php echo e(__('payroll.run_details')); ?> - <?php echo e($run->period); ?>

                </h2>
                <div class="payroll-run-meta">
                    <span class="payroll-status-badge payroll-status-<?php echo e($run->status); ?>">
                        <?php echo e(__('payroll.' . $run->status)); ?>

                    </span>
                    <span class="payroll-meta-item">
                        <i class="fa-solid fa-calendar"></i>
                        <?php echo e(\Carbon\Carbon::parse($run->start_date)->format('Y-m-d')); ?> -
                        <?php echo e(\Carbon\Carbon::parse($run->end_date)->format('Y-m-d')); ?>

                    </span>
                    <span class="payroll-meta-item">
                        <i class="fa-solid fa-money-bill"></i>
                        <?php echo e(__('payroll.payment_date')); ?>: <?php echo e(\Carbon\Carbon::parse($run->payment_date)->format('Y-m-d')); ?>

                    </span>
                </div>
            </div>
            <div class="payroll-run-actions">
                <a href="<?php echo e(route('admin.payroll.runs.accounting-sheet', $run->id)); ?>" class="payroll-action-btn-large payroll-btn-send">
                    <i class="fa-solid fa-file-csv"></i>
                    <?php echo e(__('payroll.export_accounting_sheet')); ?>

                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($run->status === 'draft'): ?>
                <form action="<?php echo e(route('admin.payroll.runs.approve', $run->id)); ?>" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="payroll-action-btn-large payroll-btn-approve">
                        <i class="fa-solid fa-check"></i>
                        <?php echo e(__('payroll.approve_run')); ?>

                    </button>
                </form>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($run->status === 'approved'): ?>
                <form action="<?php echo e(route('admin.payroll.runs.send', $run->id)); ?>" method="POST" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="payroll-action-btn-large payroll-btn-send">
                        <i class="fa-solid fa-paper-plane"></i>
                        <?php echo e(__('payroll.send_payslips')); ?>

                    </button>
                </form>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="payroll-stats-grid">
        <div class="payroll-stat-card">
            <div class="payroll-stat-icon payroll-stat-icon-blue">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="payroll-stat-content">
                <div class="payroll-stat-value"><?php echo e($run->employee_count); ?></div>
                <div class="payroll-stat-label"><?php echo e(__('payroll.employee_count')); ?></div>
            </div>
        </div>

        <div class="payroll-stat-card">
            <div class="payroll-stat-icon payroll-stat-icon-green">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div class="payroll-stat-content">
                <div class="payroll-stat-value" dir="ltr"><?php echo e(number_format($run->total_gross, 0)); ?></div>
                <div class="payroll-stat-label"><?php echo e(__('payroll.total_gross')); ?></div>
            </div>
        </div>

        <div class="payroll-stat-card">
            <div class="payroll-stat-icon payroll-stat-icon-teal">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="payroll-stat-content">
                <div class="payroll-stat-value" dir="ltr"><?php echo e(number_format($run->total_net, 0)); ?></div>
                <div class="payroll-stat-label"><?php echo e(__('payroll.total_net')); ?></div>
            </div>
        </div>

        <div class="payroll-stat-card">
            <div class="payroll-stat-icon payroll-stat-icon-orange">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="payroll-stat-content">
                <div class="payroll-stat-value" dir="ltr"><?php echo e(number_format($run->total_tax + $run->total_insurance, 0)); ?></div>
                <div class="payroll-stat-label"><?php echo e(__('payroll.taxes_and_deductions')); ?></div>
            </div>
        </div>
    </div>

    
    <?php
        $entryRows = $accountingSummary['accounting_entries'] ?? [];
        $summaryTotals = $accountingSummary['totals'] ?? ['debit' => 0, 'credit' => 0, 'is_balanced' => false];
        $summaryComponents = $accountingSummary['components'] ?? [];
    ?>
    <div class="payroll-table-card">
        <div class="payroll-table-header">
            <h3 class="payroll-table-title"><?php echo e(__('payroll.accounting_sheet')); ?></h3>
        </div>
        <div class="payroll-table-wrapper">
            <table class="payroll-table">
                <thead>
                    <tr>
                        <th><?php echo e(__('payroll.amount')); ?></th>
                        <th><?php echo e(__('payroll.entry_type')); ?></th>
                        <th class="text-right"><?php echo e(__('payroll.account_name')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $entryRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="text-center" dir="ltr"><?php echo e(number_format($entry['amount'] ?? 0, 2)); ?></td>
                        <td class="text-center">
                            <span class="payroll-status-badge <?php echo e(($entry['type'] ?? '') === 'debit' ? 'payroll-status-approved' : 'payroll-status-draft'); ?>">
                                <?php echo e(__('payroll.' . ($entry['type'] ?? 'entry'))); ?>

                            </span>
                        </td>
                        <td class="text-right"><?php echo e($entry['account'] ?? '-'); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="3" class="payroll-empty-state"><?php echo e(__('payroll.no_accounting_entries')); ?></td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr>
                        <td class="text-center" dir="ltr"><strong><?php echo e(number_format($summaryTotals['debit'] ?? 0, 2)); ?></strong></td>
                        <td class="text-center"><strong><?php echo e(__('payroll.debit_total')); ?></strong></td>
                        <td class="text-right">-</td>
                    </tr>
                    <tr>
                        <td class="text-center" dir="ltr"><strong><?php echo e(number_format($summaryTotals['credit'] ?? 0, 2)); ?></strong></td>
                        <td class="text-center"><strong><?php echo e(__('payroll.credit_total')); ?></strong></td>
                        <td class="text-right">-</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="payroll-table-header" style="border-top: 1px solid #e8ecef; border-bottom: 0;">
            <h3 class="payroll-table-title" style="font-size: 1rem;">
                <?php echo e(__('payroll.accounting_balance_status')); ?>:
                <span style="color: <?php echo e(($summaryTotals['is_balanced'] ?? false) ? '#16a34a' : '#dc2626'); ?>;">
                    <?php echo e(($summaryTotals['is_balanced'] ?? false) ? __('payroll.balanced') : __('payroll.unbalanced')); ?>

                </span>
            </h3>
            <p style="margin-top: 0.5rem; color: #64748b; font-size: 0.85rem;">
                <?php echo e(__('payroll.total_bonuses')); ?>: <?php echo e(number_format($summaryComponents['bonuses'] ?? 0, 2)); ?> |
                <?php echo e(__('payroll.total_penalties')); ?>: <?php echo e(number_format($summaryComponents['penalties'] ?? 0, 2)); ?>

            </p>
        </div>
    </div>

    
    <div class="payroll-table-card">
        <div class="payroll-table-header">
            <h3 class="payroll-table-title"><?php echo e(__('payroll.payslip')); ?></h3>
        </div>
        <div class="payroll-table-wrapper">
            <table class="payroll-table">
                <thead>
                    <tr>
                        <th><?php echo e(__('payroll.view')); ?></th>
                        <th><?php echo e(__('payroll.net_salary')); ?></th>
                        <th><?php echo e(__('payroll.deductions')); ?></th>
                        <th><?php echo e(__('payroll.total_penalties')); ?></th>
                        <th><?php echo e(__('payroll.total_bonuses')); ?></th>
                        <th><?php echo e(__('payroll.allowances')); ?></th>
                        <th><?php echo e(__('payroll.basic_salary')); ?></th>
                        <th><?php echo e(__('payroll.overtime_hours')); ?></th>
                        <th class="text-right"><?php echo e(__('payroll.employee_name')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $run->payslips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payslip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="text-center">
                            <a href="<?php echo e(route('payroll.payslip', $payslip->id)); ?>"
                                class="payroll-action-btn payroll-action-view"
                                title="<?php echo e(__('payroll.view_payslip')); ?>">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount payroll-amount-net" dir="ltr">
                                <?php echo e(number_format($payslip->net_salary, 2)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount payroll-amount-deduction" dir="ltr">
                                <?php echo e(number_format($payslip->total_deductions + $payslip->income_tax + $payslip->social_insurance, 2)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount payroll-amount-deduction" dir="ltr">
                                <?php echo e(number_format($payslip->total_penalties ?? 0, 2)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount payroll-amount-income" dir="ltr">
                                <?php echo e(number_format($payslip->total_bonuses ?? 0, 2)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount payroll-amount-allowance" dir="ltr">
                                <?php echo e(number_format($payslip->total_allowances, 2)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount" dir="ltr">
                                <?php echo e(number_format($payslip->basic_salary, 2)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payslip->overtime_hours > 0): ?>
                            <span class="payroll-overtime-badge">
                                <i class="fa-solid fa-clock"></i>
                                <?php echo e($payslip->overtime_hours); ?>h
                            </span>
                            <?php else: ?>
                            <span class="payroll-text-muted">-</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-right">
                            <strong><?php echo e($payslip->user->name); ?></strong>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($run->status === 'approved' && $run->approver): ?>
    <div class="payroll-info-card">
        <i class="fa-solid fa-check-circle"></i>
        <div>
            <strong><?php echo e(__('payroll.approved_by')); ?>:</strong> <?php echo e($run->approver->name); ?>

            <br>
            <small><?php echo e(__('payroll.approved_at')); ?>: <?php echo e($run->approved_at->format('Y-m-d H:i')); ?></small>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .payroll-page-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .payroll-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        color: #1a202c;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s;
    }

    .payroll-back-btn:hover {
        background: #f8fafc;
        border-color: #00838f;
        color: #00838f;
    }

    .payroll-content-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        padding: 1.75rem;
    }

    .payroll-run-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1.5rem;
    }

    .payroll-run-info {
        flex: 1;
    }

    .payroll-run-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 1rem;
    }

    .payroll-run-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
    }

    .payroll-meta-item {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .payroll-meta-item i {
        color: #00838f;
    }

    .payroll-run-actions {
        display: flex;
        gap: 0.75rem;
    }

    .payroll-action-btn-large {
        padding: 0.8rem 1.5rem;
        border: none;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .payroll-btn-approve {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
    }

    .payroll-btn-approve:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .payroll-btn-send {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: #ffffff;
    }

    .payroll-btn-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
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

    .payroll-stat-icon-teal {
        background: linear-gradient(135deg, #ccfbf1, #99f6e4);
        color: #0f766e;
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

    .payroll-table-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        overflow: hidden;
    }

    .payroll-table-header {
        padding: 1.5rem;
        border-bottom: 2px solid #e8ecef;
    }

    .payroll-table-title {
        font-size: 1.2rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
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

    .payroll-action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-size: 0.9rem;
        text-decoration: none;
    }

    .payroll-action-view {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
    }

    .payroll-action-view:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(30, 64, 175, 0.3);
    }

    .payroll-amount {
        font-weight: 700;
        font-size: 0.95rem;
    }

    .payroll-amount-net {
        color: #047857;
    }

    .payroll-amount-allowance {
        color: #0369a1;
    }

    .payroll-amount-deduction {
        color: #dc2626;
    }

    .payroll-overtime-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.3rem 0.7rem;
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .payroll-text-muted {
        color: #9ca3af;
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

    .payroll-info-card {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border: 1.5px solid #10b981;
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #065f46;
    }

    .payroll-info-card i {
        font-size: 1.5rem;
        color: #047857;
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
        .payroll-run-header {
            flex-direction: column;
        }

        .payroll-run-actions {
            width: 100%;
            flex-direction: column;
        }

        .payroll-action-btn-large {
            width: 100%;
            justify-content: center;
        }

        .payroll-stats-grid {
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

    <?php if(session('success')): ?>
        showToast('<?php echo e(session('success')); ?>', 'success');
    <?php endif; ?>

    <?php if(session('error')): ?>
        showToast('<?php echo e(session('error')); ?>', 'error');
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\hr\payroll\run-detail.blade.php ENDPATH**/ ?>