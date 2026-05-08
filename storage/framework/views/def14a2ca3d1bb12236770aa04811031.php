<?php $__env->startSection('title', __('payroll.manage_salaries')); ?>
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
            <button onclick="openAddModal()" class="payroll-add-btn">
                <i class="fa-solid fa-plus"></i>
                <?php echo e(__('payroll.add_salary')); ?>

            </button>
            <div class="payroll-page-title-area">
                <h3 class="payroll-page-title"><?php echo e(__('payroll.manage_salaries')); ?></h3>
                <p class="payroll-page-breadcrumb"><?php echo e(__('payroll.employee_salaries')); ?></p>
            </div>
        </div>

        
        <form method="GET" class="payroll-filter-section">
            <div class="payroll-search-grid">
                <div class="payroll-search-input-wrapper">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                        class="payroll-search-input" placeholder="<?php echo e(__('payroll.search_employee')); ?>">
                    <i class="fa-solid fa-magnifying-glass payroll-search-icon"></i>
                </div>
                <button type="submit" class="payroll-filter-btn payroll-filter-btn-primary">
                    <i class="fa-solid fa-search"></i>
                    <?php echo e(__('payroll.search')); ?>

                </button>
            </div>
        </form>
    </div>

    
    <div class="payroll-table-card">
        <div class="payroll-table-wrapper">
            <table class="payroll-table">
                <thead>
                    <tr>
                        <th><?php echo e(__('payroll.edit')); ?></th>
                        <th><?php echo e(__('payroll.net_salary')); ?></th>
                        <th><?php echo e(__('payroll.deductions')); ?></th>
                        <th><?php echo e(__('payroll.allowances')); ?></th>
                        <th><?php echo e(__('payroll.basic_salary')); ?></th>
                        <th><?php echo e(__('payroll.effective_date')); ?></th>
                        <th class="text-right"><?php echo e(__('payroll.employee_name')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <tr>
                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->employeeSalary): ?>
                            <div class="payroll-table-actions">
                                <button onclick="openEditModal(<?php echo e($employee->employeeSalary->id); ?>, <?php echo e(json_encode($employee->employeeSalary)); ?>)"
                                    class="payroll-action-btn payroll-action-edit" title="<?php echo e(__('payroll.edit')); ?>">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <form id="delete-form-<?php echo e($employee->employeeSalary->id); ?>"
                                    action="<?php echo e(route('admin.payroll.salaries.delete', $employee->employeeSalary->id)); ?>"
                                    method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="button" onclick="openDeleteModal(<?php echo e($employee->employeeSalary->id); ?>)"
                                        class="payroll-action-btn payroll-action-delete" title="<?php echo e(__('payroll.delete')); ?>">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                            <?php else: ?>
                            <button onclick="openAddModalForEmployee(<?php echo e($employee->id); ?>, '<?php echo e($employee->name); ?>')"
                                class="payroll-action-btn payroll-action-add" title="<?php echo e(__('payroll.add_salary')); ?>">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->employeeSalary): ?>
                            <span class="payroll-amount payroll-amount-net" dir="ltr">
                                <?php echo e(number_format($employee->employeeSalary->net_salary, 2)); ?>

                            </span>
                            <?php else: ?>
                            <span class="payroll-no-data">-</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->employeeSalary): ?>
                            <span class="payroll-amount payroll-amount-deduction" dir="ltr">
                                <?php echo e(number_format($employee->employeeSalary->total_deductions + $employee->employeeSalary->income_tax + $employee->employeeSalary->social_insurance, 2)); ?>

                            </span>
                            <?php else: ?>
                            <span class="payroll-no-data">-</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->employeeSalary): ?>
                            <span class="payroll-amount payroll-amount-income" dir="ltr">
                                <?php echo e(number_format($employee->employeeSalary->total_allowances, 2)); ?>

                            </span>
                            <?php else: ?>
                            <span class="payroll-no-data">-</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->employeeSalary): ?>
                            <span class="payroll-amount payroll-amount-basic" dir="ltr">
                                <?php echo e(number_format($employee->employeeSalary->basic_salary, 2)); ?>

                            </span>
                            <?php else: ?>
                            <span class="payroll-no-data"><?php echo e(__('payroll.no_salary')); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->employeeSalary): ?>
                            <span class="payroll-date"><?php echo e($employee->employeeSalary->effective_date->format('Y-m-d')); ?></span>
                            <?php else: ?>
                            <span class="payroll-no-data">-</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="text-right">
                            <div class="payroll-employee-cell">
                                <div>
                                    <p class="payroll-employee-name"><?php echo e($employee->name); ?></p>
                                    <p class="payroll-employee-id"><?php echo e($employee->employee_id ?? '#N/A'); ?></p>
                                </div>
                                <div class="payroll-employee-avatar">
                                    <?php echo e(substr($employee->name, 0, 2)); ?>

                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="7" class="payroll-empty-state">
                            <div class="payroll-empty-content">
                                <div class="payroll-empty-icon">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                                <p class="payroll-empty-title"><?php echo e(__('payroll.no_employees')); ?></p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employees->hasPages()): ?>
        <div class="payroll-pagination">
            <?php echo e($employees->links()); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

