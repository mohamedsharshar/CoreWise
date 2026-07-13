@extends('layouts.dashboard')

@section('title', 'إدارة حضور الموظفين')
@section('page_title', 'إدارة حضور الموظفين')

@push('styles')
<style>
    .attendance-page {
        width: 100%;
    }

    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #eef2f7;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }

    .stat-card .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .stat-card .number {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
    }

    /* Tabs */
    .tabs-container {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #eef2f7;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .tabs-header {
        display: flex;
        border-bottom: 2px solid #f5f7fa;
        background: #fafbfc;
    }

    .tab-button {
        flex: 1;
        padding: 16px 24px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #64748b;
        background: transparent;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .tab-button:hover {
        color: #00838f;
        background: #f0fdfa;
    }

    .tab-button.active {
        color: #00838f;
        background: #fff;
    }

    .tab-button.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #00838f, #00bcd4);
    }

    .tab-content {
        display: none;
        padding: 24px;
    }

    .tab-content.active {
        display: block;
    }

    .filter-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #eef2f7;
        margin-bottom: 24px;
    }

    .attendance-table {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #eef2f7;
        overflow: hidden;
    }

    .attendance-table thead th {
        padding: 16px 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        background: #fafbfc;
        white-space: nowrap;
    }

    .attendance-table tbody td {
        padding: 16px 20px;
        vertical-align: middle;
        border-top: 1px solid #f5f7fa;
    }

    .attendance-table tbody tr:hover {
        background: #f7fffe;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .status-present {
        background: #d1fae5;
        color: #065f46;
    }

    .status-late {
        background: #fed7aa;
        color: #92400e;
    }

    .status-absent {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-partial {
        background: #ede9fe;
        color: #6d28d9;
    }

    .status-half_day {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-full_day {
        background: #d1fae5;
        color: #065f46;
    }

    .btn-action {
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, #00838f 0%, #00acc1 100%);
        color: #fff;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 131, 143, 0.3);
    }

    .form-input {
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: #00838f;
        box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
    }

    /* Monthly table progress bar */
    .progress-bar-bg {
        width: 100%;
        height: 6px;
        border-radius: 999px;
        background: #f1f5f9;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.4s ease;
    }

    /* Monthly Pagination */
    .monthly-pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    .monthly-pagination button {
        min-width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        font-weight: 600;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .monthly-pagination button:hover:not(.active):not(:disabled) {
        background: #f0fdfa;
        border-color: #99f6e4;
        color: #00838f;
    }

    .monthly-pagination button.active {
        background: linear-gradient(135deg, #00838f, #00acc1);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 2px 8px rgba(0,131,143,0.3);
    }

    .monthly-pagination button:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
<div class="attendance-page px-4 py-6">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">إدارة حضور الموظفين</h1>
        <button type="button" onclick="openCreateModal()" class="d-btn btn-primary text-sm px-4 py-2 shadow-sm rounded-xl">
            <i class="fa-solid fa-plus me-1.5"></i> تسجيل حضور يدوي
        </button>
    </div>

    {{-- Tabs Container --}}
    <div class="tabs-container">
        <div class="tabs-header">
            <button class="tab-button active" onclick="switchTab('daily')">
                <i class="fa-solid fa-calendar-day ml-2"></i>
                الحضور اليومي
            </button>
            <button class="tab-button" onclick="switchTab('monthly')">
                <i class="fa-solid fa-calendar-alt ml-2"></i>
                سجل الشهر
            </button>
        </div>

        {{-- Daily Attendance Tab --}}
        <div id="dailyTab" class="tab-content active">
            {{-- Filters --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm mb-6">
                <form method="GET" action="{{ route('admin.attendance.management') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-7 gap-4 items-end">
                    <input type="hidden" name="tab" value="daily">
                    
                    <div class="col-span-1 xl:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">الموظف</label>
                        <select name="user_id" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none">
                            <option value="">جميع الموظفين</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ $userId == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">التاريخ</label>
                        <input type="date" name="date" value="{{ $date }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none">
                    </div>

                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">الحالة</label>
                        <select name="status" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none">
                            <option value="">الكل</option>
                            <option value="present" {{ $status == 'present' ? 'selected' : '' }}>حاضر</option>
                            <option value="late" {{ $status == 'late' ? 'selected' : '' }}>متأخر</option>
                            <option value="attended" {{ $status == 'attended' ? 'selected' : '' }}>كل الحاضرين</option>
                            <option value="partial" {{ $status == 'partial' ? 'selected' : '' }}>جزئي</option>
                            <option value="half_day" {{ $status == 'half_day' ? 'selected' : '' }}>نصف يوم</option>
                            <option value="full_day" {{ $status == 'full_day' ? 'selected' : '' }}>يوم كامل</option>
                            <option value="absent" {{ $status == 'absent' ? 'selected' : '' }}>غائب</option>
                        </select>
                    </div>

                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">الترتيب</label>
                        <select name="sort_by" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none">
                            <option value="latest" {{ $sortBy === 'latest' ? 'selected' : '' }}>الأحدث</option>
                            <option value="oldest" {{ $sortBy === 'oldest' ? 'selected' : '' }}>الأقدم</option>
                            <option value="hours_desc" {{ $sortBy === 'hours_desc' ? 'selected' : '' }}>ساعات أكثر</option>
                            <option value="late_desc" {{ $sortBy === 'late_desc' ? 'selected' : '' }}>تأخير أكثر</option>
                            <option value="pending_checkout" {{ $sortBy === 'pending_checkout' ? 'selected' : '' }}>لم ينصرف</option>
                        </select>
                    </div>

                    <div class="col-span-1 flex items-center justify-between gap-2">
                        <div class="w-1/2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">أقل ساعة</label>
                            <input type="number" min="0" max="24" step="0.25" name="hours_min" value="{{ $hoursMin ?? '' }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-2 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none text-center" placeholder="0">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">أعلى ساعة</label>
                            <input type="number" min="0" max="24" step="0.25" name="hours_max" value="{{ $hoursMax ?? '' }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-2 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none text-center" placeholder="24">
                        </div>
                    </div>

                    <div class="col-span-1 xl:col-span-1 flex items-center gap-2">
                        <button type="submit" class="flex-1 bg-teal-600 hover:bg-teal-700 text-white font-bold py-2.5 px-3 rounded-xl shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-1.5 text-sm">
                            <i class="fa-solid fa-filter"></i> تصفية
                        </button>
                        <a href="{{ route('admin.attendance.management') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 px-3 rounded-xl transition-all" title="إعادة ضبط">
                            <i class="fa-solid fa-rotate-right"></i>
                        </a>
                        <button type="submit" name="export" value="csv" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-600 font-bold py-2.5 px-3 rounded-xl transition-all" title="تصدير CSV">
                            <i class="fa-solid fa-file-csv"></i>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Attendance Table --}}
            <div class="attendance-table">
                @if(session('success'))
                    <div class="m-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3">
                        <i class="fa-solid fa-check-circle text-xl"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="m-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                            <span class="font-bold">يرجى تصحيح الأخطاء التالية:</span>
                        </div>
                        <ul class="list-disc list-inside text-sm pr-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="overflow-x-auto">
                    <table class="w-full text-right">
                        <thead>
                            <tr>
                                <th class="text-center">إجراءات</th>
                                <th class="text-center">إجمالي الساعات</th>
                                <th class="text-center">وقت الانصراف</th>
                                <th class="text-center">وقت الحضور</th>
                                <th class="text-center">الحالة</th>
                                <th class="text-center">التاريخ</th>
                                <th class="text-center">الموظف</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                            <tr>
                                <td class="text-center">
                                    @php
                                        $attendanceDetails = [
                                            'id' => $attendance->id,
                                            'employee' => $attendance->user->name,
                                            'job_title' => $attendance->user->job_title,
                                            'date' => $attendance->date->format('Y-m-d'),
                                            'status' => $attendance->status,
                                            'check_in_time' => optional($attendance->check_in_time)->format('Y-m-d H:i:s'),
                                            'check_out_time' => optional($attendance->check_out_time)->format('Y-m-d H:i:s'),
                                            'total_hours' => $attendance->total_hours,
                                            'late_minutes' => $attendance->late_minutes,
                                            'early_leave_minutes' => $attendance->early_leave_minutes,
                                            'overtime_hours' => $attendance->overtime_hours,
                                            'is_late' => (bool) $attendance->is_late,
                                            'is_early_leave' => (bool) $attendance->is_early_leave,
                                            'has_overtime' => (bool) $attendance->has_overtime,
                                            'check_in_location' => $attendance->check_in_location,
                                            'check_out_location' => $attendance->check_out_location,
                                            'notes' => $attendance->notes,
                                        ];
                                    @endphp
                                    <div class="flex items-center justify-center gap-2">
                                        @if($attendance->check_in_time && !$attendance->check_out_time)
                                        <button
                                            onclick="openManualCheckoutModal('{{ $attendance->id }}', '{{ $attendance->user->name }}', '{{ $attendance->date->format('Y-m-d') }}')"
                                            class="text-teal-600 hover:bg-teal-50 p-2 rounded-lg transition"
                                            title="تسجيل انصراف يدوي">
                                            <i class="fa-solid fa-right-from-bracket text-sm"></i>
                                        </button>
                                        @endif
                                        <button
                                            onclick='viewMonthlyReport({{ $attendance->user_id }}, @js($attendance->user->name), @js($attendance->user->email))'
                                            class="text-purple-600 hover:bg-purple-50 p-2 rounded-lg transition"
                                            title="التقرير الشهري">
                                            <i class="fa-solid fa-chart-line text-sm"></i>
                                        </button>
                                        <button
                                            onclick="sendMonthlyToUser({{ $attendance->user_id }}, {{ json_encode($attendance->user->name) }}, {{ json_encode($attendance->user->email) }})"
                                            class="text-teal-700 hover:bg-teal-50 p-2 rounded-lg transition"
                                            title="إرسال التقرير لهذا الموظف">
                                            <i class="fa-solid fa-paper-plane text-sm"></i>
                                        </button>
                                        <button
                                            onclick='viewDetails(@json($attendanceDetails))'
                                            class="text-blue-600 hover:bg-blue-50 p-2 rounded-lg transition"
                                            title="عرض التفاصيل">
                                            <i class="fa-solid fa-eye text-sm"></i>
                                        </button>
                                        @if($attendance->id)
                                        <button
                                            onclick='openEditModal(@json($attendanceDetails))'
                                            class="text-orange-600 hover:bg-orange-50 p-2 rounded-lg transition"
                                            title="تعديل الحضور">
                                            <i class="fa-solid fa-pen-to-square text-sm"></i>
                                        </button>
                                        <button
                                            onclick='openDeleteModal({{ $attendance->id }})'
                                            class="text-red-600 hover:bg-red-50 p-2 rounded-lg transition"
                                            title="حذف الحضور">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                        @else
                                        <button
                                            onclick="openCreateModalWithData({{ $attendance->user_id }}, '{{ $attendance->date->format('Y-m-d') }}')"
                                            class="text-green-600 hover:bg-green-50 p-2 rounded-lg transition"
                                            title="إضافة حضور">
                                            <i class="fa-solid fa-plus text-sm"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($attendance->total_hours)
                                        <span class="font-bold text-gray-800 num-font">
                                            {{ number_format($attendance->total_hours, 2) }} ساعة
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($attendance->check_out_time)
                                        <span class="text-gray-700 num-font">
                                            {{ \Carbon\Carbon::parse($attendance->check_out_time)->format('h:i A') }}
                                        </span>
                                    @elseif($attendance->check_in_time)
                                        <span class="text-orange-500 text-sm font-semibold">لم ينصرف</span>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($attendance->check_in_time)
                                        <span class="text-gray-700 num-font">
                                            {{ \Carbon\Carbon::parse($attendance->check_in_time)->format('h:i A') }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php
                                        $statusConfig = [
                                            'present' => ['class' => 'status-present bg-emerald-100 text-emerald-700', 'icon' => 'fa-check', 'label' => 'حاضر'],
                                            'late' => ['class' => 'status-late bg-orange-100 text-orange-700', 'icon' => 'fa-clock', 'label' => 'متأخر'],
                                            'partial' => ['class' => 'status-partial bg-blue-100 text-blue-700', 'icon' => 'fa-stopwatch-20', 'label' => 'جزئي'],
                                            'half_day' => ['class' => 'status-half_day bg-blue-100 text-blue-700', 'icon' => 'fa-clock-rotate-left', 'label' => 'نصف يوم'],
                                            'full_day' => ['class' => 'status-full_day bg-emerald-100 text-emerald-700', 'icon' => 'fa-circle-check', 'label' => 'يوم كامل'],
                                            'absent' => ['class' => 'bg-red-100 text-red-700', 'icon' => 'fa-xmark', 'label' => 'غائب'],
                                        ];
                                        $config = $statusConfig[$attendance->status] ?? ['class' => 'bg-gray-100 text-gray-600', 'icon' => 'fa-question', 'label' => $attendance->status];
                                    @endphp
                                    <span class="status-badge {{ $config['class'] }} px-2 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1">
                                        <i class="fa-solid {{ $config['icon'] }}"></i>
                                        {{ $config['label'] }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="text-gray-700 num-font">
                                        {{ $attendance->date->format('Y-m-d') }}
                                    </span>
                                    <br>
                                    <span class="text-xs text-gray-400">
                                        {{ $attendance->date->locale('ar')->translatedFormat('l') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <p class="text-sm font-bold text-gray-800">{{ $attendance->user->name }}</p>
                                        <p class="text-xs text-gray-400 mt-0.5">{{ $attendance->user->job_title ?? 'موظف' }}</p>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mb-3">
                                            <i class="fa-solid fa-clipboard-list text-3xl text-gray-200"></i>
                                        </div>
                                        <p class="text-sm text-gray-500 font-medium">لا توجد سجلات حضور</p>
                                        <p class="text-xs text-gray-400 mt-1">جرب تغيير الفلاتر</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($attendances->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/30">
                    <span class="text-xs text-gray-400 font-medium">
                        عرض {{ $attendances->firstItem() }} - {{ $attendances->lastItem() }} من أصل {{ $attendances->total() }}
                    </span>
                    <div>
                        {{ $attendances->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Monthly Summary Tab --}}
        <div id="monthlyTab" class="tab-content">
            {{-- Monthly Filters --}}
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm mb-6">
                <form method="GET" action="{{ route('admin.attendance.management') }}" class="flex flex-col gap-5">
                    <input type="hidden" name="tab" value="monthly">

                    <!-- Filters Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">الشهر</label>
                            <input type="month" name="month" value="{{ $month ?? request('month', now()->format('Y-m')) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none">
                        </div>

                        <div class="col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">بحث باسم الموظف</label>
                            <input type="text" id="monthlySearchInput" placeholder="اكتب اسم الموظف..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none">
                        </div>

                        <div class="col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">الحالة</label>
                            <select id="monthlyFilterStatus" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none">
                                <option value="all">الكل</option>
                                <option value="excellent">ممتاز (90%+)</option>
                                <option value="good">جيد (75-89%)</option>
                                <option value="average">متوسط (60-74%)</option>
                                <option value="poor">ضعيف (أقل من 60%)</option>
                            </select>
                        </div>

                        <div class="col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">الترتيب</label>
                            <select id="monthlySortBy" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all outline-none">
                                <option value="name">الاسم</option>
                                <option value="percentage_desc">الأعلى حضوراً</option>
                                <option value="percentage_asc">الأقل حضوراً</option>
                                <option value="hours_desc">الأكثر ساعات</option>
                                <option value="absent_desc">الأكثر غياباً</option>
                            </select>
                        </div>
                    </div>

                    <!-- Actions Row -->
                    <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-100">
                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-2 text-sm">
                                <i class="fa-solid fa-search"></i> عرض
                            </button>
                            <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>
                            <a href="{{ route('admin.attendance.monthly-export', ['month' => ($month ?? request('month', now()->format('Y-m'))), 'format' => 'csv']) }}" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-600 font-bold py-2.5 px-4 rounded-xl transition-all text-sm flex items-center gap-2" title="تصدير CSV">
                                <i class="fa-solid fa-file-csv text-lg"></i> <span class="hidden sm:inline">CSV</span>
                            </a>
                            <a href="{{ route('admin.attendance.monthly-export', ['month' => ($month ?? request('month', now()->format('Y-m'))), 'format' => 'pdf']) }}" class="bg-red-50 hover:bg-red-100 text-red-500 font-bold py-2.5 px-4 rounded-xl transition-all text-sm flex items-center gap-2" title="تصدير PDF">
                                <i class="fa-solid fa-file-pdf text-lg"></i> <span class="hidden sm:inline">PDF</span>
                            </a>
                        </div>
                        <div class="flex items-center">
                            <button type="button" onclick="sendMonthlyToAll()" style="background: linear-gradient(135deg, #0ea5e9, #2563eb);" class="text-white font-bold py-2.5 px-5 rounded-xl shadow-md hover:shadow-lg transition-all flex items-center gap-2 text-sm opacity-90 hover:opacity-100">
                                <i class="fa-solid fa-paper-plane"></i> إرسال التقارير للجميع
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div id="monthlyContent">
                <div class="flex items-center justify-center py-16">
                    <div class="text-center">
                        <i class="fa-solid fa-calendar-alt text-5xl text-gray-200 mb-4"></i>
                        <p class="text-gray-500">اختر شهراً لعرض سجل الحضور</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Attendance Details Modal --}}
<div id="attendanceDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">تفاصيل سجل الحضور</h3>
            <button onclick="closeAttendanceDetailsModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">الموظف</p>
                <p id="detailsEmployee" class="text-sm font-bold text-gray-800"></p>
                <p id="detailsJobTitle" class="text-xs text-gray-500 mt-1"></p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">التاريخ</p>
                <p id="detailsDate" class="text-sm font-bold text-gray-800 num-font"></p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">الحضور</p>
                <p id="detailsCheckIn" class="text-sm font-semibold text-gray-800 num-font"></p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">الانصراف</p>
                <p id="detailsCheckOut" class="text-sm font-semibold text-gray-800 num-font"></p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">إجمالي الساعات</p>
                <p id="detailsTotalHours" class="text-sm font-semibold text-gray-800 num-font"></p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">الحالة</p>
                <div id="detailsStatus"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
            <div class="bg-amber-50 rounded-xl p-4 border border-amber-100">
                <p class="text-xs text-amber-700 mb-1">دقائق التأخير</p>
                <p id="detailsLateMinutes" class="text-base font-bold text-amber-700 num-font"></p>
            </div>
            <div class="bg-pink-50 rounded-xl p-4 border border-pink-100">
                <p class="text-xs text-pink-700 mb-1">خروج مبكر</p>
                <p id="detailsEarlyLeave" class="text-base font-bold text-pink-700 num-font"></p>
            </div>
            <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100">
                <p class="text-xs text-indigo-700 mb-1">ساعات إضافية</p>
                <p id="detailsOvertime" class="text-base font-bold text-indigo-700 num-font"></p>
            </div>
        </div>

        <div class="mt-4 space-y-3">
            <div>
                <p class="text-xs text-gray-500 mb-1">موقع تسجيل الحضور</p>
                <p id="detailsCheckInLocation" class="text-sm text-gray-700 bg-gray-50 rounded-lg p-3 border border-gray-100"></p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">موقع تسجيل الانصراف</p>
                <p id="detailsCheckOutLocation" class="text-sm text-gray-700 bg-gray-50 rounded-lg p-3 border border-gray-100"></p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">ملاحظات</p>
                <p id="detailsNotes" class="text-sm text-gray-700 bg-gray-50 rounded-lg p-3 border border-gray-100"></p>
            </div>
        </div>
    </div>
</div>

{{-- Manual Checkout Modal --}}
<div id="manualCheckoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-bold text-gray-800 mb-4">تسجيل انصراف يدوي</h3>

        <form id="manualCheckoutForm" method="POST">
            @csrf
            <input type="hidden" id="attendance_id" name="attendance_id">

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">الموظف</label>
                <p id="employee_name" class="text-gray-800 font-medium"></p>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">التاريخ</label>
                <p id="attendance_date" class="text-gray-800 font-medium num-font"></p>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">وقت الانصراف</label>
                <input type="datetime-local" name="check_out_time" id="check_out_time" class="form-input w-full" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">ملاحظات (اختياري)</label>
                <textarea name="notes" class="form-input w-full" rows="3" placeholder="سبب التسجيل اليدوي..."></textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-action btn-primary flex-1">
                    <i class="fa-solid fa-check ml-2"></i>
                    تأكيد
                </button>
                <button type="button" onclick="closeManualCheckoutModal()" class="btn-action bg-gray-100 text-gray-700 hover:bg-gray-200">
                    إلغاء
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Monthly Report Modal --}}
<div id="monthlyReportModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">التقرير الشهري</h3>
            <div class="flex items-center gap-2">
                <a id="monthlyExportCsvBtn" href="#" target="_blank" class="btn-action bg-emerald-100 text-emerald-700 hover:bg-emerald-200 hidden" title="تحميل CSV">
                    <i class="fa-solid fa-file-csv"></i>
                </a>
                <a id="monthlyExportPdfBtn" href="#" target="_blank" class="btn-action bg-red-100 text-red-700 hover:bg-red-200 hidden" title="تحميل PDF">
                    <i class="fa-solid fa-file-pdf"></i>
                </a>
                <button onclick="closeMonthlyReportModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <div id="reportContent" class="space-y-6">
            <div class="flex items-center justify-center py-8">
                <i class="fa-solid fa-spinner fa-spin text-3xl text-teal-600"></i>
            </div>
        </div>
    </div>
</div>

{{-- Success Modal --}}
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 transform transition-all">
        <div class="text-center">
            <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-check text-3xl text-emerald-600"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">نجح!</h3>
            <p id="successMessage" class="text-gray-600 mb-6"></p>
            <button onclick="closeSuccessModal()" class="btn-action btn-primary w-full">
                حسناً
            </button>
        </div>
    </div>
</div>

{{-- Error Modal --}}
<div id="errorModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 transform transition-all">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-exclamation-triangle text-3xl text-red-600"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">خطأ!</h3>
            <p id="errorMessage" class="text-gray-600 mb-6"></p>
            <button onclick="closeErrorModal()" class="btn-action bg-red-500 text-white hover:bg-red-600 w-full">
                حسناً
            </button>
        </div>
    </div>
</div>

{{-- Info Modal --}}
<div id="infoModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 transform transition-all">
        <div class="text-center">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-info-circle text-3xl text-blue-600"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">معلومة</h3>
            <p id="infoMessage" class="text-gray-600 mb-6"></p>
            <button onclick="closeInfoModal()" class="btn-action bg-blue-500 text-white hover:bg-blue-600 w-full">
                حسناً
            </button>
        </div>
    </div>
</div>

{{-- Confirmation Modal --}}
<div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 transform transition-all">
        <div class="text-center">
            <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-question-circle text-3xl text-amber-600"></i>
            </div>
            <h3 id="confirmTitle" class="text-lg font-bold text-gray-800 mb-2">تأكيد</h3>
            <p id="confirmMessage" class="text-gray-600 mb-6"></p>
            <div class="flex gap-3">
                <button id="confirmCancelBtn" onclick="closeConfirmModal()" class="btn-action bg-gray-200 text-gray-700 hover:bg-gray-300 flex-1">
                    إلغاء
                </button>
                <button id="confirmOkBtn" onclick="confirmAction()" class="btn-action btn-primary flex-1">
                    تأكيد
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Create Attendance Modal --}}
<div id="createAttendanceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-800">تسجيل حضور يدوي</h3>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.attendance.store') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">الموظف <span class="text-red-500">*</span></label>
                    <select name="user_id" required class="form-input w-full">
                        <option value="">اختر الموظف...</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">التاريخ <span class="text-red-500">*</span></label>
                    <input type="date" name="date" required class="form-input w-full" value="{{ request('date', date('Y-m-d')) }}">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">وقت الحضور <span class="text-red-500">*</span></label>
                        <input type="time" name="check_in_time" required class="form-input w-full">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">وقت الانصراف</label>
                        <input type="time" name="check_out_time" class="form-input w-full">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">الحالة <span class="text-red-500">*</span></label>
                    <select name="status" required class="form-input w-full">
                        <option value="present">حاضر</option>
                        <option value="late">متأخر</option>
                        <option value="partial">نصف يوم</option>
                        <option value="absent">غائب</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">ملاحظات</label>
                    <textarea name="notes" class="form-input w-full" rows="2"></textarea>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeCreateModal()" class="px-5 py-2.5 rounded-xl text-slate-600 font-semibold hover:bg-slate-100 transition">إلغاء</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold transition">حفظ الحضور</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Attendance Modal --}}
<div id="editAttendanceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-800">تعديل الحضور</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <form method="POST" id="editAttendanceForm">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                    <p class="text-sm font-semibold text-slate-800">الموظف: <span id="edit_employee_name" class="font-normal text-slate-600"></span></p>
                    <p class="text-sm font-semibold text-slate-800">التاريخ: <span id="edit_attendance_date" class="font-normal text-slate-600 num-font"></span></p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">وقت الحضور <span class="text-red-500">*</span></label>
                        <input type="time" id="edit_check_in" name="check_in_time" required class="form-input w-full">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">وقت الانصراف</label>
                        <input type="time" id="edit_check_out" name="check_out_time" class="form-input w-full">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">الحالة <span class="text-red-500">*</span></label>
                    <select id="edit_status" name="status" required class="form-input w-full">
                        <option value="present">حاضر</option>
                        <option value="late">متأخر</option>
                        <option value="partial">نصف يوم</option>
                        <option value="absent">غائب</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">ملاحظات</label>
                    <textarea id="edit_notes" name="notes" class="form-input w-full" rows="2"></textarea>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 rounded-xl text-slate-600 font-semibold hover:bg-slate-100 transition">إلغاء</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold transition">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

{{-- Delete Attendance Modal --}}
<div id="deleteAttendanceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl p-6 max-w-sm w-full mx-4 text-center">
        <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4 text-red-500 text-3xl">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="text-xl font-bold text-slate-800 mb-2">تأكيد الحذف</h3>
        <p class="text-slate-500 mb-6">هل أنت متأكد من حذف سجل الحضور هذا؟ هذا الإجراء لا يمكن التراجع عنه.</p>
        <form method="POST" id="deleteAttendanceForm">
            @csrf
            @method('DELETE')
            <div class="flex justify-center gap-3">
                <button type="button" onclick="closeDeleteModal()" class="px-6 py-2.5 rounded-xl text-slate-600 font-semibold hover:bg-slate-100 transition">إلغاء</button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold transition">نعم، احذف</button>
            </div>
        </form>
    </div>
</div>


<script>
let pendingConfirmAction = null;

function showConfirmModal(message, onConfirm) {
    document.getElementById('confirmMessage').textContent = message;
    pendingConfirmAction = onConfirm;
    document.getElementById('confirmModal').style.display = 'flex';
}

function closeConfirmModal() {
    document.getElementById('confirmModal').style.display = 'none';
    pendingConfirmAction = null;
}

function confirmAction() {
    if (pendingConfirmAction) {
        pendingConfirmAction();
        closeConfirmModal();
    }
}

// CRUD Modal Functions
function openCreateModal() {
    document.getElementById('createAttendanceModal').style.display = 'flex';
}

function openCreateModalWithData(userId, date) {
    document.querySelector('#createAttendanceModal select[name="user_id"]').value = userId;
    document.querySelector('#createAttendanceModal input[name="date"]').value = date;
    openCreateModal();
}

function closeCreateModal() {
    document.getElementById('createAttendanceModal').style.display = 'none';
}

function openEditModal(attendance) {
    document.getElementById('edit_employee_name').textContent = attendance.employee;
    document.getElementById('edit_attendance_date').textContent = attendance.date;
    
    if (attendance.check_in_time) {
        document.getElementById('edit_check_in').value = attendance.check_in_time.split(' ')[1].substring(0, 5);
    } else {
        document.getElementById('edit_check_in').value = '';
    }
    
    if (attendance.check_out_time) {
        document.getElementById('edit_check_out').value = attendance.check_out_time.split(' ')[1].substring(0, 5);
    } else {
        document.getElementById('edit_check_out').value = '';
    }
    
    document.getElementById('edit_status').value = attendance.status;
    document.getElementById('edit_notes').value = attendance.notes || '';
    
    document.getElementById('editAttendanceForm').action = `/dashboard/admin/attendance/${attendance.id}`;
    
    document.getElementById('editAttendanceModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editAttendanceModal').style.display = 'none';
}

function openDeleteModal(id) {
    document.getElementById('deleteAttendanceForm').action = `/dashboard/admin/attendance/${id}`;
    document.getElementById('deleteAttendanceModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteAttendanceModal').style.display = 'none';
}

</script>

@push('scripts')
<script>
const attendanceManagementUrl = @json(route('admin.attendance.management'));
const monthlyReportUrlTemplate = @json(route('admin.attendance.monthly-report', ['userId' => '__USER_ID__']));
const monthlyExportRoute = @json(route('admin.attendance.monthly-export'));
const n8nAttendanceReportWebhook = @json(config('services.n8n.attendance_report_webhook'));
const monthlyInsightsWebhookUrl = @json(route('attendance.webhook.monthly-insights'));
const authUserId = @json(auth()->id());
const authCompanyId = @json(auth()->user()->company_id);

// Tab Switching
function switchTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });

    // Remove active class from all buttons
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('active');
    });

    // Show selected tab
    if (tabName === 'daily') {
        document.getElementById('dailyTab').classList.add('active');
        document.querySelectorAll('.tab-button')[0].classList.add('active');
    } else if (tabName === 'monthly') {
        document.getElementById('monthlyTab').classList.add('active');
        document.querySelectorAll('.tab-button')[1].classList.add('active');

        // Load monthly data if not loaded
        const urlParams = new URLSearchParams(window.location.search);
        const month = urlParams.get('month') || new Date().toISOString().slice(0, 7);
        if (urlParams.get('tab') === 'monthly') {
            loadMonthlyData(month);
        }
    }
}

