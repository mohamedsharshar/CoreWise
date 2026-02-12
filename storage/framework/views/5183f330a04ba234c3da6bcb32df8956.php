<?php $__env->startSection('title', __('navbar.chat')); ?>
<?php $__env->startSection('page_title', __('navbar.chat')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Fixed height chat container */
    .chat-container {
        height: calc(100vh - 200px);
        max-height: 800px;
        min-height: 500px;
    }
    
    #messages-container {
        height: 100%;
        overflow-y: auto;
        scroll-behavior: smooth;
    }
    
    #users-list {
        height: calc(100vh - 280px);
        max-height: 720px;
        min-height: 400px;
        overflow-y: auto;
    }
    
    .online-indicator {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    /* Custom scrollbar */
    #messages-container::-webkit-scrollbar,
    #users-list::-webkit-scrollbar {
        width: 6px;
    }
    
    #messages-container::-webkit-scrollbar-track,
    #users-list::-webkit-scrollbar-track {
        background: transparent;
    }
    
    #messages-container::-webkit-scrollbar-thumb,
    #users-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    
    #messages-container::-webkit-scrollbar-thumb:hover,
    #users-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="flex gap-6 <?php echo e(app()->getLocale() == 'ar' ? 'flex-row-reverse' : 'flex-row'); ?>" style="height: calc(100vh - 180px);">
    
    <div class="w-80 shrink-0 flex flex-col">
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden flex flex-col h-full">
            
            <div class="p-4 border-b border-gray-100 shrink-0">
                <div class="relative">
                    <input type="text" 
                           id="search-users"
                           placeholder="<?php echo e(__('messages.search_users')); ?>"
                           class="w-full px-4 py-2 <?php echo e(app()->getLocale() == 'ar' ? 'pr-10' : 'pl-10'); ?> border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500">
                    <i class="fa-solid fa-search absolute top-1/2 -translate-y-1/2 <?php echo e(app()->getLocale() == 'ar' ? 'right-3' : 'left-3'); ?> text-gray-400"></i>
                </div>
            </div>

            
            <div id="users-list" class="flex-1 overflow-y-auto">
                
                <div class="text-center py-8">
                    <i class="fa-solid fa-spinner fa-spin text-3xl text-gray-300"></i>
                    <p class="text-gray-400 mt-2"><?php echo e(__('messages.loading')); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="flex-1 flex flex-col">
        
        <div id="empty-state" class="bg-white rounded-2xl border border-gray-100 p-12 text-center h-full flex items-center justify-center">
            <div class="max-w-md mx-auto">
                <i class="fa-solid fa-comments text-6xl text-gray-200 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e(__('messages.select_user_to_chat')); ?></h3>
                <p class="text-gray-500"><?php echo e(__('messages.select_user_hint')); ?></p>
            </div>
        </div>

        
        <div id="chat-area" class="hidden bg-white rounded-2xl border border-gray-100 overflow-hidden flex flex-col h-full">
            
            <div id="chat-header" class="p-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-purple-50 shrink-0">
                
            </div>

            
            <div id="messages-container" class="flex-1 overflow-y-auto p-4 bg-gray-50">
                
            </div>

            
            <div class="p-4 border-t border-gray-100 bg-white shrink-0">
                <form id="message-form" class="flex items-end gap-3">
                    <?php echo csrf_field(); ?>
                    <div class="flex-1">
                        <textarea id="message-input"
                                  rows="1"
                                  placeholder="<?php echo e(__('messages.type_message')); ?>"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500 resize-none"
                                  style="max-height: 120px;"></textarea>
                    </div>
                    <button type="submit"
                            id="send-btn"
                            class="px-6 py-3 bg-teal-500 text-white rounded-xl hover:bg-teal-600 transition font-semibold shrink-0">
                        <i class="fa-solid fa-paper-plane <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('messages.send')); ?>

                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>


<script>
    window.echoConfig = {
        key: '<?php echo e(config('broadcasting.connections.reverb.key')); ?>',
        host: '<?php echo e(config('broadcasting.connections.reverb.options.host')); ?>',
        port: <?php echo e(config('broadcasting.connections.reverb.options.port')); ?>,
        scheme: '<?php echo e(config('broadcasting.connections.reverb.options.scheme')); ?>',
        csrfToken: '<?php echo e(csrf_token()); ?>'
    };
    
    window.currentUserId = <?php echo e(Auth::id()); ?>;
    window.csrfToken = '<?php echo e(csrf_token()); ?>';
    
    window.routes = {
        chatUsers: '<?php echo e(route('dashboard.chat.users')); ?>',
        chatMessages: '<?php echo e(route('dashboard.chat.messages', ':user')); ?>',
        chatSend: '<?php echo e(route('dashboard.chat.send')); ?>',
        chatMarkRead: '<?php echo e(route('dashboard.chat.mark-read', ':message')); ?>',
        chatUnreadCount: '<?php echo e(route('dashboard.chat.unread-count')); ?>'
    };
    
    window.translations = {
        no_users: '<?php echo e(__('messages.no_users')); ?>',
        no_messages: '<?php echo e(__('messages.no_messages')); ?>',
        start_conversation: '<?php echo e(__('messages.start_conversation')); ?>',
        loading: '<?php echo e(__('messages.loading')); ?>',
        search_users: '<?php echo e(__('messages.search_users')); ?>',
        type_message: '<?php echo e(__('messages.type_message')); ?>',
        send: '<?php echo e(__('messages.send')); ?>'
    };
</script>


<script src="<?php echo e(asset('js/echo-reverb.js')); ?>"></script>


<script src="<?php echo e(asset('js/chat.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/chat/index.blade.php ENDPATH**/ ?>