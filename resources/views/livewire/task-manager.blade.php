<div>
    {{-- Flash Messages --}}
    @if (session()->has('success'))
        <div class="mb-4 bg-green-50 border-2 border-green-200 text-green-800 px-6 py-4 rounded-xl flex items-center gap-3">
            <i class="fa-solid fa-check-circle text-2xl"></i>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Stats Overview --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold mb-1">{{ __('tasks.pending_tasks') }}</p>
                <h3 class="text-2xl font-black text-gray-800 num-font">{{ $stats['todo'] + $stats['in_progress'] }}</h3>
            </div>
            <div class="w-10 h-10 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center">
                <i class="fa-regular fa-clock"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold mb-1">{{ __('tasks.in_progress') }}</p>
                <h3 class="text-2xl font-black text-gray-800 num-font">{{ $stats['in_progress'] }}</h3>
            </div>
            <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-spinner fa-spin-pulse"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold mb-1">{{ __('tasks.completed_tasks') }}</p>
                <h3 class="text-2xl font-black text-gray-800 num-font">{{ $stats['done'] }}</h3>
            </div>
            <div class="w-10 h-10 bg-green-50 text-green-500 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-check-double"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-bold mb-1">{{ __('tasks.overdue_tasks') }}</p>
                <h3 class="text-2xl font-black text-gray-800 num-font">{{ $stats['overdue'] }}</h3>
            </div>
            <div class="w-10 h-10 bg-red-50 text-red-500 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    {{-- Tasks List & Filters --}}
    <div class="flex flex-col lg:flex-row gap-8 items-start">
        {{-- Main Tasks List --}}
        <div class="flex-1 w-full space-y-4">
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-bold text-gray-700">قائمة المهام</h3>
                <div class="flex gap-2">
                    <select wire:model.live="filterStatus" class="bg-white border border-gray-200 text-gray-600 text-xs rounded-lg px-3 py-1.5 focus:outline-none shadow-sm">
                        <option value="all">الكل</option>
                        <option value="todo">{{ __('tasks.todo') }}</option>
                        <option value="in_progress">{{ __('tasks.in_progress') }}</option>
                        <option value="done">{{ __('tasks.done') }}</option>
                    </select>
                </div>
            </div>

            {{-- Task Cards --}}
            @php
                $allTasks = collect()
                    ->merge($todoTasks)
                    ->merge($inProgressTasks)
                    ->merge($reviewTasks)
                    ->merge($doneTasks);
            @endphp

            @forelse($allTasks as $task)
                @php
                    $borderClass = $task->priority === 'urgent' ? 'border-l-high' :
                                   ($task->priority === 'high' ? 'border-l-medium' : 'border-l-low');

                    $iconBg = $task->category === 'bug' ? 'bg-red-50 text-red-500' :
                              ($task->category === 'frontend' ? 'bg-blue-50 text-blue-500' : 'bg-purple-50 text-purple-500');

                    $icon = $task->category === 'bug' ? 'fa-bug' :
                            ($task->category === 'frontend' ? 'fa-layer-group' : 'fa-code');
                @endphp

                <div class="task-card {{ $borderClass }} bg-white rounded-xl p-5 shadow-sm relative group">
                    <div class="flex justify-between items-start">
                        <div class="flex gap-4 flex-1">
                            {{-- Icon --}}
                            <div class="w-12 h-12 rounded-lg {{ $iconBg }} flex items-center justify-center shrink-0">
                                <i class="fa-solid {{ $icon }} text-xl"></i>
                            </div>

                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="font-bold text-gray-800 text-lg">{{ $task->title }}</h4>
                                    <span class="bg-red-100 text-red-600 text-[10px] px-2 py-0.5 rounded font-bold">
                                        {{ __('tasks.' . $task->priority) }}
                                    </span>
                                </div>

                                <p class="text-sm text-gray-500 mb-3 leading-relaxed">
                                    {{ Str::limit($task->description, 100) }}
                                </p>

                                {{-- Progress --}}
                                @if($task->status === 'in_progress' && $task->progress > 0)
                                    <div class="w-full max-w-xs bg-gray-100 rounded-full h-2 mb-2">
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $task->progress }}%"></div>
                                    </div>
                                    <p class="text-[10px] text-gray-400 mb-2">
                                        تم إنجاز {{ $task->total_time_human }} من أصل {{ $task->estimated_hours }}h
                                    </p>
                                @endif

                                <div class="flex items-center gap-4 text-xs text-gray-400">
                                    @if($task->due_date)
                                        <span class="flex items-center gap-1">
                                            <i class="fa-regular fa-calendar"></i>
                                            الموعد: <span class="text-gray-600 font-bold">{{ $task->due_date->format('M d, Y') }}</span>
                                        </span>
                                    @endif
                                    <span class="flex items-center gap-1">
                                        <i class="fa-solid fa-user-tag"></i>
                                        بواسطة: <span class="text-gray-600 font-bold">{{ $task->assignedBy->name }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="text-left flex flex-col items-end gap-2">
                            @if($task->timer_running)
                                <span class="inline-block bg-blue-100 text-blue-600 text-xs font-bold px-3 py-1 rounded-full animate-pulse">
                                    جاري العمل...
                                </span>
                                <button wire:click="openTask({{ $task->id }})" class="text-red-500 text-xs font-bold hover:bg-red-50 px-2 py-1 rounded border border-red-200 bg-white">
                                    <i class="fa-solid fa-pause"></i> إيقاف المؤقت
                                </button>
                            @else
                                <span class="inline-block bg-gray-100 text-gray-500 text-xs font-bold px-3 py-1 rounded-full">
                                    {{ __('tasks.' . $task->status) }}
                                </span>
                                <button wire:click="openTask({{ $task->id }})" class="text-[#00838f] text-xs font-bold hover:bg-teal-50 px-2 py-1 rounded">
                                    عرض التفاصيل
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Estimation Required --}}
                    @if(!$task->estimated_hours && $task->status === 'todo')
                        <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between gap-4 bg-red-50/30 -mx-5 -mb-5 p-4 rounded-b-xl">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-triangle-exclamation text-orange-500"></i>
                                <span class="text-sm font-bold text-gray-700">مطلوب تقدير الوقت للبدء</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="number" wire:model="estimatedHours" placeholder="0"
                                       class="w-20 px-2 py-1.5 border border-gray-300 rounded-lg text-sm">
                                <button wire:click="startTaskWithEstimation({{ $task->id }})"
                                        class="bg-[#00838f] hover:bg-[#006064] text-white px-4 py-1.5 rounded-lg text-sm font-bold">
                                    تأكيد وبدء
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-16 bg-white rounded-2xl">
                    <i class="fa-solid fa-inbox text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">لا توجد مهام</p>
                </div>
            @endforelse
        </div>

        {{-- Right Panel --}}
        <div class="w-full lg:w-80 space-y-6">
            {{-- Timer Widget --}}
            @php
                $activeTask = $allTasks->firstWhere('timer_running', true);
                $todayTotal = $allTasks->sum('total_time_seconds');
                $hours = floor($todayTotal / 3600);
                $minutes = floor(($todayTotal % 3600) / 60);
            @endphp

            <div class="bg-gradient-to-br from-[#1e293b] to-[#0f172a] rounded-2xl p-6 text-white shadow-lg">
                <h3 class="font-bold text-sm mb-4 text-gray-300">الوقت المسجل اليوم</h3>

                <div class="flex justify-center items-end gap-1 mb-4">
                    <span class="text-4xl font-black num-font">{{ str_pad($hours, 2, '0', STR_PAD_LEFT) }}:{{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="text-sm text-gray-400 mb-1">hrs</span>
                </div>

                @if($activeTask)
                    <button wire:click="pauseTimer" class="w-full py-2 bg-red-500 hover:bg-red-600 rounded-lg font-bold text-sm">
                        <i class="fa-solid fa-stop"></i> إيقاف العمل
                    </button>
                    <p class="text-center text-[10px] text-gray-500 mt-3">تعمل على: {{ Str::limit($activeTask->title, 30) }}</p>
                @else
                    <button class="w-full py-2 bg-gray-600 rounded-lg font-bold text-sm opacity-50 cursor-not-allowed">
                        لا يوجد مؤقت نشط
                    </button>
                @endif
            </div>

            {{-- Upcoming Deadlines --}}
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
                <h3 class="font-bold text-gray-700 mb-4">مواعيد التسليم القادمة</h3>

                @php
                    $upcoming = $allTasks->whereNotIn('status', ['done'])->where('due_date', '!=', null)->sortBy('due_date')->take(3);
                @endphp

                <div class="space-y-3">
                    @forelse($upcoming as $task)
                        @php
                            $daysRemaining = (int) now()->diffInDays($task->due_date, false);
                        @endphp
                        <div class="flex items-center gap-3">
                            <div class="bg-red-50 text-red-500 w-10 h-10 rounded-lg flex flex-col items-center justify-center">
                                <span class="text-[10px] font-bold">{{ $task->due_date->format('M') }}</span>
                                <span class="text-sm font-black">{{ $task->due_date->format('d') }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ Str::limit($task->title, 25) }}</p>
                                <p class="text-xs text-red-500 font-bold">
                                    @if($task->isOverdue())
                                        متأخر!
                                    @elseif($daysRemaining == 0)
                                        اليوم
                                    @elseif($daysRemaining == 1)
                                        غداً
                                    @else
                                        باقي {{ $daysRemaining }} يوم
                                    @endif
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-400 text-sm">لا توجد مواعيد قادمة</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Task Modal --}}
    @if($showTaskModal && $selectedTask)
        <div class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" wire:click.self="closeTaskModal">
            <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="bg-gradient-to-r from-[#00838f] to-[#006064] text-white p-6 rounded-t-3xl">
                    <div class="flex justify-between items-start">
                        <h3 class="text-2xl font-bold">{{ $selectedTask->title }}</h3>
                        <button wire:click="closeTaskModal" class="text-white">
                            <i class="fa-solid fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    {{-- Time Estimation Section --}}
                    <div class="bg-gradient-to-br from-slate-50 to-gray-100 rounded-2xl p-6">
                        <div class="flex flex-col items-center">
                            <label class="block text-sm font-semibold text-gray-700 mb-4 text-center">
                                الوقت المقدر للمهمة
                            </label>

                            {{-- Simple Time Input --}}
                            <div class="flex items-center gap-4 mb-4">
                                {{-- Hours --}}
                                <div class="flex flex-col items-center">
                                    <button wire:click="incrementHours"
                                            class="w-10 h-10 bg-[#00838f] text-white rounded-full hover:bg-[#006064] transition shadow-lg text-xl font-bold"
                                            @if($timerRunning) disabled style="opacity:0.5" @endif>
                                        +
                                    </button>
                                    <div class="my-2 text-center">
                                        <span class="text-4xl font-black text-[#00838f]">{{ floor($taskEstimatedHours ?? 0) }}</span>
                                        <span class="text-sm text-gray-500 block">ساعة</span>
                                    </div>
                                    <button wire:click="decrementHours"
                                            class="w-10 h-10 bg-white border-2 border-gray-300 text-gray-600 rounded-full hover:bg-gray-100 transition shadow text-xl font-bold"
                                            @if($timerRunning) disabled style="opacity:0.5" @endif>
                                        −
                                    </button>
                                </div>

                                <span class="text-3xl font-bold text-gray-400">:</span>

                                {{-- Minutes --}}
                                <div class="flex flex-col items-center">
                                    <button wire:click="incrementMinutes"
                                            class="w-10 h-10 bg-[#00838f] text-white rounded-full hover:bg-[#006064] transition shadow-lg text-xl font-bold"
                                            @if($timerRunning) disabled style="opacity:0.5" @endif>
                                        +
                                    </button>
                                    <div class="my-2 text-center">
                                        <span class="text-4xl font-black text-[#00838f]">{{ str_pad(floor((($taskEstimatedHours ?? 0) - floor($taskEstimatedHours ?? 0)) * 60), 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="text-sm text-gray-500 block">دقيقة</span>
                                    </div>
                                    <button wire:click="decrementMinutes"
                                            class="w-10 h-10 bg-white border-2 border-gray-300 text-gray-600 rounded-full hover:bg-gray-100 transition shadow text-xl font-bold"
                                            @if($timerRunning) disabled style="opacity:0.5" @endif>
                                        −
                                    </button>
                                </div>
                            </div>

                            {{-- Timer Running Display --}}
                            @if($timerRunning)
                                <div class="w-full bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
                                    <div class="flex items-center justify-center gap-2 mb-2">
                                        <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                                        <span class="text-green-700 font-bold">المؤقت يعمل</span>
                                    </div>
                                    <p class="text-center text-sm text-gray-600">
                                        الوقت المستغرق: <span class="font-bold text-gray-800">{{ $selectedTask->total_time_human }}</span>
                                    </p>
                                </div>
                            @else
                                <p class="text-xs text-gray-500 text-center mb-4">
                                    <i class="fa-solid fa-info-circle text-blue-500"></i>
                                    حدد الوقت المتوقع لإنجاز المهمة
                                </p>
                            @endif

                            {{-- Timer Controls --}}
                            <div class="flex gap-3 w-full max-w-xs">
                                @if($timerRunning)
                                    <button wire:click="pauseTimer" class="flex-1 bg-red-500 text-white py-3 rounded-xl font-semibold hover:bg-red-600 transition shadow-lg">
                                        <i class="fa-solid fa-pause"></i> إيقاف المؤقت
                                    </button>
                                @else
                                    <button wire:click="startTimer" class="flex-1 bg-green-500 text-white py-3 rounded-xl font-semibold hover:bg-green-600 transition shadow-lg"
                                            @if(!$taskEstimatedHours || $taskEstimatedHours <= 0) disabled style="opacity: 0.5; cursor: not-allowed;" @endif>
                                        <i class="fa-solid fa-play"></i> بدء المؤقت
                                    </button>
                                @endif
                            </div>

                            @if(!$timerRunning && (!$taskEstimatedHours || $taskEstimatedHours <= 0))
                                <p class="text-xs text-orange-600 text-center mt-2">
                                    <i class="fa-solid fa-exclamation-triangle"></i>
                                    حدد الوقت المتوقع أولاً قبل بدء المؤقت
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <h4 class="font-bold mb-2">الوصف</h4>
                        <p class="text-gray-600">{{ $selectedTask->description }}</p>
                    </div>

                    {{-- Subtasks Section --}}
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-bold text-gray-700">
                                <i class="fa-solid fa-list-check text-[#00838f]"></i>
                                المهام الفرعية
                            </h4>
                            <span class="text-xs bg-[#00838f] text-white px-2 py-1 rounded-full">
                                {{ count(array_filter($subtasks, fn($s) => $s['is_completed'])) }}/{{ count($subtasks) }}
                            </span>
                        </div>

                        {{-- Progress Bar --}}
                        @if(count($subtasks) > 0)
                            <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                                <div class="bg-[#00838f] h-2 rounded-full transition-all duration-300"
                                     style="width: {{ $taskProgress }}%"></div>
                            </div>
                        @endif

                        {{-- Subtask List --}}
                        <div class="space-y-2 mb-4 max-h-48 overflow-y-auto">
                            @forelse($subtasks as $subtask)
                                <div class="flex items-center gap-3 bg-white p-3 rounded-lg border border-gray-200 group">
                                    <button wire:click="toggleSubtask({{ $subtask['id'] }})"
                                            class="w-5 h-5 rounded border-2 flex items-center justify-center transition
                                                   {{ $subtask['is_completed'] ? 'bg-green-500 border-green-500 text-white' : 'border-gray-300 hover:border-[#00838f]' }}">
                                        @if($subtask['is_completed'])
                                            <i class="fa-solid fa-check text-xs"></i>
                                        @endif
                                    </button>
                                    <span class="flex-1 text-sm {{ $subtask['is_completed'] ? 'line-through text-gray-400' : 'text-gray-700' }}">
                                        {{ $subtask['title'] }}
                                    </span>
                                    <button wire:click="deleteSubtask({{ $subtask['id'] }})"
                                            class="text-red-400 hover:text-red-600 opacity-0 group-hover:opacity-100 transition">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </div>
                            @empty
                                <p class="text-center text-gray-400 text-sm py-4">
                                    <i class="fa-solid fa-clipboard-list text-2xl mb-2 block"></i>
                                    لا توجد مهام فرعية
                                </p>
                            @endforelse
                        </div>

                        {{-- Add Subtask --}}
                        <div class="flex gap-2">
                            <input type="text"
                                   wire:model="newSubtaskTitle"
                                   wire:keydown.enter="addSubtask"
                                   placeholder="أضف مهمة فرعية جديدة..."
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:border-[#00838f] focus:ring focus:ring-teal-200">
                            <button wire:click="addSubtask"
                                    class="bg-[#00838f] text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-[#006064] transition">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Update Status - REQUIRED --}}
                    <div class="bg-gray-50 rounded-xl p-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            حالة المهمة <span class="text-red-500">*</span>
                        </label>
                        <select wire:model="taskStatus" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg mb-3 focus:border-[#00838f] focus:ring focus:ring-teal-200" required>
                            <option value="">-- اختر حالة المهمة --</option>
                            <option value="todo">قيد الانتظار</option>
                            <option value="in_progress">جاري العمل</option>
                            <option value="review">قيد المراجعة</option>
                            <option value="done">مكتملة</option>
                        </select>

                        @if(!$taskStatus)
                            <p class="text-xs text-red-500 mb-3">
                                <i class="fa-solid fa-exclamation-circle"></i>
                                يرجى اختيار حالة المهمة
                            </p>
                        @endif

                        {{-- Progress is now auto-calculated from subtasks --}}
                        <div class="flex items-center justify-between text-sm text-gray-600 mb-3">
                            <span>نسبة الإنجاز:</span>
                            <span class="font-bold text-[#00838f]">{{ $taskProgress }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                            <div class="bg-[#00838f] h-2 rounded-full transition-all duration-300"
                                 style="width: {{ $taskProgress }}%"></div>
                        </div>
                        <p class="text-xs text-gray-400 mb-3">
                            <i class="fa-solid fa-info-circle"></i>
                            نسبة التقدم تُحسب تلقائياً من المهام الفرعية المكتملة
                        </p>

                        <button wire:click="updateTaskStatus"
                                class="w-full bg-[#00838f] text-white py-2 rounded-lg font-bold transition"
                                @if(!$taskStatus) disabled style="opacity: 0.5; cursor: not-allowed;" @else style="hover:bg-[#006064]" @endif>
                            <i class="fa-solid fa-save"></i> تحديث الحالة
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
