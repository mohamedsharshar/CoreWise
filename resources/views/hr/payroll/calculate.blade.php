@extends('layouts.dashboard')

@section('title', __('payroll.calculate_payroll'))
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
                <h3 class="payroll-page-title">{{ __('payroll.calculate_payroll') }}</h3>
                <p class="payroll-page-breadcrumb">{{ __('payroll.payroll_management') }}</p>
            </div>
        </div>
    </div>

    {{-- Calculation Form --}}
    <div class="payroll-content-card">
        <form action="{{ route('admin.payroll.calculate.process') }}" method="POST" id="calculateForm">
            @csrf

            <div class="payroll-form-grid">
                {{-- Period Selection --}}
                <div class="payroll-form-group">
                    <label class="payroll-form-label">
                        <i class="fa-solid fa-calendar"></i>
                        {{ __('payroll.select_period') }}
                    </label>
                    <input type="month" name="period" class="payroll-form-input"
                        value="{{ date('Y-m') }}" required>
                </div>

                {{-- Branch Selection --}}
                <div class="payroll-form-group">
                    <label class="payroll-form-label">
                        <i class="fa-solid fa-building"></i>
                        {{ __('payroll.branch') }}
                    </label>
                    <select name="branch_id" class="payroll-form-input">
                        <option value="">{{ __('payroll.all_branches') }}</option>
                        {{-- Add branches dynamically --}}
                    </select>
                </div>

                {{-- Department Selection --}}
                <div class="payroll-form-group">
                    <label class="payroll-form-label">
                        <i class="fa-solid fa-sitemap"></i>
                        {{ __('payroll.department') }}
                    </label>
                    <select name="department" class="payroll-form-input">
                        <option value="">{{ __('payroll.all_departments') }}</option>
                        {{-- Add departments dynamically --}}
                    </select>
                </div>
            </div>

            {{-- Employees Selection --}}
            <div class="payroll-form-group">
                <div class="payroll-section-header">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <label class="payroll-form-label">
                            <i class="fa-solid fa-users"></i>
                            {{ __('payroll.select_employees_optional') }}
                        </label>
                        <small class="payroll-form-hint">{{ __('payroll.all_employees') }}</small>
                    </div>
                    <div class="payroll-employee-search">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="employeeSearchInput" placeholder="بحث عن موظف..." class="payroll-search-input">
                    </div>
                </div>
                <div class="employees-grid-selection">
                    @foreach($employees as $employee)
                        <label class="employee-checkbox-card">
                            <input type="checkbox" name="user_ids[]" value="{{ $employee->id }}" class="hidden-checkbox">
                            <div class="employee-card-content">
                                <div class="employee-avatar">
                                    {{ mb_substr($employee->name, 0, 1) }}
                                </div>
                                <div class="employee-details">
                                    <span class="emp-name">{{ $employee->name }}</span>
                                    @if($employee->employeeSalary)
                                        <span class="emp-salary">{{ number_format($employee->employeeSalary->basic_salary, 0) }}</span>
                                    @else
                                        <span class="emp-salary no-salary">لا يوجد راتب مسجل</span>
                                    @endif
                                </div>
                                <div class="check-icon">
                                    <i class="fa-solid fa-check-circle"></i>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Pending Transactions Warning --}}
            @if($pendingTransactions->count() > 0)
            <div class="payroll-warning-box">
                <i class="fa-solid fa-exclamation-triangle"></i>
                <div>
                    <strong>{{ __('payroll.pending_transactions_warning', ['count' => $pendingTransactions->count()]) }}</strong>
                    <div class="payroll-pending-list">
                        @foreach($pendingTransactions->take(5) as $transaction)
                            @php
                                $isPositiveType = in_array($transaction->type, ['income', 'allowance', 'bonus'], true);
                            @endphp
                            <div class="payroll-pending-item">
                                {{ $transaction->user->name }} -
                                {{ $isPositiveType ? '+' : '-' }}{{ number_format($transaction->amount, 2) }}
                                ({{ $transaction->category }})
                            </div>
                        @endforeach
                        @if($pendingTransactions->count() > 5)
                            <div class="payroll-pending-more">
                                +{{ $pendingTransactions->count() - 5 }} {{ __('payroll.additional') }}
                            </div>
                        @endif
                    </div>
                    <label class="payroll-checkbox-label">
                        <input type="checkbox" name="move_pending" value="1">
                        {{ __('payroll.move_pending_to_next_month') }}
                    </label>
                </div>
            </div>
            @endif

            {{-- Submit Button --}}
            <div class="payroll-form-actions">
                <button type="submit" class="payroll-submit-btn">
                    <i class="fa-solid fa-calculator"></i>
                    {{ __('payroll.start_calculation') }}
                </button>
            </div>
        </form>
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
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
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

    .payroll-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .payroll-form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .payroll-form-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .payroll-form-label i {
        color: #00838f;
        font-size: 0.85rem;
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

    .payroll-form-hint {
        font-size: 0.8rem;
        color: #6b7280;
    }

    .payroll-warning-box {
        background: linear-gradient(135deg, #fff7ed, #fef3c7);
        border: 1.5px solid #fbbf24;
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .payroll-warning-box i {
        color: #f59e0b;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .payroll-pending-list {
        margin: 0.75rem 0;
        padding: 0.75rem;
        background: rgba(255, 255, 255, 0.7);
        border-radius: 8px;
        font-size: 0.85rem;
    }

    .payroll-pending-item {
        padding: 0.4rem 0;
        border-bottom: 1px solid rgba(251, 191, 36, 0.2);
    }

    .payroll-pending-item:last-child {
        border-bottom: none;
    }

    .payroll-pending-more {
        color: #f59e0b;
        font-weight: 600;
        margin-top: 0.5rem;
    }

    .payroll-checkbox-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.75rem;
        cursor: pointer;
        font-weight: 500;
    }

    .payroll-form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e8ecef;
    }

    .payroll-submit-btn {
        background: linear-gradient(135deg, #00838f, #00695c);
        color: #ffffff;
        padding: 0.9rem 2.5rem;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .payroll-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 131, 143, 0.4);
    }

    .payroll-employee-search {
        position: relative;
    }

    .payroll-employee-search i {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.85rem;
    }

    .payroll-search-input {
        padding: 0.5rem 2rem 0.5rem 0.75rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        width: 220px;
        transition: all 0.2s;
        background: #ffffff;
    }

    .payroll-search-input:focus {
        outline: none;
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
    }

    /* Employee Selection Grid CSS */
    .payroll-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .employees-grid-selection {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1rem;
        max-height: 320px;
        overflow-y: auto;
        padding: 0.75rem;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .employees-grid-selection::-webkit-scrollbar {
        width: 6px;
    }
    .employees-grid-selection::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 8px;
    }
    .employees-grid-selection::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 8px;
    }

    .hidden-checkbox {
        display: none;
    }

    .employee-checkbox-card {
        cursor: pointer;
        display: block;
        margin: 0;
    }

    .employee-card-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .employee-checkbox-card:hover .employee-card-content {
        border-color: #94a3b8;
    }

    .hidden-checkbox:checked + .employee-card-content {
        border-color: #00838f;
        background: #f0fdfa;
    }

    .employee-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .hidden-checkbox:checked + .employee-card-content .employee-avatar {
        background: #00838f;
        color: #ffffff;
    }

    .employee-details {
        display: flex;
        flex-direction: column;
        flex: 1;
        overflow: hidden;
    }

    .emp-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .emp-salary {
        font-size: 0.8rem;
        color: #64748b;
        margin-top: 2px;
    }

    .emp-salary.no-salary {
        color: #ef4444;
    }

    .check-icon {
        color: #00838f;
        opacity: 0;
        transform: scale(0.5);
        transition: all 0.2s ease;
        font-size: 1.2rem;
    }

    .hidden-checkbox:checked + .employee-card-content .check-icon {
        opacity: 1;
        transform: scale(1);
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
        .payroll-form-grid {
            grid-template-columns: 1fr;
        }

        .employees-grid-selection {
            grid-template-columns: 1fr;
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

    @if(session('success'))
        showToast('{{ session('success') }}', 'success');
    @endif

    @if(session('error'))
        showToast('{{ session('error') }}', 'error');
    @endif

    // Employee Search Filter
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('employeeSearchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const employeeCards = document.querySelectorAll('.employee-checkbox-card');
                
                employeeCards.forEach(card => {
                    const empName = card.querySelector('.emp-name').textContent.toLowerCase();
                    if (empName.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }

        // Trigger n8n webhook instead of direct form submission
        const calculateForm = document.getElementById('calculateForm');
        if (calculateForm) {
            calculateForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const btn = document.querySelector('.payroll-submit-btn');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري التشغيل عبر n8n...';
                btn.disabled = true;

                try {
                    const formData = new FormData(this);
                    const data = Object.fromEntries(formData.entries());
                    data.company_id = {{ auth()->user()->company_id ?? 1 }};
                    data.admin_id = {{ auth()->id() ?? 1 }};
                    data.dry_run = false; // Set to true to preview without saving

                    const response = await fetch('http://localhost:5678/webhook/webhook/payroll/full-calculation', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(data)
                    });

                    if (response.ok) {
                        const result = await response.json();
                        console.log('n8n Response:', result);
                        showToast('تم إرسال الطلب بنجاح إلى n8n وجاري الحساب', 'success');
                        setTimeout(() => {
                            window.location.href = "{{ route('admin.payroll.runs') }}";
                        }, 2500);
                    } else {
                        showToast('حدث خطأ من جهة n8n', 'error');
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }
                } catch (error) {
                    console.error('Webhook error:', error);
                    showToast('فشل الاتصال بالـ Webhook الخاص بـ n8n', 'error');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            });
        }
    });
</script>
@endpush
