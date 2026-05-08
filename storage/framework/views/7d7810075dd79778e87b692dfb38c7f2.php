<div class="relative">
    <!-- Notification Button -->
    <button wire:click="toggle" class="circle-btn relative" data-header-dropdown-trigger>
        <i class="fa-solid fa-bell text-lg"></i>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
            <span class="absolute -top-1 -right-1 min-w-[20px] h-[20px] bg-red-500 rounded-full border-2 border-white flex items-center justify-center px-1 shadow-md">
                <span class="text-white text-[11px] font-bold leading-none"><?php echo e($unreadCount > 9 ? '9+' : $unreadCount); ?></span>
            </span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>

    <!-- Dropdown Menu -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOpen): ?>
        <div data-header-dropdown-panel class="absolute top-full right-0 mt-2 w-[min(92vw,24rem)] sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 z-[9999] max-h-[600px] overflow-hidden flex flex-col <?php echo e(app()->getLocale() == 'ar' ? 'sm:left-0 sm:right-auto' : 'sm:right-0 sm:left-auto'); ?>"
             dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>">
            
            <!-- Header -->
            <div class="p-5 border-b border-gray-200 flex items-center justify-between bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-bell text-teal-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-base"><?php echo e(__('dashboard.notifications')); ?></h3>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                            <p class="text-xs text-gray-500 mt-0.5"><?php echo e($unreadCount); ?> <?php echo e(__('dashboard.unread')); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                        <button wire:click="markAllAsRead" class="text-xs text-teal-600 hover:text-teal-700 font-semibold px-3 py-1.5 rounded-lg hover:bg-teal-50 transition">
                            <i class="fa-solid fa-check-double"></i>
                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <button wire:click="toggle" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>

            <!-- Notifications List -->
            <div class="overflow-y-auto flex-1" style="max-height: 450px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php
                        $borderClass = !$notification->is_read 
                            ? (app()->getLocale() == 'ar' ? 'border-r-4 border-r-blue-500' : 'border-l-4 border-l-blue-500')
                            : '';
                    ?>
                    <div class="p-4 border-b border-gray-100 hover:bg-gray-50 transition <?php echo e(!$notification->is_read ? 'bg-blue-50/50' : ''); ?> <?php echo e($borderClass); ?>">
                        <div class="flex gap-3">
                            <!-- Icon -->
                            <div class="shrink-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->icon): ?>
                                    <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow-sm
                                        <?php echo e($notification->type === 'success' ? 'bg-green-100 text-green-600' : ''); ?>

                                        <?php echo e($notification->type === 'error' ? 'bg-red-100 text-red-600' : ''); ?>

                                        <?php echo e($notification->type === 'warning' ? 'bg-yellow-100 text-yellow-600' : ''); ?>

                                        <?php echo e($notification->type === 'info' ? 'bg-blue-100 text-blue-600' : ''); ?>">
                                        <i class="<?php echo e($notification->icon); ?> text-base"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center shadow-sm">
                                        <i class="fa-solid fa-bell text-gray-600"></i>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h4 class="text-sm text-gray-800 <?php echo e(!$notification->is_read ? 'font-bold' : 'font-semibold'); ?>">
                                        <?php echo e($notification->title); ?>

                                    </h4>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$notification->is_read): ?>
                                        <span class="w-2.5 h-2.5 bg-blue-500 rounded-full shrink-0 mt-1"></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <p class="text-xs text-gray-600 leading-relaxed line-clamp-2 mb-2"><?php echo e($notification->message); ?></p>
                                
                                <div class="flex items-center justify-between mt-3 pt-2 border-t border-gray-100">
                                    <span class="text-[10px] text-gray-400 flex items-center gap-1">
                                        <i class="fa-regular fa-clock"></i>
                                        <?php echo e($notification->created_at->diffForHumans()); ?>

                                    </span>
                                    <div class="flex gap-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$notification->is_read): ?>
                                            <button wire:click="markAsRead(<?php echo e($notification->id); ?>)" 
                                                    class="text-[10px] text-teal-600 hover:text-teal-700 font-semibold px-2 py-1 rounded hover:bg-teal-50 transition"
                                                    title="<?php echo e(__('dashboard.mark_read')); ?>">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->link): ?>
                                            <a href="<?php echo e($notification->link); ?>" 
                                               class="text-[10px] text-blue-600 hover:text-blue-700 font-semibold px-2 py-1 rounded hover:bg-blue-50 transition"
                                               title="<?php echo e(__('dashboard.view_details')); ?>">
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <button wire:click="deleteNotification(<?php echo e($notification->id); ?>)" 
                                                class="text-[10px] text-red-500 hover:text-red-600 font-semibold px-2 py-1 rounded hover:bg-red-50 transition"
                                                title="<?php echo e(__('dashboard.delete')); ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="p-12 text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                            <i class="fa-regular fa-bell-slash text-gray-400 text-3xl"></i>
                        </div>
                        <p class="text-sm text-gray-600 font-semibold mb-1"><?php echo e(__('dashboard.no_notifications')); ?></p>
                        <p class="text-xs text-gray-400"><?php echo e(__('dashboard.notifications_appear_here')); ?></p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Footer -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications->count() > 0): ?>
                <div class="p-4 border-t border-gray-200 bg-gradient-to-r from-white to-gray-50">
                    <a href="<?php echo e(route('notifications.index')); ?>" class="block text-center text-sm text-teal-600 hover:text-teal-700 font-bold py-2 px-4 rounded-lg hover:bg-teal-50 transition">
                        <?php echo e(__('dashboard.view_all_notifications')); ?>

                        <i class="fa-solid fa-arrow-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-xs <?php echo e(app()->getLocale() == 'ar' ? 'mr-1' : 'ml-1'); ?>"></i>
                    </a>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/livewire/notification-dropdown.blade.php ENDPATH**/ ?>