// Load Monthly Data
async function loadMonthlyData(month) {
    const content = document.getElementById('monthlyContent');
    content.innerHTML = `
        <div class="flex items-center justify-center py-16">
            <i class="fa-solid fa-spinner fa-spin text-3xl text-teal-600"></i>
        </div>
    `;

    try {
        const response = await fetch(`${attendanceManagementUrl}?tab=monthly&month=${month}&ajax=1`);
        const data = await response.json();

        if (data.success) {
            renderMonthlyData(data);
        } else {
            showErrorModal('حدث خطأ في تحميل البيانات');
        }
    } catch (error) {
        console.error('Error:', error);
        content.innerHTML = `
            <div class="text-center py-16">
                <i class="fa-solid fa-exclamation-triangle text-5xl text-red-200 mb-4"></i>
                <p class="text-red-500">حدث خطأ في تحميل البيانات</p>
            </div>
        `;
    }
}

// Monthly data storage for client-side filtering/pagination
let allMonthlyEmployees = [];
let monthlyCurrentPage = 1;
const monthlyPerPage = 15;

function renderMonthlyData(data) {
    allMonthlyEmployees = data.employees || [];
    monthlyCurrentPage = 1;
    applyMonthlyFilters();
}

function applyMonthlyFilters() {
    const searchTerm = (document.getElementById('monthlySearchInput')?.value || '').trim().toLowerCase();
    const filterStatus = document.getElementById('monthlyFilterStatus')?.value || 'all';
    const sortBy = document.getElementById('monthlySortBy')?.value || 'name';

    let filtered = [...allMonthlyEmployees];

    // Search filter
    if (searchTerm) {
        filtered = filtered.filter(emp => {
            const name = (emp.name || '').toLowerCase();
            const job = (emp.job_title || '').toLowerCase();
            return name.includes(searchTerm) || job.includes(searchTerm);
        });
    }

    // Status filter
    if (filterStatus !== 'all') {
        filtered = filtered.filter(emp => {
            const pct = emp.attendance_percentage ?? 0;
            if (filterStatus === 'excellent') return pct >= 90;
            if (filterStatus === 'good') return pct >= 75 && pct < 90;
            if (filterStatus === 'average') return pct >= 60 && pct < 75;
            if (filterStatus === 'poor') return pct < 60;
            return true;
        });
    }

    // Sort
    filtered.sort((a, b) => {
        switch (sortBy) {
            case 'percentage_desc': return (b.attendance_percentage ?? 0) - (a.attendance_percentage ?? 0);
            case 'percentage_asc': return (a.attendance_percentage ?? 0) - (b.attendance_percentage ?? 0);
            case 'hours_desc': return (b.total_hours ?? 0) - (a.total_hours ?? 0);
            case 'absent_desc': return (b.absent_days ?? 0) - (a.absent_days ?? 0);
            default: return (a.name || '').localeCompare(b.name || '', 'ar');
        }
    });

    renderMonthlyTable(filtered);
}

