<div>
    {{-- Flash Messages --}}
    @if (session()->has('success'))
    <div class="mb-4 bg-green-50 border-2 border-green-200 text-green-800 px-6 py-4 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-check-circle text-2xl"></i>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
    @endif
    @if (session()->has('error'))
    <div class="mb-4 bg-red-50 border-2 border-red-200 text-red-800 px-6 py-4 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-exclamation-circle text-2xl"></i>
        <span class="font-semibold">{{ session('error') }}</span>
    </div>
    @endif
    @if (session()->has('info'))
    <div class="mb-4 bg-blue-50 border-2 border-blue-200 text-blue-800 px-6 py-4 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-info text-2xl"></i>
        <span class="font-semibold">{{ session('info') }}</span>
    </div>
    @endif

    {{-- Stats Overview --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
        <div class="t-stat pending fade-in fade-in-1">
            <div>
                <p class="text-sm text-gray-500 font-semibold mb-2">{{ __('tasks.pending_tasks') }}</p>
                <p class="t-num text-orange-500 num-font">{{ $stats['todo'] + $stats['in_progress'] }}</p>
                <p class="text-xs text-gray-400 mt-2">مهمة بانتظار التنفيذ</p>
            </div>
            <div class="t-icon bg-gradient-to-br from-orange-400 to-orange-500 text-white">
                <i class="fa-regular fa-clock"></i>
            </div>
        </div>

        <div class="t-stat progress fade-in fade-in-2">
            <div>
                <p class="text-sm text-gray-500 font-semibold mb-2">{{ __('tasks.in_progress') }}</p>
                <p class="t-num text-blue-500 num-font">{{ $stats['in_progress'] }}</p>
                <p class="text-xs text-gray-400 mt-2">مهمة قيد التنفيذ</p>
            </div>
            <div class="t-icon bg-gradient-to-br from-blue-400 to-indigo-500 text-white">
                <i class="fa-solid fa-spinner"></i>
            </div>
        </div>

        <div class="t-stat done fade-in fade-in-3">
            <div>
                <p class="text-sm text-gray-500 font-semibold mb-2">{{ __('tasks.completed_tasks') }}</p>
                <p class="t-num text-emerald-500 num-font">{{ $stats['done'] }}</p>
                <p class="text-xs text-gray-400 mt-2">مهمة مكتملة</p>
            </div>
            <div class="t-icon bg-gradient-to-br from-emerald-400 to-emerald-500 text-white">
                <i class="fa-solid fa-check-double"></i>
            </div>
        </div>

        <div class="t-stat overdue fade-in fade-in-4">
            <div>
                <p class="text-sm text-gray-500 font-semibold mb-2">{{ __('tasks.overdue_tasks') }}</p>
                <p class="t-num text-red-500 num-font">{{ $stats['overdue'] }}</p>
                <p class="text-xs text-gray-400 mt-2">مهمة متأخرة</p>
            </div>
            <div class="t-icon bg-gradient-to-br from-red-400 to-red-500 text-white">
                <i class="fa-solid fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    {{-- Tasks List & Filters --}}
    <div class="task-dashboard-layout">
        {{-- Main Tasks List --}}
        <div class="task-main-column space-y-4">
            {{-- Enhanced Filters --}}
            <div class="t-card mb-4">
                <div class="p-5">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <h3 class="font-bold text-gray-700 flex items-center gap-2">
                            <span class="w-1 h-5 rounded-full bg-gradient-to-b from-teal-500 to-cyan-500 inline-block"></span>
                            {{ __('tasks.task_list') }}
                            <span class="text-xs bg-teal-50 text-teal-600 px-3 py-1 rounded-full font-bold">{{ $tasks->total() }} {{ __('tasks.task') }}</span>
                        </h3>

                        {{-- Add Task Button - HR Only --}}
                        @if($isHR)
                        <button wire:click="openCreateModal" class="bg-[#00838f] hover:bg-[#006064] text-white px-4 py-2 rounded-lg text-xs font-bold transition flex items-center gap-2 shadow-sm">
                            <i class="fa-solid fa-plus"></i>
                            {{ __('tasks.add_task') }}
                        </button>
                        @endif
                    </div>

                    <div class="mt-4 space-y-3">
                        <div class="flex flex-wrap items-center gap-3">
                            {{-- Status Filter --}}
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-500 font-medium">{{ __('tasks.status') }}:</span>
                                <div class="flex bg-gray-100 rounded-lg p-1">
                                    <button wire:click="$set('filterStatus', 'all')"
                                        class="px-3 py-1.5 text-xs font-bold rounded-md transition {{ $filterStatus === 'all' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-600 hover:text-gray-800' }}">
                                        {{ __('tasks.all') }}
                                    </button>
                                    <button wire:click="$set('filterStatus', 'todo')"
                                        class="px-3 py-1.5 text-xs font-bold rounded-md transition {{ $filterStatus === 'todo' ? 'bg-white text-gray-600 shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
                                        <i class="fa-regular fa-circle"></i> {{ __('tasks.todo') }}
                                    </button>
                                    <button wire:click="$set('filterStatus', 'in_progress')"
                                        class="px-3 py-1.5 text-xs font-bold rounded-md transition {{ $filterStatus === 'in_progress' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
                                        <i class="fa-solid fa-spinner"></i> {{ __('tasks.in_progress') }}
                                    </button>
                                    <button wire:click="$set('filterStatus', 'review')"
                                        class="px-3 py-1.5 text-xs font-bold rounded-md transition {{ $filterStatus === 'review' ? 'bg-white text-yellow-600 shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
                                        <i class="fa-solid fa-eye"></i> {{ __('tasks.review') }}
                                    </button>
                                    <button wire:click="$set('filterStatus', 'done')"
                                        class="px-3 py-1.5 text-xs font-bold rounded-md transition {{ $filterStatus === 'done' ? 'bg-white text-green-600 shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
                                        <i class="fa-solid fa-check"></i> {{ __('tasks.done') }}
                                    </button>
                                </div>
                            </div>

                            {{-- Priority Filter --}}
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-500 font-medium">{{ __('tasks.priority') }}:</span>
                                <select wire:model.live="filterPriority"
                                    class="bg-white border border-gray-200 text-gray-600 text-xs rounded-lg px-3 py-2 focus:outline-none focus:border-[#00838f] shadow-sm min-w-[100px]">
                                    <option value="all">{{ __('tasks.all') }}</option>
                                    <option value="urgent">{{ __('tasks.urgent') }}</option>
                                    <option value="high">{{ __('tasks.high') }}</option>
                                    <option value="medium">{{ __('tasks.medium') }}</option>
                                    <option value="low">{{ __('tasks.low') }}</option>
                                </select>
                            </div>
                        </div>

                        {{-- Search --}}
                        <div class="flex justify-start lg:justify-end">
                            <label class="flex w-full items-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-sm" style="max-width: 340px;">
                                <i class="fa-solid fa-search text-sm text-gray-400"></i>
                                <input type="text"
                                    wire:model.live.debounce.300ms="searchTerm"
                                    placeholder="{{ __('tasks.search_tasks') }}"
                                    class="w-full border-0 bg-transparent p-0 text-sm text-gray-600 placeholder-gray-400 focus:outline-none focus:ring-0 focus:shadow-none focus:border-transparent focus-visible:outline-none focus-visible:ring-0"
                                    style="border: 0; outline: none; box-shadow: none; appearance: none; -webkit-appearance: none;">
                                @if($searchTerm)
                                <button type="button" wire:click="$set('searchTerm', '')" class="text-gray-400 transition hover:text-red-500">
                                    <i class="fa-solid fa-times"></i>
                                </button>
                                @endif
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Active Filters Tags --}}
                @if($filterStatus !== 'all' || $filterPriority !== 'all' || $searchTerm)
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100">
                    <span class="text-xs text-gray-500">{{ __('tasks.active_filters') }}:</span>
                    @if($filterStatus !== 'all')
                    <span class="inline-flex items-center gap-1 bg-[#00838f]/10 text-[#00838f] text-xs px-2 py-1 rounded-full">
                        {{ __('tasks.' . $filterStatus) }}
                        <button wire:click="$set('filterStatus', 'all')" class="hover:text-red-500"><i class="fa-solid fa-times"></i></button>
                    </span>
                    @endif
                    @if($filterPriority !== 'all')
                    <span class="inline-flex items-center gap-1 bg-orange-100 text-orange-600 text-xs px-2 py-1 rounded-full">
                        {{ __('tasks.' . $filterPriority) }}
                        <button wire:click="$set('filterPriority', 'all')" class="hover:text-red-500"><i class="fa-solid fa-times"></i></button>
                    </span>
                    @endif
                    @if($searchTerm)
                    <span class="inline-flex items-center gap-1 bg-blue-100 text-blue-600 text-xs px-2 py-1 rounded-full">
                        "{{ $searchTerm }}"
                        <button wire:click="$set('searchTerm', '')" class="hover:text-red-500"><i class="fa-solid fa-times"></i></button>
                    </span>
                    @endif
                    <button wire:click="$set('filterStatus', 'all'); $set('filterPriority', 'all'); $set('searchTerm', '')"
                        class="text-xs text-red-500 hover:text-red-700 font-bold mr-2">
                        <i class="fa-solid fa-trash-can"></i> {{ __('tasks.clear_all') }}
                    </button>
                </div>
                @endif

                @php
                $currentPage = $tasks->currentPage();
                $lastPage = max(1, $tasks->lastPage());
                $startPage = max(1, $currentPage - 1);
                $endPage = min($lastPage, $currentPage + 1);

                if (($endPage - $startPage) < 2) {
                    if ($startPage === 1) {
                        $endPage = min($lastPage, 3);
                    }

                    if ($endPage === $lastPage) {
                        $startPage = max(1, $lastPage - 2);
                    }
                }

                $visiblePages = range($startPage, $endPage);
                $isArabic = app()->getLocale() === 'ar';
                $previousLabel = $isArabic ? 'السابق' : 'Previous';
                $nextLabel = $isArabic ? 'التالي' : 'Next';
                $pageLabel = $isArabic ? 'صفحة' : 'Page';
                $prevIcon = $isArabic ? 'fa-chevron-right' : 'fa-chevron-left';
                $nextIcon = $isArabic ? 'fa-chevron-left' : 'fa-chevron-right';
                @endphp

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="rounded-2xl border border-[#d9edf0] bg-gradient-to-r from-[#f4fbfb] via-white to-[#eef7fb] px-4 py-4 shadow-sm">
                        <div class="flex flex-col gap-4 2xl:flex-row 2xl:items-center 2xl:justify-between">
                            <div class="flex flex-wrap items-center gap-3">
                                <div class="inline-flex min-h-[56px] items-center gap-3 rounded-2xl border border-white/80 bg-white px-4 py-3 shadow-sm">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#00838f]/10 text-[#00838f]">
                                        <i class="fa-solid fa-list-check"></i>
                                    </span>
                                    <div class="text-sm leading-6">
                                        <div class="font-bold text-slate-800">
                                            {{ __('tasks.showing') }}
                                            <span class="num-font text-[#00838f]">{{ $tasks->firstItem() ?? 0 }} - {{ $tasks->lastItem() ?? 0 }}</span>
                                            {{ __('tasks.of') }}
                                            <span class="num-font text-slate-900">{{ $tasks->total() }}</span>
                                            {{ __('tasks.tasks') }}
                                        </div>
                                        <div class="text-xs font-medium text-slate-500">
                                            {{ $pageLabel }} <span class="num-font">{{ $currentPage }}</span> {{ __('tasks.of') }} <span class="num-font">{{ $lastPage }}</span>
                                        </div>
                                    </div>
                                </div>

                                <label class="inline-flex min-h-[56px] items-center gap-3 rounded-2xl border border-white/80 bg-white px-4 py-3 shadow-sm">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                        <i class="fa-solid fa-layer-group"></i>
                                    </span>
                                    <span class="text-sm font-bold text-slate-600">{{ __('tasks.show') }}</span>
                                    <select wire:model.live="perPage"
                                        class="h-10 rounded-xl border border-[#cfe3e6] bg-[#f7fbfc] px-4 text-sm font-bold text-slate-700 focus:border-[#00838f] focus:outline-none">
                                        <option value="3">3</option>
                                        <option value="5">5</option>
                                        <option value="10">10</option>
                                    </select>
                                </label>
                            </div>

                            @if($tasks->hasPages())
                            <div class="flex flex-wrap items-center gap-2">
                                <button wire:click="previousPage" type="button"
                                    class="inline-flex h-11 items-center gap-2 rounded-xl px-4 text-sm font-bold shadow-sm transition {{ $tasks->onFirstPage() ? 'cursor-not-allowed border border-slate-200 bg-slate-100 text-slate-400' : 'bg-slate-900 text-white hover:bg-[#00838f]' }}"
                                    @disabled($tasks->onFirstPage())>
                                    <i class="fa-solid {{ $prevIcon }} text-xs"></i>
                                    <span>{{ $previousLabel }}</span>
                                </button>

                                @if($startPage > 1)
                                <button wire:click="gotoPage(1)" type="button"
                                    class="inline-flex h-11 min-w-[2.75rem] items-center justify-center rounded-xl border border-[#cfe3e6] bg-white px-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-[#00838f] hover:text-[#00838f]">
                                    1
                                </button>
                                @if($startPage > 2)
                                <span class="inline-flex h-11 items-center justify-center px-1 text-slate-400">...</span>
                                @endif
                                @endif

                                @foreach($visiblePages as $page)
                                <button wire:click="gotoPage({{ $page }})" type="button"
                                    class="inline-flex h-11 min-w-[2.9rem] items-center justify-center rounded-xl px-3 text-sm font-bold shadow-sm transition {{ $currentPage === $page ? 'bg-[#00838f] text-white ring-4 ring-[#00838f]/15' : 'border border-[#cfe3e6] bg-white text-slate-700 hover:border-[#00838f] hover:text-[#00838f]' }}">
                                    <span class="num-font">{{ $page }}</span>
                                </button>
                                @endforeach

                                @if($endPage < $lastPage)
                                @if($endPage < ($lastPage - 1))
                                <span class="inline-flex h-11 items-center justify-center px-1 text-slate-400">...</span>
                                @endif
                                <button wire:click="gotoPage({{ $lastPage }})" type="button"
                                    class="inline-flex h-11 min-w-[2.75rem] items-center justify-center rounded-xl border border-[#cfe3e6] bg-white px-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-[#00838f] hover:text-[#00838f]">
                                    <span class="num-font">{{ $lastPage }}</span>
                                </button>
                                @endif

                                <button wire:click="nextPage" type="button"
                                    class="inline-flex h-11 items-center gap-2 rounded-xl px-4 text-sm font-bold shadow-sm transition {{ !$tasks->hasMorePages() ? 'cursor-not-allowed border border-slate-200 bg-slate-100 text-slate-400' : 'bg-[#00838f] text-white hover:bg-[#006c75]' }}"
                                    @disabled(!$tasks->hasMorePages())>
                                    <span>{{ $nextLabel }}</span>
                                    <i class="fa-solid {{ $nextIcon }} text-xs"></i>
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Task Cards --}}
            @forelse($tasks as $task)
            @php
            $borderClass = $task->priority === 'urgent' ? 'border-l-high' :
            ($task->priority === 'high' ? 'border-l-medium' : 'border-l-low');

            // Category icon and color mapping
            $categoryMap = [
            'backend' => ['icon' => 'fa-server', 'bg' => 'bg-purple-50', 'text' => 'text-purple-500', 'badge' => 'bg-purple-100 text-purple-700'],
            'frontend' => ['icon' => 'fa-layer-group', 'bg' => 'bg-blue-50', 'text' => 'text-blue-500', 'badge' => 'bg-blue-100 text-blue-700'],
            'bug' => ['icon' => 'fa-bug', 'bg' => 'bg-red-50', 'text' => 'text-red-500', 'badge' => 'bg-red-100 text-red-700'],
            'feature' => ['icon' => 'fa-star', 'bg' => 'bg-yellow-50', 'text' => 'text-yellow-500', 'badge' => 'bg-yellow-100 text-yellow-700'],
            'design' => ['icon' => 'fa-palette', 'bg' => 'bg-pink-50', 'text' => 'text-pink-500', 'badge' => 'bg-pink-100 text-pink-700'],
            'testing' => ['icon' => 'fa-flask', 'bg' => 'bg-green-50', 'text' => 'text-green-500', 'badge' => 'bg-green-100 text-green-700'],
            'documentation' => ['icon' => 'fa-book', 'bg' => 'bg-indigo-50', 'text' => 'text-indigo-500', 'badge' => 'bg-indigo-100 text-indigo-700'],
            'security' => ['icon' => 'fa-shield', 'bg' => 'bg-orange-50', 'text' => 'text-orange-500', 'badge' => 'bg-orange-100 text-orange-700'],
            'database' => ['icon' => 'fa-database', 'bg' => 'bg-teal-50', 'text' => 'text-teal-500', 'badge' => 'bg-teal-100 text-teal-700'],
            'api' => ['icon' => 'fa-plug', 'bg' => 'bg-cyan-50', 'text' => 'text-cyan-500', 'badge' => 'bg-cyan-100 text-cyan-700'],
            'deployment' => ['icon' => 'fa-rocket', 'bg' => 'bg-red-50', 'text' => 'text-red-500', 'badge' => 'bg-red-100 text-red-700'],
            'other' => ['icon' => 'fa-ellipsis', 'bg' => 'bg-gray-50', 'text' => 'text-gray-500', 'badge' => 'bg-gray-100 text-gray-700'],
            ];

            $category = $categoryMap[$task->category] ?? $categoryMap['other'];
            $iconBg = $category['bg'] . ' ' . $category['text'];
            $icon = $category['icon'];
            $categoryBadge = $category['badge'];

            // Status badge styling
            $statusBg = match($task->status) {
            'todo' => 'bg-gray-100 text-gray-600',
            'in_progress' => 'bg-blue-100 text-blue-600',
            'review' => 'bg-yellow-100 text-yellow-700',
            'done' => 'bg-green-100 text-green-600',
            default => 'bg-gray-100 text-gray-500'
            };

            $statusText = __('tasks.' . $task->status);
            @endphp

            <div class="task-card {{ $borderClass }} bg-white rounded-xl p-5 shadow-sm relative group" wire:key="task-{{ $task->id }}-{{ $task->status }}">
                <div class="flex justify-between items-start">
                    <div class="flex gap-4 flex-1">
                        {{-- Icon --}}
                        <div class="w-12 h-12 rounded-lg {{ $iconBg }} flex items-center justify-center shrink-0">
                            <i class="fa-solid {{ $icon }} text-xl"></i>
                        </div>

                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1 flex-wrap">
                                <h4 class="font-bold text-gray-800 text-lg">{{ $task->title }}</h4>
                                <span class="bg-red-100 text-red-600 text-[10px] px-2 py-0.5 rounded font-bold">
                                    {{ __('tasks.' . $task->priority) }}
                                </span>
                                {{-- Category Badge --}}
                                @if($task->category)
                                <span class="{{ $categoryBadge }} text-[10px] px-2 py-0.5 rounded font-bold uppercase">
                                    <i class="fa-solid {{ $icon }} text-[9px]"></i>
                                    {{ ucfirst($task->category) }}
                                </span>
                                @endif
                            </div>

                            <p class="text-sm text-gray-500 mb-3 leading-relaxed">
                                {{ Str::limit($task->description, 100) }}
                            </p>

                            {{-- Progress Bar - Show for all tasks with subtasks or progress --}}
                            @if($task->progress > 0 || $task->subtasks->count() > 0)
                            <div class="w-full max-w-xs bg-gray-200 rounded-full h-2.5 mb-2">
                                <div class="h-2.5 rounded-full transition-all duration-300 {{ $task->status === 'done' ? 'bg-green-500' : 'bg-[#00838f]' }}"
                                    style="width: {{ $task->progress }}%"></div>
                            </div>
                            <p class="text-[10px] text-gray-400 mb-2">
                                <i class="fa-solid fa-chart-pie text-[#00838f]"></i>
                                التقدم: <span class="font-bold text-gray-600">{{ $task->progress }}%</span>
                                @if($task->subtasks->count() > 0)
                                ({{ $task->subtasks->where('is_completed', true)->count() }}/{{ $task->subtasks->count() }} مهام فرعية)
                                @endif
                            </p>
                            @endif

                            <div class="flex items-center gap-4 text-xs text-gray-400">
                                @if($task->due_date)
                                <span class="flex items-center gap-1">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ __('tasks.due_date') }}: <span class="text-gray-600 font-bold">{{ $task->due_date->format('M d, Y') }}</span>
                                </span>
                                @endif
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid fa-user-tag"></i>
                                    {{ __('tasks.assigned_by') }}: <span class="text-gray-600 font-bold">{{ $task->assignedBy->name }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="text-left flex flex-col items-end gap-2">
                        @if($task->timer_running)
                        <span class="inline-block bg-blue-100 text-blue-600 text-xs font-bold px-3 py-1 rounded-full animate-pulse">
                            <i class="fa-solid fa-spinner fa-spin"></i> {{ __('tasks.timer_running') }}...
                        </span>
                        <button wire:click="openTask({{ $task->id }})" class="text-red-500 text-xs font-bold hover:bg-red-50 px-2 py-1 rounded border border-red-200 bg-white">
                            <i class="fa-solid fa-pause"></i> {{ __('tasks.pause_timer') }}
                        </button>
                        @elseif($task->total_time_seconds > 0 && !$task->timer_running && $task->status !== 'done')
                        {{-- Paused Timer Badge --}}
                        <span class="inline-block bg-yellow-100 text-yellow-700 text-xs font-bold px-3 py-1 rounded-full">
                            <i class="fa-solid fa-pause-circle"></i> {{ __('tasks.paused') }}
                        </span>
                        <button wire:click="openTask({{ $task->id }})" class="text-blue-500 text-xs font-bold hover:bg-blue-50 px-2 py-1 rounded border border-blue-200 bg-white">
                            <i class="fa-solid fa-play"></i> {{ __('tasks.resume_timer') }}
                        </button>
                        @else
                        <span class="inline-block {{ $statusBg }} text-xs font-bold px-3 py-1 rounded-full">
                            {{ $statusText }}
                        </span>
                        <button wire:click="openTask({{ $task->id }})" class="text-[#00838f] text-xs font-bold hover:bg-teal-50 px-2 py-1 rounded">
                            {{ __('tasks.view_details') }}
                        </button>
                        @endif

                        {{-- HR Only Actions - Always Visible --}}
                        @if($isHR)
                        <div class="flex items-center gap-2">
                            <button wire:click="openEditModal({{ $task->id }})" class="text-blue-500 text-xs font-bold hover:bg-blue-50 px-2 py-1 rounded" title="{{ __('tasks.edit') }}">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button wire:click="confirmDeleteTask({{ $task->id }})" class="text-red-500 text-xs font-bold hover:bg-red-50 px-2 py-1 rounded" title="{{ __('tasks.delete') }}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Estimation Required --}}
                @if(!$task->estimated_hours && $task->status === 'todo')
                <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between gap-4 bg-red-50/30 -mx-5 -mb-5 p-4 rounded-b-xl">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-orange-500"></i>
                        <span class="text-sm font-bold text-gray-700">{{ __('tasks.estimation_required') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="number" wire:model="estimatedHours" placeholder="0"
                            class="w-20 px-2 py-1.5 border border-gray-300 rounded-lg text-sm">
                        <button wire:click="startTaskWithEstimation({{ $task->id }})"
                            class="bg-[#00838f] hover:bg-[#006064] text-white px-4 py-1.5 rounded-lg text-sm font-bold">
                            {{ __('tasks.confirm_and_start') }}
                        </button>
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="text-center py-16 bg-white rounded-2xl">
                <i class="fa-solid fa-inbox text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">{{ __('tasks.no_tasks') }}</p>
            </div>
            @endforelse

            {{-- Pagination --}}
            @if($tasks->hasPages())
            <div class="mt-6">
                <div class="rounded-2xl border border-[#d9edf0] bg-white px-4 py-4 shadow-sm">
                    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div class="inline-flex items-center gap-2 rounded-xl bg-[#f4fbfb] px-4 py-2 text-sm font-bold text-slate-700">
                            <i class="fa-solid fa-book-open text-[#00838f]"></i>
                            <span>{{ $pageLabel }} <span class="num-font text-[#00838f]">{{ $currentPage }}</span> {{ __('tasks.of') }} <span class="num-font">{{ $lastPage }}</span></span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <button wire:click="previousPage" type="button"
                                class="inline-flex h-10 items-center gap-2 rounded-xl px-4 text-sm font-bold shadow-sm transition {{ $tasks->onFirstPage() ? 'cursor-not-allowed border border-slate-200 bg-slate-100 text-slate-400' : 'border border-[#cfe3e6] bg-white text-slate-700 hover:border-[#00838f] hover:text-[#00838f]' }}"
                                @disabled($tasks->onFirstPage())>
                                <i class="fa-solid {{ $prevIcon }} text-xs"></i>
                                <span>{{ $previousLabel }}</span>
                            </button>

                            @foreach($visiblePages as $page)
                            <button wire:click="gotoPage({{ $page }})" type="button"
                                class="inline-flex h-10 min-w-[2.6rem] items-center justify-center rounded-xl px-3 text-sm font-bold shadow-sm transition {{ $currentPage === $page ? 'bg-[#00838f] text-white' : 'border border-[#cfe3e6] bg-white text-slate-700 hover:border-[#00838f] hover:text-[#00838f]' }}">
                                <span class="num-font">{{ $page }}</span>
                            </button>
                            @endforeach

                            <button wire:click="nextPage" type="button"
                                class="inline-flex h-10 items-center gap-2 rounded-xl px-4 text-sm font-bold shadow-sm transition {{ !$tasks->hasMorePages() ? 'cursor-not-allowed border border-slate-200 bg-slate-100 text-slate-400' : 'bg-[#00838f] text-white hover:bg-[#006c75]' }}"
                                @disabled(!$tasks->hasMorePages())>
                                <span>{{ $nextLabel }}</span>
                                <i class="fa-solid {{ $nextIcon }} text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Panel --}}
        <div class="task-side-column">
            {{-- Timer Widget - Total Time Worked Today --}}
            @php
            $activeTask = $activeSummaryTask ?? null;
            $todayTotal = max(0, (int) ($recordedTotalSeconds ?? 0));
            $activeTaskWarningKey = null;
            $activeTaskWarningTone = 'border-amber-200 bg-amber-50 text-amber-700';

            if ($activeTask && $activeTask->timer_running && $activeTask->estimated_hours) {
                $activeEstimatedSeconds = (int) round((float) $activeTask->estimated_hours * 3600);
                $activeStartedAt = $activeTask->timer_started_at ? \Carbon\Carbon::parse($activeTask->timer_started_at) : null;
                $activeCurrentSessionSeconds = $activeStartedAt ? abs((int) now()->diffInSeconds($activeStartedAt)) : 0;
                $activeSpentSeconds = max(0, (int) ($activeTask->total_time_seconds ?? 0)) + $activeCurrentSessionSeconds;
                $activeRemainingSeconds = max(0, $activeEstimatedSeconds - $activeSpentSeconds);

                if ($activeEstimatedSeconds > 0) {
                    if ($activeRemainingSeconds <= 600) {
                        $activeTaskWarningKey = 'tasks.timer_warning_10m';
                        $activeTaskWarningTone = 'border-red-200 bg-red-50 text-red-700';
                    } elseif ($activeRemainingSeconds <= 1800) {
                        $activeTaskWarningKey = 'tasks.timer_warning_30m';
                        $activeTaskWarningTone = 'border-orange-200 bg-orange-50 text-orange-700';
                    } elseif ($activeRemainingSeconds <= 3600) {
                        $activeTaskWarningKey = 'tasks.timer_warning_60m';
                    }
                }
            }
            @endphp


            <div class="timer-widget task-widget-compact" wire:poll.1s>
                <div class="p-6">
                    <h3 class="font-bold text-lg mb-5 text-center text-gray-800 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-clock text-[#00838f]"></i>
                        {{ __('tasks.time_today') }}
                    </h3>

                    <div class="timer-display">
                        @php
                        $displaySeconds = max(0, $todayTotal);
                        $h = floor($displaySeconds / 3600);
                        $m = floor(($displaySeconds % 3600) / 60);
                        $s = $displaySeconds % 60;
                        @endphp
                        <span class="timer-total block text-6xl font-black text-white tracking-wider text-center num-font" style="font-family: 'Courier New', monospace;">{{ sprintf('%02d:%02d:%02d', $h, $m, $s) }}</span>
                    </div>

                    <p class="text-center text-base text-gray-500 mb-5">
                        <i class="fa-regular fa-clock text-[#00838f]"></i>
                        <span class="font-bold">{{ $h }}</span> {{ __('tasks.hours_and') }} <span class="font-bold">{{ $m }}</span> {{ __('tasks.minutes') }}
                    </p>

                    @if($activeTask)
                    <div class="flex items-center justify-center gap-2 mb-3 bg-emerald-50 py-2.5 rounded-xl border border-emerald-200">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                        <span class="text-sm text-emerald-700 font-bold">{{ __('tasks.timer_running') }}</span>
                    </div>
                    @if($activeTaskWarningKey)
                    <div class="mb-3 rounded-xl border px-3 py-2 text-xs font-bold {{ $activeTaskWarningTone }}">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        {{ __($activeTaskWarningKey) }}
                    </div>
                    @endif
                    <button wire:click="pauseTaskById({{ $activeTask->id }})" class="w-full py-3 bg-red-500 hover:bg-red-600 rounded-xl font-bold text-white text-sm shadow-lg transition">
                        <i class="fa-solid fa-stop"></i> {{ __('tasks.stop_work') }}
                    </button>
                    <p class="text-center text-xs text-gray-500 mt-3 bg-gray-50 py-2.5 rounded-xl border border-gray-100">
                        <i class="fa-solid fa-tasks text-[#00838f]"></i>
                        {{ __('tasks.working_on_task') }}: <span class="font-bold text-gray-700">{{ Str::limit($activeTask->title, 25) }}</span>
                    </p>
                    @else
                    <div class="bg-gray-50 py-4 rounded-xl text-center border border-gray-100">
                        <i class="fa-solid fa-pause-circle text-gray-300 text-2xl mb-1"></i>
                        <p class="text-gray-400 font-bold text-sm">{{ __('tasks.no_active_timer') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Upcoming Deadlines --}}
            @php
            $upcoming = \App\Models\Task::where('assigned_to', auth()->id())
                ->whereNotIn('status', ['done'])
                ->whereNotNull('due_date')
                ->orderBy('due_date')
                ->take(5)
                ->get();
            @endphp

            <div class="t-card deadline-shell deadline-widget-compact overflow-hidden">
                <div class="deadline-header">
                    <div class="relative flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-12 h-12 bg-white/15 rounded-2xl flex items-center justify-center shadow-lg shadow-black/10">
                                <i class="fa-solid fa-calendar-check text-white text-xl"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-white text-xl leading-tight">{{ __('tasks.upcoming_deadlines_title') }}</h3>
                                <p class="text-white text-sm font-semibold">{{ __('tasks.tasks_due_soon') }}</p>
                            </div>
                        </div>
                        <span class="deadline-count num-font">{{ $upcoming->count() }}</span>
                    </div>
                </div>

                <div class="deadline-list">
                    @forelse($upcoming as $task)
                    @php
                        $daysRemaining = (int) now()->diffInDays($task->due_date, false);
                        $dayCount = max(1, abs($daysRemaining));
                        $dayLabel = $dayCount === 1 ? __('tasks.day') : __('tasks.days');
                        $isOverdue = $task->due_date < now()->startOfDay();
                        $isToday = $task->due_date->isToday();
                        $isTomorrow = $task->due_date->isTomorrow();

                        if ($isOverdue) {
                            $deadlineTone = 'deadline-overdue';
                            $statusIcon = 'fa-triangle-exclamation';
                            $statusClass = 'deadline-pill-overdue';
                            $statusLabel = __('tasks.overdue_by') . ' ' . $dayCount . ' ' . $dayLabel;
                        } elseif ($isToday) {
                            $deadlineTone = 'deadline-today';
                            $statusIcon = 'fa-clock';
                            $statusClass = 'deadline-pill-today';
                            $statusLabel = __('tasks.today');
                        } elseif ($isTomorrow) {
                            $deadlineTone = 'deadline-tomorrow';
                            $statusIcon = 'fa-hourglass-half';
                            $statusClass = 'deadline-pill-tomorrow';
                            $statusLabel = __('tasks.tomorrow');
                        } else {
                            $deadlineTone = 'deadline-upcoming';
                            $statusIcon = 'fa-calendar-days';
                            $statusClass = 'deadline-pill-upcoming';
                            $statusLabel = __('tasks.remaining') . ' ' . $dayCount . ' ' . $dayLabel;
                        }

                        $priorityClass = match($task->priority) {
                            'urgent' => 'deadline-pill deadline-priority-urgent',
                            'high' => 'deadline-pill deadline-priority-high',
                            'medium' => 'deadline-pill deadline-priority-medium',
                            default => 'deadline-pill deadline-priority-low',
                        };

                        $priorityIcon = match($task->priority) {
                            'urgent' => 'fa-bolt',
                            'high' => 'fa-fire',
                            'medium' => 'fa-equals',
                            default => 'fa-feather',
                        };
                    @endphp

                    <div class="deadline-item {{ $deadlineTone }}" wire:click="openTask({{ $task->id }})" wire:key="upcoming-task-{{ $task->id }}">
                        <div class="deadline-date-box">
                            <span class="deadline-date-month {{ app()->getLocale() === 'ar' ? '' : 'uppercase' }}">{{ $task->due_date->translatedFormat('M') }}</span>
                            <span class="deadline-date-day num-font">{{ $task->due_date->format('d') }}</span>
                        </div>

                        <div class="deadline-body">
                            <div class="deadline-top">
                                <h4 class="deadline-title">{{ $task->title }}</h4>
                                <span class="{{ $priorityClass }}">
                                    <i class="fa-solid {{ $priorityIcon }}"></i>
                                    {{ __('tasks.' . $task->priority) }}
                                </span>
                            </div>

                            <p class="deadline-subtitle">
                                <i class="fa-regular fa-calendar text-[#0f766e]"></i>
                                {{ $task->due_date->translatedFormat('l, d F Y') }}
                            </p>

                            <div class="deadline-meta">
                                <span class="deadline-pill {{ $statusClass }}">
                                    <i class="fa-solid {{ $statusIcon }}"></i>
                                    {{ $statusLabel }}
                                </span>

                                <span class="deadline-pill deadline-pill-muted">
                                    <i class="fa-solid fa-chart-line"></i>
                                    {{ __('tasks.progress') }} {{ $task->progress }}%
                                </span>
                            </div>
                        </div>

                        <div class="deadline-arrow">
                            <i class="fa-solid fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                        </div>
                    </div>
                    @empty
                    <div class="deadline-empty">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-calendar-check text-gray-400 text-3xl"></i>
                        </div>
                        <p class="text-gray-600 font-bold text-lg">{{ __('tasks.no_upcoming_deadlines_title') }}</p>
                        <p class="text-gray-400 text-sm mt-1">{{ __('tasks.all_tasks_no_deadline') }}</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Task Modal --}}
    @if($showTaskModal && $selectedTask)
    @php
        $modalStatusIcon = match($selectedTask->status) {
            'todo' => 'fa-circle',
            'in_progress' => 'fa-spinner',
            'review' => 'fa-eye',
            'done' => 'fa-check',
            default => 'fa-circle-info',
        };

        $modalPriorityIcon = match($selectedTask->priority) {
            'urgent' => 'fa-bolt',
            'high' => 'fa-fire',
            'medium' => 'fa-equals',
            default => 'fa-feather',
        };

        $displayHours = floor($taskEstimatedHours ?? 0);
        $displayMinutes = (int) round((($taskEstimatedHours ?? 0) - $displayHours) * 60);
        if ($displayMinutes >= 60) {
            $displayHours++;
            $displayMinutes = 0;
        }

        $estimatedHoursValue = (float) ($selectedTask->estimated_hours ?? 0);
        $estimatedHours = floor($estimatedHoursValue);
        $estimatedMinutes = (int) round(($estimatedHoursValue - $estimatedHours) * 60);
        if ($estimatedMinutes >= 60) {
            $estimatedHours++;
            $estimatedMinutes = 0;
        }

        $estimatedSeconds = (int) (($estimatedHours * 3600) + ($estimatedMinutes * 60));
        $spentSeconds = max(0, (int) ($selectedTask->total_time_seconds ?? 0));
        $currentSessionSeconds = 0;

        if ($timerRunning && $selectedTask->timer_started_at) {
            $startTime = \Carbon\Carbon::parse($selectedTask->timer_started_at);
            $currentSessionSeconds = abs((int) now()->diffInSeconds($startTime));
        }

        $totalSpentSeconds = $spentSeconds + $currentSessionSeconds;
        $remainingSeconds = max(0, $estimatedSeconds - $totalSpentSeconds);
        $timeExceeded = $totalSpentSeconds >= $estimatedSeconds && $estimatedSeconds > 0;
        $exceededSeconds = max(0, $totalSpentSeconds - $estimatedSeconds);
        $pausedRemaining = max(0, $estimatedSeconds - $spentSeconds);
        $remainingWarningKey = null;
        $remainingWarningClass = 'text-amber-600';

        if (!$timeExceeded && $remainingSeconds > 0 && $estimatedSeconds > 0) {
            if ($remainingSeconds <= 600) {
                $remainingWarningKey = 'tasks.timer_warning_10m';
                $remainingWarningClass = 'text-red-500';
            } elseif ($remainingSeconds <= 1800) {
                $remainingWarningKey = 'tasks.timer_warning_30m';
                $remainingWarningClass = 'text-orange-500';
            } elseif ($remainingSeconds <= 3600) {
                $remainingWarningKey = 'tasks.timer_warning_60m';
            }
        }

        $hasSpentTime = ($selectedTask->total_time_seconds ?? 0) > 0;
        $subtaskCompletedCount = count(array_filter($subtasks, fn ($subtask) => $subtask['is_completed']));
        $subtaskCount = count($subtasks);
    @endphp
    <div class="task-modal-overlay fixed inset-0 z-50 p-2 sm:p-3 lg:p-4" wire:click.self="closeTaskModal">
        <div class="flex min-h-full items-start justify-center py-1 sm:items-center sm:py-3">
            <div class="task-modal-dialog" wire:key="task-modal-redesign-{{ $selectedTask->id }}">
                <div class="task-modal-header shrink-0">
                    <div class="relative flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="mb-2 text-sm font-semibold text-white/75">{{ __('tasks.task_details') }}</p>
                            <h3 class="break-words text-xl font-bold leading-tight text-white sm:text-2xl">{{ $selectedTask->title }}</h3>
                        </div>
                        <button wire:click="closeTaskModal" class="task-modal-close" type="button" aria-label="{{ __('tasks.close') }}">
                            <i class="fa-solid fa-times text-lg"></i>
                        </button>
                    </div>

                    <div class="relative mt-3 flex flex-wrap gap-2">
                        <span class="task-modal-chip">
                            <i class="fa-solid {{ $modalStatusIcon }}"></i>
                            {{ __('tasks.' . $selectedTask->status) }}
                        </span>
                        <span class="task-modal-chip">
                            <i class="fa-solid {{ $modalPriorityIcon }}"></i>
                            {{ __('tasks.' . $selectedTask->priority) }}
                        </span>
                        @if($selectedTask->due_date)
                        <span class="task-modal-chip">
                            <i class="fa-regular fa-calendar"></i>
                            {{ __('tasks.due_date') }}: {{ $selectedTask->due_date->format('M d, Y') }}
                        </span>
                        @endif
                        @if($selectedTask->assignedBy)
                        <span class="task-modal-chip">
                            <i class="fa-solid fa-user-tag"></i>
                            {{ __('tasks.assigned_by') }}: {{ $selectedTask->assignedBy->name }}
                        </span>
                        @endif
                    </div>
                </div>

                <div class="task-modal-body nice-scroll">
                    <div class="task-modal-grid">
                        <div class="space-y-4">
                            <div class="task-modal-panel task-modal-panel-soft">
                                <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h4 class="task-modal-section-title">
                                            <i class="fa-regular fa-clock text-[#00838f]"></i>
                                            {{ __('tasks.time_tracking') }}
                                        </h4>
                                        <p class="mt-1 text-sm text-slate-500">{{ __('tasks.time_spent') }} / {{ __('tasks.time_remaining') }}</p>
                                    </div>

                                    <div class="rounded-2xl border border-teal-100 bg-teal-50 px-3.5 py-2.5 text-center shadow-sm">
                                        <p class="text-xs font-semibold text-slate-500">{{ __('tasks.estimated_hours') }}</p>
                                        <p class="num-font text-lg font-black text-[#00838f]">{{ str_pad($displayHours, 2, '0', STR_PAD_LEFT) }}:{{ str_pad($displayMinutes, 2, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>

                                <div class="time-adjust-grid mb-4">
                                    <div class="time-adjust-card">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-sm font-semibold text-slate-500">{{ __('tasks.minute') }}</span>
                                            <i class="fa-regular fa-hourglass-half text-[#00838f]"></i>
                                        </div>
                                        <div class="mt-3 text-center">
                                            <span class="time-adjust-value num-font">{{ str_pad($displayMinutes, 2, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <div class="time-adjust-actions">
                                            <button wire:click="incrementMinutes" class="time-adjust-btn" @if($timerRunning) disabled @endif type="button" aria-label="{{ __('tasks.minute') }}">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                            <button wire:click="decrementMinutes" class="time-adjust-btn time-adjust-btn-muted" @if($timerRunning) disabled @endif type="button" aria-label="{{ __('tasks.minute') }}">
                                                <i class="fa-solid fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="time-adjust-card">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-sm font-semibold text-slate-500">{{ __('tasks.hour') }}</span>
                                            <i class="fa-regular fa-clock text-[#00838f]"></i>
                                        </div>
                                        <div class="mt-3 text-center">
                                            <span class="time-adjust-value num-font">{{ str_pad($displayHours, 2, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <div class="time-adjust-actions">
                                            <button wire:click="incrementHours" class="time-adjust-btn" @if($timerRunning) disabled @endif type="button" aria-label="{{ __('tasks.hour') }}">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                            <button wire:click="decrementHours" class="time-adjust-btn time-adjust-btn-muted" @if($timerRunning) disabled @endif type="button" aria-label="{{ __('tasks.hour') }}">
                                                <i class="fa-solid fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="task-modal-stat-grid mb-4">
                                    <div class="task-modal-stat">
                                        <span class="task-modal-stat-label">{{ __('tasks.estimated_hours') }}</span>
                                        <span class="task-modal-stat-value num-font">{{ sprintf('%02d:%02d:%02d', floor($estimatedSeconds / 3600), floor(($estimatedSeconds % 3600) / 60), $estimatedSeconds % 60) }}</span>
                                    </div>
                                    <div class="task-modal-stat">
                                        <span class="task-modal-stat-label">{{ __('tasks.time_spent') }}</span>
                                        <span class="task-modal-stat-value num-font">{{ sprintf('%02d:%02d:%02d', floor($totalSpentSeconds / 3600), floor(($totalSpentSeconds % 3600) / 60), $totalSpentSeconds % 60) }}</span>
                                    </div>
                                    <div class="task-modal-stat">
                                        <span class="task-modal-stat-label">{{ $timeExceeded ? __('tasks.overdue') : __('tasks.time_remaining') }}</span>
                                        <span class="task-modal-stat-value num-font {{ $timeExceeded ? 'text-red-600' : 'text-[#00838f]' }}">
                                            {{ sprintf('%02d:%02d:%02d', floor(($timeExceeded ? $exceededSeconds : $remainingSeconds) / 3600), floor((($timeExceeded ? $exceededSeconds : $remainingSeconds) % 3600) / 60), ($timeExceeded ? $exceededSeconds : $remainingSeconds) % 60) }}
                                        </span>
                                    </div>
                                </div>

                                @if($timerRunning)
                                <div wire:poll.1s="updateTimerDisplay" class="mb-4">
                                    @if($timeExceeded)
                                    <div class="task-modal-subcard border border-red-200 bg-red-50/95">
                                        <div class="mb-3 flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-2 text-red-700">
                                                <i class="fa-solid fa-triangle-exclamation animate-pulse"></i>
                                                <span class="font-bold">{{ __('tasks.overdue') }}</span>
                                            </div>
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700 num-font">
                                                +{{ sprintf('%02d:%02d:%02d', floor($exceededSeconds / 3600), floor(($exceededSeconds % 3600) / 60), $exceededSeconds % 60) }}
                                            </span>
                                        </div>
                                        <p class="text-sm leading-7 text-red-700">{{ __('tasks.time_spent') }}: <span class="font-bold num-font">{{ sprintf('%02d:%02d:%02d', floor($totalSpentSeconds / 3600), floor(($totalSpentSeconds % 3600) / 60), $totalSpentSeconds % 60) }}</span></p>

                                        <div class="mt-4">
                                            @if($selectedTask->hasPendingExtensionRequest())
                                            <div class="rounded-2xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm font-semibold text-yellow-700">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                                {{ __('tasks.pending_review') }}
                                            </div>
                                            @else
                                            <button wire:click="openExtensionModal" class="w-full rounded-2xl border border-[#00828E] bg-cyan-50 px-4 py-3 font-bold text-[#00828E] transition hover:bg-cyan-100" type="button">
                                                <i class="fa-solid fa-plus-circle"></i>
                                                طلب تمديد الوقت
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                    @else
                                    <div class="task-modal-subcard border border-green-200 bg-green-50/90">
                                        <div class="mb-3 flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-2 text-green-700">
                                                <span class="inline-flex h-3 w-3 rounded-full bg-green-500 animate-pulse"></span>
                                                <span class="font-bold">{{ __('tasks.timer_running') }}</span>
                                            </div>
                                            <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-green-700">{{ __('tasks.time_remaining') }}</span>
                                        </div>
                                        <div class="text-center">
                                            <p class="mb-2 text-xs font-semibold text-slate-500">{{ __('tasks.time_remaining') }}</p>
                                            <div class="num-font text-3xl font-black sm:text-[2.5rem] {{ $remainingSeconds < 600 ? 'text-red-500 animate-pulse' : 'text-[#00838f]' }}">
                                                {{ sprintf('%02d:%02d:%02d', floor($remainingSeconds / 3600), floor(($remainingSeconds % 3600) / 60), $remainingSeconds % 60) }}
                                            </div>
                                            @if($remainingWarningKey)
                                            <p class="mt-2 text-xs font-semibold {{ $remainingWarningClass }}">
                                                <i class="fa-solid fa-triangle-exclamation"></i>
                                                {{ __($remainingWarningKey) }}
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                @elseif($spentSeconds > 0 && $estimatedSeconds > 0)
                                <div class="task-modal-subcard mb-4 border border-yellow-200 bg-yellow-50/90">
                                    <div class="mb-3 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2 text-yellow-700">
                                            <i class="fa-solid fa-circle-pause"></i>
                                            <span class="font-bold">{{ __('tasks.timer_paused') }}</span>
                                        </div>
                                        <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-yellow-700">{{ __('tasks.paused') }}</span>
                                    </div>
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div class="rounded-2xl bg-white/80 px-4 py-3">
                                            <p class="mb-1 text-xs font-semibold text-slate-500">{{ __('tasks.time_remaining') }}</p>
                                            <p class="num-font text-2xl font-black text-yellow-700">{{ sprintf('%02d:%02d:%02d', floor($pausedRemaining / 3600), floor(($pausedRemaining % 3600) / 60), $pausedRemaining % 60) }}</p>
                                        </div>
                                        <div class="rounded-2xl bg-white/80 px-4 py-3">
                                            <p class="mb-1 text-xs font-semibold text-slate-500">{{ __('tasks.time_spent') }}</p>
                                            <p class="num-font text-2xl font-black text-slate-800">{{ sprintf('%02d:%02d:%02d', floor($spentSeconds / 3600), floor(($spentSeconds % 3600) / 60), $spentSeconds % 60) }}</p>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="task-modal-subcard mb-4 text-center">
                                    <p class="text-sm font-semibold text-slate-600">
                                        <i class="fa-solid fa-circle-info text-blue-500"></i>
                                        {{ __('tasks.estimation_required') }}
                                    </p>
                                </div>
                                @endif

                                <div class="space-y-2.5">
                                    @if($timerRunning)
                                    <button wire:click="pauseTimer" class="w-full rounded-2xl bg-yellow-500 px-4 py-2.5 font-semibold text-white transition shadow-lg hover:bg-yellow-600" type="button">
                                        <i class="fa-solid fa-pause"></i>
                                        {{ __('tasks.pause_timer') }}
                                    </button>
                                    @else
                                    <button wire:click="startTimer" class="w-full rounded-2xl {{ $hasSpentTime ? 'bg-blue-500 hover:bg-blue-600' : 'bg-green-500 hover:bg-green-600' }} px-4 py-2.5 font-semibold text-white transition shadow-lg" type="button"
                                        @if(!$taskEstimatedHours || $taskEstimatedHours <= 0) disabled style="opacity: 0.5; cursor: not-allowed;" @endif>
                                        <i class="fa-solid fa-play"></i>
                                        {{ $hasSpentTime ? __('tasks.resume_timer') : __('tasks.start_timer') }}
                                    </button>
                                    @endif

                                    @if(!$timerRunning && (!$taskEstimatedHours || $taskEstimatedHours <= 0))
                                    <p class="text-center text-xs font-semibold text-orange-600">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        {{ __('tasks.estimation_required') }}
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="task-modal-panel">
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <h4 class="task-modal-section-title">
                                        <i class="fa-regular fa-file-lines text-[#00838f]"></i>
                                        {{ __('tasks.description') }}
                                    </h4>
                                </div>
                                <div class="task-modal-subcard">
                                    <p class="break-words text-sm leading-7 text-slate-600">{{ $selectedTask->description ?: '-' }}</p>
                                </div>
                            </div>

                            <div class="task-modal-panel">
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <h4 class="task-modal-section-title">
                                        <i class="fa-solid fa-list-check text-[#00838f]"></i>
                                        {{ __('tasks.subtasks') }}
                                    </h4>
                                    <span class="rounded-full bg-[#00838f] px-3 py-1 text-xs font-bold text-white num-font">
                                        {{ $subtaskCompletedCount }}/{{ $subtaskCount }}
                                    </span>
                                </div>

                                @if($subtaskCount > 0)
                                <div class="mb-3 h-2.5 w-full rounded-full bg-slate-200">
                                    <div class="h-2.5 rounded-full bg-[#00838f] transition-all duration-300" style="width: {{ $taskProgress }}%"></div>
                                </div>
                                @endif

                                <div class="modal-subtask-list nice-scroll space-y-2 mb-3">
                                    @forelse($subtasks as $subtask)
                                    <div class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3 transition hover:border-teal-200 hover:shadow-sm">
                                        <button wire:click="toggleSubtask({{ $subtask['id'] }})" type="button"
                                            class="flex h-5 w-5 items-center justify-center rounded border-2 transition {{ $subtask['is_completed'] ? 'border-green-500 bg-green-500 text-white' : 'border-gray-300 hover:border-[#00838f]' }}">
                                            @if($subtask['is_completed'])
                                            <i class="fa-solid fa-check text-xs"></i>
                                            @endif
                                        </button>
                                        <span class="flex-1 text-sm {{ $subtask['is_completed'] ? 'text-gray-400 line-through' : 'text-gray-700' }}">
                                            {{ $subtask['title'] }}
                                        </span>
                                        <button wire:click="deleteSubtask({{ $subtask['id'] }})" type="button"
                                            class="text-red-400 opacity-0 transition hover:text-red-600 group-hover:opacity-100">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </div>
                                    @empty
                                    <div class="task-modal-subcard text-center text-sm text-slate-400">
                                        <i class="fa-solid fa-clipboard-list mb-2 block text-2xl"></i>
                                        {{ __('tasks.no_subtasks') }}
                                    </div>
                                    @endforelse
                                </div>

                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-[minmax(0,1fr)_auto]">
                                        <input type="text"
                                            wire:model="newSubtaskTitle"
                                            wire:keydown.enter="addSubtask"
                                            placeholder="{{ __('tasks.subtask_title') }}"
                                            class="h-10 rounded-2xl border border-slate-300 px-4 text-sm focus:border-[#00838f] focus:ring focus:ring-teal-200">
                                    <button wire:click="addSubtask" type="button"
                                        class="inline-flex h-10 items-center justify-center rounded-2xl bg-[#00838f] px-4 text-sm font-bold text-white transition hover:bg-[#006064]">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="task-modal-panel">
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <h4 class="task-modal-section-title">
                                        <i class="fa-solid fa-pen-to-square text-[#00838f]"></i>
                                        {{ __('tasks.update_status') }}
                                    </h4>
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-500">{{ $taskProgress }}%</span>
                                </div>

                                <label class="mb-2 block text-sm font-bold text-gray-700">
                                    {{ __('tasks.status') }} <span class="text-red-500">*</span>
                                </label>
                                <select wire:model="taskStatus" class="mb-3 h-10 w-full rounded-2xl border-2 border-slate-200 px-4 text-sm font-semibold text-slate-700 focus:border-[#00838f] focus:ring focus:ring-teal-200" required>
                                    <option value="">-- {{ __('tasks.choose_task_status') }} --</option>
                                    <option value="todo">{{ __('tasks.todo') }}</option>
                                    <option value="in_progress">{{ __('tasks.in_progress') }}</option>
                                    <option value="review">{{ __('tasks.review') }}</option>
                                    <option value="done">{{ __('tasks.done') }}</option>
                                </select>

                                @if(!$taskStatus)
                                <p class="mb-3 text-xs text-red-500">
                                    <i class="fa-solid fa-exclamation-circle"></i>
                                    {{ __('tasks.choose_task_status') }}
                                </p>
                                @endif

                                <div class="mb-3 flex items-center justify-between text-sm text-slate-600">
                                    <span>{{ __('tasks.progress') }}</span>
                                    <span class="num-font font-bold text-[#00838f]">{{ $taskProgress }}%</span>
                                </div>
                                <div class="mb-3 h-2.5 w-full rounded-full bg-slate-200">
                                    <div class="h-2.5 rounded-full bg-[#00838f] transition-all duration-300" style="width: {{ $taskProgress }}%"></div>
                                </div>
                                <p class="mb-3 text-xs text-slate-400">
                                    <i class="fa-solid fa-info-circle"></i>
                                    {{ __('tasks.progress_auto_calculated') }}
                                </p>

                                <button wire:click="updateTaskStatus" type="button"
                                    class="w-full rounded-2xl bg-[#00838f] px-4 py-2.5 font-bold text-white transition hover:bg-[#006064]"
                                    @if(!$taskStatus) disabled style="opacity: 0.5; cursor: not-allowed;" @endif>
                                    <i class="fa-solid fa-save"></i>
                                    {{ __('tasks.update_status') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Legacy Task Modal --}}
    @if(false)
    @php
        $modalStatusIcon = match($selectedTask->status) {
            'todo' => 'fa-circle',
            'in_progress' => 'fa-spinner',
            'review' => 'fa-eye',
            'done' => 'fa-check',
            default => 'fa-circle-info',
        };

        $modalPriorityIcon = match($selectedTask->priority) {
            'urgent' => 'fa-bolt',
            'high' => 'fa-fire',
            'medium' => 'fa-equals',
            default => 'fa-feather',
        };
    @endphp
    <div class="task-modal-overlay fixed inset-0 z-50 p-3 sm:p-4 lg:p-6" wire:click.self="closeTaskModal">
        <div class="flex min-h-full items-start justify-center sm:items-center">
            <div class="task-modal-dialog">
                <div class="task-modal-header shrink-0">
                    <div class="relative flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="mb-2 text-sm font-semibold text-white/75">{{ __('tasks.task_details') }}</p>
                            <h3 class="break-words text-2xl font-bold leading-tight text-white sm:text-3xl">{{ $selectedTask->title }}</h3>
                        </div>
                        <button wire:click="closeTaskModal" class="task-modal-close" type="button" aria-label="{{ __('tasks.close') }}">
                            <i class="fa-solid fa-times text-lg"></i>
                        </button>
                    </div>

                    <div class="relative mt-4 flex flex-wrap gap-2">
                        <span class="task-modal-chip">
                            <i class="fa-solid {{ $modalStatusIcon }}"></i>
                            {{ __('tasks.' . $selectedTask->status) }}
                        </span>
                        <span class="task-modal-chip">
                            <i class="fa-solid {{ $modalPriorityIcon }}"></i>
                            {{ __('tasks.' . $selectedTask->priority) }}
                        </span>
                        @if($selectedTask->due_date)
                        <span class="task-modal-chip">
                            <i class="fa-regular fa-calendar"></i>
                            {{ __('tasks.due_date') }}: {{ $selectedTask->due_date->format('M d, Y') }}
                        </span>
                        @endif
                        @if($selectedTask->assignedBy)
                        <span class="task-modal-chip">
                            <i class="fa-solid fa-user-tag"></i>
                            {{ __('tasks.assigned_by') }}: {{ $selectedTask->assignedBy->name }}
                        </span>
                        @endif
                    </div>
                </div>

                <div class="task-modal-body nice-scroll">
                    <div class="task-modal-grid">
                        <div class="space-y-5">
                {{-- Time Estimation Section --}}
                <div class="task-modal-panel task-modal-panel-soft">
                    <div class="flex flex-col items-stretch">
                        <label class="mb-4 block text-sm font-semibold text-slate-700 text-center sm:text-start">
                            {{ __('tasks.estimated_hours') }}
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
                                    <span class="text-sm text-gray-500 block">{{ __('tasks.hour') }}</span>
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
                                    @php
                                    $displayMinutes = round((($taskEstimatedHours ?? 0) - floor($taskEstimatedHours ?? 0)) * 60);
                                    @endphp
                                    <span class="text-4xl font-black text-[#00838f]">{{ str_pad($displayMinutes, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-sm text-gray-500 block">{{ __('tasks.minute') }}</span>
                                </div>
                                <button wire:click="decrementMinutes"
                                    class="w-10 h-10 bg-white border-2 border-gray-300 text-gray-600 rounded-full hover:bg-gray-100 transition shadow text-xl font-bold"
                                    @if($timerRunning) disabled style="opacity:0.5" @endif>
                                    −
                                </button>
                            </div>
                        </div>

                        {{-- Timer Display (Both Running and Paused) --}}
                        @php
                        // Calculate time values
                        $estimatedHoursValue = floatval($selectedTask->estimated_hours ?? 0);
                        $hours = floor($estimatedHoursValue);
                        $minutes = round(($estimatedHoursValue - $hours) * 60);
                        $estimatedSeconds = intval(($hours * 3600) + ($minutes * 60));

                        // Get saved time (always positive)
                        $spentSeconds = max(0, intval($selectedTask->total_time_seconds ?? 0));

                        // Calculate current session time if timer is running
                        $currentSessionSeconds = 0;
                        if ($timerRunning && $selectedTask->timer_started_at) {
                        $startTime = \Carbon\Carbon::parse($selectedTask->timer_started_at);
                        // Use abs() to ensure positive value
                        $currentSessionSeconds = abs(intval(now()->diffInSeconds($startTime)));
                        }

                        // Total spent is saved + current session
                        $totalSpentSeconds = $spentSeconds + $currentSessionSeconds;

                        // Remaining time = estimated - spent
                        $remainingSeconds = max(0, $estimatedSeconds - $totalSpentSeconds);
                        $timeExceeded = $totalSpentSeconds >= $estimatedSeconds && $estimatedSeconds > 0;
                        $exceededSeconds = max(0, $totalSpentSeconds - $estimatedSeconds);
                        @endphp

                        @if($timerRunning)
                        {{-- Running Timer with Livewire Polling --}}
                        <div wire:poll.1s="updateTimerDisplay" class="w-full">
                            @if($timeExceeded)
                            {{-- Time Exceeded Warning --}}
                            <div class="task-modal-subcard mb-4 border-2 border-red-300 bg-red-50/90">
                                <div class="flex items-center justify-center gap-2 mb-2">
                                    <i class="fa-solid fa-exclamation-triangle text-red-500 text-xl animate-pulse"></i>
                                    <span class="text-red-700 font-bold">انتهى الوقت المحدد!</span>
                                </div>
                                <p class="text-center text-sm text-red-600 mb-3">
                                    تجاوزت الوقت المقدر بـ <span class="font-bold">{{ sprintf('%02d:%02d:%02d', floor($exceededSeconds / 3600), floor(($exceededSeconds % 3600) / 60), $exceededSeconds % 60) }}</span>
                                </p>

                                @if($selectedTask->hasPendingExtensionRequest())
                                <div class="bg-yellow-100 border border-yellow-300 rounded-lg p-3 text-center">
                                    <i class="fa-solid fa-clock text-yellow-600"></i>
                                    <span class="text-yellow-700 font-bold text-sm">{{ __('tasks.pending_review') }}</span>
                                </div>
                                @else
                                <button wire:click="openExtensionModal"
                                    class="w-full py-2 rounded-lg font-bold transition text-black"
                                    style="background-color: #b2ebf2; border: 2px solid #00828E;"
                                    onmouseover="this.style.backgroundColor='#80deea'"
                                    onmouseout="this.style.backgroundColor='#b2ebf2'">
                                    <i class="fa-solid fa-plus-circle" style="color: #00828E;"></i> <span class="text-black font-bold">طلب تمديد الوقت</span>
                                </button>
                                @endif
                            </div>
                            @else
                            {{-- Countdown Timer --}}
                            <div class="task-modal-subcard mb-4 border border-green-200 bg-green-50/85">
                                <div class="flex items-center justify-center gap-2 mb-2">
                                    <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                                    <span class="text-green-700 font-bold">المؤقت يعمل</span>
                                </div>

                                <div class="text-center mb-3">
                                    <p class="text-xs text-gray-500 mb-1">الوقت المتبقي</p>
                                    <div class="text-4xl font-black {{ $remainingSeconds < 600 ? 'text-red-500 animate-pulse' : 'text-[#00838f]' }}">
                                        {{ sprintf('%02d:%02d:%02d', floor($remainingSeconds / 3600), floor(($remainingSeconds % 3600) / 60), $remainingSeconds % 60) }}
                                    </div>
                                    @if($remainingSeconds < 600 && $remainingSeconds> 0)
                                        <p class="text-xs text-red-500 mt-1">
                                            <i class="fa-solid fa-exclamation-triangle"></i>
                                            أقل من 10 دقائق متبقية!
                                        </p>
                                        @endif
                                </div>

                                <p class="text-center text-sm text-gray-600">
                                    الوقت المستغرق: <span class="font-bold text-gray-800">{{ sprintf('%02d:%02d:%02d', floor($totalSpentSeconds / 3600), floor(($totalSpentSeconds % 3600) / 60), $totalSpentSeconds % 60) }}</span>
                                </p>
                            </div>
                            @endif
                        </div>
                        @elseif($spentSeconds > 0 && $estimatedSeconds > 0)
                        {{-- Paused Timer Display --}}
                        @php
                        $pausedRemaining = max(0, $estimatedSeconds - $spentSeconds);
                        @endphp
                        <div class="task-modal-subcard mb-4 border border-yellow-200 bg-yellow-50/90">
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <i class="fa-solid fa-pause-circle text-yellow-500 text-xl"></i>
                                <span class="text-yellow-700 font-bold">المؤقت متوقف مؤقتاً</span>
                            </div>

                            <div class="text-center mb-3">
                                <p class="text-xs text-gray-500 mb-1">الوقت المتبقي</p>
                                <div class="text-3xl font-black text-yellow-600">
                                    {{ sprintf('%02d:%02d:%02d', floor($pausedRemaining / 3600), floor(($pausedRemaining % 3600) / 60), $pausedRemaining % 60) }}
                                </div>
                            </div>

                            <p class="text-center text-sm text-gray-600">
                                الوقت المستغرق: <span class="font-bold text-gray-800">
                                    {{ sprintf('%02d:%02d:%02d', floor($spentSeconds / 3600), floor(($spentSeconds % 3600) / 60), $spentSeconds % 60) }}
                                </span>
                            </p>
                        </div>
                        @else
                        <div class="task-modal-subcard mb-4 text-center">
                        <p class="text-sm font-semibold text-slate-600">
                            <i class="fa-solid fa-info-circle text-blue-500"></i>
                            حدد الوقت المتوقع لإنجاز المهمة
                        </p>
                        </div>
                        @endif

                        {{-- Timer Controls --}}
                        <div class="mt-4 w-full">
                            @if($timerRunning)
                            <button wire:click="pauseTimer" class="w-full rounded-2xl bg-yellow-500 py-3 font-semibold text-white transition shadow-lg hover:bg-yellow-600">
                                <i class="fa-solid fa-pause"></i> إيقاف مؤقت
                            </button>
                            @else
                            @php
                            $hasSpentTime = ($selectedTask->total_time_seconds ?? 0) > 0;
                            @endphp
                            <button wire:click="startTimer" class="w-full rounded-2xl {{ $hasSpentTime ? 'bg-blue-500 hover:bg-blue-600' : 'bg-green-500 hover:bg-green-600' }} py-3 font-semibold text-white transition shadow-lg"
                                @if(!$taskEstimatedHours || $taskEstimatedHours <=0) disabled style="opacity: 0.5; cursor: not-allowed;" @endif>
                                @if($hasSpentTime)
                                <i class="fa-solid fa-play"></i> استئناف المؤقت
                                @else
                                <i class="fa-solid fa-play"></i> بدء المؤقت
                                @endif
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
                        </div>

                        <div class="space-y-5">
                {{-- Description --}}
                <div class="task-modal-panel">
                    <h4 class="font-bold mb-2">الوصف</h4>
                    <div class="task-modal-subcard">
                        <p class="break-words text-sm leading-8 text-slate-600">{{ $selectedTask->description ?: '-' }}</p>
                    </div>
                </div>

                {{-- Subtasks Section --}}
                <div class="task-modal-panel">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-bold text-gray-700">
                            <i class="fa-solid fa-list-check text-[#00838f]"></i>
                            المهام الفرعية
                        </h4>
                        <span class="rounded-full bg-[#00838f] px-3 py-1 text-xs font-bold text-white num-font">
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
                    <div class="modal-subtask-list nice-scroll space-y-2.5 mb-4">
                        @forelse($subtasks as $subtask)
                        <div class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 transition hover:border-teal-200 hover:shadow-sm">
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
                            {{ __('tasks.no_subtasks') }}
                        </p>
                        @endforelse
                    </div>

                    {{-- Add Subtask --}}
                    <div class="grid grid-cols-[minmax(0,1fr)_auto] gap-2">
                        <input type="text"
                            wire:model="newSubtaskTitle"
                            wire:keydown.enter="addSubtask"
                            placeholder="أضف مهمة فرعية جديدة..."
                            class="h-12 rounded-2xl border border-slate-300 px-4 text-sm focus:border-[#00838f] focus:ring focus:ring-teal-200">
                        <button wire:click="addSubtask"
                            class="h-12 rounded-2xl bg-[#00838f] px-4 text-sm font-bold text-white transition hover:bg-[#006064]">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>

                {{-- Update Status - REQUIRED --}}
                <div class="task-modal-panel">
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        حالة المهمة <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="taskStatus" class="mb-3 h-12 w-full rounded-2xl border-2 border-slate-200 px-4 text-sm font-semibold text-slate-700 focus:border-[#00838f] focus:ring focus:ring-teal-200" required>
                        <option value="">-- {{ __('tasks.choose_task_status') }} --</option>
                        <option value="todo">{{ __('tasks.todo') }}</option>
                        <option value="in_progress">{{ __('tasks.in_progress') }}</option>
                        <option value="review">{{ __('tasks.review') }}</option>
                        <option value="done">{{ __('tasks.done') }}</option>
                    </select>

                    @if(!$taskStatus)
                    <p class="text-xs text-red-500 mb-3">
                        <i class="fa-solid fa-exclamation-circle"></i>
                        يرجى اختيار حالة المهمة
                    </p>
                    @endif

                    {{-- Progress is now auto-calculated from subtasks --}}
                    <div class="mb-3 flex items-center justify-between text-sm text-slate-600">
                        <span>نسبة الإنجاز:</span>
                        <span class="font-bold text-[#00838f] num-font">{{ $taskProgress }}%</span>
                    </div>
                    <div class="mb-4 h-2.5 w-full rounded-full bg-slate-200">
                        <div class="h-2.5 rounded-full bg-[#00838f] transition-all duration-300"
                            style="width: {{ $taskProgress }}%"></div>
                    </div>
                    <p class="mb-4 text-xs text-slate-400">
                        <i class="fa-solid fa-info-circle"></i>
                        {{ __('tasks.progress_auto_calculated') }}
                    </p>

                    <button wire:click="updateTaskStatus"
                        class="w-full rounded-2xl bg-[#00838f] px-4 py-3 font-bold text-white transition hover:bg-[#006064]"
                        @if(!$taskStatus) disabled style="opacity: 0.5; cursor: not-allowed;" @endif>
                        <i class="fa-solid fa-save"></i> تحديث الحالة
                    </button>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Extension Request Modal --}}
    @if($showExtensionModal && $selectedTask)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/70" wire:click="closeExtensionModal"></div>

        {{-- Modal Content --}}
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden z-10">
            {{-- Header --}}
            <div class="p-5 border-b border-gray-200" style="background: linear-gradient(to right, #e0f7fa, #b2ebf2);">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-clock-rotate-left text-2xl" style="color: #00828E;"></i>
                        <h3 class="text-xl font-bold text-black">طلب تمديد الوقت</h3>
                    </div>
                    <button wire:click="closeExtensionModal" class="text-gray-600 hover:text-black transition">
                        <i class="fa-solid fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div class="p-6 space-y-5 bg-white">
                {{-- Task Info --}}
                <div class="bg-gray-100 rounded-xl p-4 border border-gray-300">
                    <p class="text-xs text-gray-600 mb-1 font-bold">المهمة</p>
                    <p class="font-bold text-black text-lg">{{ $selectedTask->title }}</p>
                </div>

                {{-- Extension Minutes --}}
                <div>
                    <label class="block text-sm font-bold text-black mb-3">
                        <i class="fa-solid fa-hourglass-half" style="color: #00828E;"></i>
                        عدد الدقائق المطلوبة
                    </label>
                    <div class="flex items-center justify-center gap-4">
                        <button wire:click="decrementExtensionMinutes"
                            class="w-12 h-12 bg-gray-300 hover:bg-gray-400 text-black rounded-full text-xl font-bold transition shadow">
                            −
                        </button>
                        <div class="text-center px-6 py-3 rounded-xl border-2" style="background-color: #e0f7fa; border-color: #00828E;">
                            <span class="text-4xl font-black" style="color: #00828E;">{{ $extensionMinutes }}</span>
                            <span class="block text-sm font-bold" style="color: #006064;">{{ __('tasks.minute') }}</span>
                        </div>
                        <button wire:click="incrementExtensionMinutes"
                            class="w-12 h-12 text-black rounded-full text-xl font-bold transition shadow border-2"
                            style="background-color: #b2ebf2; border-color: #00828E;"
                            onmouseover="this.style.backgroundColor='#80deea'"
                            onmouseout="this.style.backgroundColor='#b2ebf2'">
                            +
                        </button>
                    </div>
                </div>

                {{-- Reason --}}
                <div>
                    <label class="block text-sm font-bold text-black mb-2">
                        <i class="fa-solid fa-comment-dots" style="color: #00828E;"></i>
                        سبب طلب التمديد <span class="text-red-600 font-bold">*</span>
                    </label>
                    <textarea wire:model.live="extensionReason"
                        rows="4"
                        placeholder="اكتب سبب طلب تمديد الوقت بالتفصيل..."
                        class="w-full px-4 py-3 border-2 border-gray-400 rounded-xl transition resize-none text-black bg-gray-50 placeholder-gray-500 focus:border-[#00828E] focus:ring focus:ring-[#00828E]/20"></textarea>
                    @error('extensionReason')
                    <p class="text-xs text-red-600 mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Info --}}
                <div class="rounded-xl p-4 border-2" style="background-color: #e0f7fa; border-color: #00828E;">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-info-circle text-lg mt-0.5" style="color: #00828E;"></i>
                        <p class="text-sm font-bold" style="color: #004d40;">
                            سيتم إرسال هذا الطلب إلى مديرك أو قسم الموارد البشرية للمراجعة والموافقة.
                            ستتلقى إشعاراً عند الموافقة أو الرفض.
                        </p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-3 pt-2">
                    <button wire:click="closeExtensionModal"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-black py-3 rounded-xl font-bold transition shadow">
                        إلغاء
                    </button>
                    <button wire:click="requestTimeExtension"
                        class="flex-1 text-black py-3 rounded-xl font-bold transition shadow-lg border-2"
                        style="background-color: #b2ebf2; border-color: #00828E;"
                        onmouseover="this.style.backgroundColor='#80deea'"
                        onmouseout="this.style.backgroundColor='#b2ebf2'">
                        <i class="fa-solid fa-paper-plane" style="color: #00828E;"></i> إرسال الطلب
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif


    {{-- Create Task Modal --}}
    @if($showCreateModal)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/70" wire:click="closeCreateModal"></div>

        {{-- Modal Content --}}
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden z-10">
            {{-- Header --}}
            <div class="p-5 border-b border-gray-200" style="background-color: #0A6270;">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-plus-circle text-2xl text-white"></i>
                        <h3 class="text-xl font-bold text-white">{{ __('tasks.add_task') }}</h3>
                    </div>
                    <button wire:click="closeCreateModal" class="text-white hover:text-gray-200 transition">
                        <i class="fa-solid fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div class="p-6 space-y-5 bg-white max-h-[70vh] overflow-y-auto">
                {{-- Title --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.task_title') }} <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="taskTitle" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]" placeholder="{{ __('tasks.enter_task_title') }}">
                    @error('taskTitle') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.description') }}</label>
                    <textarea wire:model="taskDescription" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]" placeholder="{{ __('tasks.enter_description') }}"></textarea>
                    @error('taskDescription') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Priority & Due Date --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.priority') }} <span class="text-red-500">*</span></label>
                        <select wire:model="taskPriority" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]">
                            <option value="low">{{ __('tasks.low') }}</option>
                            <option value="medium">{{ __('tasks.medium') }}</option>
                            <option value="high">{{ __('tasks.high') }}</option>
                            <option value="urgent">{{ __('tasks.urgent') }}</option>
                        </select>
                        @error('taskPriority') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.due_date') }} <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="taskDueDate" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]">
                        @error('taskDueDate') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Assign To --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.assign_to') }} <span class="text-red-500">*</span></label>
                    <select wire:model="taskAssignedTo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]">
                        <option value="">{{ __('tasks.select_employee') }}</option>
                        @foreach(\App\Models\User::where('company_id', auth()->user()->company_id)->orderBy('name')->get() as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('taskAssignedTo') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Subtasks --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-list-check text-[#0A6270]"></i>
                        المهام الفرعية
                        <span class="text-gray-400 font-normal text-xs">(اختياري)</span>
                    </label>

                    {{-- Subtask List --}}
                    @if(count($createSubtasks) > 0)
                    <div class="space-y-2 mb-3 max-h-40 overflow-y-auto">
                        @foreach($createSubtasks as $index => $sub)
                        <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-lg border border-gray-200 group">
                            <div class="w-5 h-5 rounded border-2 border-gray-300 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs text-gray-400 font-bold">{{ $index + 1 }}</span>
                            </div>
                            <span class="flex-1 text-sm text-gray-700">{{ $sub['title'] }}</span>
                            <button wire:click="removeCreateSubtask({{ $index }})"
                                class="text-red-400 hover:text-red-600 transition opacity-50 group-hover:opacity-100">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    {{-- Add Subtask Input --}}
                    <div class="flex gap-2">
                        <input type="text"
                            wire:model="newCreateSubtaskTitle"
                            wire:keydown.enter="addCreateSubtask"
                            placeholder="أضف مهمة فرعية..."
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:border-[#0A6270] focus:ring focus:ring-teal-200">
                        <button wire:click="addCreateSubtask"
                            class="px-4 py-2 rounded-lg text-sm font-bold text-white transition hover:opacity-90" style="background-color: #0A6270;">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                    @if(count($createSubtasks) > 0)
                    <p class="text-xs text-gray-400 mt-1.5">
                        <i class="fa-solid fa-info-circle text-[#0A6270]"></i>
                        {{ count($createSubtasks) }} مهمة فرعية ستتم إضافتها
                    </p>
                    @endif
                </div>
            </div>

            {{-- Footer --}}
            <div class="p-5 border-t border-gray-200 bg-gray-50 flex justify-end gap-3">
                <button wire:click="closeCreateModal" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300 transition">
                    {{ __('tasks.cancel') }}
                </button>
                <button wire:click="createTask" class="px-6 py-2 text-white rounded-lg font-bold hover:opacity-90 transition" style="background-color: #0A6270;">
                    <i class="fa-solid fa-check mr-2"></i>
                    {{ __('tasks.create') }}
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Edit Task Modal --}}
    @if($showEditModal)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/70" wire:click="closeEditModal"></div>

        {{-- Modal Content --}}
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden z-10">
            {{-- Header --}}
            <div class="p-5 border-b border-gray-200" style="background-color: #0A6270;">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-pen text-2xl text-white"></i>
                        <h3 class="text-xl font-bold text-white">{{ __('tasks.edit_task') }}</h3>
                    </div>
                    <button wire:click="closeEditModal" class="text-white hover:text-gray-200 transition">
                        <i class="fa-solid fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div class="p-6 space-y-5 bg-white max-h-[70vh] overflow-y-auto">
                {{-- Title --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.task_title') }} <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="taskTitle" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]" placeholder="{{ __('tasks.enter_task_title') }}">
                    @error('taskTitle') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.description') }}</label>
                    <textarea wire:model="taskDescription" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]" placeholder="{{ __('tasks.enter_description') }}"></textarea>
                    @error('taskDescription') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Priority & Due Date --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.priority') }} <span class="text-red-500">*</span></label>
                        <select wire:model="taskPriority" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]">
                            <option value="low">{{ __('tasks.low') }}</option>
                            <option value="medium">{{ __('tasks.medium') }}</option>
                            <option value="high">{{ __('tasks.high') }}</option>
                            <option value="urgent">{{ __('tasks.urgent') }}</option>
                        </select>
                        @error('taskPriority') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.due_date') }} <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="taskDueDate" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]">
                        @error('taskDueDate') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Assign To --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('tasks.assign_to') }} <span class="text-red-500">*</span></label>
                    <select wire:model="taskAssignedTo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#0A6270]">
                        <option value="">{{ __('tasks.select_employee') }}</option>
                        @foreach(\App\Models\User::where('company_id', auth()->user()->company_id)->orderBy('name')->get() as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('taskAssignedTo') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Subtasks --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fa-solid fa-list-check text-[#0A6270]"></i>
                        المهام الفرعية
                    </label>

                    {{-- Subtask List --}}
                    @if(count($editSubtasks) > 0)
                    <div class="space-y-2 mb-3 max-h-40 overflow-y-auto">
                        @foreach($editSubtasks as $index => $sub)
                        <div class="flex items-center gap-3 p-3 rounded-lg border group {{ $sub['is_new'] ?? false ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' }}">
                            <div class="w-5 h-5 rounded border-2 {{ $sub['is_new'] ?? false ? 'border-green-400' : 'border-gray-300' }} flex items-center justify-center flex-shrink-0">
                                @if($sub['is_new'] ?? false)
                                <i class="fa-solid fa-plus text-green-400" style="font-size: 8px;"></i>
                                @else
                                <span class="text-xs text-gray-400 font-bold">{{ $index + 1 }}</span>
                                @endif
                            </div>
                            <span class="flex-1 text-sm text-gray-700">{{ $sub['title'] }}</span>
                            <button wire:click="removeEditSubtask({{ $index }})"
                                class="text-red-400 hover:text-red-600 transition opacity-50 group-hover:opacity-100">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-400 mb-3 text-center py-3 bg-gray-50 rounded-lg">
                        <i class="fa-solid fa-clipboard-list"></i> لا توجد مهام فرعية
                    </p>
                    @endif

                    {{-- Add Subtask Input --}}
                    <div class="flex gap-2">
                        <input type="text"
                            wire:model="newEditSubtaskTitle"
                            wire:keydown.enter="addEditSubtask"
                            placeholder="أضف مهمة فرعية..."
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:border-[#0A6270] focus:ring focus:ring-teal-200">
                        <button wire:click="addEditSubtask"
                            class="px-4 py-2 rounded-lg text-sm font-bold text-white transition hover:opacity-90" style="background-color: #0A6270;">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="p-5 border-t border-gray-200 bg-gray-50 flex justify-end gap-3">
                <button wire:click="closeEditModal" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300 transition">
                    {{ __('tasks.cancel') }}
                </button>
                <button wire:click="updateTask" class="px-6 py-2 text-white rounded-lg font-bold hover:opacity-90 transition" style="background-color: #0A6270;">
                    <i class="fa-solid fa-check mr-2"></i>
                    {{ __('tasks.update') }}
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if($showDeleteModal && $taskToDelete)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeDeleteModal"></div>

        {{-- Modal --}}
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden animate-fade-in-up">
            {{-- Header --}}
            <div class="p-6 text-center border-b border-gray-200">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-trash text-3xl text-red-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ __('tasks.delete_confirmation_title') }}</h3>
                <p class="text-gray-600">{{ __('tasks.delete_confirmation_message') }}</p>
            </div>

            {{-- Body --}}
            <div class="p-6 bg-gray-50">
                <div class="bg-white rounded-lg p-4 border border-gray-200 mb-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-clipboard-list text-red-600"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800 mb-1">{{ $taskToDelete->title }}</h4>
                            <p class="text-sm text-gray-500">{{ Str::limit($taskToDelete->description, 80) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-red-600 mt-0.5"></i>
                        <div class="text-sm text-red-800">
                            <p class="font-bold mb-1">{{ __('tasks.delete_warning') }}</p>
                            <p>{{ __('tasks.delete_warning_details') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="p-6 border-t border-gray-200 flex justify-end gap-3">
                <button wire:click="closeDeleteModal" class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300 transition">
                    <i class="fa-solid fa-times mr-2"></i>
                    {{ __('tasks.cancel') }}
                </button>
                <button wire:click="deleteTask" class="px-6 py-2.5 bg-red-600 text-white rounded-lg font-bold hover:bg-red-700 transition">
                    <i class="fa-solid fa-trash mr-2"></i>
                    {{ __('tasks.delete') }}
                </button>
            </div>
        </div>
    </div>
    @endif

</div>
