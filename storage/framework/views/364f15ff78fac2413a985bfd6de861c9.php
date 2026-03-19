
<div class="glass-card p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-800"><?php echo e(__('profile.documents_title')); ?></h3>
        <button onclick="openUploadModal()" class="px-4 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm">
            <i class="fa-solid fa-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
            <?php echo e(__('profile.upload_document')); ?>

        </button>
    </div>

    
    <div id="documents-container">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->documents->count() > 0): ?>
            <div class="space-y-3" id="documents-list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = Auth::user()->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="document-item flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition" data-id="<?php echo e($document->id); ?>">
                        <div class="w-12 h-12 rounded-lg bg-white shadow-sm flex items-center justify-center">
                            <i class="fa-solid <?php echo e($document->file_icon); ?> text-xl <?php echo e($document->file_icon_color); ?>"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 truncate"><?php echo e($document->title); ?></p>
                            <p class="text-xs text-gray-500">
                                <span class="px-2 py-0.5 bg-[#00838f]/10 text-[#00838f] rounded-full text-xs font-medium"><?php echo e($document->category_label); ?></span>
                                <span class="mx-2">•</span>
                                <span class="num-font"><?php echo e($document->file_size_formatted); ?></span>
                                <span class="mx-2">•</span>
                                <span class="num-font"><?php echo e($document->created_at->format('d/m/Y')); ?></span>
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="<?php echo e(route('documents.download', $document)); ?>" class="p-2 text-gray-400 hover:text-[#00838f] transition" title="<?php echo e(__('profile.download')); ?>">
                                <i class="fa-solid fa-download"></i>
                            </a>
                            <button onclick="deleteDocument(<?php echo e($document->id); ?>)" class="p-2 text-gray-400 hover:text-red-500 transition" title="<?php echo e(__('profile.delete')); ?>">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12" id="no-documents">
                <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="fa-solid fa-folder-open text-3xl text-gray-300"></i>
                </div>
                <p class="text-gray-400 mb-4"><?php echo e(__('profile.no_documents')); ?></p>
                <button onclick="openUploadModal()" class="text-[#00838f] font-bold hover:underline">
                    <i class="fa-solid fa-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                    <?php echo e(__('profile.upload_first_document')); ?>

                </button>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>