function renderMonthlyTable(employees) {
    const content = document.getElementById('monthlyContent');
    const totalPages = Math.max(1, Math.ceil(employees.length / monthlyPerPage));
    if (monthlyCurrentPage > totalPages) monthlyCurrentPage = totalPages;
    const start = (monthlyCurrentPage - 1) * monthlyPerPage;
    const pageEmployees = employees.slice(start, start + monthlyPerPage);

    if (employees.length === 0) {
        content.innerHTML = `
            <div class="attendance-table">
                <div class="text-center py-16">
                    <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mb-3 mx-auto">
                        <i class="fa-solid fa-users text-3xl text-gray-200"></i>
                    </div>
                    <p class="text-sm text-gray-500 font-medium">لا توجد بيانات لهذا الشهر</p>
                    <p class="text-xs text-gray-400 mt-1">جرب تغيير الفلاتر</p>
                </div>
            </div>`;
        return;
    }

    const getProgressColor = (pct) => {
        if (pct >= 90) return '#10b981';
        if (pct >= 75) return '#0ea5e9';
        if (pct >= 60) return '#f59e0b';
        return '#ef4444';
    };

    const getStatusBadge = (pct) => {
        if (pct >= 90) return `<span class="status-badge bg-emerald-100 text-emerald-700"><i class="fa-solid fa-star"></i> ممتاز</span>`;
        if (pct >= 75) return `<span class="status-badge bg-sky-100 text-sky-700"><i class="fa-solid fa-thumbs-up"></i> جيد</span>`;
        if (pct >= 60) return `<span class="status-badge bg-orange-100 text-orange-700"><i class="fa-solid fa-minus"></i> متوسط</span>`;
        return `<span class="status-badge bg-red-100 text-red-700"><i class="fa-solid fa-arrow-down"></i> ضعيف</span>`;
    };

    let rows = '';
    pageEmployees.forEach(emp => {
        const pct = emp.attendance_percentage ?? 0;
        const color = getProgressColor(pct);

        rows += `
            <tr>
                <td class="text-center">
                    <div class="flex items-center justify-center gap-2">
                        <button onclick='viewMonthlyReport(${emp.id}, ${JSON.stringify(emp.name)}, ${JSON.stringify(emp.email || null)})'
                            class="text-teal-600 hover:bg-teal-50 p-2 rounded-lg transition" title="التقرير">
                            <i class="fa-solid fa-chart-line text-sm"></i>
                        </button>
                        <button onclick='sendMonthlyToUser(${emp.id}, ${JSON.stringify(emp.name)}, ${JSON.stringify(emp.email || null)})'
                            class="text-sky-600 hover:bg-sky-50 p-2 rounded-lg transition" title="إرسال التقرير">
                            <i class="fa-solid fa-paper-plane text-sm"></i>
                        </button>
                    </div>
                </td>
                <td class="text-center">
                    <span class="font-bold text-gray-800 num-font">${Number(emp.total_hours || 0).toFixed(1)}</span>
                    <span class="text-xs text-gray-400">ساعة</span>
                </td>
                <td class="text-center"><span class="font-bold num-font text-red-500">${emp.absent_days}</span></td>
                <td class="text-center"><span class="font-bold num-font text-orange-500">${emp.late_days}</span></td>
                <td class="text-center"><span class="font-bold num-font text-emerald-600">${emp.present_days}</span></td>
                <td class="text-center">
                    <div class="flex flex-col items-center gap-1">
                        <div class="flex items-center gap-2 w-full max-w-[120px]">
                            <span class="text-xs font-bold num-font" style="color: ${color}; min-width: 32px;">${pct}%</span>
                            <div class="progress-bar-bg flex-1">
                                <div class="progress-bar-fill" style="width: ${pct}%; background: ${color};"></div>
                            </div>
                        </div>
                        ${getStatusBadge(pct)}
                    </div>
                </td>
                <td class="text-center">
                    <div class="flex flex-col items-center justify-center">
                        <p class="text-sm font-bold text-gray-800">${emp.name}</p>
                        <p class="text-xs text-gray-400 mt-0.5">${emp.job_title || 'موظف'}</p>
                    </div>
                </td>
            </tr>`;
    });

    let paginationHtml = '';
    if (totalPages > 1) {
        paginationHtml = `
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/30">
            <span class="text-xs text-gray-400 font-medium">
                عرض ${start + 1} - ${Math.min(start + monthlyPerPage, employees.length)} من أصل ${employees.length}
            </span>
            <div class="monthly-pagination">
                <button onclick="monthlyGoToPage(${monthlyCurrentPage - 1})" ${monthlyCurrentPage === 1 ? 'disabled' : ''}>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>`;
        for (let i = 1; i <= totalPages; i++) {
            if (totalPages <= 7 || i === 1 || i === totalPages || Math.abs(i - monthlyCurrentPage) <= 1) {
                paginationHtml += `<button onclick="monthlyGoToPage(${i})" class="${i === monthlyCurrentPage ? 'active' : ''}">${i}</button>`;
            } else if (i === monthlyCurrentPage - 2 || i === monthlyCurrentPage + 2) {
                paginationHtml += `<span class="px-1 text-gray-400">...</span>`;
            }
        }
        paginationHtml += `
                <button onclick="monthlyGoToPage(${monthlyCurrentPage + 1})" ${monthlyCurrentPage === totalPages ? 'disabled' : ''}>
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
            </div>
        </div>`;
    }

    content.innerHTML = `
        <div class="attendance-table">
            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead>
                        <tr>
                            <th class="text-center">إجراءات</th>
                            <th class="text-center">إجمالي الساعات</th>
                            <th class="text-center">غائب</th>
                            <th class="text-center">متأخر</th>
                            <th class="text-center">حاضر</th>
                            <th class="text-center">نسبة الحضور</th>
                            <th class="text-center">الموظف</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
            ${paginationHtml}
        </div>`;
}

