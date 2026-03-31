
<div class="glass-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800"><?php echo e(__('profile.job_info')); ?></h3>
        <a href="<?php echo e(route('profile.edit')); ?>" class="text-sm text-[#00838f] font-bold hover:underline"><?php echo e(__('profile.edit')); ?></a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.job_title')); ?> (<?php echo e(app()->getLocale() == 'ar' ? 'عربي' : 'Arabic'); ?>)</p>
            <p class="font-semibold text-gray-700"><?php echo e($user->job_title ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.job_title')); ?> (<?php echo e(app()->getLocale() == 'ar' ? 'إنجليزي' : 'English'); ?>)</p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->job_title_en ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.department')); ?></p>
            <p class="font-semibold text-gray-700"><?php echo e($user->department ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.employee_id')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->employee_id ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.hire_date')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->hire_date ? $user->hire_date->format('d/m/Y') : '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.employment_type')); ?></p>
            <p class="font-semibold text-gray-700">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->employment_type): ?>
                    <?php echo e(__('profile.employment_types.' . $user->employment_type)); ?>

                <?php else: ?>
                    -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.employment_status')); ?></p>
            <p class="font-semibold">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->employment_status): ?>
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs
                        <?php if($user->employment_status == 'active'): ?> bg-green-100 text-green-700
                        <?php elseif($user->employment_status == 'on_leave'): ?> bg-yellow-100 text-yellow-700
                        <?php elseif($user->employment_status == 'suspended'): ?> bg-red-100 text-red-700
                        <?php else: ?> bg-gray-100 text-gray-700
                        <?php endif; ?>
                    ">
                        <span class="w-2 h-2 rounded-full
                            <?php if($user->employment_status == 'active'): ?> bg-green-500
                            <?php elseif($user->employment_status == 'on_leave'): ?> bg-yellow-500
                            <?php elseif($user->employment_status == 'suspended'): ?> bg-red-500
                            <?php else: ?> bg-gray-500
                            <?php endif; ?>
                        "></span>
                        <?php echo e(__('profile.employment_statuses.' . $user->employment_status)); ?>

                    </span>
                <?php else: ?>
                    -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.direct_manager')); ?></p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->manager): ?>
                <div class="flex items-center gap-2">
                    <img src="<?php echo e($user->manager->avatar_url); ?>" class="w-6 h-6 rounded-full" alt="">
                    <p class="font-semibold text-gray-700"><?php echo e($user->manager->name); ?></p>
                </div>
            <?php else: ?>
                <p class="font-semibold text-gray-700">-</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>

<!-- Salary Section (Only visible to user themselves or admins) -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::id() === $user->id): ?>
<div class="glass-card p-6 mt-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800"><?php echo e(__('profile.salary_info')); ?></h3>
        <a href="<?php echo e(route('profile.edit')); ?>" class="text-sm text-[#00838f] font-bold hover:underline"><?php echo e(__('profile.edit')); ?></a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.basic_salary')); ?></p>
            <p class="font-semibold text-gray-700 num-font text-xl">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->salary): ?>
                    <?php echo e(number_format($user->salary, 2)); ?>

                    <span class="text-sm text-gray-400"><?php echo e($user->salary_currency); ?></span>
                <?php else: ?>
                    -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.vacation_balance')); ?></p>
            <p class="font-semibold text-gray-700 num-font text-xl">
                <?php echo e($user->vacation_balance ?? 0); ?>

                <span class="text-sm text-gray-400"><?php echo e(__('profile.days')); ?></span>
            </p>
        </div>
    </div>
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- Skills Section -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->skills && count($user->skills) > 0): ?>
<div class="glass-card p-6 mt-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-lg text-gray-800"><?php echo e(__('profile.skills')); ?></h3>
        <button type="button" onclick="openSkillsModal()" class="text-sm text-[#00838f] font-bold hover:underline"><?php echo e(__('profile.edit')); ?></button>
    </div>
    <div class="flex flex-wrap gap-2">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $user->skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <span class="px-4 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-600"><?php echo e($skill); ?></span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\profile\partials\job-info.blade.php ENDPATH**/ ?>