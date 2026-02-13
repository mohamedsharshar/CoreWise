

<?php $__env->startSection('title', __('dashboard.my_documents')); ?>
<?php $__env->startSection('page_title', __('dashboard.my_documents')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .document-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
    }
    .document-card:hover {
        border-color: #00838f;
        box-shadow: 0 4px 12px rgba(0,131,143,0.1);
    }
    .category-badge {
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
            <h1 class="text-3xl font-black text-gray-800 mb-2"><?php echo e(__('dashboard.my_documents')); ?></h1>
            <p class="text-gray-600"><?php echo e(__('profile.documents_description')); ?></p>
        </div>
        <button onclick="openUploadModal()" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
            <i class="fa-solid fa-upload"></i>
            <?php echo e(__('profile.upload_document')); ?>

        </button>
    </div>

    <!-- Documents by Category -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($documents->count() > 0): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $categoryDocuments): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">
                    <?php echo e(__('profile.category_' . $category)); ?>

                    <span class="text-sm font-normal text-gray-500">(<?php echo e($categoryDocuments->count()); ?>)</span>
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categoryDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="document-card">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                                    <i class="fa-solid <?php echo e($document->file_icon); ?> text-xl <?php echo e($document->file_icon_color); ?>"></i>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-800 mb-1 truncate"><?php echo e($document->name); ?></h3>
                                    <p class="text-xs text-gray-500 mb-2">
                                        <?php echo e($document->file_size_formatted); ?> • <?php echo e($document->created_at->format('Y/m/d')); ?>

                                    </p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->description): ?>
                                        <p class="text-sm text-gray-600 mb-3 line-clamp-2"><?php echo e($document->description); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    
                                    <div class="flex items-center gap-2">
                                        <a href="<?php echo e(route('documents.download', $document)); ?>" class="flex-1 text-center px-3 py-2 bg-[#00838f] hover:bg-[#006064] text-white rounded-lg text-sm font-bold transition">
                                            <i class="fa-solid fa-download mr-1"></i>
                                            <?php echo e(__('profile.download')); ?>

                                        </a>
                                        <button onclick="editDocument(<?php echo e($document->id); ?>)" class="px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-bold transition" title="<?php echo e(__('profile.edit_info')); ?>">
                                            <i class="fa-solid fa-edit"></i>
                                        </button>
                                        <button onclick="replaceDocument(<?php echo e($document->id); ?>)" class="px-3 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg text-sm font-bold transition" title="<?php echo e(__('profile.replace_file')); ?>">
                                            <i class="fa-solid fa-file-arrow-up"></i>
                                        </button>
                                        <button onclick="deleteDocument(<?php echo e($document->id); ?>)" class="px-3 py-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg text-sm font-bold transition">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    <?php else: ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                <i class="fa-solid fa-folder-open text-5xl text-gray-300"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e(__('profile.no_documents')); ?></h3>
            <p class="text-gray-600 mb-6"><?php echo e(__('profile.no_documents_description')); ?></p>
            <button onclick="openUploadModal()" class="bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-xl font-bold transition">
                <i class="fa-solid fa-upload mr-2"></i>
                <?php echo e(__('profile.upload_first_document')); ?>

            </button>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


    <!-- Upload Modal -->
    <div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4">
            <div class="bg-gradient-to-r from-[#00838f] to-[#006064] px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-xl font-bold text-white"><?php echo e(__('profile.upload_document')); ?></h3>
                <button onclick="closeUploadModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form id="uploadForm" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.document_title')); ?> *</label>
                    <input type="text" name="title" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.category')); ?> *</label>
                    <select name="category" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value=""><?php echo e(__('profile.select_category')); ?></option>
                        <option value="cv"><?php echo e(__('profile.category_cv')); ?></option>
                        <option value="certificate"><?php echo e(__('profile.category_certificate')); ?></option>
                        <option value="contract"><?php echo e(__('profile.category_contract')); ?></option>
                        <option value="id"><?php echo e(__('profile.category_id')); ?></option>
                        <option value="passport"><?php echo e(__('profile.category_passport')); ?></option>
                        <option value="training"><?php echo e(__('profile.category_training')); ?></option>
                        <option value="other"><?php echo e(__('profile.category_other')); ?></option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.description')); ?></label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.file')); ?> * (<?php echo e(__('profile.max_10mb')); ?>)</label>
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-[#00838f] hover:bg-[#006064] text-white px-6 py-3 rounded-lg font-bold transition">
                        <i class="fa-solid fa-upload mr-2"></i>
                        <?php echo e(__('profile.upload')); ?>

                    </button>
                    <button type="button" onclick="closeUploadModal()" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold transition">
                        <?php echo e(__('profile.cancel')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-xl font-bold text-white"><?php echo e(__('profile.edit_document')); ?></h3>
                <button onclick="closeEditModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form id="editForm" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <input type="hidden" name="document_id" id="editDocumentId">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.document_title')); ?> *</label>
                    <input type="text" name="title" id="editTitle" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.category')); ?> *</label>
                    <select name="category" id="editCategory" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="cv"><?php echo e(__('profile.category_cv')); ?></option>
                        <option value="certificate"><?php echo e(__('profile.category_certificate')); ?></option>
                        <option value="contract"><?php echo e(__('profile.category_contract')); ?></option>
                        <option value="id"><?php echo e(__('profile.category_id')); ?></option>
                        <option value="passport"><?php echo e(__('profile.category_passport')); ?></option>
                        <option value="training"><?php echo e(__('profile.category_training')); ?></option>
                        <option value="other"><?php echo e(__('profile.category_other')); ?></option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.description')); ?></label>
                    <textarea name="description" id="editDescription" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-bold transition">
                        <i class="fa-solid fa-save mr-2"></i>
                        <?php echo e(__('profile.save')); ?>

                    </button>
                    <button type="button" onclick="closeEditModal()" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold transition">
                        <?php echo e(__('profile.cancel')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Replace File Modal -->
    <div id="replaceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full mx-4">
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4 flex items-center justify-between rounded-t-2xl">
                <h3 class="text-xl font-bold text-white"><?php echo e(__('profile.replace_file')); ?></h3>
                <button onclick="closeReplaceModal()" class="text-white hover:text-gray-200 transition">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <form id="replaceForm" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="document_id" id="replaceDocumentId">
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-info-circle text-yellow-600 text-xl mt-1"></i>
                        <div>
                            <h4 class="font-bold text-yellow-800 mb-1"><?php echo e(__('profile.replace_file_warning')); ?></h4>
                            <p class="text-sm text-yellow-700"><?php echo e(__('profile.replace_file_description')); ?></p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.current_file')); ?></label>
                    <div class="bg-gray-50 rounded-lg p-3 flex items-center gap-3">
                        <i id="replaceCurrentIcon" class="fa-solid fa-file text-2xl text-gray-400"></i>
                        <div>
                            <p id="replaceCurrentName" class="font-bold text-gray-800"></p>
                            <p id="replaceCurrentSize" class="text-xs text-gray-500"></p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.new_file')); ?> * (<?php echo e(__('profile.max_10mb')); ?>)</label>
                    <input type="file" name="file" id="replaceFileInput" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1"><?php echo e(__('profile.replace_file_note')); ?></p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2"><?php echo e(__('profile.change_notes')); ?></label>
                    <textarea name="change_notes" rows="3" placeholder="<?php echo e(__('profile.change_notes_placeholder')); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-lg font-bold transition">
                        <i class="fa-solid fa-file-arrow-up mr-2"></i>
                        <?php echo e(__('profile.replace')); ?>

                    </button>
                    <button type="button" onclick="closeReplaceModal()" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold transition">
                        <?php echo e(__('profile.cancel')); ?>

                    </button>
                </div>
            </form>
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
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i><?php echo e(__("profile.uploading")); ?>';
    
    try {
        const response = await fetch('<?php echo e(route("documents.store")); ?>', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            closeUploadModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || '<?php echo e(__("profile.upload_error")); ?>', 'error');
        }
    } catch (error) {
        console.error('Upload error:', error);
        showToast('<?php echo e(__("profile.upload_error")); ?>', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa-solid fa-upload mr-2"></i><?php echo e(__("profile.upload")); ?>';
    }
});

// Edit Document
async function editDocument(documentId) {
    try {
        // Fetch document details
        const response = await fetch(`/documents/${documentId}`);
        const data = await response.json();
        
        if (data.success) {
            const doc = data.document;
            
            // Fill edit form
            document.getElementById('editDocumentId').value = doc.id;
            document.getElementById('editTitle').value = doc.name;
            document.getElementById('editCategory').value = doc.category;
            document.getElementById('editDescription').value = doc.description || '';
            
            // Open edit modal
            document.getElementById('editModal').style.display = 'flex';
        } else {
            showToast('حدث خطأ أثناء تحميل بيانات المستند', 'error');
        }
    } catch (error) {
        console.error('Edit error:', error);
        showToast('حدث خطأ أثناء تحميل بيانات المستند', 'error');
    }
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
    document.getElementById('editForm').reset();
}

// Edit Form Submit
document.getElementById('editForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const documentId = document.getElementById('editDocumentId').value;
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i><?php echo e(__("profile.saving")); ?>';
    
    try {
        const response = await fetch(`/documents/${documentId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                title: formData.get('title'),
                category: formData.get('category'),
                description: formData.get('description')
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            closeEditModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || '<?php echo e(__("profile.update_error")); ?>', 'error');
        }
    } catch (error) {
        console.error('Update error:', error);
        showToast('<?php echo e(__("profile.update_error")); ?>', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa-solid fa-save mr-2"></i><?php echo e(__("profile.save")); ?>';
    }
});

// Delete Document
async function deleteDocument(documentId) {
    showConfirm(
        '<?php echo e(__("profile.confirm_delete")); ?>',
        async () => {
            try {
                const response = await fetch(`/documents/${documentId}`, {
                    method: 'DELETE',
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
                    showToast(data.message || '<?php echo e(__("profile.delete_error")); ?>', 'error');
                }
            } catch (error) {
                showToast('<?php echo e(__("profile.delete_error")); ?>', 'error');
            }
        },
        { type: 'danger', title: '<?php echo e(__("profile.delete")); ?>' }
    );
}

// Replace Document
async function replaceDocument(documentId) {
    try {
        // Fetch document details
        const response = await fetch(`/documents/${documentId}`);
        const data = await response.json();
        
        if (data.success) {
            const doc = data.document;
            
            // Fill replace form
            document.getElementById('replaceDocumentId').value = doc.id;
            document.getElementById('replaceCurrentName').textContent = doc.file_name;
            document.getElementById('replaceCurrentSize').textContent = doc.file_size;
            
            // Update icon
            const iconEl = document.getElementById('replaceCurrentIcon');
            iconEl.className = `fa-solid ${getFileIcon(doc.file_type)} text-2xl ${getFileIconColor(doc.file_type)}`;
            
            // Open replace modal
            document.getElementById('replaceModal').style.display = 'flex';
        } else {
            showToast('حدث خطأ أثناء تحميل بيانات المستند', 'error');
        }
    } catch (error) {
        console.error('Replace error:', error);
        showToast('حدث خطأ أثناء تحميل بيانات المستند', 'error');
    }
}

function closeReplaceModal() {
    document.getElementById('replaceModal').style.display = 'none';
    document.getElementById('replaceForm').reset();
}

// Replace Form Submit
document.getElementById('replaceForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const documentId = document.getElementById('replaceDocumentId').value;
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i><?php echo e(__("profile.replacing")); ?>';
    
    try {
        const response = await fetch(`/documents/${documentId}/replace`, {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            closeReplaceModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || '<?php echo e(__("profile.replace_error")); ?>', 'error');
        }
    } catch (error) {
        console.error('Replace error:', error);
        showToast('<?php echo e(__("profile.replace_error")); ?>', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fa-solid fa-file-arrow-up mr-2"></i><?php echo e(__("profile.replace")); ?>';
    }
});

// Helper functions for file icons
function getFileIcon(type) {
    const icons = {
        'pdf': 'fa-file-pdf',
        'doc': 'fa-file-word',
        'docx': 'fa-file-word',
        'xls': 'fa-file-excel',
        'xlsx': 'fa-file-excel',
        'ppt': 'fa-file-powerpoint',
        'pptx': 'fa-file-powerpoint',
        'jpg': 'fa-file-image',
        'jpeg': 'fa-file-image',
        'png': 'fa-file-image',
        'gif': 'fa-file-image',
        'zip': 'fa-file-zipper',
        'rar': 'fa-file-zipper',
        'txt': 'fa-file-lines',
    };
    return icons[type] || 'fa-file';
}

function getFileIconColor(type) {
    const colors = {
        'pdf': 'text-red-500',
        'doc': 'text-blue-500',
        'docx': 'text-blue-500',
        'xls': 'text-green-500',
        'xlsx': 'text-green-500',
        'ppt': 'text-orange-500',
        'pptx': 'text-orange-500',
        'jpg': 'text-purple-500',
        'jpeg': 'text-purple-500',
        'png': 'text-purple-500',
        'gif': 'text-purple-500',
        'zip': 'text-yellow-600',
        'rar': 'text-yellow-600',
        'txt': 'text-gray-500',
    };
    return colors[type] || 'text-gray-400';
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/documents/my-documents.blade.php ENDPATH**/ ?>