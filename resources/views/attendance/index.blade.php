@extends('layouts.dashboard')

@section('title', __('attendance.title'))
@section('page_title', __('attendance.title'))

@push('styles')
<style>
    .attendance-page {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        width: 100%;
    }

    .attendance-hero-grid {
        display: grid;
        gap: 1.25rem;
        align-items: start;
    }

    @media (min-width: 1280px) {
        .attendance-hero-grid {
            grid-template-columns: minmax(0, 1.45fr) minmax(340px, 0.95fr);
            direction: ltr;
        }

        .attendance-hero-grid > * {
            min-width: 0;
            direction: rtl;
        }
    }

    .clock-display {
        font-family: 'Courier New', monospace;
        font-size: clamp(2.25rem, 3vw, 3.5rem);
        font-weight: bold;
        color: #00838f;
        letter-spacing: 0.08em;
        line-height: 1;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .status-present { background: #d1fae5; color: #065f46; }
    .status-late { background: #fed7aa; color: #92400e; }
    .status-absent { background: #fee2e2; color: #991b1b; }
    .status-partial { background: #ede9fe; color: #6d28d9; }
    .status-half_day { background: #dbeafe; color: #1e40af; }
    .status-full_day { background: #d1fae5; color: #065f46; }

    .stat-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfd 100%);
        border-radius: 18px;
        padding: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
        transition: all 0.2s ease;
        height: 100%;
        border: 1px solid rgba(226, 232, 240, 0.9);
    }

    .stat-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }

    .compact-card {
        background: white;
        border-radius: 24px;
        padding: clamp(1rem, 1.6vw, 1.5rem);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.07);
        border: 1px solid rgba(226, 232, 240, 0.7);
    }

    .compact-card--dense {
        padding: 1.25rem;
    }

    .leave-mini-card {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 0.95rem 1rem;
        border-radius: 18px;
        border: 1px solid transparent;
    }

    .attendance-details summary {
        list-style: none;
    }

    .attendance-details summary::-webkit-details-marker {
        display: none;
    }

    .attendance-details[open] .details-chevron {
        transform: rotate(180deg);
    }

    .details-chevron {
        transition: transform 0.2s ease;
    }

    .attendance-table-wrap {
        max-height: 360px;
        overflow: auto;
    }

    .leave-modal-panel {
        width: min(100%, 800px);
        border-radius: 24px;
        max-height: calc(100dvh - 1.5rem);
        overflow-x: hidden;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfd 100%);
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 28px 70px rgba(15, 23, 42, 0.28);
    }

    .leave-modal-overlay {
        display: flex;
        align-items: flex-start;
        justify-content: center;
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    .leave-modal-header {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.18), transparent 36%),
            linear-gradient(135deg, #0d8d98 0%, #0b7285 55%, #095d72 100%);
    }

    .leave-modal-header::after {
        content: '';
        position: absolute;
        inset-inline-end: -70px;
        inset-block-end: -70px;
        width: 190px;
        height: 190px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
    }

    .leave-modal-body {
        display: flex;
        flex-direction: column;
        gap: 0.72rem;
        padding: 0.75rem;
        background: linear-gradient(180deg, #f8fbfd 0%, #ffffff 26%);
    }

    .leave-modal-section {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 20px;
        padding: 0.8rem;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }

    .leave-modal-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.55rem;
        color: #334155;
        font-size: 0.88rem;
        font-weight: 700;
    }

    .leave-modal-label i {
        color: #0a7f8a;
    }

    .leave-modal-field,
    .leave-modal-textarea,
    .leave-modal-select {
        width: 100%;
        border: 1.5px solid #d9e2ec;
        border-radius: 18px;
        background: #ffffff;
        padding: 0.82rem 0.95rem;
        color: #0f172a;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    .leave-modal-field:focus,
    .leave-modal-textarea:focus,
    .leave-modal-select:focus {
        outline: none;
        border-color: #0d8d98;
        box-shadow: 0 0 0 4px rgba(13, 141, 152, 0.12);
    }

    .leave-modal-textarea {
        min-height: 96px;
        resize: vertical;
    }

    .leave-modal-date-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }

    .leave-balance-chip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        border-radius: 16px;
        padding: 0.7rem 0.8rem;
        border: 1px solid transparent;
    }

    .leave-select-wrap {
        position: relative;
    }

    .leave-modal-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-inline-start: 2.9rem;
        padding-inline-end: 1rem;
        cursor: pointer;
        font-weight: 700;
        background:
            linear-gradient(180deg, #ffffff 0%, #f8fbfd 100%);
    }

    .leave-modal-select option {
        color: #0f172a;
        background: #ffffff;
    }

    .leave-select-chevron {
        position: absolute;
        inset-inline-start: 1rem;
        top: 50%;
        transform: translateY(-50%);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.9rem;
        height: 1.9rem;
        border-radius: 999px;
        background: rgba(13, 141, 152, 0.08);
        color: #0b7d88;
        pointer-events: none;
    }

    .leave-type-selected {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-top: 0.68rem;
        border: 1px solid rgba(191, 219, 254, 0.95);
        border-radius: 18px;
        padding: 0.72rem 0.9rem;
        background: linear-gradient(180deg, #f9fdff 0%, #f2fbfd 100%);
    }

    .leave-type-selected.is-empty {
        color: #94a3b8;
        border-style: dashed;
        background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    }

    .leave-type-selected__copy {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.12rem;
    }

    .leave-type-selected__meta {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.78rem;
        font-weight: 700;
        color: #0b7d88;
        background: rgba(13, 141, 152, 0.08);
        border-radius: 999px;
        padding: 0.35rem 0.65rem;
    }

    .leave-upload-card {
        border: 2px dashed #cbd5e1;
        border-radius: 18px;
        padding: 0.8rem;
        background:
            linear-gradient(180deg, rgba(245, 251, 252, 0.9) 0%, rgba(255, 255, 255, 0.95) 100%);
        text-align: center;
        transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
    }

    .leave-upload-card:hover {
        border-color: #0d8d98;
        transform: translateY(-1px);
        box-shadow: 0 12px 30px rgba(13, 141, 152, 0.08);
    }

    .leave-modal-footer {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.85rem;
        margin-top: 0.2rem;
    }

    .leave-modal-details-section #duration-display {
        padding: 0.72rem 0.85rem;
    }

    .leave-days-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.72rem;
        min-height: 68px;
    }

    .leave-days-summary__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2.55rem;
        height: 2.55rem;
        border-radius: 15px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff;
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.22);
        flex-shrink: 0;
    }

    .leave-days-summary__meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.12rem;
        text-align: right;
        margin-inline-start: auto;
    }

    .leave-days-summary__label {
        font-size: 0.78rem;
        font-weight: 800;
        color: #2563eb;
    }

    .leave-days-summary__hint {
        font-size: 0.7rem;
        color: #64748b;
    }

    .leave-days-summary__value {
        font-size: clamp(1.55rem, 1.8vw, 1.95rem);
        line-height: 1;
        font-weight: 900;
        color: #2456d3;
    }

    .leave-days-summary__unit {
        margin-top: 0.18rem;
        font-size: 0.75rem;
        font-weight: 800;
        color: #2563eb;
    }

    @media (min-width: 768px) {
        .leave-modal-overlay {
            align-items: center;
        }

        .leave-modal-date-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1024px) {
        .leave-modal-body {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(220px, 0.92fr);
            gap: 0.8rem;
            align-items: start;
        }

        .leave-modal-type-section,
        .leave-modal-footer {
            grid-column: 1 / -1;
        }

        .leave-modal-details-section {
            min-height: 100%;
        }

        .leave-modal-date-grid.has-duration {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(170px, 0.78fr);
            align-items: stretch;
        }

        .leave-modal-date-grid.has-duration #duration-display {
            height: 100%;
        }

        .leave-modal-date-grid.has-duration .leave-days-summary {
            min-height: 100%;
        }

        .leave-modal-attachment-section .leave-upload-card {
            min-height: 132px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

    }

    .leave-submit-button {
        background: #0b7d88 !important;
        color: #ffffff !important;
        border: 1px solid #0b7d88 !important;
        background-image: none !important;
    }

    .leave-submit-button:hover {
        background: #096973 !important;
        color: #ffffff !important;
    }

    .leave-submit-button:focus,
    .leave-submit-button:active {
        color: #ffffff !important;
        background: #096973 !important;
    }

    .leave-validation-error {
        margin-top: 0.45rem;
        font-size: 0.78rem;
        font-weight: 700;
        color: #dc2626;
        display: none;
    }

    .leave-validation-error.is-visible {
        display: block;
    }

    .leave-field-invalid {
        border-color: rgba(220, 38, 38, 0.65) !important;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.08) !important;
    }

    @media (max-width: 768px) {
        .leave-modal-panel {
            max-height: calc(100dvh - 1rem);
        }

        .leave-modal-body {
            padding: 0.72rem;
        }

        .leave-modal-section {
            padding: 0.74rem;
            border-radius: 18px;
        }

        .leave-modal-footer {
            grid-template-columns: 1fr;
        }

        .leave-days-summary {
            min-height: 64px;
        }

        .leave-days-summary__icon {
            width: 2.35rem;
            height: 2.35rem;
            border-radius: 14px;
        }
    }

    @media (max-width: 1280px) {
        .attendance-table-wrap {
            max-height: none;
        }
    }

    @media (max-width: 768px) {
        .compact-card--dense {
            padding: 1rem;
        }

        .leave-mini-card {
            align-items: flex-start;
        }
    }

    .animate-slideIn {
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX({{ app()->getLocale() == 'ar' ? '-' : '' }}100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>
@endpush

@section('content')
<div class="attendance-page max-w-[1500px] mx-auto">
    {{-- Section 1: Hero (Check-in/out + Clock + Summary) --}}
    @livewire('attendance-manager')

    {{-- Section 2: Leave Balance --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <div class="flex items-center gap-2 mb-4">
            <i class="fa-solid fa-umbrella-beach text-teal-600"></i>
            <h3 class="text-sm font-bold text-slate-800">{{ __('dashboard.leave_balance') }}</h3>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 divide-x rtl:divide-x-reverse divide-slate-100">
            <div class="px-4 first:ps-0 last:pe-0">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 text-sm"><i class="fa-solid fa-umbrella-beach"></i></span>
                    <div>
                        <p class="text-[11px] text-slate-500 font-semibold">{{ __('dashboard.annual_leave') }}</p>
                        <p class="text-xl font-bold text-slate-800 num-font">{{ number_format($leaveBalance->getRemaining('annual'), 1) }}</p>
                    </div>
                </div>
            </div>
            <div class="px-4 first:ps-0 last:pe-0">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-red-50 text-red-500 flex items-center justify-center shrink-0 text-sm"><i class="fa-solid fa-notes-medical"></i></span>
                    <div>
                        <p class="text-[11px] text-slate-500 font-semibold">{{ __('dashboard.sick_leave') }}</p>
                        <p class="text-xl font-bold text-slate-800 num-font">{{ number_format($leaveBalance->getRemaining('sick'), 1) }}</p>
                    </div>
                </div>
            </div>
            <div class="px-4 first:ps-0 last:pe-0">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center shrink-0 text-sm"><i class="fa-solid fa-house"></i></span>
                    <div>
                        <p class="text-[11px] text-slate-500 font-semibold">{{ __('dashboard.personal_leave') }}</p>
                        <p class="text-xl font-bold text-slate-800 num-font">{{ number_format($leaveBalance->getRemaining('personal'), 1) }}</p>
                    </div>
                </div>
            </div>
            <div class="px-4 first:ps-0 last:pe-0">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-purple-50 text-purple-500 flex items-center justify-center shrink-0 text-sm"><i class="fa-solid fa-plane-departure"></i></span>
                    <div>
                        <p class="text-[11px] text-slate-500 font-semibold">{{ __('dashboard.travel_hours') }}</p>
                        <p class="text-xl font-bold text-slate-800 num-font">{{ number_format($leaveBalance->getRemaining('travel'), 1) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 3: Monthly Stats --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-chart-simple text-teal-600"></i>
                <h3 class="text-sm font-bold text-slate-800">{{ __('attendance.monthly_statistics') }}</h3>
                <span class="text-[11px] text-slate-500">{{ now()->translatedFormat('F Y') }}</span>
            </div>
            <a href="{{ route('dashboard.attendance.all') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700 transition">{{ __('attendance.view_full_report') }} <i class="fa-solid fa-arrow-left me-1"></i></a>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-emerald-50 rounded-xl p-4 text-center">
                <p class="text-[11px] text-emerald-600 font-semibold mb-1">{{ __('attendance.present_days') }}</p>
                <p class="text-2xl font-bold text-emerald-700 num-font">{{ $monthStats['present_days'] }}</p>
            </div>
            <div class="bg-red-50 rounded-xl p-4 text-center">
                <p class="text-[11px] text-red-500 font-semibold mb-1">{{ __('attendance.absent_days') }}</p>
                <p class="text-2xl font-bold text-red-600 num-font">{{ $monthStats['absent_days'] }}</p>
            </div>
            <div class="bg-amber-50 rounded-xl p-4 text-center">
                <p class="text-[11px] text-amber-600 font-semibold mb-1">{{ __('attendance.late_days') }}</p>
                <p class="text-2xl font-bold text-amber-700 num-font">{{ $monthStats['late_days'] }}</p>
            </div>
        </div>
    </div>

    {{-- Section 4: Recent Attendance --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-2">
                <i class="fa-regular fa-calendar text-teal-600"></i>
                <h3 class="text-sm font-bold text-slate-800">{{ __('attendance.recent_attendance') }}</h3>
            </div>
            <a href="{{ route('dashboard.attendance.all') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700 transition">{{ __('attendance.view_all') }} <i class="fa-solid fa-arrow-left me-1"></i></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="text-start py-2.5 px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('attendance.date') }}</th>
                        <th class="text-start py-2.5 px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('attendance.in') }}</th>
                        <th class="text-start py-2.5 px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('attendance.out') }}</th>
                        <th class="text-start py-2.5 px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('attendance.hours_worked') }}</th>
                        <th class="text-start py-2.5 px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('attendance.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAttendance as $record)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                            <td class="py-2.5 px-3">
                                <span class="text-sm font-semibold text-slate-800">{{ $record->date->format('d M') }}</span>
                                <span class="text-xs text-slate-400 ms-1">{{ $record->date->translatedFormat('D') }}</span>
                            </td>
                            <td class="py-2.5 px-3 text-sm text-slate-700 num-font">{{ $record->check_in_time ? $record->check_in_time->format('h:i A') : '--:--' }}</td>
                            <td class="py-2.5 px-3 text-sm text-slate-700 num-font">{{ $record->check_out_time ? $record->check_out_time->format('h:i A') : '--:--' }}</td>
                            <td class="py-2.5 px-3">
                                @if($record->total_hours)
                                    <span class="text-sm font-semibold text-slate-800 num-font">{{ floor($record->total_hours) }}h {{ round(($record->total_hours - floor($record->total_hours)) * 60) }}m</span>
                                @else
                                    <span class="text-sm text-slate-400">--</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3">
                                @php
                                    $statusColors = ['present' => 'bg-emerald-50 text-emerald-600', 'late' => 'bg-amber-50 text-amber-600', 'absent' => 'bg-red-50 text-red-600', 'partial' => 'bg-violet-50 text-violet-600', 'half_day' => 'bg-blue-50 text-blue-600', 'full_day' => 'bg-emerald-50 text-emerald-600'];
                                    $sc = $statusColors[$record->status] ?? 'bg-slate-100 text-slate-600';
                                @endphp
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $sc }}">
                                    {{ __("attendance.{$record->status}") }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                <i class="fa-solid fa-calendar-xmark text-2xl mb-2 opacity-30"></i>
                                <p class="text-sm">{{ __('attendance.no_records') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Leave Request Modal --}}
    <div id="leave-request-modal" class="fixed inset-0 z-50 bg-slate-950/55 backdrop-blur-sm px-4 py-3 md:px-6 md:py-4" style="display: none;">
        <div class="leave-modal-panel mx-auto max-w-lg">
            <div class="leave-modal-header px-5 py-3.5 text-white md:px-6 md:py-4 rounded-t-2xl">
                <div class="relative z-10 flex items-start justify-between gap-4">
                    <button type="button" onclick="closeLeaveRequestModal()" class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/18 text-white transition hover:bg-white/28">
                        <i class="fa-solid fa-times text-lg"></i>
                    </button>
                    <div class="flex-1 text-right">
                        <h3 class="text-xl font-black tracking-tight">{{ __('dashboard.request_leave') }}</h3>
                        <p class="mt-0.5 text-[13px] text-white/80">{{ __('attendance.fill_leave_details') }}</p>
                    </div>
                </div>
            </div>
            <form id="leave-request-form" class="p-5 space-y-4 bg-white rounded-b-2xl" novalidate>
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">{{ __('attendance.leave_type') }}</label>
                    <select name="leave_type" id="leave_type" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-teal-500 focus:ring-1 focus:ring-teal-500/20">
                        <option value="">{{ __('attendance.select_leave_type') }}</option>
                        <option value="annual" data-balance="{{ number_format($leaveBalance->getRemaining('annual'), 1) }}">{{ __('dashboard.annual_leave') }}</option>
                        <option value="sick" data-balance="{{ number_format($leaveBalance->getRemaining('sick'), 1) }}">{{ __('dashboard.sick_leave') }}</option>
                        <option value="personal" data-balance="{{ number_format($leaveBalance->getRemaining('personal'), 1) }}">{{ __('dashboard.personal_leave') }}</option>
                        <option value="travel" data-balance="{{ number_format($leaveBalance->getRemaining('travel'), 1) }}">{{ __('dashboard.travel_hours') }}</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">{{ __('attendance.start_date') }}</label>
                        <input type="date" name="start_date" id="start_date" min="{{ date('Y-m-d') }}" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-teal-500 focus:ring-1 focus:ring-teal-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">{{ __('attendance.end_date') }}</label>
                        <input type="date" name="end_date" id="end_date" min="{{ date('Y-m-d') }}" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-teal-500 focus:ring-1 focus:ring-teal-500/20">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">{{ __('attendance.reason') }} <span class="text-red-500">*</span></label>
                    <textarea name="reason" id="reason" rows="3" maxlength="500" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-teal-500 focus:ring-1 focus:ring-teal-500/20" placeholder="{{ __('attendance.reason_placeholder') }}"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeLeaveRequestModal()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition">{{ __('attendance.cancel') }}</button>
                    <button type="submit" class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-xl transition shadow-sm">{{ __('dashboard.request_leave') }}</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Success/Error Toast Notification --}}
    <div id="toast-notification" class="hidden fixed top-4 {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} z-[60] animate-slideIn">
        <div id="toast-content" class="bg-white rounded-2xl shadow-2xl p-6 max-w-md border-l-4 flex items-start gap-4">
            <div id="toast-icon" class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center">
                <i class="text-2xl"></i>
            </div>
            <div class="flex-1">
                <h4 id="toast-title" class="font-bold text-lg mb-1"></h4>
                <p id="toast-message" class="text-sm text-gray-600"></p>
            </div>
            <button onclick="closeToast()" class="flex-shrink-0 text-gray-400 hover:text-gray-600 transition">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>
    </div>

    {{-- Cancel Checkout Modal --}}
    <div id="attendance-cancel-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" onclick="if (event.target === this) closeAttendanceCancelModal()">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-5" onclick="event.stopPropagation()">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fa-solid fa-exclamation-triangle"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800">{{ __('attendance.cancel_checkout') }}</h3>
                    <p class="text-xs text-slate-500">{{ __('attendance.cancel_checkout_confirm') }}</p>
                </div>
            </div>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 mb-4">
                <p class="text-xs text-amber-700">{{ __('attendance.cancel_checkout_info_title') }}</p>
            </div>
            <div class="flex gap-2 justify-end">
                <button type="button" onclick="closeAttendanceCancelModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition">{{ __('attendance.cancel') }}</button>
                <button type="button" id="attendance-cancel-confirm-btn" onclick="submitAttendanceCancelCheckout()" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold rounded-xl transition shadow-sm disabled:opacity-50">
                    <span id="attendance-cancel-confirm-text">{{ __('attendance.confirm') }}</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
                    <div class="leave-upload-card" onclick="document.getElementById('attachment').click()">
                        <div class="mx-auto mb-2 flex h-11 w-11 items-center justify-center rounded-[18px] bg-cyan-50 text-cyan-700 shadow-sm">
                            <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-800">{{ __('attendance.click_to_upload') }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">PDF, JPG, PNG</p>
                        <p class="mt-1 text-[11px] text-slate-400">{{ __('attendance.max_5mb') }}</p>
                        <input type="file" name="attachment" id="attachment" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                    </div>
                    <p id="file-name" class="mt-3 hidden rounded-2xl bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-600"></p>
                </div>

                {{-- Action Buttons --}}
                <div class="leave-modal-footer flex-col-reverse gap-3 border-t border-slate-200/80 pt-2 sm:flex-row">
                    <button type="button" onclick="closeLeaveRequestModal()" class="w-full rounded-2xl bg-slate-100 px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-200 sm:w-auto sm:min-w-[170px]">
                        <i class="fa-solid fa-times {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('attendance.cancel') }}
                    </button>
                    <button type="submit" class="leave-submit-button w-full rounded-2xl px-6 py-3 text-sm font-bold shadow-lg shadow-cyan-900/15 transition sm:w-auto sm:min-w-[220px]">
                        <i class="fa-solid fa-paper-plane {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('attendance.submit_request') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Toast Notification Functions
function showToast(type, title, message) {
    const toast = document.getElementById('toast-notification');
    const toastContent = document.getElementById('toast-content');
    const toastIcon = document.getElementById('toast-icon');
    const toastIconElement = toastIcon.querySelector('i');
    const toastTitle = document.getElementById('toast-title');
    const toastMessage = document.getElementById('toast-message');

    // Reset classes
    toastContent.className = 'bg-white rounded-2xl shadow-2xl p-6 max-w-md border-l-4 flex items-start gap-4';
    toastIcon.className = 'flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center';
    toastIconElement.className = 'text-2xl';

    if (type === 'success') {
        toastContent.classList.add('border-green-500');
        toastIcon.classList.add('bg-green-100');
        toastIconElement.classList.add('fa-solid', 'fa-check-circle', 'text-green-600');
        toastTitle.className = 'font-bold text-lg mb-1 text-green-800';
    } else if (type === 'error') {
        toastContent.classList.add('border-red-500');
        toastIcon.classList.add('bg-red-100');
        toastIconElement.classList.add('fa-solid', 'fa-exclamation-circle', 'text-red-600');
        toastTitle.className = 'font-bold text-lg mb-1 text-red-800';
    } else if (type === 'warning') {
        toastContent.classList.add('border-amber-500');
        toastIcon.classList.add('bg-amber-100');
        toastIconElement.classList.add('fa-solid', 'fa-triangle-exclamation', 'text-amber-600');
        toastTitle.className = 'font-bold text-lg mb-1 text-amber-800';
    }

    toastTitle.textContent = title;
    toastMessage.textContent = message;

    toast.classList.remove('hidden');

    // Auto close after 5 seconds
    setTimeout(() => {
        closeToast();
    }, 5000);
}

function closeToast() {
    const toast = document.getElementById('toast-notification');
    toast.classList.add('hidden');
}

// Update clock every second
function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('{{ app()->getLocale() }}', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    });
    const dateString = now.toLocaleDateString('{{ app()->getLocale() }}', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    document.getElementById('current-time').textContent = timeString;
    document.getElementById('current-date').textContent = dateString;
}

updateClock();
setInterval(updateClock, 1000);

// Leave Request Modal Functions
function openLeaveRequestModal() {
    const modal = document.getElementById('leave-request-modal');
    if (!modal) {
        return;
    }

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLeaveRequestModal() {
    const modal = document.getElementById('leave-request-modal');
    const form = document.getElementById('leave-request-form');
    const durationDisplay = document.getElementById('duration-display');
    const fileName = document.getElementById('file-name');

    if (!modal || !form || !durationDisplay || !fileName) {
        return;
    }

    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
    form.reset();
    durationDisplay.classList.add('hidden');
    document.getElementById('leave-modal-date-grid')?.classList.remove('has-duration');
    document.getElementById('total_days_input')?.remove();
    fileName.classList.add('hidden');
    clearLeaveRequestValidation();
    resetLeaveTypeSelection();
}

function setLeaveValidationError(fieldKey, message) {
    const errorElement = document.getElementById(`${fieldKey}_error`);
    const targetElement = document.getElementById(fieldKey);

    if (errorElement) {
        errorElement.textContent = message;
        errorElement.classList.add('is-visible');
    }

    if (targetElement) {
        targetElement.classList.add('leave-field-invalid');
    }
}

function clearLeaveValidationError(fieldKey) {
    const errorElement = document.getElementById(`${fieldKey}_error`);
    const targetElement = document.getElementById(fieldKey);

    if (errorElement) {
        errorElement.textContent = '';
        errorElement.classList.remove('is-visible');
    }

    if (targetElement) {
        targetElement.classList.remove('leave-field-invalid');
    }
}

function clearLeaveRequestValidation() {
    ['leave_type', 'start_date', 'end_date', 'reason'].forEach(clearLeaveValidationError);
}

function validateLeaveRequestForm() {
    clearLeaveRequestValidation();

    const leaveTypeValue = document.getElementById('leave_type')?.value?.trim();
    const startDate = document.getElementById('start_date')?.value;
    const endDate = document.getElementById('end_date')?.value;
    const reason = document.getElementById('reason')?.value?.trim() ?? '';
    let firstInvalidField = null;

    const markInvalid = (fieldKey, message) => {
        setLeaveValidationError(fieldKey, message);
        if (!firstInvalidField) {
            firstInvalidField = fieldKey;
        }
    };

    if (!leaveTypeValue) {
        markInvalid('leave_type', '{{ app()->getLocale() == "ar" ? "يرجى اختيار نوع الإجازة" : "Please select a leave type" }}');
    }

    if (!startDate) {
        markInvalid('start_date', '{{ app()->getLocale() == "ar" ? "يرجى إدخال تاريخ البداية" : "Please enter a start date" }}');
    }

    if (!endDate) {
        markInvalid('end_date', '{{ app()->getLocale() == "ar" ? "يرجى إدخال تاريخ النهاية" : "Please enter an end date" }}');
    }

    if (startDate && endDate && new Date(endDate) < new Date(startDate)) {
        markInvalid('end_date', '{{ __("attendance.end_date_error") }}');
    }

    if (!reason) {
        markInvalid('reason', '{{ app()->getLocale() == "ar" ? "يرجى كتابة سبب طلب الإجازة" : "Please enter the leave request reason" }}');
    } else if (reason.length < 10) {
        markInvalid('reason', '{{ __("attendance.min_10_chars") }}');
    }

    if (reason.length > 500) {
        markInvalid('reason', '{{ app()->getLocale() == "ar" ? "الحد الأقصى 500 حرف" : "Maximum 500 characters" }}');
    }

    if (firstInvalidField) {
        document.getElementById(firstInvalidField)?.focus?.();
        return false;
    }

    return true;
}

function updateLeaveTypeSelection() {
    const input = document.getElementById('leave_type');
    const selectedBox = document.getElementById('leave-type-selected');
    const selectedText = document.getElementById('leave-type-selected-text');
    const selectedHint = document.getElementById('leave-type-selected-hint');
    const selectedBalance = document.getElementById('leave-type-selected-balance');
    const selectedOption = input?.selectedOptions?.[0];

    if (!input || !selectedBox || !selectedText || !selectedHint || !selectedBalance) {
        return;
    }

    const value = input.value ?? '';
    const label = selectedOption?.dataset?.label ?? '';
    const balance = selectedOption?.dataset?.balance ?? '';

    if (value) {
        selectedBox.classList.remove('is-empty');
        selectedText.textContent = label;
        selectedHint.textContent = '{{ app()->getLocale() == "ar" ? "الرصيد المتاح لهذا النوع" : "Available balance for this leave type" }}';
        selectedBalance.textContent = balance;
        selectedBalance.classList.remove('hidden');
        clearLeaveValidationError('leave_type');
    } else {
        selectedBox.classList.add('is-empty');
        selectedText.textContent = '{{ __("attendance.select_leave_type") }}';
        selectedHint.textContent = '{{ app()->getLocale() == "ar" ? "سيظهر الرصيد المتاح بعد الاختيار" : "Available balance will appear after selection" }}';
        selectedBalance.textContent = '';
        selectedBalance.classList.add('hidden');
    }
}

function resetLeaveTypeSelection() {
    const input = document.getElementById('leave_type');
    if (input) {
        input.value = '';
    }

    updateLeaveTypeSelection();
}

function openAttendanceCancelModal() {
    const modal = document.getElementById('attendance-cancel-modal');
    if (!modal) {
        return;
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeAttendanceCancelModal() {
    const modal = document.getElementById('attendance-cancel-modal');
    const confirmButton = document.getElementById('attendance-cancel-confirm-btn');
    const confirmText = document.getElementById('attendance-cancel-confirm-text');

    if (modal) {
        modal.classList.add('hidden');
    }

    if (confirmButton) {
        confirmButton.disabled = false;
    }

    if (confirmText) {
        confirmText.innerHTML = '<i class="fa-solid fa-check {{ app()->getLocale() == "ar" ? "ml-2" : "mr-2" }}"></i> {{ __("attendance.confirm") }}';
    }

    document.body.style.overflow = 'auto';
}

async function submitAttendanceCancelCheckout() {
    const confirmButton = document.getElementById('attendance-cancel-confirm-btn');
    const confirmText = document.getElementById('attendance-cancel-confirm-text');

    if (!confirmButton || !confirmText || confirmButton.disabled) {
        return;
    }

    confirmButton.disabled = true;
    confirmText.innerHTML = '<i class="fa-solid fa-spinner fa-spin {{ app()->getLocale() == "ar" ? "ml-2" : "mr-2" }}"></i> {{ __("attendance.processing") }}...';

    try {
        const response = await fetch('{{ route("dashboard.attendance.cancel.checkout") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        });

        const data = await response.json();

        if (response.ok && data.success) {
            closeAttendanceCancelModal();
            showToast('success', '{{ __("attendance.cancel_checkout") }}', data.message);
            setTimeout(() => window.location.reload(), 700);
            return;
        }

        closeAttendanceCancelModal();
        showToast('error', '{{ __("attendance.error_occurred") }}', data.message || '{{ __("attendance.error_occurred") }}');
    } catch (error) {
        console.error('Error cancelling check-out:', error);
        closeAttendanceCancelModal();
        showToast('error', '{{ __("attendance.error_occurred") }}', '{{ __("attendance.error_occurred") }}');
    }
}

// Calculate duration when dates change
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const reasonInput = document.getElementById('reason');
    const attachmentInput = document.getElementById('attachment');
    const leaveTypeSelect = document.getElementById('leave_type');

    if (startDateInput && endDateInput) {
        startDateInput.addEventListener('change', calculateDuration);
        endDateInput.addEventListener('change', calculateDuration);
        startDateInput.addEventListener('change', () => clearLeaveValidationError('start_date'));
        endDateInput.addEventListener('change', () => clearLeaveValidationError('end_date'));

        // Also trigger on input to show immediately
        startDateInput.addEventListener('input', calculateDuration);
        endDateInput.addEventListener('input', calculateDuration);
        startDateInput.addEventListener('input', () => clearLeaveValidationError('start_date'));
        endDateInput.addEventListener('input', () => clearLeaveValidationError('end_date'));
    }

    if (reasonInput) {
        reasonInput.addEventListener('input', () => clearLeaveValidationError('reason'));
        reasonInput.addEventListener('blur', () => {
            if (reasonInput.value.trim().length >= 10) {
                clearLeaveValidationError('reason');
            }
        });
    }

    if (attachmentInput) {
        attachmentInput.addEventListener('change', function() {
            const fileName = document.getElementById('file-name');
            if (this.files.length > 0) {
                fileName.textContent = 'Attachment: ' + this.files[0].name;
                fileName.classList.remove('hidden');
            } else {
                fileName.classList.add('hidden');
            }
        });
    }

    if (leaveTypeSelect) {
        leaveTypeSelect.addEventListener('change', updateLeaveTypeSelection);
        leaveTypeSelect.addEventListener('input', updateLeaveTypeSelection);
        resetLeaveTypeSelection();
    }
});

function calculateDuration() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const durationDisplay = document.getElementById('duration-display');
    const dateGrid = document.getElementById('leave-modal-date-grid');

    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);

        if (end >= start) {
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

            document.getElementById('total-days').textContent = diffDays;
            durationDisplay.classList.remove('hidden');
            dateGrid?.classList.add('has-duration');

            // Store the calculated days in a hidden input
            let hiddenInput = document.getElementById('total_days_input');
            if (!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.id = 'total_days_input';
                hiddenInput.name = 'total_days';
                document.getElementById('leave-request-form').appendChild(hiddenInput);
            }
            hiddenInput.value = diffDays;
        } else {
            durationDisplay.classList.add('hidden');
            dateGrid?.classList.remove('has-duration');
            const hiddenInput = document.getElementById('total_days_input');
            if (hiddenInput) {
                hiddenInput.remove();
            }
        }
    } else {
        durationDisplay.classList.add('hidden');
        dateGrid?.classList.remove('has-duration');
        document.getElementById('total_days_input')?.remove();
    }
}

// Submit Leave Request
document.getElementById('leave-request-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    if (!validateLeaveRequestForm()) {
        showToast('error', '{{ __("attendance.error_occurred") }}', '{{ app()->getLocale() == "ar" ? "يرجى مراجعة الحقول المطلوبة" : "Please review the required fields" }}');
        return;
    }

    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin {{ app()->getLocale() == "ar" ? "ml-2" : "mr-2" }}"></i> {{ __("attendance.processing") }}...';

    const formData = new FormData(this);

    try {
        const response = await fetch('{{ route("dashboard.attendance.leave.request") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData
        });

        const data = await response.json();

        if (response.ok && data.success) {
            // Success
            closeLeaveRequestModal();
            showToast('success', '{{ __("attendance.submit_request") }}', data.message);
            setTimeout(() => window.location.reload(), 2000);
        } else {
            // Error
            let errorMessage = data.message || '{{ __("attendance.error_occurred") }}';

            // Handle validation errors
            if (data.errors) {
                const errors = Object.values(data.errors).flat();
                errorMessage = errors.join('\n');
            }

            console.error('Leave request error:', data);
            showToast('error', '{{ __("attendance.error_occurred") }}', errorMessage);
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }

    } catch (error) {
        console.error('Error submitting leave request:', error);
        showToast('error', '{{ __("attendance.error_occurred") }}', '{{ __("attendance.error_occurred") }}');
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    }
});

// Close modal on outside click
document.getElementById('leave-request-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLeaveRequestModal();
    }
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAttendanceCancelModal();
        closeLeaveRequestModal();
    }
});

