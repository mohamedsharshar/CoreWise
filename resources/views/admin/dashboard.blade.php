@extends('layouts.dashboard')

@section('title', __('dashboard.admin_dashboard'))
@section('page_title', __('dashboard.admin_dashboard'))

@push('styles')
<style>
    .admin-page {
        width: 100%;
    }

    .admin-dashboard-compact {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .admin-dashboard-compact .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 16px;
        border: 1px solid #eceaf8;
        transition: all 0.22s ease;
    }

    .admin-dashboard-compact .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(76, 29, 149, 0.08);
    }

    .admin-dashboard-compact .icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .number {
        font-size: 1.7rem;
        line-height: 1;
        font-weight: 800;
    }

    .admin-dashboard-compact .white-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eceaf8;
        overflow: hidden;
    }

    .admin-dashboard-compact .card-header {
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f1f5f9;
    }

    .admin-dashboard-compact .card-header h3 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        font-weight: 800;
        color: #1e293b;
    }

    .admin-dashboard-compact .card-header h3 .dot {
        width: 4px;
        height: 18px;
        border-radius: 999px;
    }

    .admin-dashboard-compact .card-body {
        padding: 12px 16px;
    }

    .admin-dashboard-compact .quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid #eceaf8;
        background: #fafafa;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .admin-dashboard-compact .quick-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.1);
        border-color: #dfd2ff;
        background: #fff;
    }

    .admin-dashboard-compact .quick-action .qa-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .quick-action .qa-info h4 {
        margin: 0 0 2px;
        font-size: 0.8rem;
        color: #334155;
        font-weight: 800;
    }

    .admin-dashboard-compact .quick-action .qa-num {
        margin: 0;
        font-size: 1.2rem;
        line-height: 1;
        font-weight: 800;
    }

    .admin-dashboard-compact .quick-action .qa-sub {
        margin: 2px 0 0;
        font-size: 0.68rem;
        color: #94a3b8;
    }

    .admin-dashboard-compact .quick-action .arrow {
        margin-right: auto;
        color: #cbd5e1;
        font-size: 13px;
    }

    .admin-dashboard-compact .compact-scroll {
        max-height: 280px;
        overflow-y: auto;
    }

    .admin-dashboard-compact .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 0;
    }

    .admin-dashboard-compact .activity-item:not(:last-child) {
        border-bottom: 1px solid #f8fafc;
    }

    .admin-dashboard-compact .activity-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .activity-badge {
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
    }

    .admin-dashboard-compact .summary-row .ss-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }

    .admin-dashboard-compact .nice-scroll::-webkit-scrollbar {
        width: 5px;
        height: 6px;
    }

    .admin-dashboard-compact .nice-scroll::-webkit-scrollbar-thumb {
        background: #ddd6fe;
        border-radius: 8px;
    }

    .admin-dashboard-compact .nice-scroll {
        scrollbar-width: thin;
        scrollbar-color: #ddd6fe transparent;
    }

    /* Sidebar sticky height on xl */
    @media (min-width: 1280px) {
        .admin-sidebar-col {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
    }
</style>
@endpush

@section('content')
@php
$attendanceRate = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100) : 0;
$pendingTotal = $pendingLeaveRequests + $pendingDocuments;
@endphp

