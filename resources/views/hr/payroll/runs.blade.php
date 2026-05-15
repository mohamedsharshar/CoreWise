@extends('layouts.dashboard')

@section('title', __('payroll.payroll_runs'))
@section('page_title', __('payroll.payroll_management'))

@section('content')
<div class="payroll-page-wrapper">

    {{-- Toast Notification --}}
    <div id="toast" class="toast-notification hidden">
        <div class="toast-content">
            <i id="toast-icon" class="fa-solid fa-check-circle"></i>
            <span id="toast-message"></span>
        </div>
        <button onclick="closeToast()" class="toast-close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    {{-- Navigation Tabs --}}
    @include('hr.payroll._tabs')

    {{-- Page Header --}}
    <div class="payroll-content-card">
        <div class="payroll-page-header">
            <div class="payroll-page-title-area">
                <h3 class="payroll-page-title">{{ __('payroll.payroll_runs') }}</h3>
                <p class="payroll-page-breadcrumb">{{ __('payroll.payroll_management') }}</p>
            </div>
        </div>

        {{-- Filter Section --}}
        <form method="GET" class="payroll-filter-section">
            <div class="payroll-search-grid">
                <select name="status" class="payroll-form-input">
                    <option value="">{{ __('payroll.status') }}</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>
                        {{ __('payroll.draft') }}
                    </option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                        {{ __('payroll.approved') }}
                    </option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>
                        {{ __('payroll.processing') }}
                    </option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>
                        {{ __('payroll.paid') }}
                    </option>
                </select>
                <button type="submit" class="payroll-filter-btn payroll-filter-btn-primary">
                    <i class="fa-solid fa-filter"></i>
                    {{ __('payroll.filter') }}
                </button>
            </div>
        </form>
    </div>

    {{-- Runs List --}}
    <div class="payroll-table-card">
        @if($runs->count() > 0)
        <div class="payroll-table-wrapper">
            <table class="payroll-table">
                <thead>
                    <tr>
                        <th>{{ __('payroll.edit') }}</th>
                        <th>{{ __('payroll.status') }}</th>
                        <th>{{ __('payroll.employee_count') }}</th>
                        <th>{{ __('payroll.total_net') }}</th>
                        <th>{{ __('payroll.payment_date') }}</th>
                        <th class="text-right">{{ __('payroll.period') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($runs as $run)
                    <tr>
                        <td class="text-center">
                            <div class="payroll-table-actions">
                                <a href="{{ route('admin.payroll.runs.show', $run->id) }}" 
                                    class="payroll-action-btn payroll-action-view" 
                                    title="{{ __('payroll.view') }}">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                                @if($run->status === 'draft')
                                <form id="delete-form-{{ $run->id }}" 
                                    action="{{ route('admin.payroll.runs.delete', $run->id) }}" 
                                    method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete({{ $run->id }})" 
                                        class="payroll-action-btn payroll-action-delete" 
                                        title="{{ __('payroll.delete') }}">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="payroll-status-badge payroll-status-{{ $run->status }}">
                                {{ __('payroll.' . $run->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-count-badge">
                                <i class="fa-solid fa-users"></i>
                                {{ $run->employee_count }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="payroll-amount payroll-amount-net" dir="ltr">
                                {{ number_format($run->total_net, 2) }}
                            </span>
                        </td>
                        <td class="text-center" dir="ltr">
                            {{ \Carbon\Carbon::parse($run->payment_date)->format('Y-m-d') }}
                        </td>
                        <td class="text-right" dir="ltr">
                            <strong>{{ $run->period }}</strong>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($runs->hasPages())
        <div class="payroll-pagination">
            {{ $runs->links() }}
        </div>
        @endif
        @else
        <div class="payroll-empty-state">
            <div class="payroll-empty-icon">
                <i class="fa-solid fa-list-ul"></i>
            </div>
            <h3 class="payroll-empty-title">{{ __('payroll.no_runs') }}</h3>
            <p class="payroll-empty-text">
                {{ __('payroll.calculate_payroll') }}
            </p>
            <a href="{{ route('admin.payroll.calculate') }}" class="payroll-empty-btn">
                <i class="fa-solid fa-calculator"></i>
                {{ __('payroll.calculate') }}
            </a>
        </div>
        @endif
    </div>

</div>
@endsection

@push('styles')
<style>
    .payroll-page-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .payroll-content-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        padding: 1.75rem;
    }

    .payroll-page-header {
        margin-bottom: 1.5rem;
    }

    .payroll-page-title-area {
        text-align: right;
    }

    .payroll-page-title {
        font-size: 1.45rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        line-height: 1.3;
    }

    .payroll-page-breadcrumb {
        font-size: 0.82rem;
        color: #00838f;
        margin-top: 4px;
        font-weight: 500;
    }

    .payroll-filter-section {
        margin-top: 1rem;
    }

    .payroll-search-grid {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 1rem;
    }

    .payroll-form-input {
        padding: 0.75rem 1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all 0.2s;
        background: #ffffff;
    }

    .payroll-form-input:focus {
        outline: none;
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
    }

    .payroll-filter-btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }

    .payroll-filter-btn-primary {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
    }

    .payroll-filter-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .payroll-table-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ecef;
        overflow: hidden;
    }

    .payroll-table-wrapper {
        overflow-x: auto;
    }

    .payroll-table {
        width: 100%;
        border-collapse: collapse;
    }

    .payroll-table thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    .payroll-table th {
        padding: 1rem;
        text-align: center;
        font-size: 0.85rem;
        font-weight: 700;
        color: #1a202c;
        border-bottom: 2px solid #e2e8f0;
    }

    .payroll-table th.text-right {
        text-align: right;
    }

    .payroll-table td {
        padding: 1rem;
        text-align: center;
        font-size: 0.9rem;
        color: #4a5568;
        border-bottom: 1px solid #f1f5f9;
    }

    .payroll-table td.text-right {
        text-align: right;
    }

    .payroll-table tbody tr:hover {
        background: #f8fafc;
    }

    .payroll-table-actions {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }

    .payroll-action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        font-size: 0.9rem;
    }

    .payroll-action-view {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
    }

    .payroll-action-view:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(30, 64, 175, 0.3);
    }

    .payroll-action-delete {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #dc2626;
    }

    .payroll-action-delete:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
    }

    .payroll-status-badge {
        padding: 0.4rem 0.9rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }

    .payroll-status-draft {
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        color: #374151;
    }

    .payroll-status-approved {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #047857;
    }

    .payroll-status-processing {
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #1e40af;
    }

    .payroll-status-paid {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
    }

    .payroll-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.9rem;
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        color: #0369a1;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .payroll-amount {
        font-weight: 700;
        font-size: 0.95rem;
    }

    .payroll-amount-net {
        color: #047857;
    }

    .payroll-empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }

    .payroll-empty-icon {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e0f7fa, #b2dfdb);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .payroll-empty-icon i {
        font-size: 2.5rem;
        color: #00838f;
    }

    .payroll-empty-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 0.5rem;
    }

    .payroll-empty-text {
        font-size: 1rem;
        color: #6b7280;
        margin: 0 0 1.5rem;
    }

    .payroll-empty-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.9rem 2rem;
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .payroll-empty-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 131, 143, 0.4);
    }

    .payroll-pagination {
        padding: 1.5rem;
        display: flex;
        justify-content: center;
    }

    .toast-notification {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        z-index: 9999;
        min-width: 300px;
        transition: all 0.3s;
    }

    .toast-notification.hidden {
        opacity: 0;
        pointer-events: none;
        transform: translateX(-50%) translateY(-20px);
    }

    .toast-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
    }

    .toast-content i {
        font-size: 1.25rem;
    }

    .toast-notification.success #toast-icon {
        color: #10b981;
    }

    .toast-notification.error #toast-icon {
        color: #ef4444;
    }

    .toast-close {
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0.25rem;
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .payroll-search-grid {
            grid-template-columns: 1fr;
        }

        .payroll-table {
            font-size: 0.85rem;
        }

        .payroll-table th,
        .payroll-table td {
            padding: 0.75rem 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');
        
        toast.className = `toast-notification ${type}`;
        toastMessage.textContent = message;
        
        setTimeout(() => toast.classList.remove('hidden'), 100);
        setTimeout(() => toast.classList.add('hidden'), 5000);
    }

    function closeToast() {
        document.getElementById('toast').classList.add('hidden');
    }

    function confirmDelete(runId) {
        showConfirm('{{ __('payroll.delete_confirm') }}', () => {
            document.getElementById('delete-form-' + runId).submit();
        }, { type: 'danger' });
    }

    @if(session('success'))
        showToast('{{ session('success') }}', 'success');
    @endif

    @if(session('error'))
        showToast('{{ session('error') }}', 'error');
    @endif
</script>
@endpush
