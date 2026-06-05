@extends('layouts.dashboard')

@section('title', __('payroll.overtime_management'))
@section('page_title', __('payroll.payroll_management'))

@section('content')
<div class="payroll-page-wrapper">

    {{-- Navigation Tabs --}}
    @include('hr.payroll._tabs')

    {{-- Page Header: Title + Breadcrumb + Add Button --}}
    <div class="payroll-content-card">
        <div class="payroll-page-header">
            <button onclick="openAddModal()" class="payroll-add-btn">
                <i class="fa-solid fa-plus"></i>
                {{ __('payroll.add_overtime') }}
            </button>
            <div class="payroll-page-title-area">
                <h3 class="payroll-page-title">{{ __('payroll.manage_overtime') }}</h3>
                <p class="payroll-page-breadcrumb">{{ __('payroll.overtime_management') }}</p>
            </div>
        </div>

        {{-- Filter Section --}}
        <form method="GET" class="payroll-filter-section">
            <div class="payroll-filter-grid">
                {{-- Date Picker --}}
                <div class="payroll-filter-item payroll-filter-date">
                    <label class="payroll-filter-label payroll-filter-label-primary">{{ __('payroll.select_month') }}</label>
                    <div class="payroll-filter-input-wrapper">
                        <input type="month" name="month" value="{{ request('month') }}"
                            class="payroll-filter-input payroll-filter-date-input"
                            placeholder="----------  ----">
                        <i class="fa-regular fa-calendar payroll-filter-icon"></i>
                    </div>
                </div>

                {{-- Status Select --}}
                <div class="payroll-filter-item">
                    <label class="payroll-filter-label">{{ __('payroll.status') }}</label>
                    <div class="payroll-filter-select-wrapper">
                        <select name="status" class="payroll-filter-select">
                            <option value="">{{ __('payroll.all_employees') }}</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('payroll.pending') }}</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('payroll.approved') }}</option>
                        </select>
                    </div>
                </div>

                {{-- Overtime Type Select --}}
                <div class="payroll-filter-item">
                    <label class="payroll-filter-label">{{ __('payroll.overtime_type') }}</label>
                    <div class="payroll-filter-select-wrapper">
                        <select name="overtime_type" class="payroll-filter-select">
                            <option value="">{{ __('payroll.all_employees') }}</option>
                            <option value="regular" {{ request('overtime_type') == 'regular' ? 'selected' : '' }}>{{ __('payroll.regular') }}</option>
                            <option value="weekend" {{ request('overtime_type') == 'weekend' ? 'selected' : '' }}>{{ __('payroll.weekend') }}</option>
                            <option value="holiday" {{ request('overtime_type') == 'holiday' ? 'selected' : '' }}>{{ __('payroll.holiday') }}</option>
                        </select>
                    </div>
                </div>

                {{-- Employee Select --}}
                <div class="payroll-filter-item">
                    <label class="payroll-filter-label">{{ __('payroll.select_employee') }}</label>
                    <div class="payroll-filter-select-wrapper">
                        <select name="user_id" class="payroll-filter-select">
                            <option value="">{{ __('payroll.all_employees') }}</option>
                            @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ request('user_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="payroll-filter-actions">
                    <button type="submit" class="payroll-filter-btn payroll-filter-btn-primary">
                        <i class="fa-solid fa-filter"></i>
                        {{ __('payroll.filter') }}
                    </button>
                    <button type="button" onclick="window.location.href='{{ route('admin.payroll.overtime') }}'" class="payroll-filter-btn payroll-filter-btn-reset">
                        <i class="fa-solid fa-rotate-right"></i>
                        {{ __('payroll.cancel') }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Section --}}
    <div class="payroll-table-card">
        <div class="payroll-table-wrapper">
            <table class="payroll-table">
                <thead>
                    <tr>
                        <th>{{ __('payroll.edit') }}</th>
                        <th>{{ __('payroll.status') }}</th>
                        <th>{{ __('payroll.total_amount') }}</th>
                        <th>{{ __('payroll.hourly_rate') }}</th>
                        <th>{{ __('payroll.hours') }}</th>
                        <th>{{ __('payroll.overtime_type') }}</th>
                        <th>{{ __('payroll.overtime_date') }}</th>
                        <th class="text-right">{{ __('payroll.employee_name') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($overtimes as $overtime)
                    <tr>
                        <td class="text-center">
                            @if(!$overtime->payroll_run_id)
                            <div class="payroll-table-actions">
                                <button onclick="openEditModal({{ $overtime->id }}, {{ json_encode($overtime) }})" class="payroll-action-btn payroll-action-edit" title="{{ __('payroll.edit') }}">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.payroll.overtime.delete', $overtime->id) }}" method="POST" class="inline" onsubmit="event.preventDefault(); showConfirm('{{ __('payroll.delete') }}?', () => this.submit(), { type: 'danger' })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="payroll-action-btn payroll-action-delete" title="{{ __('payroll.delete') }}">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="payroll-locked-icon">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="payroll-status-badge {{ $overtime->status === 'approved' ? 'payroll-status-approved' : 'payroll-status-pending' }}">
                                {{ __('payroll.' . $overtime->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount payroll-amount-income" dir="ltr">
                                {{ number_format($overtime->total_amount, 2) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-rate" dir="ltr">{{ number_format($overtime->hourly_rate, 2) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-hours">{{ $overtime->hours }}</span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-overtime-type-badge
                                        {{ $overtime->overtime_type === 'regular' ? 'payroll-ot-regular' : '' }}
                                        {{ $overtime->overtime_type === 'weekend' ? 'payroll-ot-weekend' : '' }}
                                        {{ $overtime->overtime_type === 'holiday' ? 'payroll-ot-holiday' : '' }}">
                                {{ __('payroll.' . $overtime->overtime_type) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-date">{{ $overtime->overtime_date ? $overtime->overtime_date->format('M Y d') : '-' }}</span>
                        </td>
                        <td class="text-right">
                            <div class="payroll-employee-cell">
                                <div>
                                    <p class="payroll-employee-name">{{ $overtime->user->name }}</p>
                                    <p class="payroll-employee-id">{{ $overtime->user->employee_id ?? '#N/A' }}</p>
                                </div>
                                <div class="payroll-employee-avatar">
                                    {{ substr($overtime->user->name, 0, 2) }}
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="payroll-empty-state">
                            <div class="payroll-empty-content">
                                <div class="payroll-empty-icon">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <p class="payroll-empty-title">{{ __('payroll.no_overtime') }}</p>
                                <p class="payroll-empty-subtitle">{{ __('Click the button above to add your first overtime record') }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($overtimes->hasPages())
        <div class="payroll-pagination">
            <span class="payroll-pagination-info">
                عرض {{ $overtimes->firstItem() }} إلى {{ $overtimes->lastItem() }} من أصل {{ $overtimes->total() }} سجل
            </span>
            <div class="payroll-pagination-buttons">
                @if ($overtimes->onFirstPage())
                <button disabled class="payroll-page-btn disabled">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
                @else
                <a href="{{ $overtimes->previousPageUrl() }}" class="payroll-page-btn">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </a>
                @endif

                @for ($i = 1; $i <= $overtimes->lastPage(); $i++)
                    @if ($i == $overtimes->currentPage())
                    <button class="payroll-page-btn active">{{ $i }}</button>
                    @else
                    <a href="{{ $overtimes->url($i) }}" class="payroll-page-btn">{{ $i }}</a>
                    @endif
                    @endfor

                    @if ($overtimes->hasMorePages())
                    <a href="{{ $overtimes->nextPageUrl() }}" class="payroll-page-btn">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </a>
                    @else
                    <button disabled class="payroll-page-btn disabled">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    @endif
            </div>
        </div>
        @endif
    </div>

</div>

{{-- Add/Edit Modal --}}
<div id="overtimeModal" class="payroll-modal hidden">
    <div class="payroll-modal-backdrop" onclick="closeModal()"></div>
    <div class="payroll-modal-content">
        <div class="payroll-modal-header">
            <h3 id="modalTitle">{{ __('payroll.add_overtime') }}</h3>
            <button onclick="closeModal()" class="payroll-modal-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="overtimeForm" method="POST" class="payroll-modal-body">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="POST">

            <div class="payroll-form-grid">
                <div class="payroll-form-full">
                    <label class="payroll-form-label">{{ __('payroll.select_employee') }} *</label>
                    <select name="user_id" id="user_id" required class="payroll-form-input">
                        <option value="" data-salary="0">{{ __('payroll.select_employee') }}</option>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" data-salary="{{ $employee->employeeSalary ? $employee->employeeSalary->basic_salary : 0 }}">{{ $employee->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="payroll-form-label">{{ __('payroll.overtime_date') }} *</label>
                    <input type="date" name="overtime_date" id="overtime_date" required class="payroll-form-input">
                </div>

                <div>
                    <label class="payroll-form-label">{{ __('payroll.hours') }} *</label>
                    <input type="number" step="0.5" name="hours" id="hours" required class="payroll-form-input">
                </div>

                <div>
                    <label class="payroll-form-label">{{ __('payroll.overtime_type') }} *</label>
                    <select name="overtime_type" id="overtime_type" required class="payroll-form-input">
                        <option value="regular">{{ __('payroll.regular') }}</option>
                        <option value="weekend">{{ __('payroll.weekend') }}</option>
                        <option value="holiday">{{ __('payroll.holiday') }}</option>
                    </select>
                </div>

                <div>
                    <label class="payroll-form-label">{{ __('payroll.hourly_rate') }} *</label>
                    <input type="number" step="0.01" name="hourly_rate" id="hourly_rate" required class="payroll-form-input">
                </div>

                <div class="payroll-form-full">
                    <label class="payroll-form-label">{{ __('payroll.description') }}</label>
                    <textarea name="reason" id="reason" rows="3" class="payroll-form-input payroll-form-textarea"></textarea>
                </div>
            </div>

            <div class="payroll-modal-footer">
                <button type="submit" class="payroll-submit-btn">
                    <i class="fa-solid fa-save"></i>
                    {{ __('payroll.save') }}
                </button>
                <button type="button" onclick="closeModal()" class="payroll-cancel-btn">
                    {{ __('payroll.cancel') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ===== Payroll Page Layout ===== */
    .payroll-page-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        --payroll-primary: #00838f;
        --payroll-primary-dark: #00695c;
        --payroll-primary-soft: #e0f2f1;
        --payroll-bg: #f8fafc;
        --payroll-surface: #ffffff;
        --payroll-border: #e2e8f0;
        --payroll-text: #1e293b;
        --payroll-muted: #64748b;
        --payroll-muted-light: #94a3b8;
        --payroll-success: #10b981;
        --payroll-warning: #f59e0b;
        --payroll-danger: #ef4444;
        --payroll-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
    }

    /* ===== Content Card ===== */
    .payroll-content-card {
        background: var(--payroll-surface);
        border-radius: 18px;
        box-shadow: var(--payroll-shadow);
        border: 1px solid var(--payroll-border);
        padding: 1.75rem;
    }

    /* ===== Page Header ===== */
    .payroll-page-header {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .payroll-page-title-area {
        text-align: right;
        order: 2;
    }

    .payroll-page-title {
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--payroll-text);
        margin: 0;
        line-height: 1.3;
    }

    .payroll-page-breadcrumb {
        font-size: 0.82rem;
        color: var(--payroll-primary);
        margin-top: 4px;
        font-weight: 500;
    }

    .payroll-add-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 11px 24px;
        background: linear-gradient(135deg, var(--payroll-primary), var(--payroll-primary-dark));
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 14px rgba(0, 131, 143, 0.25);
        white-space: nowrap;
        order: 1;
    }

    .payroll-add-btn:hover {
        background: linear-gradient(135deg, var(--payroll-primary-dark), var(--payroll-primary));
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 131, 143, 0.35);
    }

    .payroll-add-btn i {
        background: rgba(255, 255, 255, 0.2);
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 0.75rem;
    }

    /* ===== Filter Section ===== */
    .payroll-filter-section {
        background: linear-gradient(135deg, var(--payroll-bg), var(--payroll-primary-soft));
        border-radius: 14px;
        padding: 1.25rem;
        border: 1px solid var(--payroll-border);
    }

    .payroll-filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr auto;
        gap: 0.875rem;
        align-items: end;
    }

    .payroll-filter-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--payroll-muted);
        margin-bottom: 6px;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .payroll-filter-label-primary {
        color: var(--payroll-primary);
    }

    .payroll-filter-input-wrapper {
        position: relative;
    }

    .payroll-filter-input {
        width: 100%;
        background: var(--payroll-surface);
        border: 1.5px solid var(--payroll-border);
        color: var(--payroll-text);
        font-size: 0.82rem;
        border-radius: 10px;
        padding: 10px 14px;
        transition: all 0.25s ease;
        text-align: center;
        font-weight: 500;
    }

    .payroll-filter-input:focus {
        border-color: var(--payroll-primary);
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.12);
        outline: none;
    }

    .payroll-filter-date-input {
        padding-right: 38px;
    }

    .payroll-filter-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--payroll-muted-light);
        font-size: 0.85rem;
        pointer-events: none;
    }

    .payroll-filter-select-wrapper {
        position: relative;
    }

    .payroll-filter-select {
        width: 100%;
        background: var(--payroll-surface);
        border: 1.5px solid var(--payroll-border);
        color: var(--payroll-text);
        font-size: 0.82rem;
        font-weight: 600;
        border-radius: 10px;
        padding: 10px 14px;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        text-align: center;
        text-align-last: center;
        transition: all 0.25s ease;
    }

    .payroll-filter-select:focus {
        border-color: var(--payroll-primary);
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.12);
        outline: none;
    }

    .payroll-filter-select:hover {
        border-color: var(--payroll-primary);
    }

    .payroll-filter-select option {
        background: var(--payroll-surface);
        color: var(--payroll-text);
        padding: 8px;
    }

    .payroll-filter-actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .payroll-filter-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.82rem;
        cursor: pointer;
        transition: all 0.25s ease;
        border: none;
        white-space: nowrap;
    }

    .payroll-filter-btn-primary {
        background: linear-gradient(135deg, var(--payroll-primary), var(--payroll-primary-dark));
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(0, 131, 143, 0.22);
    }

    .payroll-filter-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 16px rgba(0, 131, 143, 0.35);
    }

    .payroll-filter-btn-reset {
        background: var(--payroll-bg);
        color: var(--payroll-muted);
        border: 1px solid var(--payroll-border);
        padding: 10px 12px;
    }

    .payroll-filter-btn-reset:hover {
        background: var(--payroll-surface);
        color: var(--payroll-text);
    }

    /* ===== Table Card ===== */
    .payroll-table-card {
        background: var(--payroll-surface);
        border-radius: 18px;
        box-shadow: var(--payroll-shadow);
        border: 1px solid var(--payroll-border);
        overflow: hidden;
    }

    .payroll-table-wrapper {
        overflow-x: auto;
    }

    .payroll-table {
        width: 100%;
        text-align: right;
        border-collapse: collapse;
    }

    .payroll-table thead {
        background: var(--payroll-bg);
        border-bottom: 2px solid var(--payroll-border);
    }

    .payroll-table thead th {
        padding: 14px 20px;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--payroll-muted);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        text-align: center;
        white-space: nowrap;
    }

    .payroll-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.2s ease;
    }

    .payroll-table tbody tr:hover {
        background: var(--payroll-primary-soft);
    }

    .payroll-table tbody td {
        padding: 14px 20px;
        vertical-align: middle;
    }

    /* ===== Table Cell Styles ===== */
    .payroll-table-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        opacity: 0.5;
        transition: opacity 0.25s ease;
    }

    .payroll-table tbody tr:hover .payroll-table-actions {
        opacity: 1;
    }

    .payroll-action-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.85rem;
        background: transparent;
    }

    .payroll-action-edit {
        color: var(--payroll-primary);
    }

    .payroll-action-edit:hover {
        background: var(--payroll-primary-soft);
    }

    .payroll-action-delete {
        color: var(--payroll-danger);
    }

    .payroll-action-delete:hover {
        background: #fef2f2;
    }

    .payroll-locked-icon {
        color: #d1d5db;
        font-size: 0.8rem;
    }

    .payroll-status-badge {
        display: inline-flex;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .payroll-status-approved {
        background: #ecfdf5;
        color: var(--payroll-success);
        border: 1px solid #6ee7b7;
    }

    .payroll-status-pending {
        background: #fffbeb;
        color: var(--payroll-warning);
        border: 1px solid #fcd34d;
    }

    .payroll-date {
        font-size: 0.82rem;
        color: var(--payroll-muted);
        font-family: 'Inter', sans-serif;
    }

    .payroll-amount {
        font-size: 0.88rem;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
    }

    .payroll-amount-income {
        color: var(--payroll-success);
    }

    .payroll-rate {
        font-size: 0.82rem;
        color: var(--payroll-text);
        font-family: 'Inter', sans-serif;
        font-weight: 500;
    }

    .payroll-hours {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--payroll-text);
        font-family: 'Inter', sans-serif;
    }

    .payroll-overtime-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .payroll-ot-regular {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .payroll-ot-weekend {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fcd34d;
    }

    .payroll-ot-holiday {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .payroll-employee-cell {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .payroll-employee-name {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--payroll-text);
        margin: 0;
    }

    .payroll-employee-id {
        font-size: 0.68rem;
        color: var(--payroll-muted-light);
        font-family: 'Inter', sans-serif;
        margin: 2px 0 0;
    }

    .payroll-employee-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--payroll-primary-soft), #b2dfdb);
        color: var(--payroll-primary-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.72rem;
        flex-shrink: 0;
        border: 2px solid #cfeeee;
    }

    /* ===== Empty State ===== */
    .payroll-empty-state {
        padding: 4rem 2rem !important;
        text-align: center;
    }

    .payroll-empty-content {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .payroll-empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--payroll-primary-soft), #cfeeee);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .payroll-empty-icon i {
        font-size: 2rem;
        color: var(--payroll-primary);
    }

    .payroll-empty-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--payroll-muted);
        margin: 0 0 6px;
    }

    .payroll-empty-subtitle {
        font-size: 0.82rem;
        color: var(--payroll-muted-light);
        margin: 0;
    }

    /* ===== Pagination ===== */
    .payroll-pagination {
        padding: 14px 20px;
        border-top: 1px solid var(--payroll-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--payroll-bg);
    }

    .payroll-pagination-info {
        font-size: 0.75rem;
        color: var(--payroll-muted);
        font-weight: 600;
    }

    .payroll-pagination-buttons {
        display: flex;
        gap: 4px;
    }

    .payroll-page-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid var(--payroll-border);
        background: var(--payroll-surface);
        color: var(--payroll-muted);
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .payroll-page-btn:hover:not(.disabled):not(.active) {
        border-color: var(--payroll-primary);
        color: var(--payroll-primary);
    }

    .payroll-page-btn.active {
        background: linear-gradient(135deg, var(--payroll-primary), var(--payroll-primary-dark));
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 2px 8px rgba(0, 131, 143, 0.25);
    }

    .payroll-page-btn.disabled {
        color: #d1d5db;
        cursor: not-allowed;
        background: var(--payroll-bg);
    }

    /* ===== Modal ===== */
    .payroll-modal {
        position: fixed;
        inset: 0;
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .payroll-modal.hidden {
        display: none;
    }

    .payroll-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(4px);
    }

    .payroll-modal-content {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 540px;
        overflow: hidden;
        position: relative;
        z-index: 1;
        animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(10px);
        }

        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .payroll-modal-header {
        background: linear-gradient(135deg, var(--payroll-primary), var(--payroll-primary-dark));
        padding: 18px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .payroll-modal-header h3 {
        color: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        margin: 0;
    }

    .payroll-modal-close {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.15);
        border: none;
        color: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 1rem;
    }

    .payroll-modal-close:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    .payroll-modal-body {
        padding: 24px;
    }

    .payroll-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .payroll-form-full {
        grid-column: span 2;
    }

    .payroll-form-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--payroll-text);
        margin-bottom: 6px;
    }

    .payroll-form-input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 0.85rem;
        color: #0f172a;
        background: #f8fafc;
        transition: all 0.25s ease;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .payroll-form-input:focus {
        border-color: var(--payroll-primary);
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.12);
        outline: none;
    }

    .payroll-form-textarea {
        resize: vertical;
        min-height: 80px;
    }

    .payroll-modal-footer {
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid var(--payroll-border);
        display: flex;
        gap: 10px;
    }

    .payroll-submit-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        background: linear-gradient(135deg, var(--payroll-primary), var(--payroll-primary-dark));
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 3px 10px rgba(0, 131, 143, 0.22);
    }

    .payroll-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 16px rgba(0, 131, 143, 0.32);
    }

    .payroll-cancel-btn {
        padding: 11px 24px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .payroll-cancel-btn:hover {
        background: var(--payroll-bg);
        border-color: var(--payroll-muted-light);
    }

    /* ===== Responsive ===== */
    @media (max-width: 1024px) {
        .payroll-filter-grid {
            grid-template-columns: 1fr 1fr;
        }

        .payroll-filter-actions {
            grid-column: span 2;
            justify-content: flex-start;
        }
    }

    @media (max-width: 768px) {
        .payroll-page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .payroll-page-title-area {
            order: 1;
        }

        .payroll-add-btn {
            order: 2;
            justify-content: center;
        }

        .payroll-filter-grid {
            grid-template-columns: 1fr;
        }

        .payroll-filter-actions {
            grid-column: span 1;
        }

        .payroll-content-card {
            padding: 1.25rem;
        }

        .payroll-pagination {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    const overtimeUpdateUrlTemplate = '{{ route('admin.payroll.overtime.update', ['id' => '__ID__']) }}';

    function openAddModal() {
        document.getElementById('modalTitle').textContent = '{{ __('payroll.add_overtime') }}';
        document.getElementById('overtimeForm').action = '{{ route('admin.payroll.overtime.store') }}';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('overtimeForm').reset();
        document.getElementById('overtimeModal').classList.remove('hidden');
    }

    function openEditModal(id, overtime) {
        document.getElementById('modalTitle').textContent = '{{ __('payroll.edit') }}';
        document.getElementById('overtimeForm').action = overtimeUpdateUrlTemplate.replace('__ID__', id);
        document.getElementById('formMethod').value = 'PATCH';

        document.getElementById('user_id').value = overtime.user_id;
        document.getElementById('overtime_date').value = overtime.overtime_date;
        document.getElementById('hours').value = overtime.hours;
        document.getElementById('overtime_type').value = overtime.overtime_type;
        document.getElementById('hourly_rate').value = overtime.hourly_rate;
        document.getElementById('reason').value = overtime.reason || '';

        document.getElementById('overtimeModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('overtimeModal').classList.add('hidden');
    }

    // Auto-calculate hourly rate
    function calculateHourlyRate() {
        const employeeSelect = document.getElementById('user_id');
        const typeSelect = document.getElementById('overtime_type');
        const rateInput = document.getElementById('hourly_rate');
        
        // Only auto-calculate if creating a new record (when formMethod is POST)
        // If editing (PATCH), we might want to let the user keep the saved rate unless they change employee/type
        // But for simplicity and consistency, let's auto-calculate whenever the inputs change.
        if (!employeeSelect.value) {
            rateInput.value = '';
            return;
        }

        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        const basicSalary = parseFloat(selectedOption.getAttribute('data-salary')) || 0;
        
        if (basicSalary > 0) {
            // Standard calculation: Basic Salary / 30 days / 8 hours = Basic / 240
            let baseRate = basicSalary / 240;
            let multiplier = 1;

            if (typeSelect.value === 'weekend') multiplier = 1.5;
            else if (typeSelect.value === 'holiday') multiplier = 2.0;

            rateInput.value = (baseRate * multiplier).toFixed(2);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('user_id').addEventListener('change', calculateHourlyRate);
        document.getElementById('overtime_type').addEventListener('change', calculateHourlyRate);
    });
</script>
@endpush
