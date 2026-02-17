

<?php $__env->startSection('title', __('tasks.add_new_task')); ?>
<?php $__env->startSection('page_title', __('tasks.add_new_task')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .category-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }
    .category-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -5px rgba(0, 131, 143, 0.2);
    }
    input[type="radio"]:checked + .category-card {
        border-color: #00838f !important;
        background-color: rgba(0, 131, 143, 0.1) !important;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.2);
        transform: scale(1.02);
    }
    input[type="radio"]:checked + .category-card::before {
        content: '';
        position: absolute;
        top: -3px;
        left: -3px;
        right: -3px;
        bottom: -3px;
        border: 2px solid #00838f;
        border-radius: 0.5rem;
        pointer-events: none;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto py-4">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800"><?php echo e(__('tasks.add_new_task')); ?></h2>
            <a href="<?php echo e(route('dashboard.jobs')); ?>" class="text-gray-500 hover:text-gray-700 transition">
                <i class="fa-solid fa-times text-2xl"></i>
            </a>
        </div>
        
        <form action="<?php echo e(route('tasks.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            
            <!-- Title -->
            <div class="mb-5">
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-heading text-[#00838f] ml-1"></i>
                    <?php echo e(__('tasks.task_title')); ?>

                </label>
                <input type="text" id="title" name="title" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition"
                       placeholder="<?php echo e(__('tasks.enter_task_title')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 block"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            
            <!-- Description -->
            <div class="mb-5">
                <label for="description" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-align-left text-[#00838f] ml-1"></i>
                    <?php echo e(__('tasks.description')); ?>

                </label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition"
                          placeholder="<?php echo e(__('tasks.enter_detailed_description')); ?>"></textarea>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 block"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                <!-- Assigned To -->
                <div>
                    <label for="assigned_to" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-user text-[#00838f] ml-1"></i>
                        <?php echo e(__('tasks.assigned_to')); ?>

                    </label>
                    <select id="assigned_to" name="assigned_to" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
                        <option value=""><?php echo e(__('tasks.choose_employee')); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Models\User::where('company_id', auth()->user()->company_id)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['assigned_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-sm mt-1 block"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                
                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-flag text-[#00838f] ml-1"></i>
                        <?php echo e(__('tasks.priority')); ?>

                    </label>
                    <select id="priority" name="priority" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
                        <option value="low">🟢 <?php echo e(__('tasks.low')); ?></option>
                        <option value="medium" selected>🟡 <?php echo e(__('tasks.medium')); ?></option>
                        <option value="high">🟠 <?php echo e(__('tasks.high')); ?></option>
                        <option value="urgent">🔴 <?php echo e(__('tasks.urgent')); ?></option>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-sm mt-1 block"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                
                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-calendar text-[#00838f] ml-1"></i>
                        <?php echo e(__('tasks.due_date')); ?>

                    </label>
                    <input type="date" id="due_date" name="due_date" required
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-sm mt-1 block"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            
            <!-- Category -->
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-3">
                    <i class="fa-solid fa-tag text-[#00838f] ml-1"></i>
                    <?php echo e(__('tasks.category')); ?>

                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="backend" class="peer sr-only" checked>
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-server text-2xl text-purple-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Backend</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="frontend" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-layer-group text-2xl text-blue-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Frontend</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="bug" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-bug text-2xl text-red-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Bug</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="feature" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-star text-2xl text-yellow-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Feature</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="design" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-palette text-2xl text-pink-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Design</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="testing" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-flask text-2xl text-green-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Testing</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="documentation" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-book text-2xl text-indigo-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Documentation</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="security" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-shield text-2xl text-orange-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Security</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="database" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-database text-2xl text-teal-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Database</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="api" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-plug text-2xl text-cyan-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">API</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="deployment" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-rocket text-2xl text-red-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700">Deployment</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="category" value="other" class="peer sr-only">
                        <div class="category-card p-4 border-2 border-gray-200 rounded-lg text-center peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/10">
                            <i class="fa-solid fa-ellipsis text-2xl text-gray-500 mb-2 transition-transform group-hover:scale-110"></i>
                            <p class="text-xs font-bold text-gray-700"><?php echo e(__('tasks.other')); ?></p>
                        </div>
                    </label>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-1 block"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            
            <!-- Subtasks Section -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-bold text-gray-700">
                        <i class="fa-solid fa-list-check text-[#00838f] ml-1"></i>
                        <?php echo e(__('tasks.subtasks')); ?> <span class="text-xs text-gray-500 font-normal">(<?php echo e(__('tasks.optional')); ?>)</span>
                    </label>
                    <button type="button" id="addSubtaskBtn" class="bg-[#00838f] hover:bg-[#006064] text-white px-3 py-2 rounded-lg text-xs font-bold transition">
                        <i class="fa-solid fa-plus ml-1"></i>
                        <?php echo e(__('tasks.add_subtask')); ?>

                    </button>
                </div>
                
                <div id="subtasksContainer" class="space-y-2">
                    <!-- Subtasks will be added here dynamically -->
                </div>
            </div>
            
            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="bg-[#00838f] hover:bg-[#006064] text-white font-bold py-3 px-12 rounded-lg transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 w-full sm:w-auto">
                    <i class="fa-solid fa-plus ml-2"></i>
                    <?php echo e(__('tasks.add_task')); ?>

                </button>
                <a href="<?php echo e(route('dashboard.jobs')); ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-12 rounded-lg transition hover:shadow-md text-center w-full sm:w-auto">
                    <i class="fa-solid fa-times ml-2"></i>
                    <?php echo e(__('tasks.cancel')); ?>

                </a>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
let subtaskCount = 0;
const subtaskPlaceholder = "<?php echo e(__('tasks.subtask_title')); ?>";

document.getElementById('addSubtaskBtn').addEventListener('click', function() {
    subtaskCount++;
    const container = document.getElementById('subtasksContainer');
    
    const subtaskDiv = document.createElement('div');
    subtaskDiv.className = 'subtask-item flex items-center gap-3 p-4 bg-gray-50 rounded-lg border border-gray-200 transition hover:shadow-md';
    subtaskDiv.setAttribute('data-subtask', subtaskCount);
    
    subtaskDiv.innerHTML = `
        <div class="flex-shrink-0">
            <i class="fa-solid fa-grip-vertical text-gray-400 cursor-move"></i>
        </div>
        <div class="flex-1">
            <input type="text" 
                   name="subtasks[]" 
                   placeholder="${subtaskPlaceholder}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition">
        </div>
        <button type="button" 
                class="remove-subtask flex-shrink-0 text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition"
                onclick="removeSubtask(${subtaskCount})">
            <i class="fa-solid fa-trash text-lg"></i>
        </button>
    `;
    
    container.appendChild(subtaskDiv);
});

function removeSubtask(id) {
    const subtask = document.querySelector('[data-subtask="' + id + '"]');
    if (subtask) {
        subtask.style.opacity = '0';
        subtask.style.transform = 'translateX(20px)';
        setTimeout(function() { subtask.remove(); }, 300);
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/jobs/create.blade.php ENDPATH**/ ?>