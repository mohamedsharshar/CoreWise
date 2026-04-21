<div x-data="{ show: <?php if ((object) ('show') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('show'->value()); ?>')<?php echo e('show'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('show'); ?>')<?php endif; ?> }"
     x-show="show"
     x-on:close.stop="show = false"
     x-on:keydown.escape.window="show = false"
     class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50"
     style="display: none;">
    
    <div x-show="show" 
         class="fixed inset-0 transform transition-all" 
         x-on:click="show = false"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-gray-500 dark:bg-gray-900 opacity-75"></div>
    </div>

    <div x-show="show" 
         class="mb-6 bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:mx-auto
                <?php echo e($maxWidth === 'sm' ? 'sm:max-w-sm' : ''); ?>

                <?php echo e($maxWidth === 'md' ? 'sm:max-w-md' : ''); ?>

                <?php echo e($maxWidth === 'lg' ? 'sm:max-w-lg' : ''); ?>

                <?php echo e($maxWidth === 'xl' ? 'sm:max-w-xl' : ''); ?>

                <?php echo e($maxWidth === '2xl' ? 'sm:max-w-2xl' : ''); ?>

                <?php echo e($maxWidth === '3xl' ? 'sm:max-w-3xl' : ''); ?>

                <?php echo e($maxWidth === '4xl' ? 'sm:max-w-4xl' : ''); ?>

                <?php echo e($maxWidth === '5xl' ? 'sm:max-w-5xl' : ''); ?>

                <?php echo e($maxWidth === '6xl' ? 'sm:max-w-6xl' : ''); ?>

                <?php echo e($maxWidth === '7xl' ? 'sm:max-w-7xl' : ''); ?>"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
        <?php echo e($slot); ?>

    </div>
</div>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\livewire\modal.blade.php ENDPATH**/ ?>