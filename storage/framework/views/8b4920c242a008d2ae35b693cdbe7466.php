

<?php $__env->startSection('title', __('payroll.my_salary')); ?>
<?php $__env->startSection('page_title', __('payroll.my_salary')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($displayData): ?>
                
                <div style="background-color: #0A6270;" class="rounded-2xl shadow-xl p-8 mb-8 text-white">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-white/80 text-sm font-medium">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestPayslip): ?>
                                    <?php echo e(__('payroll.latest_payslip')); ?> - <?php echo e($latestPayslip->payrollRun->period); ?>

                                <?php else: ?>
                                    <?php echo e(__('payroll.current_salary')); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                            <h2 class="text-4xl font-bold mt-2"><?php echo e(number_format($displayData->net_salary, 2)); ?> <?php echo e($displayData->currency ?? 'EGP'); ?></h2>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-4">
                            <i class="fa-solid fa-wallet text-4xl"></i>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                            <p class="text-white/80 text-xs font-medium"><?php echo e(__('payroll.basic_salary')); ?></p>
                            <p class="text-2xl font-bold mt-1"><?php echo e(number_format($displayData->basic_salary, 2)); ?></p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                            <p class="text-white/80 text-xs font-medium"><?php echo e(__('payroll.allowances')); ?></p>
                            <p class="text-2xl font-bold mt-1 text-green-300">+<?php echo e(number_format($displayData->total_allowances, 2)); ?></p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                            <p class="text-white/80 text-xs font-medium"><?php echo e(__('payroll.deductions')); ?></p>
                            <p class="text-2xl font-bold mt-1 text-red-300">-<?php echo e(number_format(($displayData->total_deductions ?? 0) + ($displayData->income_tax ?? 0) + ($displayData->social_insurance ?? 0), 2)); ?></p>
                        </div>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fa-solid fa-arrow-trend-up text-green-600 mr-2"></i>
                            <?php echo e(__('payroll.earnings')); ?>

                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600"><?php echo e(__('payroll.basic_salary')); ?></span>
                                <span class="font-semibold text-gray-900"><?php echo e(number_format($displayData->basic_salary, 2)); ?></span>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestPayslip && isset($latestPayslip->allowances_breakdown)): ?>
                                <?php
                                    $breakdown = is_array($latestPayslip->allowances_breakdown) 
                                        ? $latestPayslip->allowances_breakdown 
                                        : json_decode($latestPayslip->allowances_breakdown, true);
                                ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($breakdown['base_allowances']) && $breakdown['base_allowances'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600 text-sm"><?php echo e(__('payroll.base_allowances')); ?></span>
                                        <span class="font-semibold text-green-600"><?php echo e(number_format($breakdown['base_allowances'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($breakdown['overtime']) && $breakdown['overtime'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600 text-sm flex items-center">
                                            <i class="fa-solid fa-clock text-amber-500 mr-1"></i>
                                            <?php echo e(__('payroll.overtime')); ?>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($latestPayslip->overtime_hours)): ?>
                                                <span class="text-xs text-gray-400 mr-1">(<?php echo e($latestPayslip->overtime_hours); ?> <?php echo e(__('payroll.hours')); ?>)</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <span class="font-semibold text-amber-600"><?php echo e(number_format($breakdown['overtime'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($breakdown['additional']) && $breakdown['additional'] > 0): ?>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600 text-sm"><?php echo e(__('payroll.additional_income')); ?></span>
                                        <span class="font-semibold text-green-600"><?php echo e(number_format($breakdown['additional'], 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php else: ?>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-600"><?php echo e(__('payroll.allowances')); ?></span>
                                    <span class="font-semibold text-green-600"><?php echo e(number_format($displayData->total_allowances, 2)); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="flex justify-between items-center py-3 bg-green-50 rounded-lg px-3">
                                <span class="font-bold text-gray-900"><?php echo e(__('payroll.gross_salary')); ?></span>
                                <span class="font-bold text-green-600 text-lg"><?php echo e(number_format($displayData->gross_salary ?? ($displayData->basic_salary + $displayData->total_allowances), 2)); ?></span>
                            </div>
                        </div>
                    </div>

                    
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fa-solid fa-arrow-trend-down text-red-600 mr-2"></i>
                            <?php echo e(__('payroll.taxes_and_deductions')); ?>

                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600"><?php echo e(__('payroll.income_tax')); ?></span>
                                <span class="font-semibold text-red-600"><?php echo e(number_format($displayData->income_tax ?? 0, 2)); ?></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600"><?php echo e(__('payroll.social_insurance')); ?></span>
                                <span class="font-semibold text-red-600"><?php echo e(number_format($displayData->social_insurance ?? 0, 2)); ?></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600"><?php echo e(__('payroll.deductions')); ?></span>
                                <span class="font-semibold text-red-600"><?php echo e(number_format($displayData->total_deductions ?? 0, 2)); ?></span>
                            </div>
                            <div class="flex justify-between items-center py-3 rounded-lg px-3" style="background-color: rgba(10, 98, 112, 0.1);">
                                <span class="font-bold text-gray-900"><?php echo e(__('payroll.net_salary')); ?></span>
                                <span class="font-bold text-lg" style="color: #0A6270;"><?php echo e(number_format($displayData->net_salary, 2)); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fa-solid fa-clock-rotate-left text-teal-600 mr-2"></i>
                    <?php echo e(__('payroll.salary_history')); ?>

                </h3>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payslips->count() > 0): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $payslips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payslip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <a href="<?php echo e(route('payroll.payslip', $payslip->id)); ?>" class="block bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-5 hover:shadow-lg transition-all duration-200 border-2 border-transparent hover:border-teal-500">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-medium text-gray-600"><?php echo e($payslip->payrollRun->period); ?></span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payslip->status === 'sent'): ?>
                                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                            <?php echo e(__('payroll.sent')); ?>

                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <p class="text-2xl font-bold text-gray-900"><?php echo e(number_format($payslip->net_salary, 2)); ?></p>
                                    <p class="text-xs text-gray-500 mt-1"><?php echo e($payslip->payslip_number); ?></p>
                                </div>
                                <div class="flex items-center justify-between text-xs text-gray-600">
                                    <span><i class="fa-solid fa-calendar mr-1"></i> <?php echo e($payslip->created_at->format('d M Y')); ?></span>
                                    <span class="text-teal-600 font-medium"><?php echo e(__('payroll.view_payslip')); ?> <i class="fa-solid fa-arrow-right ml-1"></i></span>
                                </div>
                            </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    
                    <div class="mt-6">
                        <?php echo e($payslips->links()); ?>

                    </div>
                <?php else: ?>
                    <div class="text-center py-12">
                        <i class="fa-solid fa-file-invoice-dollar text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg"><?php echo e(__('payroll.no_payslips')); ?></p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

        </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\payroll\index.blade.php ENDPATH**/ ?>