

<?php $__env->startSection('title', 'مستندات الموظفين'); ?>
<?php $__env->startSection('page_title', 'مستندات الموظفين'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s;
        border: 1px solid #f3f4f6;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border-color: #00838f;
    }
    .employee-card {
        background: white;
        border-radius: 1rem;
        border: 2px solid #e5e7eb;
        transition: all 0.3s;
        animation: fadeInUp 0.5s ease-out;
        overflow: hidden;
    }
    .employee-card:hover {
        border-color: #00838f;
        box-shadow: 0 8px 16px rgba(0,131,143,0.15);
    }
    .document-item {
        background: #f9fafb;
        border-radius: 0.5rem;
        padding: 0.75rem;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
    }
    .document-item:hover {
        background: white;
        border-color: #00838f;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,131,143,0.1);
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .toast {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 9999;
        animation: slideDown 0.3s ease-out;
    }
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translate(-50%, -20px);
        }
        to {
            opacity: 1;
            transform: translate(-50%, 0);
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-800 mb-2">مستندات الموظفين</h1>
            <p class="text-gray-600">عرض وإدارة مستندات جميع الموظفين</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- View Toggle -->
            <div class="flex bg-gray-100 rounded-lg p-1">
                <a href="<?php echo e(route('hr.documents.index', ['view' => 'grouped'])); ?>" class="px-4 py-2 rounded-md font-bold text-sm transition <?php echo e(request('view', 'grouped') === 'grouped' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-600 hover:text-gray-800'); ?>">
                    <i class="fa-solid fa-users mr-1"></i>
                    حسب الموظف
                </a>
                <a href="<?php echo e(route('hr.documents.index', ['view' => 'list'])); ?>" class="px-4 py-2 rounded-md font-bold text-sm transition <?php echo e(request('view') === 'list' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-600 hover:text-gray-800'); ?>">
                    <i class="fa-solid fa-list mr-1"></i>
                    قائمة
                </a>
            </div>
            <button onclick="openUploadModal()" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-upload"></i>
                رفع مستند
            </button>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-file-alt text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['total']); ?></h3>
                    <p class="text-xs text-gray-600 truncate">إجمالي المستندات</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-users text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['employees_with_docs']); ?></h3>
                    <p class="text-xs text-gray-600 truncate">موظفين لديهم مستندات</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-clock text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['pending']); ?></h3>
                    <p class="text-xs text-gray-600 truncate">قيد المراجعة</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-check-circle text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['approved']); ?></h3>
                    <p class="text-xs text-gray-600 truncate">مقبولة</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-times-circle text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['rejected']); ?></h3>
                    <p class="text-xs text-gray-600 truncate">مرفوضة</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-exclamation-triangle text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['expired']); ?></h3>
                    <p class="text-xs text-gray-600 truncate">منتهية</p>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-bell text-xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-2xl font-black text-gray-800"><?php echo e($stats['expiring_soon']); ?></h3>
                    <p class="text-xs text-gray-600 truncate">تنتهي قريباً</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <form method="GET" action="<?php echo e(route('hr.documents.index')); ?>" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="hidden" name="view" value="grouped">
            
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-search text-[#00838f] mr-1"></i>
                    بحث عن موظف
                </label>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="ابحث بالاسم أو البريد الإلكتروني..." class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-lg font-bold transition">
                    <i class="fa-solid fa-search mr-2"></i>
                    بحث
                </button>
                <a href="<?php echo e(route('hr.documents.index', ['view' => 'grouped'])); ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-bold transition">
                    <i class="fa-solid fa-redo"></i>
                </a>
            </div>

            <div class="md:col-span-3 flex items-center gap-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="has_documents" value="1" <?php echo e(request('has_documents') ? 'checked' : ''); ?> onchange="this.form.submit()" class="w-5 h-5 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]">
                    <span class="text-sm font-bold text-gray-700">
                        <i class="fa-solid fa-filter text-[#00838f] mr-1"></i>
                        فقط من لديهم مستندات
                    </span>
                </label>
                <span class="text-xs text-gray-500">
                    (عرض <?php echo e($employees->total()); ?> موظف)
                </span>
            </div>
        </form>
    </div>

    <!-- Employees List -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employees->count() > 0): ?>
        <div class="space-y-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="employee-card overflow-hidden">
                    <!-- Employee Header -->
                    <div class="bg-gradient-to-r from-[#00838f] to-[#006064] px-6 py-4 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center">
                                <i class="fa-solid fa-user text-[#00838f] text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-white"><?php echo e($employee->name); ?></h3>
                                <p class="text-sm text-white/80"><?php echo e($employee->email); ?> • <?php echo e($employee->department ?? 'لا يوجد قسم'); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="bg-white/20 text-white px-4 py-2 rounded-lg font-bold text-sm">
                                <i class="fa-solid fa-file-alt mr-1"></i>
                                <?php echo e($employee->employeeDocuments->count()); ?> مستند
                            </span>
                            <button onclick="openUploadModalForEmployee(<?php echo e($employee->id); ?>)" class="bg-white text-[#00838f] hover:bg-gray-100 px-4 py-2 rounded-lg font-bold text-sm transition">
                                <i class="fa-solid fa-plus mr-1"></i>
                                إضافة مستند
                            </button>
                        </div>
                    </div>

                    <!-- Documents List -->
                    <div class="p-6">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employee->employeeDocuments->count() > 0): ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employee->employeeDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <div class="document-item">
                                        <div class="flex items-start justify-between mb-2">
                                            <div class="flex items-center gap-2 flex-1 min-w-0">
                                                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                                                    <i class="fa-solid fa-file-alt"></i>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="font-bold text-gray-800 text-sm truncate"><?php echo e($document->title); ?></h4>
                                                    <p class="text-xs text-gray-600 truncate"><?php echo e($documentTypes[$document->document_type] ?? $document->document_type); ?></p>
                                                </div>
                                            </div>
                                            
                                            <!-- Status Badge -->
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->status === 'pending'): ?>
                                                <span class="bg-orange-100 text-orange-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                    <i class="fa-solid fa-clock"></i>
                                                </span>
                                            <?php elseif($document->status === 'approved'): ?>
                                                <span class="bg-green-100 text-green-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                            <?php elseif($document->status === 'rejected'): ?>
                                                <span class="bg-red-100 text-red-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                    <i class="fa-solid fa-times"></i>
                                                </span>
                                            <?php elseif($document->isExpired()): ?>
                                                <span class="bg-red-100 text-red-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                    <i class="fa-solid fa-exclamation-triangle"></i>
                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                                            <span><i class="fa-regular fa-calendar mr-1"></i><?php echo e($document->created_at->format('Y/m/d')); ?></span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->expiry_date): ?>
                                                <span class="<?php echo e($document->isExpired() ? 'text-red-600 font-bold' : ($document->isExpiringSoon() ? 'text-yellow-600 font-bold' : '')); ?>">
                                                    <i class="fa-solid fa-clock mr-1"></i><?php echo e($document->expiry_date->format('Y/m/d')); ?>

                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center gap-1">
                                            <button onclick="viewDocument(<?php echo e($document->id); ?>)" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded text-xs font-bold transition">
                                                <i class="fa-solid fa-eye mr-1"></i>عرض
                                            </button>
                                            <a href="<?php echo e(route('hr.documents.download', $document)); ?>" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-3 py-1.5 rounded text-xs font-bold transition text-center">
                                                <i class="fa-solid fa-download mr-1"></i>تحميل
                                            </a>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->status === 'pending'): ?>
                                                <button onclick="approveDocument(<?php echo e($document->id); ?>)" class="bg-green-500 hover:bg-green-600 text-white px-2 py-1.5 rounded text-xs transition" title="قبول">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                                <button onclick="rejectDocument(<?php echo e($document->id); ?>)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1.5 rounded text-xs transition" title="رفض">
                                                    <i class="fa-solid fa-times"></i>
                                                </button>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fa-solid fa-folder-open text-3xl text-gray-300"></i>
                                </div>
                                <p class="text-gray-500 font-bold mb-2">لا توجد مستندات لهذا الموظف</p>
                                <p class="text-xs text-gray-400 mb-4">ابدأ برفع المستندات الخاصة بهذا الموظف</p>
                                <button onclick="openUploadModalForEmployee(<?php echo e($employee->id); ?>)" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-2 rounded-lg font-bold text-sm transition inline-flex items-center gap-2">
                                    <i class="fa-solid fa-upload"></i>
                                    <span>رفع مستند الآن</span>
                                </button>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            <?php echo e($employees->links()); ?>

        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm border-2 border-dashed border-gray-300 p-12 text-center">
            <div class="max-w-lg mx-auto">
                <div class="w-32 h-32 bg-gradient-to-br from-blue-50 to-[#00838f]/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('search')): ?>
                        <i class="fa-solid fa-search text-6xl text-gray-400"></i>
                    <?php elseif(request('has_documents')): ?>
                        <i class="fa-solid fa-file-circle-xmark text-6xl text-gray-400"></i>
                    <?php else: ?>
                        <i class="fa-solid fa-users-slash text-6xl text-gray-400"></i>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <h3 class="text-2xl font-black text-gray-800 mb-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('search')): ?>
                        لم يتم العثور على نتائج
                    <?php elseif(request('has_documents')): ?>
                        لا توجد مستندات بعد
                    <?php else: ?>
                        لا يوجد موظفين
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </h3>
                <p class="text-gray-600 mb-8 text-lg">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('search')): ?>
                        لم نجد أي موظفين يطابقون البحث "<span class="font-bold text-[#00838f]"><?php echo e(request('search')); ?></span>"
                        <br>
                        <span class="text-sm">جرب البحث بكلمات مختلفة أو تحقق من الإملاء</span>
                    <?php elseif(request('has_documents')): ?>
                        لا يوجد موظفين لديهم مستندات مرفوعة حتى الآن
                        <br>
                        <span class="text-sm">ابدأ برفع المستندات للموظفين</span>
                    <?php else: ?>
                        لا يوجد موظفين مسجلين في النظام حاليًا
                        <br>
                        <span class="text-sm">قم بإضافة موظفين أولاً لتتمكن من إدارة مستنداتهم</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
                <div class="flex items-center justify-center gap-3 flex-wrap">
                    <?php if(request('search') || request('has_documents')): ?>
                        <a href="<?php echo e(route('hr.documents.index', ['view' => 'grouped'])); ?>" class="bg-[#00838f] hover:bg-[#006064] text-white px-8 py-3 rounded-xl font-bold transition shadow-lg hover:shadow-xl">
                            <i class="fa-solid fa-list mr-2"></i>
                            عرض جميع الموظفين
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <button onclick="openUploadModal()" class="bg-white hover:bg-gray-50 text-[#00838f] border-2 border-[#00838f] px-8 py-3 rounded-xl font-bold transition shadow-lg hover:shadow-xl">
                        <i class="fa-solid fa-upload mr-2"></i>
                        رفع مستند جديد
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Include modals from the original index view -->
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
                <input type="hidden" name="employee_id" id="uploadEmployeeId">
                
                <div id="employeeSelectDiv">
                    <label class="block text-sm font-bold text-gray-700 mb-2">الموظف *</label>
                    <select name="employee_id_select" id="employeeSelect" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value="">اختر موظف</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Models\User::orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($emp->id); ?>"><?php echo e($emp->name); ?> (<?php echo e($emp->email); ?>)</option>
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
                    <p class="text-xs text-gray-500 mt-1">الصيغ المدعومة: PDF, DOC, DOCX, JPG, PNG</p>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let selectedEmployeeId = null;

// Toast notification helper
function showToast(message, type = 'success') {
    const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
    const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-times-circle' : 'fa-info-circle';
    
    const toast = document.createElement('div');
    toast.className = `toast ${bgColor} text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3`;
    toast.innerHTML = `
        <i class="fa-solid ${icon} text-2xl"></i>
        <span class="font-bold text-lg">${message}</span>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideDown 0.3s ease-out reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Upload Modal
function openUploadModal() {
    selectedEmployeeId = null;
    document.getElementById('uploadEmployeeId').value = '';
    document.getElementById('employeeSelectDiv').style.display = 'block';
    document.getElementById('employeeSelect').required = true;
    document.getElementById('uploadModal').style.display = 'flex';
}

function openUploadModalForEmployee(employeeId) {
    selectedEmployeeId = employeeId;
    document.getElementById('uploadEmployeeId').value = employeeId;
    document.getElementById('employeeSelectDiv').style.display = 'none';
    document.getElementById('employeeSelect').required = false;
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
    
    // Use selected employee from dropdown if no specific employee was selected
    if (!selectedEmployeeId) {
        const employeeSelect = document.getElementById('employeeSelect');
        if (employeeSelect.value) {
            formData.set('employee_id', employeeSelect.value);
        }
    } else {
        formData.set('employee_id', selectedEmployeeId);
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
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
            setTimeout(() => {
                closeUploadModal();
                location.reload();
            }, 1500);
        } else {
            showToast(data.message || 'حدث خطأ أثناء رفع المستند', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Upload error:', error);
        showToast('حدث خطأ أثناء رفع المستند', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});

// View Document
async function viewDocument(documentId) {
    window.location.href = `/dashboard/hr/documents/${documentId}`;
}

// Approve Document
async function approveDocument(documentId) {
    if (!confirm('هل أنت متأكد من قبول هذا المستند؟')) return;
    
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
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message || 'حدث خطأ', 'error');
        }
    } catch (error) {
        console.error('Approve error:', error);
        showToast('حدث خطأ أثناء قبول المستند', 'error');
    }
}

// Reject Document
async function rejectDocument(documentId) {
    const reason = prompt('اكتب سبب رفض المستند:');
    if (!reason || reason.trim() === '') return;
    
    try {
        const response = await fetch(`/dashboard/hr/documents/${documentId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ reason: reason.trim() })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.message || 'حدث خطأ', 'error');
        }
    } catch (error) {
        console.error('Reject error:', error);
        showToast('حدث خطأ أثناء رفض المستند', 'error');
    }
}
</script>
<?php $__env->stopPush(); ?>
</div>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/hr/documents/grouped.blade.php ENDPATH**/ ?>