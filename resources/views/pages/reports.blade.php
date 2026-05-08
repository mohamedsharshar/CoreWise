@extends('layouts.dashboard')

@section('title', __('pages.reports.title'))
@section('page_title', __('pages.reports.title'))

@push('styles')
<style>
    .reports-shell {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .reports-hero {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        padding: 1.5rem;
        color: #f8fafc;
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.16), transparent 34%),
            linear-gradient(135deg, #0b2239 0%, #0b4d63 52%, #0d8d98 100%);
        box-shadow: 0 24px 60px rgba(11, 34, 57, 0.22);
    }

    .reports-hero::after {
        content: '';
        position: absolute;
        inset-inline-end: -70px;
        inset-block-end: -90px;
        width: 210px;
        height: 210px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
    }

    .reports-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfd 100%);
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 26px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
    }

    .reports-metric {
        border-radius: 22px;
        border: 1px solid rgba(226, 232, 240, 0.95);
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfd 100%);
        padding: 1.1rem;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
    }

    .reports-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .reports-admin-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .reports-admin-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }

    .reports-admin-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.14);
    }

    .reports-admin-btn--csv {
        background: #eef2ff;
        color: #4338ca;
        border-color: #c7d2fe;
    }

    .reports-admin-btn--pdf {
        background: #ecfeff;
        color: #0e7490;
        border-color: #a5f3fc;
    }

    .reports-admin-btn--print {
        background: #fef9c3;
        color: #854d0e;
        border-color: #fde68a;
    }
</style>
@endpush

@section('content')
@php
    $exportParams = [
        'month' => $month,
        'scope' => $reportScope ?? 'employees',
    ];
    if (($reportScope ?? '') === 'user' && !empty($reportUserId)) {
        $exportParams['user_id'] = $reportUserId;
    }
@endphp