function monthlyGoToPage(page) {
    monthlyCurrentPage = page;
    applyMonthlyFilters();
}

// Attach live filter events
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('monthlySearchInput');
    const filterStatus = document.getElementById('monthlyFilterStatus');
    const sortBy = document.getElementById('monthlySortBy');

    if (searchInput) searchInput.addEventListener('input', () => { monthlyCurrentPage = 1; applyMonthlyFilters(); });
    if (filterStatus) filterStatus.addEventListener('change', () => { monthlyCurrentPage = 1; applyMonthlyFilters(); });
    if (sortBy) sortBy.addEventListener('change', () => { monthlyCurrentPage = 1; applyMonthlyFilters(); });
});

// Check URL params on load
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab');

    if (tab === 'monthly') {
        switchTab('monthly');
        const month = urlParams.get('month') || new Date().toISOString().slice(0, 7);
        loadMonthlyData(month);
    }
});

// Modal Helper Functions
function showSuccessModal(message) {
    document.getElementById('successMessage').textContent = message;
    document.getElementById('successModal').style.display = 'flex';
}

function closeSuccessModal() {
    document.getElementById('successModal').style.display = 'none';
    location.reload();
}

function showErrorModal(message) {
    document.getElementById('errorMessage').textContent = message;
    document.getElementById('errorModal').style.display = 'flex';
}

