<div class="flex gap-6 <?php echo e(app()->getLocale() == 'ar' ? 'flex-row-reverse' : 'flex-row'); ?>">
    
    <div class="flex-1">
        
        <div class="bg-gradient-to-r from-teal-50 via-purple-50 to-pink-50 rounded-3xl p-8 mb-6">
            <h1 class="text-3xl font-bold text-[#00838f] mb-6"><?php echo e(__('documents.resources_documents')); ?></h1>

            
            <div class="flex items-center justify-between">
                
                <div class="flex items-center gap-2 text-[#00838f] font-semibold">
                    <a href="<?php echo e(route('dashboard.file-manager')); ?>" class="hover:underline px-3 py-2 rounded-lg transition">
                        <i class="fa-solid fa-home mr-1"></i>
                        <?php echo e(__('documents.all_folders')); ?>

                    </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?> text-gray-400 text-xs mx-1"></i>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->last): ?>
                            <span class="px-3 py-2"><?php echo e($crumb['name']); ?></span>
                        <?php else: ?>
                            <button wire:click="openFolder(<?php echo e($crumb['id']); ?>)" class="hover:underline px-3 py-2 rounded-lg transition">
                                <?php echo e($crumb['name']); ?>

                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                
                <div class="flex items-center gap-3">
                    <button wire:click="openAccessModal" class="px-5 py-2.5 bg-indigo-500 text-white rounded-xl hover:bg-indigo-600 transition font-semibold text-sm shadow-sm">
                        <i class="fa-solid fa-users <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.manage_access')); ?>

                    </button>
                    <button wire:click="openCreateFileModal" class="px-5 py-2.5 bg-white border-2 border-purple-500 text-purple-500 rounded-xl hover:bg-purple-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-file-circle-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.create_file')); ?>

                    </button>
                    <button wire:click="openUploadModal" class="px-5 py-2.5 bg-white border-2 border-[#00838f] text-[#00838f] rounded-xl hover:bg-[#00838f] hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-upload <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.upload_file')); ?>

                    </button>
                    <button wire:click="openCreateFolderModal" class="px-5 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm shadow-sm">
                        <i class="fa-solid fa-folder-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.create_folder')); ?>

                    </button>

                    
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 hover:border-gray-300 transition">
                            <span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sort == 'newest'): ?>
                                    <?php echo e(__('documents.newest_first')); ?>

                                <?php elseif($sort == 'oldest'): ?>
                                    <?php echo e(__('documents.oldest_first')); ?>

                                <?php else: ?>
                                    <?php echo e(__('documents.name_asc')); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute <?php echo e(app()->getLocale() == 'ar' ? 'left-0' : 'right-0'); ?> top-full mt-2 w-44 bg-white rounded-xl shadow-lg border z-20">
                            <button wire:click="$set('sort', 'newest')" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-50 rounded-t-xl <?php echo e($sort == 'newest' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700'); ?>">
                                <i class="fa-solid fa-clock <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                                <?php echo e(__('documents.newest_first')); ?>

                            </button>
                            <button wire:click="$set('sort', 'oldest')" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-50 <?php echo e($sort == 'oldest' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700'); ?>">
                                <i class="fa-solid fa-clock-rotate-left <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                                <?php echo e(__('documents.oldest_first')); ?>

                            </button>
                            <button wire:click="$set('sort', 'name')" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-50 rounded-b-xl <?php echo e($sort == 'name' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700'); ?>">
                                <i class="fa-solid fa-arrow-down-a-z <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                                <?php echo e(__('documents.name_asc')); ?>

                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 min-h-[400px]">
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="cursor-pointer group relative <?php echo e($selectedType === 'folder' && $selectedId === $folder->id ? 'ring-2 ring-[#00838f]' : ''); ?>"
                     wire:click="selectItem('folder', <?php echo e($folder->id); ?>)"
                     @dblclick="$wire.openFolder(<?php echo e($folder->id); ?>)">
                    <div class="bg-white rounded-2xl border-2 border-gray-100 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                        <div class="text-5xl mb-3" style="color: <?php echo e($folder->color ?? '#00838f'); ?>">
                            <i class="fa-solid fa-folder"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-800 text-center truncate w-full"><?php echo e($folder->name); ?></h4>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($folder->user_id !== Auth::id()): ?>
                            <span class="text-xs text-blue-500 mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-users"></i>
                                <?php echo e(__('documents.shared')); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="cursor-pointer group relative <?php echo e($selectedType === 'document' && $selectedId === $document->id ? 'ring-2 ring-[#00838f]' : ''); ?>"
                     wire:click="selectItem('document', <?php echo e($document->id); ?>)">
                    <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                        <div class="mb-3">
                            <?php echo $__env->make('documents.partials.file-icon', ['type' => $document->file_type ?? 'file'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                        <h4 class="text-xs font-semibold text-gray-700 text-center truncate w-full" title="<?php echo e($document->name); ?>"><?php echo e($document->name); ?></h4>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->user_id !== Auth::id()): ?>
                            <span class="text-xs text-blue-500 mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-users"></i>
                                <?php echo e(__('documents.shared')); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($folders->isEmpty() && $documents->isEmpty()): ?>
                <div class="col-span-full text-center py-16">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                        <i class="fa-solid fa-folder-open text-4xl text-gray-300"></i>
                    </div>
                    <p class="text-gray-400 mb-4"><?php echo e(__('documents.empty_folder')); ?></p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    
    <div class="w-72 shrink-0 hidden lg:block">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 sticky top-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$selectedItem): ?>
                
                <h3 class="font-bold text-gray-800 mb-4"><?php echo e(__('documents.folder_details')); ?></h3>
                <div class="text-center py-8">
                    <i class="fa-solid fa-hand-pointer text-4xl text-gray-200 mb-4"></i>
                    <p class="text-gray-400 text-sm"><?php echo e(__('documents.select_item_hint')); ?></p>
                </div>
            <?php elseif($selectedType === 'folder'): ?>
                
                <h3 class="font-bold text-gray-800 mb-4"><?php echo e(__('documents.folder_details')); ?></h3>
                <div class="bg-gray-50 rounded-xl p-4 mb-5 flex flex-col items-center">
                    <div class="text-5xl mb-2" style="color: <?php echo e($selectedItem->color ?? '#00838f'); ?>">
                        <i class="fa-solid fa-folder"></i>
                    </div>
                    <p class="font-bold text-gray-800 text-center"><?php echo e($selectedItem->name); ?></p>
                </div>

                <h4 class="font-semibold text-gray-700 mb-3"><?php echo e(__('documents.folder_overview')); ?></h4>
                <div class="space-y-3 text-sm mb-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-layer-group w-4"></i>
                            <span><?php echo e(__('documents.total_files')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800"><?php echo e($selectedItem->documents()->count()); ?></span>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedItem->description): ?>
                    <div class="mb-5">
                        <h4 class="font-semibold text-gray-700 mb-2"><?php echo e(__('documents.description')); ?></h4>
                        <p class="text-sm text-gray-500 leading-relaxed"><?php echo e($selectedItem->description); ?></p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <div class="space-y-2">
                    <a href="<?php echo e(route('dashboard.folders.download', $selectedItem->id)); ?>" class="block w-full px-4 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm text-center">
                        <i class="fa-solid fa-download <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.download_folder')); ?>

                    </a>
                    <button wire:click="deleteFolder" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-trash <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.delete')); ?>

                    </button>
                </div>
            <?php else: ?>
                
                <h3 class="font-bold text-gray-800 mb-4"><?php echo e(__('documents.file_details')); ?></h3>
                <div class="bg-gray-50 rounded-xl p-4 mb-5 flex flex-col items-center">
                    <div class="mb-2">
                        <?php echo $__env->make('documents.partials.file-icon', ['type' => $selectedItem->file_type ?? 'file'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    <p class="font-bold text-gray-800 text-sm text-center"><?php echo e($selectedItem->name); ?></p>
                </div>

                <h4 class="font-semibold text-gray-700 mb-3"><?php echo e(__('documents.file_overview')); ?></h4>
                <div class="space-y-3 text-sm mb-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-user w-4"></i>
                            <span><?php echo e(__('documents.uploaded_by')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800"><?php echo e($selectedItem->user->name ?? '-'); ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-calendar w-4"></i>
                            <span><?php echo e(__('documents.uploaded_on')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800"><?php echo e($selectedItem->created_at->format('Y-m-d')); ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-hard-drive w-4"></i>
                            <span><?php echo e(__('documents.size')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800"><?php echo e($selectedItem->formatted_size ?? '-'); ?></span>
                    </div>
                </div>

                
                <div class="space-y-2">
                    
                    <?php
                        $previewableTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'txt', 'html', 'md'];
                        $isPreviewable = in_array(strtolower($selectedItem->file_type ?? ''), $previewableTypes);
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPreviewable): ?>
                        <a href="<?php echo e(route('dashboard.file-manager.preview', $selectedItem->id)); ?>" target="_blank" class="block w-full px-4 py-2.5 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition font-semibold text-sm text-center">
                            <i class="fa-solid fa-eye <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.preview')); ?>

                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    
                    <?php
                        $editableTypes = ['txt', 'html', 'md', 'css', 'js', 'json', 'xml', 'py', 'cpp', 'cs', 'java', 'php', 'sql', 'yaml', 'sh'];
                        $isEditable = in_array(strtolower($selectedItem->file_type ?? ''), $editableTypes);
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isEditable): ?>
                        <a href="<?php echo e(route('dashboard.file-manager.details', $selectedItem->id)); ?>?edit=true" class="block w-full px-4 py-2.5 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition font-semibold text-sm text-center">
                            <i class="fa-solid fa-edit <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.edit')); ?>

                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <a href="<?php echo e(route('dashboard.file-manager.download', $selectedItem->id)); ?>" class="block w-full px-4 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm text-center">
                        <i class="fa-solid fa-download <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.download')); ?>

                    </a>
                    <button wire:click="deleteDocument" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-trash <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.delete')); ?>

                    </button>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showAccessModal): ?>
        <div class="fixed inset-0 z-50 overflow-y-auto" x-data="{ activeTab: 'items', showSearch: false }">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeAccessModal"></div>

                <div class="relative bg-white rounded-2xl shadow-xl max-w-2xl w-full p-6">
                    
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-900"><?php echo e(__('documents.manage_access')); ?></h3>
                        <button wire:click="closeAccessModal" class="text-gray-400 hover:text-gray-600 transition">
                            <i class="fa-solid fa-times text-lg"></i>
                        </button>
                    </div>

                    
                    <p class="text-sm text-gray-500 mb-4 leading-relaxed">
                        <?php echo e(__('documents.access_description')); ?>

                    </p>

                    
                    <div class="flex border-b border-gray-200 mb-4">
                        <button @click="activeTab = 'items'"
                                :class="activeTab === 'items' ? 'border-[#00838f] text-[#00838f]' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-4 py-2 border-b-2 font-semibold text-sm transition">
                            <i class="fa-solid fa-folder-open <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('documents.select_items')); ?>

                        </button>
                        <button @click="activeTab = 'users'"
                                :class="activeTab === 'users' ? 'border-[#00838f] text-[#00838f]' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-4 py-2 border-b-2 font-semibold text-sm transition">
                            <i class="fa-solid fa-users <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('documents.select_users')); ?>

                        </button>
                    </div>

                    
                    <div x-show="activeTab === 'items'" class="mb-4">
                        <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-xl p-3">
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($allFolders) > 0): ?>
                                <div class="mb-3">
                                    <h5 class="text-xs font-semibold text-gray-500 uppercase mb-2"><?php echo e(__('documents.folders')); ?></h5>
                                    <div class="space-y-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allFolders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                                                <input type="checkbox"
                                                       wire:model.live="selectedFolders"
                                                       value="<?php echo e($folder->id); ?>"
                                                       class="w-4 h-4 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]">
                                                <i class="fa-solid fa-folder text-xl" style="color: <?php echo e($folder->color ?? '#00838f'); ?>"></i>
                                                <span class="text-sm text-gray-700"><?php echo e($folder->name); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($allDocuments) > 0): ?>
                                <div>
                                    <h5 class="text-xs font-semibold text-gray-500 uppercase mb-2"><?php echo e(__('documents.files')); ?></h5>
                                    <div class="space-y-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                                                <input type="checkbox"
                                                       wire:model.live="selectedDocuments"
                                                       value="<?php echo e($doc->id); ?>"
                                                       class="w-4 h-4 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]">
                                                <i class="fa-solid fa-file text-xl text-gray-400"></i>
                                                <span class="text-sm text-gray-700"><?php echo e($doc->name); ?></span>
                                            </label>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(count($allFolders) == 0 && count($allDocuments) == 0): ?>
                                <p class="text-center text-gray-400 py-8"><?php echo e(__('documents.no_items')); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <div class="mt-2 text-sm text-gray-500">
                            <?php echo e(__('documents.selected')); ?>:
                            <span class="font-semibold text-[#00838f]"><?php echo e(count($selectedFolders) + count($selectedDocuments)); ?></span>
                        </div>
                    </div>

                    
                    <div x-show="activeTab === 'users'" class="mb-4">
                        
                        <div class="mb-4">
                            <input type="text"
                                   wire:model.live.debounce.300ms="userSearch"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] text-sm"
                                   placeholder="<?php echo e(__('documents.search_by_name_or_email')); ?>">
                        </div>

                        
                        <div class="mb-4">
                            <h5 class="text-sm font-semibold text-gray-700 mb-3"><?php echo e(__('documents.available_users')); ?></h5>
                            <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-xl p-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($searchResults) > 0): ?>
                                    <div class="space-y-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $searchResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <button wire:click="addUser(<?php echo e($user['id']); ?>)"
                                                    class="w-full flex items-center gap-3 px-3 py-2.5 hover:bg-teal-50 rounded-lg transition border border-transparent hover:border-[#00838f]">
                                                <img src="<?php echo e($user['avatar']); ?>" alt="<?php echo e($user['name']); ?>" class="w-10 h-10 rounded-full border-2 border-gray-200">
                                                <div class="flex-1 text-left">
                                                    <p class="font-semibold text-gray-800 text-sm"><?php echo e($user['name']); ?></p>
                                                    <p class="text-xs text-gray-500"><?php echo e($user['email']); ?></p>
                                                </div>
                                                <i class="fa-solid fa-plus text-[#00838f]"></i>
                                            </button>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-sm text-gray-400 text-center py-8"><?php echo e(__('documents.no_users_found')); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($accessUsers) > 0): ?>
                            <div>
                                <h5 class="text-sm font-semibold text-gray-700 mb-3"><?php echo e(__('documents.selected_users')); ?> (<?php echo e(count($accessUsers)); ?>)</h5>
                                <div class="flex flex-wrap gap-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $accessUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <div class="flex items-center gap-2 bg-teal-50 border-2 border-[#00838f] rounded-full px-3 py-2 transition">
                                            <img src="<?php echo e($user['avatar']); ?>" alt="<?php echo e($user['name']); ?>" class="w-7 h-7 rounded-full border border-gray-200">
                                            <span class="text-sm font-semibold text-gray-800"><?php echo e($user['name']); ?></span>
                                            <button wire:click="removeUser(<?php echo e($user['id']); ?>)"
                                                    class="w-5 h-5 rounded-full bg-red-500 text-white hover:bg-red-600 flex items-center justify-center transition">
                                                <i class="fa-solid fa-times text-xs"></i>
                                            </button>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4 bg-gray-50 rounded-xl">
                                <i class="fa-solid fa-users text-3xl text-gray-300 mb-2"></i>
                                <p class="text-gray-400 text-sm"><?php echo e(__('documents.no_users_selected')); ?></p>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                        <button wire:click="closeAccessModal"
                                class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold text-sm">
                            <?php echo e(__('documents.cancel')); ?>

                        </button>
                        <button wire:click="saveAccess"
                                class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm"
                                <?php echo e((count($selectedFolders) + count($selectedDocuments) == 0) || count($accessUsers) == 0 ? 'disabled' : ''); ?>>
                            <?php echo e(__('documents.update')); ?>

                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCreateFolderModal): ?>
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeCreateFolderModal"></div>

                <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fa-solid fa-folder-plus text-[#00838f] <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.create_folder')); ?>

                    </h3>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('documents.folder_name')); ?> <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="folderName" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="<?php echo e(__('documents.folder_name_placeholder')); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['folderName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('documents.description')); ?></label>
                        <textarea wire:model="folderDescription" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="<?php echo e(__('documents.folder_description_placeholder')); ?>"></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('documents.folder_color')); ?></label>
                        <div class="flex gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#00838f" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#00838f] <?php echo e($folderColor === '#00838f' ? 'ring-2 ring-offset-2 ring-[#00838f]' : ''); ?>"></div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#f59e0b" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#f59e0b] <?php echo e($folderColor === '#f59e0b' ? 'ring-2 ring-offset-2 ring-[#f59e0b]' : ''); ?>"></div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#8b5cf6" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#8b5cf6] <?php echo e($folderColor === '#8b5cf6' ? 'ring-2 ring-offset-2 ring-[#8b5cf6]' : ''); ?>"></div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#ef4444" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#ef4444] <?php echo e($folderColor === '#ef4444' ? 'ring-2 ring-offset-2 ring-[#ef4444]' : ''); ?>"></div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="folderColor" value="#10b981" class="hidden">
                                <div class="w-8 h-8 rounded-full bg-[#10b981] <?php echo e($folderColor === '#10b981' ? 'ring-2 ring-offset-2 ring-[#10b981]' : ''); ?>"></div>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <button wire:click="closeCreateFolderModal" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold">
                            <?php echo e(__('documents.cancel')); ?>

                        </button>
                        <button wire:click="createFolder" class="px-6 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold">
                            <i class="fa-solid fa-folder-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('documents.create')); ?>

                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showUploadModal): ?>
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeUploadModal"></div>

                <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fa-solid fa-upload text-[#00838f] <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.upload_file')); ?>

                    </h3>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('documents.select_file')); ?></label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center">
                            <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-600 mb-2"><?php echo e(__('documents.drag_drop')); ?></p>
                            <p class="text-gray-400 text-sm mb-4"><?php echo e(__('documents.or')); ?></p>
                            <input type="file" wire:model="uploadedFile" class="hidden" id="file-upload">
                            <label for="file-upload" class="px-4 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition cursor-pointer inline-block">
                                <?php echo e(__('documents.browse')); ?>

                            </label>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($uploadedFile): ?>
                            <p class="text-sm text-gray-600 mt-2"><?php echo e($uploadedFile->getClientOriginalName()); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <button wire:click="closeUploadModal" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold">
                            <?php echo e(__('documents.cancel')); ?>

                        </button>
                        <button class="px-6 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold">
                            <i class="fa-solid fa-upload <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('documents.upload')); ?>

                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCreateFileModal): ?>
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeCreateFileModal"></div>

                <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fa-solid fa-file-circle-plus text-purple-500 <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.create_file')); ?>

                    </h3>

                    <p class="text-gray-600 mb-6"><?php echo e(__('documents.create_file')); ?> يتطلب محرر الأكواد. سيتم فتح الصفحة الكاملة.</p>

                    <div class="flex items-center justify-end gap-3">
                        <button wire:click="closeCreateFileModal" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition font-semibold">
                            <?php echo e(__('documents.cancel')); ?>

                        </button>
                        <a href="<?php echo e(route('dashboard.file-manager')); ?>?create=file&folder=<?php echo e($currentFolderId); ?>" class="px-6 py-2.5 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition font-semibold inline-block">
                            <i class="fa-solid fa-arrow-right <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('documents.continue')); ?>

                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\livewire\file-manager.blade.php ENDPATH**/ ?>