

<?php $__env->startSection('title', __('dashboard.file_manager')); ?>
<?php $__env->startSection('page_title', __('dashboard.file_manager')); ?>

<?php $__env->startPush('styles'); ?>

<style>
    /* Force Monaco Editor to be LTR always */
    #monaco-create-editor,
    #monaco-edit-editor,
    .monaco-editor,
    .monaco-editor .view-lines,
    .monaco-editor .view-line {
        direction: ltr !important;
        text-align: left !important;
    }

    /* Make cursor more visible */
    .monaco-editor .cursor {
        background-color: #00ff00 !important;
        width: 2px !important;
    }

    /* Improve selection color */
    .monaco-editor .selected-text {
        background-color: rgba(0, 255, 0, 0.2) !important;
    }

    /* Better line highlighting */
    .monaco-editor .current-line {
        background-color: rgba(255, 255, 255, 0.05) !important;
    }

    /* Drag and Drop Styles */
    .folder-card {
        transition: all 0.2s ease;
    }

    .folder-card:hover {
        transform: translateY(-2px);
    }

    .folder-card:active {
        transform: scale(0.98);
    }

    /* Selected state */
    .folder-card.selected>div {
        border-color: #00838f !important;
        background-color: rgba(0, 131, 143, 0.05) !important;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
    }

    .folder-card.dragging {
        opacity: 0.5;
        transform: scale(0.95);
    }

    .folder-card.drag-over {
        border-color: #00838f !important;
        background-color: rgba(0, 131, 143, 0.1);
        transform: scale(1.05);
    }

    .folder-card.drag-over>div {
        border-color: #00838f !important;
        border-width: 3px;
    }

    .folder-card[data-type="folder"].drag-over::after {
        content: "Drop here";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #00838f;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: bold;
        pointer-events: none;
        z-index: 10;
    }

    /* Breadcrumb Drop Zone */
    .drop-zone-breadcrumb {
        position: relative;
    }

    .drop-zone-breadcrumb.drag-over {
        background-color: rgba(0, 131, 143, 0.2);
        border: 2px dashed #00838f;
    }

    /* Grid Drop Zone */
    #items-grid.drag-over-grid {
        background-color: rgba(0, 131, 143, 0.05);
        border: 3px dashed #00838f;
        border-radius: 12px;
    }

    #items-grid.drag-over-grid::after {
        content: "Drop here to move to current folder";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #00838f;
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: bold;
        pointer-events: none;
        z-index: 10;
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .folder-card:hover {
        transform: translateY(-2px);
    }

    .folder-card.selected>div {
        border-color: #00838f !important;
        background-color: rgba(0, 131, 143, 0.05);
    }

    /* Monaco Editor Container */
    .monaco-container {
        width: 100%;
        height: 400px;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        overflow: hidden;
    }

    .monaco-container-large {
        height: 500px;
    }

    /* Output Console */
    .output-console {
        background: #1e1e1e;
        color: #d4d4d4;
        font-family: 'Consolas', 'Monaco', monospace;
        font-size: 13px;
        padding: 12px;
        border-radius: 0.5rem;
        max-height: 200px;
        overflow-y: auto;
    }

    .output-console .error {
        color: #f48771;
    }

    .output-console .success {
        color: #89d185;
    }

    /* Language Selector */
    .lang-option {
        transition: all 0.2s ease;
    }

    .lang-option:hover {
        transform: scale(1.02);
    }

    .lang-option.selected {
        border-color: #8b5cf6 !important;
        background-color: rgba(139, 92, 246, 0.1);
    }

    /* Markdown Preview Styles */
    #md-preview h1 {
        font-size: 2em;
        font-weight: bold;
        margin-bottom: 0.5em;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 0.3em;
    }

    #md-preview h2 {
        font-size: 1.5em;
        font-weight: bold;
        margin-top: 1em;
        margin-bottom: 0.5em;
    }

    #md-preview h3 {
        font-size: 1.25em;
        font-weight: bold;
        margin-top: 0.8em;
        margin-bottom: 0.4em;
    }

    #md-preview ul,
    #md-preview ol {
        margin-left: 1.5em;
        margin-bottom: 1em;
    }

    #md-preview li {
        margin-bottom: 0.25em;
    }

    #md-preview pre {
        background: #f3f4f6;
        padding: 1em;
        border-radius: 0.5em;
        overflow-x: auto;
        margin: 1em 0;
    }

    #md-preview code {
        background: #f3f4f6;
        padding: 0.2em 0.4em;
        border-radius: 0.25em;
        font-family: 'Courier New', Courier, monospace;
        font-size: 0.9em;
    }

    #md-preview pre code {
        background: transparent;
        padding: 0;
    }

    #md-preview p {
        margin-bottom: 1em;
        line-height: 1.6;
    }

    #md-preview a {
        color: #2563eb;
        text-decoration: underline;
    }

    #md-preview a:hover {
        color: #1d4ed8;
    }
    .file-manager-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1rem;
        width: 100%;
        max-width: 100%;
    }

    .file-manager-main {
        min-width: 0;
        width: 100%;
    }

    .file-manager-details-panel {
        width: 100%;
        min-width: 0;
    }

    .file-manager-hero {
        padding: 1rem;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 20px;
    }

    .file-manager-toolbar {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1rem;
    }

    .file-manager-breadcrumbs {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 0;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        white-space: nowrap;
        padding-bottom: 0.25rem;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .file-manager-breadcrumbs::-webkit-scrollbar {
        display: none;
    }

    .file-manager-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 0.75rem;
        width: 100%;
    }

    .file-manager-action {
        width: 100%;
        min-height: 44px;
        justify-content: center;
        line-height: 1.2;
        white-space: normal;
    }

    .file-manager-sort,
    .file-manager-sort-button {
        width: 100%;
        min-width: 0;
    }

    .file-manager-card-title {
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #items-grid {
        position: relative;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 0.875rem;
        min-width: 0;
    }

    #bulk-access-modal .grid.grid-cols-2 {
        grid-template-columns: minmax(0, 1fr);
    }

    .file-editor-modal {
        position: fixed;
        inset: 0;
        z-index: 120;
        isolation: isolate;
    }

    .file-editor-modal.hidden {
        display: none !important;
    }

    body.file-editor-open {
        overflow: hidden;
    }

    .file-editor-backdrop {
        position: absolute;
        inset: 0;
        z-index: 0;
        background: rgba(15, 23, 42, 0.78);
        backdrop-filter: blur(2px);
    }

    .file-editor-panel {
        position: absolute;
        inset: clamp(8px, 1.4vw, 18px);
        z-index: 1;
        display: flex;
        min-width: 0;
        min-height: 0;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        background: #1e1e1e;
        box-shadow: 0 24px 80px rgba(0, 0, 0, 0.42);
    }

    .file-editor-modal.is-fullscreen .file-editor-panel {
        inset: 0;
        border-radius: 0;
    }

    .file-editor-header {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 0.75rem;
        align-items: center;
        padding: 0.625rem 0.75rem;
        background: #252526;
        border-bottom: 1px solid #3c3c3c;
    }

    .file-editor-controls,
    .file-editor-actions {
        display: flex;
        min-width: 0;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }

    .file-editor-actions {
        justify-content: flex-end;
    }

    .file-editor-title {
        flex: 0 0 auto;
        min-height: 36px;
        margin: 0;
        white-space: nowrap;
    }

    #edit-file-name {
        display: block;
        min-width: 0;
        max-width: 260px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .file-editor-field,
    .file-editor-select {
        min-width: 0;
        height: 36px;
        border-radius: 8px;
    }

    .file-editor-field {
        flex: 1 1 180px;
        max-width: 260px;
    }

    .file-editor-select {
        flex: 0 1 150px;
    }

    .file-editor-font-size {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 0.5rem;
        min-height: 36px;
        padding: 0 0.25rem;
    }

    .file-editor-action-button,
    .file-editor-icon-button {
        min-height: 36px;
        border-radius: 8px;
    }

    .file-editor-icon-button {
        width: 36px;
        padding: 0;
    }

    .file-editor-body {
        display: flex;
        flex: 1 1 auto;
        min-height: 0;
        flex-direction: column;
        overflow: hidden;
    }

    .file-editor-canvas {
        position: relative;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #monaco-create-editor,
    #monaco-edit-editor {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .file-editor-fallback {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
        padding: 1rem;
        resize: none;
        border: 0;
        outline: none;
        background: #1e1e1e;
        color: #d4d4d4;
        direction: ltr;
        text-align: left;
        font-family: Consolas, Monaco, 'Courier New', monospace;
        font-size: 14px;
        line-height: 1.6;
        box-sizing: border-box;
    }

    .file-editor-output {
        flex: 0 0 min(200px, 32vh);
        min-height: 120px;
    }

    .file-editor-preview {
        position: absolute;
        top: 4.25rem;
        bottom: 1rem;
        z-index: 30;
        width: min(50%, 720px);
        overflow: hidden;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 24px 70px rgba(0, 0, 0, 0.35);
    }

    [dir="ltr"] .file-editor-preview {
        right: 1rem;
    }

    [dir="rtl"] .file-editor-preview {
        left: 1rem;
    }

    @media (min-width: 520px) {
        .file-manager-actions {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 720px) {
        .file-manager-layout {
            gap: 1.5rem;
        }

        .file-manager-hero {
            padding: 1.5rem;
        }

        .file-manager-actions {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        #items-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }
    }

    @media (min-width: 900px) {
        #bulk-access-modal .grid.grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1024px) {
        .file-manager-layout.file-manager-layout-ltr {
            grid-template-columns: minmax(0, 1fr) minmax(17rem, 20rem);
            grid-template-areas: "main details";
            align-items: start;
        }

        .file-manager-layout.file-manager-layout-rtl {
            grid-template-columns: minmax(17rem, 20rem) minmax(0, 1fr);
            grid-template-areas: "details main";
            align-items: start;
        }

        .file-manager-main {
            grid-area: main;
        }

        .file-manager-details-panel {
            grid-area: details;
        }

        .file-manager-hero {
            padding: 2rem;
        }

        .file-manager-toolbar {
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
        }

        .file-manager-breadcrumbs {
            padding-bottom: 0;
        }

        .file-manager-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            width: auto;
            max-width: 100%;
        }

        .file-manager-action,
        .file-manager-sort-button {
            width: auto;
        }
    }

    @media (max-width: 640px) {
        .file-editor-panel {
            inset: 0;
            border-radius: 0;
        }

        .file-editor-header {
            grid-template-columns: minmax(0, 1fr);
            max-height: 44vh;
            overflow-y: auto;
            padding: 0.5rem;
        }

        .file-editor-controls,
        .file-editor-actions {
            width: 100%;
            justify-content: stretch;
        }

        .file-editor-title,
        .file-editor-field,
        #edit-file-name {
            flex-basis: 100%;
            max-width: none;
        }

        .file-editor-select {
            flex: 1 1 calc(50% - 0.5rem);
        }

        .file-editor-font-size {
            flex: 1 1 100%;
            justify-content: space-between;
        }

        .file-editor-font-size input {
            flex: 1 1 auto;
            min-width: 120px;
        }

        .file-editor-action-button {
            flex: 1 1 auto;
        }

        .file-editor-preview {
            top: auto;
            right: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: min(48vh, 360px);
            border-radius: 12px 12px 0 0;
        }
    }

    @media (max-width: 420px) {
        #items-grid {
            grid-template-columns: repeat(auto-fill, minmax(118px, 1fr));
        }

        .file-editor-select {
            flex-basis: 100%;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="file-manager-layout <?php echo e(app()->getLocale() == 'ar' ? 'file-manager-layout-rtl' : 'file-manager-layout-ltr'); ?>">
    
    <div class="file-manager-main">
        
        <div class="file-manager-hero bg-gradient-to-r from-teal-50 via-purple-50 to-pink-50 mb-6">
            <h1 class="mb-6 text-2xl sm:text-3xl font-bold text-[#00838f]"><?php echo e(__('dashboard.file_manager')); ?></h1>

            
            <div class="file-manager-toolbar">
                
                <div class="file-manager-breadcrumbs text-[#00838f] font-semibold">
                    <a href="<?php echo e(route('dashboard.file-manager')); ?>"
                        class="hover:underline px-3 py-2 rounded-lg transition drop-zone-breadcrumb"
                        data-folder-id=""
                        ondragover="handleBreadcrumbDragOver(event)"
                        ondrop="handleBreadcrumbDrop(event)"
                        ondragleave="handleBreadcrumbDragLeave(event)">
                        <i class="fa-solid fa-home mr-1"></i>
                        <?php echo e(__('documents.all_folders')); ?>

                    </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $breadcrumbs ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($crumb['id']) && isset($crumb['name'])): ?>
                    <i class="fa-solid fa-chevron-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?> text-gray-400 text-xs mx-1"></i>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->last): ?>
                    <span class="px-3 py-2"><?php echo e($crumb['name']); ?></span>
                    <?php else: ?>
                    <a href="<?php echo e(route('dashboard.file-manager', ['folder' => $crumb['id']])); ?>"
                        class="hover:underline px-3 py-2 rounded-lg transition drop-zone-breadcrumb"
                        data-folder-id="<?php echo e($crumb['id']); ?>"
                        ondragover="handleBreadcrumbDragOver(event)"
                        ondrop="handleBreadcrumbDrop(event)"
                        ondragleave="handleBreadcrumbDragLeave(event)">
                        <?php echo e($crumb['name']); ?>

                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                
                <div class="file-manager-actions">
                    <button onclick="openBulkAccessModal()" class="file-manager-action px-4 lg:px-5 py-2.5 bg-white border-2 border-indigo-500 text-gray-900 rounded-xl hover:bg-indigo-50 transition font-semibold text-sm inline-flex items-center justify-center">
                        <i class="fa-solid fa-users <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.manage_access')); ?>

                    </button>
                    <button onclick="openCreateFileModal()" class="file-manager-action px-4 lg:px-5 py-2.5 bg-white border-2 border-purple-500 text-purple-500 rounded-xl hover:bg-purple-500 hover:text-white transition font-semibold text-sm inline-flex items-center justify-center">
                        <i class="fa-solid fa-file-circle-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.create_file')); ?>

                    </button>
                    <button onclick="openUploadModal()" class="file-manager-action px-4 lg:px-5 py-2.5 bg-white border-2 border-[#00838f] text-[#00838f] rounded-xl hover:bg-[#00838f] hover:text-white transition font-semibold text-sm inline-flex items-center justify-center">
                        <i class="fa-solid fa-upload <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.upload_file')); ?>

                    </button>
                    <button onclick="openCreateFolderModal()" class="file-manager-action px-4 lg:px-5 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm shadow-sm inline-flex items-center justify-center">
                        <i class="fa-solid fa-folder-plus <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('documents.create_folder')); ?>

                    </button>
                    <div class="file-manager-sort relative" id="sort-dropdown-container">
                        <button onclick="toggleSortDropdown(event)" class="file-manager-sort-button flex items-center justify-between gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 hover:border-gray-300 transition">
                            <span id="current-sort-text">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($sort ?? 'newest') == 'newest'): ?>
                                <?php echo e(__('documents.newest_first')); ?>

                                <?php elseif(($sort ?? 'newest') == 'oldest'): ?>
                                <?php echo e(__('documents.oldest_first')); ?>

                                <?php else: ?>
                                <?php echo e(__('documents.name_asc')); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>
                        <div id="sort-dropdown-menu" class="hidden absolute <?php echo e(app()->getLocale() == 'ar' ? 'left-0' : 'right-0'); ?> top-full mt-2 w-44 bg-white rounded-xl shadow-lg border z-20">
                            <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'newest'])); ?>"
                                class="block px-4 py-2 text-sm hover:bg-gray-50 rounded-t-xl <?php echo e(($sort ?? 'newest') == 'newest' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700'); ?>">
                                <i class="fa-solid fa-clock <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                                <?php echo e(__('documents.newest_first')); ?>

                            </a>
                            <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'oldest'])); ?>"
                                class="block px-4 py-2 text-sm hover:bg-gray-50 <?php echo e(($sort ?? 'newest') == 'oldest' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700'); ?>">
                                <i class="fa-solid fa-clock-rotate-left <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                                <?php echo e(__('documents.oldest_first')); ?>

                            </a>
                            <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'name'])); ?>"
                                class="block px-4 py-2 text-sm hover:bg-gray-50 rounded-b-xl <?php echo e(($sort ?? 'newest') == 'name' ? 'text-[#00838f] font-semibold bg-teal-50' : 'text-gray-700'); ?>">
                                <i class="fa-solid fa-arrow-down-a-z <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                                <?php echo e(__('documents.name_asc')); ?>

                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 min-h-[180px] sm:min-h-[260px] lg:min-h-[400px]"
            id="items-grid"
            oncontextmenu="showGridContextMenu(event)"
            ondragover="handleGridDragOver(event)"
            ondrop="handleGridDrop(event)"
            ondragleave="handleGridDragLeave(event)">
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <div class="folder-card cursor-pointer group relative"
                draggable="true"
                data-type="folder"
                data-id="<?php echo e($folder->id); ?>"
                data-name="<?php echo e($folder->name); ?>"
                onclick="selectItem('folder', <?php echo e($folder->id); ?>)"
                oncontextmenu="showFolderMenu(<?php echo e($folder->id); ?>, event)"
                ondblclick="loadFolder(<?php echo e($folder->id); ?>)"
                ondragstart="handleDragStart(event)"
                ondragend="handleDragEnd(event)"
                ondragover="handleDragOver(event)"
                ondrop="handleDrop(event)"
                ondragleave="handleDragLeave(event)"
                title="<?php echo e(__('documents.double_click_to_open')); ?>">
                <div class="bg-white rounded-2xl border-2 border-gray-100 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                    <div class="text-5xl mb-3" style="color: <?php echo e($folder->color ?? '#00838f'); ?>">
                        <i class="fa-solid fa-folder"></i>
                    </div>
                    <h4 class="file-manager-card-title text-sm font-bold text-gray-800 text-center w-full"><?php echo e($folder->name); ?></h4>
                </div>
                <div class="absolute top-3 <?php echo e(app()->getLocale() == 'ar' ? 'left-3' : 'right-3'); ?> opacity-0 group-hover:opacity-100 transition">
                    <button onclick="event.stopPropagation(); showFolderMenu(<?php echo e($folder->id); ?>, event)" class="w-7 h-7 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-ellipsis"></i>
                    </button>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <div class="folder-card cursor-pointer group relative"
                draggable="true"
                data-type="document"
                data-id="<?php echo e($document->id); ?>"
                data-name="<?php echo e($document->name); ?>"
                data-file-type="<?php echo e(strtolower($document->file_type ?? 'file')); ?>"
                onclick="selectItem('document', <?php echo e($document->id); ?>)"
                oncontextmenu="showDocumentMenu(<?php echo e($document->id); ?>, event)"
                ondragstart="handleDragStart(event)"
                ondragend="handleDragEnd(event)">
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-5 hover:shadow-md transition-all min-h-[140px] flex flex-col items-center justify-center">
                    <div class="mb-3">
                        <?php echo $__env->make('documents.partials.file-icon', ['type' => $document->file_type ?? 'file'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    <h4 class="file-manager-card-title text-xs font-semibold text-gray-700 text-center w-full" title="<?php echo e($document->name); ?>"><?php echo e($document->name); ?></h4>
                </div>
                <div class="absolute top-3 <?php echo e(app()->getLocale() == 'ar' ? 'left-3' : 'right-3'); ?> opacity-0 group-hover:opacity-100 transition">
                    <button onclick="event.stopPropagation(); showDocumentMenu(<?php echo e($document->id); ?>, event)" class="w-7 h-7 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-ellipsis"></i>
                    </button>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($folders->isEmpty() && $documents->isEmpty() && !($uncategorizedCount ?? 0)): ?>
            <div class="col-span-full text-center py-16">
                <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="fa-solid fa-folder-open text-4xl text-gray-300"></i>
                </div>
                <p class="text-gray-400 mb-4"><?php echo e(__('documents.empty_folder')); ?></p>
                <div class="flex items-center justify-center gap-3">
                    <button onclick="openCreateFolderModal()" class="px-4 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm">
                        <?php echo e(__('documents.create_folder')); ?>

                    </button>
                    <button onclick="openUploadModal()" class="px-4 py-2 border border-[#00838f] text-[#00838f] rounded-lg hover:bg-[#00838f] hover:text-white transition font-semibold text-sm">
                        <?php echo e(__('documents.upload_file')); ?>

                    </button>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    
    <div id="file-details-panel" class="file-manager-details-panel hidden shrink-0 lg:block">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 lg:sticky lg:top-6">
            
            <div id="sidebar-default">
                <h3 class="font-bold text-gray-800 mb-4"><?php echo e(__('documents.folder_details')); ?></h3>
                <div class="text-center py-8">
                    <i class="fa-solid fa-hand-pointer text-4xl text-gray-200 mb-4"></i>
                    <p class="text-gray-400 text-sm"><?php echo e(__('documents.select_item_hint')); ?></p>
                </div>
            </div>

            
            <div id="sidebar-folder" class="hidden">
                <h3 class="font-bold text-gray-800 mb-4"><?php echo e(__('documents.folder_details')); ?></h3>

                
                <div class="bg-gray-50 rounded-xl p-4 mb-5 flex flex-col items-center">
                    <div class="text-5xl mb-2" id="folder-icon-preview">
                        <i class="fa-solid fa-folder text-amber-400"></i>
                    </div>
                    <p class="font-bold text-gray-800 text-center" id="folder-name-preview"><?php echo e(__('documents.uncategorized_files')); ?></p>
                </div>

                
                <h4 class="font-semibold text-gray-700 mb-3"><?php echo e(__('documents.folder_overview')); ?></h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-layer-group w-4"></i>
                            <span><?php echo e(__('documents.total_files')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800" id="folder-total-files">9</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-hard-drive w-4"></i>
                            <span><?php echo e(__('documents.size')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800" id="folder-size">128 MB</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-file-lines w-4"></i>
                            <span><?php echo e(__('documents.file_types')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800 text-<?php echo e(app()->getLocale() == 'ar' ? 'left' : 'right'); ?>" id="folder-file-types">PDF, DOCX, PNG</span>
                    </div>
                </div>

                
                <div class="mt-5">
                    <h4 class="font-semibold text-gray-700 mb-2"><?php echo e(__('documents.description')); ?></h4>
                    <p class="text-sm text-gray-500 leading-relaxed" id="folder-description"><?php echo e(__('documents.uncategorized_description')); ?></p>
                </div>

                
                <div class="mt-5" id="folder-shared-with-section" style="display: none;">
                    <h4 class="font-semibold text-gray-700 mb-3"><?php echo e(__('documents.shared_with')); ?></h4>
                    <div class="flex flex-wrap gap-2" id="folder-shared-users">
                        
                    </div>
                </div>

                
                <div class="mt-5 space-y-2">
                    <button onclick="downloadSelectedFolder()" class="w-full px-4 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm">
                        <i class="fa-solid fa-download <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.download_folder')); ?>

                    </button>
                    <button onclick="deleteSelectedFolder()" id="folder-delete-btn" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-trash <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.delete')); ?>

                    </button>
                </div>
            </div>

            
            <div id="sidebar-document" class="hidden">
                <h3 class="font-bold text-gray-800 mb-4"><?php echo e(__('documents.file_details')); ?></h3>
                <div class="bg-gray-50 rounded-xl p-4 mb-5 flex flex-col items-center">
                    <div id="document-icon-preview" class="mb-2"></div>
                    <p class="font-bold text-gray-800 text-sm text-center" id="document-name-preview">File Name</p>
                </div>
                <h4 class="font-semibold text-gray-700 mb-3"><?php echo e(__('documents.file_overview')); ?></h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-user w-4"></i>
                            <span><?php echo e(__('documents.uploaded_by')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800" id="document-uploaded-by">-</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-calendar w-4"></i>
                            <span><?php echo e(__('documents.uploaded_on')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800" id="document-uploaded-at">-</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-hard-drive w-4"></i>
                            <span><?php echo e(__('documents.size')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800" id="document-size">-</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-gray-500">
                            <i class="fa-solid fa-file w-4"></i>
                            <span><?php echo e(__('documents.file_type')); ?></span>
                        </div>
                        <span class="font-semibold text-gray-800" id="document-type">-</span>
                    </div>
                </div>

                
                <div class="mt-5">
                    <h4 class="font-semibold text-gray-700 mb-2"><?php echo e(__('documents.description')); ?></h4>
                    <p class="text-sm text-gray-500 leading-relaxed" id="document-description">-</p>
                </div>

                
                <div class="mt-5" id="document-shared-with-section" style="display: none;">
                    <h4 class="font-semibold text-gray-700 mb-3"><?php echo e(__('documents.shared_with')); ?></h4>
                    <div class="flex flex-wrap gap-2" id="document-shared-users">
                        
                    </div>
                </div>

                <div class="mt-5 space-y-2">
                    <button onclick="previewSelectedDocument()" id="preview-btn" class="w-full px-4 py-2.5 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition font-semibold text-sm">
                        <i class="fa-solid fa-eye <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.preview')); ?>

                    </button>
                    <button onclick="editSelectedDocument()" id="edit-btn" class="hidden w-full px-4 py-2.5 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition font-semibold text-sm">
                        <i class="fa-solid fa-edit <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.edit')); ?>

                    </button>
                    <a href="#" id="document-preview-link" class="block w-full px-4 py-2.5 bg-[#00838f] text-white rounded-xl hover:bg-[#006064] transition font-semibold text-sm text-center">
                        <i class="fa-solid fa-download <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.download')); ?>

                    </a>
                    <button onclick="deleteSelectedDocument()" id="document-delete-btn" class="w-full px-4 py-2.5 bg-red-50 text-red-500 border border-red-200 rounded-xl hover:bg-red-500 hover:text-white transition font-semibold text-sm">
                        <i class="fa-solid fa-trash <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i><?php echo e(__('documents.delete')); ?>

                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="file-manager-context-menu"
    class="hidden fixed min-w-[220px] bg-white border border-gray-200 rounded-2xl shadow-2xl py-2 z-[120]"
    style="direction: <?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>;">
</div>


<div id="create-folder-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-start justify-center min-h-screen pt-20 px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeCreateFolderModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fa-solid fa-folder-plus text-[#00838f] <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <?php echo e(__('documents.create_folder')); ?>

            </h3>
            <form id="create-folder-form">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="parent_id" value="<?php echo e($currentFolder?->id); ?>">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('documents.folder_name')); ?> <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="<?php echo e(__('documents.folder_name_placeholder')); ?>" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('documents.description')); ?></label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="<?php echo e(__('documents.folder_description_placeholder')); ?>"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('documents.folder_color')); ?></label>
                    <div class="flex gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#00838f" class="hidden" checked>
                            <div class="w-8 h-8 rounded-full bg-[#00838f] ring-2 ring-offset-2 ring-[#00838f]"></div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#f59e0b" class="hidden">
                            <div class="w-8 h-8 rounded-full bg-[#f59e0b] hover:ring-2 ring-offset-2 ring-[#f59e0b]"></div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#10b981" class="hidden">
                            <div class="w-8 h-8 rounded-full bg-[#10b981] hover:ring-2 ring-offset-2 ring-[#10b981]"></div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#8b5cf6" class="hidden">
                            <div class="w-8 h-8 rounded-full bg-[#8b5cf6] hover:ring-2 ring-offset-2 ring-[#8b5cf6]"></div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="color" value="#ef4444" class="hidden">
                            <div class="w-8 h-8 rounded-full bg-[#ef4444] hover:ring-2 ring-offset-2 ring-[#ef4444]"></div>
                        </label>
                    </div>
                </div>
                <div class="flex gap-3 justify-end">
                    <button type="button" onclick="closeCreateFolderModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-semibold">
                        <?php echo e(__('documents.cancel')); ?>

                    </button>
                    <button type="submit" class="px-6 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold">
                        <?php echo e(__('documents.create')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div id="upload-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-start justify-center min-h-screen pt-20 px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeUploadModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fa-solid fa-cloud-arrow-up text-[#00838f] <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                <?php echo e(__('documents.upload_file')); ?>

            </h3>
            <form id="upload-form" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="folder_id" id="upload-folder-id" value="<?php echo e($currentFolder?->id); ?>">
                <div class="mb-4">
                    <div id="drop-zone" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-[#00838f] transition cursor-pointer">
                        <input type="file" id="file-input" name="file" class="hidden" multiple>
                        <i class="fa-solid fa-cloud-arrow-up text-5xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500 text-sm mb-1" id="file-name"><?php echo e(__('documents.drag_drop')); ?></p>
                        <p class="text-xs text-gray-400"><?php echo e(__('documents.max_size')); ?></p>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('documents.file_title')); ?></label>
                    <input type="text" name="title" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f]" placeholder="<?php echo e(__('documents.file_title_placeholder')); ?>">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('documents.description')); ?></label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-[#00838f] resize-none" placeholder="<?php echo e(__('documents.file_description_placeholder')); ?>"></textarea>
                </div>
                <div class="flex gap-3 justify-end">
                    <button type="button" onclick="closeUploadModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition font-semibold">
                        <?php echo e(__('documents.cancel')); ?>

                    </button>
                    <button type="submit" id="upload-btn" class="px-6 py-2 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold">
                        <?php echo e(__('documents.upload')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div id="access-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" onclick="closeAccessModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6">
            
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-900">Manage access</h3>
                <button onclick="closeAccessModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            
            <p class="text-sm text-gray-600 mb-6">The selected user is granted permission to modify this folder exclusively, including the ability to delete, rename, preview, and download all contained files.</p>

            
            <div class="mb-6">
                <div class="flex items-center gap-3">
                    
                    <button type="button" onclick="document.getElementById('user-search').focus()" class="flex-shrink-0 w-12 h-12 rounded-full border-2 border-dashed border-gray-300 hover:border-[#00838f] flex items-center justify-center text-gray-400 hover:text-[#00838f] transition">
                        <i class="fa-solid fa-plus text-xl"></i>
                    </button>

                    
                    <div class="flex-1 relative">
                        <input type="email"
                            id="user-search"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00838f] text-sm"
                            placeholder="EX: Eliza.Maguire@Cloudora.com">
                        <div id="user-search-results" class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg hidden max-h-48 overflow-y-auto"></div>
                    </div>
                </div>
            </div>

            
            <div class="mb-6" id="selected-users-container">
                <div class="flex flex-wrap gap-3" id="selected-users">
                    
                </div>
            </div>

            
            <div class="flex gap-3">
                <button type="button" onclick="closeAccessModal()" class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-semibold text-sm">
                    Cancel
                </button>
                <button type="button" onclick="saveAccess()" class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm">
                    Update
                </button>
            </div>
        </div>
    </div>
</div>


<div id="bulk-access-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" onclick="closeBulkAccessModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-6 max-h-[90vh] overflow-y-auto">
            
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-900"><?php echo e(__('documents.manage_access')); ?></h3>
                <button onclick="closeBulkAccessModal()" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            
            <p class="text-sm text-gray-600 mb-6"><?php echo e(__('documents.bulk_access_description')); ?></p>

            <div class="grid grid-cols-2 gap-6">
                
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3"><?php echo e(__('documents.select_items')); ?></h4>

                    
                    <div class="mb-4">
                        <input type="text"
                            id="item-search"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00838f] text-sm"
                            placeholder="<?php echo e(__('documents.search_files_folders')); ?>"
                            onkeyup="filterItems(this.value)">
                    </div>

                    
                    <div class="border border-gray-200 rounded-lg max-h-96 overflow-y-auto" id="bulk-items-list">
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <label class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0 item-row" data-name="<?php echo e(strtolower($folder->name)); ?>" data-type="folder">
                            <input type="checkbox"
                                class="w-4 h-4 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]"
                                value="<?php echo e($folder->id); ?>"
                                data-type="folder"
                                onchange="toggleItemSelection(this)">
                            <i class="fa-solid fa-folder text-2xl" style="color: <?php echo e($folder->color ?? '#00838f'); ?>"></i>
                            <span class="flex-1 text-sm font-medium text-gray-900"><?php echo e($folder->name); ?></span>
                        </label>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <label class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0 item-row" data-name="<?php echo e(strtolower($document->name)); ?>" data-type="document">
                            <input type="checkbox"
                                class="w-4 h-4 text-[#00838f] border-gray-300 rounded focus:ring-[#00838f]"
                                value="<?php echo e($document->id); ?>"
                                data-type="document"
                                onchange="toggleItemSelection(this)">
                            <div class="text-2xl">
                                <?php echo $__env->make('documents.partials.file-icon', ['type' => $document->file_type ?? 'file'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </div>
                            <span class="flex-1 text-sm font-medium text-gray-900 truncate"><?php echo e($document->name); ?></span>
                        </label>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    
                    <div class="mt-3 text-sm text-gray-600">
                        <span id="selected-items-count">0</span> <?php echo e(__('documents.items_selected')); ?>

                    </div>
                </div>

                
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3"><?php echo e(__('documents.add_users')); ?></h4>

                    
                    <div class="mb-4" id="bulk-user-picker">
                        <div class="flex items-center gap-3">
                            <button type="button"
                                onclick="toggleBulkUserPicker()"
                                class="flex-shrink-0 w-12 h-12 rounded-full border-2 border-dashed border-gray-300 hover:border-[#00838f] flex items-center justify-center text-gray-400 hover:text-[#00838f] transition"
                                title="<?php echo e(__('documents.add_users')); ?>">
                                <i class="fa-solid fa-plus text-xl"></i>
                            </button>

                            <div class="flex-1 relative">
                                <input type="text"
                                    id="bulk-user-search"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-[#00838f] text-sm"
                                    placeholder="EX: Eliza.Maguire@Cloudora.com"
                                    autocomplete="off">
                                <div id="bulk-user-search-results" class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg hidden max-h-48 overflow-y-auto"></div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="border border-gray-200 rounded-lg p-4 max-h-96 overflow-y-auto">
                        <div class="space-y-3" id="bulk-selected-users">
                            <p class="text-sm text-gray-400 text-center py-8"><?php echo e(__('documents.no_users_selected')); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeBulkAccessModal()" class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-semibold text-sm">
                    <?php echo e(__('documents.cancel')); ?>

                </button>
                <button type="button" onclick="saveBulkAccess()" class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-lg hover:bg-[#006064] transition font-semibold text-sm">
                    <?php echo e(__('documents.update')); ?>

                </button>
            </div>
        </div>
    </div>
</div>


<div id="delete-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeDeleteModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl max-w-sm w-full p-6 text-center">
            
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center">
                <i class="fa-solid fa-trash text-2xl text-red-500"></i>
            </div>

            
            <h3 class="text-xl font-bold text-gray-900 mb-2" id="delete-modal-title"><?php echo e(__('documents.confirm_delete')); ?></h3>
            <p class="text-sm text-gray-500 mb-6" id="delete-modal-message"><?php echo e(__('documents.delete_warning')); ?></p>

            
            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 px-6 py-3 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-100 transition font-semibold text-sm">
                    <?php echo e(__('documents.cancel')); ?>

                </button>
                <button type="button" onclick="confirmDelete()" class="flex-1 px-6 py-3 bg-red-500 text-white rounded-xl hover:bg-red-600 transition font-semibold text-sm">
                    <?php echo e(__('documents.delete')); ?>

                </button>
            </div>
        </div>
    </div>
</div>


<div id="create-file-modal" class="file-editor-modal hidden" role="dialog" aria-modal="true" aria-labelledby="create-file-modal-title">
    <div class="file-editor-backdrop" onclick="closeCreateFileModal()"></div>
    <div class="file-editor-panel" id="create-file-modal-content">
        
        <div class="file-editor-header">
            <div class="file-editor-controls">
                <h3 id="create-file-modal-title" class="file-editor-title text-white font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-code text-purple-400"></i>
                    <?php echo e(__('documents.create_file')); ?>

                </h3>
                
                <input type="text" name="name" id="file-name-input" form="create-file-form"
                    class="file-editor-field px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none focus:border-purple-500"
                    placeholder="<?php echo e(__('documents.file_name_placeholder')); ?>" required>
                
                <select id="language-select" name="type" form="create-file-form"
                    class="file-editor-select px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none focus:border-purple-500"
                    onchange="changeEditorLanguage(this.value)">
                    <optgroup label="Web">
                        <option value="html">HTML</option>
                        <option value="css">CSS</option>
                        <option value="javascript">JavaScript</option>
                        <option value="typescript">TypeScript</option>
                    </optgroup>
                    <optgroup label="Programming">
                        <option value="python">Python</option>
                        <option value="cpp">C++</option>
                        <option value="csharp">C#</option>
                        <option value="java">Java</option>
                        <option value="php">PHP</option>
                    </optgroup>
                    <optgroup label="Data">
                        <option value="json">JSON</option>
                        <option value="xml">XML</option>
                        <option value="sql">SQL</option>
                        <option value="yaml">YAML</option>
                    </optgroup>
                    <optgroup label="Other">
                        <option value="shell">Shell Script</option>
                        <option value="markdown">Markdown</option>
                        <option value="plaintext" selected>Plain Text</option>
                    </optgroup>
                </select>
                
                <select id="theme-select" class="file-editor-select px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none" onchange="changeEditorTheme(this.value)">
                    <option value="custom-dark" selected>Dark</option>
                    <option value="custom-light">Light</option>
                    <option value="hc-black">High Contrast</option>
                </select>
                
                <div class="file-editor-font-size">
                    <label class="text-white text-xs">Size:</label>
                    <input type="range" id="font-size-slider" min="12" max="28" value="18" step="2"
                        class="w-20" onchange="changeEditorFontSize(this.value)">
                    <span id="font-size-label" class="text-white text-xs w-8">18px</span>
                </div>
            </div>
            <div class="file-editor-actions">
                
                <button type="button" id="run-code-btn" onclick="runCode()" class="file-editor-action-button hidden px-4 py-1.5 bg-green-600 text-white hover:bg-green-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-play mr-1"></i> Run
                </button>
                
                <button type="button" id="preview-html-btn" onclick="toggleHTMLPreview()" class="file-editor-action-button hidden px-4 py-1.5 bg-blue-600 text-white hover:bg-blue-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-eye mr-1"></i> Preview
                </button>
                
                <button type="submit" form="create-file-form" class="file-editor-action-button px-4 py-1.5 bg-purple-600 text-white hover:bg-purple-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-save mr-1"></i> <?php echo e(__('documents.create')); ?>

                </button>
                
                <button type="button" onclick="toggleFullscreenModal()" class="file-editor-icon-button text-gray-400 hover:text-white hover:bg-[#3c3c3c] transition" title="Fullscreen">
                    <i class="fa-solid fa-expand" id="fullscreen-icon"></i>
                </button>
                
                <button type="button" onclick="closeCreateFileModal()" class="file-editor-icon-button text-gray-400 hover:text-white hover:bg-[#3c3c3c] transition" title="<?php echo e(__('documents.cancel')); ?>">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        </div>

        <form id="create-file-form" class="file-editor-body">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="folder_id" id="create-file-folder-id" value="<?php echo e($currentFolder?->id); ?>">

            
            <div class="file-editor-canvas">
                <div id="monaco-create-editor" dir="ltr"></div>
            </div>

            
            <div id="output-console-container" class="file-editor-output hidden border-t border-[#3c3c3c]">
                <div class="flex items-center justify-between px-4 py-2 bg-[#252526] text-white text-sm">
                    <span class="font-semibold">Output</span>
                    <button type="button" onclick="clearOutput()" class="text-gray-400 hover:text-white text-xs">
                        <i class="fa-solid fa-trash mr-1"></i> Clear
                    </button>
                </div>
                <div id="output-console" class="output-console" style="height: 150px;">
                    <span class="text-gray-500">// Output will appear here...</span>
                </div>
            </div>
        </form>

        
        <div id="html-preview-panel" class="file-editor-preview hidden">
            <div class="flex items-center justify-between px-4 py-2 bg-gray-100 border-b">
                <span class="text-sm font-semibold text-gray-700">Live Preview</span>
                <div class="flex gap-2">
                    <button type="button" onclick="refreshHTMLPreview()" class="text-purple-600 hover:text-purple-700" title="Refresh">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                    <button type="button" onclick="toggleHTMLPreview()" class="text-gray-500 hover:text-gray-700" title="Close">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
            <iframe id="html-preview-iframe" class="w-full bg-white" style="height: calc(100% - 40px);"></iframe>
        </div>
    </div>
</div>


<div id="preview-modal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-90"></div>
    <div class="fixed inset-4 bg-[#1e1e1e] rounded-xl shadow-2xl z-10 flex flex-col overflow-hidden" id="preview-modal-content">
        
        <div class="flex items-center justify-between px-4 py-2 bg-[#252526] border-b border-[#3c3c3c]">
            <div class="flex items-center gap-4">
                <h3 class="text-white font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-eye text-blue-400"></i>
                    <span id="preview-title"><?php echo e(__('documents.preview')); ?></span>
                </h3>
                
                <span id="preview-file-type" class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs rounded-md font-mono"></span>
            </div>
            <div class="flex items-center gap-2">
                
                <a href="#" id="preview-download-btn" class="px-4 py-1.5 bg-teal-600 text-white rounded hover:bg-teal-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-download mr-1"></i> Download
                </a>
                
                <button type="button" onclick="togglePreviewFullscreen()" class="text-gray-400 hover:text-white p-2 rounded hover:bg-[#3c3c3c] transition">
                    <i class="fa-solid fa-expand" id="preview-fullscreen-icon"></i>
                </button>
                
                <button type="button" onclick="closePreviewModal()" class="text-gray-400 hover:text-white p-2 rounded hover:bg-[#3c3c3c] transition">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        </div>

        
        <div class="flex items-center gap-1 px-4 py-2 bg-[#2d2d30] border-b border-[#3c3c3c]" id="preview-tabs">
            <button onclick="switchPreviewTab('rendered')" id="tab-rendered" class="preview-tab active px-4 py-2 text-sm font-semibold rounded-t transition">
                <i class="fa-solid fa-display mr-1"></i> Rendered
            </button>
            <button onclick="switchPreviewTab('code')" id="tab-code" class="preview-tab px-4 py-2 text-sm font-semibold rounded-t transition">
                <i class="fa-solid fa-code mr-1"></i> Source Code
            </button>
        </div>

        
        <div class="flex-1 relative overflow-hidden">
            
            <div id="preview-rendered" class="absolute inset-0 overflow-auto bg-white">
                <div id="preview-rendered-content" class="w-full h-full">
                    
                </div>
            </div>

            
            <div id="preview-code" class="absolute inset-0 hidden">
                <div id="monaco-preview-editor" dir="ltr" style="width: 100%; height: 100%;"></div>
            </div>
        </div>

        
        <div class="flex items-center justify-between px-4 py-2 bg-[#252526] border-t border-[#3c3c3c] text-xs text-gray-400">
            <div class="flex items-center gap-4">
                <span id="preview-file-size"></span>
                <span id="preview-file-date"></span>
            </div>
            <div id="preview-file-info"></div>
        </div>
    </div>
</div>

<style>
    .preview-tab {
        color: #858585;
        background: transparent;
    }

    .preview-tab:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.05);
    }

    .preview-tab.active {
        color: #ffffff;
        background: #1e1e1e;
        border-bottom: 2px solid #00cba9;
    }

    /* Prose styles for markdown */
    .prose {
        color: #1f2937;
        max-width: 65ch;
    }

    .prose h1 {
        font-size: 2em;
        font-weight: 800;
        margin-top: 0;
        margin-bottom: 0.8em;
        line-height: 1.2;
        color: #111827;
    }

    .prose h2 {
        font-size: 1.5em;
        font-weight: 700;
        margin-top: 2em;
        margin-bottom: 1em;
        line-height: 1.3;
        color: #111827;
    }

    .prose h3 {
        font-size: 1.25em;
        font-weight: 600;
        margin-top: 1.6em;
        margin-bottom: 0.6em;
        line-height: 1.4;
        color: #111827;
    }

    .prose p {
        margin-top: 1.25em;
        margin-bottom: 1.25em;
        line-height: 1.75;
    }

    .prose a {
        color: #2563eb;
        text-decoration: underline;
        font-weight: 500;
    }

    .prose a:hover {
        color: #1d4ed8;
    }

    .prose strong {
        color: #111827;
        font-weight: 600;
    }

    .prose code {
        color: #dc2626;
        font-weight: 600;
        font-size: 0.875em;
        background-color: #f3f4f6;
        padding: 0.2em 0.4em;
        border-radius: 0.25rem;
        font-family: 'Courier New', Courier, monospace;
    }

    .prose pre {
        color: #e5e7eb;
        background-color: #1f2937;
        overflow-x: auto;
        font-size: 0.875em;
        line-height: 1.7;
        margin-top: 1.7em;
        margin-bottom: 1.7em;
        border-radius: 0.375rem;
        padding: 1em;
    }

    .prose pre code {
        background-color: transparent;
        border-width: 0;
        border-radius: 0;
        padding: 0;
        font-weight: 400;
        color: inherit;
        font-size: inherit;
        font-family: inherit;
        line-height: inherit;
    }

    .prose ul {
        list-style-type: disc;
        margin-top: 1.25em;
        margin-bottom: 1.25em;
        padding-left: 1.625em;
    }

    .prose ol {
        list-style-type: decimal;
        margin-top: 1.25em;
        margin-bottom: 1.25em;
        padding-left: 1.625em;
    }

    .prose li {
        margin-top: 0.5em;
        margin-bottom: 0.5em;
    }

    .prose blockquote {
        font-weight: 500;
        font-style: italic;
        color: #111827;
        border-left-width: 0.25rem;
        border-left-color: #e5e7eb;
        quotes: "\201C" "\201D" "\2018" "\2019";
        margin-top: 1.6em;
        margin-bottom: 1.6em;
        padding-left: 1em;
    }

    .prose img {
        margin-top: 2em;
        margin-bottom: 2em;
    }

    .prose hr {
        border-color: #e5e7eb;
        border-top-width: 1px;
        margin-top: 3em;
        margin-bottom: 3em;
    }
</style>


<div id="edit-modal" class="file-editor-modal hidden" role="dialog" aria-modal="true" aria-labelledby="edit-modal-title">
    <div class="file-editor-backdrop" onclick="closeEditModal()"></div>
    <div class="file-editor-panel" id="edit-modal-content">
        
        <div class="file-editor-header">
            <div class="file-editor-controls">
                <h3 id="edit-modal-title" class="file-editor-title text-white font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-edit text-teal-400"></i>
                    <?php echo e(__('documents.edit')); ?>

                </h3>
                
                <span id="edit-file-name" class="text-gray-400 text-sm"></span>
                
                <select id="edit-language-select" class="file-editor-select px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none focus:border-teal-500" onchange="changeEditLanguage(this.value)">
                    <optgroup label="Web">
                        <option value="html">HTML</option>
                        <option value="css">CSS</option>
                        <option value="javascript">JavaScript</option>
                    </optgroup>
                    <optgroup label="Programming">
                        <option value="python">Python</option>
                        <option value="cpp">C++</option>
                        <option value="csharp">C#</option>
                        <option value="java">Java</option>
                        <option value="php">PHP</option>
                    </optgroup>
                    <optgroup label="Other">
                        <option value="markdown">Markdown</option>
                        <option value="plaintext">Plain Text</option>
                    </optgroup>
                </select>
                
                <select id="edit-theme-select" class="file-editor-select px-3 py-1.5 bg-[#3c3c3c] border border-[#555] text-white text-sm focus:outline-none" onchange="changeEditTheme(this.value)">
                    <option value="custom-dark" selected>Dark</option>
                    <option value="custom-light">Light</option>
                    <option value="hc-black">High Contrast</option>
                </select>
            </div>
            <div class="file-editor-actions">
                
                <button type="button" id="edit-run-btn" onclick="runEditCode()" class="file-editor-action-button hidden px-4 py-1.5 bg-green-600 text-white hover:bg-green-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-play mr-1"></i> Run
                </button>
                
                <button type="button" id="toggle-edit-preview-btn" onclick="toggleEditPreview()" class="file-editor-action-button hidden px-4 py-1.5 bg-blue-600 text-white hover:bg-blue-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-eye mr-1"></i> Preview
                </button>
                
                <button type="button" onclick="saveEditedDocument()" class="file-editor-action-button px-4 py-1.5 bg-teal-600 text-white hover:bg-teal-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-save mr-1"></i> <?php echo e(__('documents.save')); ?>

                </button>
                
                <button type="button" onclick="toggleEditFullscreen()" class="file-editor-icon-button text-gray-400 hover:text-white hover:bg-[#3c3c3c] transition" title="Fullscreen">
                    <i class="fa-solid fa-expand" id="edit-fullscreen-icon"></i>
                </button>
                
                <button type="button" onclick="closeEditModal()" class="file-editor-icon-button text-gray-400 hover:text-white hover:bg-[#3c3c3c] transition" title="<?php echo e(__('documents.cancel')); ?>">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        </div>

        
        <div class="file-editor-canvas">
            <div id="monaco-edit-editor" dir="ltr"></div>
        </div>

        
        <div id="edit-output-container" class="file-editor-output hidden border-t border-[#3c3c3c]">
            <div class="flex items-center justify-between px-4 py-2 bg-[#252526] text-white text-sm">
                <span class="font-semibold">Output</span>
                <button type="button" onclick="clearEditOutput()" class="text-gray-400 hover:text-white text-xs">
                    <i class="fa-solid fa-trash mr-1"></i> Clear
                </button>
            </div>
            <div id="edit-output-console" class="output-console" style="height: 150px;">
                <span class="text-gray-500">// Output will appear here...</span>
            </div>
        </div>

        
        <div id="edit-preview-panel" class="file-editor-preview hidden">
            <div class="bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 flex items-center justify-between">
                <span>Live Preview</span>
                <div class="flex gap-2">
                    <button type="button" onclick="refreshEditPreview()" class="text-teal-600 hover:text-teal-700">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                    <button type="button" onclick="toggleEditPreview()" class="text-gray-500 hover:text-gray-700">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
            <div id="edit-preview-content" class="h-full">
                <iframe id="edit-preview-iframe" class="w-full h-full bg-white border-0"></iframe>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs/loader.min.js"></script>
<script>
    // Pass data to JavaScript
    window.currentFolderId = <?php echo e($currentFolder?->id ?? 'null'); ?>;
    window.uncategorizedCount = <?php echo e($uncategorizedCount ?? 0); ?>;
    window.csrfToken = '<?php echo e(csrf_token()); ?>';
    window.routes = {
        documents: '<?php echo e(route("dashboard.file-manager")); ?>',
        fileManagerExecute: '<?php echo e(route("dashboard.file-manager.execute")); ?>',
        foldersStore: '<?php echo e(route("dashboard.folders.store")); ?>',
        documentsUpload: '<?php echo e(route("dashboard.file-manager.upload")); ?>',
        documentsCreate: '<?php echo e(route("dashboard.file-manager.create")); ?>'
    };
    window.translations = {
        drag_drop: '<?php echo e(__("documents.drag_drop")); ?>',
        uncategorized_files: '<?php echo e(__("documents.uncategorized_files")); ?>',
        uncategorized_description: '<?php echo e(__("documents.uncategorized_description")); ?>',
        confirm_delete_folder: '<?php echo e(__("documents.confirm_delete_folder")); ?>',
        folder_delete_warning: '<?php echo e(__("documents.folder_delete_warning")); ?>',
        confirm_delete_file: '<?php echo e(__("documents.confirm_delete_file")); ?>',
        file_delete_warning: '<?php echo e(__("documents.file_delete_warning")); ?>',
        folder_create_error: '<?php echo e(__("documents.folder_create_error")); ?>',
        upload: '<?php echo e(__("documents.upload")); ?>',
        save_success: '<?php echo e(__("documents.save_success")); ?>',
        error_saving: '<?php echo e(__("documents.file_save_error")); ?>',
        error_deleting: '<?php echo e(__("documents.file_delete_error")); ?>',
        error_moving: '<?php echo e(__("documents.file_move_error")); ?>',
        moving: '<?php echo e(__("documents.processing")); ?>',
        folder: '<?php echo e(__("documents.folder")); ?>',
        file: '<?php echo e(__("documents.file")); ?>',
        moved_to: '<?php echo e(__("documents.moved_to")); ?>',
        language_not_supported: '<?php echo e(__("documents.language_not_supported")); ?>',
        executing_code: '<?php echo e(__("documents.processing")); ?>',
        program_output: '<?php echo e(__("documents.content")); ?>',
        run_code: '<?php echo e(__("documents.preview")); ?>',
        no_output: '<?php echo e(__("documents.no_items")); ?>',
        preview_not_available: '<?php echo e(__("documents.preview_not_supported")); ?>',
        download_file: '<?php echo e(__("documents.download")); ?>',
        error_loading_preview: '<?php echo e(__("documents.preview_error")); ?>',
        no_users_found: '<?php echo e(__("documents.no_users_found")); ?>',
        no_users_selected: '<?php echo e(__("documents.no_users_selected")); ?>',
        loading: '<?php echo e(__("documents.loading")); ?>',
        select_items_first: '<?php echo e(__("documents.select_items_error")); ?>',
        select_users_first: '<?php echo e(__("documents.select_users_error")); ?>',
        context_open_folder: '<?php echo e(app()->getLocale() == 'ar' ? 'فتح المجلد' : 'Open Folder'); ?>',
        context_preview_file: '<?php echo e(app()->getLocale() == 'ar' ? 'معاينة الملف' : 'Preview File'); ?>',
        context_edit_file: '<?php echo e(__("documents.edit")); ?>',
        context_download_file: '<?php echo e(__("documents.download")); ?>',
        context_download_folder: '<?php echo e(__("documents.download_folder")); ?>',
        context_manage_access: '<?php echo e(__("documents.manage_access")); ?>',
        context_delete: '<?php echo e(__("documents.delete")); ?>',
        context_create_folder: '<?php echo e(__("documents.create_folder")); ?>',
        context_create_file: '<?php echo e(__("documents.create_file")); ?>',
        context_upload_file: '<?php echo e(__("documents.upload_file")); ?>',
        context_reload_page: '<?php echo e(app()->getLocale() == 'ar' ? 'تحديث الصفحة' : 'Reload Page'); ?>'
    };

    // Local code execution endpoint for the file manager IDE

    // Sort dropdown toggle
    function toggleSortDropdown(event) {
        // Only stop propagation, don't prevent default
        event.stopPropagation();
        const menu = document.getElementById('sort-dropdown-menu');
        menu?.classList.toggle('hidden');
    }

    // Close sort dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const container = document.getElementById('sort-dropdown-container');
        const menu = document.getElementById('sort-dropdown-menu');
        if (container && !container.contains(event.target)) {
            menu?.classList.add('hidden');
        }
    });
</script>
<script src="<?php echo e(asset('js/file-manager.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/file-manager/index.blade.php ENDPATH**/ ?>