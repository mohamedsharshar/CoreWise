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
</style>
@endpush

@section('content')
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

    <section class="grid gap-6 xl:grid-cols-[1.35fr,0.95fr]">
        <article class="reports-card p-6">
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
        </article>

        <article class="reports-card p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ __('pages.reports.sections.documents') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('pages.reports.documents_caption') }}</p>
                </div>
                <i class="fa-solid fa-folder-tree text-2xl text-[#0b7d88]"></i>
            </div>

            <div class="mt-6 grid gap-4">
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="flex items-center justify-between text-sm font-semibold text-slate-500">
                        <span>{{ __('pages.reports.documents_uploaded') }}</span>
                        <span>{{ number_format($documentMetrics['documents_uploaded']) }}</span>
                    </div>
                    <div class="mt-3 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-[#0b7d88]" style="width: {{ min(100, max(12, $documentMetrics['documents_uploaded'] * 8)) }}%"></div>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="flex items-center justify-between text-sm font-semibold text-slate-500">
                        <span>{{ __('pages.reports.pending_documents') }}</span>
                        <span>{{ number_format($documentMetrics['pending_documents']) }}</span>
                    </div>
                    <div class="mt-3 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-amber-400" style="width: {{ min(100, max(12, $documentMetrics['pending_documents'] * 12)) }}%"></div>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="flex items-center justify-between text-sm font-semibold text-slate-500">
                        <span>{{ __('pages.reports.expiring_documents') }}</span>
                        <span>{{ number_format($documentMetrics['expiring_documents']) }}</span>
                    </div>
                    <div class="mt-3 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-rose-400" style="width: {{ min(100, max(12, $documentMetrics['expiring_documents'] * 15)) }}%"></div>
                    </div>
                </div>

                <div class="mt-2 rounded-3xl bg-slate-950 p-5 text-white">
                    <p class="text-sm font-semibold text-slate-300">{{ __('pages.reports.net_payroll') }}</p>
                    <p class="mt-3 text-3xl font-black">{{ number_format($documentMetrics['net_payroll'], 0) }} {{ $documentMetrics['currency'] }}</p>
                    <p class="mt-2 text-sm text-slate-400">{{ __('pages.reports.gross_payroll') }}: {{ number_format($documentMetrics['gross_payroll'], 0) }} {{ $documentMetrics['currency'] }}</p>
                </div>
            </div>
        </article>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <article class="reports-card p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ __('pages.reports.sections.leave') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('pages.reports.leave_caption') }}</p>
                </div>
                <i class="fa-solid fa-umbrella-beach text-2xl text-[#0b7d88]"></i>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-amber-50 p-4">
                    <p class="text-sm font-semibold text-amber-700">{{ __('pages.reports.pending_requests') }}</p>
                    <p class="mt-2 text-3xl font-black text-amber-900">{{ number_format($leaveMetrics['pending_requests']) }}</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 p-4">
                    <p class="text-sm font-semibold text-emerald-700">{{ __('pages.reports.approved_requests') }}</p>
                    <p class="mt-2 text-3xl font-black text-emerald-900">{{ number_format($leaveMetrics['approved_requests']) }}</p>
                </div>
                <div class="rounded-2xl bg-rose-50 p-4">
                    <p class="text-sm font-semibold text-rose-700">{{ __('pages.reports.rejected_requests') }}</p>
                    <p class="mt-2 text-3xl font-black text-rose-900">{{ number_format($leaveMetrics['rejected_requests']) }}</p>
                </div>
            </div>

            <div class="mt-6">
                <h3 class="text-sm font-black uppercase tracking-[0.18em] text-slate-400">{{ __('pages.reports.top_leave_types') }}</h3>
                @if($leaveTypes->isEmpty())
                    <div class="mt-4 rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">
                        {{ __('pages.reports.no_leave_data') }}
                    </div>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach($leaveTypes as $leaveType)
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="font-semibold text-slate-900">{{ $leaveType['label'] }}</p>
                                    <p class="text-sm font-black text-[#0b7d88]">{{ number_format($leaveType['days'], 1) }} {{ __('dashboard.days') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </article>

        <article class="reports-card p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ __('pages.reports.sections.tasks') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('pages.reports.tasks_caption') }}</p>
                </div>
                <i class="fa-solid fa-list-check text-2xl text-[#0b7d88]"></i>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-sm font-semibold text-slate-500">{{ __('pages.reports.open_tasks_label') }}</p>
                    <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($taskMetrics['open_tasks']) }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-sm font-semibold text-slate-500">{{ __('pages.reports.overdue_tasks') }}</p>
                    <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($taskMetrics['overdue_tasks']) }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-sm font-semibold text-slate-500">{{ __('pages.reports.completed_tasks') }}</p>
                    <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($taskMetrics['completed_tasks']) }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-sm font-semibold text-slate-500">{{ __('pages.reports.tracked_hours_label') }}</p>
                    <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($taskMetrics['tracked_hours'], 1) }}</p>
                </div>
            </div>
        </article>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.25fr,0.95fr]">
        <article class="reports-card overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-6 py-5">
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ __('pages.reports.sections.departments') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('pages.reports.departments_caption') }}</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-6 py-4 text-start font-black">{{ __('pages.reports.department') }}</th>
                            <th class="px-6 py-4 text-start font-black">{{ __('pages.reports.employees') }}</th>
                            <th class="px-6 py-4 text-start font-black">{{ __('pages.reports.open_tasks') }}</th>
                            <th class="px-6 py-4 text-start font-black">{{ __('pages.reports.late_days') }}</th>
                            <th class="px-6 py-4 text-start font-black">{{ __('pages.reports.attendance_rate') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($departmentBreakdown as $department)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $department['name'] }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ number_format($department['employees']) }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ number_format($department['open_tasks']) }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ number_format($department['late_days']) }}</td>
                                <td class="px-6 py-4 font-black text-[#0b7d88]">{{ number_format($department['attendance_rate'], 1) }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">{{ __('pages.reports.no_department_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="reports-card p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ __('pages.reports.sections.attention') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('pages.reports.attention_caption') }}</p>
                </div>
                <i class="fa-solid fa-triangle-exclamation text-2xl text-amber-500"></i>
            </div>

            @if($attentionItems->isEmpty())
                <div class="mt-6 rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">
                    {{ __('pages.reports.empty_attention') }}
                </div>
            @else
                <div class="mt-6 space-y-4">
                    @foreach($attentionItems as $item)
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-black text-slate-900">{{ $item['name'] }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $item['job_title'] ?: __('pages.reports.job_title_missing') }}</p>
                                </div>
                                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">
                                    {{ number_format($item['absent_days']) }} {{ __('pages.reports.absent_days') }}
                                </span>
                            </div>
                            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                <div class="rounded-2xl bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900">
                                    {{ __('pages.reports.late_days') }}: {{ number_format($item['late_days']) }}
                                </div>
                                <div class="rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-900">
                                    {{ __('pages.reports.late_minutes') }}: {{ number_format($item['late_minutes']) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </article>
    </section>
</div>
@endsection
