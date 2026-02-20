<?php $__env->startSection('title', 'نظام تتبع المرشحين - ATS'); ?>
<?php $__env->startSection('page_title', 'نظام تتبع المرشحين (ATS)'); ?>

<?php $__env->startSection('content'); ?>
<div class="ats-kanban-wrapper">
    
    <div class="ats-kanban-header">
        <div class="flex items-center gap-3">
            <h2 class="text-2xl font-bold text-gray-800">نظام تتبع المرشحين (ATS)</h2>
            <span class="bg-teal-50 text-[#00838f] text-xs font-bold px-3 py-1 rounded-full border border-teal-100 flex items-center gap-1">
                <i class="fa-solid fa-wand-magic-sparkles"></i> تحليل الذكاء الاصطناعي مفعل
            </span>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="location.reload()" class="flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-xs font-bold hover:bg-gray-200 transition">
                <i class="fa-solid fa-refresh"></i> تحديث
            </button>
            <div class="h-8 w-px bg-gray-200 mx-2"></div>
            <button class="bg-[#00838f] hover:bg-[#006064] text-white px-5 py-2.5 rounded-lg font-bold shadow-md transition flex items-center gap-2 text-sm">
                <i class="fa-solid fa-plus"></i> إضافة مرشح
            </button>
        </div>
    </div>

    
    <div class="ats-filters-bar">
        <form method="GET" action="<?php echo e(route('dashboard.candidates')); ?>" class="flex items-center gap-4 flex-1">
            <div class="relative">
                <select name="job_id" onchange="this.form.submit()" class="pl-8 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm font-bold text-gray-600 focus:ring-[#00838f] focus:border-[#00838f] appearance-none cursor-pointer">
                    <option value="">جميع الوظائف</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($job->id); ?>" <?php echo e($selectedJobId == $job->id ? 'selected' : ''); ?>>
                            <?php echo e($job->title); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
                <i class="fa-solid fa-chevron-down absolute left-3 top-3 text-gray-400 text-xs pointer-events-none"></i>
            </div>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedJobId): ?>
                <a href="<?php echo e(route('dashboard.candidates')); ?>" class="text-xs text-gray-500 hover:text-[#00838f] flex items-center gap-1">
                    <i class="fa-solid fa-xmark"></i> إلغاء الفلتر
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </form>
        
        <div class="flex -space-x-2 space-x-reverse ml-4">
            <?php
            $hrUsers = \App\Models\User::where('company_id', auth()->user()->company_id)
            ->whereHas('roles', function($q) { $q->where('name', 'hr'); })
            ->take(2)
            ->get();
            ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $hrUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hrUser): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <img class="w-8 h-8 rounded-full border-2 border-white" src="<?php echo e($hrUser->avatar_url); ?>" alt="<?php echo e($hrUser->name); ?>" title="<?php echo e($hrUser->name); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <button class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 border-2 border-white text-xs">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>
        <div class="mr-auto flex gap-2">
            <button class="text-gray-400 hover:text-[#00838f] p-2">
                <i class="fa-solid fa-list"></i>
            </button>
            <button class="text-[#00838f] bg-teal-50 p-2 rounded-lg">
                <i class="fa-solid fa-border-all"></i>
            </button>
        </div>
    </div>

    
    <div class="ats-kanban-board">
        
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">متقدم جديد</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm" id="new-count"><?php echo e($candidates['new']->count()); ?></span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'new')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $candidates['new']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $candidate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="candidate-card" draggable="true" data-candidate-id="<?php echo e($candidate->id); ?>" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($candidate->ai_score): ?>
                    <div class="ai-score <?php echo e($candidate->ai_score >= 80 ? 'score-high' : 'score-med'); ?>">
                        <i class="fa-solid fa-wand-magic-sparkles text-xs"></i> <?php echo e($candidate->ai_score); ?>%
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="flex items-center gap-3 mb-3 <?php echo e($candidate->ai_score ? 'mt-4' : ''); ?>">
                        <img src="<?php echo e($candidate->avatar_url); ?>" class="w-10 h-10 rounded-full object-cover border border-gray-100" alt="<?php echo e($candidate->name); ?>">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm"><?php echo e($candidate->name); ?></h4>
                            <p class="text-xs text-gray-500"><?php echo e($candidate->position); ?></p>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($candidate->skills && is_array($candidate->skills)): ?>
                    <div class="flex gap-2 mb-3 flex-wrap">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_slice($candidate->skills, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <span class="px-2 py-1 bg-gray-50 text-gray-500 text-[10px] rounded border border-gray-100"><?php echo e($skill); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="flex justify-between items-center text-xs text-gray-400 border-t border-gray-50 pt-2">
                        <span class="num-font"><?php echo e($candidate->applied_at ? $candidate->applied_at->diffForHumans() : 'منذ يوم'); ?></span>
                        <div class="flex gap-2">
                            <button onclick="viewCandidate(<?php echo e($candidate->id); ?>)" class="hover:text-[#00838f]">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($candidate->resume_path): ?>
                            <a href="<?php echo e(route('hr.ats.resume', $candidate->id)); ?>" class="hover:text-[#00838f]">
                                <i class="fa-solid fa-file-pdf"></i>
                            </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="text-center py-8 text-gray-400 text-sm">
                    <i class="fa-solid fa-inbox text-2xl mb-2"></i>
                    <p>لا يوجد متقدمين جدد</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-purple-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">فرز ذكي (AI Screening)</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm"><?php echo e($candidates['reviewing']->count()); ?></span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'reviewing')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $candidates['reviewing']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $candidate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="candidate-card border-l-4 border-l-purple-500" draggable="true" data-candidate-id="<?php echo e($candidate->id); ?>" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($candidate->ai_score): ?>
                    <div class="ai-score <?php echo e($candidate->ai_score >= 80 ? 'score-high' : 'score-med'); ?>">
                        <i class="fa-solid fa-wand-magic-sparkles text-xs"></i> <?php echo e($candidate->ai_score); ?>%
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="flex items-center gap-3 mb-3 <?php echo e($candidate->ai_score ? 'mt-4' : ''); ?>">
                        <img src="<?php echo e($candidate->avatar_url); ?>" class="w-10 h-10 rounded-full object-cover border border-gray-100" alt="<?php echo e($candidate->name); ?>">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm"><?php echo e($candidate->name); ?></h4>
                            <p class="text-xs text-gray-500"><?php echo e($candidate->position); ?></p>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($candidate->ai_analysis && isset($candidate->ai_analysis['summary'])): ?>
                    <p class="text-xs text-green-600 bg-green-50 p-2 rounded mb-2 leading-relaxed">
                        <i class="fa-solid fa-check-circle"></i> <?php echo e(Str::limit($candidate->ai_analysis['summary'], 80)); ?>

                    </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="flex justify-between items-center text-xs text-gray-400 border-t border-gray-50 pt-2">
                        <span class="num-font"><?php echo e($candidate->reviewed_at ? $candidate->reviewed_at->diffForHumans() : '-'); ?></span>
                        <button onclick="viewAnalysis(<?php echo e($candidate->id); ?>)" class="text-purple-600 font-bold hover:underline">عرض التحليل</button>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="text-center py-8 text-gray-400 text-sm">
                    <i class="fa-solid fa-inbox text-2xl mb-2"></i>
                    <p>لا يوجد مرشحين قيد المراجعة</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-orange-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">مقابلة أولية</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm"><?php echo e($candidates['interview']->count()); ?></span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'interview')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $candidates['interview']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $candidate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="candidate-card" draggable="true" data-candidate-id="<?php echo e($candidate->id); ?>" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    <div class="flex items-center gap-3 mb-3">
                        <img src="<?php echo e($candidate->avatar_url); ?>" class="w-10 h-10 rounded-full object-cover border border-gray-100" alt="<?php echo e($candidate->name); ?>">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm"><?php echo e($candidate->name); ?></h4>
                            <p class="text-xs text-gray-500"><?php echo e($candidate->position); ?></p>
                        </div>
                    </div>
                    <div class="bg-orange-50 p-2 rounded border border-orange-100 mb-2">
                        <div class="flex items-center gap-2 text-xs font-bold text-orange-700 mb-1">
                            <i class="fa-regular fa-calendar"></i>
                            <span class="num-font"><?php echo e($candidate->reviewed_at ? $candidate->reviewed_at->format('d/m/Y H:i') : 'لم يتم الجدولة'); ?></span>
                        </div>
                        <p class="text-[10px] text-orange-600">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($candidate->reviewed_at): ?>
                            مقابلة مجدولة
                            <?php else: ?>
                            في انتظار جدولة المقابلة
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    </div>
                    <button onclick="scheduleInterview(<?php echo e($candidate->id); ?>, '<?php echo e(addslashes($candidate->name)); ?>')" class="w-full mt-2 bg-orange-100 border border-orange-200 text-orange-700 text-xs font-bold py-1.5 rounded hover:bg-orange-200">
                        <i class="fa-solid fa-calendar-plus"></i> جدولة مقابلة
                    </button>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="text-center py-8 text-gray-400 text-sm">
                    <i class="fa-solid fa-inbox text-2xl mb-2"></i>
                    <p>لا يوجد مقابلات مجدولة</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-teal-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">عرض عمل</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm"><?php echo e($candidates['shortlisted']->count()); ?></span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'shortlisted')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $candidates['shortlisted']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $candidate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="candidate-card border-l-4 border-l-teal-500" draggable="true" data-candidate-id="<?php echo e($candidate->id); ?>" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    <div class="flex items-center gap-3 mb-3">
                        <img src="<?php echo e($candidate->avatar_url); ?>" class="w-10 h-10 rounded-full object-cover border border-gray-100" alt="<?php echo e($candidate->name); ?>">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm"><?php echo e($candidate->name); ?></h4>
                            <p class="text-xs text-gray-500"><?php echo e($candidate->position); ?></p>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($candidate->ai_score): ?>
                    <div class="bg-teal-50 p-2 rounded border border-teal-100 mb-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-teal-700 font-bold">تقييم AI</span>
                            <span class="text-teal-900 font-bold num-font"><?php echo e($candidate->ai_score); ?>%</span>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="bg-white/30 rounded-lg border-2 border-dashed border-gray-200 flex items-center justify-center h-full">
                    <p class="text-xs text-gray-400 font-bold">اسحب هنا</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <div class="kanban-col">
            <div class="kanban-header">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    <h3 class="font-bold text-gray-700 text-sm">تم التعيين</h3>
                    <span class="bg-white px-2 py-0.5 rounded text-xs font-bold text-gray-500 shadow-sm"><?php echo e($candidates['hired']->count()); ?></span>
                </div>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
            </div>
            <div class="kanban-body" ondrop="handleDrop(event, 'hired')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $candidates['hired']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $candidate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="candidate-card border-green-200 bg-green-50/50" draggable="true" data-candidate-id="<?php echo e($candidate->id); ?>" ondragstart="handleDragStart(event)" ondragend="handleDragEnd(event)">
                    <div class="flex items-center gap-3 mb-2">
                        <img src="<?php echo e($candidate->avatar_url); ?>" class="w-10 h-10 rounded-full object-cover border-2 border-green-200" alt="<?php echo e($candidate->name); ?>">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm"><?php echo e($candidate->name); ?></h4>
                            <span class="text-[10px] bg-green-200 text-green-800 px-2 py-0.5 rounded-full font-bold">موظف جديد</span>
                        </div>
                    </div>
                    <button class="w-full mt-2 bg-white border border-green-200 text-green-700 text-xs font-bold py-1.5 rounded hover:bg-green-50">
                        بدء تهيئة الموظف (Onboarding)
                    </button>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="text-center py-8 text-gray-400 text-sm">
                    <i class="fa-solid fa-inbox text-2xl mb-2"></i>
                    <p>لا يوجد موظفين جدد</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div id="ivModal" class="interview-overlay" onclick="if(event.target===this)closeIV()">
    <div class="interview-popup">
        <div class="iv-header">
            <h3><i class="fa-solid fa-calendar-check"></i> جدولة مقابلة</h3>
            <button class="iv-close" onclick="closeIV()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="iv-body">
            <div id="ivCandidateInfo" class="iv-candidate-badge" style="display:none">
                <i class="fa-solid fa-user" style="color:#00838f"></i>
                <span id="ivCandidateName"></span>
            </div>

            <div class="cal-nav">
                <button class="cal-nav-btn" onclick="calNav(-1)"><i class="fa-solid fa-chevron-right"></i></button>
                <span class="cal-month-title" id="calTitle"></span>
                <button class="cal-nav-btn" onclick="calNav(1)"><i class="fa-solid fa-chevron-left"></i></button>
            </div>

            <div class="cal-weekdays">
                <div class="cal-wd">أحد</div>
                <div class="cal-wd">إثن</div>
                <div class="cal-wd">ثلا</div>
                <div class="cal-wd">أربع</div>
                <div class="cal-wd">خمي</div>
                <div class="cal-wd">جمع</div>
                <div class="cal-wd">سبت</div>
            </div>

            <div class="cal-grid" id="calGrid"></div>

            <div class="iv-time-section">
                <div class="iv-time-label"><i class="fa-regular fa-clock" style="color:#00838f"></i> اختر الوقت</div>
                <div class="iv-time-row">
                    <div class="period-toggle">
                        <button class="period-btn active" id="pAM" onclick="setP('AM')">ص</button>
                        <button class="period-btn" id="pPM" onclick="setP('PM')">م</button>
                    </div>
                    <div class="time-group">
                        <label>دقيقة</label>
                        <div class="time-spin">
                            <button class="spin-btn" onclick="chMin(1)"><i class="fa-solid fa-chevron-up"></i></button>
                            <div class="spin-val" id="minVal">00</div>
                            <button class="spin-btn" onclick="chMin(-1)"><i class="fa-solid fa-chevron-down"></i></button>
                        </div>
                    </div>
                    <span class="time-colon">:</span>
                    <div class="time-group">
                        <label>ساعة</label>
                        <div class="time-spin">
                            <button class="spin-btn" onclick="chHr(1)"><i class="fa-solid fa-chevron-up"></i></button>
                            <div class="spin-val" id="hrVal">09</div>
                            <button class="spin-btn" onclick="chHr(-1)"><i class="fa-solid fa-chevron-down"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="iv-summary" id="ivSummary" style="display:none">
                <i class="fa-solid fa-calendar-check"></i>
                <span id="ivSummaryText"></span>
            </div>
        </div>

        <div class="iv-footer">
            <button class="iv-btn iv-btn-cancel" onclick="closeIV()"><i class="fa-solid fa-xmark"></i> إلغاء</button>
            <button class="iv-btn iv-btn-ok" id="ivConfirmBtn" onclick="confirmIV()" disabled>
                <i class="fa-solid fa-check"></i> تأكيد الموعد
            </button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    :root {
        --color-primary: #00838f;
        --color-bg-light: #f3f6fc;
        --color-text: #1e293b;
    }

    body {
        font-family: 'Almarai', sans-serif;
        background-color: var(--color-bg-light);
        color: var(--color-text);
    }

    .num-font {
        font-family: 'Inter', sans-serif;
    }

    /* Kanban Layout */
    .ats-kanban-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        height: calc(100vh - 120px);
    }

    .ats-kanban-header {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
    }

    .ats-filters-bar {
        background: white;
        border-radius: 16px;
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
    }

    .ats-kanban-board {
        flex: 1;
        overflow-x: auto;
        overflow-y: hidden;
        display: flex;
        gap: 1.5rem;
        padding-bottom: 1rem;
    }

    .kanban-col {
        background: #f1f5f9;
        border-radius: 16px;
        padding: 16px;
        min-width: 280px;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .kanban-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
    }

    .kanban-body {
        flex: 1;
        overflow-y: auto;
        padding-right: 4px;
    }

    /* Candidate Card */
    .candidate-card {
        background: white;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
        border: 1px solid transparent;
        transition: all 0.2s;
        cursor: grab;
        position: relative;
        overflow: hidden;
    }

    .candidate-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.05);
        border-color: #cbd5e1;
    }

    .candidate-card:active {
        cursor: grabbing;
    }

    /* AI Score Badge */
    .ai-score {
        position: absolute;
        top: 12px;
        left: 12px;
        font-size: 0.7rem;
        font-weight: bold;
        font-family: 'Inter';
        padding: 2px 8px;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .score-high {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .score-med {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }

    /* ========== Interview Modal ========== */
    .interview-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .interview-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .interview-popup {
        background: white;
        border-radius: 20px;
        width: 420px;
        max-width: 95vw;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
        transform: translateY(20px) scale(0.95);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        overflow: hidden;
    }

    .interview-overlay.active .interview-popup {
        transform: translateY(0) scale(1);
    }

    .iv-header {
        background: linear-gradient(135deg, #00838f, #00acc1);
        padding: 20px 24px;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .iv-header h3 {
        font-size: 1rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .iv-close {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }

    .iv-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .iv-body {
        padding: 20px 24px;
    }

    .iv-candidate-badge {
        margin-bottom: 16px;
        padding: 10px 14px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        font-size: 0.8rem;
        font-weight: 700;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Calendar */
    .cal-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .cal-nav-btn {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: white;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .cal-nav-btn:hover {
        background: #f1f5f9;
        border-color: #00838f;
        color: #00838f;
    }

    .cal-month-title {
        font-weight: 800;
        color: #1e293b;
        font-size: 0.95rem;
    }

    .cal-weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 2px;
        margin-bottom: 6px;
    }

    .cal-wd {
        text-align: center;
        font-size: 0.65rem;
        font-weight: 700;
        color: #94a3b8;
        padding: 4px 0;
    }

    .cal-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 3px;
    }

    .cal-cell {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
        font-family: 'Inter', sans-serif;
        color: #475569;
        border: 2px solid transparent;
    }

    .cal-cell:hover:not(.cal-empty):not(.cal-past) {
        background: #e0f2f1;
        color: #00838f;
    }

    .cal-cell.cal-today {
        background: #e0f2f1;
        color: #00838f;
        font-weight: 800;
    }

    .cal-cell.cal-selected {
        background: #00838f !important;
        color: white !important;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .cal-cell.cal-past {
        color: #cbd5e1;
        cursor: not-allowed;
    }

    .cal-cell.cal-empty {
        cursor: default;
    }

    /* Time Picker */
    .iv-time-section {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
    }

    .iv-time-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #475569;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .iv-time-row {
        display: flex;
        align-items: center;
        gap: 10px;
        justify-content: center;
    }

    .time-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .time-group label {
        font-size: 0.6rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
    }

    .time-spin {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .spin-btn {
        width: 36px;
        height: 22px;
        border: none;
        background: #f1f5f9;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
        font-size: 0.65rem;
    }

    .spin-btn:first-child {
        border-radius: 8px 8px 0 0;
    }

    .spin-btn:last-child {
        border-radius: 0 0 8px 8px;
    }

    .spin-btn:hover {
        background: #00838f;
        color: white;
    }

    .spin-val {
        width: 36px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Inter', sans-serif;
        font-size: 1.3rem;
        font-weight: 800;
        color: #1e293b;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
    }

    .time-colon {
        font-size: 1.5rem;
        font-weight: 800;
        color: #94a3b8;
        margin-top: 22px;
    }

    .period-toggle {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-right: 8px;
        margin-top: 22px;
    }

    .period-btn {
        padding: 6px 12px;
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        background: white;
        color: #64748b;
        font-size: 0.7rem;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.15s;
    }

    .period-btn.active {
        background: #00838f;
        color: white;
        border-color: #00838f;
        box-shadow: 0 2px 8px rgba(0, 131, 143, 0.3);
    }

    /* Summary & Footer */
    .iv-summary {
        margin-top: 16px;
        padding: 12px 16px;
        background: linear-gradient(135deg, #e0f2f1, #f0fdf4);
        border-radius: 12px;
        border: 1px solid #b2dfdb;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #00695c;
    }

    .iv-summary i {
        font-size: 1.1rem;
    }

    .iv-footer {
        padding: 16px 24px 20px;
        display: flex;
        gap: 10px;
    }

    .iv-btn {
        flex: 1;
        padding: 12px;
        border-radius: 12px;
        border: none;
        font-weight: 800;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .iv-btn-cancel {
        background: #f1f5f9;
        color: #64748b;
    }

    .iv-btn-cancel:hover {
        background: #e2e8f0;
    }

    .iv-btn-ok {
        background: linear-gradient(135deg, #00838f, #00acc1);
        color: white;
        box-shadow: 0 4px 15px rgba(0, 131, 143, 0.3);
    }

    .iv-btn-ok:hover {
        box-shadow: 0 6px 20px rgba(0, 131, 143, 0.4);
        transform: translateY(-1px);
    }

    .iv-btn-ok:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }

    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let draggedElement = null;
    let draggedCandidateId = null;

    function handleDragStart(e) {
        draggedElement = e.target;
        draggedCandidateId = e.target.dataset.candidateId;
        e.target.style.opacity = '0.5';
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/html', e.target.innerHTML);
    }

    function handleDragEnd(e) {
        e.target.style.opacity = '1';
    }

    function handleDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        e.currentTarget.classList.add('bg-blue-50');
        return false;
    }

    function handleDragLeave(e) {
        e.currentTarget.classList.remove('bg-blue-50');
    }

    async function handleDrop(e, newStatus) {
        e.stopPropagation();
        e.preventDefault();
        e.currentTarget.classList.remove('bg-blue-50');
        if (!draggedCandidateId) return false;
        try {
            const res = await fetch(`/dashboard/hr/ats/${draggedCandidateId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    status: newStatus
                })
            });
            const data = await res.json();
            if (data.success) location.reload();
            else alert('حدث خطأ في تحديث الحالة');
        } catch (err) {
            console.error(err);
            alert('حدث خطأ في تحديث الحالة');
        }
        return false;
    }

    // ===== Interview Calendar =====
    let ivId = null,
        calDate = new Date(),
        selDate = null,
        selHr = 9,
        selMin = 0,
        selPer = 'AM';
    const arMonths = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    const arDays = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];

    function scheduleInterview(candidateId, candidateName) {
        ivId = candidateId;
        calDate = new Date();
        selDate = null;
        selHr = 9;
        selMin = 0;
        selPer = 'AM';
        if (candidateName) {
            document.getElementById('ivCandidateInfo').style.display = 'flex';
            document.getElementById('ivCandidateName').textContent = candidateName;
        } else {
            document.getElementById('ivCandidateInfo').style.display = 'none';
        }
        updTime();
        renderCal();
        updSummary();
        document.getElementById('ivModal').classList.add('active');
    }

    function closeIV() {
        document.getElementById('ivModal').classList.remove('active');
        ivId = null;
    }

    function renderCal() {
        const y = calDate.getFullYear(),
            m = calDate.getMonth();
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        document.getElementById('calTitle').textContent = `${arMonths[m]} ${y}`;
        const first = new Date(y, m, 1).getDay(),
            days = new Date(y, m + 1, 0).getDate();
        let h = '';
        for (let i = 0; i < first; i++) h += '<div class="cal-cell cal-empty"></div>';
        for (let d = 1; d <= days; d++) {
            const dt = new Date(y, m, d);
            const past = dt < today,
                isToday = dt.getTime() === today.getTime();
            const isSel = selDate && dt.getTime() === selDate.getTime();
            let c = 'cal-cell';
            if (past) c += ' cal-past';
            if (isToday) c += ' cal-today';
            if (isSel) c += ' cal-selected';
            h += past ? `<div class="${c}">${d}</div>` : `<div class="${c}" onclick="pickDay(${y},${m},${d})">${d}</div>`;
        }
        document.getElementById('calGrid').innerHTML = h;
    }

    function pickDay(y, m, d) {
        selDate = new Date(y, m, d);
        renderCal();
        updSummary();
    }

    function calNav(delta) {
        calDate.setMonth(calDate.getMonth() + delta);
        renderCal();
    }

    function chHr(d) {
        selHr += d;
        if (selHr > 12) selHr = 1;
        if (selHr < 1) selHr = 12;
        updTime();
        updSummary();
    }

    function chMin(d) {
        selMin += d * 15;
        if (selMin >= 60) selMin = 0;
        if (selMin < 0) selMin = 45;
        updTime();
        updSummary();
    }

    function setP(p) {
        selPer = p;
        document.getElementById('pAM').classList.toggle('active', p === 'AM');
        document.getElementById('pPM').classList.toggle('active', p === 'PM');
        updSummary();
    }

    function updTime() {
        document.getElementById('hrVal').textContent = String(selHr).padStart(2, '0');
        document.getElementById('minVal').textContent = String(selMin).padStart(2, '0');
        document.getElementById('pAM').classList.toggle('active', selPer === 'AM');
        document.getElementById('pPM').classList.toggle('active', selPer === 'PM');
    }

    function updSummary() {
        const s = document.getElementById('ivSummary'),
            btn = document.getElementById('ivConfirmBtn');
        if (!selDate) {
            s.style.display = 'none';
            btn.disabled = true;
            return;
        }
        const dn = arDays[selDate.getDay()],
            d = selDate.getDate(),
            mo = arMonths[selDate.getMonth()],
            y = selDate.getFullYear();
        const per = selPer === 'AM' ? 'صباحاً' : 'مساءً';
        const t = `${String(selHr).padStart(2,'0')}:${String(selMin).padStart(2,'0')}`;
        document.getElementById('ivSummaryText').textContent = `${dn} ${d} ${mo} ${y} - الساعة ${t} ${per}`;
        s.style.display = 'flex';
        btn.disabled = false;
    }

    async function confirmIV() {
        if (!selDate || !ivId) return;
        let h24 = selHr;
        if (selPer === 'PM' && selHr !== 12) h24 += 12;
        if (selPer === 'AM' && selHr === 12) h24 = 0;
        const dt = `${selDate.getFullYear()}-${String(selDate.getMonth()+1).padStart(2,'0')}-${String(selDate.getDate()).padStart(2,'0')} ${String(h24).padStart(2,'0')}:${String(selMin).padStart(2,'0')}`;
        const btn = document.getElementById('ivConfirmBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري الحفظ...';
        try {
            const res = await fetch(`/dashboard/hr/ats/${ivId}/schedule-interview`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    interview_datetime: dt
                })
            });
            const data = await res.json();
            if (data.success) {
                closeIV();
                if (window.toast) window.toast.success('تم جدولة المقابلة بنجاح!');
                else alert('تم جدولة المقابلة بنجاح!');
                setTimeout(() => location.reload(), 1000);
            } else {
                alert(data.message || 'حدث خطأ');
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-check"></i> تأكيد الموعد';
            }
        } catch (err) {
            console.error(err);
            alert('حدث خطأ في جدولة المقابلة');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> تأكيد الموعد';
        }
    }

    function viewCandidate(id) {
        window.location.href = `/dashboard/hr/ats/${id}`;
    }

    function viewAnalysis(id) {
        window.location.href = `/dashboard/hr/ats/${id}`;
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/candidates/index.blade.php ENDPATH**/ ?>