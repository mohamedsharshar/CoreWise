
<div class="glass-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800"><?php echo e(__('profile.tabs.personal_info')); ?></h3>
        <a href="<?php echo e(route('profile.edit')); ?>" class="text-sm text-[#00838f] font-bold hover:underline"><?php echo e(__('profile.edit')); ?></a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <!-- Basic Info -->
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.full_name_ar')); ?></p>
            <p class="font-semibold text-gray-700"><?php echo e($user->name ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.full_name_en')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->name_en ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.email')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->email); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.phone')); ?></p>
            <p class="font-semibold text-gray-700 num-font" dir="ltr"><?php echo e($user->phone ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.birth_date')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->birth_date ? $user->birth_date->format('d/m/Y') : '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.gender')); ?></p>
            <p class="font-semibold text-gray-700">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->gender): ?>
                    <?php echo e(__('profile.genders.' . $user->gender)); ?>

                <?php else: ?>
                    -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.nationality')); ?></p>
            <p class="font-semibold text-gray-700"><?php echo e($user->nationality ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.marital_status')); ?></p>
            <p class="font-semibold text-gray-700">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->marital_status): ?>
                    <?php echo e(__('profile.marital_statuses.' . $user->marital_status)); ?>

                <?php else: ?>
                    -
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.national_id')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->national_id ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.linkedin')); ?></p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->linkedin): ?>
                <a href="<?php echo e($user->linkedin); ?>" target="_blank" class="font-semibold text-[#00838f] hover:underline num-font"><?php echo e($user->linkedin); ?></a>
            <?php else: ?>
                <p class="font-semibold text-gray-700">-</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>

<!-- Address Section -->
<div class="glass-card p-6 mt-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800"><?php echo e(__('profile.address')); ?></h3>
        <a href="<?php echo e(route('profile.edit')); ?>" class="text-sm text-[#00838f] font-bold hover:underline"><?php echo e(__('profile.edit')); ?></a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.country')); ?></p>
            <p class="font-semibold text-gray-700"><?php echo e($user->country ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.city')); ?></p>
            <p class="font-semibold text-gray-700"><?php echo e($user->city ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.district')); ?></p>
            <p class="font-semibold text-gray-700"><?php echo e($user->district ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.street')); ?></p>
            <p class="font-semibold text-gray-700"><?php echo e($user->street ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.building_number')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->building_number ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.zip_code')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->zip_code ?? '-'); ?></p>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/profile/partials/personal-info.blade.php ENDPATH**/ ?>