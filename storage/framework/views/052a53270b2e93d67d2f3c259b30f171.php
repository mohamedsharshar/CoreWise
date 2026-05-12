<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showModal): ?>
    <div class="fixed inset-0 z-40 bg-gray-900/80" wire:click="closeModal()"></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="fixed z-50 overflow-hidden shadow-2xl transition-all flex flex-col
                <?php echo e($showModal ? 'opacity-100 scale-100' : 'opacity-0 scale-95 pointer-events-none'); ?>

                <?php echo e($isFullscreen ? 'inset-0' : 'inset-2 sm:inset-4'); ?> bg-[#1e1e1e] rounded-xl relative">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 px-4 py-2 bg-[#252526] border-b border-[#3c3c3c]">
            <div class="flex flex-wrap items-center gap-3 min-w-0">
                <h3 class="text-white font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-code text-purple-400"></i>
                    <?php echo e($mode === 'create' ? __('documents.file_editor_create_title') : __('documents.file_editor_edit_title')); ?>

                </h3>
                <input type="text" id="file-editor-name-input" wire:model.debounce.300ms="fileName"
                    class="px-3 py-1.5 bg-[#3c3c3c] border border-[#555] rounded text-white text-sm w-40 sm:w-48 focus:outline-none focus:border-purple-500"
                    placeholder="<?php echo e(__('documents.file_name_placeholder')); ?>">
                <select id="file-editor-language" wire:model.live="language"
                    class="px-3 py-1.5 bg-[#3c3c3c] border border-[#555] rounded text-white text-sm focus:outline-none focus:border-purple-500">
                    <optgroup label="<?php echo e(__('documents.file_editor_group_web')); ?>">
                        <option value="html">HTML</option>
                        <option value="css">CSS</option>
                        <option value="javascript">JavaScript</option>
                        <option value="typescript">TypeScript</option>
                    </optgroup>
                    <optgroup label="<?php echo e(__('documents.file_editor_group_programming')); ?>">
                        <option value="python">Python</option>
                        <option value="cpp">C++</option>
                        <option value="csharp">C#</option>
                        <option value="java">Java</option>
                        <option value="php">PHP</option>
                    </optgroup>
                    <optgroup label="<?php echo e(__('documents.file_editor_group_data')); ?>">
                        <option value="json">JSON</option>
                        <option value="xml">XML</option>
                        <option value="sql">SQL</option>
                        <option value="yaml">YAML</option>
                    </optgroup>
                    <optgroup label="<?php echo e(__('documents.file_editor_group_other')); ?>">
                        <option value="shell"><?php echo e(__('documents.file_editor_shell_script')); ?></option>
                        <option value="markdown">Markdown</option>
                        <option value="plaintext"><?php echo e(__('documents.plain_text')); ?></option>
                    </optgroup>
                </select>
                <select id="file-editor-theme" class="px-3 py-1.5 bg-[#3c3c3c] border border-[#555] rounded text-white text-sm focus:outline-none">
                    <option value="custom-dark" selected><?php echo e(__('documents.file_editor_theme_dark')); ?></option>
                    <option value="custom-light"><?php echo e(__('documents.file_editor_theme_light')); ?></option>
                    <option value="hc-black"><?php echo e(__('documents.file_editor_theme_high_contrast')); ?></option>
                </select>
                <div class="flex items-center gap-2">
                    <label class="text-white text-xs"><?php echo e(__('documents.file_editor_font_size')); ?>:</label>
                    <input type="range" id="file-editor-font-size" min="12" max="28" value="18" step="2" class="w-20">
                    <span id="file-editor-font-size-label" class="text-white text-xs w-8">18px</span>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 justify-end">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($language, ['python', 'javascript', 'php', 'java', 'csharp'])): ?>
                <button type="button" wire:click="executeCode" class="px-4 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-play mr-1"></i> <?php echo e(__('documents.file_editor_execute')); ?>

                </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($language === 'html'): ?>
                <button type="button" wire:click="togglePreview" onclick="refreshFileEditorPreview()" class="px-4 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-eye mr-1"></i> <?php echo e(__('documents.preview')); ?>

                </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <button type="button" wire:click="saveFile" class="px-4 py-1.5 bg-purple-600 text-white rounded hover:bg-purple-700 transition text-sm font-semibold">
                    <i class="fa-solid fa-save mr-1"></i> <?php echo e(__('documents.save')); ?>

                </button>
                <button type="button" wire:click="toggleFullscreen" class="text-gray-400 hover:text-white p-2 rounded hover:bg-[#3c3c3c] transition" title="<?php echo e(__('documents.file_editor_fullscreen')); ?>">
                    <i class="fa-solid <?php echo e($isFullscreen ? 'fa-compress' : 'fa-expand'); ?>"></i>
                </button>
                <button type="button" wire:click="closeModal" class="text-gray-400 hover:text-white p-2 rounded hover:bg-[#3c3c3c] transition" title="<?php echo e(__('documents.close')); ?>">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
        </div>

        <textarea id="file-editor-content" wire:model.defer="content" class="hidden"></textarea>

        <div class="flex-1 relative min-h-0">
            <div id="file-editor-monaco" class="absolute inset-0" wire:ignore></div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($executionMessage): ?>
        <div class="border-t border-[#3c3c3c]" style="height: 200px;">
            <div class="flex items-center justify-between px-4 py-2 bg-[#252526] text-white text-sm">
                <span class="font-semibold"><?php echo e(__('documents.file_editor_execute_output')); ?></span>
                <button type="button" onclick="clearFileEditorOutput()" class="text-gray-400 hover:text-white text-xs">
                    <i class="fa-solid fa-trash mr-1"></i> <?php echo e(__('documents.file_editor_clear_output')); ?>

                </button>
            </div>
            <div class="output-console" style="height: 150px;">
                <pre class="<?php echo e($executionType === 'error' ? 'error' : ($executionType === 'success' ? 'success' : '')); ?>"><?php echo e($executionMessage); ?></pre>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div id="file-editor-preview" class="<?php echo e($showPreview ? '' : 'hidden'); ?> absolute top-24 sm:top-14 <?php echo e(app()->getLocale() == 'ar' ? 'left-4' : 'right-4'); ?> bottom-4 w-full lg:w-1/2 bg-white rounded-lg shadow-2xl overflow-hidden z-30">
            <div class="flex items-center justify-between px-4 py-2 bg-gray-100 border-b">
                <span class="text-sm font-semibold text-gray-700"><?php echo e(__('documents.file_editor_live_preview')); ?></span>
                <div class="flex gap-2">
                    <button type="button" onclick="refreshFileEditorPreview()" class="text-purple-600 hover:text-purple-700" title="<?php echo e(__('documents.file_editor_refresh')); ?>">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                    <button type="button" wire:click="togglePreview" class="text-gray-500 hover:text-gray-700" title="<?php echo e(__('documents.close')); ?>">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
            <iframe id="file-editor-preview-iframe" class="w-full bg-white" style="height: calc(100% - 40px);"></iframe>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/livewire/file-editor.blade.php ENDPATH**/ ?>