(function() {
    if (window.__attendanceManagerScriptsInitialized) {
        return;
    }

    window.__attendanceManagerScriptsInitialized = true;

    let liveHoursInterval = null;
    let loggedTimeSyncInterval = null;
    let userLocation = null;
    let gpsRetryCount = 0;
    const GPS_MAX_RETRIES = 2;
    const ATTENDANCE_DEBUG = window.ATTENDANCE_DEBUG === true;

    window.attendanceDebug = function(...args) {
        if (ATTENDANCE_DEBUG) {
            console.debug(...args);
        }
    };

    function findClosestLivewireRoot(element) {
        let current = element instanceof Element ? element : null;

        while (current) {
            if (current.__livewire || (current.hasAttribute && current.hasAttribute('wire:id'))) {
                return current;
            }

            current = current.parentElement;
        }

        return null;
    }

    function getAttendanceRoot(element = null) {
        if (element) {
            const directRoot = findClosestLivewireRoot(element);

            if (directRoot) {
                return directRoot;
            }
        }

        const explicitRoot = document.querySelector('#attendance-manager-root[wire\\:id]');

        if (explicitRoot) {
            return explicitRoot;
        }

        const markedRoot = document.getElementById('attendance-manager-root')
            || document.querySelector('[data-attendance-livewire-root]');

        if (markedRoot) {
            return markedRoot;
        }

        const selectors = [
            '[data-check-in-time]',
            '#live-hours',
            '#logged-time-display',
            '#cancel-modal-overlay',
            'button[onclick*="handleAttendanceAction"]'
        ];

        for (const selector of selectors) {
            const candidate = document.querySelector(selector);
            const root = findClosestLivewireRoot(candidate);

            if (root) {
                return root;
            }
        }

        return null;
    }

    const attendanceEndpoints = {
        checkIn: '{{ route("dashboard.attendance.checkin") }}',
        checkOut: '{{ route("dashboard.attendance.checkout") }}',
    };

    function initializeLiveCounter() {
        if (liveHoursInterval) {
            clearInterval(liveHoursInterval);
            liveHoursInterval = null;
        }

        if (loggedTimeSyncInterval) {
            clearInterval(loggedTimeSyncInterval);
            loggedTimeSyncInterval = null;
        }

        const root = getAttendanceRoot();
        const checkInTimeElement = root?.querySelector('[data-check-in-time]');

        if (!checkInTimeElement) {
            return;
        }

        const checkInTime = checkInTimeElement.dataset.checkInTime;

        if (!checkInTime) {
            return;
        }

        const loggedTimeElement = root.querySelector('[data-logged-time]');
        const initialLoggedTime = loggedTimeElement ? parseInt(loggedTimeElement.dataset.loggedTime, 10) : 0;

        function updateLiveHours() {
            const liveRoot = getAttendanceRoot();

            if (!liveRoot) {
                return;
            }

            const checkIn = new Date(checkInTime);
            const now = new Date();
            const diffInMs = now.getTime() - checkIn.getTime();
            const totalSeconds = Math.floor(diffInMs / 1000);

            const hoursDisplay = liveRoot.querySelector('#hours-display');
            const minutesDisplay = liveRoot.querySelector('#minutes-display');
            const secondsDisplay = liveRoot.querySelector('#seconds-display');

            if (hoursDisplay) hoursDisplay.textContent = Math.floor(totalSeconds / 3600);
            if (minutesDisplay) minutesDisplay.textContent = Math.floor((totalSeconds % 3600) / 60);
            if (secondsDisplay) secondsDisplay.textContent = totalSeconds % 60;
        }

        function updateLoggedTimeDisplay() {
            const liveRoot = getAttendanceRoot();
            const loggedTimeDisplay = liveRoot?.querySelector('#logged-time-display');

            if (!loggedTimeDisplay || Number.isNaN(initialLoggedTime)) {
                return;
            }

            const loggedHours = Math.floor(initialLoggedTime / 3600);
            const loggedMinutes = Math.floor((initialLoggedTime % 3600) / 60);
            loggedTimeDisplay.textContent = loggedHours + 'h ' + loggedMinutes + 'm';
        }

        updateLiveHours();
        updateLoggedTimeDisplay();

        liveHoursInterval = setInterval(updateLiveHours, 1000);

        loggedTimeSyncInterval = setInterval(function() {
            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(response => response.text()).then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newLoggedTimeElement = doc.getElementById('logged-time-display');
                const liveRoot = getAttendanceRoot();
                const loggedTimeDisplay = liveRoot?.querySelector('#logged-time-display');

                if (newLoggedTimeElement && loggedTimeDisplay) {
                    loggedTimeDisplay.textContent = newLoggedTimeElement.textContent;
                }
            }).catch(() => {
                window.attendanceDebug('Could not update logged time');
            });
        }, 30000);
    }

    function requestLocation(highAccuracy = false) {
        if (!navigator.geolocation) {
            window.attendanceDebug('Geolocation API not supported');
            return Promise.resolve(null);
        }

        return new Promise((resolve) => {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    userLocation = {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        accuracy: position.coords.accuracy
                    };
                    gpsRetryCount = 0;
                    window.attendanceDebug('GPS location obtained (accuracy: ' + Math.round(position.coords.accuracy) + 'm):', userLocation);
                    resolve(userLocation);
                },
                function(error) {
                    window.attendanceDebug('GPS attempt failed:', error.message, '(code: ' + error.code + ')');

                    if (gpsRetryCount < GPS_MAX_RETRIES) {
                        gpsRetryCount++;
                        requestLocation(!highAccuracy).then(resolve);
                        return;
                    }

                    resolve(null);
                },
                {
                    enableHighAccuracy: highAccuracy,
                    timeout: highAccuracy ? 30000 : 15000,
                    maximumAge: highAccuracy ? 0 : 60000
                }
            );
        });
    }

    async function submitAttendanceAction(button, action, options = {}) {
        const needsLocation = options.needsLocation === true;
        const endpoint = attendanceEndpoints[action];

        if (!endpoint || !button) {
            console.error('Attendance endpoint not found for action:', action);
            return;
        }

        if (needsLocation && !userLocation) {
            await requestLocation(true);
        }

        button.disabled = true;
        button.classList.add('opacity-60', 'pointer-events-none');

        try {
            const payload = new FormData();

            if (userLocation?.latitude && userLocation?.longitude) {
                payload.append('latitude', userLocation.latitude);
                payload.append('longitude', userLocation.longitude);
            }

            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: payload,
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.success) {
                throw new Error(data.message || '{{ __("attendance.error_occurred") }}');
            }

            showToast(
                'success',
                action === 'checkIn' ? '{{ __("attendance.check_in") }}' : '{{ __("attendance.check_out") }}',
                data.message || '{{ __("messages.success") }}'
            );

            setTimeout(() => window.location.reload(), 500);
        } catch (error) {
            console.error('Attendance action failed:', action, error);
            showToast('error', '{{ __("attendance.error_occurred") }}', error.message || '{{ __("attendance.error_occurred") }}');
            button.disabled = false;
            button.classList.remove('opacity-60', 'pointer-events-none');
        }
    }

    window.handleAttendanceAction = function(button, action) {
        return submitAttendanceAction(button, action, { needsLocation: true });
    };

    requestLocation(false);
    initializeLiveCounter();
})();
</script>
@endpush
