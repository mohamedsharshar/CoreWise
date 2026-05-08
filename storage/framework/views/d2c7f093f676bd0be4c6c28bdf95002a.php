<?php $__env->startSection('title', __('payroll.overtime_management')); ?>
<?php $__env->startSection('page_title', __('payroll.payroll_management')); ?>

<?php $__env->startSection('content'); ?>
<div class="payroll-page-wrapper">

    
    <?php echo $__env->make('hr.payroll._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="payroll-content-card">
        <div class="payroll-page-header">
            <button onclick="openAddModal()" class="payroll-add-btn">
                <i class="fa-solid fa-plus"></i>
                <?php echo e(__('payroll.add_overtime')); ?>

            </button>
            <div class="payroll-page-title-area">
                <h3 class="payroll-page-title"><?php echo e(__('payroll.manage_overtime')); ?></h3>
                <p class="payroll-page-breadcrumb"><?php echo e(__('payroll.overtime_management')); ?></p>
            </div>
        </div>

        
        <form method="GET" class="payroll-filter-section">
            <div class="payroll-filter-grid">
                
                <div class="payroll-filter-item payroll-filter-date">
                    <label class="payroll-filter-label payroll-filter-label-primary"><?php echo e(__('payroll.select_month')); ?></label>
                    <div class="payroll-filter-input-wrapper">
                        <input type="month" name="month" value="<?php echo e(request('month')); ?>"
                            class="payroll-filter-input payroll-filter-date-input"
                            placeholder="----------  ----">
                        <i class="fa-regular fa-calendar payroll-filter-icon"></i>
                    </div>
                </div>

                
                <div class="payroll-filter-item">
                    <label class="payroll-filter-label"><?php echo e(__('payroll.status')); ?></label>
                    <div class="payroll-filter-select-wrapper">
                        <select name="status" class="payroll-filter-select">
                            <option value=""><?php echo e(__('payroll.all_employees')); ?></option>
                            <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>><?php echo e(__('payroll.pending')); ?></option>
                            <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>><?php echo e(__('payroll.approved')); ?></option>
                        </select>
                    </div>
                </div>

                
                <div class="payroll-filter-item">
                    <label class="payroll-filter-label"><?php echo e(__('payroll.overtime_type')); ?></label>
                    <div class="payroll-filter-select-wrapper">
                        <select name="overtime_type" class="payroll-filter-select">
                            <option value=""><?php echo e(__('payroll.all_employees')); ?></option>
                            <option value="regular" <?php echo e(request('overtime_type') == 'regular' ? 'selected' : ''); ?>><?php echo e(__('payroll.regular')); ?></option>
                            <option value="weekend" <?php echo e(request('overtime_type') == 'weekend' ? 'selected' : ''); ?>><?php echo e(__('payroll.weekend')); ?></option>
                            <option value="holiday" <?php echo e(request('overtime_type') == 'holiday' ? 'selected' : ''); ?>><?php echo e(__('payroll.holiday')); ?></option>
                        </select>
                    </div>
                </div>

                
                <div class="payroll-filter-item">
                    <label class="payroll-filter-label"><?php echo e(__('payroll.select_employee')); ?></label>
                    <div class="payroll-filter-select-wrapper">
                        <select name="user_id" class="payroll-filter-select">
                            <option value=""><?php echo e(__('payroll.all_employees')); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($employee->id); ?>" <?php echo e(request('user_id') == $employee->id ? 'selected' : ''); ?>>
                                <?php echo e($employee->name); ?>

                            </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                </div>

                
                <div class="payroll-filter-actions">
                    <button type="submit" class="payroll-filter-btn payroll-filter-btn-primary">
                        <i class="fa-solid fa-filter"></i>
                        <?php echo e(__('payroll.filter')); ?>

                    </button>
                    <button type="button" onclick="window.location.href='<?php echo e(route('admin.payroll.overtime')); ?>'" class="payroll-filter-btn payroll-filter-btn-reset">
                        <i class="fa-solid fa-rotate-right"></i>
                        <?php echo e(__('payroll.cancel')); ?>

                    </button>
                </div>
            </div>
        </form>
    </div>

    
    <div class="payroll-table-card">
        <div class="payroll-table-wrapper">
            <table class="payroll-table">
                <thead>
                    <tr>
                        <th><?php echo e(__('payroll.edit')); ?></th>
                        <th><?php echo e(__('payroll.status')); ?></th>
                        <th><?php echo e(__('payroll.total_amount')); ?></th>
                        <th><?php echo e(__('payroll.hourly_rate')); ?></th>
                        <th><?php echo e(__('payroll.hours')); ?></th>
                        <th><?php echo e(__('payroll.overtime_type')); ?></th>
                        <th><?php echo e(__('payroll.overtime_date')); ?></th>
                        <th class="text-right"><?php echo e(__('payroll.employee_name')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $overtimes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $overtime): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$overtime->payroll_run_id): ?>
                            <div class="payroll-table-actions">
                                <button onclick="openEditModal(<?php echo e($overtime->id); ?>, <?php echo e(json_encode($overtime)); ?>)" class="payroll-action-btn payroll-action-edit" title="<?php echo e(__('payroll.edit')); ?>">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <form action="<?php echo e(route('admin.payroll.overtime.delete', $overtime->id)); ?>" method="POST" class="inline" onsubmit="return confirm('<?php echo e(__('payroll.delete')); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="payroll-action-btn payroll-action-delete" title="<?php echo e(__('payroll.delete')); ?>">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                            <?php else: ?>
                            <span class="payroll-locked-icon">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="payroll-status-badge <?php echo e($overtime->status === 'approved' ? 'payroll-status-approved' : 'payroll-status-pending'); ?>">
                                <?php echo e(__('payroll.' . $overtime->status)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount payroll-amount-income" dir="ltr">
                                <?php echo e(number_format($overtime->total_amount, 2)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-rate" dir="ltr"><?php echo e(number_format($overtime->hourly_rate, 2)); ?></span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-hours"><?php echo e($overtime->hours); ?></span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-overtime-type-badge
                                        <?php echo e($overtime->overtime_type === 'regular' ? 'payroll-ot-regular' : ''); ?>

                                        <?php echo e($overtime->overtime_type === 'weekend' ? 'payroll-ot-weekend' : ''); ?>

                                        <?php echo e($overtime->overtime_type === 'holiday' ? 'payroll-ot-holiday' : ''); ?>">
                                <?php echo e(__('payroll.' . $overtime->overtime_type)); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-date"><?php echo e($overtime->overtime_date ? $overtime->overtime_date->format('M Y d') : '-'); ?></span>
                        </td>
                        <td class="text-right">
                            <div class="payroll-employee-cell">
                                <div>
                                    <p class="payroll-employee-name"><?php echo e($overtime->user->name); ?></p>
                                    <p class="payroll-employee-id"><?php echo e($overtime->user->employee_id ?? '#N/A'); ?></p>
                                </div>
                                <div class="payroll-employee-avatar">
                                    <?php echo e(substr($overtime->user->name, 0, 2)); ?>

                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="8" class="payroll-empty-state">
                            <div class="payroll-empty-content">
                                <div class="payroll-empty-icon">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <p class="payroll-empty-title"><?php echo e(__('payroll.no_overtime')); ?></p>
                                <p class="payroll-empty-subtitle"><?php echo e(__('Click the button above to add your first overtime record')); ?></p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($overtimes->hasPages()): ?>
        <div class="payroll-pagination">
            <span class="payroll-pagination-info">
                عرض <?php echo e($overtimes->firstItem()); ?> إلى <?php echo e($overtimes->lastItem()); ?> من أصل <?php echo e($overtimes->total()); ?> سجل
            </span>
            <div class="payroll-pagination-buttons">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($overtimes->onFirstPage()): ?>
                <button disabled class="payroll-page-btn disabled">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
                <?php else: ?>
                <a href="<?php echo e($overtimes->previousPageUrl()); ?>" class="payroll-page-btn">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= $overtimes->lastPage(); $i++): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == $overtimes->currentPage()): ?>
                    <button class="payroll-page-btn active"><?php echo e($i); ?></button>
                    <?php else: ?>
                    <a href="<?php echo e($overtimes->url($i)); ?>" class="payroll-page-btn"><?php echo e($i); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($overtimes->hasMorePages()): ?>
                    <a href="<?php echo e($overtimes->nextPageUrl()); ?>" class="payroll-page-btn">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </a>
                    <?php else: ?>
                    <button disabled class="payroll-page-btn disabled">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