function closeErrorModal() {
    document.getElementById('errorModal').style.display = 'none';
}

function showInfoModal(message) {
    document.getElementById('infoMessage').textContent = message;
    document.getElementById('infoModal').style.display = 'flex';
}

function closeInfoModal() {
    document.getElementById('infoModal').style.display = 'none';
}

function openManualCheckoutModal(attendanceId, employeeName, date) {
    document.getElementById('attendance_id').value = attendanceId;
    document.getElementById('employee_name').textContent = employeeName;
    document.getElementById('attendance_date').textContent = date;

    // Set default checkout time to now
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    document.getElementById('check_out_time').value = `${year}-${month}-${day}T${hours}:${minutes}`;

    document.getElementById('manualCheckoutModal').style.display = 'flex';
}

function closeManualCheckoutModal() {
    document.getElementById('manualCheckoutModal').style.display = 'none';
}

document.getElementById('manualCheckoutForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = Object.fromEntries(formData);

    // Convert datetime-local to Y-m-d H:i:s format
    const checkoutDateTime = new Date(data.check_out_time);
    data.check_out_time = checkoutDateTime.getFullYear() + '-' +
        String(checkoutDateTime.getMonth() + 1).padStart(2, '0') + '-' +
        String(checkoutDateTime.getDate()).padStart(2, '0') + ' ' +
        String(checkoutDateTime.getHours()).padStart(2, '0') + ':' +
        String(checkoutDateTime.getMinutes()).padStart(2, '0') + ':00';

    try {
        const response = await fetch('{{ route("dashboard.attendance.manual.checkout") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        closeManualCheckoutModal();

        if (result.success) {
            showSuccessModal('تم تسجيل الانصراف بنجاح');
        } else {
            showErrorModal(result.message || 'حدث خطأ أثناء تسجيل الانصراف');
        }
    } catch (error) {
        console.error('Error:', error);
        closeManualCheckoutModal();
        showErrorModal('حدث خطأ في الاتصال بالخادم');
    }
});

