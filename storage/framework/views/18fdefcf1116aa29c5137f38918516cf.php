

<?php $__env->startSection('title', __('dashboard.notifications')); ?>
<?php $__env->startSection('page_title', __('dashboard.notifications')); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-bell text-teal-600 text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800"><?php echo e(__('dashboard.notifications')); ?></h1>
                    <p class="text-sm text-gray-500 mt-1"><?php echo e(__('dashboard.manage_notifications')); ?></p>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications->where('is_read', false)->count() > 0): ?>
                <form action="<?php echo e(route('notifications.mark-all-read')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition font-semibold text-sm">
                        <i class="fa-solid fa-check-double <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('dashboard.mark_all_read')); ?>

                    </button>
                </form>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="space-y-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <?php
                $borderClass = !$notification->is_read 
                    ? (app()->getLocale() == 'ar' ? 'border-r-4 border-r-blue-500' : 'border-l-4 border-l-blue-500')
                    : '';
            ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition <?php echo e(!$notification->is_read ? 'bg-blue-50/30' : ''); ?> <?php echo e($borderClass); ?>">
                <div class="flex gap-4">
                    <!-- Icon -->
                    <div class="shrink-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->icon): ?>
                            <div class="w-14 h-14 rounded-xl flex items-center justify-center shadow-sm
                                <?php echo e($notification->type === 'success' ? 'bg-green-100 text-green-600' : ''); ?>

                                <?php echo e($notification->type === 'error' ? 'bg-red-100 text-red-600' : ''); ?>

                                <?php echo e($notification->type === 'warning' ? 'bg-yellow-100 text-yellow-600' : ''); ?>

                                <?php echo e($notification->type === 'info' ? 'bg-blue-100 text-blue-600' : ''); ?>">
                                <i class="<?php echo e($notification->icon); ?> text-xl"></i>
                            </div>
                        <?php else: ?>
                            <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center shadow-sm">
                                <i class="fa-solid fa-bell text-gray-600 text-xl"></i>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <h3 class="text-lg font-bold text-gray-800 <?php echo e(!$notification->is_read ? 'text-gray-900' : ''); ?>">
                                <?php echo e($notification->title); ?>

                            </h3>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$notification->is_read): ?>
                                <span class="w-3 h-3 bg-blue-500 rounded-full shrink-0 mt-2"></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        
                        <p class="text-sm text-gray-600 leading-relaxed mb-4"><?php echo e($notification->message); ?></p>
                        
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <span class="text-xs text-gray-400 flex items-center gap-2">
                                <i class="fa-regular fa-clock"></i>
                                <?php echo e($notification->created_at->diffForHumans()); ?>

                            </span>
                            
                            <div class="flex gap-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$notification->is_read): ?>
                                    <form action="<?php echo e(route('notifications.mark-read', $notification->id)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="px-3 py-1.5 text-xs text-teal-600 hover:text-teal-700 font-semibold rounded-lg hover:bg-teal-50 transition">
                                            <i class="fa-solid fa-check <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                                            <?php echo e(__('dashboard.mark_read')); ?>

                                        </button>
                                    </form>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->link): ?>
                                    <a href="<?php echo e($notification->link); ?>" class="px-3 py-1.5 text-xs text-blue-600 hover:text-blue-700 font-semibold rounded-lg hover:bg-blue-50 transition">
                                        <i class="fa-solid fa-arrow-up-right-from-square <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                                        <?php echo e(__('dashboard.view_details')); ?>

                                    </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <form action="<?php echo e(route('notifications.destroy', $notification->id)); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="px-3 py-1.5 text-xs text-red-500 hover:text-red-600 font-semibold rounded-lg hover:bg-red-50 transition"
                                            onclick="return confirm('<?php echo e(__('dashboard.confirm_delete_notification')); ?>')">
                                        <i class="fa-solid fa-trash <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                                        <?php echo e(__('dashboard.delete')); ?>

                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                    <i class="fa-regular fa-bell-slash text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo e(__('dashboard.no_notifications')); ?></h3>
                <p class="text-sm text-gray-500"><?php echo e(__('dashboard.notifications_appear_here')); ?></p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications->hasPages()): ?>
        <div class="mt-6">
            <?php echo e($notifications->links()); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\notifications\index.blade.php ENDPATH**/ ?>