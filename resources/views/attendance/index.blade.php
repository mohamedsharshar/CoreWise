@extends('layouts.dashboard')

@section('title', __('attendance.title'))
@section('page_title', __('attendance.title'))

@push('styles')
<style>
    /* ============================================
       ATTENDANCE PAGE - DESIGN TOKENS
       ============================================ */
    .att-page {
        --att-primary: #00838f;
        --att-primary-dark: #006a75;
        --att-green: #15803d;
        --att-green-bg: #f0fdf4;
        --att-green-border: #bbf7d0;
        --att-red: #b91c1c;
        --att-red-bg: #fef2f2;
        --att-red-border: #fecaca;
        --att-amber: #a16207;
        --att-amber-bg: #fffbeb;
        --att-amber-border: #fde68a;
        --att-blue: #1d4ed8;
        --att-blue-bg: #eff6ff;
        --att-blue-border: #bfdbfe;
        --att-purple: #7c3aed;
        --att-purple-bg: #f5f3ff;
        --att-card-radius: 16px;
        --att-card-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.02);

        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        width: 100%;
    }

    /* ============================================
       CARDS
       ============================================ */
    .att-card {
        background: #ffffff;
        border-radius: var(--att-card-radius);
        border: 1px solid #e2e8f0;
        padding: 1.25rem;
        box-shadow: var(--att-card-shadow);
        transition: box-shadow 0.2s ease;
    }

    .att-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    }

    /* ============================================
       HERO GRID (3-column)
       ============================================ */
    .att-hero-grid {
        display: grid;
        gap: 1.25rem;
        grid-template-columns: 1fr;
    }

    @media (min-width: 1024px) {
        .att-hero-grid {
            grid-template-columns: 1fr 1.2fr 1fr;
        }
    }

    .att-card--hero {
        padding: 1.5rem;
    }

    .att-card--clock {
        padding: 1.5rem;
    }

    .att-card--summary {
        padding: 1.5rem;
    }

    /* ============================================
       CLOCK DISPLAY
       ============================================ */
    .att-clock-display {
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
        direction: ltr;
    }

    .att-clock-time {
        font-size: clamp(2.5rem, 4vw, 3.5rem);
        font-weight: 700;
        color: var(--att-primary);
        line-height: 1;
        letter-spacing: 0.02em;
    }

    .att-clock-ampm {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--att-primary);
        opacity: 0.7;
    }

    /* ============================================
       PROGRESS BAR
       ============================================ */
    .att-progress-track {
        height: 8px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        position: relative;
    }

    .att-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--att-primary), #0ea5e9);
        border-radius: 999px;
        transition: width 1s ease;
    }

    /* ============================================
       TIME BOXES
       ============================================ */
    .att-time-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        text-align: center;
        min-width: 90px;
    }

    /* ============================================
       CHECK-IN BUTTON
       ============================================ */
    .att-btn-checkin {
        background: linear-gradient(135deg, #0d9488, #0f766e);
    }

    .att-btn-checkin:hover {
        background: linear-gradient(135deg, #0f766e, #115e59);
    }

    /* ============================================
       STATUS BADGES
       ============================================ */
    .att-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.75rem;
    }

    .att-status-present { background: var(--att-green-bg); color: var(--att-green); border: 1px solid var(--att-green-border); }
    .att-status-late { background: var(--att-amber-bg); color: var(--att-amber); border: 1px solid var(--att-amber-border); }
    .att-status-absent { background: var(--att-red-bg); color: var(--att-red); border: 1px solid var(--att-red-border); }
    .att-status-partial { background: var(--att-amber-bg); color: var(--att-amber); border: 1px solid var(--att-amber-border); }
    .att-status-half_day { background: var(--att-blue-bg); color: var(--att-blue); border: 1px solid var(--att-blue-border); }
    .att-status-full_day { background: var(--att-green-bg); color: var(--att-green); border: 1px solid var(--att-green-border); }
    .att-status-default { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

    /* ============================================
       LEAVE BALANCE CARDS
       ============================================ */
    .att-leave-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    @media (min-width: 768px) {
        .att-leave-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    .att-leave-card {
        background: #ffffff;
        border-radius: var(--att-card-radius);
        border: 1px solid #e2e8f0;
        padding: 1.25rem;
        text-align: center;
        box-shadow: var(--att-card-shadow);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .att-leave-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
    }

    .att-leave-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem;
        font-size: 1.1rem;
    }

    .att-leave-icon--green { background: var(--att-green-bg); color: var(--att-green); border: 1px solid var(--att-green-border); }
    .att-leave-icon--red { background: var(--att-red-bg); color: var(--att-red); border: 1px solid var(--att-red-border); }
    .att-leave-icon--blue { background: var(--att-blue-bg); color: var(--att-blue); border: 1px solid var(--att-blue-border); }
    .att-leave-icon--purple { background: var(--att-purple-bg); color: var(--att-purple); border: 1px solid rgba(196, 181, 253, 0.6); }

    .att-leave-number {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 0.25rem;
    }

    .att-leave-number--green { color: var(--att-green); }
    .att-leave-number--red { color: var(--att-red); }
    .att-leave-number--blue { color: var(--att-blue); }
    .att-leave-number--purple { color: var(--att-purple); }

    /* ============================================
       BOTTOM SECTION (Stats + Table)
       ============================================ */
    .att-bottom-grid {
        display: grid;
        gap: 1.25rem;
        grid-template-columns: 1fr;
    }

    @media (min-width: 1024px) {
        .att-bottom-grid {
            grid-template-columns: 1fr 1.2fr;
        }
    }

    /* ============================================
       MONTHLY STATS CARDS
       ============================================ */
    .att-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
    }

    .att-stat-box {
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
        border: 1px solid transparent;
    }

    .att-stat-box--green {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-color: var(--att-green-border);
    }

    .att-stat-box--red {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border-color: var(--att-red-border);
    }

    .att-stat-box--amber {
        background: linear-gradient(135deg, #fffbeb, #fef3c7);
        border-color: var(--att-amber-border);
    }

    .att-stat-number {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 0.25rem;
    }

    /* ============================================
       RECENT ATTENDANCE TABLE
       ============================================ */
    .att-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .att-table thead th {
        padding: 0.75rem 1rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        text-align: start;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .att-table tbody td {
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        white-space: nowrap;
    }

    .att-table tbody tr {
        transition: background 0.15s ease;
    }

    .att-table tbody tr:hover {
        background: #f8fafc;
    }

    .att-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* ============================================
       PAGE HEADER
       ============================================ */
    .att-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .att-date-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }



    /* ============================================
       SECTION HEADER
       ============================================ */
    .att-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .att-section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
    }

    .att-section-link {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--att-primary);
        text-decoration: underline;
        text-underline-offset: 3px;
        transition: color 0.15s ease;
    }

    .att-section-link:hover {
        color: var(--att-primary-dark);
    }

    /* ============================================
       LEAVE MODAL (PRESERVE EXISTING)
       ============================================ */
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
    }

    .leave-modal-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0d8d98 0%, #0b7285 55%, #095d72 100%);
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

    @media (min-width: 768px) {
        .leave-modal-overlay {
            align-items: center;
        }
    }

    /* ============================================
       ANIMATIONS
       ============================================ */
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

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .att-animate-in {
        animation: fadeInUp 0.4s ease-out both;
    }

    .att-animate-in:nth-child(2) { animation-delay: 0.05s; }
    .att-animate-in:nth-child(3) { animation-delay: 0.1s; }
    .att-animate-in:nth-child(4) { animation-delay: 0.15s; }