<div id="upload-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="upload-modal-title" role="dialog" aria-modal="true">
    <div class="flex items-start justify-center min-h-screen pt-20 px-4 pb-20 text-center sm:block sm:p-0 sm:pt-20">
        
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeUploadModal()"></div>

        
        <div class="relative inline-block align-top bg-white rounded-2xl text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg sm:w-full">
            <form id="upload-form" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="bg-white px-6 pt-6 pb-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-900" id="upload-modal-title">
                            <i class="fa-solid fa-cloud-arrow-up text-[#00838f] <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('profile.upload_document')); ?>

                        </h3>
                        <button type="button" onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-times text-xl"></i>
                        </button>
                    </div>

                    
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('profile.select_file')); ?> <span class="text-red-500">*</span></label>
                        <div id="drop-zone" class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-[#00838f] transition cursor-pointer">
                            <input type="file" id="file-input" name="file" class="hidden" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.webp,.txt,.zip,.rar">
                            <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500 text-sm mb-1" id="file-name"><?php echo e(__('profile.drag_drop_file')); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e(__('profile.max_file_size')); ?></p>
                        </div>
                    </div>

                    
                    <div class="mb-4">
                        <label for="doc-title" class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('profile.document_title')); ?> <span class="text-red-500">*</span></label>
                        <input type="text" id="doc-title" name="title" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f]/20" placeholder="<?php echo e(__('profile.document_title_placeholder')); ?>" required>
                    </div>

                    
                    <div class="mb-4">
                        <label for="doc-category" class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('profile.document_category')); ?> <span class="text-red-500">*</span></label>
                        <select id="doc-category" name="category" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f]/20" required>
                            <option value=""><?php echo e(__('profile.select_category')); ?></option>
                            <option value="cv"><?php echo e(__('profile.doc_categories.cv')); ?></option>
                            <option value="certificate"><?php echo e(__('profile.doc_categories.certificate')); ?></option>
                            <option value="contract"><?php echo e(__('profile.doc_categories.contract')); ?></option>
                            <option value="id"><?php echo e(__('profile.doc_categories.id')); ?></option>
                            <option value="passport"><?php echo e(__('profile.doc_categories.passport')); ?></option>
                            <option value="training"><?php echo e(__('profile.doc_categories.training')); ?></option>
                            <option value="other"><?php echo e(__('profile.doc_categories.other')); ?></option>
                        </select>
                    </div>

                    
                    <div class="mb-4">
                        <label for="doc-description" class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('profile.document_description')); ?></label>
                        <textarea id="doc-description" name="description" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f]/20 resize-none" placeholder="<?php echo e(__('profile.document_description_placeholder')); ?>"></textarea>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 flex flex-col-reverse sm:flex-row justify-end gap-3">
                    <button type="button" onclick="closeUploadModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-semibold">
                        <?php echo e(__('profile.cancel')); ?>

                    </button>
                    <button type="submit" id="upload-btn" class="px-6 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold flex items-center justify-center gap-2">
                        <i class="fa-solid fa-upload"></i>
                        <span><?php echo e(__('profile.upload')); ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div id="delete-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeDeleteModal()"></div>
        <div class="relative bg-white rounded-2xl p-6 max-w-sm w-full shadow-xl">
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center">
                    <i class="fa-solid fa-trash text-2xl text-red-500"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2"><?php echo e(__('profile.confirm_delete')); ?></h3>
                <p class="text-gray-500 text-sm mb-6"><?php echo e(__('profile.delete_document_warning')); ?></p>
                <div class="flex gap-3 justify-center">
                    <button onclick="closeDeleteModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-semibold">
                        <?php echo e(__('profile.cancel')); ?>

                    </button>
                    <button onclick="confirmDelete()" id="confirm-delete-btn" class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold">
                        <?php echo e(__('profile.delete')); ?>

                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let deleteDocumentId = null;

    // Upload Modal
    function openUploadModal() {
        document.getElementById('upload-modal').classList.remove('hidden');
        document.getElementById('upload-form').reset();
        document.getElementById('file-name').textContent = '<?php echo e(__("profile.drag_drop_file")); ?>';
    }

    function closeUploadModal() {
        document.getElementById('upload-modal').classList.add('hidden');
    }

    // File Input
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('file-input');
    const fileName = document.getElementById('file-name');

    dropZone?.addEventListener('click', () => fileInput.click());

    dropZone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-[#00838f]', 'bg-[#00838f]/5');
    });

    dropZone?.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-[#00838f]', 'bg-[#00838f]/5');
    });

    dropZone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-[#00838f]', 'bg-[#00838f]/5');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            fileName.textContent = e.dataTransfer.files[0].name;
        }
    });

    fileInput?.addEventListener('change', () => {
        if (fileInput.files.length) {
            fileName.textContent = fileInput.files[0].name;
        }
    });

    // Upload Form Submit
    document.getElementById('upload-form')?.addEventListener('submit', async function(e) {
        e.preventDefault();

        const btn = document.getElementById('upload-btn');
        const formData = new FormData(this);

        if (!fileInput.files.length) {
            showToast('<?php echo e(__("profile.please_select_file")); ?>', 'error');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <?php echo e(__("profile.uploading")); ?>...';

        try {
            const response = await fetch('<?php echo e(route("documents.store")); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                closeUploadModal();
                addDocumentToList(data.document);
                showToast(data.message, 'success');
            } else {
                showToast(data.message || '<?php echo e(__("profile.document_upload_error")); ?>', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('<?php echo e(__("profile.document_upload_error")); ?>', 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-upload"></i> <span><?php echo e(__("profile.upload")); ?></span>';
        }
    });

    function addDocumentToList(doc) {
        const noDocuments = document.getElementById('no-documents');
        if (noDocuments) {
            noDocuments.remove();
        }

        let container = document.getElementById('documents-list');
        if (!container) {
            document.getElementById('documents-container').innerHTML = '<div class="space-y-3" id="documents-list"></div>';
            container = document.getElementById('documents-list');
        }

        const html = `
            <div class="document-item flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition" data-id="${doc.id}">
                <div class="w-12 h-12 rounded-lg bg-white shadow-sm flex items-center justify-center">
                    <i class="fa-solid ${doc.file_icon} text-xl ${doc.file_icon_color}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 truncate">${doc.title}</p>
                    <p class="text-xs text-gray-500">
                        <span class="px-2 py-0.5 bg-[#00838f]/10 text-[#00838f] rounded-full text-xs font-medium">${doc.category_label}</span>
                        <span class="mx-2">•</span>
                        <span class="num-font">${doc.file_size}</span>
                        <span class="mx-2">•</span>
                        <span class="num-font">${doc.created_at}</span>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="/documents/${doc.id}/download" class="p-2 text-gray-400 hover:text-[#00838f] transition" title="<?php echo e(__('profile.download')); ?>">
                        <i class="fa-solid fa-download"></i>
                    </a>
                    <button onclick="deleteDocument(${doc.id})" class="p-2 text-gray-400 hover:text-red-500 transition" title="<?php echo e(__('profile.delete')); ?>">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('afterbegin', html);
    }

    // Delete Document
    function deleteDocument(id) {
        deleteDocumentId = id;
        document.getElementById('delete-modal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('delete-modal').classList.add('hidden');
        deleteDocumentId = null;
    }

    async function confirmDelete() {
        if (!deleteDocumentId) return;

        const btn = document.getElementById('confirm-delete-btn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            const response = await fetch(`/documents/${deleteDocumentId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                const item = document.querySelector(`.document-item[data-id="${deleteDocumentId}"]`);
                if (item) {
                    item.remove();
                }

                const container = document.getElementById('documents-list');
                if (container && !container.children.length) {
                    document.getElementById('documents-container').innerHTML = `
                        <div class="text-center py-12" id="no-documents">
                            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fa-solid fa-folder-open text-3xl text-gray-300"></i>
                            </div>
                            <p class="text-gray-400 mb-4"><?php echo e(__('profile.no_documents')); ?></p>
                            <button onclick="openUploadModal()" class="text-[#00838f] font-bold hover:underline">
                                <i class="fa-solid fa-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1'); ?>"></i>
                                <?php echo e(__('profile.upload_first_document')); ?>

                            </button>
                        </div>
                    `;
                }

                closeDeleteModal();
                showToast(data.message, 'success');
            } else {
                showToast(data.message || '<?php echo e(__("profile.document_delete_error")); ?>', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('<?php echo e(__("profile.document_delete_error")); ?>', 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<?php echo e(__("profile.delete")); ?>';
        }
    }

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-4 ${document.dir === 'rtl' ? 'left-4' : 'right-4'} px-6 py-3 rounded-lg shadow-lg text-white font-semibold z-[200] ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
</script>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\profile\partials\documents.blade.php ENDPATH**/ ?>