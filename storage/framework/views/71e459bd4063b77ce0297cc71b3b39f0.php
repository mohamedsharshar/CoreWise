

<?php $__env->startSection('title', __('payroll.calculate_payroll')); ?>
<?php $__env->startSection('page_title', __('payroll.payroll_management')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        
        
        <div class="bg-white rounded-xl shadow-md p-2">
            <div class="flex gap-2 overflow-x-auto">
                <a href="<?php echo e(route('hr.payroll.transactions')); ?>" class="px-6 py-3 rounded-lg font-medium transition-colors <?php echo e(request()->routeIs('hr.payroll.transactions') ? 'bg-teal-600 text-white' : 'text-gray-600 hover:bg-gray-100'); ?>">
                    <i class="fa-solid fa-money-bill-transfer mr-2"></i>
                    <?php echo e(__('payroll.financial_transactions')); ?>

                </a>
                <a href="<?php echo e(route('hr.payroll.overtime')); ?>" class="px-6 py-3 rounded-lg font-medium transition-colors <?php echo e(request()->routeIs('hr.payroll.overtime') ? 'bg-teal-600 text-white' : 'text-gray-600 hover:bg-gray-100'); ?>">
                    <i class="fa-solid fa-clock mr-2"></i>
                    <?php echo e(__('payroll.overtime_management')); ?>

                </a>
                <a href="<?php echo e(route('hr.payroll.calculate')); ?>" class="px-6 py-3 rounded-lg font-medium transition-colors <?php echo e(request()->routeIs('hr.payroll.calculate') ? 'bg-teal-600 text-white' : 'text-gray-600 hover:bg-gray-100'); ?>">
                    <i class="fa-solid fa-calculator mr-2"></i>
                    <?php echo e(__('payroll.calculate_payroll')); ?>

                </a>
                <a href="<?php echo e(route('hr.payroll.runs')); ?>" class="px-6 py-3 rounded-lg font-medium transition-colors <?php echo e(request()->routeIs('hr.payroll.runs*') ? 'bg-teal-600 text-white' : 'text-gray-600 hover:bg-gray-100'); ?>">
                    <i class="fa-solid fa-list mr-2"></i>
                    <?php echo e(__('payroll.payroll_runs')); ?>

                </a>
            </div>
        </div>
        
        
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <i class="fa-solid fa-calculator text-6xl text-teal-600 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-900 mb-2"><?php echo e(__('payroll.calculate_payroll')); ?></h2>
            <p class="text-gray-600"><?php echo e(__('Coming Soon')); ?></p>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/payroll/calculate.blade.php ENDPATH**/ ?>