<div class="admin-page admin-dashboard-compact px-2 sm:px-3 py-2">

    {{-- ═══════════════════════════════════
         ROW 1 — إحصائيات سريعة (4 كروت)
    ═══════════════════════════════════ --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3">

        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">{{ __('admin.total_employees') }}</p>
                    <p class="number text-gray-800 num-font">{{ $totalEmployees }}</p>
                    <p class="text-[10px] text-gray-400 mt-1">{{ __('admin.inside_company') }}</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-purple-500 to-purple-600 text-white">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">{{ __('admin.present_today') }}</p>
                    <p class="number text-teal-600 num-font">{{ $presentToday }}</p>
                    <p class="text-[10px] text-gray-400 mt-1">{{ $attendanceRate }}% {{ __('admin.attendance_rate') }}</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-teal-500 to-teal-600 text-white">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">{{ __('admin.payroll_this_month') }}</p>
                    <p class="number text-emerald-600 num-font">{{ number_format($currentMonthPayroll, 0) }}</p>
                    <p class="text-[10px] text-gray-400 mt-1">{{ __('admin.egyptian_pound') }}</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-emerald-500 to-emerald-600 text-white">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-gray-500 font-bold mb-1">{{ __('admin.pending_requests') }}</p>
                    <p class="number text-orange-500 num-font">{{ $pendingTotal }}</p>
                    <p class="text-[10px] text-gray-400 mt-1">{{ __('admin.awaiting_review') }}</p>
                </div>
                <div class="icon-box bg-gradient-to-br from-orange-400 to-orange-500 text-white">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════
         ROW 2 — شبكة رئيسية: عمود رئيسي (2/3) + شريط جانبي (1/3)
    ═══════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-3 items-start">

        {{-- ── العمود الرئيسي (2/3): اختصارات + نشاطات ── --}}
        <div class="xl:col-span-2 flex flex-col gap-3">

            {{-- اختصارات المدير — داخل كارد بهيدر --}}
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-purple-500 to-violet-500"></span>
                        {{ __('admin.manager_shortcuts') }}
                    </h3>
                    <span class="text-[11px] font-bold text-gray-400 bg-gray-50 px-2.5 py-1 rounded-full">
                        {{ $totalEmployees }} {{ __('admin.employee_count') }}
                    </span>
                </div>

                <div class="card-body">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">

                        <a href="{{ route('admin.attendance.management') }}" class="quick-action">
                            <div class="qa-icon bg-teal-100 text-teal-600">
                                <i class="fa-solid fa-clipboard-user"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>{{ __('admin.attendance_management') }}</h4>
                                <p class="qa-num text-teal-600 num-font">{{ $presentToday }}</p>
                                <p class="qa-sub">{{ __('admin.present_today') }}</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="{{ route('admin.payroll.salaries') }}" class="quick-action">
                            <div class="qa-icon bg-emerald-100 text-emerald-600">
                                <i class="fa-solid fa-money-check-dollar"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>{{ __('admin.payroll_management') }}</h4>
                                <p class="qa-num text-emerald-600 num-font">{{ $totalPayrollRuns }}</p>
                                <p class="qa-sub">{{ __('admin.payroll_cycle') }}</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="{{ route('admin.payroll.salaries') }}" class="quick-action">
                            <div class="qa-icon bg-blue-100 text-blue-600">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>{{ __('admin.employee_salaries') }}</h4>
                                <p class="qa-num text-blue-600 num-font">{{ $totalEmployees }}</p>
                                <p class="qa-sub">{{ __('admin.employee_count') }}</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="{{ route('admin.payroll.overtime') }}" class="quick-action">
                            <div class="qa-icon bg-indigo-100 text-indigo-600">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>{{ __('admin.overtime_hours') }}</h4>
                                <p class="qa-sub" style="margin-top: 4px;">{{ __('admin.overtime_management') }}</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="{{ route('admin.payroll.calculate') }}" class="quick-action">
                            <div class="qa-icon bg-purple-100 text-purple-600">
                                <i class="fa-solid fa-calculator"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>{{ __('admin.calculate_payroll') }}</h4>
                                <p class="qa-num text-purple-600 num-font">{{ $pendingPayrollRuns }}</p>
                                <p class="qa-sub">{{ __('admin.pending') }}</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                        <a href="{{ route('admin.payroll.runs') }}" class="quick-action">
                            <div class="qa-icon bg-pink-100 text-pink-600">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>
                            <div class="qa-info flex-1 min-w-0">
                                <h4>{{ __('admin.payroll_runs') }}</h4>
                                <p class="qa-num text-pink-600 num-font">{{ $totalPayrollRuns }}</p>
                                <p class="qa-sub">{{ __('admin.cycle') }}</p>
                            </div>
                            <i class="fa-solid fa-arrow-left arrow"></i>
                        </a>

                    </div>
                </div>
            </div>

            {{-- النشاطات الأخيرة --}}
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-purple-500 to-violet-500"></span>
                        {{ __('admin.recent_activities') }}
                    </h3>
                    <span class="text-[11px] font-bold text-gray-400 bg-gray-50 px-2.5 py-1 rounded-full">{{ __('admin.last_7_days') }}</span>
                </div>

                <div class="card-body">
                    @if($recentActivities->count() > 0)
                    <div class="compact-scroll nice-scroll">
                        @php
                        $actConfig = [
                        'attendance' => ['color' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'icon' => 'fa-clock',        'label' => __('admin.attendance')],
                        'leave'      => ['color' => 'text-orange-600',  'bg' => 'bg-orange-50',  'icon' => 'fa-calendar-xmark','label' => __('admin.leave')],
                        'document'   => ['color' => 'text-blue-600',    'bg' => 'bg-blue-50',    'icon' => 'fa-file-alt',      'label' => __('admin.document')],
                        ];
                        @endphp

                        @foreach($recentActivities as $activity)
                        @php $ac = $actConfig[$activity->type] ?? ['color'=>'text-gray-600','bg'=>'bg-gray-50','icon'=>'fa-circle','label'=>$activity->type]; @endphp
                        <div class="activity-item">
                            <div class="activity-icon {{ $ac['bg'] }} {{ $ac['color'] }}">
                                <i class="fa-solid {{ $ac['icon'] }}"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm font-bold text-gray-800 mb-0.5">{{ $activity->title }}</p>
                                <p class="text-[11px] text-gray-500 leading-relaxed">{{ $activity->description }}</p>
                                <p class="text-[10px] text-gray-400 num-font mt-1">
                                    <i class="fa-regular fa-clock ml-1"></i>
                                    {{ $activity->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <span class="activity-badge {{ $ac['bg'] }} {{ $ac['color'] }}">{{ $ac['label'] }}</span>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="flex flex-col items-center justify-center py-8 text-center">
                        <div class="w-14 h-14 rounded-xl bg-gray-50 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-clock-rotate-left text-2xl text-gray-200"></i>
                        </div>
                        <p class="font-bold text-gray-600 text-sm mb-1">{{ __('admin.no_recent_activities') }}</p>
                        <p class="text-xs text-gray-400">{{ __('admin.no_recent_activities_desc') }}</p>
                    </div>
                    @endif
                </div>
            </div>

        </div>{{-- end xl:col-span-2 --}}

        {{-- ── الشريط الجانبي (1/3): مراجعة + ملخص ── --}}
        <div class="admin-sidebar-col xl:col-span-1">

            {{-- Subscription Package --}}
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-blue-500 to-indigo-500"></span>
                        الباقة والاشتراك
                    </h3>
                    <span class="text-xs font-bold px-2 py-1 rounded-full {{ $company->subscription_status == 'active' || $company->isOnTrial() ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                        {{ $company->isOnTrial() ? 'فترة تجريبية' : ($company->subscription_status == 'active' ? 'نشط' : 'غير نشط') }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="flex flex-col gap-3">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-500 font-bold">اسم الباقة</span>
                            <span class="text-sm font-extrabold text-indigo-700">
                                {{ $company->plan ? $company->plan->name : 'باقة مخصصة' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-500 font-bold">تاريخ الانتهاء</span>
                            <span class="text-sm font-extrabold text-gray-800 num-font">
                                @if($company->isOnTrial())
                                    {{ $company->trial_ends_at ? $company->trial_ends_at->format('Y-m-d') : 'N/A' }}
                                @else
                                    {{ $company->subscription_ends_at ? $company->subscription_ends_at->format('Y-m-d') : 'غير محدد' }}
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- عناصر تحتاج مراجعة --}}
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-red-400 to-orange-500"></span>
                        {{ __('admin.needs_review') }}
                    </h3>
                    <span class="text-sm font-extrabold num-font {{ $pendingTotal > 0 ? 'text-red-500' : 'text-emerald-500' }}">
                        {{ $pendingTotal }}
                    </span>
                </div>

                <div class="card-body space-y-2.5">
                    <div class="summary-row bg-orange-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-orange-100 text-orange-600">
                                <i class="fa-solid fa-calendar-xmark"></i>
                            </div>
                            <span class="text-xs text-gray-600">{{ __('admin.pending_leave_requests') }}</span>
                        </div>
                        <span class="font-extrabold text-orange-600 num-font text-sm">{{ $pendingLeaveRequests }}</span>
                    </div>

                    <div class="summary-row bg-blue-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-blue-100 text-blue-600">
                                <i class="fa-solid fa-file-circle-exclamation"></i>
                            </div>
                            <span class="text-xs text-gray-600">{{ __('admin.pending_documents') }}</span>
                        </div>
                        <span class="font-extrabold text-blue-600 num-font text-sm">{{ $pendingDocuments }}</span>
                    </div>

                    <div class="summary-row bg-red-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-red-100 text-red-600">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>
                            <span class="text-xs text-gray-600">{{ __('admin.pending_transactions') }}</span>
                        </div>
                        <span class="font-extrabold text-red-600 num-font text-sm">{{ $pendingTransactions }}</span>
                    </div>
                </div>
            </div>

            {{-- ملخص سريع --}}
            <div class="white-card">
                <div class="card-header">
                    <h3>
                        <span class="dot bg-gradient-to-b from-emerald-500 to-cyan-500"></span>
                        {{ __('admin.quick_summary') }}
                    </h3>
                </div>

                <div class="card-body space-y-2.5">
                    <div class="summary-row bg-emerald-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-emerald-100 text-emerald-600">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>
                            <span class="text-xs text-gray-600">{{ __('admin.payroll_runs') }}</span>
                        </div>
                        <span class="font-extrabold text-emerald-600 num-font text-sm">{{ $totalPayrollRuns }}</span>
                    </div>

                    <div class="summary-row bg-purple-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-purple-100 text-purple-600">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <span class="text-xs text-gray-600">{{ __('admin.attendance_rate_label') }}</span>
                        </div>
                        <span class="font-extrabold text-purple-600 num-font text-sm">{{ $attendanceRate }}%</span>
                    </div>

                    <div class="summary-row bg-cyan-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="ss-icon bg-cyan-100 text-cyan-600">
                                <i class="fa-solid fa-exchange-alt"></i>
                            </div>
                            <span class="text-xs text-gray-600">{{ __('admin.total_transactions') }}</span>
                        </div>
                        <span class="font-extrabold text-cyan-600 num-font text-sm">{{ $totalTransactions }}</span>
                    </div>
                </div>
            </div>

        </div>{{-- end sidebar --}}

    </div>{{-- end main grid --}}

</div>
@endsection
