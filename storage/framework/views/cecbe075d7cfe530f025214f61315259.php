
<div class="payroll-tabs-wrapper">
    <div class="payroll-tabs-container">
        <a href="<?php echo e(route('admin.payroll.salaries')); ?>" 
           class="payroll-tab <?php echo e(request()->routeIs('admin.payroll.salaries') ? 'active' : ''); ?>">
            <i class="fa-solid fa-wallet"></i>
            <span><?php echo e(__('payroll.employee_salaries')); ?></span>
        </a>
        <a href="<?php echo e(route('admin.payroll.transactions')); ?>" 
           class="payroll-tab <?php echo e(request()->routeIs('admin.payroll.transactions') ? 'active' : ''); ?>">
            <i class="fa-solid fa-money-bill-transfer"></i>
            <span><?php echo e(__('payroll.financial_transactions')); ?></span>
        </a>
        <a href="<?php echo e(route('admin.payroll.overtime')); ?>" 
           class="payroll-tab <?php echo e(request()->routeIs('admin.payroll.overtime') ? 'active' : ''); ?>">
            <i class="fa-regular fa-clock"></i>
            <span><?php echo e(__('payroll.overtime_management')); ?></span>
        </a>
        <a href="<?php echo e(route('admin.payroll.calculate')); ?>" 
           class="payroll-tab <?php echo e(request()->routeIs('admin.payroll.calculate') ? 'active' : ''); ?>">
            <i class="fa-solid fa-calculator"></i>
            <span><?php echo e(__('payroll.calculate_payroll')); ?></span>
        </a>
        <a href="<?php echo e(route('admin.payroll.runs')); ?>" 
           class="payroll-tab <?php echo e(request()->routeIs('admin.payroll.runs*') ? 'active' : ''); ?>">
            <i class="fa-solid fa-list-ul"></i>
            <span><?php echo e(__('payroll.payroll_runs')); ?></span>
        </a>
    </div>
</div>

<style>
.payroll-tabs-wrapper {
    margin-bottom: 1.5rem;
}

.payroll-tabs-container {
    display: inline-flex;
    background: #ffffff;
    border-radius: 14px;
    padding: 5px;
    gap: 4px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    border: 1px solid #e8ecef;
    flex-wrap: wrap;
}

.payroll-tab {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 22px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
    color: #6b7280;
    position: relative;
    overflow: hidden;
}

.payroll-tab:hover:not(.active) {
    background: linear-gradient(135deg, #ecfdf5, #e0f7fa);
    color: #00838f;
    transform: translateY(-1px);
}

.payroll-tab.active {
    background: linear-gradient(135deg, #00838f, #00695c);
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(0, 131, 143, 0.35);
}

.payroll-tab.active::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
    pointer-events: none;
}

.payroll-tab i {
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .payroll-tabs-container {
        width: 100%;
        display: grid;
        grid-template-columns: 1fr 1fr;
    }
    
    .payroll-tab {
        justify-content: center;
        padding: 10px 14px;
        font-size: 0.78rem;
    }
}
</style>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/hr/payroll/_tabs.blade.php ENDPATH**/ ?>