</div>


<div id="salaryModal" class="payroll-modal hidden">
    <div class="payroll-modal-backdrop" onclick="closeModal()"></div>
    <div class="payroll-modal-content">
        <div class="payroll-modal-header">
            <h3 id="modalTitle"><?php echo e(__('payroll.add_salary')); ?></h3>
            <button onclick="closeModal()" class="payroll-modal-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="salaryForm" method="POST" class="payroll-modal-body">
            <?php echo csrf_field(); ?>
            <input type="hidden" id="formMethod" name="_method" value="POST">

            <div class="payroll-form-grid">
                <div class="payroll-form-full">
                    <label class="payroll-form-label"><?php echo e(__('payroll.select_employee')); ?> *</label>
                    <select name="user_id" id="user_id" required class="payroll-form-input">
                        <option value=""><?php echo e(__('payroll.select_employee')); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($emp->id); ?>"><?php echo e($emp->name); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.basic_salary')); ?> *</label>
                    <input type="number" step="0.01" name="basic_salary" id="basic_salary" required class="payroll-form-input">
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.allowances')); ?></label>
                    <input type="number" step="0.01" name="total_allowances" id="total_allowances" class="payroll-form-input" value="0">
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.deductions')); ?></label>
                    <input type="number" step="0.01" name="total_deductions" id="total_deductions" class="payroll-form-input" value="0">
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.effective_date')); ?> *</label>
                    <input type="date" name="effective_date" id="effective_date" required class="payroll-form-input">
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.currency')); ?></label>
                    <select name="currency" id="currency" class="payroll-form-input">
                        <option value="EGP">EGP</option>
                        <option value="USD">USD</option>
                        <option value="SAR">SAR</option>
                        <option value="AED">AED</option>
                    </select>
                </div>

                <div>
                    <label class="payroll-form-label"><?php echo e(__('payroll.payment_method')); ?></label>
                    <select name="payment_method" id="payment_method" class="payroll-form-input" onchange="toggleBankFields()">
                        <option value="bank_transfer"><?php echo e(__('payroll.bank_transfer')); ?></option>
                        <option value="cash"><?php echo e(__('payroll.cash')); ?></option>
                        <option value="wps">WPS</option>
                    </select>
                </div>

                <div class="payroll-form-full bank-fields">
                    <label class="payroll-form-label"><?php echo e(__('payroll.bank_name')); ?></label>
                    <input type="text" name="bank_name" id="bank_name" class="payroll-form-input">
                </div>

                <div class="bank-fields">
                    <label class="payroll-form-label"><?php echo e(__('payroll.bank_account')); ?></label>
                    <input type="text" name="bank_account" id="bank_account" class="payroll-form-input">
                </div>

                <div class="bank-fields">
                    <label class="payroll-form-label"><?php echo e(__('payroll.iban')); ?></label>
                    <input type="text" name="iban" id="iban" class="payroll-form-input">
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


