@extends('layouts.dashboard')

@section('page_title', __('disciplinary.page_title'))

@push('styles')
<style>
    .d-page { width: 100%; }
    .d-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; }
    .d-card .card-header { padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; gap: 12px; flex-wrap: wrap; }
    .d-card .card-header h3 { margin: 0; display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #1e293b; }
    .d-card .card-body { padding: 16px 20px; }
    .d-stat-card { background: #fff; border-radius: 14px; border: 1px solid #eceaf8; padding: 16px; }
    .d-stat-card .num { font-size: 1.7rem; line-height: 1; font-weight: 800; }
    .d-stat-card .label { font-size: 0.75rem; font-weight: 700; color: #64748b; margin-top: 4px; }
    .d-badge { padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
    .d-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .d-btn:hover { transform: translateY(-1px); }
    .d-btn-primary { background: #0b7d88; color: #fff; }
    .d-btn-primary:hover { background: #065f66; box-shadow: 0 4px 12px rgba(11, 125, 136, 0.3); }
    .d-btn-outline { background: transparent; color: #64748b; border: 1px solid #e2e8f0; }
    .d-btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
    .d-btn-danger { background: #ef4444; color: #fff; }
    .d-btn-danger:hover { background: #dc2626; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
    .d-btn-success { background: #10b981; color: #fff; }
    .d-btn-success:hover { background: #059669; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .d-btn-sm { padding: 5px 10px; font-size: 0.75rem; border-radius: 8px; }
    .d-btn-xs { padding: 3px 8px; font-size: 0.7rem; border-radius: 6px; }
    .d-table { width: 100%; border-collapse: collapse; }
    .d-table th { padding: 12px 14px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; }
    .d-table td { padding: 12px 14px; font-size: 0.85rem; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .d-table tr:last-child td { border-bottom: none; }
    .d-table tr:hover td { background: #f8fafc; }
    .d-empty { text-align: center; padding: 48px 20px; color: #94a3b8; }
    .d-empty-icon { width: 56px; height: 56px; border-radius: 14px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 24px; color: #cbd5e1; }
    .d-input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; transition: border-color 0.2s; }
    .d-input:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); background: #fff; }
    .d-select { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; font-size: 0.85rem; color: #0f172a; }
    .d-select:focus { outline: none; border-color: #0b7d88; box-shadow: 0 0 0 3px rgba(11, 125, 136, 0.1); }
    .d-label { display: block; font-size: 0.8rem; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .d-action-group { display: flex; flex-wrap: wrap; gap: 6px; }
    .d-level-bar { display: flex; gap: 4px; align-items: center; }
    .d-level-dot { width: 8px; height: 8px; border-radius: 50%; }
    .d-warning-banner { background: #fef3c7; border: 1px solid #fde68a; border-radius: 10px; padding: 10px 14px; font-size: 0.8rem; color: #92400e; display: flex; align-items: center; gap: 8px; }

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
    .modal-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; }
    .modal-grid .full-width { grid-column: 1 / -1; }
</style>
@endpush

@section('content')
@php
$actionColors = [
    'verbal_warning' => 'bg-emerald-100 text-emerald-700',
    'written_warning' => 'bg-blue-100 text-blue-700',
    'final_warning' => 'bg-amber-100 text-amber-700',
    'suspension' => 'bg-orange-100 text-orange-700',
    'termination' => 'bg-red-100 text-red-700',
];
$statusColors = [
    'pending_acknowledgment' => 'bg-amber-100 text-amber-700',
    'acknowledged' => 'bg-emerald-100 text-emerald-700',
    'disputed' => 'bg-red-100 text-red-700',
    'closed' => 'bg-gray-100 text-gray-700',
];
$actionLevels = [
    'verbal_warning' => 1, 'written_warning' => 2, 'final_warning' => 3,
    'suspension' => 4, 'termination' => 5,
];
@endphp

<div class="d-page px-2 sm:px-3 py-2 space-y-4">

    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium">
        <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="d-stat-card"><p class="num text-slate-600">{{ $stats['total'] }}</p><p class="label">{{ __('disciplinary.total_actions') }}</p></div>
        <div class="d-stat-card"><p class="num text-amber-600">{{ $stats['pending'] }}</p><p class="label">{{ __('disciplinary.pending_count') }}</p></div>
        <div class="d-stat-card"><p class="num text-red-600">{{ $stats['serious'] }}</p><p class="label">{{ __('disciplinary.serious_count') }}</p></div>
        <div class="d-stat-card"><p class="num text-emerald-600">{{ $stats['acknowledged'] }}</p><p class="label">{{ __('disciplinary.acknowledged') }}</p></div>
    </div>

    <div class="d-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-red-500 to-orange-500 inline-block"></span> {{ __('disciplinary.page_title') }}</h3>
            <div class="flex items-center gap-3">
                <form method="GET" class="flex items-center gap-2">
                    <select name="action_type" class="d-input" style="width:auto;padding:6px 10px;font-size:0.75rem;" onchange="this.form.submit()">
                        <option value="">{{ __('disciplinary.action_type') }}</option>
                        <option value="verbal_warning" @selected(request('action_type')==='verbal_warning')>{{ __('disciplinary.verbal_warning') }}</option>
                        <option value="written_warning" @selected(request('action_type')==='written_warning')>{{ __('disciplinary.written_warning') }}</option>
                        <option value="final_warning" @selected(request('action_type')==='final_warning')>{{ __('disciplinary.final_warning') }}</option>
                        <option value="suspension" @selected(request('action_type')==='suspension')>{{ __('disciplinary.suspension') }}</option>
                        <option value="termination" @selected(request('action_type')==='termination')>{{ __('disciplinary.termination') }}</option>
                    </select>
                    <select name="status" class="d-input" style="width:auto;padding:6px 10px;font-size:0.75rem;" onchange="this.form.submit()">
                        <option value="">{{ __('disciplinary.status') }}</option>
                        <option value="pending_acknowledgment" @selected(request('status')==='pending_acknowledgment')>{{ __('disciplinary.pending_acknowledgment') }}</option>
                        <option value="acknowledged" @selected(request('status')==='acknowledged')>{{ __('disciplinary.acknowledged') }}</option>
                        <option value="disputed" @selected(request('status')==='disputed')>{{ __('disciplinary.disputed') }}</option>
                        <option value="closed" @selected(request('status')==='closed')>{{ __('disciplinary.closed') }}</option>
                    </select>
                </form>
                <button onclick="openModal('createModal')" class="d-btn d-btn-primary d-btn-sm">
                    <i class="fa-solid fa-gavel"></i> {{ __('disciplinary.create_action') }}
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="d-table">
                <thead>
                    <tr>
                        <th>{{ __('disciplinary.employee') }}</th>
                        <th>{{ __('disciplinary.action_type') }}</th>
                        <th>{{ __('disciplinary.violation_type') }}</th>
                        <th>{{ __('disciplinary.status') }}</th>
                        <th>{{ __('disciplinary.action_by') }}</th>
                        <th>{{ __('disciplinary.created_at') }}</th>
                        <th>{{ __('hr_assets.actions') ?? __('dashboard.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($actions as $a)
                    @php $activeCount = $activeCounts[$a->employee_id] ?? 0; @endphp
                    <tr>
                        <td class="font-medium">
                            <div class="flex items-center gap-2">
                                <span>{{ $a->employee?->name ?? '-' }}</span>
                                @if($activeCount >= 3)
                                <i class="fa-solid fa-triangle-exclamation text-amber-500 text-xs" title="{{ __('disciplinary.accumulation_warning', ['count' => $activeCount]) }}"></i>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="d-badge {{ $actionColors[$a->action_type] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ __("disciplinary.{$a->action_type}") }}
                            </span>
                            @if($a->is_immediate)
                            <span class="d-badge bg-red-100 text-red-700 ml-1">{{ __('disciplinary.immediate') }}</span>
                            @endif
                            <div class="d-level-bar mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                <span class="d-level-dot {{ $i <= ($actionLevels[$a->action_type] ?? 0) ? 'bg-red-500' : 'bg-gray-200' }}"></span>
                                @endfor
                            </div>
                        </td>
                        <td class="text-gray-500">{{ __("disciplinary.{$a->violation_type}") }}</td>
                        <td>
                            <span class="d-badge {{ $statusColors[$a->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ __("disciplinary.{$a->status}") }}
                            </span>
                        </td>
                        <td class="text-gray-500">{{ $a->actionBy?->name ?? '-' }}</td>
                        <td class="text-gray-500">{{ $a->created_at->format('Y-m-d') }}</td>
                        <td>
                            <div class="d-action-group">
                                <button onclick="viewAction({{ $a->id }})" class="d-btn d-btn-outline d-btn-xs"><i class="fa-solid fa-eye"></i></button>
                                <form method="POST" action="{{ route('admin.disciplinary.destroy', $a) }}" onsubmit="event.preventDefault(); showConfirm('{{ __('disciplinary.confirm_delete') }}', () => this.submit(), { type: 'danger' });">
                                    @csrf @method('DELETE')
                                    <button class="d-btn d-btn-danger d-btn-xs"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7">
                        <div class="d-empty">
                            <div class="d-empty-icon"><i class="fa-solid fa-shield"></i></div>
                            <p class="font-bold text-gray-500 mb-1">{{ __('disciplinary.no_actions') }}</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($actions, 'links'))
        <div class="border-t border-gray-100 px-4 py-3">{{ $actions->links() }}</div>
        @endif
    </div>
</div>

{{-- ═══════════ CREATE ACTION MODAL ═══════════ --}}
<div id="createModal" class="modal-overlay">
    <div class="modal-content modal-content--lg">
        <div class="modal-header">
            <h2><span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-red-500 to-orange-500 inline-block"></span> {{ __('disciplinary.create_action') }}</h2>
            <button onclick="closeModal('createModal')" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.disciplinary.store') }}">
            @csrf
            <div class="modal-body">
                <div class="modal-grid">
                    <div>
                        <label class="d-label">{{ __('disciplinary.employee') }} <span class="text-red-500">*</span></label>
                        <select name="employee_id" class="d-select" required>
                            <option value="">{{ __('disciplinary.select_employee') }}</option>
                            @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} @if($emp->job_title)({{ $emp->job_title }})@endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="d-label">{{ __('disciplinary.action_type') }} <span class="text-red-500">*</span></label>
                        <select name="action_type" class="d-select" required id="actionType" onchange="toggleSuspensionFields()">
                            <option value="verbal_warning">{{ __('disciplinary.verbal_warning') }}</option>
                            <option value="written_warning">{{ __('disciplinary.written_warning') }}</option>
                            <option value="final_warning">{{ __('disciplinary.final_warning') }}</option>
                            <option value="suspension">{{ __('disciplinary.suspension') }}</option>
                            <option value="termination">{{ __('disciplinary.termination') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="d-label">{{ __('disciplinary.violation_type') }} <span class="text-red-500">*</span></label>
                        <select name="violation_type" class="d-select" required>
                            <option value="late_attendance">{{ __('disciplinary.late_attendance') }}</option>
                            <option value="unauthorized_absence">{{ __('disciplinary.unauthorized_absence') }}</option>
                            <option value="misconduct">{{ __('disciplinary.misconduct') }}</option>
                            <option value="insubordination">{{ __('disciplinary.insubordination') }}</option>
                            <option value="negligence">{{ __('disciplinary.negligence') }}</option>
                            <option value="policy_violation">{{ __('disciplinary.policy_violation') }}</option>
                            <option value="data_breach">{{ __('disciplinary.data_breach') }}</option>
                            <option value="theft">{{ __('disciplinary.theft') }}</option>
                            <option value="fraud">{{ __('disciplinary.fraud') }}</option>
                            <option value="harassment">{{ __('disciplinary.harassment') }}</option>
                            <option value="attendance_tampering">{{ __('disciplinary.attendance_tampering') }}</option>
                            <option value="other">{{ __('disciplinary.other') }}</option>
                        </select>
                    </div>
                    <div class="full-width" id="suspensionFields" style="display:none;">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="d-label">{{ __('disciplinary.suspension_days') }}</label>
                                <input type="number" name="suspension_days" class="d-input" min="1" max="365" placeholder="30">
                            </div>
                            <div>
                                <label class="d-label">{{ __('disciplinary.suspension_start') }}</label>
                                <input type="date" name="suspension_start_date" class="d-input" value="{{ now()->format('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                    <div class="full-width">
                        <label class="d-label">{{ __('disciplinary.description') }} <span class="text-red-500">*</span></label>
                        <textarea name="description" class="d-input" rows="4" placeholder="{{ __('disciplinary.description_placeholder') }}" required></textarea>
                    </div>
                    <div class="full-width">
                        <label class="d-label">{{ __('disciplinary.hr_notes') }}</label>
                        <textarea name="hr_notes" class="d-input" rows="2" placeholder="{{ __('disciplinary.hr_notes_placeholder') }}"></textarea>
                    </div>
                    <div class="full-width">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_immediate" value="1" class="rounded">
                            <span class="text-sm font-bold text-gray-700">{{ __('disciplinary.is_immediate') }}</span>
                            <i class="fa-regular fa-circle-question text-gray-400 text-xs" title="{{ __('disciplinary.is_immediate_help') }}"></i>
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal('createModal')" class="d-btn d-btn-outline">{{ __('messages.cancel') }}</button>
                <button type="submit" class="d-btn d-btn-primary"><i class="fa-solid fa-gavel"></i> {{ __('disciplinary.save_action') }}</button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════════ VIEW ACTION MODAL ═══════════ --}}
<div id="viewModal" class="modal-overlay">
    <div class="modal-content modal-content--md">
        <div class="modal-header">
            <h2><span class="w-1.5 h-5 rounded-full bg-gradient-to-b from-red-500 to-orange-500 inline-block"></span> <span id="viewModalTitle">{{ __('disciplinary.page_title') }}</span></h2>
            <button onclick="closeModal('viewModal')" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div id="viewModalBody" class="modal-body">
            <p class="text-sm text-gray-400 text-center py-8"><i class="fa-solid fa-spinner fa-spin"></i> {{ __('messages.loading') ?? 'Loading...' }}</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleSuspensionFields() {
        const val = document.getElementById('actionType').value;
        document.getElementById('suspensionFields').style.display = val === 'suspension' ? 'block' : 'none';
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

    function viewAction(id) {
        openModal('viewModal');
        document.getElementById('viewModalBody').innerHTML = '<p class="text-sm text-gray-400 text-center py-8"><i class="fa-solid fa-spinner fa-spin"></i> {{ __("messages.loading") ?? "Loading..." }}</p>';
        fetch(`/admin/disciplinary/${id}`)
            .then(r => r.json())
            .then(a => {
                const actionLabels = {
                    verbal_warning: '{{ __("disciplinary.verbal_warning") }}',
                    written_warning: '{{ __("disciplinary.written_warning") }}',
                    final_warning: '{{ __("disciplinary.final_warning") }}',
                    suspension: '{{ __("disciplinary.suspension") }}',
                    termination: '{{ __("disciplinary.termination") }}',
                };
                const violationLabels = {
                    late_attendance: '{{ __("disciplinary.late_attendance") }}',
                    unauthorized_absence: '{{ __("disciplinary.unauthorized_absence") }}',
                    misconduct: '{{ __("disciplinary.misconduct") }}',
                    insubordination: '{{ __("disciplinary.insubordination") }}',
                    negligence: '{{ __("disciplinary.negligence") }}',
                    policy_violation: '{{ __("disciplinary.policy_violation") }}',
                    data_breach: '{{ __("disciplinary.data_breach") }}',
                    theft: '{{ __("disciplinary.theft") }}',
                    fraud: '{{ __("disciplinary.fraud") }}',
                    harassment: '{{ __("disciplinary.harassment") }}',
                    attendance_tampering: '{{ __("disciplinary.attendance_tampering") }}',
                    other: '{{ __("disciplinary.other") }}',
                };
                const statusLabels = {
                    pending_acknowledgment: '{{ __("disciplinary.pending_acknowledgment") }}',
                    acknowledged: '{{ __("disciplinary.acknowledged") }}',
                    disputed: '{{ __("disciplinary.disputed") }}',
                    closed: '{{ __("disciplinary.closed") }}',
                };

                document.getElementById('viewModalTitle').textContent = `${a.employee?.name || '-'} - ${actionLabels[a.action_type] || a.action_type}`;

                let html = `
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-bold text-gray-500 mb-1">{{ __("disciplinary.employee") }}</p>
                            <p class="font-bold text-gray-800">${a.employee?.name || '-'}</p>
                            ${a.employee?.job_title ? `<p class="text-xs text-gray-500">${a.employee.job_title}</p>` : ''}
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-bold text-gray-500 mb-1">{{ __("disciplinary.action_by") }}</p>
                            <p class="font-bold text-gray-800">${a.action_by?.name || '-'}</p>
                            <p class="text-xs text-gray-500">${a.created_at ? new Date(a.created_at).toLocaleDateString() : '-'}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-bold text-gray-500 mb-1">{{ __("disciplinary.action_type") }}</p>
                            <p class="font-bold text-gray-800">${actionLabels[a.action_type] || a.action_type} ${a.is_immediate ? '<span class="d-badge bg-red-100 text-red-700">{{ __("disciplinary.immediate") }}</span>' : ''}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-bold text-gray-500 mb-1">{{ __("disciplinary.status") }}</p>
                            <p class="font-bold text-gray-800">${statusLabels[a.status] || a.status}</p>
                            ${a.acknowledged_at ? `<p class="text-xs text-gray-500">{{ __("disciplinary.acknowledged_at") }}: ${new Date(a.acknowledged_at).toLocaleDateString()}</p>` : ''}
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-bold text-gray-500 mb-1">{{ __("disciplinary.violation_type") }}</p>
                            <p class="font-bold text-gray-800">${violationLabels[a.violation_type] || a.violation_type}</p>
                        </div>
                        ${a.suspension_days ? `
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-bold text-gray-500 mb-1">{{ __("disciplinary.suspension") }}</p>
                            <p class="font-bold text-gray-800">${a.suspension_days} {{ __("disciplinary.suspension_days") }}</p>
                            ${a.suspension_start_date ? `<p class="text-xs text-gray-500">{{ __("disciplinary.suspension_start") }}: ${a.suspension_start_date}</p>` : ''}
                        </div>` : ''}
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-500 mb-1">{{ __("disciplinary.description") }}</p>
                        <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-700 whitespace-pre-wrap">${a.description}</div>
                    </div>
                    ${a.hr_notes ? `
                    <div>
                        <p class="text-xs font-bold text-gray-500 mb-1">{{ __("disciplinary.hr_notes") }}</p>
                        <div class="bg-amber-50 rounded-xl p-4 text-sm text-gray-700 whitespace-pre-wrap">${a.hr_notes}</div>
                    </div>` : ''}
                    ${a.employee_notes ? `
                    <div>
                        <p class="text-xs font-bold text-gray-500 mb-1">{{ __("disciplinary.employee_notes") }}</p>
                        <div class="bg-blue-50 rounded-xl p-4 text-sm text-gray-700 whitespace-pre-wrap">${a.employee_notes}</div>
                    </div>` : ''}
                </div>`;

                // Add acknowledge button for the employee
                @can('view', Auth::user())
                if (a.status === 'pending_acknowledgment' && a.employee_id === {{ Auth::id() }}) {
                    html += `
                    <div class="border-t border-gray-100 pt-4 mt-4">
                        <form method="POST" action="/admin/disciplinary/${a.id}/acknowledge" onsubmit="event.preventDefault(); showConfirm('{{ __("disciplinary.acknowledge_confirm") }}', () => this.submit(), { type: 'success' });">
                            @csrf
                            <div class="space-y-3">
                                <div>
                                    <label class="d-label">{{ __("disciplinary.employee_notes") }}</label>
                                    <textarea name="employee_notes" class="d-input" rows="2" placeholder="{{ __("disciplinary.employee_notes_placeholder") }}"></textarea>
                                </div>
                                <button type="submit" class="d-btn d-btn-success"><i class="fa-solid fa-check"></i> {{ __("disciplinary.acknowledge") }}</button>
                            </div>
                        </form>
                    </div>`;
                }
                @endcan

                document.getElementById('viewModalBody').innerHTML = html;
            });
    }
</script>
@endpush
@endsection
