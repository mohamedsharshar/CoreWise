<?php $__env->startSection('title', __('hr_documents.page_title')); ?>
<?php $__env->startSection('page_title', __('hr_documents.page_title')); ?>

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
        right: 20px;
        z-index: 9999;
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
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
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    .animate-fadeIn {
        animation: fadeIn 0.2s ease-out;
    }
    .animate-scaleIn {
        animation: scaleIn 0.3s ease-out;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-800 mb-2"><?php echo e(__('hr_documents.page_title')); ?></h1>
            <p class="text-gray-600"><?php echo e(__('hr_documents.page_description_grouped')); ?></p>
        </div>
        <div class="flex items-center gap-3">
            <!-- View Toggle -->
            <div class="flex bg-gray-100 rounded-lg p-1">
                <a href="<?php echo e(route('hr.documents.index', ['view' => 'grouped'])); ?>" class="px-4 py-2 rounded-md font-bold text-sm transition <?php echo e(request('view', 'grouped') === 'grouped' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-600 hover:text-gray-800'); ?>">
                    <i class="fa-solid fa-users mr-1"></i>
                    <?php echo e(__('hr_documents.view_by_employee')); ?>

                </a>
                <a href="<?php echo e(route('hr.documents.index', ['view' => 'list'])); ?>" class="px-4 py-2 rounded-md font-bold text-sm transition <?php echo e(request('view') === 'list' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-600 hover:text-gray-800'); ?>">
                    <i class="fa-solid fa-list mr-1"></i>
                    <?php echo e(__('hr_documents.view_list')); ?>

                </a>
            </div>
            <button onclick="openUploadModal()" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-upload"></i>
                <?php echo e(__('hr_documents.upload_document')); ?>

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
                    <p class="text-xs text-gray-600 truncate"><?php echo e(__('hr_documents.total_documents')); ?></p>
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
                    <p class="text-xs text-gray-600 truncate"><?php echo e(__('hr_documents.employees_with_docs')); ?></p>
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
                    <p class="text-xs text-gray-600 truncate"><?php echo e(__('hr_documents.pending_review')); ?></p>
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
                    <p class="text-xs text-gray-600 truncate"><?php echo e(__('hr_documents.approved')); ?></p>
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
                    <p class="text-xs text-gray-600 truncate"><?php echo e(__('hr_documents.rejected')); ?></p>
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
                    <p class="text-xs text-gray-600 truncate"><?php echo e(__('hr_documents.expired')); ?></p>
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
                    <p class="text-xs text-gray-600 truncate"><?php echo e(__('hr_documents.expiring_soon')); ?></p>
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
                    <?php echo e(__('hr_documents.search_employee')); ?>

                </label>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo e(__('hr_documents.search_employee')); ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-lg font-bold transition">
                    <i class="fa-solid fa-search mr-2"></i>
                    <?php echo e(__('hr_documents.search')); ?>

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
                        <?php echo e(__('hr_documents.only_with_documents')); ?>

                    </span>
                </label>
                <span class="text-xs text-gray-500">
                    (<?php echo e(__('hr_documents.showing')); ?> <?php echo e($employees->total()); ?> <?php echo e(__('hr_documents.employees')); ?>)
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
                                <?php echo e($employee->employeeDocuments->count() + $employee->documents->count()); ?> <?php echo e(__('hr_documents.documents_count_label')); ?>

                            </span>
                            <button onclick="openUploadModalForEmployee(<?php echo e($employee->id); ?>)" class="bg-white text-[#00838f] hover:bg-gray-100 px-4 py-2 rounded-lg font-bold text-sm transition">
                                <i class="fa-solid fa-plus mr-1"></i>
                                <?php echo e(__('hr_documents.add_document')); ?>

                            </button>
                        </div>
                    </div>

                    <!-- Documents List -->
                    <div class="p-6">
                        <?php
                            $allDocuments = collect();

                            // Add employee documents
                            foreach($employee->employeeDocuments as $doc) {
                                $allDocuments->push([
                                    'id' => $doc->id,
                                    'type' => 'employee_document',
                                    'title' => $doc->title,
                                    'document_type' => $doc->document_type,
                                    'status' => $doc->status,
                                    'created_at' => $doc->created_at,
                                    'expiry_date' => $doc->expiry_date,
                                    'is_expired' => $doc->isExpired(),
                                    'is_expiring_soon' => $doc->isExpiringSoon(),
                                    'original' => $doc
                                ]);
                            }

                            // Add regular documents
                            foreach($employee->documents as $doc) {
                                $allDocuments->push([
                                    'id' => $doc->id,
                                    'type' => 'document',
                                    'title' => $doc->name,
                                    'document_type' => $doc->category,
                                    'status' => 'approved',
                                    'created_at' => $doc->created_at,
                                    'expiry_date' => null,
                                    'is_expired' => false,
                                    'is_expiring_soon' => false,
                                    'original' => $doc
                                ]);
                            }

                            $allDocuments = $allDocuments->sortByDesc('created_at');
                            $totalDocs = $allDocuments->count();
                            $visibleDocs = 6;
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalDocs > 0): ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3" id="docs-container-<?php echo e($employee->id); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allDocuments->take($visibleDocs); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <div class="document-item">
                                        <div class="flex items-start justify-between mb-2">
                                            <div class="flex items-center gap-2 flex-1 min-w-0">
                                                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                                                    <i class="fa-solid fa-file-alt"></i>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="font-bold text-gray-800 text-sm truncate"><?php echo e($document['title']); ?></h4>
                                                    <p class="text-xs text-gray-600 truncate"><?php echo e($documentTypes[$document['document_type']] ?? $document['document_type']); ?></p>
                                                </div>
                                            </div>

                                            <!-- Status Badge -->
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document['status'] === 'pending'): ?>
                                                <span class="bg-orange-100 text-orange-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                    <i class="fa-solid fa-clock"></i>
                                                </span>
                                            <?php elseif($document['status'] === 'approved'): ?>
                                                <span class="bg-green-100 text-green-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                            <?php elseif($document['status'] === 'rejected'): ?>
                                                <span class="bg-red-100 text-red-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                    <i class="fa-solid fa-times"></i>
                                                </span>
                                            <?php elseif($document['is_expired']): ?>
                                                <span class="bg-red-100 text-red-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                    <i class="fa-solid fa-exclamation-triangle"></i>
                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                                            <span><i class="fa-regular fa-calendar mr-1"></i><?php echo e($document['created_at']->format('Y/m/d')); ?></span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document['expiry_date']): ?>
                                                <span class="<?php echo e($document['is_expired'] ? 'text-red-600 font-bold' : ($document['is_expiring_soon'] ? 'text-yellow-600 font-bold' : '')); ?>">
                                                    <i class="fa-solid fa-clock mr-1"></i><?php echo e($document['expiry_date']->format('Y/m/d')); ?>

                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center gap-1">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document['type'] === 'employee_document'): ?>
                                                <button onclick="viewDocument(<?php echo e($document['id']); ?>)" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded text-xs font-bold transition">
                                                    <i class="fa-solid fa-eye mr-1"></i><?php echo e(__('hr_documents.view')); ?>

                                                </button>
                                                <button onclick="analyzeEmployeeDocument(<?php echo e($document['id']); ?>, '<?php echo e(addslashes($employee->name)); ?>')" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded text-xs font-bold transition">
                                                    <i class="fa-solid fa-robot mr-1"></i>تحليل AI
                                                </button>
                                                <a href="<?php echo e(route('hr.documents.download', $document['original'])); ?>" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-3 py-1.5 rounded text-xs font-bold transition text-center">
                                                    <i class="fa-solid fa-download mr-1"></i><?php echo e(__('hr_documents.download')); ?>

                                                </a>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document['status'] === 'pending'): ?>
                                                    <button onclick="approveDocument(<?php echo e($document['id']); ?>)" class="bg-green-500 hover:bg-green-600 text-white px-2 py-1.5 rounded text-xs transition" title="<?php echo e(__('hr_documents.approve')); ?>">
                                                        <i class="fa-solid fa-check"></i>
                                                    </button>
                                                    <button onclick="rejectDocument(<?php echo e($document['id']); ?>)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1.5 rounded text-xs transition" title="<?php echo e(__('hr_documents.reject')); ?>">
                                                        <i class="fa-solid fa-times"></i>
                                                    </button>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php else: ?>
                                                <a href="<?php echo e(Storage::disk('private')->exists($document['original']->file_path) ? route('documents.download', $document['original']) : '#'); ?>" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-3 py-1.5 rounded text-xs font-bold transition text-center">
                                                    <i class="fa-solid fa-download mr-1"></i><?php echo e(__('hr_documents.download')); ?>

                                                </a>
                                                <span class="flex-1 bg-green-100 text-green-700 px-3 py-1.5 rounded text-xs font-bold text-center">
                                                    <i class="fa-solid fa-check mr-1"></i><?php echo e(__('hr_documents.approved')); ?>

                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>

                            <!-- Hidden Documents -->
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($totalDocs > $visibleDocs): ?>
                                <div class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mt-3" id="hidden-docs-<?php echo e($employee->id); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allDocuments->skip($visibleDocs); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <div class="document-item">
                                            <div class="flex items-start justify-between mb-2">
                                                <div class="flex items-center gap-2 flex-1 min-w-0">
                                                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                                                        <i class="fa-solid fa-file-alt"></i>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <h4 class="font-bold text-gray-800 text-sm truncate"><?php echo e($document['title']); ?></h4>
                                                        <p class="text-xs text-gray-600 truncate"><?php echo e($documentTypes[$document['document_type']] ?? $document['document_type']); ?></p>
                                                    </div>
                                                </div>

                                                <!-- Status Badge -->
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document['status'] === 'pending'): ?>
                                                    <span class="bg-orange-100 text-orange-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                        <i class="fa-solid fa-clock"></i>
                                                    </span>
                                                <?php elseif($document['status'] === 'approved'): ?>
                                                    <span class="bg-green-100 text-green-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                        <i class="fa-solid fa-check"></i>
                                                    </span>
                                                <?php elseif($document['status'] === 'rejected'): ?>
                                                    <span class="bg-red-100 text-red-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                        <i class="fa-solid fa-times"></i>
                                                    </span>
                                                <?php elseif($document['is_expired']): ?>
                                                    <span class="bg-red-100 text-red-700 text-[10px] px-2 py-1 rounded-full font-bold shrink-0">
                                                        <i class="fa-solid fa-exclamation-triangle"></i>
                                                    </span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>

                                            <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                                                <span><i class="fa-regular fa-calendar mr-1"></i><?php echo e($document['created_at']->format('Y/m/d')); ?></span>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document['expiry_date']): ?>
                                                    <span class="<?php echo e($document['is_expired'] ? 'text-red-600 font-bold' : ($document['is_expiring_soon'] ? 'text-yellow-600 font-bold' : '')); ?>">
                                                        <i class="fa-solid fa-clock mr-1"></i><?php echo e($document['expiry_date']->format('Y/m/d')); ?>

                                                    </span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>

                                            <!-- Actions -->
                                            <div class="flex items-center gap-1">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document['type'] === 'employee_document'): ?>
                                                    <button onclick="viewDocument(<?php echo e($document['id']); ?>)" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded text-xs font-bold transition">
                                                        <i class="fa-solid fa-eye mr-1"></i><?php echo e(__('hr_documents.view')); ?>

                                                    </button>
                                                    <button onclick="analyzeEmployeeDocument(<?php echo e($document['id']); ?>, '<?php echo e(addslashes($employee->name)); ?>')" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded text-xs font-bold transition">
                                                        <i class="fa-solid fa-robot mr-1"></i>تحليل AI
                                                    </button>
                                                    <a href="<?php echo e(route('hr.documents.download', $document['original'])); ?>" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-3 py-1.5 rounded text-xs font-bold transition text-center">
                                                        <i class="fa-solid fa-download mr-1"></i><?php echo e(__('hr_documents.download')); ?>

                                                    </a>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document['status'] === 'pending'): ?>
                                                        <button onclick="approveDocument(<?php echo e($document['id']); ?>)" class="bg-green-500 hover:bg-green-600 text-white px-2 py-1.5 rounded text-xs transition" title="<?php echo e(__('hr_documents.approve')); ?>">
                                                            <i class="fa-solid fa-check"></i>
                                                        </button>
                                                        <button onclick="rejectDocument(<?php echo e($document['id']); ?>)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1.5 rounded text-xs transition" title="<?php echo e(__('hr_documents.reject')); ?>">
                                                            <i class="fa-solid fa-times"></i>
                                                        </button>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <?php else: ?>
                                                    <a href="<?php echo e(Storage::disk('private')->exists($document['original']->file_path) ? route('documents.download', $document['original']) : '#'); ?>" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-3 py-1.5 rounded text-xs font-bold transition text-center">
                                                        <i class="fa-solid fa-download mr-1"></i><?php echo e(__('hr_documents.download')); ?>

                                                    </a>
                                                    <span class="flex-1 bg-green-100 text-green-700 px-3 py-1.5 rounded text-xs font-bold text-center">
                                                        <i class="fa-solid fa-check mr-1"></i><?php echo e(__('hr_documents.approved')); ?>

                                                    </span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>

                                <!-- Show More Button -->
                                <div class="mt-4 text-center">
                                    <button onclick="toggleDocuments(<?php echo e($employee->id); ?>)" id="toggle-btn-<?php echo e($employee->id); ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-bold text-sm transition inline-flex items-center gap-2">
                                        <i class="fa-solid fa-chevron-down"></i>
                                        <span>عرض المزيد (<?php echo e($totalDocs - $visibleDocs); ?> مستند)</span>
                                    </button>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php else: ?>
                            <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fa-solid fa-folder-open text-3xl text-gray-300"></i>
                                </div>
                                <p class="text-gray-500 font-bold mb-2"><?php echo e(__('hr_documents.no_employee_documents')); ?></p>
                                <p class="text-xs text-gray-400 mb-4"><?php echo e(__('hr_documents.start_uploading_employee')); ?></p>
                                <button onclick="openUploadModalForEmployee(<?php echo e($employee->id); ?>)" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-2 rounded-lg font-bold text-sm transition inline-flex items-center gap-2">
                                    <i class="fa-solid fa-upload"></i>
                                    <span><?php echo e(__('hr_documents.upload_now')); ?></span>
                                </button>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <!-- Pagination Info -->
                    <div class="text-sm text-gray-600">
                        <span class="font-bold text-gray-800"><?php echo e(__('hr_documents.showing')); ?> <?php echo e($employees->firstItem() ?? 0); ?> <?php echo e(__('hr_documents.to')); ?> <?php echo e($employees->lastItem() ?? 0); ?></span>
                        <?php echo e(__('hr_documents.of')); ?>

                        <span class="font-bold text-gray-800"><?php echo e($employees->total()); ?></span>
                        <?php echo e(__('hr_documents.employees')); ?>

                    </div>

                    <!-- Pagination Links -->
                    <div class="flex items-center gap-2">
                        <?php echo e($employees->links()); ?>

                    </div>

                    <!-- Per Page Selector -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600 font-bold"><?php echo e(__('hr_documents.show')); ?></label>
                        <select onchange="changePerPage(this.value)" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-bold focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                            <option value="10" <?php echo e(request('per_page') == 10 ? 'selected' : ''); ?>>10</option>
                            <option value="20" <?php echo e(request('per_page', 20) == 20 ? 'selected' : ''); ?>>20</option>
                            <option value="50" <?php echo e(request('per_page') == 50 ? 'selected' : ''); ?>>50</option>
                            <option value="100" <?php echo e(request('per_page') == 100 ? 'selected' : ''); ?>>100</option>
                        </select>
                    </div>
                </div>
            </div>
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
                        <?php echo e(__('hr_documents.no_results')); ?>

                    <?php elseif(request('has_documents')): ?>
                        <?php echo e(__('hr_documents.no_documents_yet')); ?>

                    <?php else: ?>
                        <?php echo e(__('hr_documents.no_employees')); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </h3>
                <p class="text-gray-600 mb-8 text-lg">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('search')): ?>
                        <?php echo e(__('hr_documents.no_employees_match')); ?> "<span class="font-bold text-[#00838f]"><?php echo e(request('search')); ?></span>"
                        <br>
                        <span class="text-sm"><?php echo e(__('hr_documents.try_different_search')); ?></span>
                    <?php elseif(request('has_documents')): ?>
                        <?php echo e(__('hr_documents.no_employees_with_docs')); ?>

                        <br>
                        <span class="text-sm"><?php echo e(__('hr_documents.start_uploading')); ?></span>
                    <?php else: ?>
                        <?php echo e(__('hr_documents.no_employees_registered')); ?>

                        <br>
                        <span class="text-sm"><?php echo e(__('hr_documents.add_employees_first')); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
                <div class="flex items-center justify-center gap-3 flex-wrap">
                    <?php if(request('search') || request('has_documents')): ?>
                        <a href="<?php echo e(route('hr.documents.index', ['view' => 'grouped'])); ?>" class="bg-[#00838f] hover:bg-[#006064] text-white px-8 py-3 rounded-xl font-bold transition shadow-lg hover:shadow-xl">
                            <i class="fa-solid fa-list mr-2"></i>
                            <?php echo e(__('hr_documents.view_all_employees')); ?>

                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <button onclick="openUploadModal()" class="bg-white hover:bg-gray-50 text-[#00838f] border-2 border-[#00838f] px-8 py-3 rounded-xl font-bold transition shadow-lg hover:shadow-xl">
                        <i class="fa-solid fa-upload mr-2"></i>
                        <?php echo e(__('hr_documents.upload_new_document')); ?>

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
                <h3 class="text-xl font-bold text-white"><?php echo e(__('hr_documents.upload_new_document')); ?></h3>
                <button onclick="closeUploadModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form id="uploadForm" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="employee_id" id="uploadEmployeeId">

                <div id="employeeSelectDiv">
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('hr_documents.employee')); ?> *</label>
                    <select name="employee_id_select" id="employeeSelect" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value=""><?php echo e(__('hr_documents.select_employee')); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Models\User::where('company_id', auth()->user()->company_id)->orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($emp->id); ?>"><?php echo e($emp->name); ?> (<?php echo e($emp->email); ?>)</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('hr_documents.document_title')); ?> *</label>
                    <input type="text" name="title" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent" placeholder="<?php echo e(__('hr_documents.document_title_placeholder')); ?>">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('hr_documents.document_type')); ?> *</label>
                    <select name="document_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value=""><?php echo e(__('hr_documents.select_type')); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documentTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('hr_documents.description')); ?></label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent" placeholder="<?php echo e(__('hr_documents.description_placeholder')); ?>"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('hr_documents.issue_date')); ?></label>
                        <input type="date" name="issue_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('hr_documents.expiry_date')); ?></label>
                        <input type="date" name="expiry_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('hr_documents.file')); ?> * (<?php echo e(__('hr_documents.max_file_size')); ?>)</label>
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1"><?php echo e(__('hr_documents.supported_formats')); ?></p>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-lg font-bold transition">
                        <i class="fa-solid fa-upload mr-2"></i>
                        <?php echo e(__('hr_documents.upload_document')); ?>

                    </button>
                    <button type="button" onclick="closeUploadModal()" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold transition">
                        <?php echo e(__('hr_documents.cancel')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Translations
const trans = {
    confirm_approve_title: "<?php echo e(__('hr_documents.confirm_approve_title')); ?>",
    confirm_approve_message: "<?php echo e(__('hr_documents.confirm_approve_message')); ?>",
    approve_document: "<?php echo e(__('hr_documents.approve_document')); ?>",
    cancel: "<?php echo e(__('hr_documents.cancel')); ?>",
    reject_document_title: "<?php echo e(__('hr_documents.reject_document_title')); ?>",
    reject_reason_prompt: "<?php echo e(__('hr_documents.reject_reason_prompt')); ?>",
    reject_reason_placeholder: "<?php echo e(__('hr_documents.reject_reason_placeholder')); ?>",
    reject_reason_required: "<?php echo e(__('hr_documents.reject_reason_required')); ?>",
    reject_document: "<?php echo e(__('hr_documents.reject_document')); ?>",
    document_uploaded: "<?php echo e(__('hr_documents.document_uploaded')); ?>",
    document_approved: "<?php echo e(__('hr_documents.document_approved')); ?>",
    document_rejected: "<?php echo e(__('hr_documents.document_rejected')); ?>",
    upload_error: "<?php echo e(__('hr_documents.upload_error')); ?>",
    error_occurred: "<?php echo e(__('hr_documents.error_occurred')); ?>",
    show_more: "<?php echo e(__('hr_documents.show_more')); ?>",
    show_less: "<?php echo e(__('hr_documents.show_less')); ?>",
    documents_count: "<?php echo e(__('hr_documents.documents_count_label')); ?>",
    uploading: "<?php echo e(__('hr_documents.uploading')); ?>",
    analyze_prompt: "اكتب اسم الوظيفة المستهدفة للتحليل (اختياري). لو سيبتها فاضية هيستخدم وظيفة الموظف الحالية أو أول وظيفة متاحة.",
    analyze_sending: "جاري إرسال السيرة للتحليل...",
    analyze_failed: "فشل إرسال السيرة للتحليل"
};

let selectedEmployeeId = null;

// Change Per Page
function changePerPage(perPage) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', perPage);
    url.searchParams.set('page', 1); // Reset to first page
    window.location.href = url.toString();
}