<div id="deleteModal" class="payroll-modal hidden">
    <div class="payroll-modal-backdrop" onclick="closeDeleteModal()"></div>
    <div class="payroll-modal-content" style="max-width: 400px;">
        <div class="payroll-modal-header" style="background: linear-gradient(135deg, #fee2e2, #fef2f2); border-bottom-color: #fca5a5;">
            <h3 style="color: #991b1b;">
                <i class="fa-solid fa-exclamation-triangle" style="color: #dc2626;"></i>
                تأكيد الحذف
            </h3>
            <button onclick="closeDeleteModal()" class="payroll-modal-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="payroll-modal-body" style="text-align: center; padding: 2rem 1.5rem;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; border-radius: 50%; background: linear-gradient(135deg, #fee2e2, #fef2f2); display: flex; align-items: center; justify-content: center; border: 3px solid #fca5a5;">
                <i class="fa-solid fa-trash-can" style="font-size: 2rem; color: #dc2626;"></i>
            </div>
            <p style="font-size: 1rem; color: #374151; margin: 0 0 0.5rem; font-weight: 600;">هل أنت متأكد من حذف هذا الراتب؟</p>
            <p style="font-size: 0.85rem; color: #6b7280; margin: 0;">لن تتمكن من التراجع عن هذا الإجراء</p>
        </div>

        <div class="payroll-modal-footer" style="gap: 0.5rem;">
            <button onclick="confirmDelete()" class="payroll-delete-confirm-btn">
                <i class="fa-solid fa-trash-can"></i>
                حذف
            </button>
            <button onclick="closeDeleteModal()" class="payroll-cancel-btn">
                إلغاء
            </button>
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

    .payroll-filter-section {
        background: linear-gradient(135deg, #f8fafb, #f0f5f4);
        border-radius: 14px;
        padding: 1.25rem;
        border: 1px solid #e0e7e6;
    }

    .payroll-search-grid {
        display: flex;
        gap: 0.875rem;
        align-items: center;
    }

    .payroll-search-input-wrapper {
        position: relative;
        flex: 1;
    }

    .payroll-search-input {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #d1d5db;
        color: #374151;
        font-size: 0.88rem;
        border-radius: 10px;
        padding: 10px 40px 10px 14px;
        transition: all 0.25s ease;
        font-weight: 500;
    }

    .payroll-search-input:focus {
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
        outline: none;
    }

    .payroll-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 0.85rem;
        pointer-events: none;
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

    .payroll-action-add {
        color: #059669;
    }

    .payroll-action-add:hover {
        background: #d1fae5;
    }

    .payroll-amount {
        font-size: 0.88rem;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
    }

    .payroll-amount-net {
        color: #0d9488;
    }

    .payroll-amount-income {
        color: #059669;
    }

    .payroll-amount-deduction {
        color: #dc2626;
    }

    .payroll-amount-basic {
        color: #374151;
    }

    .payroll-no-data {
        color: #9ca3af;
        font-size: 0.82rem;
    }

    .payroll-date {
        font-size: 0.82rem;
        color: #6b7280;
        font-family: 'Inter', sans-serif;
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
        margin: 0;
    }

    .payroll-pagination {
        padding: 14px 20px;
        border-top: 1px solid #e8ecef;
        background: #f8fafb;
    }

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
        padding: 1.5rem;
        border-bottom: 1px solid #e8ecef;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(135deg, #f8fafb, #f1f5f4);
    }

    .payroll-modal-header h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
    }

    .payroll-modal-close {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .payroll-modal-close:hover {
        background: #e5e7eb;
        color: #374151;
    }

    .payroll-modal-body {
        padding: 1.5rem;
        max-height: 70vh;
        overflow-y: auto;
    }

    .payroll-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .payroll-form-full {
        grid-column: 1 / -1;
    }

    .payroll-form-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
    }

    .payroll-form-input {
        width: 100%;
        background: #f9fafb;
        border: 1.5px solid #e5e7eb;
        color: #374151;
        font-size: 0.88rem;
        border-radius: 10px;
        padding: 10px 14px;
        transition: all 0.25s ease;
    }

    .payroll-form-input:focus {
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
        outline: none;
        background: #ffffff;
    }

    .payroll-modal-footer {
        padding: 1.5rem;
        border-top: 1px solid #e8ecef;
        display: flex;
        gap: 0.75rem;
        justify-content: flex-end;
        background: #f8fafb;
    }

    .payroll-submit-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .payroll-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 16px rgba(0, 131, 143, 0.35);
    }

    .payroll-cancel-btn {
        padding: 10px 24px;
        background: #f3f4f6;
        color: #6b7280;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .payroll-cancel-btn:hover {
        background: #e5e7eb;
        color: #374151;
    }

    .bank-fields {
        display: block;
    }

    .bank-fields.hidden {
        display: none;
    }

    /* Toast Notification */
    .toast-notification {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%) translateY(-100px);
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        z-index: 9999;
        min-width: 300px;
        max-width: 500px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid #e5e7eb;
    }

    .toast-notification.show {
        transform: translateX(-50%) translateY(0);
    }

    .toast-notification.hidden {
        display: none;
    }

    .toast-notification.success {
        border-color: #6ee7b7;
        background: linear-gradient(135deg, #d1fae5, #ecfdf5);
    }

    .toast-notification.error {
        border-color: #fca5a5;
        background: linear-gradient(135deg, #fee2e2, #fef2f2);
    }

    .toast-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
    }

    .toast-notification.success .toast-content i {
        color: #059669;
        font-size: 1.25rem;
    }

    .toast-notification.error .toast-content i {
        color: #dc2626;
        font-size: 1.25rem;
    }

    .toast-content span {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a202c;
    }

    .toast-close {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        border: none;
        background: transparent;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .toast-close:hover {
        background: rgba(0, 0, 0, 0.05);
        color: #374151;
    }

    .payroll-delete-confirm-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .payroll-delete-confirm-btn:hover {
        background: linear-gradient(135deg, #b91c1c, #991b1b);
        transform: translateY(-1px);
        box-shadow: 0 5px 16px rgba(220, 38, 38, 0.35);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let toastTimeout;
    let deleteFormId = null;
    const salaryUpdateUrlTemplate = '<?php echo e(route("admin.payroll.salaries.update", ["id" => "__ID__"])); ?>';

    function clearHiddenUserIdInput() {
        const hiddenInput = document.getElementById('hidden_user_id');
        if (hiddenInput) {
            hiddenInput.remove();
        }
    }

    function setHiddenUserIdInput(userId) {
        let hiddenInput = document.getElementById('hidden_user_id');
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.id = 'hidden_user_id';
            hiddenInput.name = 'user_id';
            document.getElementById('salaryForm').appendChild(hiddenInput);
        }

        hiddenInput.value = userId;
    }

    function openDeleteModal(salaryId) {
        deleteFormId = salaryId;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        deleteFormId = null;
    }

    function confirmDelete() {
        if (deleteFormId) {
            document.getElementById('delete-form-' + deleteFormId).submit();
        }
    }

    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');
        const toastIcon = document.getElementById('toast-icon');

        // Clear existing timeout
        if (toastTimeout) {
            clearTimeout(toastTimeout);
        }

        // Set message and type
        toastMessage.textContent = message;
        toast.className = 'toast-notification show ' + type;

        // Set icon
        if (type === 'success') {
            toastIcon.className = 'fa-solid fa-check-circle';
        } else {
            toastIcon.className = 'fa-solid fa-exclamation-circle';
        }

        // Auto hide after 5 seconds
        toastTimeout = setTimeout(() => {
            closeToast();
        }, 5000);
    }

    function closeToast() {
        const toast = document.getElementById('toast');
        toast.classList.remove('show');
        setTimeout(() => {
            toast.classList.add('hidden');
        }, 300);
    }

    // Show toast on page load if there are messages
    <?php if(session('success')): ?>
        showToast('<?php echo e(session('success')); ?>', 'success');
    <?php endif; ?>

    <?php if(session('error')): ?>
        showToast('<?php echo e(session('error')); ?>', 'error');
    <?php endif; ?>

    <?php if($errors->any()): ?>
        showToast('<?php echo e($errors->first()); ?>', 'error');
    <?php endif; ?>
    function toggleBankFields() {
        const paymentMethod = document.getElementById('payment_method').value;
        const bankFields = document.querySelectorAll('.bank-fields');

        if (paymentMethod === 'bank_transfer') {
            bankFields.forEach(field => field.classList.remove('hidden'));
        } else {
            bankFields.forEach(field => field.classList.add('hidden'));
        }
    }

    function openAddModal() {
        document.getElementById('modalTitle').textContent = '<?php echo e(__("payroll.add_salary")); ?>';
        document.getElementById('salaryForm').action = '<?php echo e(route("admin.payroll.salaries.store")); ?>';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('salaryForm').reset();
        clearHiddenUserIdInput();

        // Enable user select and reset values
        const userSelect = document.getElementById('user_id');
        userSelect.disabled = false;
        userSelect.value = '';

        // Set default values
        document.getElementById('payment_method').value = 'bank_transfer';
        document.getElementById('currency').value = 'EGP';
        document.getElementById('total_allowances').value = '0';
        document.getElementById('total_deductions').value = '0';

        // Set today's date as default
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('effective_date').value = today;

        toggleBankFields();
        document.getElementById('salaryModal').classList.remove('hidden');
    }

    function openAddModalForEmployee(userId, userName) {
        // First open the modal with reset
        document.getElementById('modalTitle').textContent = '<?php echo e(__("payroll.add_salary")); ?> - ' + userName;
        document.getElementById('salaryForm').action = '<?php echo e(route("admin.payroll.salaries.store")); ?>';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('salaryForm').reset();
        clearHiddenUserIdInput();

        // Set default values
        document.getElementById('payment_method').value = 'bank_transfer';
        document.getElementById('currency').value = 'EGP';
        document.getElementById('total_allowances').value = '0';
        document.getElementById('total_deductions').value = '0';

        // Set today's date as default
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('effective_date').value = today;

        // Set and disable user select
        const userSelect = document.getElementById('user_id');
        userSelect.value = userId;
        userSelect.disabled = true;

        // Keep a hidden user_id because disabled selects are not submitted.
        setHiddenUserIdInput(userId);

        toggleBankFields();
        document.getElementById('salaryModal').classList.remove('hidden');
    }

    function openEditModal(id, salary) {
        document.getElementById('modalTitle').textContent = '<?php echo e(__("payroll.edit_salary")); ?>';
        document.getElementById('salaryForm').action = salaryUpdateUrlTemplate.replace('__ID__', id);
        document.getElementById('formMethod').value = 'PATCH';

        // Remove hidden input if exists
        clearHiddenUserIdInput();

        document.getElementById('user_id').value = salary.user_id;
        document.getElementById('user_id').disabled = true;
        setHiddenUserIdInput(salary.user_id);
        document.getElementById('basic_salary').value = salary.basic_salary;
        document.getElementById('total_allowances').value = salary.total_allowances;
        document.getElementById('total_deductions').value = salary.total_deductions;
        document.getElementById('effective_date').value = salary.effective_date;
        document.getElementById('currency').value = salary.currency;
        document.getElementById('payment_method').value = salary.payment_method;
        document.getElementById('bank_name').value = salary.bank_name || '';
        document.getElementById('bank_account').value = salary.bank_account || '';
        document.getElementById('iban').value = salary.iban || '';

        toggleBankFields();
        document.getElementById('salaryModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('salaryModal').classList.add('hidden');
        clearHiddenUserIdInput();
        document.getElementById('user_id').disabled = false;
    }

    document.getElementById('salaryForm').addEventListener('submit', function (event) {
        const formMethod = (document.getElementById('formMethod').value || 'POST').toUpperCase();
        const userSelect = document.getElementById('user_id');

        if (formMethod !== 'POST') {
            return;
        }

        if (userSelect.disabled && userSelect.value) {
            setHiddenUserIdInput(userSelect.value);
        }

        const hiddenUserId = document.getElementById('hidden_user_id')?.value;
        const hasUserId = Boolean((!userSelect.disabled && userSelect.value) || hiddenUserId);

        if (!hasUserId) {
            event.preventDefault();
            showToast('<?php echo e(__('payroll.select_employee')); ?>', 'error');
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/hr/payroll/salaries.blade.php ENDPATH**/ ?>