<div class="reports-shell">
    <section class="reports-hero">
        <div class="relative z-10 flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
            <div class="max-w-3xl">
                <div class="reports-pill mb-3">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>{{ __('pages.reports.filters_caption') }}</span>
                </div>
                <h1 class="text-3xl font-black sm:text-4xl">{{ __('pages.reports.title') }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-100/90 sm:text-base">
                    {{ __('pages.reports.subtitle') }}
                </p>
            </div>

            <form method="GET" class="flex flex-col gap-3 rounded-3xl bg-white/10 p-4 backdrop-blur sm:flex-row sm:items-end">
                <label class="flex flex-col gap-2 text-sm font-semibold text-white">
                    <span>{{ __('pages.reports.month_label') }}</span>
                    <input
                        type="month"
                        name="month"
                        value="{{ $month }}"
                        class="min-w-[220px] rounded-2xl border border-white/15 bg-white/90 px-4 py-3 text-slate-900 shadow-sm focus:border-white focus:outline-none focus:ring-2 focus:ring-white/30"
                    >
                </label>
                <button type="submit" class="rounded-2xl bg-white px-5 py-3 text-sm font-bold text-[#0b4d63] transition hover:bg-slate-100">
                    {{ __('pages.reports.apply') }}
                </button>
            </form>
        </div>
    </section>

    @if(!empty($canManageReports))
        <section class="reports-card p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-900">إدارة تقارير الحضور</h2>
                    <p class="mt-1 text-sm text-slate-500">اختار نطاق التقرير وحدد الشهر علشان تنزله أو تطبعه.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('dashboard.reports') }}" class="mt-5 grid gap-4 md:grid-cols-4 md:items-end">
                <label class="flex flex-col gap-2 text-sm font-semibold text-slate-600">
                    الشهر
                    <input
                        type="month"
                        name="month"
                        value="{{ $month }}"
                        class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-slate-900 shadow-sm focus:border-slate-300 focus:outline-none"
                    >
                </label>

                <label class="flex flex-col gap-2 text-sm font-semibold text-slate-600">
                    نطاق التقرير
                    <select
                        name="scope"
                        id="admin-report-scope"
                        class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-slate-900 shadow-sm focus:border-slate-300 focus:outline-none"
                    >
                        <option value="employees" {{ ($reportScope ?? 'employees') === 'employees' ? 'selected' : '' }}>كل الموظفين</option>
                        <option value="hr" {{ ($reportScope ?? '') === 'hr' ? 'selected' : '' }}>كل HR</option>
                        <option value="user" {{ ($reportScope ?? '') === 'user' ? 'selected' : '' }}>موظف/HR محدد</option>
                    </select>
                </label>

                <label id="admin-report-user" class="flex flex-col gap-2 text-sm font-semibold text-slate-600">
                    اختيار موظف
                    <select
                        name="user_id"
                        class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-slate-900 shadow-sm focus:border-slate-300 focus:outline-none"
                    >
                        <option value="">اختر موظف</option>
                        @foreach($reportUsers ?? [] as $reportUser)
                            <option value="{{ $reportUser->id }}" {{ (string) ($reportUserId ?? '') === (string) $reportUser->id ? 'selected' : '' }}>
                                {{ $reportUser->name }}{{ $reportUser->job_title ? ' - ' . $reportUser->job_title : '' }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-slate-800">
                    تحديث التقرير
                </button>
            </form>

            <div class="reports-admin-actions mt-5">
                <a href="{{ route('dashboard.reports.attendance.export', array_merge($exportParams, ['format' => 'csv'])) }}" class="reports-admin-btn reports-admin-btn--csv">
                    <i class="fa-solid fa-file-csv"></i>
                    تحميل CSV
                </a>
                <a href="{{ route('dashboard.reports.attendance.export', array_merge($exportParams, ['format' => 'pdf'])) }}" class="reports-admin-btn reports-admin-btn--pdf">
                    <i class="fa-solid fa-file-pdf"></i>
                    تحميل PDF
                </a>
                <a href="{{ route('dashboard.reports.attendance.print', $exportParams) }}" target="_blank" class="reports-admin-btn reports-admin-btn--print">
                    <i class="fa-solid fa-print"></i>
                    طباعة
                </a>
            </div>
        </section>
    @endif

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <article class="reports-metric">
            <p class="text-sm font-semibold text-slate-500">{{ __('pages.reports.summary.employees') }}</p>
            <p class="mt-3 text-3xl font-black text-slate-900">{{ number_format($overview['active_employees']) }}</p>
            <p class="mt-2 text-sm text-slate-500">
                {{ __('pages.reports.total_employees') }}: {{ number_format($overview['total_employees']) }}
                • {{ __('pages.reports.new_hires') }}: {{ number_format($overview['new_hires']) }}
            </p>
        </article>

        <article class="reports-metric">
            <p class="text-sm font-semibold text-slate-500">{{ __('pages.reports.summary.attendance_rate') }}</p>
            <p class="mt-3 text-3xl font-black text-slate-900">{{ number_format($overview['attendance_rate'], 1) }}%</p>
            <p class="mt-2 text-sm text-slate-500">
                {{ __('pages.reports.present_days') }}: {{ number_format($attendanceMetrics['present_days']) }}
                • {{ __('pages.reports.working_days') }}: {{ number_format($overview['working_days']) }}
            </p>
        </article>

        <article class="reports-metric">
            <p class="text-sm font-semibold text-slate-500">{{ __('pages.reports.summary.leave_days') }}</p>
            <p class="mt-3 text-3xl font-black text-slate-900">{{ number_format($overview['approved_leave_days'], 1) }}</p>
            <p class="mt-2 text-sm text-slate-500">
                {{ __('pages.reports.pending_requests') }}: {{ number_format($leaveMetrics['pending_requests']) }}
                • {{ __('pages.reports.approved_requests') }}: {{ number_format($leaveMetrics['approved_requests']) }}
            </p>
        </article>

        <article class="reports-metric">
            <p class="text-sm font-semibold text-slate-500">{{ __('pages.reports.summary.completion_rate') }}</p>
            <p class="mt-3 text-3xl font-black text-slate-900">{{ number_format($overview['task_completion_rate'], 1) }}%</p>
            <p class="mt-2 text-sm text-slate-500">
                {{ __('pages.reports.open_tasks_label') }}: {{ number_format($taskMetrics['open_tasks']) }}
                • {{ __('pages.reports.overdue_tasks') }}: {{ number_format($taskMetrics['overdue_tasks']) }}
            </p>
        </article>
    </section>

    <section class="reports-card p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-slate-900">معلومات التقرير</h2>
                <p class="mt-1 text-sm text-slate-500">ملخص سريع للشهر المحدد.</p>
            </div>
        </div>
        @php
            $scopeLabel = ($reportScope ?? 'employees') === 'hr'
                ? 'كل HR'
                : (($reportScope ?? 'employees') === 'user' ? 'موظف محدد' : 'كل الموظفين');
            $reportMonthLabel = \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y');
        @endphp
        <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">الشهر</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font">{{ $reportMonthLabel }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">نطاق التقرير</p>
                <p class="mt-2 text-lg font-black text-slate-900">{{ $scopeLabel }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">الموظفون النشطون</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font">{{ number_format($overview['active_employees']) }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">أيام العمل</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font">{{ number_format($overview['working_days']) }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">نسبة الحضور</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font">{{ number_format($overview['attendance_rate'], 1) }}%</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <p class="text-sm font-semibold text-slate-500">الحضور / التأخير / الغياب</p>
                <p class="mt-2 text-lg font-black text-slate-900 num-font">
                    {{ number_format($attendanceMetrics['present_days']) }} / {{ number_format($attendanceMetrics['late_days']) }} / {{ number_format($attendanceMetrics['absent_days']) }}
                </p>
            </div>
        </div>
    </section>

    <section class="reports-card p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-slate-900">{{ __('pages.reports.sections.attendance') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('pages.reports.attendance_caption') }}</p>
            </div>
            <div class="rounded-2xl bg-[#eef9fb] px-4 py-2 text-sm font-bold text-[#0b7d88]">
                {{ __('pages.reports.average_hours') }}: {{ number_format($attendanceMetrics['average_hours'], 1) }}
            </div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-2xl bg-emerald-50 p-4">
                <p class="text-sm font-semibold text-emerald-700">{{ __('pages.reports.present_days') }}</p>
                <p class="mt-2 text-3xl font-black text-emerald-900">{{ number_format($attendanceMetrics['present_days']) }}</p>
            </div>
            <div class="rounded-2xl bg-amber-50 p-4">
                <p class="text-sm font-semibold text-amber-700">{{ __('pages.reports.late_days') }}</p>
                <p class="mt-2 text-3xl font-black text-amber-900">{{ number_format($attendanceMetrics['late_days']) }}</p>
            </div>
            <div class="rounded-2xl bg-rose-50 p-4">
                <p class="text-sm font-semibold text-rose-700">{{ __('pages.reports.absent_days') }}</p>
                <p class="mt-2 text-3xl font-black text-rose-900">{{ number_format($attendanceMetrics['absent_days']) }}</p>
            </div>
            <div class="rounded-2xl bg-sky-50 p-4">
                <p class="text-sm font-semibold text-sky-700">{{ __('pages.reports.total_hours') }}</p>
                <p class="mt-2 text-3xl font-black text-sky-900">{{ number_format($attendanceMetrics['total_hours'], 1) }}</p>
            </div>
            <div class="rounded-2xl bg-violet-50 p-4">
                <p class="text-sm font-semibold text-violet-700">{{ __('pages.reports.overtime_hours') }}</p>
                <p class="mt-2 text-3xl font-black text-violet-900">{{ number_format($attendanceMetrics['overtime_hours'], 1) }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-700">{{ __('pages.reports.summary.tracked_hours') }}</p>
                <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($overview['tracked_hours'], 1) }}</p>
            </div>
        </div>
    </section>
</div>

@if(!empty($canManageReports))
@push('scripts')
<script>
    (function () {
        const scopeSelect = document.getElementById('admin-report-scope');
        const userField = document.getElementById('admin-report-user');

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
@endif

@endsection
