

<?php $__env->startSection('title', 'تعديل المهمة'); ?>
<?php $__env->startSection('page_title', 'تعديل المهمة'); ?>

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
            <h2 class="text-2xl font-bold text-gray-800">تعديل المهمة</h2>
            <a href="<?php echo e(route('dashboard.jobs')); ?>" class="text-gray-500 hover:text-gray-700 transition">
                <i class="fa-solid fa-times text-2xl"></i>
            </a>
        </div>
        
        <form action="<?php echo e(route('tasks.update', $task->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <!-- Title -->
            <div class="mb-5">
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fa-solid fa-heading text-[#00838f] ml-1"></i>
                    عنوان المهمة
                </label>
                <input type="text" id="title" name="title" value="<?php echo e(old('title', $task->title)); ?>" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition"
                       placeholder="أدخل عنوان المهمة">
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
                    الوصف
                </label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent transition"
                          placeholder="أدخل وصف تفصيلي للمهمة"><?php echo e(old('description', $task->description)); ?></textarea>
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
                        تعيين إلى
                    </label>
                    <select id="assigned_to" name="assigned_to" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Models\User::where('company_id', auth()->user()->company_id)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($user->id); ?>" <?php echo e($task->assigned_to == $user->id ? 'selected' : ''); ?>><?php echo e($user->name); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['assigned_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                
                <!-- Priority -->
                <div>
                    <label for="priority" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-flag text-[#00838f] ml-1"></i>
                        الأولوية
                    </label>
                    <select id="priority" name="priority" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                        <option value="low" <?php echo e($task->priority == 'low' ? 'selected' : ''); ?>>🟢 منخفضة</option>
                        <option value="medium" <?php echo e($task->priority == 'medium' ? 'selected' : ''); ?>>🟡 متوسطة</option>
                        <option value="high" <?php echo e($task->priority == 'high' ? 'selected' : ''); ?>>🟠 عالية</option>
                        <option value="urgent" <?php echo e($task->priority == 'urgent' ? 'selected' : ''); ?>>🔴 عاجلة</option>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                
                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-calendar text-[#00838f] ml-1"></i>
                        تاريخ الاستحقاق
                    </label>
                    <input type="date" id="due_date" name="due_date" value="<?php echo e(old('due_date', $task->due_date?->format('Y-m-d'))); ?>" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            
            <!-- Category -->
            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-700 mb-3">
                    <i class="fa-solid fa-tag text-[#00838f] ml-1"></i>
                    الفئة
                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="backend" class="peer sr-only" <?php echo e($task->category == 'backend' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-server text-2xl text-purple-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Backend</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="frontend" class="peer sr-only" <?php echo e($task->category == 'frontend' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-layer-group text-2xl text-blue-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Frontend</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="bug" class="peer sr-only" <?php echo e($task->category == 'bug' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-bug text-2xl text-red-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Bug</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="feature" class="peer sr-only" <?php echo e($task->category == 'feature' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-star text-2xl text-yellow-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Feature</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="design" class="peer sr-only" <?php echo e($task->category == 'design' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-palette text-2xl text-pink-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Design</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="testing" class="peer sr-only" <?php echo e($task->category == 'testing' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-flask text-2xl text-green-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Testing</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="documentation" class="peer sr-only" <?php echo e($task->category == 'documentation' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-book text-2xl text-indigo-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Documentation</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="security" class="peer sr-only" <?php echo e($task->category == 'security' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-shield text-2xl text-orange-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Security</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="database" class="peer sr-only" <?php echo e($task->category == 'database' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-database text-2xl text-teal-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Database</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="api" class="peer sr-only" <?php echo e($task->category == 'api' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-plug text-2xl text-cyan-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">API</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="deployment" class="peer sr-only" <?php echo e($task->category == 'deployment' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-rocket text-2xl text-red-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">Deployment</p>
                        </div>
                    </label>
                    
                    <label class="relative cursor-pointer">
                        <input type="radio" name="category" value="other" class="peer sr-only" <?php echo e($task->category == 'other' ? 'checked' : ''); ?>>
                        <div class="p-4 border-2 border-gray-200 rounded-lg text-center transition peer-checked:border-[#00838f] peer-checked:bg-[#00838f]/5 hover:border-[#00838f]/50">
                            <i class="fa-solid fa-ellipsis text-2xl text-gray-500 mb-2"></i>
                            <p class="text-sm font-bold text-gray-700">أخرى</p>
                        </div>
                    </label>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            
            <!-- Status -->
            <div class="mb-6">
                <label for="status" class="block text-sm font-bold text-gray-700 mb-2">الحالة</label>
                <select id="status" name="status"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00838f] focus:border-transparent">
                    <option value="todo" <?php echo e($task->status == 'todo' ? 'selected' : ''); ?>>قيد الانتظار</option>
                    <option value="in_progress" <?php echo e($task->status == 'in_progress' ? 'selected' : ''); ?>>قيد التنفيذ</option>
                    <option value="review" <?php echo e($task->status == 'review' ? 'selected' : ''); ?>>قيد المراجعة</option>
                    <option value="done" <?php echo e($task->status == 'done' ? 'selected' : ''); ?>>مكتملة</option>
                </select>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            
            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="bg-[#00838f] hover:bg-[#006064] text-white font-bold py-3 px-12 rounded-lg transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 w-full sm:w-auto">
                    <i class="fa-solid fa-save ml-2"></i>
                    حفظ التعديلات
                </button>
                <a href="<?php echo e(route('dashboard.jobs')); ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-12 rounded-lg transition hover:shadow-md text-center w-full sm:w-auto">
                    <i class="fa-solid fa-times ml-2"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/jobs/edit.blade.php ENDPATH**/ ?>