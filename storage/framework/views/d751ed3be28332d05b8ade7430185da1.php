<div class="relative group">
    
    <div class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-lg overflow-hidden relative bg-gray-200">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($avatar && !$uploading): ?>
            
            <?php
                try {
                    $previewUrl = $avatar->temporaryUrl();
                } catch (\Exception $e) {
                    $previewUrl = null;
                }
            ?>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previewUrl): ?>
                <img src="<?php echo e($previewUrl); ?>" 
                     alt="Preview" 
                     class="w-full h-full object-cover">
            <?php else: ?>
                
                <img src="<?php echo e($currentAvatar); ?>" 
                     alt="<?php echo e(auth()->user()->name); ?>" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                    <i class="fa-solid fa-spinner fa-spin text-white text-2xl"></i>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php else: ?>
            
            <img src="<?php echo e($currentAvatar); ?>" 
                 alt="<?php echo e(auth()->user()->name); ?>" 
                 class="w-full h-full object-cover">
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($uploading): ?>
            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                <i class="fa-solid fa-spinner fa-spin text-white text-2xl"></i>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <div wire:loading wire:target="avatar" class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="text-center text-white">
                <i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i>
                <p class="text-xs"><?php echo e(__('profile.uploading')); ?>...</p>
            </div>
        </div>
    </div>

    
    <label for="avatar-upload-<?php echo e($this->getId()); ?>" 
           class="absolute bottom-0 <?php echo e(app()->getLocale() == 'ar' ? 'left-0' : 'right-0'); ?> w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:text-[#00838f] transition cursor-pointer">
        <i class="fa-solid fa-camera text-sm"></i>
        <input type="file" 
               id="avatar-upload-<?php echo e($this->getId()); ?>" 
               wire:model="avatar" 
               accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" 
               class="hidden">
    </label>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="absolute -bottom-8 left-0 right-0 text-center">
            <span class="text-red-500 text-xs"><?php echo e($message); ?></span>
        </div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('avatar-success')): ?>
    <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded text-sm" 
         data-auto-hide="3000">
        <?php echo e(session('avatar-success')); ?>

    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php if(session()->has('avatar-error')): ?>
    <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded text-sm"
         data-auto-hide="3000">
        <?php echo e(session('avatar-error')); ?>

    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\livewire\avatar-upload.blade.php ENDPATH**/ ?>