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

    /* Monthly summary cards */
    .monthly-card-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }

    @media (min-width: 768px) {
        .monthly-card-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1024px) {
        .monthly-card-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    .monthly-card {
        background: #ffffff;
        border: 1px solid #e7eef4;
        border-radius: 18px;
        padding: 14px 16px 16px;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.06);
        display: flex;
        flex-direction: column;
        gap: 12px;
        position: relative;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .monthly-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        border-color: #cfe2e6;
    }

    .monthly-card__header {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .monthly-card__badge {
        font-size: 0.7rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 999px;
        background: var(--accent-soft, #eef2f7);
        color: var(--accent, #0ea5e9);
        border: 1px solid var(--accent-border, #dbeafe);
        min-width: 46px;
        text-align: center;
    }

    .monthly-card__identity {
        flex: 1;
        min-width: 0;
    }

    .monthly-card__name {
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
        margin: 0;
    }

    .monthly-card__role {
        font-size: 0.72rem;
        color: #94a3b8;
        margin: 2px 0 0;
    }

    .monthly-card__avatar {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: var(--accent, #0ea5e9);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.78rem;
        flex-shrink: 0;
    }

    .monthly-card__progress-bar {
        height: 4px;
        border-radius: 999px;
        background: var(--accent-soft, #eef2f7);
        overflow: hidden;
    }

    .monthly-card__progress-fill {
        height: 100%;
        background: var(--accent, #0ea5e9);
        border-radius: 999px;
        transition: width 0.4s ease;
    }

    .monthly-card__stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 6px;
    }

    .monthly-card__stat {
        text-align: center;
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        padding: 8px 6px;
    }

    .monthly-card__stat-number {
        font-weight: 800;
        font-size: 0.95rem;
        display: block;
    }

    .monthly-card__stat-label {
        font-size: 0.7rem;
        color: #94a3b8;
    }

    .stat-number--absent { color: #ef4444; }
    .stat-number--late { color: #f59e0b; }
    .stat-number--present { color: #10b981; }

    .monthly-card__footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.72rem;
        color: #64748b;
    }

    .monthly-card__actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .monthly-card__action {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #0f766e;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .monthly-card__action:hover {
        background: #e0f2f1;
        transform: translateY(-1px);
    }

    [dir="ltr"] .monthly-card__identity {
        text-align: left;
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
            <div class="filter-card">
                <form method="GET" action="{{ route('admin.attendance.management') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
                    <input type="hidden" name="tab" value="daily">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">التاريخ</label>
                        <input type="date" name="date" value="{{ $date }}" class="form-input w-full">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">الموظف</label>
                        <select name="user_id" class="form-input w-full">
                            <option value="">جميع الموظفين</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ $userId == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">الحالة</label>
                        <select name="status" class="form-input w-full">
                            <option value="">جميع الحالات</option>
                            <option value="present" {{ $status == 'present' ? 'selected' : '' }}>حاضر</option>
                            <option value="late" {{ $status == 'late' ? 'selected' : '' }}>متأخر</option>
                            <option value="attended" {{ $status == 'attended' ? 'selected' : '' }}>كل الحاضرين</option>
                            <option value="partial" {{ $status == 'partial' ? 'selected' : '' }}>جزئي</option>
                            <option value="half_day" {{ $status == 'half_day' ? 'selected' : '' }}>نصف يوم</option>
                            <option value="full_day" {{ $status == 'full_day' ? 'selected' : '' }}>يوم كامل</option>
                            <option value="absent" {{ $status == 'absent' ? 'selected' : '' }}>غائب</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">الانصراف</label>
                        <select name="check_out_state" class="form-input w-full">
                            <option value="all" {{ $checkOutState === 'all' ? 'selected' : '' }}>الكل</option>
                            <option value="missing" {{ $checkOutState === 'missing' ? 'selected' : '' }}>بدون انصراف</option>
                            <option value="completed" {{ $checkOutState === 'completed' ? 'selected' : '' }}>انصراف مكتمل</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">أقل ساعات</label>
                        <input type="number" min="0" max="24" step="0.25" name="hours_min" value="{{ $hoursMin ?? '' }}" class="form-input w-full" placeholder="مثال: 4">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">أعلى ساعات</label>
                        <input type="number" min="0" max="24" step="0.25" name="hours_max" value="{{ $hoursMax ?? '' }}" class="form-input w-full" placeholder="مثال: 10">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">الترتيب</label>
                        <select name="sort_by" class="form-input w-full">
                            <option value="latest" {{ $sortBy === 'latest' ? 'selected' : '' }}>الأحدث أولاً</option>
                            <option value="oldest" {{ $sortBy === 'oldest' ? 'selected' : '' }}>الأقدم أولاً</option>
                            <option value="hours_desc" {{ $sortBy === 'hours_desc' ? 'selected' : '' }}>الأكثر ساعات</option>
                            <option value="late_desc" {{ $sortBy === 'late_desc' ? 'selected' : '' }}>الأكثر تأخيراً</option>
                            <option value="pending_checkout" {{ $sortBy === 'pending_checkout' ? 'selected' : '' }}>غير منصرف أولاً</option>
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit" class="btn-action btn-primary flex-1">
                            <i class="fa-solid fa-filter ml-2"></i>
                            تصفية
                        </button>
                        <button type="submit" name="export" value="csv" class="btn-action bg-emerald-100 text-emerald-700 hover:bg-emerald-200" title="تصدير CSV">
                            <i class="fa-solid fa-file-csv"></i>
                        </button>
                        <a href="{{ route('admin.attendance.management') }}" class="btn-action bg-gray-100 text-gray-700 hover:bg-gray-200">
                            <i class="fa-solid fa-rotate-right"></i>
                        </a>
                    </div>
                </form>
            </div>

            {{-- Attendance Table --}}
            <div class="attendance-table">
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
                                <th class="text-right">الموظف</th>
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
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <div>
                                            <p class="text-sm font-bold text-gray-800">{{ $attendance->user->name }}</p>
                                            <p class="text-xs text-gray-400">{{ $attendance->user->job_title ?? 'موظف' }}</p>
                                        </div>
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-400 to-teal-600 text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                                            {{ strtoupper(mb_substr($attendance->user->name, 0, 2)) }}
                                        </div>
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
            <div class="mb-6">
                <form method="GET" action="{{ route('admin.attendance.management') }}" class="flex gap-4 items-end">
                    <input type="hidden" name="tab" value="monthly">
                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">الشهر</label>
                        <input type="month" name="month" value="{{ $month ?? request('month', now()->format('Y-m')) }}" class="form-input w-full">
                    </div>
                    <button type="submit" class="btn-action btn-primary">
                        <i class="fa-solid fa-search ml-2"></i>
                        عرض
                    </button>
                    <button type="button" onclick="sendMonthlyToAll()" class="btn-action bg-blue-600 text-white hover:bg-blue-700" title="إرسال التقرير لكل الموظفين في الشركة">
                        <i class="fa-solid fa-paper-plane ml-2"></i>
                        إرسال للجميع
                    </button>
                    <a href="{{ route('admin.attendance.monthly-export', ['month' => ($month ?? request('month', now()->format('Y-m'))), 'format' => 'csv']) }}" class="btn-action bg-emerald-100 text-emerald-700 hover:bg-emerald-200" title="تحميل التقرير الشهري CSV">
                        <i class="fa-solid fa-file-csv ml-2"></i>
                        CSV
                    </a>
                    <a href="{{ route('admin.attendance.monthly-export', ['month' => ($month ?? request('month', now()->format('Y-m'))), 'format' => 'pdf']) }}" class="btn-action bg-red-100 text-red-700 hover:bg-red-200" title="تحميل التقرير الشهري PDF">
                        <i class="fa-solid fa-file-pdf ml-2"></i>
                        PDF
                    </a>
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
    
    document.getElementById('editAttendanceForm').action = `/admin/attendance/${attendance.id}`;
    
    document.getElementById('editAttendanceModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editAttendanceModal').style.display = 'none';
}

function openDeleteModal(id) {
    document.getElementById('deleteAttendanceForm').action = `/admin/attendance/${id}`;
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

function renderMonthlyData(data) {
    const content = document.getElementById('monthlyContent');

    const palette = {
        emerald: { accent: '#10b981', soft: '#ecfdf5', border: '#bbf7d0' },
        blue: { accent: '#0ea5e9', soft: '#eff6ff', border: '#bfdbfe' },
        orange: { accent: '#f59e0b', soft: '#fff7ed', border: '#fed7aa' },
        red: { accent: '#ef4444', soft: '#fef2f2', border: '#fecaca' }
    };

    const getInitials = (name) => {
        if (!name) return '؟';
        const parts = String(name).trim().split(/\s+/).filter(Boolean);
        const letters = parts.slice(0, 2).map(part => part[0]);
        return letters.join('');
    };

    let html = '<div class="monthly-card-grid">';

    data.employees.forEach(emp => {
        const percentage = typeof emp.attendance_percentage === 'number'
            ? emp.attendance_percentage
            : (emp.working_days > 0 ? Math.round((emp.present_days / emp.working_days) * 100) : 0);
        const statusColor = percentage >= 90 ? 'emerald' : percentage >= 75 ? 'blue' : percentage >= 60 ? 'orange' : 'red';

        const theme = palette[statusColor] || palette.blue;
        const initials = getInitials(emp.name).toUpperCase();

        html += `
            <div class="monthly-card" style="--accent: ${theme.accent}; --accent-soft: ${theme.soft}; --accent-border: ${theme.border};">
                <div class="monthly-card__progress-bar">
                    <div class="monthly-card__progress-fill" style="width: ${percentage}%"></div>
                </div>

                <div class="monthly-card__header">
                    <span class="monthly-card__badge">${percentage}%</span>
                    <div class="monthly-card__identity">
                        <h4 class="monthly-card__name">${emp.name}</h4>
                        <p class="monthly-card__role">${emp.job_title || 'موظف'}</p>
                    </div>
                    <div class="monthly-card__avatar">${initials}</div>
                </div>

                <div class="monthly-card__stats">
                    <div class="monthly-card__stat">
                        <span class="monthly-card__stat-number stat-number--absent num-font">${emp.absent_days}</span>
                        <span class="monthly-card__stat-label">غائب</span>
                    </div>
                    <div class="monthly-card__stat">
                        <span class="monthly-card__stat-number stat-number--late num-font">${emp.late_days}</span>
                        <span class="monthly-card__stat-label">متأخر</span>
                    </div>
                    <div class="monthly-card__stat">
                        <span class="monthly-card__stat-number stat-number--present num-font">${emp.present_days}</span>
                        <span class="monthly-card__stat-label">حاضر</span>
                    </div>
                </div>

                <div class="monthly-card__footer">
                    <span class="num-font"><i class="fa-solid fa-clock ml-1"></i> ${Number(emp.total_hours || 0).toFixed(2)} ساعة</span>
                    <div class="monthly-card__actions">
                        <button onclick='viewMonthlyReport(${emp.id}, ${JSON.stringify(emp.name)}, ${JSON.stringify(emp.email || null)})' class="monthly-card__action" title="التقرير">
                            <i class="fa-solid fa-chart-line"></i>
                        </button>
                        <button onclick='sendMonthlyToUser(${emp.id}, ${JSON.stringify(emp.name)}, ${JSON.stringify(emp.email || null)})' class="monthly-card__action" title="إرسال التقرير">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    });

    html += '</div>';

    if (data.employees.length === 0) {
        html = `
            <div class="text-center py-16">
                <i class="fa-solid fa-users text-5xl text-gray-200 mb-4"></i>
                <p class="text-gray-500">لا توجد بيانات لهذا الشهر</p>
            </div>
        `;
    }

    content.innerHTML = html;
}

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
