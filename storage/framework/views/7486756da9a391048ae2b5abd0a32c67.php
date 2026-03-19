

<?php $__env->startSection('title', 'سجل تعديلات المستندات'); ?>
<?php $__env->startSection('page_title', 'سجل تعديلات المستندات'); ?>

<?php
function formatBytes($bytes, $precision = 2) {
    if ($bytes == 0) return '0 B';
    $k = 1024;
    $sizes = ['B', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), $precision) . ' ' . $sizes[$i];
}
?>

<?php $__env->startPush('styles'); ?>
<style>
    .log-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1rem;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
    }
    .log-card:hover {
        border-color: #00838f;
        box-shadow: 0 2px 8px rgba(0,131,143,0.1);
    }
    .action-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 700;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-black text-gray-800 mb-2">سجل تعديلات المستندات</h1>
        <p class="text-gray-600">تتبع جميع التعديلات على مستندات الموظفين</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 border border-green-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-green-600 font-bold mb-1">رفع</p>
                    <p class="text-2xl font-black text-green-700"><?php echo e($logs->where('action', 'created')->count()); ?></p>
                </div>
                <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-upload text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-blue-600 font-bold mb-1">تعديل</p>
                    <p class="text-2xl font-black text-blue-700"><?php echo e($logs->where('action', 'updated')->count()); ?></p>
                </div>
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-edit text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-purple-600 font-bold mb-1">استبدال</p>
                    <p class="text-2xl font-black text-purple-700"><?php echo e($logs->where('action', 'replaced')->count()); ?></p>
                </div>
                <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-file-arrow-up text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-4 border border-indigo-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-indigo-600 font-bold mb-1">تحميل</p>
                    <p class="text-2xl font-black text-indigo-700"><?php echo e($logs->where('action', 'downloaded')->count()); ?></p>
                </div>
                <div class="w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-download text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-4 border border-red-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-red-600 font-bold mb-1">حذف</p>
                    <p class="text-2xl font-black text-red-700"><?php echo e($logs->where('action', 'deleted')->count()); ?></p>
                </div>
                <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-trash text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <form method="GET" action="<?php echo e(route('hr.document-logs')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">الموظف</label>
                <select name="user_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <option value="">جميع الموظفين</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($user->id); ?>" <?php echo e(request('user_id') == $user->id ? 'selected' : ''); ?>>
                            <?php echo e($user->name); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">نوع العملية</label>
                <select name="action" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <option value="">جميع العمليات</option>
                    <option value="created" <?php echo e(request('action') == 'created' ? 'selected' : ''); ?>>رفع</option>
                    <option value="updated" <?php echo e(request('action') == 'updated' ? 'selected' : ''); ?>>تعديل</option>
                    <option value="replaced" <?php echo e(request('action') == 'replaced' ? 'selected' : ''); ?>>استبدال الملف</option>
                    <option value="downloaded" <?php echo e(request('action') == 'downloaded' ? 'selected' : ''); ?>>تحميل</option>
                    <option value="deleted" <?php echo e(request('action') == 'deleted' ? 'selected' : ''); ?>>حذف</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">من تاريخ</label>
                <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">إلى تاريخ</label>
                <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
            </div>

            <div class="md:col-span-4 flex gap-2">
                <button type="submit" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-2 rounded-lg font-bold transition">
                    <i class="fa-solid fa-search mr-2"></i>
                    بحث
                </button>
                <a href="<?php echo e(route('hr.document-logs')); ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-bold transition">
                    <i class="fa-solid fa-redo mr-2"></i>
                    إعادة تعيين
                </a>
            </div>
        </form>
    </div>


    <!-- Logs List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6">
            <h2 class="text-xl font-black text-gray-800 mb-4">السجل</h2>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logs->count() > 0): ?>
                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="log-card">
                            <div class="flex items-start gap-4">
                                <!-- Icon -->
                                <div class="w-12 h-12 rounded-lg flex items-center justify-center shrink-0
                                    <?php echo e($log->action === 'created' ? 'bg-green-100 text-green-600' : ''); ?>

                                    <?php echo e($log->action === 'updated' ? 'bg-blue-100 text-blue-600' : ''); ?>

                                    <?php echo e($log->action === 'replaced' ? 'bg-purple-100 text-purple-600' : ''); ?>

                                    <?php echo e($log->action === 'downloaded' ? 'bg-purple-100 text-purple-600' : ''); ?>

                                    <?php echo e($log->action === 'deleted' ? 'bg-red-100 text-red-600' : ''); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->action === 'created'): ?>
                                        <i class="fa-solid fa-upload text-xl"></i>
                                    <?php elseif($log->action === 'updated'): ?>
                                        <i class="fa-solid fa-edit text-xl"></i>
                                    <?php elseif($log->action === 'replaced'): ?>
                                        <i class="fa-solid fa-file-arrow-up text-xl"></i>
                                    <?php elseif($log->action === 'downloaded'): ?>
                                        <i class="fa-solid fa-download text-xl"></i>
                                    <?php elseif($log->action === 'deleted'): ?>
                                        <i class="fa-solid fa-trash text-xl"></i>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <h3 class="font-bold text-gray-800"><?php echo e($log->user->name); ?></h3>
                                        <span class="action-badge
                                            <?php echo e($log->action === 'created' ? 'bg-green-100 text-green-700' : ''); ?>

                                            <?php echo e($log->action === 'updated' ? 'bg-blue-100 text-blue-700' : ''); ?>

                                            <?php echo e($log->action === 'replaced' ? 'bg-purple-100 text-purple-700' : ''); ?>

                                            <?php echo e($log->action === 'downloaded' ? 'bg-purple-100 text-purple-700' : ''); ?>

                                            <?php echo e($log->action === 'deleted' ? 'bg-red-100 text-red-700' : ''); ?>">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->action === 'created'): ?>
                                                رفع مستند
                                            <?php elseif($log->action === 'updated'): ?>
                                                تعديل مستند
                                            <?php elseif($log->action === 'replaced'): ?>
                                                استبدال ملف
                                            <?php elseif($log->action === 'downloaded'): ?>
                                                تحميل مستند
                                            <?php elseif($log->action === 'deleted'): ?>
                                                حذف مستند
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                    </div>
                                    
                                    <p class="text-sm text-gray-600 mb-2">
                                        <strong>المستند:</strong> 
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->document): ?>
                                            <a href="<?php echo e(route('documents.download', $log->document)); ?>" class="text-[#00838f] hover:underline">
                                                <?php echo e($log->document->name); ?>

                                            </a>
                                            <span class="text-gray-400 text-xs ml-2">
                                                (<?php echo e($log->document->category_label ?? 'غير مصنف'); ?>)
                                            </span>
                                        <?php else: ?>
                                            <span class="text-red-500">محذوف</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </p>
                                    
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->description): ?>
                                        <p class="text-sm text-gray-600 mb-2">
                                            <i class="fa-solid fa-info-circle text-blue-500 mr-1"></i>
                                            <?php echo e($log->description); ?>

                                        </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->action === 'replaced' && $log->old_values && $log->new_values): ?>
                                        <div class="mt-2 p-3 bg-purple-50 border border-purple-200 rounded-lg text-sm">
                                            <p class="font-bold text-purple-800 mb-2">
                                                <i class="fa-solid fa-code-compare mr-1"></i>
                                                تفاصيل الاستبدال:
                                            </p>
                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <p class="text-xs text-gray-500 mb-1">الملف القديم:</p>
                                                    <p class="font-bold text-gray-700"><?php echo e($log->old_values['file_name'] ?? 'N/A'); ?></p>
                                                    <p class="text-xs text-gray-500"><?php echo e(formatBytes($log->old_values['file_size'] ?? 0)); ?></p>
                                                    <p class="text-xs text-purple-600 font-bold">v<?php echo e($log->old_values['version'] ?? 1); ?></p>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-gray-500 mb-1">الملف الجديد:</p>
                                                    <p class="font-bold text-gray-700"><?php echo e($log->new_values['file_name'] ?? 'N/A'); ?></p>
                                                    <p class="text-xs text-gray-500"><?php echo e(formatBytes($log->new_values['file_size'] ?? 0)); ?></p>
                                                    <p class="text-xs text-green-600 font-bold">v<?php echo e($log->new_values['version'] ?? 1); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->action === 'updated' && $log->old_values && $log->new_values): ?>
                                        <div class="mt-2 p-3 bg-gray-50 rounded-lg text-sm">
                                            <p class="font-bold text-gray-700 mb-2">
                                                <i class="fa-solid fa-pen-to-square mr-1"></i>
                                                التغييرات:
                                            </p>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $log->new_values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $newValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($log->old_values[$key]) && $log->old_values[$key] != $newValue): ?>
                                                    <div class="mb-1">
                                                        <span class="text-gray-600"><?php echo e(ucfirst($key)); ?>:</span>
                                                        <span class="text-red-600 line-through"><?php echo e($log->old_values[$key]); ?></span>
                                                        <i class="fa-solid fa-arrow-left mx-2 text-gray-400"></i>
                                                        <span class="text-green-600 font-bold"><?php echo e($newValue); ?></span>
                                                    </div>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                                        <span><i class="fa-solid fa-clock mr-1"></i><?php echo e($log->created_at->format('Y/m/d H:i')); ?></span>
                                        <span><i class="fa-solid fa-network-wired mr-1"></i><?php echo e($log->ip_address); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    <?php echo e($logs->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <i class="fa-solid fa-history text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">لا توجد سجلات</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\hr\document-logs.blade.php ENDPATH**/ ?>