</div>


<div id="overtimeModal" class="payroll-modal hidden">
    <div class="payroll-modal-backdrop" onclick="closeModal()"></div>
    <div class="payroll-modal-content">
        <div class="payroll-modal-header">
            <h3 id="modalTitle"><?php echo e(__('payroll.add_overtime')); ?></h3>
            <button onclick="closeModal()" class="payroll-modal-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="overtimeForm" method="POST" class="payroll-modal-body">
            <?php echo csrf_field(); ?>
            <input type="hidden" id="formMethod" name="_method" value="POST">

            <div class="payroll-form-grid">
                <div class="payroll-form-full">
                    <label class="payroll-form-label"><?php echo e(__('payroll.select_employee')); ?> *</label>
                    <select name="user_id" id="user_id" required class="payroll-form-input">
                        <option value=""><?php echo e(__('payroll.select_employee')); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($employee->id); ?>"><?php echo e($employee->name); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.overtime_date')); ?> *</label>
                    <input type="date" name="overtime_date" id="overtime_date" required class="payroll-form-input">
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.hours')); ?> *</label>
                    <input type="number" step="0.5" name="hours" id="hours" required class="payroll-form-input">
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.overtime_type')); ?> *</label>
                    <select name="overtime_type" id="overtime_type" required class="payroll-form-input">
                        <option value="regular"><?php echo e(__('payroll.regular')); ?></option>
                        <option value="weekend"><?php echo e(__('payroll.weekend')); ?></option>
                        <option value="holiday"><?php echo e(__('payroll.holiday')); ?></option>
                    </select>
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.hourly_rate')); ?> *</label>
                    <input type="number" step="0.01" name="hourly_rate" id="hourly_rate" required class="payroll-form-input">
                </div>

                <div class="payroll-form-full">
                    <label class="payroll-form-label"><?php echo e(__('payroll.description')); ?></label>
                    <textarea name="reason" id="reason" rows="3" class="payroll-form-input payroll-form-textarea"></textarea>
                </div>
            </div>

            <div class="payroll-modal-footer">
                <button type="submit" class="payroll-submit-btn">
                    <i class="fa-solid fa-save"></i>
                    <?php echo e(__('payroll.save')); ?>

                </button>
                <button type="button" onclick="closeModal()" class="payroll-cancel-btn">
                    <?php echo e(__('payroll.cancel')); ?>

                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ===== Payroll Page Layout ===== */
    .payroll-page-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* ===== Content Card ===== */
    .payroll-content-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        padding: 1.75rem;
    }

    /* ===== Page Header ===== */
    .payroll-page-header {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .payroll-page-title-area {
        text-align: right;
        order: 2;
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

    .payroll-add-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 11px 24px;
        background: linear-gradient(135deg, #43a393, #26a69a);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 14px rgba(38, 166, 154, 0.3);
        white-space: nowrap;
        order: 1;
    }

    .payroll-add-btn:hover {
        background: linear-gradient(135deg, #26a69a, #00897b);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(38, 166, 154, 0.4);
    }

    .payroll-add-btn i {
        background: rgba(255, 255, 255, 0.2);
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 0.75rem;
    }

    /* ===== Filter Section ===== */
    .payroll-filter-section {
        background: linear-gradient(135deg, #f8fafb, #f0f5f4);
        border-radius: 14px;
        padding: 1.25rem;
        border: 1px solid #e0e7e6;
    }

    .payroll-filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr auto;
        gap: 0.875rem;
        align-items: end;
    }

    .payroll-filter-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        color: #6b7280;
        margin-bottom: 6px;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .payroll-filter-label-primary {
        color: #00838f;
    }

    .payroll-filter-input-wrapper {
        position: relative;
    }

    .payroll-filter-input {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #d1d5db;
        color: #374151;
        font-size: 0.82rem;
        border-radius: 10px;
        padding: 10px 14px;
        transition: all 0.25s ease;
        text-align: center;
        font-weight: 500;
    }

    .payroll-filter-input:focus {
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
        outline: none;
    }

    .payroll-filter-date-input {
        padding-right: 38px;
    }

    .payroll-filter-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 0.85rem;
        pointer-events: none;
    }

    .payroll-filter-select-wrapper {
        position: relative;
    }

    .payroll-filter-select {
        width: 100%;
        background: #1b4332;
        border: none;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 600;
        border-radius: 10px;
        padding: 10px 14px;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        text-align: center;
        text-align-last: center;
        transition: all 0.25s ease;
    }

    .payroll-filter-select:focus {
        box-shadow: 0 0 0 3px rgba(27, 67, 50, 0.2);
        outline: none;
    }

    .payroll-filter-select:hover {
        background: #143d2b;
    }

    .payroll-filter-select option {
        background: #1b4332;
        color: #ffffff;
        padding: 8px;
    }

    .payroll-filter-actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .payroll-filter-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.82rem;
        cursor: pointer;
        transition: all 0.25s ease;
        border: none;
        white-space: nowrap;
    }

    .payroll-filter-btn-primary {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(0, 131, 143, 0.25);
    }

    .payroll-filter-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 16px rgba(0, 131, 143, 0.35);
    }

    .payroll-filter-btn-reset {
        background: #f3f4f6;
        color: #6b7280;
        padding: 10px 12px;
    }

    .payroll-filter-btn-reset:hover {
        background: #e5e7eb;
        color: #374151;
    }

    /* ===== Table Card ===== */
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
        text-align: right;
        border-collapse: collapse;
    }

    .payroll-table thead {
        background: linear-gradient(135deg, #f8fafb, #f1f5f4);
        border-bottom: 2px solid #e8ecef;
    }

    .payroll-table thead th {
        padding: 14px 20px;
        font-size: 0.72rem;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        text-align: center;
        white-space: nowrap;
    }

    .payroll-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.2s ease;
    }

    .payroll-table tbody tr:hover {
        background: linear-gradient(135deg, #f0fdfa, #ecfdf5);
    }

    .payroll-table tbody td {
        padding: 14px 20px;
        vertical-align: middle;
    }

    /* ===== Table Cell Styles ===== */
    .payroll-table-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        opacity: 0.5;
        transition: opacity 0.25s ease;
    }

    .payroll-table tbody tr:hover .payroll-table-actions {
        opacity: 1;
    }

    .payroll-action-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.85rem;
        background: transparent;
    }

    .payroll-action-edit {
        color: #0d9488;
    }

    .payroll-action-edit:hover {
        background: #ccfbf1;
    }

    .payroll-action-delete {
        color: #ef4444;
    }

    .payroll-action-delete:hover {
        background: #fef2f2;
    }

    .payroll-locked-icon {
        color: #d1d5db;
        font-size: 0.8rem;
    }

    .payroll-status-badge {
        display: inline-flex;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .payroll-status-approved {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        border: 1px solid #6ee7b7;
    }

    .payroll-status-pending {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .payroll-date {
        font-size: 0.82rem;
        color: #6b7280;
        font-family: 'Inter', sans-serif;
    }

    .payroll-amount {
        font-size: 0.88rem;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
    }

    .payroll-amount-income {
        color: #059669;
    }

    .payroll-rate {
        font-size: 0.82rem;
        color: #374151;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
    }

    .payroll-hours {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1a202c;
        font-family: 'Inter', sans-serif;
    }

    .payroll-overtime-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .payroll-ot-regular {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        color: #1d4ed8;
        border: 1px solid #93c5fd;
    }

    .payroll-ot-weekend {
        background: linear-gradient(135deg, #faf5ff, #f3e8ff);
        color: #7c3aed;
        border: 1px solid #c4b5fd;
    }

    .payroll-ot-holiday {
        background: linear-gradient(135deg, #fff7ed, #ffedd5);
        color: #ea580c;
        border: 1px solid #fdba74;
    }

    .payroll-employee-cell {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .payroll-employee-name {
        font-size: 0.85rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
    }

    .payroll-employee-id {
        font-size: 0.68rem;
        color: #9ca3af;
        font-family: 'Inter', sans-serif;
        margin: 2px 0 0;
    }

    .payroll-employee-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #99f6e4, #5eead4);
        color: #0d9488;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.72rem;
        flex-shrink: 0;
        border: 2px solid #ccfbf1;
    }

    /* ===== Empty State ===== */
    .payroll-empty-state {
        padding: 4rem 2rem !important;
        text-align: center;
    }

    .payroll-empty-content {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .payroll-empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f0fdfa, #ccfbf1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .payroll-empty-icon i {
        font-size: 2rem;
        color: #99f6e4;
    }

    .payroll-empty-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #6b7280;
        margin: 0 0 6px;
    }

    .payroll-empty-subtitle {
        font-size: 0.82rem;
        color: #9ca3af;
        margin: 0;
    }

    /* ===== Pagination ===== */
    .payroll-pagination {
        padding: 14px 20px;
        border-top: 1px solid #e8ecef;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafb;
    }

    .payroll-pagination-info {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 600;
    }

    .payroll-pagination-buttons {
        display: flex;
        gap: 4px;
    }

    .payroll-page-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #6b7280;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .payroll-page-btn:hover:not(.disabled):not(.active) {
        border-color: #00838f;
        color: #00838f;
    }

    .payroll-page-btn.active {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 2px 8px rgba(0, 131, 143, 0.3);
    }

    .payroll-page-btn.disabled {
        color: #d1d5db;
        cursor: not-allowed;
        background: #f9fafb;
    }

    /* ===== Modal ===== */
    .payroll-modal {
        position: fixed;
        inset: 0;
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .payroll-modal.hidden {
        display: none;
    }

    .payroll-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(4px);
    }

    .payroll-modal-content {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 540px;
        overflow: hidden;
        position: relative;
        z-index: 1;
        animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(10px);
        }

        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .payroll-modal-header {
        background: linear-gradient(135deg, #00838f, #00695c);
        padding: 18px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .payroll-modal-header h3 {
        color: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        margin: 0;
    }

    .payroll-modal-close {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.15);
        border: none;
        color: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 1rem;
    }

    .payroll-modal-close:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    .payroll-modal-body {
        padding: 24px;
    }

    .payroll-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .payroll-form-full {
        grid-column: span 2;
    }

    .payroll-form-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }

    .payroll-form-input {
        width: 100%;
        border: 1.5px solid #d1d5db;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 0.85rem;
        color: #374151;
        transition: all 0.25s ease;
        background: #ffffff;
    }

    .payroll-form-input:focus {
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
        outline: none;
    }

    .payroll-form-textarea {
        resize: vertical;
        min-height: 80px;
    }

    .payroll-modal-footer {
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #e8ecef;
        display: flex;
        gap: 10px;
    }

    .payroll-submit-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 3px 10px rgba(0, 131, 143, 0.25);
    }

    .payroll-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 16px rgba(0, 131, 143, 0.35);
    }

    .payroll-cancel-btn {
        padding: 11px 24px;
        background: #ffffff;
        border: 1.5px solid #d1d5db;
        color: #6b7280;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .payroll-cancel-btn:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }

    /* ===== Responsive ===== */
    @media (max-width: 1024px) {
        .payroll-filter-grid {
            grid-template-columns: 1fr 1fr;
        }

        .payroll-filter-actions {
            grid-column: span 2;
            justify-content: flex-start;
        }
    }

    @media (max-width: 768px) {
        .payroll-page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .payroll-page-title-area {
            order: 1;
        }

        .payroll-add-btn {
            order: 2;
            justify-content: center;
        }

        .payroll-filter-grid {
            grid-template-columns: 1fr;
        }

        .payroll-filter-actions {
            grid-column: span 1;
        }

        .payroll-content-card {
            padding: 1.25rem;
        }

        .payroll-pagination {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const overtimeUpdateUrlTemplate = '<?php echo e(route('admin.payroll.overtime.update', ['id' => '__ID__'])); ?>';

    function openAddModal() {
        document.getElementById('modalTitle').textContent = '<?php echo e(__('payroll.add_overtime')); ?>';
        document.getElementById('overtimeForm').action = '<?php echo e(route('admin.payroll.overtime.store')); ?>';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('overtimeForm').reset();
        document.getElementById('overtimeModal').classList.remove('hidden');
    }

    function openEditModal(id, overtime) {
        document.getElementById('modalTitle').textContent = '<?php echo e(__('payroll.edit')); ?>';
        document.getElementById('overtimeForm').action = overtimeUpdateUrlTemplate.replace('__ID__', id);
        document.getElementById('formMethod').value = 'PATCH';

        document.getElementById('user_id').value = overtime.user_id;
        document.getElementById('overtime_date').value = overtime.overtime_date;
        document.getElementById('hours').value = overtime.hours;
        document.getElementById('overtime_type').value = overtime.overtime_type;
        document.getElementById('hourly_rate').value = overtime.hourly_rate;
        document.getElementById('reason').value = overtime.reason || '';

        document.getElementById('overtimeModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('overtimeModal').classList.add('hidden');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/hr/payroll/overtime.blade.php ENDPATH**/ ?>