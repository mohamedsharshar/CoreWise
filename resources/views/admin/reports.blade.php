@extends('layouts.dashboard')

@section('title', __('admin.reports_title'))
@section('page_title', __('admin.reports_page_title'))

@push('styles')
<style>
    .admin-reports-shell {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .admin-reports-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e6ecf4;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        padding: 20px;
    }

    .admin-reports-title {
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
    }

    .admin-reports-subtitle {
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 4px;
    }

    .admin-reports-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .admin-reports-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }

    .admin-reports-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.12);
    }

    .admin-reports-btn--csv {
        background: #eef2ff;
        color: #4338ca;
        border-color: #c7d2fe;
    }

    .admin-reports-btn--pdf {
        background: #ecfeff;
        color: #0e7490;
        border-color: #a5f3fc;
    }

    .admin-reports-btn--print {
        background: #fef9c3;
        color: #854d0e;
        border-color: #fde68a;
    }

    .admin-reports-form {
        display: grid;
        gap: 16px;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        align-items: end;
    }

    .admin-reports-form label {
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #1f2937;
    }

    .admin-reports-form input,
    .admin-reports-form select {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px 12px;
        background: #f8fafc;
        font-weight: 600;
        color: #0f172a;
    }

    .admin-reports-form button {
        border-radius: 12px;
        padding: 10px 16px;
        font-weight: 700;
        background: #0f172a;
        color: #fff;
        border: none;
        cursor: pointer;
    }

    .admin-reports-note {
        background: #f1f5f9;
        border-radius: 14px;
        padding: 16px;
        font-size: 0.85rem;
        color: #475569;
    }
</style>
@endpush

@section('content')
@php
    $exportParams = [
        'month' => $month,
        'scope' => $scope,
    ];
    if ($scope === 'user' && $userId) {
        $exportParams['user_id'] = $userId;
    }
@endphp

<div class="admin-reports-shell">
    <section class="admin-reports-card">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="admin-reports-title">{{ __('admin.monthly_attendance_reports') }}</h2>
                <p class="admin-reports-subtitle">{{ __('admin.reports_description') }}</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reports.index') }}" class="admin-reports-form mt-5">
            <label>
                {{ __('admin.month') }}
                <input type="month" name="month" value="{{ $month }}">
            </label>

            <label>
                {{ __('admin.report_scope') }}
                <select name="scope" id="report-scope">
                    <option value="employees" {{ $scope === 'employees' ? 'selected' : '' }}>{{ __('admin.all_employees') }}</option>
                    <option value="hr" {{ $scope === 'hr' ? 'selected' : '' }}>{{ __('admin.all_hr') }}</option>
                    <option value="user" {{ $scope === 'user' ? 'selected' : '' }}>{{ __('admin.specific_employee') }}</option>
                </select>
            </label>

            <label id="report-user-field">
                {{ __('admin.select_employee') }}
                <select name="user_id">
                    <option value="">{{ __('admin.choose_employee') }}</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ (string) $userId === (string) $user->id ? 'selected' : '' }}>
                            {{ $user->name }}{{ $user->job_title ? ' - ' . $user->job_title : '' }}
                        </option>
                    @endforeach
                </select>
            </label>

            <button type="submit">{{ __('admin.update_report') }}</button>
        </form>

        <div class="admin-reports-actions mt-5">
            <a href="{{ route('admin.reports.attendance.export', array_merge($exportParams, ['format' => 'csv'])) }}" class="admin-reports-btn admin-reports-btn--csv">
                <i class="fa-solid fa-file-csv"></i>
                {{ __('admin.download_csv') }}
            </a>
            <a href="{{ route('admin.reports.attendance.export', array_merge($exportParams, ['format' => 'pdf'])) }}" class="admin-reports-btn admin-reports-btn--pdf">
                <i class="fa-solid fa-file-pdf"></i>
                {{ __('admin.download_pdf') }}
            </a>
            <a href="{{ route('admin.reports.attendance.print', $exportParams) }}" target="_blank" class="admin-reports-btn admin-reports-btn--print">
                <i class="fa-solid fa-print"></i>
                {{ __('admin.print') }}
            </a>
        </div>
    </section>

    <section class="admin-reports-card">
        <h3 class="admin-reports-title">{{ __('admin.quick_notes') }}</h3>
        <div class="admin-reports-note mt-3">
            <p>{{ __('admin.note_employees_exclude_admin') }}</p>
            <p>{{ __('admin.note_hr_shows_all') }}</p>
            <p>{{ __('admin.note_print_opens_new_tab') }}</p>
        </div>
    </section>
</div>

@push('scripts')
<script>
    (function () {
        const scopeSelect = document.getElementById('report-scope');
        const userField = document.getElementById('report-user-field');

        function toggleUserField() {
            if (!scopeSelect || !userField) {
                return;
            }

            userField.style.display = scopeSelect.value === 'user' ? 'flex' : 'none';
        }

        if (scopeSelect) {
            scopeSelect.addEventListener('change', toggleUserField);
        }

        toggleUserField();
    })();
</script>
@endpush
@endsection
