<div>
    <form wire:submit.prevent="upload">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                <?php echo e(__('documents.select_file')); ?>

            </label>
            
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-md hover:border-teal-500 transition"
                 x-data="{ 
                    isDragging: false,
                    handleDrop(e) {
                        this.isDragging = false;
                        if (e.dataTransfer.files.length > 0) {
                            window.Livewire.find('<?php echo e($_instance->getId()); ?>').upload('file', e.dataTransfer.files[0]);
                        }
                    }
                 }"
                 x-on:dragover.prevent="isDragging = true"
                 x-on:dragleave.prevent="isDragging = false"
                 x-on:drop.prevent="handleDrop"
                 :class="{ 'border-teal-500 bg-teal-50 dark:bg-teal-900/20': isDragging }">
                
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    
                    <div class="flex text-sm text-gray-600 dark:text-gray-400">
                        <label for="file-upload" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-teal-600 hover:text-teal-500 focus-within:outline-none">
                            <span><?php echo e(__('documents.upload_file')); ?></span>
                            <input id="file-upload" 
                                   type="file" 
                                   class="sr-only" 
                                   wire:model="file">
                        </label>
                        <p class="pl-1"><?php echo e(__('documents.or_drag_drop')); ?></p>
                    </div>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($file): ?>
                        <p class="text-sm text-teal-600 dark:text-teal-400 font-medium">
                            <?php echo e($file->getClientOriginalName()); ?>

                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        <?php echo e(__('documents.max_file_size')); ?>

                    </p>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($uploading): ?>
            <div class="mb-4">
                <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                    <div class="bg-teal-600 h-2.5 rounded-full transition-all duration-300" 
                         style="width: <?php echo e($uploadProgress); ?>%"></div>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 text-center">
                    <?php echo e(__('documents.uploading')); ?>... <?php echo e($uploadProgress); ?>%
                </p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="flex justify-end gap-3">
            <button type="button" 
                    wire:click="$dispatch('closeModal', { modalName: 'upload-modal' })"
                    class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                <?php echo e(__('documents.cancel')); ?>

            </button>
            
            <button type="submit" 
                    :disabled="!$wire.file || $wire.uploading"
                    class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                <?php echo e(__('documents.upload')); ?>

            </button>
        </div>
    </form>

    <div wire:loading wire:target="file" class="text-center text-sm text-gray-600 dark:text-gray-400 mt-2">
        <?php echo e(__('documents.processing')); ?>...
    </div>
</div>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\livewire\file-upload.blade.php ENDPATH**/ ?>