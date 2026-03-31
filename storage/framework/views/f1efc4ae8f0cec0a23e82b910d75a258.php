

<?php $__env->startSection('title', __('payroll.payslip')); ?>
<?php $__env->startSection('page_title', __('payroll.payslip')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .payslip-content, .payslip-content * {
            visibility: visible;
        }
        .payslip-content {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        
        
        <div class="no-print">
            <a href="<?php echo e(route('payroll.index')); ?>" class="inline-flex items-center text-teal-600 hover:text-teal-700 font-medium">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                <?php echo e(__('payroll.salary_history')); ?>

            </a>
        </div>

        
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden payslip-content">
                
                
                <div class="bg-gradient-to-r from-teal-600 to-teal-700 px-4 py-5 text-white sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h1 class="text-2xl font-bold"><?php echo e(__('payroll.payslip')); ?></h1>
                            <p class="text-teal-100 mt-1"><?php echo e($payslip->payrollRun->period); ?></p>
                        </div>
                        <div class="text-start md:text-right">
                            <p class="text-sm text-teal-100"><?php echo e(__('payroll.payslip_number')); ?></p>
                            <p class="text-lg font-bold"><?php echo e($payslip->payslip_number); ?></p>
                        </div>
                    </div>
                </div>

                
                <div class="border-b border-gray-200 bg-gray-50 px-4 py-5 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('payroll.employee_name')); ?></p>
                            <p class="text-lg font-semibold text-gray-900"><?php echo e($payslip->user->name); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('payroll.employee_id')); ?></p>
                            <p class="text-lg font-semibold text-gray-900"><?php echo e($payslip->user->employee_id ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('payroll.payment_date')); ?></p>
                            <p class="text-lg font-semibold text-gray-900"><?php echo e($payslip->payrollRun->payment_date->format('d M Y')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600"><?php echo e(__('payroll.period')); ?></p>
                            <p class="text-lg font-semibold text-gray-900"><?php echo e($payslip->payrollRun->start_date->format('d M')); ?> - <?php echo e($payslip->payrollRun->end_date->format('d M Y')); ?></p>
                        </div>
                    </div>
                </div>

                
                <div class="px-4 py-5 sm:px-6 lg:px-8">
                    
                    
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fa-solid fa-plus-circle text-green-600 mr-2"></i>
                            <?php echo e(__('payroll.earnings')); ?>

                        </h3>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-700"><?php echo e(__('payroll.basic_salary')); ?></span>
                                <span class="font-semibold text-gray-900"><?php echo e(number_format($payslip->basic_salary, 2)); ?></span>
                            </div>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payslip->allowances_breakdown): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($payslip->allowances_breakdown['base_allowances']) && $payslip->allowances_breakdown['base_allowances'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700"><?php echo e(__('payroll.base_allowances')); ?></span>
                                        <span class="font-semibold text-green-600"><?php echo e(number_format($payslip->allowances_breakdown['base_allowances'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($payslip->allowances_breakdown['overtime']) && $payslip->allowances_breakdown['overtime'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700"><?php echo e(__('payroll.overtime')); ?> (<?php echo e($payslip->overtime_hours); ?> <?php echo e(__('payroll.hours')); ?>)</span>
                                        <span class="font-semibold text-green-600"><?php echo e(number_format($payslip->allowances_breakdown['overtime'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($payslip->allowances_breakdown['additional']) && $payslip->allowances_breakdown['additional'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700"><?php echo e(__('payroll.additional')); ?></span>
                                        <span class="font-semibold text-green-600"><?php echo e(number_format($payslip->allowances_breakdown['additional'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            
                            <div class="flex justify-between items-center py-3 bg-green-50 rounded-lg px-3 mt-2">
                                <span class="font-bold text-gray-900"><?php echo e(__('payroll.gross_salary')); ?></span>
                                <span class="font-bold text-green-600 text-lg"><?php echo e(number_format($payslip->gross_salary, 2)); ?></span>
                            </div>
                        </div>
                    </div>

                    
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fa-solid fa-minus-circle text-red-600 mr-2"></i>
                            <?php echo e(__('payroll.deductions')); ?>

                        </h3>
                        <div class="space-y-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payslip->income_tax > 0): ?>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-700"><?php echo e(__('payroll.income_tax')); ?></span>
                                    <span class="font-semibold text-red-600"><?php echo e(number_format($payslip->income_tax, 2)); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payslip->social_insurance > 0): ?>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-700"><?php echo e(__('payroll.social_insurance')); ?></span>
                                    <span class="font-semibold text-red-600"><?php echo e(number_format($payslip->social_insurance, 2)); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payslip->deductions_breakdown): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($payslip->deductions_breakdown['base_deductions']) && $payslip->deductions_breakdown['base_deductions'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700"><?php echo e(__('payroll.base_deductions')); ?></span>
                                        <span class="font-semibold text-red-600"><?php echo e(number_format($payslip->deductions_breakdown['base_deductions'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($payslip->deductions_breakdown['late']) && $payslip->deductions_breakdown['late'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700"><?php echo e(__('payroll.late_deduction')); ?> (<?php echo e($payslip->late_days); ?> <?php echo e(__('payroll.late_days')); ?>)</span>
                                        <span class="font-semibold text-red-600"><?php echo e(number_format($payslip->deductions_breakdown['late'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($payslip->deductions_breakdown['absent']) && $payslip->deductions_breakdown['absent'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700"><?php echo e(__('payroll.absent_deduction')); ?> (<?php echo e($payslip->absent_days); ?> <?php echo e(__('payroll.absent_days')); ?>)</span>
                                        <span class="font-semibold text-red-600"><?php echo e(number_format($payslip->deductions_breakdown['absent'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($payslip->deductions_breakdown['additional']) && $payslip->deductions_breakdown['additional'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-700"><?php echo e(__('payroll.additional')); ?></span>
                                        <span class="font-semibold text-red-600"><?php echo e(number_format($payslip->deductions_breakdown['additional'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="bg-gradient-to-r from-teal-50 to-teal-100 rounded-xl border-2 border-teal-200 p-5 sm:p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-teal-700 font-medium mb-1"><?php echo e(__('payroll.net_salary')); ?></p>
                                <p class="text-3xl font-bold text-teal-900 sm:text-4xl"><?php echo e(number_format($payslip->net_salary, 2)); ?></p>
                            </div>
                            <div class="bg-teal-600 text-white rounded-full p-4">
                                <i class="fa-solid fa-money-bill-wave text-3xl"></i>
                            </div>
                        </div>
                    </div>

                    
                    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-blue-700 font-medium"><?php echo e(__('payroll.working_days')); ?></p>
                            <p class="text-2xl font-bold text-blue-900 mt-1"><?php echo e($payslip->working_days); ?></p>
                        </div>
                        <div class="bg-red-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-red-700 font-medium"><?php echo e(__('payroll.absent_days')); ?></p>
                            <p class="text-2xl font-bold text-red-900 mt-1"><?php echo e($payslip->absent_days); ?></p>
                        </div>
                        <div class="bg-orange-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-orange-700 font-medium"><?php echo e(__('payroll.late_days')); ?></p>
                            <p class="text-2xl font-bold text-orange-900 mt-1"><?php echo e($payslip->late_days); ?></p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4 text-center">
                            <p class="text-sm text-green-700 font-medium"><?php echo e(__('payroll.overtime_hours')); ?></p>
                            <p class="text-2xl font-bold text-green-900 mt-1"><?php echo e($payslip->overtime_hours); ?></p>
                        </div>
                    </div>

                </div>

                
                <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                    <div class="text-sm text-gray-600">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payslip->sent_at): ?>
                            <i class="fa-solid fa-check-circle text-green-600 mr-1"></i>
                            <?php echo e(__('payroll.sent_at')); ?>: <?php echo e($payslip->sent_at->format('d M Y H:i')); ?>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <button onclick="window.print()" class="no-print px-6 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium">
                        <i class="fa-solid fa-download mr-2"></i>
                        <?php echo e(__('payroll.download_pdf')); ?>

                    </button>
                </div>

            </div>

        </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/payroll/payslip.blade.php ENDPATH**/ ?>