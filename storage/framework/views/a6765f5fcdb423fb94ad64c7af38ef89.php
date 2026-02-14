

<?php $__env->startSection('title', 'إدارة مستندات الموظفين'); ?>
<?php $__env->startSection('page_title', 'إدارة مستندات الموظفين'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .document-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1rem;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
    }
    .document-card:hover {
        border-color: #00838f;
        box-shadow: 0 2px 8px rgba(0,131,143,0.1);
    }
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 700;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-gray-800 mb-2">مستندات الموظفين</h1>
            <p class="text-gray-600">إدارة ومراجعة مستندات الموظفين</p>
        </div>
        <button onclick="openUploadModal()" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
            <i class="fa-solid fa-upload"></i>
            رفع مستند جديد
        </button>
    </div>


    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="stat-card">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-file-alt"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['total']); ?></h3>
                    <p class="text-xs text-gray-600">إجمالي المستندات</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['pending']); ?></h3>
                    <p class="text-xs text-gray-600">قيد المراجعة</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 bg-green-100 text-green-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['approved']); ?></h3>
                    <p class="text-xs text-gray-600">مقبولة</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 bg-red-100 text-red-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-times-circle"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['rejected']); ?></h3>
                    <p class="text-xs text-gray-600">مرفوضة</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 bg-red-100 text-red-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-exclamation-triangle"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['expired']); ?></h3>
                    <p class="text-xs text-gray-600">منتهية</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['expiring_soon']); ?></h3>
                    <p class="text-xs text-gray-600">تنتهي قريباً</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <form method="GET" action="<?php echo e(route('hr.documents.index')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">بحث</label>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="ابحث عن مستند..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">الموظف</label>
                <select name="employee_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <option value="">جميع الموظفين</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($employee->id); ?>" <?php echo e(request('employee_id') == $employee->id ? 'selected' : ''); ?>>
                            <?php echo e($employee->name); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">نوع المستند</label>
                <select name="document_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <option value="">جميع الأنواع</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documentTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($key); ?>" <?php echo e(request('document_type') == $key ? 'selected' : ''); ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">الحالة</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <option value="">جميع الحالات</option>
                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>قيد المراجعة</option>
                    <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>مقبول</option>
                    <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>مرفوض</option>
                    <option value="expired" <?php echo e(request('status') == 'expired' ? 'selected' : ''); ?>>منتهي</option>
                </select>
            </div>

            <div class="md:col-span-4 flex gap-2">
                <button type="submit" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-2 rounded-lg font-bold transition">
                    <i class="fa-solid fa-search mr-2"></i>
                    بحث
                </button>
                <a href="<?php echo e(route('hr.documents.index')); ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-bold transition">
                    <i class="fa-solid fa-redo mr-2"></i>
                    إعادة تعيين
                </a>
            </div>
        </form>
    </div>


    <!-- Documents List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6">
            <h2 class="text-xl font-black text-gray-800 mb-4">المستندات</h2>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($documents->count() > 0): ?>
                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="document-card">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4 flex-1">
                                    <!-- File Icon -->
                                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-file-alt text-xl"></i>
                                    </div>

                                    <!-- Document Info -->
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-800 mb-1"><?php echo e($document->title); ?></h3>
                                        <div class="flex items-center gap-4 text-sm text-gray-600">
                                            <span><i class="fa-solid fa-user mr-1"></i><?php echo e($document->employee->name); ?></span>
                                            <span><i class="fa-solid fa-tag mr-1"></i><?php echo e($documentTypes[$document->document_type] ?? $document->document_type); ?></span>
                                            <span><i class="fa-solid fa-calendar mr-1"></i><?php echo e($document->created_at->format('Y/m/d')); ?></span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->expiry_date): ?>
                                                <span class="<?php echo e($document->isExpired() ? 'text-red-600' : ($document->isExpiringSoon() ? 'text-yellow-600' : '')); ?>">
                                                    <i class="fa-solid fa-clock mr-1"></i>
                                                    ينتهي: <?php echo e($document->expiry_date->format('Y/m/d')); ?>

                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Status Badge -->
                                    <div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->status === 'pending'): ?>
                                            <span class="status-badge bg-orange-100 text-orange-700">
                                                <i class="fa-solid fa-clock mr-1"></i>قيد المراجعة
                                            </span>
                                        <?php elseif($document->status === 'approved'): ?>
                                            <span class="status-badge bg-green-100 text-green-700">
                                                <i class="fa-solid fa-check-circle mr-1"></i>مقبول
                                            </span>
                                        <?php elseif($document->status === 'rejected'): ?>
                                            <span class="status-badge bg-red-100 text-red-700">
                                                <i class="fa-solid fa-times-circle mr-1"></i>مرفوض
                                            </span>
                                        <?php elseif($document->isExpired()): ?>
                                            <span class="status-badge bg-red-100 text-red-700">
                                                <i class="fa-solid fa-exclamation-triangle mr-1"></i>منتهي
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center gap-2 mr-4">
                                    <button onclick="viewDocument(<?php echo e($document->id); ?>)" class="w-9 h-9 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition flex items-center justify-center" title="عرض التفاصيل">
                                        <i class="fa-solid fa-eye text-sm"></i>
                                    </button>
                                    <a href="<?php echo e(route('hr.documents.download', $document)); ?>" class="w-9 h-9 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition flex items-center justify-center" title="تحميل">
                                        <i class="fa-solid fa-download text-sm"></i>
                                    </a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->status === 'pending'): ?>
                                        <button onclick="approveDocument(<?php echo e($document->id); ?>)" class="w-9 h-9 bg-green-500 hover:bg-green-600 text-white rounded-lg transition flex items-center justify-center" title="قبول">
                                            <i class="fa-solid fa-check text-sm"></i>
                                        </button>
                                        <button onclick="rejectDocument(<?php echo e($document->id); ?>)" class="w-9 h-9 bg-red-500 hover:bg-red-600 text-white rounded-lg transition flex items-center justify-center" title="رفض">
                                            <i class="fa-solid fa-times text-sm"></i>
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <button onclick="manageAccess(<?php echo e($document->id); ?>)" class="w-9 h-9 bg-purple-500 hover:bg-purple-600 text-white rounded-lg transition flex items-center justify-center" title="إدارة الصلاحيات">
                                        <i class="fa-solid fa-users text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    <?php echo e($documents->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <i class="fa-solid fa-folder-open text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">لا توجد مستندات</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>


    <!-- Upload Modal -->
    <div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-[#00838f] to-[#006064] px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-xl font-bold text-white">رفع مستند جديد</h3>
                <button onclick="closeUploadModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form id="uploadForm" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">الموظف *</label>
                    <select name="employee_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value="">اختر موظف</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($employee->id); ?>"><?php echo e($employee->name); ?> (<?php echo e($employee->email); ?>)</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">عنوان المستند *</label>
                    <input type="text" name="title" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent" placeholder="مثال: عقد عمل 2026">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">نوع المستند *</label>
                    <select name="document_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value="">اختر نوع</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documentTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">الوصف</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent" placeholder="وصف اختياري للمستند"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">تاريخ الإصدار</label>
                        <input type="date" name="issue_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">تاريخ الانتهاء</label>
                        <input type="date" name="expiry_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">الملف * (حد أقصى 10 ميجابايت)</label>
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-lg font-bold transition">
                        <i class="fa-solid fa-upload mr-2"></i>
                        رفع المستند
                    </button>
                    <button type="button" onclick="closeUploadModal()" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold transition">
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- Document Details Modal -->
    <div id="detailsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-xl font-bold text-white">تفاصيل المستند</h3>
                <button onclick="closeDetailsModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <div id="detailsContent" class="p-6">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-xl font-bold text-white">رفض المستند</h3>
                <button onclick="closeRejectModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form id="rejectForm" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="document_id" id="rejectDocumentId">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">سبب الرفض *</label>
                    <textarea name="reason" required rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="اكتب سبب رفض المستند..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-bold transition">
                        <i class="fa-solid fa-times mr-2"></i>
                        رفض المستند
                    </button>
                    <button type="button" onclick="closeRejectModal()" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold transition">
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Access Management Modal -->
    <div id="accessModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-xl font-bold text-white">إدارة الصلاحيات</h3>
                <button onclick="closeAccessModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <div class="p-6">
                <input type="hidden" id="accessDocumentId">
                
                <!-- Add Access Form -->
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-bold text-gray-800 mb-3">منح صلاحية جديدة</h4>
                    <form id="grantAccessForm" class="flex gap-3">
                        <?php echo csrf_field(); ?>
                        <input type="email" name="email" required placeholder="البريد الإلكتروني للموظف" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <select name="permission" required class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="view">عرض فقط</option>
                            <option value="edit">تعديل</option>
                            <option value="delete">حذف</option>
                        </select>
                        <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-2 rounded-lg font-bold transition">
                            <i class="fa-solid fa-plus mr-2"></i>
                            إضافة
                        </button>
                    </form>
                </div>

                <!-- Access List -->
                <div id="accessList">
                    <!-- Content will be loaded dynamically -->
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
<script>
// Upload Modal
function openUploadModal() {
    document.getElementById('uploadModal').style.display = 'flex';
}

function closeUploadModal() {
    document.getElementById('uploadModal').style.display = 'none';
    document.getElementById('uploadForm').reset();
}

// Upload Form Submit
document.getElementById('uploadForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>جاري الرفع...';
    
    try {
        const response = await fetch('<?php echo e(route("hr.documents.store")); ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            closeUploadModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || 'حدث خطأ أثناء رفع المستند', 'error');
        }
    } catch (error) {
        showToast('حدث خطأ أثناء رفع المستند', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa-solid fa-upload mr-2"></i>رفع المستند';
    }
});

// View Document Details
async function viewDocument(documentId) {
    document.getElementById('detailsModal').style.display = 'flex';
    document.getElementById('detailsContent').innerHTML = '<div class="text-center py-8"><i class="fa-solid fa-spinner fa-spin text-4xl text-gray-400"></i></div>';
    
    try {
        const response = await fetch(`/dashboard/hr/documents/${documentId}`);
        const data = await response.json();
        
        if (data.success) {
            const doc = data.document;
            let html = `
                <div class="space-y-6">
                    <!-- Document Info -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-bold text-gray-600">العنوان</label>
                            <p class="text-gray-800 font-bold">${doc.title}</p>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-gray-600">الموظف</label>
                            <p class="text-gray-800 font-bold">${doc.employee.name}</p>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-gray-600">نوع المستند</label>
                            <p class="text-gray-800 font-bold">${doc.document_type}</p>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-gray-600">الحالة</label>
                            <p class="text-gray-800 font-bold">${doc.status}</p>
                        </div>
                        ${doc.issue_date ? `
                        <div>
                            <label class="text-sm font-bold text-gray-600">تاريخ الإصدار</label>
                            <p class="text-gray-800 font-bold">${doc.issue_date}</p>
                        </div>
                        ` : ''}
                        ${doc.expiry_date ? `
                        <div>
                            <label class="text-sm font-bold text-gray-600">تاريخ الانتهاء</label>
                            <p class="text-gray-800 font-bold">${doc.expiry_date}</p>
                        </div>
                        ` : ''}
                    </div>

                    ${doc.description ? `
                    <div>
                        <label class="text-sm font-bold text-gray-600">الوصف</label>
                        <p class="text-gray-800">${doc.description}</p>
                    </div>
                    ` : ''}

                    <!-- Audit Log -->
                    <div>
                        <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-history text-blue-500"></i>
                            سجل التعديلات
                        </h4>
                        <div class="space-y-2 max-h-64 overflow-y-auto">
            `;
            
            if (doc.logs && doc.logs.length > 0) {
                doc.logs.forEach(log => {
                    html += `
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                            <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user text-xs"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-gray-800">${log.user.name}</p>
                                <p class="text-xs text-gray-600">${log.description}</p>
                                <p class="text-xs text-gray-500 mt-1">${new Date(log.created_at).toLocaleString('ar-EG')}</p>
                            </div>
                        </div>
                    `;
                });
            } else {
                html += '<p class="text-gray-500 text-sm text-center py-4">لا توجد تعديلات</p>';
            }
            
            html += `
                        </div>
                    </div>

                    <!-- Access Permissions -->
                    <div>
                        <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-users text-purple-500"></i>
                            الصلاحيات الممنوحة
                        </h4>
                        <div class="space-y-2">
            `;
            
            if (doc.access_permissions && doc.access_permissions.length > 0) {
                doc.access_permissions.forEach(access => {
                    html += `
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center">
                                    <i class="fa-solid fa-user text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">${access.user.name}</p>
                                    <p class="text-xs text-gray-600">${access.user.email}</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold px-3 py-1 rounded-full ${
                                access.permission === 'view' ? 'bg-blue-100 text-blue-700' :
                                access.permission === 'edit' ? 'bg-green-100 text-green-700' :
                                'bg-red-100 text-red-700'
                            }">${access.permission}</span>
                        </div>
                    `;
                });
            } else {
                html += '<p class="text-gray-500 text-sm text-center py-4">لا توجد صلاحيات ممنوحة</p>';
            }
            
            html += `
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('detailsContent').innerHTML = html;
        }
    } catch (error) {
        document.getElementById('detailsContent').innerHTML = '<p class="text-red-500 text-center py-8">حدث خطأ أثناء تحميل التفاصيل</p>';
    }
}

function closeDetailsModal() {
    document.getElementById('detailsModal').style.display = 'none';
}

// Approve Document
async function approveDocument(documentId) {
    showConfirm(
        'هل أنت متأكد من قبول هذا المستند؟',
        async () => {
            try {
                const response = await fetch(`/dashboard/hr/documents/${documentId}/approve`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(data.message || 'حدث خطأ', 'error');
                }
            } catch (error) {
                showToast('حدث خطأ أثناء قبول المستند', 'error');
            }
        },
        { type: 'success', title: 'قبول المستند' }
    );
}

// Reject Document
function rejectDocument(documentId) {
    document.getElementById('rejectDocumentId').value = documentId;
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
    document.getElementById('rejectForm').reset();
}

document.getElementById('rejectForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const documentId = document.getElementById('rejectDocumentId').value;
    const reason = this.querySelector('[name="reason"]').value;
    
    try {
        const response = await fetch(`/dashboard/hr/documents/${documentId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ reason })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            closeRejectModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || 'حدث خطأ', 'error');
        }
    } catch (error) {
        showToast('حدث خطأ أثناء رفض المستند', 'error');
    }
});