function viewDetails(attendanceId) {
    if (!attendanceId) {
        showInfoModal('لا توجد بيانات لعرضها');
        return;
    }

    const statusClassMap = {
        present: 'status-present',
        late: 'status-late',
        partial: 'status-partial',
        half_day: 'status-half_day',
        full_day: 'status-full_day',
        absent: 'status-absent',
    };

    const employee = attendanceId.employee || '-';
    const jobTitle = attendanceId.job_title || 'موظف';
    const checkIn = attendanceId.check_in_time || '-';
    const checkOut = attendanceId.check_out_time || '-';
    const totalHours = attendanceId.total_hours !== null && attendanceId.total_hours !== undefined
        ? Number(attendanceId.total_hours).toFixed(2)
        : '-';
    const lateMinutes = attendanceId.late_minutes || 0;
    const earlyLeaveMinutes = attendanceId.early_leave_minutes || 0;
    const overtimeHours = attendanceId.overtime_hours !== null && attendanceId.overtime_hours !== undefined
        ? Number(attendanceId.overtime_hours).toFixed(2)
        : '0.00';
    const status = attendanceId.status || 'present';
    const statusClass = statusClassMap[status] || 'status-present';

    document.getElementById('detailsEmployee').textContent = employee;
    document.getElementById('detailsJobTitle').textContent = jobTitle;
    document.getElementById('detailsDate').textContent = attendanceId.date || '-';
    document.getElementById('detailsCheckIn').textContent = checkIn;
    document.getElementById('detailsCheckOut').textContent = checkOut;
    document.getElementById('detailsTotalHours').textContent = totalHours;
    document.getElementById('detailsStatus').innerHTML = `<span class="status-badge ${statusClass}">${getStatusLabel(status)}</span>`;
    document.getElementById('detailsLateMinutes').textContent = `${lateMinutes} دقيقة`;
    document.getElementById('detailsEarlyLeave').textContent = `${earlyLeaveMinutes} دقيقة`;
    document.getElementById('detailsOvertime').textContent = `${overtimeHours} ساعة`;
    document.getElementById('detailsCheckInLocation').textContent = attendanceId.check_in_location || 'غير متوفر';
    document.getElementById('detailsCheckOutLocation').textContent = attendanceId.check_out_location || 'غير متوفر';
    document.getElementById('detailsNotes').textContent = attendanceId.notes || 'لا توجد ملاحظات';

    document.getElementById('attendanceDetailsModal').style.display = 'flex';
}

