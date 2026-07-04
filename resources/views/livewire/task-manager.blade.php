<div id="task-manager-component" x-data="{ collapsedGroups: [] }">
    <style>
        @media (min-width: 1024px) {
            .kanban-column {
                height: calc(100vh - 290px) !important;
                min-height: 450px !important;
            }
        }
        @media (max-width: 1023px) {
            .kanban-column {
                height: 520px !important;
            }
        }
        /* Customize drop zone to fill height and handle overflow scrolling */
        .kanban-drop-zone {
            overflow-y: auto !important;
            flex: 1 1 0% !important;
        }
        /* Customize the scrollbar to be modern and minimal */
        .kanban-drop-zone::-webkit-scrollbar {
            width: 6px;
        }
        .kanban-drop-zone::-webkit-scrollbar-track {
            background: transparent;
        }
        .kanban-drop-zone::-webkit-scrollbar-thumb {
            background: rgba(0, 131, 143, 0.2);
            border-radius: 9999px;
        }
        .kanban-drop-zone::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 131, 143, 0.4);
        }
    </style>

    {{-- Flash Messages --}}
    @if (session()->has('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2 text-sm">
        <i class="fa-solid fa-check-circle"></i> <span>{{ session('success') }}</span>
    </div>
    @endif
    @if (session()->has('error'))
    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2 text-sm">
        <i class="fa-solid fa-exclamation-circle"></i> <span>{{ session('error') }}</span>
    </div>
    @endif

    <div class="flex gap-4 items-start">
        {{-- === LEFT SIDEBAR === --}}
        <div class="task-sidebar hidden lg:block w-56 shrink-0 space-y-1">
            {{-- Scope Filters --}}
            <div class="space-y-0.5 mb-3">
                <button wire:click="setScope('all')" class="task-nav-item w-full {{ $scope === 'all' ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group w-5 text-center"></i>
                    <span class="flex-1 text-right">{{ __('tasks.all_tasks') }}</span>
                    <span class="task-nav-count num-font">{{ $stats['total'] }}</span>
                </button>
                @if($isHR)
                <button wire:click="setScope('my')" class="task-nav-item w-full {{ $scope === 'my' ? 'active' : '' }}">
                    <i class="fa-solid fa-user w-5 text-center"></i>
                    <span class="flex-1 text-right">{{ __('tasks.my_tasks') }}</span>
                    <span class="task-nav-count num-font">{{ $stats['my'] }}</span>
                </button>
                @endif
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-100 my-3"></div>

            {{-- Status Section --}}
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-1.5">{{ __('tasks.status') }}</div>
            <div class="space-y-0.5 mb-3">
                @foreach(['todo' => 'fa-regular fa-circle text-gray-400', 'in_progress' => 'fa-solid fa-spinner text-blue-500', 'review' => 'fa-solid fa-eye text-yellow-500', 'done' => 'fa-solid fa-check text-emerald-500'] as $st => $icon)
                <button wire:click="setFilter('status', '{{ $st }}')" class="task-nav-item w-full {{ $filterStatus === $st ? 'active' : '' }}">
                    <i class="{{ $icon }} w-5 text-center text-xs"></i>
                    <span class="flex-1 text-right">{{ __('tasks.' . $st) }}</span>
                    <span class="task-nav-count num-font">{{ $stats[$st] }}</span>
                </button>
                @endforeach
            </div>

            {{-- Divider --}}
            <div class="border-t border-gray-100 my-3"></div>

            {{-- Priority Section --}}
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-1.5">{{ __('tasks.priority') }}</div>
            <div class="space-y-0.5">
                @foreach(['urgent' => 'text-red-500', 'high' => 'text-orange-500', 'medium' => 'text-yellow-500', 'low' => 'text-blue-400'] as $pr => $color)
                <button wire:click="setFilter('priority', '{{ $pr }}')" class="task-nav-item w-full {{ $filterPriority === $pr ? 'active' : '' }}">
                    <i class="fa-solid fa-circle text-[6px] {{ $color }} w-5 text-center"></i>
                    <span class="flex-1 text-right">{{ __('tasks.' . $pr) }}</span>
                    <span class="task-nav-count num-font">{{ $priorityCounts[$pr] }}</span>
                </button>
                @endforeach
            </div>

            @if($filterStatus !== 'all' || $filterPriority !== 'all' || $scope !== 'all')
            <div class="border-t border-gray-100 my-3"></div>
            <button wire:click="setScope('all'); $set('filterStatus', 'all'); $set('filterPriority', 'all')"
                class="task-nav-item w-full text-red-500 hover:bg-red-50">
                <i class="fa-solid fa-rotate-left w-5 text-center"></i>
                <span class="flex-1 text-right">{{ __('tasks.clear_all') }}</span>
            </button>
            @endif
        </div>

        {{-- Mobile sidebar toggle --}}
        <div class="lg:hidden fixed bottom-20 {{ app()->getLocale() === 'ar' ? 'right-4' : 'left-4' }} z-30">
            <button x-data @click="$refs.mobileSidebar.classList.toggle('open')"
                class="w-12 h-12 bg-[#00838f] text-white rounded-full shadow-lg flex items-center justify-center hover:bg-[#006064] transition">
                <i class="fa-solid fa-sliders-h"></i>
            </button>
        </div>
        <div x-ref="mobileSidebar" class="task-mobile-sidebar fixed inset-0 z-50 hidden [&.open]:flex" @click.self="$el.classList.remove('open')">
            <div class="w-64 bg-white h-full shadow-2xl p-4 overflow-y-auto {{ app()->getLocale() === 'ar' ? 'ml-auto' : 'mr-auto' }}">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-800">{{ __('tasks.filters') }}</h3>
                    <button @click="$refs.mobileSidebar.classList.remove('open')" class="text-gray-500 hover:text-gray-700"><i class="fa-solid fa-times"></i></button>
                </div>
                {{-- Same nav items --}}
                <div class="space-y-0.5 mb-3">
                    <button wire:click="setScope('all')" class="task-nav-item w-full {{ $scope === 'all' ? 'active' : '' }}">
                        <i class="fa-solid fa-layer-group w-5 text-center"></i>
                        <span class="flex-1 text-right">{{ __('tasks.all_tasks') }}</span>
                        <span class="task-nav-count num-font">{{ $stats['total'] }}</span>
                    </button>
                    @if($isHR)
                    <button wire:click="setScope('my')" class="task-nav-item w-full {{ $scope === 'my' ? 'active' : '' }}">
                        <i class="fa-solid fa-user w-5 text-center"></i>
                        <span class="flex-1 text-right">{{ __('tasks.my_tasks') }}</span>
                        <span class="task-nav-count num-font">{{ $stats['my'] }}</span>
                    </button>
                    @endif
                </div>
                <div class="border-t border-gray-100 my-3"></div>
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-1.5">{{ __('tasks.status') }}</div>
                <div class="space-y-0.5 mb-3">
                    @foreach(['todo' => 'fa-regular fa-circle text-gray-400', 'in_progress' => 'fa-solid fa-spinner text-blue-500', 'review' => 'fa-solid fa-eye text-yellow-500', 'done' => 'fa-solid fa-check text-emerald-500'] as $st => $icon)
                    <button wire:click="setFilter('status', '{{ $st }}'); $refs.mobileSidebar.classList.remove('open')" class="task-nav-item w-full {{ $filterStatus === $st ? 'active' : '' }}">
                        <i class="{{ $icon }} w-5 text-center text-xs"></i>
                        <span class="flex-1 text-right">{{ __('tasks.' . $st) }}</span>
                        <span class="task-nav-count num-font">{{ $stats[$st] }}</span>
                    </button>
                    @endforeach
                </div>
                <div class="border-t border-gray-100 my-3"></div>
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-1.5">{{ __('tasks.priority') }}</div>
                <div class="space-y-0.5">
                    @foreach(['urgent' => 'text-red-500', 'high' => 'text-orange-500', 'medium' => 'text-yellow-500', 'low' => 'text-blue-400'] as $pr => $color)
                    <button wire:click="setFilter('priority', '{{ $pr }}'); $refs.mobileSidebar.classList.remove('open')" class="task-nav-item w-full {{ $filterPriority === $pr ? 'active' : '' }}">
                        <i class="fa-solid fa-circle text-[6px] {{ $color }} w-5 text-center"></i>
                        <span class="flex-1 text-right">{{ __('tasks.' . $pr) }}</span>
                        <span class="task-nav-count num-font">{{ $priorityCounts[$pr] }}</span>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- === MAIN CONTENT === --}}
        <div class="flex-1 min-w-0">
            {{-- Toolbar --}}
            <div class="bg-white rounded-xl border border-gray-100 mb-3">
                <div class="px-3 py-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="flex-1 min-w-[160px] max-w-sm">
                            <div class="relative">
                                <i class="fa-solid fa-search absolute {{ app()->getLocale() === 'ar' ? 'right-3' : 'left-3' }} top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                <input type="text" wire:model.live.debounce.300ms="searchTerm" placeholder="{{ __('tasks.search_tasks') }}"
                                    class="w-full {{ app()->getLocale() === 'ar' ? 'pr-8 pl-3' : 'pl-8 pr-3' }} py-1.5 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:bg-white focus:border-[#00838f] focus:ring-1 focus:ring-[#00838f]/20 transition">
                            </div>
                        </div>

                        {{-- Group By --}}
                        <select wire:model.live="groupBy" class="bg-gray-50 border border-gray-200 text-gray-600 text-xs rounded-lg px-2.5 py-1.5 focus:outline-none focus:border-[#00838f]">
                            <option value="status">{{ __('tasks.group_by_status') }}</option>
                            <option value="priority">{{ __('tasks.group_by_priority') }}</option>
                            <option value="due_date">{{ __('tasks.group_by_due_date') }}</option>
                            <option value="none">{{ __('tasks.no_grouping') }}</option>
                        </select>

                        {{-- View Toggle --}}
                        <div class="flex items-center bg-gray-100 rounded-lg p-0.5 gap-0.5">
                            <button wire:click="$set('viewMode', 'list')" class="px-3 py-1.5 text-xs font-bold rounded-md transition flex items-center gap-1.5 {{ $viewMode === 'list' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
                                <i class="fa-solid fa-list"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'قائمة' : 'List' }}</span>
                            </button>
                            <button wire:click="$set('viewMode', 'board')" class="px-3 py-1.5 text-xs font-bold rounded-md transition flex items-center gap-1.5 {{ $viewMode === 'board' ? 'bg-white text-[#00838f] shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
                                <i class="fa-solid fa-columns"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'لوحة' : 'Board' }}</span>
                            </button>
                        </div>

                        {{-- New Task --}}
                        @if($isHR)
                        <button wire:click="openCreateModal" class="bg-[#00838f] hover:bg-[#006064] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fa-solid fa-plus"></i> {{ __('tasks.add_task') }}
                        </button>
                        <button wire:click="openAutoDistributeModal" class="bg-white border border-[#00838f]/20 hover:border-[#00838f]/40 text-[#00838f] px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fa-solid fa-shuffle"></i> توزيع تلقائي
                        </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- === LIST VIEW WITH GROUPING === --}}
            @if($viewMode === 'list')
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                @forelse($groupedTasks as $group)
                <div x-data="{ open: !collapsedGroups.includes('{{ $group['key'] }}') }" class="task-group">
                    {{-- Group Header (collapsible) --}}
                    <button @click="open = !open; if(!open) collapsedGroups.push('{{ $group['key'] }}'); else collapsedGroups = collapsedGroups.filter(g => g !== '{{ $group['key'] }}')"
                        class="task-group-header w-full flex items-center gap-2 px-4 py-2.5 border-b border-gray-50 hover:bg-gray-50/50 transition text-xs font-bold text-gray-500 uppercase tracking-wider">
                        <i class="fa-solid fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} text-[10px] transition-transform duration-200" x-bind:class="open ? 'rotate-0' : '{{ app()->getLocale() === 'ar' ? '-rotate-90' : 'rotate-90' }}'"></i>
                        <span>{{ $group['label'] }}</span>
                        <span class="ml-auto text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full num-font font-bold">{{ $group['tasks']->count() }}</span>
                    </button>

                    {{-- Tasks --}}
                    <div x-show="open" x-collapse.duration.200ms class="sortable-list" {!! $groupBy === 'status' ? 'ondragover="handleTaskDragOver(event)" ondragleave="handleTaskDragLeave(event)" ondrop="handleTaskDrop(event, \''.$group['key'].'\')"' : '' !!}>
                        @foreach($group['tasks'] as $task)
                        @php
                            $priorityColor = match($task->priority) { 'urgent' => 'border-r-red-500', 'high' => 'border-r-orange-500', 'medium' => 'border-r-yellow-500', default => 'border-r-blue-400' };
                            $statusBadge = match($task->status) { 'todo' => 'bg-gray-100 text-gray-600', 'in_progress' => 'bg-blue-50 text-blue-600', 'review' => 'bg-yellow-50 text-yellow-700', 'done' => 'bg-emerald-50 text-emerald-600' };
                            $isOverdue = $task->due_date && $task->due_date->isPast() && $task->status !== 'done';
                            $isDueToday = $task->due_date && $task->due_date->isToday();
                            $subComp = $task->subtasks->where('is_completed', true)->count();
                            $subTotal = $task->subtasks->count();
                            $progress = $task->progress ?? 0;
                            $progressColor = $progress === 100 ? 'bg-emerald-500' : ($progress >= 67 ? 'bg-blue-500' : ($progress >= 34 ? 'bg-orange-400' : 'bg-red-400'));
                            $totalSec = max(0, (int) ($task->total_time_seconds ?? 0));
                            $estSec = max(0, (int) round(((float) ($task->estimated_hours ?? 0)) * 3600));
                        @endphp
                        <div wire:key="task-{{ $task->id }}"
                            data-task-id="{{ $task->id }}"
                            draggable="true"
                            ondragstart="handleTaskDragStart(event)"
                            ondragend="handleTaskDragEnd(event)"
                            class="task-row group relative flex items-start gap-3 px-4 py-3 border-b border-gray-50 hover:bg-[#f8fbfc] transition cursor-grab active:cursor-grabbing"
                            wire:click="openTaskPanel({{ $task->id }})">
                            {{-- Priority left border --}}
                            <div class="absolute {{ app()->getLocale() === 'ar' ? 'right-0' : 'left-0' }} top-2 bottom-2 w-[3px] rounded-full {{ $priorityColor }}"></div>

                            <div class="flex items-start gap-2 ps-1 w-full">
                                {{-- Drag Handle --}}
                                <div class="drag-handle mt-1" onclick="event.stopPropagation()" title="{{ __('tasks.drag_to_reorder') }}">
                                    <div class="drag-dots">
                                        <div class="drag-dots-row"><span></span><span></span></div>
                                        <div class="drag-dots-row"><span></span><span></span></div>
                                        <div class="drag-dots-row"><span></span><span></span></div>
                                    </div>
                                </div>

                                {{-- Checkbox --}}
                                <button wire:click.stop="toggleComplete({{ $task->id }})"
                                    class="mt-0.5 w-[18px] h-[18px] rounded-full border-2 flex items-center justify-center shrink-0 transition-all duration-200
                                    {{ $task->status === 'done' ? 'bg-emerald-500 border-emerald-500 text-white scale-110' : 'border-gray-300 hover:border-[#00838f] hover:scale-110' }}">
                                    @if($task->status === 'done')<i class="fa-solid fa-check text-[9px]"></i>@endif
                                </button>

                                {{-- Content --}}
                                <div class="flex-1 min-w-0">
                                    {{-- Row 1: Title + badges --}}
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-sm leading-snug {{ $task->status === 'done' ? 'line-through text-gray-400' : 'font-medium text-gray-800' }}">
                                            {{ is_array($task->title) ? ($task->title[app()->getLocale()] ?? collect($task->title)->first()) : $task->title }}
                                        </span>
                                        @if($subTotal > 0)
                                        <span class="text-[10px] text-gray-400 num-font">({{ $subComp }}/{{ $subTotal }})</span>
                                        @endif
                                        @if($task->timer_running)
                                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse" title="{{ __('tasks.timer_running') }}"></span>
                                        @endif
                                    </div>

                                    {{-- Row 2: Meta + progress --}}
                                    <div class="flex items-center gap-3 mt-1.5 flex-wrap">
                                        {{-- Progress bar --}}
                                        @if($progress > 0)
                                        <div class="flex items-center gap-1.5 min-w-[80px]">
                                            <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full transition-all duration-500 {{ $progressColor }}" style="width: {{ $progress }}%"></div>
                                            </div>
                                            <span class="text-[10px] text-gray-500 num-font font-medium">{{ $progress }}%</span>
                                        </div>
                                        @endif

                                        {{-- Due date --}}
                                        @if($task->due_date)
                                        <span class="text-[11px] flex items-center gap-1 {{ $isOverdue ? 'text-red-500 font-semibold' : ($isDueToday ? 'text-orange-500 font-semibold' : 'text-gray-400') }} num-font">
                                            <i class="fa-regular fa-calendar text-[9px]"></i>
                                            {{ $task->due_date->format('d M') }}
                                        </span>
                                        @endif

                                        {{-- Assignee --}}
                                        @if($task->assignedTo)
                                        <span class="text-[11px] text-gray-500 flex items-center gap-1">
                                            <i class="fa-regular fa-user text-[9px]"></i>
                                            <span class="truncate max-w-[70px]">{{ $task->assignedTo->name }}</span>
                                        </span>
                                        @endif

                                        {{-- Estimated time --}}
                                        @if($estSec > 0)
                                        <span class="text-[11px] text-gray-400 num-font flex items-center gap-1">
                                            <i class="fa-regular fa-clock text-[9px]"></i>
                                            {{ sprintf('%02d:%02d', floor($estSec / 3600), floor(($estSec % 3600) / 60)) }}h
                                        </span>
                                        @endif

                                        {{-- Status badge --}}
                                        <span class="text-[10px] font-medium px-2 py-0.5 rounded-full {{ $statusBadge }}">
                                            {{ __('tasks.' . $task->status) }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Hover Actions --}}
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition shrink-0 mt-0.5" onclick="event.stopPropagation()">
                                    @if($task->timer_running && (int) $task->assigned_to === (int) auth()->id())
                                    <button wire:click="pauseTaskById({{ $task->id }})" class="w-7 h-7 flex items-center justify-center rounded-lg text-amber-600 hover:bg-amber-50 transition" title="{{ __('tasks.pause_timer') }}">
                                        <i class="fa-solid fa-pause text-[10px]"></i>
                                    </button>
                                    @endif
                                    @if($isHR)
                                    <button wire:click="openEditModal({{ $task->id }})" class="w-7 h-7 flex items-center justify-center rounded-lg text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition" title="{{ __('tasks.edit') }}">
                                        <i class="fa-solid fa-pen text-[10px]"></i>
                                    </button>
                                    <button wire:click="confirmDeleteTask({{ $task->id }})" class="w-7 h-7 flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition" title="{{ __('tasks.delete') }}">
                                        <i class="fa-solid fa-trash text-[10px]"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @empty
                <div class="text-center py-16 px-4">
                    <div class="w-14 h-14 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-inbox text-xl text-gray-300"></i>
                    </div>
                    <p class="text-gray-500 font-medium text-sm">{{ __('tasks.no_tasks') }}</p>
                </div>
                @endforelse

                {{-- Quick Add --}}
                @if($isHR)
                <div class="border-t border-gray-100">
                    @if($quickAddShow)
                    <div class="px-4 py-3 bg-gray-50/50 space-y-2" @click.away="$wire.quickAddToggle()">
                        <input type="text" wire:model="quickAddTitle" wire:keydown.enter="quickCreateTask" wire:keydown.escape="quickAddToggle"
                            placeholder="{{ __('tasks.quick_add_placeholder') }}"
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-[#00838f] focus:ring-1 focus:ring-[#00838f]/20"
                            autofocus>
                        <div class="flex items-center gap-2">
                            <select wire:model="quickAddPriority" class="text-xs border border-gray-200 rounded-lg px-2 py-1.5">
                                <option value="low">{{ __('tasks.low') }}</option>
                                <option value="medium">{{ __('tasks.medium') }}</option>
                                <option value="high">{{ __('tasks.high') }}</option>
                                <option value="urgent">{{ __('tasks.urgent') }}</option>
                            </select>
                            <input type="date" wire:model="quickAddDueDate" class="text-xs border border-gray-200 rounded-lg px-2 py-1.5">
                            <select wire:model="quickAddAssignedTo" class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 max-w-[120px]">
                                <option value="">{{ __('tasks.select_employee') }}</option>
                                @foreach(\App\Models\User::where('company_id', auth()->user()->company_id)->orderBy('name')->get() as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                            <button wire:click="quickCreateTask" class="px-3 py-1.5 bg-[#00838f] text-white text-xs font-bold rounded-lg hover:bg-[#006064] transition">
                                <i class="fa-solid fa-plus"></i> {{ __('tasks.add') }}
                            </button>
                            <button wire:click="quickAddToggle" class="px-3 py-1.5 bg-gray-200 text-gray-600 text-xs rounded-lg hover:bg-gray-300 transition">
                                <i class="fa-solid fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @else
                    <button wire:click="quickAddToggle" class="w-full px-4 py-2.5 text-sm text-gray-500 hover:text-[#00838f] hover:bg-gray-50 transition flex items-center gap-2 font-medium border-t border-gray-100">
                        <i class="fa-solid fa-plus-circle"></i>
                        {{ __('tasks.quick_add') }}
                    </button>
                    @endif
                </div>
                @endif
            </div>

            {{-- === BOARD VIEW (Kanban) === --}}
            @elseif($viewMode === 'board')
            <div class="mb-3 flex items-center justify-between">
                <p class="text-[11px] text-gray-500 font-medium flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full border border-gray-100 shadow-sm">
                    <i class="fa-regular fa-flag"></i>
                    {{ app()->getLocale() === 'ar' ? 'نصيحة: اسحب البطاقات وأفلتها بين الأعمدة لتغيير حالة المهمة.' : 'Tip: Drag and drop cards between columns to change task status.' }}
                </p>
            </div>

            <div class="kanban-board grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pb-4">
                @php
                    $boardStatuses = [
                        'todo' => ['label' => __('tasks.todo'), 'dotColor' => 'bg-slate-500', 'borderColor' => 'border-slate-200', 'textColor' => 'text-slate-700', 'dashedBorderColor' => 'border-slate-300'],
                        'in_progress' => ['label' => __('tasks.in_progress'), 'dotColor' => 'bg-blue-500', 'borderColor' => 'border-blue-200', 'textColor' => 'text-blue-700', 'dashedBorderColor' => 'border-blue-300'],
                        'review' => ['label' => __('tasks.review'), 'dotColor' => 'bg-amber-500', 'borderColor' => 'border-amber-200', 'textColor' => 'text-amber-700', 'dashedBorderColor' => 'border-amber-300'],
                        'done' => ['label' => __('tasks.done'), 'dotColor' => 'bg-emerald-500', 'borderColor' => 'border-emerald-200', 'textColor' => 'text-emerald-700', 'dashedBorderColor' => 'border-emerald-300'],
                    ];
                @endphp

                @foreach($boardStatuses as $st => $cfg)
                <div class="kanban-column bg-white rounded-2xl border {{ $cfg['borderColor'] }} overflow-hidden flex flex-col h-[calc(100vh-180px)] min-h-[500px]">
                    {{-- Column Header --}}
                    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between bg-white shrink-0">
                        {{-- Left actions (ellipsis, plus) --}}
                        <div class="flex items-center gap-3 text-gray-400">
                            <button class="hover:text-gray-600 transition" title="More options"><i class="fa-solid fa-ellipsis"></i></button>
                            <button wire:click="openCreateModal" class="hover:text-gray-600 transition" title="Add Task"><i class="fa-solid fa-plus"></i></button>
                        </div>

                        {{-- Right title and dot --}}
                        <div class="flex items-center gap-2" dir="rtl">
                            <span class="w-2.5 h-2.5 rounded-full {{ $cfg['dotColor'] }}"></span>
                            <h3 class="font-bold {{ $cfg['textColor'] }} text-sm">{{ $cfg['label'] }}</h3>
                            <span class="w-6 h-6 flex items-center justify-center rounded-full bg-gray-50 border border-gray-100 text-[11px] font-bold text-gray-500 num-font mr-1 shadow-sm">{{ ($boardTasks[$st] ?? collect())->count() }}</span>
                        </div>
                    </div>

                    {{-- Drop Zone & Cards --}}
                    <div class="kanban-drop-zone p-3 flex-1 overflow-y-auto bg-white" data-kanban-col="{{ $st }}" ondragover="handleTaskDragOver(event)" ondragleave="handleTaskDragLeave(event)" ondrop="handleTaskDrop(event, '{{ $st }}')">
                        @forelse(($boardTasks[$st] ?? collect()) as $task)
                        @php
                            $priorityStyle = match($task->priority) {
                                'urgent' => 'bg-red-500 text-white border-transparent',
                                'high' => 'bg-red-50 text-red-600 border-red-100',
                                'medium' => 'bg-amber-50 text-amber-600 border-amber-100',
                                default => 'bg-slate-50 text-slate-600 border-slate-200'
                            };
                            $pct = $task->progress ?? 0;
                            $progressColorClass = $pct === 100 ? 'bg-emerald-500' : ($pct >= 67 ? 'bg-blue-500' : ($pct >= 34 ? 'bg-amber-500' : 'bg-red-500'));

                            // Generate Avatar color based on ID
                            $avatarColors = ['bg-blue-500', 'bg-emerald-500', 'bg-purple-500', 'bg-orange-500', 'bg-pink-500', 'bg-teal-500', 'bg-indigo-500'];
                            $avatarBg = $task->assignedTo ? $avatarColors[$task->assignedTo->id % count($avatarColors)] : 'bg-gray-400';
                            $avatarInitial = $task->assignedTo ? mb_substr($task->assignedTo->name, 0, 2) : '?';
                        @endphp

                        <div wire:key="bc-{{ $task->id }}" data-task-id="{{ $task->id }}" draggable="true" ondragstart="handleTaskDragStart(event)" ondragend="handleTaskDragEnd(event)" class="kanban-card bg-white rounded-[14px] border border-gray-100 p-4 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] hover:shadow-md hover:border-gray-300 transition-all cursor-grab active:cursor-grabbing mb-3" wire:click="openTaskPanel({{ $task->id }})">

                            {{-- Top Row: Priority (Left) & Title (Right) --}}
                            <div class="flex justify-between items-start mb-2 gap-3" dir="ltr">
                                <div class="shrink-0 pt-0.5 flex flex-col gap-1 items-start">
                                    <span class="px-2.5 py-1 text-[10px] rounded-[6px] font-bold border {{ $priorityStyle }}">
                                        {{ __('tasks.' . $task->priority) }}
                                    </span>
                                    @if(auth()->user() && auth()->user()->hasRole('admin'))
                                    <div class="flex items-center gap-1 mt-1">
                                        <button wire:click.stop="openEditModal({{ $task->id }})" class="w-6 h-6 flex items-center justify-center rounded bg-gray-50 hover:bg-blue-50 text-gray-400 hover:text-blue-600 transition" title="{{ __('tasks.edit') }}">
                                            <i class="fa-solid fa-pen text-[9px]"></i>
                                        </button>
                                        <button wire:click.stop="confirmDeleteTask({{ $task->id }})" class="w-6 h-6 flex items-center justify-center rounded bg-gray-50 hover:bg-red-50 text-gray-400 hover:text-red-500 transition" title="{{ __('tasks.delete') }}">
                                            <i class="fa-solid fa-trash text-[9px]"></i>
                                        </button>
                                    </div>
                                    @endif
                                </div>
                                <h4 class="font-bold text-sm text-gray-800 text-right leading-relaxed flex-1 overflow-hidden" dir="rtl">{{ is_array($task->title) ? ($task->title[app()->getLocale()] ?? collect($task->title)->first()) : $task->title }}</h4>
                            </div>

                            {{-- Middle Row: Description & Tag --}}
                            <div class="text-right mb-4 min-h-[40px]" dir="rtl">
                                <p class="text-[11px] text-gray-400 line-clamp-2 mb-2 font-medium leading-relaxed">{{ $task->description ?: 'لا يوجد وصف.' }}</p>
                                @if($task->category)
                                <span class="inline-block px-2.5 py-0.5 bg-gray-50 text-gray-500 rounded-md text-[10px] font-bold border border-gray-100 shadow-sm">#{{ ucfirst($task->category) }}</span>
                                @endif
                            </div>

                            {{-- Progress Bar --}}
                            <div class="mb-4">
                                <div class="flex justify-between items-center text-[10px] mb-1.5 text-gray-500 font-bold px-0.5" dir="ltr">
                                    <span class="num-font">{{ $pct }}%</span>
                                    <span>{{ app()->getLocale() === 'ar' ? 'التقدم' : 'Progress' }}</span>
                                </div>
                                <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $progressColorClass }} transition-all duration-500" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>

                            {{-- Bottom Row: Icons & Assignee --}}
                            <div class="flex justify-between items-center pt-3 border-t border-gray-50" dir="ltr">
                                {{-- Icons Left --}}
                                <div class="flex gap-3 text-gray-400 text-[10px] items-center">
                                    @if($task->due_date)
                                    <span class="flex items-center gap-1 {{ $task->due_date->isPast() && $task->status !== 'done' ? 'text-red-500' : '' }}" title="Due Date">
                                        <i class="fa-regular fa-calendar-alt text-[11px]"></i> <span class="num-font font-medium">{{ $task->due_date->format('M j') }}</span>
                                    </span>
                                    @endif
                                    <span class="flex items-center gap-1" title="Comments"><i class="fa-regular fa-comment-dots text-[11px]"></i> <span class="num-font font-medium">0</span></span>
                                    <span class="flex items-center gap-1" title="Attachments"><i class="fa-solid fa-paperclip text-[11px]"></i> <span class="num-font font-medium">0</span></span>
                                </div>

                                {{-- Assignee Right --}}
                                @if($task->assignedTo)
                                <div class="flex items-center gap-2 justify-end">
                                    <span class="text-[10px] text-gray-500 font-bold truncate max-w-[85px] text-right" title="{{ $task->assignedTo->name }}">{{ $task->assignedTo->name }}</span>
                                    <div class="w-6 h-6 rounded-full {{ $avatarBg }} text-white flex items-center justify-center text-[9px] font-bold uppercase shadow-sm shrink-0">
                                        {{ $avatarInitial }}
                                    </div>
                                </div>
                                @endif
                            </div>

                        </div>

                        @empty
                        {{-- Empty State Dropzone --}}
                        <div class="border-2 border-dashed {{ $cfg['dashedBorderColor'] }} bg-slate-50/50 rounded-xl h-36 flex flex-col items-center justify-center text-gray-400 gap-2.5 mx-1 mt-2">
                            <div class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center bg-white shadow-sm"><i class="fa-solid fa-plus text-xs"></i></div>
                            <span class="text-[11px] font-bold text-gray-400">{{ app()->getLocale() === 'ar' ? 'اسحب مهمة هنا أو أضف جديدة' : 'Drag task here or add new' }}</span>
                        </div>
                        @endforelse
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- === SIDE PANEL (Drawer) === --}}
    @if($showTaskPanel && $selectedTask)
    @php
        $pIcon = match($selectedTask->priority) { 'urgent' => 'fa-bolt', 'high' => 'fa-fire', 'medium' => 'fa-equals', default => 'fa-feather' };
        $estH = (float) ($selectedTask->estimated_hours ?? 0);
        $estS = (int) ($estH * 3600);
        $spentS = max(0, (int) ($selectedTask->total_time_seconds ?? 0));
        $dispS = max(0, (int) $timerSeconds);
        $remS = max(0, $estS - $dispS);
        $exc = $dispS >= $estS && $estS > 0;
        $excS = max(0, $dispS - $estS);
        $subComp = count(array_filter($subtasks, fn($s) => $s['is_completed']));
        $subTot = count($subtasks);
        $timePct = $estS > 0 ? min(100, round(($dispS / $estS) * 100)) : 0;
        $isAdmin = auth()->user() && auth()->user()->hasRole('admin');
    @endphp
    <div class="fixed inset-0 z-50 bg-black/20 backdrop-blur-sm" wire:click="closeTaskPanel"></div>
    <div class="task-panel fixed top-0 {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }} z-50 h-full w-full max-w-lg bg-white shadow-2xl overflow-hidden flex flex-col">
        {{-- Header --}}
        <div class="px-4 py-3.5 border-b border-gray-100 flex items-start justify-between gap-3 shrink-0">
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1.5 mb-1">
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $selectedTask->status === 'done' ? 'bg-emerald-50 text-emerald-600' : ($selectedTask->status === 'in_progress' ? 'bg-blue-50 text-blue-600' : ($selectedTask->status === 'review' ? 'bg-yellow-50 text-yellow-700' : 'bg-gray-100 text-gray-600')) }}">
                        {{ __('tasks.' . $selectedTask->status) }}
                    </span>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $selectedTask->priority === 'urgent' ? 'bg-red-50 text-red-600' : ($selectedTask->priority === 'high' ? 'bg-orange-50 text-orange-600' : ($selectedTask->priority === 'medium' ? 'bg-yellow-50 text-yellow-600' : 'bg-blue-50 text-blue-500')) }}">
                        {{ __('tasks.' . $selectedTask->priority) }}
                    </span>
                </div>
                <h2 class="text-base font-bold text-gray-800 break-words">{{ $selectedTask->title }}</h2>
            </div>
            <div class="flex flex-col gap-2 shrink-0 items-end">
                <button wire:click="closeTaskPanel" class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500 hover:text-gray-700 transition">
                    <i class="fa-solid fa-times text-sm"></i>
                </button>
                @if($isAdmin)
                <div class="flex items-center gap-1 mt-1">
                    <button wire:click="openEditModal({{ $selectedTask->id }})" class="w-7 h-7 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-blue-50 text-gray-400 hover:text-blue-600 transition" title="{{ __('tasks.edit') }}">
                        <i class="fa-solid fa-pen text-xs"></i>
                    </button>
                    <button wire:click="confirmDeleteTask({{ $selectedTask->id }})" class="w-7 h-7 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-red-50 text-gray-400 hover:text-red-500 transition" title="{{ __('tasks.delete') }}">
                        <i class="fa-solid fa-trash text-xs"></i>
                    </button>
                </div>
                @endif
            </div>
        </div>

        <div class="flex-1 overflow-y-auto px-4 py-3 space-y-4 text-sm">
            {{-- Description --}}
            <div>
                <h4 class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">{{ __('tasks.description') }}</h4>
                <p class="text-gray-700 leading-relaxed bg-gray-50 rounded-lg p-3">{{ $selectedTask->description ?: '-' }}</p>
            </div>

            {{-- Meta chips --}}
            <div class="flex flex-wrap items-center gap-2">
                @if($selectedTask->assignedBy)
                <span class="inline-flex items-center gap-1 text-[11px] text-gray-600 bg-gray-50 rounded-full px-2.5 py-1">
                    <i class="fa-regular fa-user text-[10px]"></i> {{ $selectedTask->assignedBy->name }}
                </span>
                @endif
                @if($selectedTask->assignedTo)
                <span class="inline-flex items-center gap-1 text-[11px] text-gray-600 bg-gray-50 rounded-full px-2.5 py-1">
                    <i class="fa-regular fa-user text-[10px]"></i> {{ $selectedTask->assignedTo->name }}
                </span>
                @endif
                @if($selectedTask->due_date)
                <span class="inline-flex items-center gap-1 text-[11px] {{ $selectedTask->due_date->isPast() && $selectedTask->status !== 'done' ? 'text-red-600 bg-red-50' : 'text-gray-600 bg-gray-50' }} rounded-full px-2.5 py-1">
                    <i class="fa-regular fa-calendar text-[10px]"></i> {{ $selectedTask->due_date->format('M d, Y') }}
                </span>
                @endif
                @if($selectedTask->category)
                <span class="inline-flex items-center gap-1 text-[11px] text-gray-600 bg-gray-50 rounded-full px-2.5 py-1">
                    <i class="fa-regular fa-tag text-[10px]"></i> {{ ucfirst($selectedTask->category) }}
                </span>
                @endif
            </div>

            <hr class="border-gray-100">

            {{-- Time Tracking --}}
            <div>
                <h4 class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-2">{{ __('tasks.time_tracking') }}</h4>
                <div class="bg-gray-50 rounded-xl p-3.5">
                    {{-- Large timer display --}}
                    <div class="text-center mb-3">
                        <div class="text-3xl font-bold text-gray-800 num-font tracking-wider" dir="ltr">
                            {{ sprintf('%02d:%02d:%02d', floor($dispS / 3600), floor(($dispS % 3600) / 60), $dispS % 60) }}
                        </div>
                        <div class="flex items-center justify-center gap-3 mt-2 text-[11px]">
                            <span class="text-gray-500">{{ __('tasks.estimated') }}: <strong class="text-gray-700 num-font">{{ sprintf('%02d:%02d', floor($estS / 3600), floor(($estS % 3600) / 60)) }}</strong></span>
                            <span class="text-gray-300">|</span>
                            <span class="{{ $exc ? 'text-red-500 font-semibold' : 'text-gray-500' }}">{{ $exc ? __('tasks.overdue') : __('tasks.remaining') }}: <strong class="num-font {{ $exc ? 'text-red-600' : 'text-emerald-600' }}">{{ $exc ? '+'.sprintf('%02d:%02d', floor($excS / 3600), floor(($excS % 3600) / 60)) : sprintf('%02d:%02d', floor($remS / 3600), floor(($remS % 3600) / 60)) }}</strong></span>
                        </div>
                    </div>

                    {{-- Time progress bar --}}
                    @if($estS > 0 || $isAdmin)
                    <div class="mb-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] text-gray-500">{{ __('tasks.estimated') }}</span>
                            @if($isAdmin)
                            <div class="flex items-center gap-1">
                                @if($editingEstimatedHours)
                                <input type="number" wire:model="adminNewEstimatedHours" step="0.25" min="0.25" max="999"
                                    class="w-20 px-1.5 py-0.5 border border-gray-200 rounded text-xs text-center num-font">
                                <button wire:click="adminSaveEstimatedHours" class="text-[10px] text-emerald-600 hover:text-emerald-700 font-bold"><i class="fa-solid fa-check"></i></button>
                                <button wire:click="toggleEditEstimatedHours" class="text-[10px] text-gray-400 hover:text-gray-600"><i class="fa-solid fa-times"></i></button>
                                @else
                                <span class="text-xs font-bold text-gray-700 num-font">{{ sprintf('%02d:%02d', floor($estS / 3600), floor(($estS % 3600) / 60)) }}h</span>
                                <button wire:click="toggleEditEstimatedHours" class="text-[10px] text-gray-400 hover:text-[#00838f]"><i class="fa-solid fa-pen"></i></button>
                                @endif
                            </div>
                            @else
                            <span class="text-xs font-bold text-gray-700 num-font">{{ sprintf('%02d:%02d', floor($estS / 3600), floor(($estS % 3600) / 60)) }}h</span>
                            @endif
                        </div>
                        @if($estS > 0)
                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden mt-1.5">
                            <div class="h-full rounded-full transition-all duration-700 {{ $exc ? 'bg-red-500' : 'bg-[#00838f]' }}" style="width: {{ min(100, $timePct) }}%"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-gray-400 mt-1">
                            <span>0%</span>
                            <span class="num-font">{{ $timePct }}% {{ __('tasks.spent') }}</span>
                            <span>100%</span>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Timer controls --}}
                    @if((int) $selectedTask->assigned_to === (int) auth()->id())
                    <div class="space-y-1.5">
                        @if($timerRunning && $selectedTask->timer_started_at)
                        <div wire:poll.1s="updateTimerDisplay" class="flex items-center justify-center gap-2 text-xs text-blue-600 bg-blue-50 rounded-lg px-3 py-2">
                            <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
                            <span class="font-semibold">التوقيت قيد التشغيل</span>
                        </div>
                        <button wire:click="pauseTimer" class="w-full py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-lg transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-pause"></i> {{ __('tasks.pause_timer') }}
                        </button>
                        @else
                            @if($estS <= 0)
                            <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-center mb-1.5">
                                <p class="text-xs text-amber-700 font-semibold flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    يرجى طلب تحديد وقت المهمة من المسؤول لبدء مؤقت العمل.
                                </p>
                            </div>
                            <button disabled class="w-full py-2 bg-gray-200 text-gray-400 text-xs font-bold rounded-lg transition flex items-center justify-center gap-1.5 cursor-not-allowed">
                                <i class="fa-solid fa-play"></i> {{ __('tasks.start') }}
                            </button>
                            @elseif($spentS >= $estS)
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-center mb-1.5">
                                <p class="text-xs text-red-700 font-semibold flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                    لقد انتهى الوقت المحدد للمهمة. يرجى طلب تمديد الوقت للاستمرار.
                                </p>
                            </div>
                            <button wire:click="openExtensionModal" class="w-full py-2 bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold rounded-lg shadow transition flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-clock-rotate-left"></i> {{ __('tasks.request_extension') }}
                            </button>
                            @else
                            <button wire:click="startTimer"
                                class="w-full py-2 {{ $spentS > 0 ? 'bg-blue-500 hover:bg-blue-600' : 'bg-[#00838f] hover:bg-[#006064]' }} text-white text-xs font-bold rounded-lg transition flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-play"></i> {{ $spentS > 0 ? __('tasks.resume') : __('tasks.start') }}
                            </button>
                            <button wire:click="openExtensionModal" class="w-full py-2 bg-orange-50 hover:bg-orange-100 text-orange-700 text-xs font-bold rounded-lg border border-orange-200 transition flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-plus-circle"></i> {{ __('tasks.request_extension') }}
                            </button>
                            @endif
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Extension Requests --}}
            @if(count($pendingExtensionRequests) > 0)
            <hr class="border-gray-100">
            <div>
                <h4 class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-2">{{ __('tasks.extension_requests') }}</h4>
                <div class="space-y-1.5">
                    @foreach($pendingExtensionRequests as $req)
                    @php
                        $reqStatus = $req['status'];
                        $statusColor = $reqStatus === 'approved' ? 'bg-emerald-50 text-emerald-600' : ($reqStatus === 'rejected' ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600');
                    @endphp
                    <div class="bg-gray-50 rounded-lg p-2.5">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full {{ $statusColor }}">{{ __("tasks.{$reqStatus}") }}</span>
                            <span class="text-[10px] text-gray-400 num-font">{{ \Carbon\Carbon::parse($req['created_at'])->diffForHumans() }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-700"><span class="font-bold num-font">{{ number_format($req['requested_hours'], 1) }}</span> {{ __('tasks.hours') }}</p>
                                @if($req['reason'])
                                <p class="text-[10px] text-gray-500 mt-0.5 line-clamp-1">{{ $req['reason'] }}</p>
                                @endif
                            </div>
                            @if($isAdmin && $reqStatus === 'pending')
                            <button wire:click="openExtensionReview({{ $req['id'] }})"
                                class="text-[10px] font-bold text-[#00838f] hover:text-[#006064] px-2 py-1 bg-white rounded-lg border border-gray-200 hover:border-[#00838f] transition shrink-0">
                                {{ __('tasks.review') }}
                            </button>
                            @endif
                        </div>
                        @if($req['review_notes'])
                        <div class="mt-1.5 pt-1.5 border-t border-gray-200">
                            <p class="text-[9px] text-gray-400">{{ __('tasks.admin_notes') }}: {{ $req['review_notes'] }}</p>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <hr class="border-gray-100">

            {{-- Progress --}}
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <h4 class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider">{{ __('tasks.progress') }}</h4>
                    <span class="text-xs font-bold text-gray-700 num-font">{{ $taskProgress }}%</span>
                </div>
                <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
                    @php $pColor = $taskProgress === 100 ? 'bg-emerald-500' : ($taskProgress >= 67 ? 'bg-blue-500' : ($taskProgress >= 34 ? 'bg-orange-400' : 'bg-red-400')); @endphp
                    <div class="h-full rounded-full transition-all duration-700 {{ $pColor }}" style="width: {{ $taskProgress }}%"></div>
                </div>
                <p class="text-[10px] text-gray-400 mt-1">{{ __('tasks.progress_auto_calculated') }}</p>
            </div>

            <hr class="border-gray-100">

            {{-- Subtasks --}}
            @php
                $canManageSubtasks = ((int) $selectedTask->assigned_to === (int) auth()->id()) || $isAdmin;
            @endphp
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <h4 class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider">{{ __('tasks.subtasks') }}</h4>
                    @if($subTot > 0) <span class="text-[10px] font-semibold text-gray-500 num-font">{{ $subComp }}/{{ $subTot }}</span> @endif
                </div>
                <div class="space-y-1 mb-1.5">
                    @forelse($subtasks as $sub)
                    <div class="flex items-center gap-1.5 py-1 px-1.5 rounded-lg hover:bg-gray-50 group transition">
                        @if($canManageSubtasks)
                        <button wire:click="toggleSubtask({{ $sub['id'] }})" class="w-4 h-4 rounded border-2 flex items-center justify-center shrink-0 transition-all duration-200 {{ $sub['is_completed'] ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-gray-300 hover:border-[#00838f]' }}">
                            @if($sub['is_completed'])<i class="fa-solid fa-check text-[8px]"></i>@endif
                        </button>
                        @else
                        <span class="w-4 h-4 rounded border-2 flex items-center justify-center shrink-0 {{ $sub['is_completed'] ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-gray-200' }}">
                            @if($sub['is_completed'])<i class="fa-solid fa-check text-[8px]"></i>@endif
                        </span>
                        @endif

                        @if($editingSubtaskId === $sub['id'])
                        <div class="flex-1 flex gap-1 items-center">
                            <input type="text" wire:model="editingSubtaskTitle" wire:keydown.enter="saveSubtask" class="flex-1 px-2 py-0.5 border border-blue-300 rounded text-xs focus:ring focus:ring-blue-100">
                            <button wire:click="saveSubtask" class="text-emerald-500 hover:text-emerald-600"><i class="fa-solid fa-check text-[11px]"></i></button>
                            <button wire:click="cancelEditSubtask" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-times text-[11px]"></i></button>
                        </div>
                        @else
                        <span class="text-xs {{ $sub['is_completed'] ? 'line-through text-gray-400' : 'text-gray-700' }} flex-1">{{ $sub['title'] }}</span>
                        @if($canManageSubtasks)
                        <div class="{{ app()->getLocale() === 'ar' ? 'mr-auto' : 'ml-auto' }} flex gap-2">
                            <button wire:click="editSubtask({{ $sub['id'] }})" class="text-gray-400 hover:text-blue-500 text-[10px] transition"><i class="fa-solid fa-pen"></i></button>
                            <button wire:click="deleteSubtask({{ $sub['id'] }})" class="text-gray-400 hover:text-red-500 text-[10px] transition"><i class="fa-solid fa-trash-can"></i></button>
                        </div>
                        @endif
                        @endif
                    </div>
                    @empty
                    <p class="text-xs text-gray-400 text-center py-2">{{ __('tasks.no_subtasks') }}</p>
                    @endforelse
                </div>
                @if($canManageSubtasks)
                <div class="flex gap-1">
                    <input type="text" wire:model="newSubtaskTitle" wire:keydown.enter="addSubtask" placeholder="{{ __('tasks.add') }}..." class="flex-1 px-2 py-1.5 border border-gray-200 rounded-lg text-xs focus:border-[#00838f] focus:ring-1 focus:ring-[#00838f]/20">
                    <button wire:click="addSubtask" class="px-2 py-1.5 bg-[#00838f] hover:bg-[#006064] text-white text-xs rounded-lg transition"><i class="fa-solid fa-plus"></i></button>
                </div>
                @endif
            </div>

            <hr class="border-gray-100">

            {{-- Comments --}}
            <div>
                <h4 class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">{{ __('tasks.comments') }}</h4>
                <div class="space-y-1.5 mb-1.5 max-h-32 overflow-y-auto">
                    @forelse($selectedTask->comments as $comment)
                    <div class="bg-gray-50 rounded-lg p-2">
                        <div class="flex items-center justify-between gap-1 mb-0.5">
                            <span class="text-[10px] font-semibold text-gray-700">{{ $comment->user?->name ?? '-' }}</span>
                            <span class="text-[9px] text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-gray-600">{{ $comment->comment }}</p>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400 text-center py-2">{{ __('tasks.no_comments') }}</p>
                    @endforelse
                </div>
                <div class="flex gap-1">
                    <input type="text" wire:model="newComment" wire:keydown.enter="addComment" placeholder="{{ __('tasks.write_comment') }}" class="flex-1 px-2 py-1.5 border border-gray-200 rounded-lg text-xs focus:border-[#00838f] focus:ring-1 focus:ring-[#00838f]/20">
                    <button wire:click="addComment" class="px-2 py-1.5 bg-[#00838f] hover:bg-[#006064] text-white text-xs rounded-lg transition flex items-center gap-1"><i class="fa-solid fa-paper-plane"></i></button>
                </div>
            </div>

            <hr class="border-gray-100">

            {{-- Status Update --}}
            <div>
                <h4 class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">{{ __('tasks.update_status') }}</h4>
                <div class="flex gap-1.5">
                    <select wire:model="taskStatus" class="flex-1 px-2 py-1.5 border border-gray-200 rounded-lg text-xs focus:border-[#00838f] focus:ring-1 focus:ring-[#00838f]/20 bg-white">
                        <option value="">{{ __('tasks.choose_task_status') }}</option>
                        <option value="todo">{{ __('tasks.todo') }}</option>
                        <option value="in_progress">{{ __('tasks.in_progress') }}</option>
                        <option value="review">{{ __('tasks.review') }}</option>
                        <option value="done">{{ __('tasks.done') }}</option>
                    </select>
                    <button wire:click="updateTaskStatus" @if(!$taskStatus) disabled @endif class="px-3 py-1.5 bg-[#00838f] hover:bg-[#006064] disabled:opacity-40 text-white text-xs font-bold rounded-lg transition flex items-center gap-1"><i class="fa-solid fa-check"></i></button>
                </div>
                @if($taskProgress > 0)
                <div class="mt-2 flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $taskProgress === 100 ? 'bg-emerald-500' : 'bg-[#00838f]' }}" style="width: {{ $taskProgress }}%"></div>
                    </div>
                    <span class="text-[10px] text-gray-500 num-font font-medium">{{ $taskProgress }}%</span>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Extension Request Modal --}}
    @if($showExtensionModal && $selectedTask)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50" wire:click="closeExtensionModal"></div>
        <div class="relative bg-white rounded-xl shadow-xl max-w-sm w-full z-10">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800">{{ __('tasks.request_extension') }}</h3>
                <button wire:click="closeExtensionModal" class="text-gray-500 hover:text-gray-700 transition"><i class="fa-solid fa-times"></i></button>
            </div>
            <div class="px-4 py-3 space-y-3">
                <div class="bg-gray-50 rounded-lg p-2.5">
                    <p class="text-[10px] text-gray-500 mb-0.5">{{ __('tasks.task') }}</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $selectedTask->title }}</p>
                </div>
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-2.5">
                    <p class="text-[10px] text-gray-500">{{ __('tasks.current_estimated') }}</p>
                    <p class="text-sm font-bold text-gray-800 num-font">{{ number_format($selectedTask->estimated_hours ?? 0, 2) }} {{ __('tasks.hours') }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">{{ __('tasks.new_estimated_hours') }} <span class="text-red-500">*</span></label>
                    <input type="number" wire:model="extensionNewHours" step="0.25" min="0.25" max="999"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-center num-font focus:border-[#00838f] focus:ring-1 focus:ring-[#00838f]/20">
                    @error('extensionNewHours') <p class="text-[10px] text-red-500 mt-0.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">{{ __('tasks.extension_reason') }} <span class="text-red-500">*</span></label>
                    <textarea wire:model="extensionReason" rows="2" class="w-full px-2.5 py-1.5 border border-gray-200 rounded-lg text-xs focus:border-[#00838f]" placeholder="{{ __('tasks.extension_reason_placeholder') }}"></textarea>
                    @error('extensionReason') <p class="text-[10px] text-red-500 mt-0.5">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="px-4 py-3 border-t border-gray-100 flex justify-end gap-1.5">
                <button wire:click="closeExtensionModal" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition">{{ __('tasks.cancel') }}</button>
                <button wire:click="requestTimeExtension" class="px-3 py-1.5 bg-[#00838f] hover:bg-[#006064] text-white text-xs font-bold rounded-lg transition"><i class="fa-solid fa-paper-plane"></i> {{ __('tasks.submit_request') }}</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Extension Review Modal --}}
    @if($showExtensionReview && $reviewingRequestId)
    @php
        $revReq = collect($pendingExtensionRequests)->firstWhere('id', $reviewingRequestId);
    @endphp
    @if($revReq)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50" wire:click="closeExtensionReview"></div>
        <div class="relative bg-white rounded-xl shadow-xl max-w-sm w-full z-10">
            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800">{{ __('tasks.review_extension') }}</h3>
                <button wire:click="closeExtensionReview" class="text-gray-500 hover:text-gray-700 transition"><i class="fa-solid fa-times"></i></button>
            </div>
            <div class="px-4 py-3 space-y-3">
                <div class="bg-gray-50 rounded-lg p-2.5">
                    <p class="text-[10px] text-gray-500 mb-0.5">{{ __('tasks.task') }}</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $selectedTask->title }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div class="bg-blue-50 rounded-lg p-2.5 text-center">
                        <p class="text-[10px] text-gray-500">{{ __('tasks.current') }}</p>
                        <p class="text-lg font-bold text-gray-800 num-font">{{ number_format($selectedTask->estimated_hours ?? 0, 1) }}</p>
                        <p class="text-[9px] text-gray-400">{{ __('tasks.hours') }}</p>
                    </div>
                    <div class="bg-amber-50 rounded-lg p-2.5 text-center">
                        <p class="text-[10px] text-gray-500">{{ __('tasks.requested') }}</p>
                        <p class="text-lg font-bold text-amber-700 num-font">{{ number_format($revReq['requested_hours'], 1) }}</p>
                        <p class="text-[9px] text-gray-400">{{ __('tasks.hours') }}</p>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg p-2.5">
                    <p class="text-[10px] text-gray-500 mb-0.5">{{ __('tasks.reason') }}</p>
                    <p class="text-xs text-gray-700">{{ $revReq['reason'] }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">{{ __('tasks.review_notes') }}</label>
                    <textarea wire:model="reviewNotes" rows="2" class="w-full px-2.5 py-1.5 border border-gray-200 rounded-lg text-xs focus:border-[#00838f]" placeholder="{{ __('tasks.review_notes_placeholder') }}"></textarea>
                    @error('reviewNotes') <p class="text-[10px] text-red-500 mt-0.5">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="px-4 py-3 border-t border-gray-100 flex justify-between gap-1.5">
                <button wire:click="closeExtensionReview" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition">{{ __('tasks.back') }}</button>
                <div class="flex gap-1.5">
                    <button wire:click="rejectExtensionRequest({{ $reviewingRequestId }})" @if(!$reviewNotes) disabled @endif
                        class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-lg border border-red-200 transition disabled:opacity-40">
                        <i class="fa-solid fa-times"></i> {{ __('tasks.reject') }}
                    </button>
                    <button wire:click="approveExtensionRequest({{ $reviewingRequestId }})"
                        class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-lg transition">
                        <i class="fa-solid fa-check"></i> {{ __('tasks.approve') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endif

    {{-- Create Task Modal --}}
    @if($showCreateModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" wire:click="closeCreateModal"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full z-10 max-h-[90vh] flex flex-col transform transition-all">
            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50 rounded-t-2xl">
                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-[#0A6270]/10 flex items-center justify-center text-[#0A6270]">
                        <i class="fa-solid fa-plus text-sm"></i>
                    </div>
                    {{ __('tasks.add_task') }}
                </h3>
                <button wire:click="closeCreateModal" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 p-2 rounded-full transition-colors"><i class="fa-solid fa-times text-lg"></i></button>
            </div>

            {{-- Body --}}
            <div class="p-6 overflow-y-auto space-y-5 custom-scrollbar">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.task_title') }} (العربية) <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="taskTitle.ar" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all placeholder-gray-400" placeholder="العنوان بالعربية">
                        @error('taskTitle.ar') <span class="text-xs text-red-500 mt-1 block"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.task_title') }} (English) <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="taskTitle.en" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all placeholder-gray-400" placeholder="Title in English">
                        @error('taskTitle.en') <span class="text-xs text-red-500 mt-1 block"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.description') }} (العربية)</label>
                        <textarea wire:model="taskDescription.ar" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all placeholder-gray-400 resize-none" placeholder="الوصف بالعربية"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.description') }} (English)</label>
                        <textarea wire:model="taskDescription.en" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all placeholder-gray-400 resize-none" placeholder="Description in English"></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.priority') }} <span class="text-red-500">*</span></label>
                        <select wire:model="taskPriority" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all bg-white">
                            <option value="low">{{ __('tasks.low') }}</option>
                            <option value="medium">{{ __('tasks.medium') }}</option>
                            <option value="high">{{ __('tasks.high') }}</option>
                            <option value="urgent">{{ __('tasks.urgent') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.due_date') }} <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="taskDueDate" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all text-gray-700">
                        @error('taskDueDate') <span class="text-xs text-red-500 mt-1 block"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.estimated_hours') }}</label>
                        <input type="number" wire:model="taskEstimatedHours" step="0.25" min="0" max="999" placeholder="مثال: 5.5" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all text-gray-700 num-font">
                        @error('taskEstimatedHours') <span class="text-xs text-red-500 mt-1 block"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="rounded-xl border border-[#0A6270]/10 bg-[#0A6270]/5 p-3">
                    <label class="flex items-center justify-between gap-3 text-sm font-semibold text-gray-700">
                        <span>{{ __('tasks.auto_distribute_fair') }}</span>
                        <input type="checkbox" wire:model="autoDistributeEnabled" class="h-4 w-4 rounded border-gray-300 text-[#0A6270] focus:ring-[#0A6270]/20">
                    </label>
                    <p class="mt-1 text-[11px] text-gray-500">{{ __('tasks.auto_distribute_desc') }}</p>

                    @if($autoDistributeEnabled)
                    <div class="mt-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">{{ __('tasks.distribution_mode') }}</label>
                        <select wire:model="autoDistributionMode" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white">
                            <option value="balanced">{{ __('tasks.balanced_load') }}</option>
                            <option value="random">{{ __('tasks.random_least_loaded') }}</option>
                        </select>
                    </div>
                    <div class="mt-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">{{ __('tasks.target_role') }}</label>
                        <select wire:model="autoDistributionTargetRole" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-white">
                            <option value="any">{{ __('tasks.any_role') }}</option>
                            <option value="hr">{{ __('tasks.hr_only') }}</option>
                            <option value="employee">{{ __('tasks.employee_only') }}</option>
                        </select>
                    </div>
                    @endif
                </div>

                @if(!$autoDistributeEnabled)
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.assign_to') }} <span class="text-red-500">*</span></label>
                    <select wire:model="taskAssignedTo" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all bg-white">
                        <option value="">{{ __('tasks.select_employee') }}</option>
                        @foreach(\App\Models\User::where('company_id', auth()->user()->company_id)->orderBy('name')->get() as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                    @error('taskAssignedTo') <span class="text-xs text-red-500 mt-1 block"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</span> @enderror
                </div>

                @endif

                @if(!$autoDistributeEnabled)
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('tasks.subtasks') }} <span class="text-gray-400 font-normal text-xs ml-1">({{ __('tasks.optional') }})</span></label>
                    @if(count($createSubtasks) > 0)
                    <div class="space-y-2 mb-3">
                        @foreach($createSubtasks as $i => $sub)
                        <div class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-xl px-3 py-2 group">
                            <span class="w-4 h-4 rounded border-2 border-gray-300 flex items-center justify-center shrink-0 bg-white"></span>
                            <span class="flex-1 text-sm text-gray-700">{{ $sub['title'] }}</span>
                            <button wire:click="removeCreateSubtask({{ $i }})" class="w-7 h-7 rounded-full text-red-400 hover:text-red-600 hover:bg-red-50 flex items-center justify-center transition-colors"><i class="fa-solid fa-trash-can text-sm"></i></button>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    <div class="flex gap-2">
                        <input type="text" wire:model="newCreateSubtaskTitle" wire:keydown.enter="addCreateSubtask" placeholder="{{ __('tasks.add_subtask_placeholder') }}" class="flex-1 px-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all">
                        <button wire:click="addCreateSubtask" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors font-medium text-sm whitespace-nowrap flex items-center gap-2"><i class="fa-solid fa-plus"></i> {{ __('tasks.add') }}</button>
                    </div>
                </div>
                @else
                <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-3 text-[11px] text-amber-700">
                    المهام الفرعية مش متاحة مع التوزيع التلقائي في الوقت الحالي.
                </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3 rounded-b-2xl">
                <button wire:click="closeCreateModal" class="px-5 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 text-gray-700 text-sm font-semibold rounded-xl transition-all shadow-sm">{{ __('tasks.cancel') }}</button>
                <button wire:click="createTask" class="px-5 py-2.5 bg-[#0A6270] hover:bg-[#08515c] text-white text-sm font-bold rounded-xl shadow-md hover:shadow-lg transition-all flex items-center gap-2"><i class="fa-solid fa-plus"></i> {{ __('tasks.create') }}</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Auto توزيع مهام (Bulk) --}}
    @if($showAutoDistributeModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" wire:click="closeAutoDistributeModal"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-xl w-full z-10 max-h-[90vh] flex flex-col transform transition-all">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50 rounded-t-2xl">
                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-[#0A6270]/10 flex items-center justify-center text-[#0A6270]">
                        <i class="fa-solid fa-shuffle text-sm"></i>
                    </div>
                    توزيع تلقائي للمهام
                </h3>
                <button wire:click="closeAutoDistributeModal" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 p-2 rounded-full transition-colors"><i class="fa-solid fa-times text-lg"></i></button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">قائمة المهام (كل سطر مهمة)</label>
                    <textarea wire:model="bulkTasksText" rows="6" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all" placeholder="مثال:\nتجهيز تقرير الأداء\nمتابعة الحضور\nمراجعة طلبات الإجازات"></textarea>
                    @error('bulkTasksText') <span class="text-xs text-red-500 mt-1 block"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">الأولوية</label>
                        <select wire:model="bulkPriority" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all bg-white">
                            <option value="low">{{ __('tasks.low') }}</option>
                            <option value="medium">{{ __('tasks.medium') }}</option>
                            <option value="high">{{ __('tasks.high') }}</option>
                            <option value="urgent">{{ __('tasks.urgent') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">تاريخ الاستحقاق</label>
                        <input type="date" wire:model="bulkDueDate" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all text-gray-700">
                        @error('bulkDueDate') <span class="text-xs text-red-500 mt-1 block"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.distribution_mode') }}</label>
                        <select wire:model="bulkDistributionMode" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all bg-white">
                            <option value="balanced">{{ __('tasks.balanced_load') }}</option>
                            <option value="random">{{ __('tasks.random_least_loaded') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.target_role') }}</label>
                        <select wire:model="bulkTargetRole" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all bg-white">
                            <option value="any">{{ __('tasks.any_role') }}</option>
                            <option value="hr">{{ __('tasks.hr_only') }}</option>
                            <option value="employee">{{ __('tasks.employee_only') }}</option>
                        </select>
                    </div>
                </div>

                <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-3 text-[11px] text-amber-700">
                    {{ __('tasks.auto_distribute_notice') }}
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3 rounded-b-2xl">
                <button wire:click="closeAutoDistributeModal" class="px-5 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 text-gray-700 text-sm font-semibold rounded-xl transition-all shadow-sm">{{ __('tasks.cancel') }}</button>
                <button wire:click="submitAutoDistribute" class="px-5 py-2.5 bg-[#0A6270] hover:bg-[#08515c] text-white text-sm font-bold rounded-xl shadow-md hover:shadow-lg transition-all flex items-center gap-2"><i class="fa-solid fa-shuffle"></i> توزيع الآن</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Edit Task Modal --}}
    @if($showEditModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" wire:click="closeEditModal"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full z-10 max-h-[90vh] flex flex-col transform transition-all">
            {{-- Header --}}
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50 rounded-t-2xl">
                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-[#0A6270]/10 flex items-center justify-center text-[#0A6270]">
                        <i class="fa-solid fa-pen text-sm"></i>
                    </div>
                    {{ __('tasks.edit_task') }}
                </h3>
                <button wire:click="closeEditModal" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 p-2 rounded-full transition-colors"><i class="fa-solid fa-times text-lg"></i></button>
            </div>

            {{-- Body --}}
            <div class="p-6 overflow-y-auto space-y-5 custom-scrollbar">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.task_title') }} (العربية) <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="taskTitle.ar" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all text-gray-800">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.task_title') }} (English) <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="taskTitle.en" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all text-gray-800">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.description') }} (العربية)</label>
                        <textarea wire:model="taskDescription.ar" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all text-gray-800 resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.description') }} (English)</label>
                        <textarea wire:model="taskDescription.en" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all text-gray-800 resize-none"></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.priority') }}</label>
                        <select wire:model="taskPriority" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all bg-white text-gray-800">
                            <option value="low">{{ __('tasks.low') }}</option>
                            <option value="medium">{{ __('tasks.medium') }}</option>
                            <option value="high">{{ __('tasks.high') }}</option>
                            <option value="urgent">{{ __('tasks.urgent') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.due_date') }}</label>
                        <input type="date" wire:model="taskDueDate" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all text-gray-800">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.estimated_hours') }}</label>
                        <input type="number" wire:model="taskEstimatedHours" step="0.25" min="0" max="999" placeholder="مثال: 5.5" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all text-gray-800 num-font">
                        @error('taskEstimatedHours') <span class="text-xs text-red-500 mt-1 block"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('tasks.assign_to') }}</label>
                    <select wire:model="taskAssignedTo" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all bg-white text-gray-800">
                        <option value="">{{ __('tasks.select_employee') }}</option>
                        @foreach(\App\Models\User::where('company_id', auth()->user()->company_id)->orderBy('name')->get() as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('tasks.subtasks') }} <span class="text-gray-400 font-normal text-xs ml-1">({{ __('tasks.optional') }})</span></label>
                    @if(count($editSubtasks) > 0)
                    <div class="space-y-2 mb-3">
                        @foreach($editSubtasks as $i => $sub)
                        <div class="flex items-center gap-3 bg-gray-50 border border-gray-100 rounded-xl px-3 py-2 group {{ $sub['is_new'] ?? false ? 'border-l-2 border-l-green-400' : '' }}">
                            <span class="w-4 h-4 rounded border-2 border-gray-300 flex items-center justify-center shrink-0 bg-white"></span>
                            <span class="flex-1 text-sm text-gray-700 {{ !($sub['is_new'] ?? false) ? 'line-through opacity-70' : '' }}">{{ $sub['title'] }}</span>
                            <button wire:click="removeEditSubtask({{ $i }})" class="w-7 h-7 rounded-full text-red-400 hover:text-red-600 hover:bg-red-50 flex items-center justify-center transition-colors"><i class="fa-solid fa-trash-can text-sm"></i></button>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    <div class="flex gap-2">
                        <input type="text" wire:model="newEditSubtaskTitle" wire:keydown.enter="addEditSubtask" placeholder="{{ __('tasks.add_subtask_placeholder') }}" class="flex-1 px-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-[#0A6270] focus:ring focus:ring-[#0A6270]/10 transition-all">
                        <button wire:click="addEditSubtask" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors font-medium text-sm whitespace-nowrap flex items-center gap-2"><i class="fa-solid fa-plus"></i> {{ __('tasks.add') }}</button>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3 rounded-b-2xl">
                <button wire:click="closeEditModal" class="px-5 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 text-gray-700 text-sm font-semibold rounded-xl transition-all shadow-sm">{{ __('tasks.cancel') }}</button>
                <button wire:click="updateTask" class="px-5 py-2.5 bg-[#0A6270] hover:bg-[#08515c] text-white text-sm font-bold rounded-xl shadow-md hover:shadow-lg transition-all flex items-center gap-2"><i class="fa-solid fa-check"></i> {{ __('tasks.update') }}</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if($showDeleteModal && $taskToDelete)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50" wire:click="closeDeleteModal"></div>
        <div class="relative bg-white rounded-xl shadow-xl max-w-sm w-full z-10">
            <div class="px-4 py-5 text-center">
                <div class="w-12 h-12 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-trash text-xl text-red-500"></i>
                </div>
                <h3 class="text-sm font-bold text-gray-800 mb-1">{{ __('tasks.delete_confirmation_title') }}</h3>
                <p class="text-xs text-gray-500">{{ __('tasks.delete_confirmation_message') }}</p>
            </div>
            <div class="px-4 pb-4">
                <div class="bg-gray-50 rounded-lg p-2.5 mb-2">
                    <p class="text-sm font-semibold text-gray-800">{{ $taskToDelete->title }}</p>
                    @if($taskToDelete->description)<p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($taskToDelete->description, 80) }}</p>@endif
                </div>
                <div class="bg-red-50 border border-red-200 rounded-lg p-2.5 mb-3">
                    <p class="text-[10px] text-red-700 font-semibold">{{ __('tasks.delete_warning') }}</p>
                </div>
                <div class="flex justify-end gap-1.5">
                    <button wire:click="closeDeleteModal" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition">{{ __('tasks.cancel') }}</button>
                    <button wire:click="deleteTask" class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-xs font-bold rounded-lg transition"><i class="fa-solid fa-trash"></i> {{ __('tasks.delete') }}</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Floating Timer --}}
    @if($activeSummaryTask && (int) $activeSummaryTask->assigned_to === (int) auth()->id())
    @php
        $th = floor(max(0, (int)($recordedTotalSeconds ?? 0)) / 3600);
        $tm = floor((max(0, (int)($recordedTotalSeconds ?? 0)) % 3600) / 60);
        $ts = max(0, (int)($recordedTotalSeconds ?? 0)) % 60;
    @endphp
    <div class="fixed bottom-4 {{ app()->getLocale() === 'ar' ? 'left-4' : 'right-4' }} z-30 bg-white rounded-xl shadow-lg border border-gray-100 px-3 py-2.5 flex items-center gap-2.5 cursor-pointer hover:shadow-xl transition" wire:click="openTaskPanel({{ $activeSummaryTask->id }})" wire:poll.1s>
        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse shrink-0"></span>
        <div class="min-w-0">
            <p class="text-[10px] font-semibold text-gray-800 truncate max-w-[100px]">{{ Str::limit($activeSummaryTask->title, 18) }}</p>
            <p class="text-sm font-bold text-emerald-600 num-font">{{ sprintf('%02d:%02d:%02d', $th, $tm, $ts) }}</p>
        </div>
        <button wire:click="pauseTaskById({{ $activeSummaryTask->id }})" onclick="event.stopPropagation()" class="w-7 h-7 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition shrink-0"><i class="fa-solid fa-stop text-[10px]"></i></button>
    </div>
    @endif
</div>

