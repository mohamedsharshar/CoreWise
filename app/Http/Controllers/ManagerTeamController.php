<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerTeamController extends Controller
{
    /**
     * Display team attendance
     */
    public function attendance(Request $request)
    {
        $manager = Auth::user();

        $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
            'user_id' => 'nullable|integer',
            'status' => 'nullable|in:present,late,partial,half_day,full_day,absent,attended',
        ]);

        if ($request->has('ajax') && $request->input('tab') === 'monthly') {
            return $this->getMonthlyAttendanceData($request, $manager);
        }

        $date = $request->input('date', today()->format('Y-m-d'));
        $userId = $request->input('user_id');
        $status = $request->input('status');

        // Get all active employees managed by this user
        $employeesQuery = User::where('employment_status', 'active')
            ->where('manager_id', $manager->id)
            ->orderBy('name');
            
        $employees = $employeesQuery->get();
        $activeEmployees = $employees->count();

        // Get real attendances for the team on the given date
        $realAttendances = Attendance::with('user')
            ->whereDate('date', $date)
            ->whereHas('user', function ($q) use ($manager) {
                $q->where('manager_id', $manager->id);
            })
            ->get()
            ->keyBy('user_id');

        $allAttendances = collect();
        foreach ($employees as $employee) {
            if ($realAttendances->has($employee->id)) {
                $allAttendances->push($realAttendances->get($employee->id));
            } else {
                $fake = new Attendance();
                // $fake->id is naturally null for new instances
                $fake->user_id = $employee->id;
                $fake->setRelation('user', $employee);
                $fake->date = Carbon::parse($date);
                $fake->status = 'absent';
                $fake->check_in_time = null;
                $fake->check_out_time = null;
                $fake->total_hours = null;
                $fake->late_minutes = 0;
                $fake->early_leave_minutes = 0;
                $fake->overtime_hours = 0;
                $fake->is_late = false;
                $fake->is_early_leave = false;
                $fake->has_overtime = false;
                $fake->notes = null;
                $allAttendances->push($fake);
            }
        }

        // Check if it's an AJAX request for monthly data
        if ($request->has('ajax') && $request->input('tab') === 'monthly') {
            return $this->getMonthlyAttendanceData($request, $manager);
        }

        // Apply filters
        if ($userId) {
            $allAttendances = $allAttendances->where('user_id', $userId);
        }
        if ($status === 'late') {
            $allAttendances = $allAttendances->where('is_late', true);
        } elseif ($status === 'attended') {
            $allAttendances = $allAttendances->whereIn('status', Attendance::ATTENDED_STATUSES);
        } elseif ($status) {
            $allAttendances = $allAttendances->where('status', $status);
        }

        $allAttendances = $allAttendances->sortByDesc(function($a) { return $a->check_in_time ?? '0000-00-00'; });

        $page = $request->input('page', 1);
        $perPage = 20;
        $attendances = new \Illuminate\Pagination\LengthAwarePaginator(
            $allAttendances->forPage($page, $perPage)->values(),
            $allAttendances->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $presentEmployeeCount = $realAttendances
            ->whereIn('status', Attendance::ATTENDED_STATUSES)
            ->pluck('user_id')
            ->unique()
            ->count();

        $stats = [
            'active_employees' => $activeEmployees,
            'total' => $realAttendances->count(),
            'present' => $presentEmployeeCount,
            'late' => $realAttendances->where('is_late', true)->count(),
            'absent' => max(0, $activeEmployees - $presentEmployeeCount),
        ];

        $checkOutState = $request->input('checkout_state', 'all');
        $sortBy = $request->input('sort', 'latest');

        return view('manager.team-attendance', compact(
            'attendances',
            'employees',
            'stats',
            'date',
            'userId',
            'status',
            'checkOutState',
            'sortBy'
        ));
    }

    private function getMonthlyAttendanceData(Request $request, User $manager)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        $effectiveEndDate = $endDate->isFuture() ? now()->endOfDay() : $endDate->copy()->endOfDay();

        $employees = User::where('employment_status', 'active')
            ->where('manager_id', $manager->id)
            ->get();

        $workingDays = $this->countWorkingDaysInRange($startDate->copy(), $effectiveEndDate->copy());

        $attendancesByUser = Attendance::whereIn('user_id', $employees->pluck('id'))
            ->whereBetween('date', [$startDate, $effectiveEndDate])
            ->get()
            ->groupBy('user_id');

        $employeeData = [];

        foreach ($employees as $employee) {
            $attendances = $attendancesByUser->get($employee->id, collect());

            $presentDays = $attendances->whereIn('status', Attendance::ATTENDED_STATUSES)->count();
            $lateDays = $attendances->where('is_late', true)->count();
            $absentDays = max(0, $workingDays - $presentDays);
            $attendancePercentage = $workingDays > 0 ? round(($presentDays / $workingDays) * 100) : 0;

            $employeeData[] = [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'job_title' => $employee->job_title,
                'present_days' => $presentDays,
                'late_days' => $lateDays,
                'absent_days' => $absentDays,
                'working_days' => $workingDays,
                'total_hours' => round($attendances->sum('total_hours'), 2),
                'attendance_percentage' => $attendancePercentage,
            ];
        }

        return response()->json([
            'success' => true,
            'employees' => $employeeData,
            'month' => $month,
            'totals' => [
                'employees' => $employees->count(),
                'working_days' => $workingDays,
            ],
        ]);
    }

    private function countWorkingDaysInRange(Carbon $startDate, Carbon $endDate): int
    {
        $workingDays = 0;
        $current = $startDate->copy()->startOfDay();
        $last = $endDate->copy()->startOfDay();

        while ($current->lte($last)) {
            if (! in_array($current->dayOfWeek, [5, 6], true)) {
                $workingDays++;
            }
            $current->addDay();
        }

        return $workingDays;
    }

    public function monthlyReport(Request $request, $userId)
    {
        $manager = Auth::user();
        $month = $request->input('month', now()->format('Y-m'));

        $user = User::where('manager_id', $manager->id)->findOrFail($userId);

        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        $effectiveEndDate = $endDate->isFuture() ? now()->endOfDay() : $endDate->copy()->endOfDay();

        $attendances = Attendance::where('user_id', $userId)
            ->whereBetween('date', [$startDate, $effectiveEndDate])
            ->orderBy('date')
            ->get();

        $workingDays = $this->countWorkingDaysInRange($startDate->copy(), $effectiveEndDate->copy());
        $presentDays = $attendances->whereIn('status', Attendance::ATTENDED_STATUSES)->count();

        $stats = [
            'total_days' => $attendances->count(),
            'working_days' => $workingDays,
            'present_days' => $presentDays,
            'late_days' => $attendances->where('is_late', true)->count(),
            'absent_days' => max(0, $workingDays - $presentDays),
            'total_hours' => round($attendances->sum('total_hours'), 2),
            'average_hours' => round($attendances->avg('total_hours') ?? 0, 2),
            'total_late_minutes' => (int) $attendances->sum('late_minutes'),
            'total_early_leave_minutes' => (int) $attendances->sum('early_leave_minutes'),
            'total_overtime_hours' => round((float) $attendances->sum('overtime_hours'), 2),
        ];

        return response()->json([
            'success' => true,
            'user' => $user,
            'attendances' => $attendances,
            'stats' => $stats,
            'month' => $month,
        ]);
    }

    /**
     * Show team leave requests
     */
    public function leaveRequests(Request $request)
    {
        $manager = Auth::user();
        $status = $request->input('status', 'all');

        $query = LeaveRequest::with('user')
            ->whereHas('user', function ($q) use ($manager) {
                $q->where('manager_id', $manager->id);
            });

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('manager.team-leaves', compact('leaveRequests', 'status'));
    }

    /**
     * Approve a team member's leave
     */
    public function approveLeave($id)
    {
        $manager = Auth::user();
        
        $leave = LeaveRequest::whereHas('user', function ($q) use ($manager) {
            $q->where('manager_id', $manager->id);
        })->findOrFail($id);

        $leave->status = 'approved';
        $leave->save();

        return back()->with('success', 'تمت الموافقة على طلب الإجازة بنجاح.');
    }

    /**
     * Reject a team member's leave
     */
    public function rejectLeave($id, Request $request)
    {
        $manager = Auth::user();
        
        $leave = LeaveRequest::whereHas('user', function ($q) use ($manager) {
            $q->where('manager_id', $manager->id);
        })->findOrFail($id);

        $request->validate([
            'rejection_reason' => 'nullable|string|max:255'
        ]);

        $leave->status = 'rejected';
        $leave->rejection_reason = $request->input('rejection_reason');
        $leave->save();

        return back()->with('success', 'تم رفض طلب الإجازة بنجاح.');
    }
}
