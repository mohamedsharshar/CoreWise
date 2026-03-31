
<!-- General Information Section -->
<div class="glass-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800"><?php echo e(__('profile.general_info')); ?></h3>
        <a href="<?php echo e(route('profile.edit')); ?>" class="text-sm text-[#00838f] font-bold hover:underline"><?php echo e(__('profile.edit')); ?></a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.full_name_ar')); ?></p>
            <p class="font-semibold text-gray-700"><?php echo e($user->name ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.full_name_en')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->name_en ?? '-'); ?></p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1"><?php echo e(__('profile.birth_date')); ?></p>
            <p class="font-semibold text-gray-700 num-font"><?php echo e($user->birth_date ? $user->birth_date->format('d/m/Y') : '-'); ?></p>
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
    </div>
</div>

<!-- Address Section -->
<div class="glass-card p-6 mt-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800"><?php echo e(__('profile.address')); ?></h3>
        <a href="<?php echo e(route('profile.edit')); ?>" class="text-sm text-[#00838f] font-bold hover:underline"><?php echo e(__('profile.edit')); ?></a>
    </div>
    <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 text-2xl shrink-0">
            <i class="fa-solid fa-map-location-dot"></i>
        </div>
        <div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->city || $user->district): ?>
                <p class="font-bold text-gray-800 mb-1"><?php echo e($user->city); ?><?php echo e($user->district ? '، ' . $user->district : ''); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->street || $user->building_number): ?>
                <p class="text-sm text-gray-500 mb-2">
                    <?php echo e($user->street); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->building_number): ?>
                        ، <?php echo e(__('profile.building_number')); ?>: <?php echo e($user->building_number); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->zip_code): ?>
                <p class="text-xs text-gray-400 num-font"><?php echo e(__('profile.zip_code')); ?>: <?php echo e($user->zip_code); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$user->city && !$user->district && !$user->street): ?>
                <p class="text-sm text-gray-400">-</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\profile\partials\overview.blade.php ENDPATH**/ ?>