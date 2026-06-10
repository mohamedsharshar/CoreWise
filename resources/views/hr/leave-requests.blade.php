@extends('layouts.dashboard')

@section('title', 'إدارة الإجازات')
@section('page_title', 'إدارة الإجازات')

@push('styles')
<style>
    .leave-page {
        width: 100%;
    }

    .filter-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #eef2f7;
        margin-bottom: 24px;
    }

    .leave-table {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #eef2f7;
        overflow: hidden;
    }

    .leave-table thead th {
        padding: 16px 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        background: #fafbfc;
        white-space: nowrap;
    }

    .leave-table tbody td {
        padding: 16px 20px;
        vertical-align: middle;
        border-top: 1px solid #f5f7fa;
    }

    .leave-table tbody tr:hover {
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

    .status-pending { background: #fef3c7; color: #d97706; }
    .status-approved { background: #d1fae5; color: #065f46; }
    .status-rejected { background: #fee2e2; color: #991b1b; }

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
</style>
@endpush

@section('content')
<div class="leave-page px-4 py-6">

    @if(session('success'))
        <div class="mb-4 bg-emerald-50 text-emerald-700 p-4 rounded-xl flex items-center gap-3 border border-emerald-100">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Filters --}}
    <div class="filter-card flex items-end justify-between">
        <form method="GET" action="{{ route('admin.leave.requests') }}" class="flex gap-4 items-end">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">الحالة</label>
                <select name="status" class="form-input w-48 px-3 py-2 border rounded-lg" onchange="this.form.submit()">
                    <option value="all" {{ $status == 'all' ? 'selected' : '' }}>الكل</option>
                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>معلق</option>
                    <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>مقبول</option>
                    <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>مرفوض</option>
                </select>
            </div>
        </form>
    </div>

    {{-- Leave Requests Table --}}
    <div class="leave-table">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead>
                    <tr>
                        <th class="text-center">إجراءات</th>
                        <th class="text-center">السبب / المرفق</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">المدة (أيام)</th>
                        <th class="text-center">من - إلى</th>
                        <th class="text-center">نوع الإجازة</th>
                        <th class="text-right">الموظف</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests as $leave)
                    <tr>
                        <td class="text-center">
                            @if($leave->status === 'pending')
                            <div class="flex items-center justify-center gap-2">
                                <form method="POST" action="{{ route('dashboard.attendance.leave.approve', $leave->id) }}">
                                    @csrf
                                    <button type="submit" class="text-emerald-600 hover:bg-emerald-50 p-2 rounded-lg transition" title="قبول">
                                        <i class="fa-solid fa-check-circle text-lg"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('dashboard.attendance.leave.reject', $leave->id) }}">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:bg-red-50 p-2 rounded-lg transition" title="رفض">
                                        <i class="fa-solid fa-times-circle text-lg"></i>
                                    </button>
                                </form>
                            </div>
                            @else
                                <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <p class="text-xs text-gray-600 max-w-[150px] truncate" title="{{ $leave->reason }}">{{ $leave->reason ?: 'بدون سبب' }}</p>
                            @if($leave->attachment)
                                <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank" class="text-blue-500 hover:underline text-xs mt-1 inline-block">
                                    <i class="fa-solid fa-paperclip"></i> المرفق
                                </a>
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                                $statusConfig = [
                                    'pending' => ['class' => 'status-pending', 'icon' => 'fa-clock', 'label' => 'معلق'],
                                    'approved' => ['class' => 'status-approved', 'icon' => 'fa-check', 'label' => 'مقبول'],
                                    'rejected' => ['class' => 'status-rejected', 'icon' => 'fa-times', 'label' => 'مرفوض'],
                                ];
                                $config = $statusConfig[$leave->status] ?? ['class' => 'bg-gray-100 text-gray-600', 'icon' => 'fa-question', 'label' => $leave->status];
                            @endphp
                            <span class="status-badge {{ $config['class'] }}">
                                <i class="fa-solid {{ $config['icon'] }}"></i>
                                {{ $config['label'] }}
                            </span>
                        </td>
                        <td class="text-center font-bold num-font">
                            {{ $leave->days_count ?? $leave->total_days }} أيام
                        </td>
                        <td class="text-center">
                            <span class="text-gray-700 num-font text-sm">
                                {{ \Carbon\Carbon::parse($leave->start_date)->format('Y-m-d') }}
                                <br>
                                {{ \Carbon\Carbon::parse($leave->end_date)->format('Y-m-d') }}
                            </span>
                        </td>
                        <td class="text-center">
                            @php
                                $typeLabels = [
                                    'annual' => 'إجازة سنوية',
                                    'sick' => 'إجازة مرضية',
                                    'personal' => 'ظروف شخصية',
                                    'travel' => 'إجازة سفر'
                                ];
                            @endphp
                            <span class="font-semibold text-gray-700">{{ $typeLabels[$leave->leave_type] ?? $leave->leave_type }}</span>
                        </td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-3">
                                <div>
                                    <p class="text-sm font-bold text-gray-800">{{ $leave->user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $leave->user->job_title ?? 'موظف' }}</p>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-400 to-indigo-600 text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                                    {{ strtoupper(mb_substr($leave->user->name, 0, 2)) }}
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mb-3">
                                    <i class="fa-solid fa-calendar-xmark text-3xl text-gray-200"></i>
                                </div>
                                <p class="text-sm text-gray-500 font-medium">لا توجد طلبات إجازة</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($leaveRequests->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/30">
            <span class="text-xs text-gray-400 font-medium">
                عرض {{ $leaveRequests->firstItem() }} - {{ $leaveRequests->lastItem() }} من أصل {{ $leaveRequests->total() }}
            </span>
            <div>
                {{ $leaveRequests->links() }}
            </div>
        </div>
        @endif
    </div>

</div>
@endsection