// Toggle Documents Visibility
function toggleDocuments(employeeId) {
    const hiddenDocs = document.getElementById(`hidden-docs-${employeeId}`);
    const toggleBtn = document.getElementById(`toggle-btn-${employeeId}`);
    const icon = toggleBtn.querySelector('i');
    const text = toggleBtn.querySelector('span');

    if (hiddenDocs.classList.contains('hidden')) {
        hiddenDocs.classList.remove('hidden');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
        text.textContent = trans.show_less;
    } else {
        hiddenDocs.classList.add('hidden');
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
        const hiddenCount = hiddenDocs.querySelectorAll('.document-item').length;
        text.textContent = `${trans.show_more} (${hiddenCount} ${trans.documents_count})`;
    }
}

// Toast notification helper
function showToast(message, type = 'success') {
    const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
    const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-times-circle' : 'fa-info-circle';

    const toast = document.createElement('div');
    toast.className = `toast ${bgColor} text-white px-4 py-3 rounded-lg shadow-2xl flex items-center gap-2`;
    toast.innerHTML = `
        <i class="fa-solid ${icon} text-lg"></i>
        <span class="font-bold text-sm">${message}</span>
    `;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'slideInRight 0.3s ease-out reverse';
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
    submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin mr-2"></i>${trans.uploading}`;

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
            showToast(data.message || trans.upload_error, 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Upload error:', error);
        showToast(trans.upload_error, 'error');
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
    showConfirmPopup(
        trans.confirm_approve_title,
        trans.confirm_approve_message,
        trans.approve_document,
        trans.cancel,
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
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message || trans.error_occurred, 'error');
                }
            } catch (error) {
                console.error('Approve error:', error);
                showToast(trans.error_occurred, 'error');
            }
        }
    );
}

