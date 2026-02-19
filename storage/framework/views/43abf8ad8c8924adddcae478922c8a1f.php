

<?php $__env->startSection('title', __('payroll.manage_transactions')); ?>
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
        
        
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900"><?php echo e(__('payroll.manage_transactions')); ?></h2>
                <p class="text-gray-600 mt-1"><?php echo e(__('payroll.financial_transactions')); ?></p>
            </div>
            <button onclick="openAddModal()" class="px-6 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium shadow-lg">
                <i class="fa-solid fa-plus mr-2"></i>
                <?php echo e(__('payroll.add_transaction')); ?>

            </button>
        </div>

            
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.select_employee')); ?></label>
                        <select name="user_id" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                            <option value=""><?php echo e(__('payroll.all_employees')); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <option value="<?php echo e($employee->id); ?>" <?php echo e(request('user_id') == $employee->id ? 'selected' : ''); ?>>
                                    <?php echo e($employee->name); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.transaction_type')); ?></label>
                        <select name="type" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                            <option value=""><?php echo e(__('payroll.all_employees')); ?></option>
                            <option value="income" <?php echo e(request('type') == 'income' ? 'selected' : ''); ?>><?php echo e(__('payroll.income')); ?></option>
                            <option value="deduction" <?php echo e(request('type') == 'deduction' ? 'selected' : ''); ?>><?php echo e(__('payroll.deduction')); ?></option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.status')); ?></label>
                        <select name="status" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                            <option value=""><?php echo e(__('payroll.all_employees')); ?></option>
                            <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>><?php echo e(__('payroll.pending')); ?></option>
                            <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>><?php echo e(__('payroll.approved')); ?></option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.select_month')); ?></label>
                        <input type="month" name="month" value="<?php echo e(request('month')); ?>" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit" class="px-6 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium">
                            <i class="fa-solid fa-filter mr-2"></i>
                            <?php echo e(__('payroll.filter')); ?>

                        </button>
                        <a href="<?php echo e(route('hr.payroll.transactions')); ?>" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                            <i class="fa-solid fa-rotate-right mr-2"></i>
                            <?php echo e(__('payroll.cancel')); ?>

                        </a>
                    </div>
                </form>
            </div>

            
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 table-fixed">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="w-64 px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider"><?php echo e(__('payroll.employee_name')); ?></th>
                                <th class="w-32 px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider"><?php echo e(__('payroll.transaction_type')); ?></th>
                                <th class="w-40 px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider"><?php echo e(__('payroll.category')); ?></th>
                                <th class="w-32 px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider"><?php echo e(__('payroll.amount')); ?></th>
                                <th class="w-36 px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider"><?php echo e(__('payroll.transaction_date')); ?></th>
                                <th class="w-28 px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider"><?php echo e(__('payroll.status')); ?></th>
                                <th class="w-28 px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider"><?php echo e(__('payroll.edit')); ?></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end">
                                            <div class="text-right mr-4">
                                                <div class="text-sm font-medium text-gray-900"><?php echo e($transaction->user->name); ?></div>
                                                <div class="text-xs text-gray-500"><?php echo e($transaction->user->employee_id ?? 'N/A'); ?></div>
                                            </div>
                                            <div class="flex-shrink-0 h-10 w-10 bg-teal-100 rounded-full flex items-center justify-center">
                                                <span class="text-teal-700 font-semibold text-sm"><?php echo e(substr($transaction->user->name, 0, 2)); ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($transaction->type === 'income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                            <i class="fa-solid <?php echo e($transaction->type === 'income' ? 'fa-arrow-up' : 'fa-arrow-down'); ?> mr-1"></i>
                                            <?php echo e(__('payroll.' . $transaction->type)); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="text-sm font-medium text-gray-900"><?php echo e($transaction->category); ?></div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($transaction->name && $transaction->name !== $transaction->category): ?>
                                            <div class="text-xs text-gray-500 truncate"><?php echo e($transaction->name); ?></div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="text-sm font-bold <?php echo e($transaction->type === 'income' ? 'text-green-600' : 'text-red-600'); ?>">
                                            <?php echo e($transaction->type === 'income' ? '+' : '-'); ?><?php echo e(number_format($transaction->amount, 2)); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm text-gray-500">
                                        <div class="flex items-center justify-center">
                                            <i class="fa-regular fa-calendar mr-1"></i>
                                            <span><?php echo e($transaction->effective_date ? $transaction->effective_date->format('d M Y') : '-'); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($transaction->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                            <?php echo e(__('payroll.' . $transaction->status)); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$transaction->payroll_run_id): ?>
                                            <div class="flex items-center justify-center gap-2">
                                                <button onclick="openEditModal(<?php echo e($transaction->id); ?>, <?php echo e(json_encode($transaction)); ?>)" class="text-teal-600 hover:text-teal-900 hover:bg-teal-50 p-2 rounded-lg transition-colors" title="<?php echo e(__('payroll.edit')); ?>">
                                                    <i class="fa-solid fa-edit"></i>
                                                </button>
                                                <form action="<?php echo e(route('hr.payroll.transactions.delete', $transaction->id)); ?>" method="POST" class="inline" onsubmit="return confirm('<?php echo e(__('payroll.delete')); ?>?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="text-red-600 hover:text-red-900 hover:bg-red-50 p-2 rounded-lg transition-colors" title="<?php echo e(__('payroll.delete')); ?>">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs">
                                                <i class="fa-solid fa-lock"></i>
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-inbox text-6xl text-gray-300 mb-4"></i>
                                            <p class="text-gray-500 text-lg font-medium"><?php echo e(__('payroll.no_transactions')); ?></p>
                                            <p class="text-gray-400 text-sm mt-2"><?php echo e(__('Click the button above to add your first transaction')); ?></p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($transactions->hasPages()): ?>
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-700">
                                <?php echo e(__('payroll.showing')); ?> 
                                <span class="font-medium"><?php echo e($transactions->firstItem()); ?></span>
                                <?php echo e(__('payroll.to')); ?>

                                <span class="font-medium"><?php echo e($transactions->lastItem()); ?></span>
                                <?php echo e(__('payroll.of')); ?>

                                <span class="font-medium"><?php echo e($transactions->total()); ?></span>
                                <?php echo e(__('payroll.results')); ?>

                            </div>
                            <div>
                                <?php echo e($transactions->links()); ?>

                            </div>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

        </div>
    </div>

    
    <div id="transactionModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-gradient-to-r from-teal-600 to-teal-700 px-6 py-4 flex items-center justify-between">
                <h3 id="modalTitle" class="text-xl font-bold text-white"><?php echo e(__('payroll.add_transaction')); ?></h3>
                <button onclick="closeModal()" class="text-white hover:text-gray-200">
                    <i class="fa-solid fa-times text-2xl"></i>
                </button>
            </div>
            
            <form id="transactionForm" method="POST" class="p-6">
                <?php echo csrf_field(); ?>
                <input type="hidden" id="formMethod" name="_method" value="POST">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.select_employee')); ?> *</label>
                        <select name="user_id" id="user_id" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                            <option value=""><?php echo e(__('payroll.select_employee')); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <option value="<?php echo e($employee->id); ?>"><?php echo e($employee->name); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.transaction_type')); ?> *</label>
                        <select name="type" id="type" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                            <option value="income"><?php echo e(__('payroll.income')); ?></option>
                            <option value="deduction"><?php echo e(__('payroll.deduction')); ?></option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.category')); ?> *</label>
                        <input type="text" name="category" id="category" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.amount')); ?> *</label>
                        <input type="number" step="0.01" name="amount" id="amount" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.transaction_date')); ?> *</label>
                        <input type="date" name="effective_date" id="effective_date" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('payroll.description')); ?></label>
                        <input type="text" name="name" id="name" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('Notes')); ?></label>
                        <textarea name="notes" id="notes" rows="3" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500"></textarea>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="is_taxable" id="is_taxable" value="1" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label for="is_taxable" class="ml-2 text-sm text-gray-700"><?php echo e(__('payroll.is_taxable')); ?></label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="is_social_insurance" id="is_social_insurance" value="1" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label for="is_social_insurance" class="ml-2 text-sm text-gray-700"><?php echo e(__('payroll.is_social_insurance')); ?></label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="is_recurring" id="is_recurring" value="1" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                        <label for="is_recurring" class="ml-2 text-sm text-gray-700"><?php echo e(__('payroll.is_recurring')); ?></label>
                    </div>
                </div>
                
                <div class="mt-6 flex gap-3">
                    <button type="submit" class="flex-1 px-6 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors font-medium">
                        <i class="fa-solid fa-save mr-2"></i>
                        <?php echo e(__('payroll.save')); ?>

                    </button>
                    <button type="button" onclick="closeModal()" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                        <?php echo e(__('payroll.cancel')); ?>

                    </button>
                </div>
            </form>
        </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function openAddModal() {
        document.getElementById('modalTitle').textContent = '<?php echo e(__('payroll.add_transaction')); ?>';
        document.getElementById('transactionForm').action = '<?php echo e(route('hr.payroll.transactions.store')); ?>';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('transactionForm').reset();
        document.getElementById('transactionModal').classList.remove('hidden');
    }

    function openEditModal(id, transaction) {
        document.getElementById('modalTitle').textContent = '<?php echo e(__('payroll.edit_transaction')); ?>';
        document.getElementById('transactionForm').action = `/dashboard/hr/payroll/transactions/${id}`;
        document.getElementById('formMethod').value = 'PATCH';
        
        document.getElementById('user_id').value = transaction.user_id;
        document.getElementById('type').value = transaction.type;
        document.getElementById('category').value = transaction.category;
        document.getElementById('name').value = transaction.name || transaction.category;
        document.getElementById('amount').value = transaction.amount;
        document.getElementById('effective_date').value = transaction.effective_date;
        document.getElementById('notes').value = transaction.notes || '';
        document.getElementById('is_taxable').checked = transaction.is_taxable;
        document.getElementById('is_social_insurance').checked = transaction.is_social_insurance;
        document.getElementById('is_recurring').checked = transaction.is_recurring;
        
        document.getElementById('transactionModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('transactionModal').classList.add('hidden');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/payroll/transactions.blade.php ENDPATH**/ ?>