// Manage Access
async function manageAccess(documentId) {
    document.getElementById('accessDocumentId').value = documentId;
    document.getElementById('accessModal').style.display = 'flex';
    
    // Load current access list
    await loadAccessList(documentId);
}

function closeAccessModal() {
    document.getElementById('accessModal').style.display = 'none';
    document.getElementById('grantAccessForm').reset();
}

async function loadAccessList(documentId) {
    document.getElementById('accessList').innerHTML = '<div class="text-center py-4"><i class="fa-solid fa-spinner fa-spin text-2xl text-gray-400"></i></div>';
    
    try {
        const response = await fetch(`/dashboard/hr/documents/${documentId}`);
        const data = await response.json();
        
        if (data.success && data.document.access_permissions) {
            let html = '<div class="space-y-2">';
            
            if (data.document.access_permissions.length > 0) {
                data.document.access_permissions.forEach(access => {
                    html += `
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center">
                                    <i class="fa-solid fa-user text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">${access.user.name}</p>
                                    <p class="text-xs text-gray-600">${access.user.email}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold px-3 py-1 rounded-full ${
                                    access.permission === 'view' ? 'bg-blue-100 text-blue-700' :
                                    access.permission === 'edit' ? 'bg-green-100 text-green-700' :
                                    'bg-red-100 text-red-700'
                                }">${access.permission}</span>
                                <button onclick="revokeAccess(${documentId}, ${access.user_id}, '${access.permission}')" class="w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-lg transition">
                                    <i class="fa-solid fa-times text-xs"></i>
                                </button>
                            </div>
                        </div>
                    `;
                });
            } else {
                html += '<p class="text-gray-500 text-sm text-center py-4">لا توجد صلاحيات ممنوحة</p>';
            }
            
            html += '</div>';
            document.getElementById('accessList').innerHTML = html;
        }
    } catch (error) {
        document.getElementById('accessList').innerHTML = '<p class="text-red-500 text-center py-4">حدث خطأ</p>';
    }
}

// Grant Access Form
document.getElementById('grantAccessForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const documentId = document.getElementById('accessDocumentId').value;
    const formData = new FormData(this);
    
    try {
        const response = await fetch(`/dashboard/hr/documents/${documentId}/access/grant`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                email: formData.get('email'),
                permission: formData.get('permission')
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            this.reset();
            await loadAccessList(documentId);
        } else {
            showToast(data.message || 'حدث خطأ', 'error');
        }
    } catch (error) {
        showToast('حدث خطأ أثناء منح الصلاحية', 'error');
    }
});

// Revoke Access
async function revokeAccess(documentId, userId, permission) {
    showConfirm(
        'هل أنت متأكد من إلغاء هذه الصلاحية؟',
        async () => {
            try {
                const response = await fetch(`/dashboard/hr/documents/${documentId}/access/revoke`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ user_id: userId, permission })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast(data.message, 'success');
                    await loadAccessList(documentId);
                } else {
                    showToast(data.message || 'حدث خطأ', 'error');
                }
            } catch (error) {
                showToast('حدث خطأ أثناء إلغاء الصلاحية', 'error');
            }
        },
        { type: 'danger', title: 'إلغاء الصلاحية' }
    );
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/documents/index.blade.php ENDPATH**/ ?>