// Reject Document
async function rejectDocument(documentId) {
    showRejectPopup(documentId);
}

async function analyzeEmployeeDocument(documentId, employeeName = '') {
    const targetPositionInput = prompt(
        `${trans.analyze_prompt}${employeeName ? `\nالموظف: ${employeeName}` : ''}`,
        ''
    );

    if (targetPositionInput === null) {
        return;
    }

    showToast(trans.analyze_sending, 'info');

    try {
        const response = await fetch(`/dashboard/hr/documents/${documentId}/analyze-resume`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                target_position: targetPositionInput.trim() || null
            })
        });

        const data = await response.json();

        if (data.success) {
            showToast(data.message, 'success');
            return;
        }

        showToast(data.message || trans.analyze_failed, 'error');
    } catch (error) {
        console.error('Analyze document error:', error);
        showToast(trans.analyze_failed, 'error');
    }
}

// Show Confirm Popup
function showConfirmPopup(title, message, confirmText, cancelText, onConfirm) {
    const popup = document.createElement('div');
    popup.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999] animate-fadeIn';
    popup.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 animate-scaleIn">
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4 rounded-t-2xl">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-check-circle"></i>
                    ${title}
                </h3>
            </div>
            <div class="p-6">
                <p class="text-gray-700 text-lg mb-6">${message}</p>
                <div class="flex gap-3">
                    <button onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl font-bold transition">
                        ${cancelText}
                    </button>
                    <button id="confirmBtn" class="flex-1 bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl font-bold transition">
                        ${confirmText}
                    </button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(popup);

    popup.querySelector('#confirmBtn').addEventListener('click', () => {
        popup.remove();
        onConfirm();
    });
}