async function viewMonthlyReport(userId, userName, userEmail = null) {
    document.getElementById('monthlyReportModal').style.display = 'flex';

    const monthFromUrl = new URLSearchParams(window.location.search).get('month');
    const currentMonth = monthFromUrl || new Date().toISOString().slice(0, 7);
    setMonthlyExportLinks(currentMonth, userId);
    triggerN8nMonthlyReport(userId, userName, currentMonth, userEmail);
    const reportUrl = monthlyReportUrlTemplate.replace('__USER_ID__', userId);

    try {
        const response = await fetch(`${reportUrl}?month=${currentMonth}`);
        const data = await response.json();

        if (data.success) {
            const reportContent = document.getElementById('reportContent');
            reportContent.innerHTML = `
                <div class="mb-6">
                    <h4 class="text-xl font-bold text-gray-800 mb-2">${userName}</h4>
                    <p class="text-gray-500">${data.user.job_title || 'موظف'}</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                        <p class="text-sm text-gray-500 mb-1">إجمالي الأيام</p>
                        <p class="text-2xl font-bold text-gray-800 num-font">${data.stats.total_days}</p>
                    </div>
                    <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-100">
                        <p class="text-sm text-emerald-600 mb-1">أيام الحضور</p>
                        <p class="text-2xl font-bold text-emerald-600 num-font">${data.stats.present_days}</p>
                    </div>
                    <div class="bg-orange-50 rounded-xl p-4 border border-orange-100">
                        <p class="text-sm text-orange-600 mb-1">أيام التأخير</p>
                        <p class="text-2xl font-bold text-orange-500 num-font">${data.stats.late_days}</p>
                    </div>
                    <div class="bg-teal-50 rounded-xl p-4 border border-teal-100">
                        <p class="text-sm text-teal-600 mb-1">إجمالي الساعات</p>
                        <p class="text-2xl font-bold text-teal-600 num-font">${Number(data.stats.total_hours || 0).toFixed(2)}</p>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">التاريخ</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-600">الحضور</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-600">الانصراف</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-600">الساعات</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-600">الحالة</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            ${data.attendances.map(att => `
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-right num-font">${att.date}</td>
                                    <td class="px-4 py-3 text-center num-font">${att.check_in_time ? new Date(att.check_in_time).toLocaleTimeString('ar-EG', {hour: '2-digit', minute: '2-digit'}) : '-'}</td>
                                    <td class="px-4 py-3 text-center num-font">${att.check_out_time ? new Date(att.check_out_time).toLocaleTimeString('ar-EG', {hour: '2-digit', minute: '2-digit'}) : '-'}</td>
                                    <td class="px-4 py-3 text-center num-font">${att.total_hours !== null && att.total_hours !== undefined ? Number(att.total_hours).toFixed(2) : '-'}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="status-badge status-${att.status}">${getStatusLabel(att.status)}</span>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            `;
        } else {
            showErrorModal('حدث خطأ في تحميل التقرير');
            closeMonthlyReportModal();
        }
    } catch (error) {
        console.error('Error:', error);
        showErrorModal('حدث خطأ في الاتصال بالخادم');
        closeMonthlyReportModal();
    }
}

function setMonthlyExportLinks(month, userId = null) {
    const csvBtn = document.getElementById('monthlyExportCsvBtn');
    const pdfBtn = document.getElementById('monthlyExportPdfBtn');

    const csvUrl = new URL(monthlyExportRoute, window.location.origin);
    csvUrl.searchParams.set('month', month);
    csvUrl.searchParams.set('format', 'csv');
    if (userId) {
        csvUrl.searchParams.set('user_id', userId);
    }

    const pdfUrl = new URL(monthlyExportRoute, window.location.origin);
    pdfUrl.searchParams.set('month', month);
    pdfUrl.searchParams.set('format', 'pdf');
    if (userId) {
        pdfUrl.searchParams.set('user_id', userId);
    }

    csvBtn.href = csvUrl.toString();
    pdfBtn.href = pdfUrl.toString();
    csvBtn.classList.remove('hidden');
    pdfBtn.classList.remove('hidden');
}

async function triggerN8nMonthlyReport(userId, userName, month, userEmail = null, triggerSource = 'icon_click', isDryRun = true) {
    if (!n8nAttendanceReportWebhook) {
        return;
    }

    const payload = {
        trigger_source: triggerSource,
        company_id: authCompanyId,
        admin_id: authUserId,
        user_id: userId,
        user_name: userName,
        user_email: userEmail,
        report_email: userEmail,
        month,
        notify_url: monthlyInsightsWebhookUrl,
        approved: true,
        dry_run: isDryRun
    };

    try {
        await fetch(n8nAttendanceReportWebhook, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        });
    } catch (error) {
        console.warn('n8n monthly report automation failed:', error);
    }
}

function closeMonthlyReportModal() {
    document.getElementById('monthlyReportModal').style.display = 'none';
}

function closeAttendanceDetailsModal() {
    document.getElementById('attendanceDetailsModal').style.display = 'none';
}

function getStatusLabel(status) {
    const labels = {
        'present': 'حاضر',
        'late': 'متأخر',
        'partial': 'جزئي',
        'half_day': 'نصف يوم',
        'full_day': 'يوم كامل',
        'absent': 'غائب'
    };
    return labels[status] || status;
}

// Close modals on outside click
document.getElementById('manualCheckoutModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeManualCheckoutModal();
    }
});

document.getElementById('monthlyReportModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeMonthlyReportModal();
    }
});

document.getElementById('attendanceDetailsModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAttendanceDetailsModal();
    }
});

document.getElementById('successModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeSuccessModal();
    }
});

document.getElementById('errorModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeErrorModal();
    }
});

document.getElementById('infoModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeInfoModal();
    }
});

// Close modals on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeManualCheckoutModal();
        closeMonthlyReportModal();
        closeAttendanceDetailsModal();
        closeSuccessModal();
        closeErrorModal();
        closeInfoModal();
        closeConfirmModal();
        if (typeof closeCreateModal === 'function') closeCreateModal();
        if (typeof closeEditModal === 'function') closeEditModal();
        if (typeof closeDeleteModal === 'function') closeDeleteModal();
    }
});

// Send monthly report to a single user (admin manual trigger)
async function sendMonthlyToUser(userId, userName, userEmail = null) {
    showConfirmModal(`هل أنت متأكد أنك تريد إرسال تقرير هذا الشهر إلى ${userName}؟`, async function() {
        const monthFromUrl = new URLSearchParams(window.location.search).get('month');
        const month = monthFromUrl || new Date().toISOString().slice(0,7);

        try {
            // Call n8n directly instead of going through Laravel to avoid deadlock
            await triggerN8nMonthlyReport(userId, userName, month, userEmail, 'admin_manual', false);
            
            showSuccessModal(`تم إرسال طلب التقرير لـ ${userName} بنجاح. سيصله إيميل قريباً.`);
        } catch (error) {
            console.error('Error triggering manual report:', error);
            showErrorModal('حدث خطأ أثناء محاولة إرسال التقرير.');
        }
    });
}

// Send monthly report to all users in the company (admin manual trigger)
async function sendMonthlyToAll() {
    showConfirmModal('هل أنت متأكد أنك تريد إرسال تقرير هذا الشهر لكل الموظفين؟', async function() {
        const monthFromUrl = new URLSearchParams(window.location.search).get('month');
        const month = monthFromUrl || new Date().toISOString().slice(0,7);

        try {
            await triggerN8nMonthlyReport(null, null, month, null, 'admin_manual_all', false);
            
            showSuccessModal(`تم إرسال طلب التقرير لجميع الموظفين بنجاح. سيصلهم إيميل قريباً.`);
        } catch (error) {
            console.error('Error triggering manual report:', error);
            showErrorModal('حدث خطأ أثناء محاولة إرسال التقارير.');
        }
    });
}
</script>
@endpush
@endsection
