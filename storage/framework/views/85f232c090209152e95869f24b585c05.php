<div class="space-y-6">
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(session()->has('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex gap-3 flex-wrap">
            <button wire:click="openCreateFolderModal"
                    class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700 transition">
                <i class="fa-solid fa-folder-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <?php echo e(__('documents.new_folder')); ?>

            </button>

            <button wire:click="openCreateFileModal"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                <i class="fa-solid fa-file-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <?php echo e(__('documents.new_file')); ?>

            </button>

            <button wire:click="openUploadModal"
                    class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition">
                <i class="fa-solid fa-upload <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <?php echo e(__('documents.upload')); ?>

            </button>
        </div>

        
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open"
                    class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 hover:border-gray-300 transition">
                <span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sortBy == 'newest'): ?>
                        <?php echo e(__('documents.newest_first')); ?>

                    <?php elseif($sortBy == 'oldest'): ?>
                        <?php echo e(__('documents.oldest_first')); ?>

                    <?php else: ?>
                        <?php echo e(__('documents.name_asc')); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </span>
                <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
            </button>
            <div x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute <?php echo e(app()->getLocale() == 'ar' ? 'left-0' : 'right-0'); ?> top-full mt-2 w-44 bg-white rounded-xl shadow-lg border z-20">
                <button wire:click="sortByOption('newest')" @click="open = false"
                        class="w-full text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> px-4 py-2 text-sm hover:bg-gray-50 rounded-t-xl <?php echo e($sortBy == 'newest' ? 'text-teal-600 font-semibold bg-teal-50' : 'text-gray-700'); ?>">
                    <i class="fa-solid fa-clock <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                    <?php echo e(__('documents.newest_first')); ?>

                </button>
                <button wire:click="sortByOption('oldest')" @click="open = false"
                        class="w-full text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> px-4 py-2 text-sm hover:bg-gray-50 <?php echo e($sortBy == 'oldest' ? 'text-teal-600 font-semibold bg-teal-50' : 'text-gray-700'); ?>">
                    <i class="fa-solid fa-clock-rotate-left <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                    <?php echo e(__('documents.oldest_first')); ?>

                </button>
                <button wire:click="sortByOption('name')" @click="open = false"
                        class="w-full text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> px-4 py-2 text-sm hover:bg-gray-50 rounded-b-xl <?php echo e($sortBy == 'name' ? 'text-teal-600 font-semibold bg-teal-50' : 'text-gray-700'); ?>">
                    <i class="fa-solid fa-arrow-down-a-z <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                    <?php echo e(__('documents.name_asc')); ?>

                </button>
            </div>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($folders->count() > 0): ?>
        <div>
            <h3 class="text-lg font-semibold mb-3"><?php echo e(__('documents.folders')); ?></h3>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="bg-white rounded-lg p-4 shadow hover:shadow-md transition cursor-pointer group"
                         x-data="{
                             dragOver: false,
                             handleDragOver(e) {
                                 e.preventDefault();
                                 this.dragOver = true;
                             },
                             handleDragLeave(e) {
                                 this.dragOver = false;
                             },
                             handleDrop(e) {
                                 e.preventDefault();
                                 this.dragOver = false;
                                 const documentId = e.dataTransfer.getData('documentId');
                                 if (documentId) {
                                     window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('moveToFolder', documentId, <?php echo e($folder->id); ?>);
                                 }
                             }
                         }"
                         @dragover="handleDragOver"
                         @dragleave="handleDragLeave"
                         @drop="handleDrop"
                         :class="{ 'ring-4 ring-teal-500 bg-teal-50': dragOver }">
                        <div class="flex flex-col items-center">
                            <i class="fa-solid fa-folder text-5xl mb-2" style="color: <?php echo e($folder->color); ?>"></i>
                            <p class="text-sm font-medium text-center truncate w-full"><?php echo e($folder->name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e($folder->documents_count); ?> <?php echo e(__('documents.files')); ?></p>
                        </div>

                        <div class="mt-2 flex gap-2 opacity-0 group-hover:opacity-100 transition">
                            <button wire:click="openShareModal('folder', <?php echo e($folder->id); ?>)"
                                    class="flex-1 text-xs px-2 py-1 bg-indigo-100 text-indigo-600 rounded hover:bg-indigo-200"
                                    title="<?php echo e(__('documents.manage_access')); ?>">
                                <i class="fa-solid fa-share-nodes"></i>
                            </button>
                            <button wire:click="confirmDelete('folder', <?php echo e($folder->id); ?>)"
                                    class="flex-1 text-xs px-2 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($folder->sharedUsers && $folder->sharedUsers->count() > 0): ?>
                            <div class="mt-2 flex items-center gap-1">
                                <i class="fa-solid fa-users text-indigo-500 text-xs"></i>
                                <span class="text-xs text-gray-500"><?php echo e(__('documents.shared_with')); ?>: <?php echo e($folder->sharedUsers->count()); ?></span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($documents->count() > 0): ?>
        <div>
            <h3 class="text-lg font-semibold mb-3"><?php echo e(__('documents.files')); ?></h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="bg-white rounded-lg p-4 shadow hover:shadow-md transition group"
                         draggable="true"
                         x-data="{
                             dragStart(e) {
                                 e.dataTransfer.effectAllowed = 'move';
                                 e.dataTransfer.setData('documentId', <?php echo e($document->id); ?>);
                                 e.target.classList.add('opacity-50');
                             },
                             dragEnd(e) {
                                 e.target.classList.remove('opacity-50');
                             }
                         }"
                         @dragstart="dragStart"
                         @dragend="dragEnd">
                        <div class="flex items-start gap-3">
                            <div class="text-3xl">
                                <?php echo $__env->make('documents.partials.file-icon', ['type' => $document->file_type], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium truncate"><?php echo e($document->name); ?></p>
                                <p class="text-xs text-gray-500"><?php echo e($document->file_type); ?> • <?php echo e(number_format($document->file_size / 1024, 2)); ?> KB</p>
                                <p class="text-xs text-gray-400"><?php echo e($document->created_at->diffForHumans()); ?></p>
                            </div>
                        </div>

                        <div class="mt-3 flex gap-2 opacity-0 group-hover:opacity-100 transition">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($document->file_type, ['txt', 'html', 'css', 'js', 'json', 'xml', 'py', 'php', 'md'])): ?>
                                <button wire:click="openEditModal(<?php echo e($document->id); ?>)"
                                        class="flex-1 text-xs px-2 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200">
                                    <i class="fa-solid fa-edit"></i> <?php echo e(__('documents.edit')); ?>

                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <button wire:click="openShareModal('document', <?php echo e($document->id); ?>)"
                                    class="flex-1 text-xs px-2 py-1 bg-indigo-100 text-indigo-600 rounded hover:bg-indigo-200"
                                    title="<?php echo e(__('documents.manage_access')); ?>">
                                <i class="fa-solid fa-share-nodes"></i>
                            </button>

                            <button wire:click="openMoveModal(<?php echo e($document->id); ?>)"
                                    class="flex-1 text-xs px-2 py-1 bg-purple-100 text-purple-600 rounded hover:bg-purple-200"
                                    title="<?php echo e(__('documents.move')); ?>">
                                <i class="fa-solid fa-folder-arrow-up"></i>
                            </button>

                            <a href="<?php echo e(route('documents.download', $document)); ?>"
                               class="flex-1 text-center text-xs px-2 py-1 bg-green-100 text-green-600 rounded hover:bg-green-200">
                                <i class="fa-solid fa-download"></i>
                            </a>

                            <button wire:click="confirmDelete('document', <?php echo e($document->id); ?>)"
                                    class="flex-1 text-xs px-2 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if($folders->count() === 0 && $documents->count() === 0): ?>
        <div class="text-center py-12 text-gray-500">
            <i class="fa-solid fa-folder-open text-6xl mb-4 opacity-50"></i>
            <p class="text-lg"><?php echo e(__('documents.no_items')); ?></p>
            <p class="text-sm"><?php echo e(__('documents.create_first')); ?></p>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCreateFolderModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeCreateFolderModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4"><?php echo e(__('documents.new_folder')); ?></h3>

                <form wire:submit.prevent="createFolder">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2"><?php echo e(__('documents.folder_name')); ?></label>
                        <input type="text"
                               wire:model="folderName"
                               class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-teal-500"
                               placeholder="<?php echo e(__('documents.enter_folder_name')); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['folderName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2"><?php echo e(__('documents.color')); ?></label>
                        <input type="color"
                               wire:model="folderColor"
                               class="w-20 h-10 border rounded cursor-pointer">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button"
                                wire:click="closeCreateFolderModal"
                                class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                            <?php echo e(__('documents.cancel')); ?>

                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-700">
                            <?php echo e(__('documents.create')); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCreateFileModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeCreateFileModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-semibold mb-4"><?php echo e(__('documents.new_file')); ?></h3>

                <form wire:submit.prevent="createFile">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2"><?php echo e(__('documents.file_name')); ?></label>
                        <input type="text"
                               wire:model="fileName"
                               class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500"
                               placeholder="example.txt">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['fileName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2"><?php echo e(__('documents.content')); ?></label>
                        <textarea wire:model="fileContent"
                                  rows="15"
                                  class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500 font-mono text-sm"
                                  placeholder="<?php echo e(__('documents.enter_content')); ?>"></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['fileContent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button"
                                wire:click="closeCreateFileModal"
                                class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                            <?php echo e(__('documents.cancel')); ?>

                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <?php echo e(__('documents.create')); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showUploadModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeUploadModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4"><?php echo e(__('documents.upload')); ?></h3>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('file-upload', ['folderId' => $currentFolderId]);

$key = null;
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1178466226-2', $key);

$__html = app('livewire')->mount($__name, $__params, $key, $__componentSlots);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showEditModal && $editingDocument): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeEditModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-semibold mb-4"><?php echo e(__('documents.edit')); ?>: <?php echo e($editingDocument->name); ?></h3>

                <form wire:submit.prevent="saveEdit">
                    <div class="mb-4">
                        <textarea wire:model="editContent"
                                  rows="20"
                                  class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500 font-mono text-sm"></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['editContent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button"
                                wire:click="closeEditModal"
                                class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                            <?php echo e(__('documents.cancel')); ?>

                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            <?php echo e(__('documents.save')); ?>

                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showDeleteModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeDeleteModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4 text-red-600"><?php echo e(__('documents.confirm_delete')); ?></h3>
                <p class="mb-6"><?php echo e(__('documents.delete_warning')); ?></p>

                <div class="flex justify-end gap-3">
                    <button wire:click="closeDeleteModal"
                            class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                        <?php echo e(__('documents.cancel')); ?>

                    </button>
                    <button wire:click="delete"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        <?php echo e(__('documents.delete')); ?>

                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showMoveModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeMoveModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h3 class="text-lg font-semibold mb-4"><?php echo e(__('documents.move_to_folder')); ?></h3>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2"><?php echo e(__('documents.select_destination')); ?></label>

                    
                    <div class="mb-2">
                        <label class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-50 transition">
                            <input type="radio"
                                   wire:model="targetFolderId"
                                   value=""
                                   class="mr-3">
                            <i class="fa-solid fa-home text-gray-500 mr-2"></i>
                            <span><?php echo e(__('documents.root_folder')); ?></span>
                        </label>
                    </div>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->getAllFolders(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="mb-2">
                            <label class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-50 transition">
                                <input type="radio"
                                       wire:model="targetFolderId"
                                       value="<?php echo e($folder->id); ?>"
                                       class="mr-3">
                                <i class="fa-solid fa-folder mr-2" style="color: <?php echo e($folder->color); ?>"></i>
                                <span><?php echo e($folder->name); ?></span>
                                <span class="ml-auto text-xs text-gray-500">(<?php echo e($folder->documents_count); ?> <?php echo e(__('documents.files')); ?>)</span>
                            </label>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <div class="flex justify-end gap-3">
                    <button wire:click="closeMoveModal"
                            class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                        <?php echo e(__('documents.cancel')); ?>

                    </button>
                    <button wire:click="moveToSelectedFolder"
                            class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">
                        <?php echo e(__('documents.move')); ?>

                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showShareModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             wire:click.self="closeShareModal">
            <div class="bg-white rounded-lg p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-share-nodes text-indigo-600"></i>
                        <?php echo e(__('documents.manage_access')); ?>

                    </h3>
                    <button wire:click="closeShareModal" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sharingItem): ?>
                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                        <div class="flex items-center gap-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sharingType === 'folder'): ?>
                                <i class="fa-solid fa-folder text-3xl" style="color: <?php echo e($sharingItem->color ?? '#00838f'); ?>"></i>
                            <?php else: ?>
                                <div class="text-3xl">
                                    <?php echo $__env->make('documents.partials.file-icon', ['type' => $sharingItem->file_type ?? 'file'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div>
                                <p class="font-medium"><?php echo e($sharingItem->name); ?></p>
                                <p class="text-xs text-gray-500"><?php echo e($sharingType === 'folder' ? __('documents.folder') : __('documents.file')); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <p class="text-sm text-gray-600 mb-4"><?php echo e(__('documents.access_description')); ?></p>

                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2"><?php echo e(__('documents.add_user')); ?></label>
                    <div class="relative">
                        <input type="text"
                               wire:model.live.debounce.300ms="searchUserQuery"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="<?php echo e(__('documents.search_users_placeholder')); ?>">
                        <i class="fa-solid fa-search absolute <?php echo e(app()->getLocale() == 'ar' ? 'left-3' : 'right-3'); ?> top-1/2 -translate-y-1/2 text-gray-400"></i>
                    </div>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($searchUserQuery && $searchResults && count($searchResults) > 0): ?>
                        <div class="mt-2 border rounded-lg max-h-40 overflow-y-auto">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $searchResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <button wire:click="addUserAccess(<?php echo e($user->id); ?>)"
                                        class="w-full flex items-center gap-3 p-3 hover:bg-gray-50 transition text-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>">
                                    <img src="<?php echo e($user->avatar_url); ?>"
                                         alt="<?php echo e($user->name); ?>"
                                         class="w-8 h-8 rounded-full">
                                    <div>
                                        <p class="font-medium text-sm"><?php echo e($user->name); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo e($user->email); ?></p>
                                    </div>
                                    <i class="fa-solid fa-plus <?php echo e(app()->getLocale() == 'ar' ? 'mr-auto' : 'ml-auto'); ?> text-indigo-600"></i>
                                </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php elseif($searchUserQuery && (!$searchResults || count($searchResults) === 0)): ?>
                        <p class="text-sm text-gray-500 mt-2 text-center py-2"><?php echo e(__('documents.no_users_found')); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2"><?php echo e(__('documents.shared_with')); ?></label>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sharedUsers && count($sharedUsers) > 0): ?>
                        <div class="space-y-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sharedUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $access): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                                    <img src="<?php echo e($access->user->avatar_url); ?>"
                                         alt="<?php echo e($access->user->name); ?>"
                                         class="w-10 h-10 rounded-full">
                                    <div class="flex-1">
                                        <p class="font-medium text-sm"><?php echo e($access->user->name); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo e($access->user->email); ?></p>
                                    </div>
                                    <select wire:change="updateUserPermission(<?php echo e($access->id); ?>, $event.target.value)"
                                            class="text-sm border rounded-md px-2 py-1 focus:ring-2 focus:ring-indigo-500">
                                        <option value="view" <?php echo e($access->permission === 'view' ? 'selected' : ''); ?>><?php echo e(__('documents.can_view')); ?></option>
                                        <option value="edit" <?php echo e($access->permission === 'edit' ? 'selected' : ''); ?>><?php echo e(__('documents.can_edit')); ?></option>
                                    </select>
                                    <button wire:click="removeUserAccess(<?php echo e($access->id); ?>)"
                                            class="text-red-500 hover:text-red-700 transition p-1"
                                            title="<?php echo e(__('documents.delete')); ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-6 text-gray-500 bg-gray-50 rounded-lg">
                            <i class="fa-solid fa-users text-3xl mb-2 opacity-50"></i>
                            <p class="text-sm"><?php echo e(__('documents.no_shared_users')); ?></p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button wire:click="closeShareModal"
                            class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300 transition">
                        <?php echo e(__('documents.close')); ?>

                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\livewire\document-manager.blade.php ENDPATH**/ ?>