</style>
@endpush

@section('content')
<div class="att-page max-w-[1500px] mx-auto">

    {{-- Page Header --}}
    <div class="att-page-header">
        <div class="flex items-center gap-3">
            @php
                $initials = mb_substr(auth()->user()->name, 0, 1);
                $nameParts = explode(' ', auth()->user()->name);
                if (count($nameParts) > 1) {
                    $initials = mb_substr($nameParts[0], 0, 1) . ' ' . mb_substr(end($nameParts), 0, 1);
                }
            @endphp
            <div class="att-date-badge">
                <i class="fa-regular fa-calendar text-slate-400"></i>
                {{ now()->translatedFormat('l، d F Y') }}
            </div>
        </div>
    </div>

    {{-- Section 1: Hero (Check-in/out + Clock + Summary) --}}
    @livewire('attendance-manager')

    {{-- Section 2: Leave Balance --}}
    <div class="att-animate-in">
        <div class="att-section-header flex-row-reverse">
            <button type="button" onclick="openLeaveRequestModal()" class="d-btn bg-teal-600 hover:bg-teal-700 text-white border-none rounded-xl px-5 py-2.5 text-sm font-bold shadow hover:shadow-lg transition-all flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> {{ __('attendance.request_early_departure') }}
            </button>
            <h3 class="att-section-title">{{ __('dashboard.leave_balance') }}</h3>
        </div>
        <div class="att-leave-grid">
            {{-- Annual Leave --}}
            <div class="att-leave-card att-animate-in">
                <div class="att-leave-icon att-leave-icon--green">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
                <p class="att-leave-number att-leave-number--green num-font">{{ (int) $leaveBalance->getRemaining('annual') }}</p>
                <p class="text-sm font-semibold text-slate-700 mb-0.5">{{ __('dashboard.annual_leave') }}</p>
                <p class="text-xs text-slate-400">{{ __('attendance.out_of') }} {{ number_format($leaveBalance->annual_days ?? 21, 0) }} {{ __('attendance.day') }}</p>
            </div>

            {{-- Sick Leave --}}
            <div class="att-leave-card att-animate-in">
                <div class="att-leave-icon att-leave-icon--red">
                    <i class="fa-regular fa-calendar-xmark"></i>
                </div>
                <p class="att-leave-number att-leave-number--red num-font">{{ (int) $leaveBalance->getRemaining('sick') }}</p>
                <p class="text-sm font-semibold text-slate-700 mb-0.5">{{ __('dashboard.sick_leave') }}</p>
                <p class="text-xs text-slate-400">{{ __('attendance.out_of') }} {{ number_format($leaveBalance->sick_days ?? 14, 0) }} {{ __('attendance.day') }}</p>
            </div>

            {{-- Travel / Tickets --}}
            <div class="att-leave-card att-animate-in">
                <div class="att-leave-icon att-leave-icon--blue">
                    <i class="fa-regular fa-calendar"></i>
                </div>
                <p class="att-leave-number att-leave-number--blue num-font">{{ (int) $leaveBalance->getRemaining('travel') }}</p>
                <p class="text-sm font-semibold text-slate-700 mb-0.5">{{ __('dashboard.travel_hours') }}</p>
                <p class="text-xs text-slate-400">{{ __('attendance.out_of') }} {{ number_format($leaveBalance->travel_hours ?? 6, 1) }} {{ __('attendance.day') }}</p>
            </div>

            {{-- Personal Leave --}}
            <div class="att-leave-card att-animate-in">
                <div class="att-leave-icon att-leave-icon--purple">
                    <i class="fa-regular fa-calendar-minus"></i>
                </div>
                <p class="att-leave-number att-leave-number--purple num-font">{{ (int) $leaveBalance->getRemaining('personal') }}</p>
                <p class="text-sm font-semibold text-slate-700 mb-0.5">{{ __('dashboard.personal_leave') }}</p>
                <p class="text-xs text-slate-400">{{ __('attendance.out_of') }} {{ number_format($leaveBalance->personal_days ?? 5, 1) }} {{ __('attendance.day') }}</p>
            </div>
        </div>
    </div>

    {{-- Section 3 & 4: Bottom Grid (Stats + Recent Table) --}}
    <div class="att-bottom-grid">

        {{-- Monthly Stats --}}
        <div class="att-card att-animate-in">
            <div class="att-section-header">
                <a href="{{ route('dashboard.attendance.all') }}" class="att-section-link">
                    <i class="fa-regular fa-file-lines me-1"></i>{{ __('attendance.view_full_report') }}
                </a>
                <div class="text-end">
                    <h3 class="att-section-title">{{ __('attendance.monthly_statistics') }} {{ now()->translatedFormat('F Y') }}</h3>
                    <p class="text-xs text-slate-400 mt-0.5">{{ __('attendance.this_month') }}</p>
                </div>
            </div>

            <div class="att-stats-grid">
                {{-- Present Days --}}
                <div class="att-stat-box att-stat-box--green">
                    <p class="att-stat-number num-font" style="color: var(--att-green);">{{ $monthStats['present_days'] }}</p>
                    <p class="text-xs font-semibold text-emerald-700">{{ __('attendance.present_days') }}</p>
                </div>

                {{-- Absent Days --}}
                <div class="att-stat-box att-stat-box--red">
                    <p class="att-stat-number num-font" style="color: var(--att-red);">{{ $monthStats['absent_days'] }}</p>
                    <p class="text-xs font-semibold text-red-700">{{ __('attendance.absent_days') }}</p>
                </div>

                {{-- Late Days --}}
                <div class="att-stat-box att-stat-box--amber">
                    <p class="att-stat-number num-font" style="color: var(--att-amber);">{{ $monthStats['late_days'] }}</p>
                    <p class="text-xs font-semibold text-amber-700">{{ __('attendance.late_days') }}</p>
                </div>
            </div>
        </div>

        {{-- Recent Attendance Table --}}
        <div class="att-card att-animate-in">
            <div class="att-section-header">
                <a href="{{ route('dashboard.attendance.all') }}" class="att-section-link">{{ __('attendance.view_all') }}</a>
                <h3 class="att-section-title">{{ __('attendance.last_5_days') }}</h3>
            </div>

            <div class="overflow-x-auto" style="max-height: 340px; overflow-y: auto;">
                <table class="att-table">
                    <thead>
                        <tr>
                            <th>{{ __('attendance.status') }}</th>
                            <th>{{ __('attendance.out') }}</th>
                            <th>{{ __('attendance.in') }}</th>
                            <th>{{ __('attendance.date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAttendance as $record)
                            <tr>
                                <td>
                                    @php
                                        $statusMap = [
                                            'present' => ['class' => 'att-status-present', 'label' => __('attendance.present')],
                                            'late' => ['class' => 'att-status-late', 'label' => __('attendance.late')],
                                            'absent' => ['class' => 'att-status-absent', 'label' => __('attendance.absent')],
                                            'partial' => ['class' => 'att-status-partial', 'label' => __('attendance.partial')],
                                            'half_day' => ['class' => 'att-status-half_day', 'label' => __('attendance.half_day')],
                                            'full_day' => ['class' => 'att-status-full_day', 'label' => __('attendance.full_day')],
                                        ];
                                        $st = $statusMap[$record->status] ?? ['class' => 'att-status-default', 'label' => $record->status];
                                    @endphp
                                    <span class="att-status-badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                                </td>
                                <td class="num-font">{{ $record->check_out_time ? $record->check_out_time->format('h:i') . ' ' . ($record->check_out_time->format('A') == 'AM' ? 'ص' : 'م') : '----' }}</td>
                                <td class="num-font">{{ $record->check_in_time ? $record->check_in_time->format('h:i') . ' ' . ($record->check_in_time->format('A') == 'AM' ? 'ص' : 'م') : '----' }}</td>
                                <td>
                                    <span class="font-semibold text-slate-800">{{ $record->date->format('d') }} {{ $record->date->translatedFormat('M') }}</span>
                                    <span class="text-slate-400 ms-1">- {{ $record->date->translatedFormat('D') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-slate-400">
                                    <i class="fa-solid fa-calendar-xmark text-2xl mb-2 opacity-30"></i>
                                    <p class="text-sm">{{ __('attendance.no_records') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
    setTimeout(() => closeToast(), 5000);
}

function closeToast() {
    document.getElementById('toast-notification')?.classList.add('hidden');
}

// Leave Request Modal Functions
function openLeaveRequestModal() {
    const modal = document.getElementById('leave-request-modal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLeaveRequestModal() {
    const modal = document.getElementById('leave-request-modal');
    const form = document.getElementById('leave-request-form');
    if (!modal || !form) return;
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
    form.reset();
}

function openAttendanceCancelModal() {
    const modal = document.getElementById('attendance-cancel-modal');
    if (!modal) return;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeAttendanceCancelModal() {
    const modal = document.getElementById('attendance-cancel-modal');
    const confirmButton = document.getElementById('attendance-cancel-confirm-btn');
    const confirmText = document.getElementById('attendance-cancel-confirm-text');

    if (modal) modal.classList.add('hidden');
    if (confirmButton) confirmButton.disabled = false;
    if (confirmText) confirmText.innerHTML = '{{ __("attendance.confirm") }}';
    document.body.style.overflow = 'auto';
}

async function submitAttendanceCancelCheckout() {
    const confirmButton = document.getElementById('attendance-cancel-confirm-btn');
    const confirmText = document.getElementById('attendance-cancel-confirm-text');
    if (!confirmButton || !confirmText || confirmButton.disabled) return;

    confirmButton.disabled = true;
    confirmText.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> {{ __("attendance.processing") }}...';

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

    if (startDateInput && endDateInput) {
        startDateInput.addEventListener('change', calculateDuration);
        endDateInput.addEventListener('change', calculateDuration);
    }
});

function calculateDuration() {
    const startDate = document.getElementById('start_date')?.value;
    const endDate = document.getElementById('end_date')?.value;
    const durationDisplay = document.getElementById('duration-display');

    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        if (end >= start) {
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            if (durationDisplay) {
                document.getElementById('total-days').textContent = diffDays;
                durationDisplay.classList.remove('hidden');
            }
            let hiddenInput = document.getElementById('total_days_input');
            if (!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.id = 'total_days_input';
                hiddenInput.name = 'total_days';
                document.getElementById('leave-request-form').appendChild(hiddenInput);
            }
            hiddenInput.value = diffDays;
        }
    }
}

// Submit Leave Request
document.getElementById('leave-request-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();

    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> {{ __("attendance.processing") }}...';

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
            closeLeaveRequestModal();
            showToast('success', '{{ __("attendance.submit_request") }}', data.message);
            setTimeout(() => window.location.reload(), 2000);
        } else {
            let errorMessage = data.message || '{{ __("attendance.error_occurred") }}';
            if (data.errors) {
                errorMessage = Object.values(data.errors).flat().join('\n');
            }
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
document.getElementById('leave-request-modal')?.addEventListener('click', function(e) {
    if (e.target === this) closeLeaveRequestModal();
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAttendanceCancelModal();
        closeLeaveRequestModal();
    }
});

// Attendance API endpoints
const attendanceEndpoints = {
    checkIn: '{{ route("dashboard.attendance.checkin") }}',
    checkOut: '{{ route("dashboard.attendance.checkout") }}',
    cancelCheckout: '{{ route("dashboard.attendance.cancel.checkout") }}',
};

window.handleAttendanceAction = function(button, action) {
    const endpoint = attendanceEndpoints[action];
    if (!endpoint) return;

    button.disabled = true;
    button.classList.add('opacity-60', 'pointer-events-none');

    fetch(endpoint, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
    })
    .then(r => r.json().catch(() => ({})))
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            showToast('error', 'خطأ', data.message || 'حدث خطأ');
            button.disabled = false;
            button.classList.remove('opacity-60', 'pointer-events-none');
        }
    })
    .catch(() => {
        showToast('error', 'خطأ', 'حدث خطأ في الاتصال');
        button.disabled = false;
        button.classList.remove('opacity-60', 'pointer-events-none');
    });
};
</script>
@endpush