// Show Reject Popup
function showRejectPopup(documentId) {
    const popup = document.createElement('div');
    popup.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999] animate-fadeIn';
    popup.innerHTML = `
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 animate-scaleIn">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 rounded-t-2xl">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-times-circle"></i>
                    ${trans.reject_document_title}
                </h3>
            </div>
            <div class="p-6">
                <p class="text-gray-700 mb-4">${trans.reject_reason_prompt}</p>
                <textarea id="rejectReason" rows="4" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition" placeholder="${trans.reject_reason_placeholder}"></textarea>
                <div class="flex gap-3 mt-6">
                    <button onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl font-bold transition">
                        ${trans.cancel}
                    </button>
                    <button id="rejectBtn" class="flex-1 bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-bold transition">
                        ${trans.reject_document}
                    </button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(popup);

    popup.querySelector('#rejectBtn').addEventListener('click', async () => {
        const reason = popup.querySelector('#rejectReason').value.trim();
        if (!reason) {
            showToast(trans.reject_reason_required, 'error');
            return;
        }

        popup.remove();

        try {
            const response = await fetch(`/dashboard/hr/documents/${documentId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ reason: reason })
            });

            const data = await response.json();

            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.message || trans.error_occurred, 'error');
            }
        } catch (error) {
            console.error('Reject error:', error);
            showToast(trans.error_occurred, 'error');
        }
    });
}
</script>
<?php $__env->stopPush(); ?>
</div>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/hr/documents/grouped.blade.php ENDPATH**/ ?>