<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\EmployeeDocument;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Support\MonthlyAttendanceReportExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HrDashboardController extends Controller
{
    /**
     * Display the HR dashboard
     */
    public function index()
    {
        $companyId = auth()->user()->company_id;

        // Total employees in company
        $totalEmployees = User::where('company_id', $companyId)->count();

        // Active employees
        $activeEmployees = User::where('company_id', $companyId)
            ->where('employment_status', 'active')
            ->count();

        // Present today (checked in)
        $presentToday = Attendance::whereDate('date', today())
            ->whereHas('user', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->whereNotNull('check_in_time')
            ->count();

        // On leave today
        $onLeaveToday = LeaveRequest::where('status', 'approved')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->whereHas('user', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->count();

        // Pending leave requests
        $pendingLeaveRequests = LeaveRequest::where('status', 'pending')
            ->whereHas('user', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->count();

        // Pending documents (if you have a status field)
        $pendingDocuments = EmployeeDocument::where('status', 'pending')
            ->whereHas('employee', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->count();

        // Candidates count (assuming you have a candidates table or users with role 'candidate')
        $candidatesCount = User::where('company_id', $companyId)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'candidate');
            })
            ->count();

        // Documents count
        $documentsCount = EmployeeDocument::whereHas('employee', function ($query) use ($companyId) {
            $query->where('company_id', $companyId);
        })->count();

        // Recent activities (last 10)
        $recentActivities = collect();

        // Add recent attendance
        $recentAttendance = Attendance::whereHas('user', function ($query) use ($companyId) {
            $query->where('company_id', $companyId);
        })
            ->whereDate('date', '>=', today()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($attendance) {
                return (object) [
                    'title' => $attendance->user->name.' - حضور',
                    'description' => 'تسجيل دخول في '.Carbon::parse($attendance->check_in_time)->format('h:i A'),
                    'type' => 'attendance',
                    'created_at' => $attendance->created_at,
                ];
            });

        // Add recent leave requests
        $recentLeaves = LeaveRequest::whereHas('user', function ($query) use ($companyId) {
            $query->where('company_id', $companyId);
        })
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($leave) {
                return (object) [
                    'title' => $leave->user->name.' - طلب إجازة',
                    'description' => 'من '.Carbon::parse($leave->start_date)->format('d/m').' إلى '.Carbon::parse($leave->end_date)->format('d/m'),
                    'type' => 'leave',
                    'created_at' => $leave->created_at,
                ];
            });

        // Add recent documents
        $recentDocuments = EmployeeDocument::with('employee')
            ->whereHas('employee', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($doc) {
                return (object) [
                    'title' => $doc->employee->name.' - مستند جديد',
                    'description' => $doc->document_type ?? 'مستند',
                    'type' => 'document',
                    'created_at' => $doc->created_at,
                ];
            });

        // Merge and sort all activities
        $recentActivities = $recentAttendance
            ->concat($recentLeaves)
            ->concat($recentDocuments)
            ->sortByDesc('created_at')
            ->take(10);

        return view('hr.dashboard', compact(
            'totalEmployees',
            'activeEmployees',
            'presentToday',
            'onLeaveToday',
            'pendingLeaveRequests',
            'pendingDocuments',
            'candidatesCount',
            'documentsCount',
            'recentActivities'
        ));
    }

    /**
     * Display attendance management page for HR
     */
    public function attendanceManagement(Request $request)
    {
        $companyId = auth()->user()->company_id;

        $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
            'month' => 'nullable|date_format:Y-m',
            'user_id' => 'nullable|integer',
            'hours_min' => 'nullable|numeric|min:0|max:24',
            'hours_max' => 'nullable|numeric|min:0|max:24',
            'check_out_state' => 'nullable|in:all,missing,completed',
            'sort_by' => 'nullable|in:latest,oldest,hours_desc,late_desc,pending_checkout',
            'status' => 'nullable|in:present,late,partial,half_day,full_day,absent,attended',
        ]);

        $selectedTab = $request->input('tab', 'daily');

        // Check if it's an AJAX request for monthly data
        if ($request->has('ajax') && $request->input('tab') === 'monthly') {
            return $this->getMonthlyAttendanceData($request, $companyId);
        }

        // Get filter parameters
        $date = $request->input('date', today()->format('Y-m-d'));
        $userId = $request->input('user_id');
        $status = $request->input('status');
        $checkOutState = $request->input('check_out_state', 'all');
        $hoursMin = $request->filled('hours_min') ? (float) $request->input('hours_min') : null;
        $hoursMax = $request->filled('hours_max') ? (float) $request->input('hours_max') : null;
        $sortBy = $request->input('sort_by', 'latest');
        $month = $request->input('month', now()->format('Y-m'));

        $isSuperAdmin = auth()->user()->hasRole('super-admin');

        // Get all employees
        $employeesQuery = User::where('employment_status', 'active')
            ->orderBy('name');
            
        if (!$isSuperAdmin) {
            $employeesQuery->where('company_id', $companyId);
        }
        $employees = $employeesQuery->get();

        // Build attendance query
        $query = Attendance::with('user');
        if (!$isSuperAdmin) {
            $query->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });
        }

        // Apply filters
        if ($date) {
            $query->whereDate('date', $date);
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($status === 'late') {
            $query->where('is_late', true);
        } elseif ($status === 'attended') {
            $query->whereIn('status', Attendance::ATTENDED_STATUSES);
        } elseif ($status) {
            $query->where('status', $status);
        }

        if ($checkOutState === 'missing') {
            $query->whereNotNull('check_in_time')->whereNull('check_out_time');
        } elseif ($checkOutState === 'completed') {
            $query->whereNotNull('check_out_time');
        }

        if ($hoursMin !== null) {
            $query->whereNotNull('total_hours')->where('total_hours', '>=', $hoursMin);
        }

        if ($hoursMax !== null) {
            $query->whereNotNull('total_hours')->where('total_hours', '<=', $hoursMax);
        }

        if ($request->input('export') === 'csv') {
            return $this->exportAttendanceCsv(clone $query, $date);
        }

        switch ($sortBy) {
            case 'oldest':
                $query->orderBy('date')->orderBy('check_in_time');
                break;
            case 'hours_desc':
                $query->orderByDesc('total_hours')->orderByDesc('date');
                break;
            case 'late_desc':
                $query->orderByDesc('late_minutes')->orderByDesc('date');
                break;
            case 'pending_checkout':
                $query->orderByRaw('CASE WHEN check_in_time IS NOT NULL AND check_out_time IS NULL THEN 0 ELSE 1 END')
                    ->orderByDesc('date')
                    ->orderByDesc('check_in_time');
                break;
            case 'latest':
            default:
                $query->orderBy('date', 'desc')->orderBy('check_in_time', 'desc');
                break;
        }

        // Get attendance records
        $attendances = $query->paginate(20)->appends($request->query());

        $activeEmployeesQuery = User::where('employment_status', 'active');
        if (!$isSuperAdmin) {
            $activeEmployeesQuery->where('company_id', $companyId);
        }
        $activeEmployees = $activeEmployeesQuery->count();

        $dailyAttendancesQuery = Attendance::where('date', $date);
        if (!$isSuperAdmin) {
            $dailyAttendancesQuery->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });
        }
        $dailyAttendances = $dailyAttendancesQuery->get();

        $presentEmployeeCount = $dailyAttendances
            ->whereIn('status', Attendance::ATTENDED_STATUSES)
            ->pluck('user_id')
            ->unique()
            ->count();

        // Calculate statistics for the selected date
        $stats = [
            'active_employees' => $activeEmployees,
            'total' => $dailyAttendances->count(),
            'present' => $dailyAttendances->whereIn('status', Attendance::ATTENDED_STATUSES)->count(),
            'late' => $dailyAttendances->where('is_late', true)->count(),
            'absent' => max(0, $activeEmployees - $presentEmployeeCount),
            'pending_checkout' => $dailyAttendances
                ->whereNotNull('check_in_time')
                ->whereNull('check_out_time')
                ->count(),
            'checked_out' => $dailyAttendances->whereNotNull('check_out_time')->count(),
            'early_leave' => $dailyAttendances->where('is_early_leave', true)->count(),
            'overtime' => $dailyAttendances->where('has_overtime', true)->count(),
            'total_hours' => round((float) $dailyAttendances->sum('total_hours'), 2),
            'average_hours' => round((float) ($dailyAttendances->whereNotNull('total_hours')->avg('total_hours') ?? 0), 2),
            'attendance_rate' => $activeEmployees > 0 ? round(($presentEmployeeCount / $activeEmployees) * 100, 1) : 0,
        ];

        return view('hr.attendance-management', compact(
            'attendances',
            'employees',
            'stats',
            'date',
            'userId',
            'status',
            'checkOutState',
            'hoursMin',
            'hoursMax',
            'sortBy',
            'selectedTab',
            'month'
        ));
    }

    private function exportAttendanceCsv($query, string $date)
    {
        $records = $query
            ->orderBy('date', 'desc')
            ->orderBy('check_in_time', 'desc')
            ->get();

        $fileName = 'attendance-'.$date.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');

            if (! $handle) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Employee',
                'Date',
                'Status',
                'Check In',
                'Check Out',
                'Total Hours',
                'Late Minutes',
                'Early Leave Minutes',
                'Overtime Hours',
                'Notes',
            ]);

            foreach ($records as $attendance) {
                fputcsv($handle, [
                    optional($attendance->user)->name,
                    optional($attendance->date)->format('Y-m-d'),
                    $attendance->status,
                    optional($attendance->check_in_time)->format('Y-m-d H:i:s'),
                    optional($attendance->check_out_time)->format('Y-m-d H:i:s'),
                    $attendance->total_hours,
                    $attendance->late_minutes,
                    $attendance->early_leave_minutes,
                    $attendance->overtime_hours,
                    $attendance->notes,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Get monthly attendance data for all employees
     */
    private function getMonthlyAttendanceData(Request $request, $companyId)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        $effectiveEndDate = $endDate->isFuture() ? now()->endOfDay() : $endDate->copy()->endOfDay();

        $employeesQuery = User::where('employment_status', 'active');
        if (!auth()->user()->hasRole('super-admin')) {
            $employeesQuery->where('company_id', $companyId);
        }
        $employees = $employeesQuery->get();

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

    /**
     * Get monthly attendance report for an employee
     */
    public function monthlyReport(Request $request, $userId)
    {
        $companyId = auth()->user()->company_id;
        $month = $request->input('month', now()->format('Y-m'));

        $user = User::where('company_id', $companyId)->findOrFail($userId);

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

    public function exportMonthlyReport(Request $request)
    {
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'format' => ['nullable', 'in:csv,pdf'],
            'user_id' => ['nullable', 'integer'],
        ]);

        $companyId = (int) auth()->user()->company_id;
        $format = $validated['format'] ?? 'csv';
        $month = $validated['month'];
        $userId = $validated['user_id'] ?? null;

        $reportData = MonthlyAttendanceReportExporter::collect($companyId, $month, $userId);
        $stamp = now()->format('Ymd-His');
        $scope = $userId ? "user-{$userId}" : 'company';
        $baseFileName = "attendance-report-{$month}-{$scope}-{$stamp}";

        if ($format === 'pdf') {
            return response(
                MonthlyAttendanceReportExporter::buildPdf($reportData),
                200,
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => "attachment; filename=\"{$baseFileName}.pdf\"",
                ]
            );
        }

        return response(
            MonthlyAttendanceReportExporter::buildCsv($reportData),
            200,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$baseFileName}.csv\"",
            ]
        );
    }
}
