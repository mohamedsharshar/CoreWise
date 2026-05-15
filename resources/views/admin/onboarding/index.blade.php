@extends('layouts.dashboard')

@section('page_title', __('onboarding.page_title'))

@push('styles')
<style>
    .ob-page { width: 100%; }
    .ob-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; transition: all 0.22s ease; }
    .ob-card:hover { box-shadow: 0 8px 22px rgba(76, 29, 149, 0.08); }
    .ob-card .card-header { padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; gap: 12px; flex-wrap: wrap; }
    .ob-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .ob-card .card-body { padding: 16px 20px; }

    .ob-badge { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
    .ob-stat-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; padding: 16px; }
    .ob-stat-card .num { font-size: 1.7rem; line-height: 1; font-weight: 800; }
    .ob-stat-card .label { font-size: 0.75rem; font-weight: 700; color: #64748b; margin-top: 4px; }

    .ob-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .ob-btn:hover { transform: translateY(-1px); }
    .ob-btn-primary { background: #0b7d88; color: #fff; }
    .ob-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11, 125, 136, 0.3); }
    .ob-btn-outline { background: transparent; color: #64748b; border: 1px solid #e2e8f0; }
    .ob-btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
    .ob-btn-success { background: #10b981; color: #fff; }
    .ob-btn-success:hover { background: #059669; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .ob-btn-danger { background: #ef4444; color: #fff; }
    .ob-btn-danger:hover { background: #dc2626; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
    .ob-btn-warning { background: #f59e0b; color: #fff; }
    .ob-btn-warning:hover { background: #d97706; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
    .ob-btn-sm { padding: 5px 10px; font-size: 0.75rem; border-radius: 8px; }
    .ob-btn-xs { padding: 3px 8px; font-size: 0.7rem; border-radius: 6px; }

    .ob-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; }
    .ob-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); background: #fff; }
    .ob-select { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; }
    .ob-select:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); }
    .ob-label { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .ob-table { width: 100%; border-collapse: collapse; }
    .ob-table th { padding: 12px 14px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .ob-table td { padding: 12px 14px; font-size: 0.85rem; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .ob-table tr:last-child td { border-bottom: none; }
    .ob-table tr:hover td { background: #f8fafc; }
    .ob-empty { text-align: center; padding: 48px 20px; color: #94a3b8; }
    .ob-empty-icon { width: 56px; height: 56px; border-radius: 14px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 24px; color: #cbd5e1; }
    .ob-action-group { display: flex; flex-wrap: wrap; gap: 6px; }
    .ob-progress-bar { height: 6px; border-radius: 999px; background: #f1f5f9; overflow: hidden; }
    .ob-progress-fill { height: 100%; border-radius: 999px; transition: width 0.3s ease; }
    .ob-tag { padding: 2px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }

    .template-item-row { display: flex; align-items: flex-start; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f8fafc; }
    .template-item-row:last-child { border-bottom: none; }
    .template-item-row .handle { color: #cbd5e1; cursor: grab; padding-top: 2px; }

    .modal-overlay { display: none; position: fixed; inset: 0; z-index: 50; align-items: center; justify-content: center; padding: 1rem; background: rgba(15,23,42,0.5); backdrop-filter: blur(4px); }
    .modal-overlay.active { display: flex; }
    .modal-content { background: #fff; border-radius: 18px; box-shadow: 0 20px 60px rgba(15,23,42,0.16); width: 100%; max-height: 90vh; overflow-y: auto; }
    .modal-content--sm { max-width: 480px; }
    .modal-content--md { max-width: 640px; }
    .modal-content--lg { max-width: 800px; }
    .modal-header { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; background: #fff; z-index: 1; }
    .modal-header h2 { font-size: 1.1rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 8px; }
    .modal-body { padding: 20px 24px; }
    .modal-footer { padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 8px; position: sticky; bottom: 0; background: #fff; }
    .modal-close { width: 32px; height: 32px; border-radius: 8px; border: none; background: #f1f5f9; color: #64748b; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .modal-close:hover { background: #e2e8f0; color: #334155; }
    .modal-form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; }
    .modal-form-grid .full-width { grid-column: 1 / -1; }

    .task-checkbox { width: 20px; height: 20px; border-radius: 6px; border: 2px solid #cbd5e1; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; flex-shrink: 0; }
    .task-checkbox:hover { border-color: #0b7d88; }
    .task-checkbox.checked { background: #10b981; border-color: #10b981; color: #fff; }
    .task-checkbox.checked i { font-size: 11px; }
    .task-text.completed { text-decoration: line-through; color: #94a3b8; }
</style>
@endpush

@section('content')
@php
$statusColors = [
    'pending' => 'bg-amber-100 text-amber-700',
    'in_progress' => 'bg-blue-100 text-blue-700',
    'completed' => 'bg-emerald-100 text-emerald-700',
    'cancelled' => 'bg-red-100 text-red-700',
];
$typeColors = [
    'onboarding' => 'bg-teal-100 text-teal-700',
    'offboarding' => 'bg-purple-100 text-purple-700',
];
$currentCompanyId = Auth::user()->company_id;
@endphp

<div class="ob-page px-2 sm:px-3 py-2 space-y-4">

    {{-- ───── Alerts ───── --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium">
        <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm font-medium">
        <i class="fa-solid fa-circle-exclamation text-red-500"></i> {{ session('error') }}
    </div>
    @endif

    {{-- ───── Stats ───── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="ob-stat-card"><p class="num text-teal-600">{{ $stats['total_onboardings'] }}</p><p class="label">{{ __('onboarding.total_onboardings') }}</p></div>
        <div class="ob-stat-card"><p class="num text-purple-600">{{ $stats['active_templates'] }}</p><p class="label">{{ __('onboarding.active_templates') }}</p></div>
        <div class="ob-stat-card"><p class="num text-blue-600">{{ $stats['in_progress'] }}</p><p class="label">{{ __('onboarding.in_progress') }}</p></div>
        <div class="ob-stat-card"><p class="num text-emerald-600">{{ $stats['completed'] }}</p><p class="label">{{ __('onboarding.completed') }}</p></div>
    </div>

    {{-- ───── Templates Card ───── --}}
    <div class="ob-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-purple-500 to-violet-500 inline-block"></span> {{ __('onboarding.templates') }}</h3>
            <button onclick="openModal('templateModal')" class="ob-btn ob-btn-primary ob-btn-sm">
                <i class="fa-solid fa-plus"></i> {{ __('onboarding.create_template') }}
            </button>
        </div>
        <div class="card-body">
            @if($templates->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($templates as $t)
                <div class="border border-gray-100 rounded-xl p-4 hover:border-teal-200 transition">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <span class="ob-badge {{ $typeColors[$t->type] ?? 'bg-gray-100 text-gray-700' }}">{{ __("onboarding.{$t->type}") }}</span>
                            @if(!$t->is_active)<span class="ob-badge bg-gray-100 text-gray-500 ml-1">{{ __('messages.inactive') ?? 'Inactive' }}</span>@endif
                        </div>
                        <div class="ob-action-group">
                            <button onclick="editTemplate({{ $t->id }})" class="ob-btn ob-btn-outline ob-btn-xs"><i class="fa-solid fa-pen"></i></button>
                            <form method="POST" action="{{ route('admin.onboarding.templates.destroy', $t) }}" onsubmit="event.preventDefault(); showConfirm('{{ __('onboarding.confirm_delete_template') }}', () => this.submit(), { type: 'danger' });">
                                @csrf @method('DELETE')
                                <button class="ob-btn ob-btn-danger ob-btn-xs"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    <h4 class="font-bold text-gray-800 text-sm mb-1">{{ $t->title }}</h4>
                    @if($t->description)<p class="text-xs text-gray-500 mb-2">{{ Str::limit($t->description, 80) }}</p>@endif
                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <i class="fa-solid fa-list-check"></i>
                        <span>{{ $t->items->count() }} {{ __('onboarding.items') }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="ob-empty">
                <div class="ob-empty-icon"><i class="fa-solid fa-layer-group"></i></div>
                <p class="font-bold text-gray-500 mb-1">{{ __('onboarding.no_templates') }}</p>
                <p class="text-xs text-gray-400">{{ __('onboarding.create_first_template') }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- ───── Onboardings Card ───── --}}
    <div class="ob-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-teal-500 to-cyan-500 inline-block"></span> {{ __('onboarding.onboardings') }}</h3>
            <div class="flex items-center gap-3">
                <form method="GET" class="flex items-center gap-2">
                    <select name="type" class="ob-input" style="width:auto;padding:6px 10px;font-size:0.75rem;" onchange="this.form.submit()">
                        <option value="">{{ __('onboarding.template_type') }}</option>
                        <option value="onboarding" @selected(request('type')==='onboarding')>{{ __('onboarding.onboarding') }}</option>
                        <option value="offboarding" @selected(request('type')==='offboarding')>{{ __('onboarding.offboarding') }}</option>
                    </select>
                    <select name="status" class="ob-input" style="width:auto;padding:6px 10px;font-size:0.75rem;" onchange="this.form.submit()">
                        <option value="">{{ __('onboarding.status') }}</option>
                        <option value="pending" @selected(request('status')==='pending')>{{ __('onboarding.pending') }}</option>
                        <option value="in_progress" @selected(request('status')==='in_progress')>{{ __('onboarding.in_progress') }}</option>
                        <option value="completed" @selected(request('status')==='completed')>{{ __('onboarding.completed') }}</option>
                        <option value="cancelled" @selected(request('status')==='cancelled')>{{ __('onboarding.cancelled') }}</option>
                    </select>
                </form>
                <button onclick="openModal('assignModal')" class="ob-btn ob-btn-primary ob-btn-sm">
                    <i class="fa-solid fa-user-plus"></i> {{ __('onboarding.assign_onboarding') }}
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="ob-table">
                <thead>
                    <tr>
                        <th>{{ __('onboarding.employee') }}</th>
                        <th>{{ __('onboarding.template') }}</th>
                        <th>{{ __('onboarding.template_type') }}</th>
                        <th>{{ __('onboarding.status') }}</th>
                        <th>{{ __('onboarding.progress') }}</th>
                        <th>{{ __('onboarding.start_date') }}</th>
                        <th>{{ __('onboarding.actions') ?? __('dashboard.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($onboardings as $ob)
                    @php
                        $totalTasks = $ob->tasks->count();
                        $doneTasks = $ob->tasks->where('is_completed', true)->count();
                        $pct = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;
                    @endphp
                    <tr>
                        <td class="font-medium">{{ $ob->employee?->name ?? '-' }}</td>
                        <td class="text-gray-500">{{ $ob->template?->title ?? '-' }}</td>
                        <td><span class="ob-badge {{ $typeColors[$ob->type] ?? 'bg-gray-100 text-gray-700' }}">{{ __("onboarding.type_{$ob->type}") }}</span></td>
                        <td><span class="ob-badge {{ $statusColors[$ob->status] ?? 'bg-gray-100 text-gray-700' }}">{{ __("onboarding.{$ob->status}") }}</span></td>
                        <td style="min-width:140px;">
                            <div class="flex items-center gap-2">
                                <div class="ob-progress-bar flex-1"><div class="ob-progress-fill {{ $pct === 100 ? 'bg-emerald-500' : 'bg-teal-500' }}" style="width:{{ $pct }}%"></div></div>
                                <span class="text-xs font-bold text-gray-500">{{ $doneTasks }}/{{ $totalTasks }}</span>
                            </div>
                        </td>
                        <td class="text-gray-500">{{ optional($ob->start_date)->format('Y-m-d') ?? '-' }}</td>
                        <td>
                            <div class="ob-action-group">
                                <button onclick="openTasks({{ $ob->id }})" class="ob-btn ob-btn-outline ob-btn-xs"><i class="fa-solid fa-list-check"></i> {{ __('onboarding.tasks') }}</button>
                                @if($ob->status !== 'completed')
                                <form method="POST" action="{{ route('admin.onboarding.complete', $ob) }}" onsubmit="event.preventDefault(); showConfirm('{{ __('onboarding.confirm_complete') }}', () => this.submit(), { type: 'success' });">
                                    @csrf
                                    <button class="ob-btn ob-btn-success ob-btn-xs"><i class="fa-solid fa-check"></i></button>
                                </form>
                                @endif
                                @if($ob->status !== 'cancelled' && $ob->status !== 'completed')
                                <form method="POST" action="{{ route('admin.onboarding.cancel', $ob) }}" onsubmit="event.preventDefault(); showConfirm('{{ __('onboarding.confirm_cancel') }}', () => this.submit(), { type: 'warning' });">
                                    @csrf
                                    <button class="ob-btn ob-btn-danger ob-btn-xs"><i class="fa-solid fa-xmark"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7">
                        <div class="ob-empty">
                            <div class="ob-empty-icon"><i class="fa-solid fa-rocket"></i></div>
                            <p class="font-bold text-gray-500 mb-1">{{ __('onboarding.no_onboardings') }}</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($onboardings, 'links'))
        <div class="border-t border-gray-100 px-4 py-3">{{ $onboardings->links() }}</div>
        @endif
    </div>
</div>

{{-- ═══════════ CREATE TEMPLATE MODAL ═══════════ --}}
<div id="templateModal" class="modal-overlay">
    <div class="modal-content modal-content--lg">
        <div class="modal-header">
            <h2><span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-purple-500 to-violet-500 inline-block"></span> <span id="templateModalTitle">{{ __('onboarding.create_template') }}</span></h2>
            <button onclick="closeModal('templateModal')" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.onboarding.templates.store') }}" id="templateForm">
            @csrf
            <div class="modal-body">
                <div class="modal-form-grid">
                    <div>
                        <label class="ob-label" for="tmpl-title">{{ __('onboarding.template_name') }} <span class="text-red-500">*</span></label>
                        <input id="tmpl-title" name="title" class="ob-input" required placeholder="{{ __('onboarding.template_name') }}">
                    </div>
                    <div>
                        <label class="ob-label" for="tmpl-type">{{ __('onboarding.template_type') }}</label>
                        <select id="tmpl-type" name="type" class="ob-select">
                            <option value="onboarding">{{ __('onboarding.onboarding') }}</option>
                            <option value="offboarding">{{ __('onboarding.offboarding') }}</option>
                        </select>
                    </div>
                    <div class="full-width">
                        <label class="ob-label" for="tmpl-desc">{{ __('onboarding.description') }}</label>
                        <textarea id="tmpl-desc" name="description" class="ob-input" rows="2" placeholder="{{ __('onboarding.description_placeholder') }}"></textarea>
                    </div>
                    <div class="full-width">
                        <div class="flex items-center justify-between mb-2">
                            <label class="ob-label mb-0">{{ __('onboarding.items') }}</label>
                            <button type="button" onclick="addTemplateItem()" class="ob-btn ob-btn-outline ob-btn-xs"><i class="fa-solid fa-plus"></i> {{ __('onboarding.add_item') }}</button>
                        </div>
                        <div id="templateItems" class="border border-gray-100 rounded-xl p-3 space-y-0">
                            <div class="template-item-row" data-index="0">
                                <div class="handle"><i class="fa-solid fa-grip-vertical"></i></div>
                                <div class="flex-1 space-y-2">
                                    <input name="items[0][title]" class="ob-input" placeholder="{{ __('onboarding.item_title_placeholder') }}" required style="font-size:0.8rem;padding:8px 10px;">
                                    <textarea name="items[0][description]" class="ob-input" rows="1" placeholder="{{ __('onboarding.item_description_placeholder') }}" style="font-size:0.8rem;padding:8px 10px;"></textarea>
                                </div>
                                <div class="flex items-center gap-2 pt-1">
                                    <label class="flex items-center gap-1 text-xs text-gray-500 cursor-pointer">
                                        <input type="checkbox" name="items[0][is_required]" value="1" checked class="rounded"> {{ __('onboarding.required') }}
                                    </label>
                                    <button type="button" onclick="this.closest('.template-item-row').remove()" class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash-can text-xs"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal('templateModal')" class="ob-btn ob-btn-outline">{{ __('messages.cancel') }}</button>
                <button type="submit" class="ob-btn ob-btn-primary" id="templateSubmitBtn"><i class="fa-solid fa-floppy-disk"></i> {{ __('onboarding.save_template') }}</button>
            </div>
            <input type="hidden" name="_method" id="templateMethod" value="POST">
        </form>
    </div>
</div>

{{-- ═══════════ ASSIGN ONBOARDING MODAL ═══════════ --}}
<div id="assignModal" class="modal-overlay">
    <div class="modal-content modal-content--sm">
        <div class="modal-header">
            <h2><span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-teal-500 to-cyan-500 inline-block"></span> {{ __('onboarding.assign_onboarding') }}</h2>
            <button onclick="closeModal('assignModal')" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.onboarding.assign') }}">
            @csrf
            <div class="modal-body space-y-3">
                <div>
                    <label class="ob-label">{{ __('onboarding.employee') }} <span class="text-red-500">*</span></label>
                    <select name="employee_id" class="ob-select" required>
                        <option value="">{{ __('onboarding.select_employee') }}</option>
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->name }} @if($emp->job_title)({{ $emp->job_title }})@endif</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ob-label">{{ __('onboarding.template') }} <span class="text-red-500">*</span></label>
                    <select name="template_id" class="ob-select" required>
                        <option value="">{{ __('onboarding.select_template') }}</option>
                        @foreach($templates as $t)
                        <option value="{{ $t->id }}">{{ $t->title }} ({{ __("onboarding.{$t->type}") }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ob-label">{{ __('onboarding.start_date') }}</label>
                    <input type="date" name="start_date" value="{{ now()->format('Y-m-d') }}" class="ob-input">
                </div>
                <div>
                    <label class="ob-label">{{ __('onboarding.notes') }}</label>
                    <textarea name="notes" class="ob-input" rows="2" placeholder="{{ __('onboarding.notes_placeholder') }}"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal('assignModal')" class="ob-btn ob-btn-outline">{{ __('messages.cancel') }}</button>
                <button type="submit" class="ob-btn ob-btn-primary"><i class="fa-solid fa-check"></i> {{ __('onboarding.assign_onboarding') }}</button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════════ TASKS MODAL ═══════════ --}}
<div id="tasksModal" class="modal-overlay">
    <div class="modal-content modal-content--md" id="tasksModalContent">
        <div class="modal-header">
            <h2><span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-teal-500 to-cyan-500 inline-block"></span> <span id="tasksModalTitle">{{ __('onboarding.tasks') }}</span></h2>
            <button onclick="closeModal('tasksModal')" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div id="tasksModalBody" class="modal-body">
            <p class="text-sm text-gray-400 text-center py-8"><i class="fa-solid fa-spinner fa-spin"></i> {{ __('messages.loading') ?? 'Loading...' }}</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let templateItemIndex = 1;

    function addTemplateItem() {
        const i = templateItemIndex++;
        const div = document.createElement('div');
        div.className = 'template-item-row';
        div.dataset.index = i;
        div.innerHTML = `
            <div class="handle"><i class="fa-solid fa-grip-vertical"></i></div>
            <div class="flex-1 space-y-2">
                <input name="items[${i}][title]" class="ob-input" placeholder="{{ __('onboarding.item_title_placeholder') }}" required style="font-size:0.8rem;padding:8px 10px;">
                <textarea name="items[${i}][description]" class="ob-input" rows="1" placeholder="{{ __('onboarding.item_description_placeholder') }}" style="font-size:0.8rem;padding:8px 10px;"></textarea>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <label class="flex items-center gap-1 text-xs text-gray-500 cursor-pointer">
                    <input type="checkbox" name="items[${i}][is_required]" value="1" checked class="rounded"> {{ __('onboarding.required') }}
                </label>
                <button type="button" onclick="this.closest('.template-item-row').remove()" class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash-can text-xs"></i></button>
            </div>`;
        document.getElementById('templateItems').appendChild(div);
    }

    function openModal(id) { document.getElementById(id).classList.add('active'); document.body.style.overflow = 'hidden'; }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); document.body.style.overflow = ''; }

    document.querySelectorAll('.modal-overlay').forEach(m => {
        m.addEventListener('click', function(e) { if (e.target === this) { this.classList.remove('active'); document.body.style.overflow = ''; } });
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(m => { m.classList.remove('active'); document.body.style.overflow = ''; });
        }
    });

    function editTemplate(id) {
        fetch(`/admin/onboarding/templates/${id}`)
            .then(r => r.json())
            .then(t => {
                document.getElementById('templateModalTitle').textContent = '{{ __("onboarding.edit_template") }}';
                document.getElementById('tmpl-title').value = t.title;
                document.getElementById('tmpl-type').value = t.type;
                document.getElementById('tmpl-desc').value = t.description || '';
                document.getElementById('templateMethod').value = 'PATCH';
                document.getElementById('templateForm').action = `/admin/onboarding/templates/${id}`;
                document.getElementById('templateSubmitBtn').innerHTML = '<i class="fa-solid fa-floppy-disk"></i> {{ __("onboarding.update_template") }}';

                const container = document.getElementById('templateItems');
                container.innerHTML = '';
                templateItemIndex = 0;
                (t.items || []).forEach((item, idx) => {
                    const i = templateItemIndex++;
                    const div = document.createElement('div');
                    div.className = 'template-item-row';
                    div.dataset.index = i;
                    div.innerHTML = `
                        <div class="handle"><i class="fa-solid fa-grip-vertical"></i></div>
                        <div class="flex-1 space-y-2">
                            <input type="hidden" name="items[${i}][id]" value="${item.id}">
                            <input name="items[${i}][title]" class="ob-input" value="${item.title.replace(/"/g, '&quot;')}" required style="font-size:0.8rem;padding:8px 10px;">
                            <textarea name="items[${i}][description]" class="ob-input" rows="1" style="font-size:0.8rem;padding:8px 10px;">${item.description || ''}</textarea>
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <label class="flex items-center gap-1 text-xs text-gray-500 cursor-pointer">
                                <input type="checkbox" name="items[${i}][is_required]" value="1" ${item.is_required ? 'checked' : ''} class="rounded"> {{ __('onboarding.required') }}
                            </label>
                            <button type="button" onclick="this.closest('.template-item-row').remove()" class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash-can text-xs"></i></button>
                        </div>`;
                    container.appendChild(div);
                });
                if (t.items.length === 0) addTemplateItem();
                openModal('templateModal');
            });
    }

    function openTasks(id) {
        openModal('tasksModal');
        document.getElementById('tasksModalBody').innerHTML = '<p class="text-sm text-gray-400 text-center py-8"><i class="fa-solid fa-spinner fa-spin"></i> {{ __("messages.loading") ?? "Loading..." }}</p>';
        fetch(`/admin/onboarding/${id}/tasks`)
            .then(r => r.json())
            .then(data => {
                const empName = data.employee_name || '';
                const templateName = data.template_name || '';
                document.getElementById('tasksModalTitle').textContent = `${empName} - ${templateName}`;
                let html = '';
                data.tasks.forEach(t => {
                    html += `
                    <form method="POST" action="/admin/onboarding/tasks/${t.id}/toggle" class="flex items-start gap-3 p-3 rounded-xl hover:bg-gray-50 transition ${t.is_completed ? 'bg-gray-50' : ''}">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="task-checkbox ${t.is_completed ? 'checked' : ''} flex-shrink-0 mt-0.5">${t.is_completed ? '<i class="fa-solid fa-check"></i>' : ''}</button>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-800 ${t.is_completed ? 'completed' : ''}">${t.title}</p>
                            ${t.description ? `<p class="text-xs text-gray-500 mt-0.5 ${t.is_completed ? 'completed' : ''}">${t.description}</p>` : ''}
                            <div class="flex items-center gap-3 mt-1 text-xs text-gray-400">
                                ${t.is_required ? '<span class="ob-tag bg-red-50 text-red-600">{{ __("onboarding.required") }}</span>' : '<span class="ob-tag bg-gray-100 text-gray-500">{{ __("onboarding.optional") }}</span>'}
                                ${t.is_completed ? `<span>{{ __("onboarding.completed_by") }}: ${t.completed_by_name || '-'} &middot; ${t.completed_at_formatted || ''}</span>` : ''}
                            </div>
                        </div>
                    </form>`;
                });
                html += `
                <div class="border-t border-gray-100 pt-4 mt-2 flex items-center justify-between">
                    <span class="text-sm font-bold text-gray-600">{{ __("onboarding.overall_progress") }}: ${data.done_tasks}/${data.total_tasks}</span>
                    <div class="flex gap-2">
                        ${data.status !== 'completed' ? `
                        <form method="POST" action="/admin/onboarding/${id}/complete" onsubmit="event.preventDefault(); showConfirm('{{ __("onboarding.confirm_complete") }}', () => this.submit(), { type: 'success' });">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <button class="ob-btn ob-btn-success ob-btn-sm"><i class="fa-solid fa-check"></i> {{ __("onboarding.complete_onboarding") }}</button>
                        </form>` : ''}
                        ${data.status !== 'cancelled' && data.status !== 'completed' ? `
                        <form method="POST" action="/admin/onboarding/${id}/cancel" onsubmit="event.preventDefault(); showConfirm('{{ __("onboarding.confirm_cancel") }}', () => this.submit(), { type: 'warning' });">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <button class="ob-btn ob-btn-danger ob-btn-sm"><i class="fa-solid fa-xmark"></i> {{ __("onboarding.cancel_onboarding") }}</button>
                        </form>` : ''}
                    </div>
                </div>`;
                document.getElementById('tasksModalBody').innerHTML = html;
            });
    }
</script>
@endpush
@endsection
