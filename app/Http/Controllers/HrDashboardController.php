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
            ->map(function (\App\Models\Attendance $attendance) {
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
            ->map(function (\App\Models\LeaveRequest $leave) {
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
            ->map(function (\App\Models\EmployeeDocument $doc) {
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

        // Get all active employees for this company
        $employeesQuery = User::where('employment_status', 'active')->orderBy('name');
        if (!$isSuperAdmin) {
            $employeesQuery->where('company_id', $companyId);
        }
        $employees = $employeesQuery->get();
        $activeEmployees = $employees->count();

        // Get all real attendances for the given date
        $attendancesQuery = Attendance::with('user')->whereDate('date', $date);
        if (!$isSuperAdmin) {
            $attendancesQuery->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });
        }
        $realAttendances = $attendancesQuery->get()->keyBy('user_id');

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

        // Apply filters on the collection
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

        if ($checkOutState === 'missing') {
            $allAttendances = $allAttendances->filter(function($a) {
                return $a->check_in_time !== null && $a->check_out_time === null;
            });
        } elseif ($checkOutState === 'completed') {
            $allAttendances = $allAttendances->whereNotNull('check_out_time');
        }

        if ($hoursMin !== null) {
            $allAttendances = $allAttendances->filter(function($a) use ($hoursMin) {
                return $a->total_hours !== null && $a->total_hours >= $hoursMin;
            });
        }
        if ($hoursMax !== null) {
            $allAttendances = $allAttendances->filter(function($a) use ($hoursMax) {
                return $a->total_hours !== null && $a->total_hours <= $hoursMax;
            });
        }

        switch ($sortBy) {
            case 'oldest':
                $allAttendances = $allAttendances->sortBy(function($a) { return $a->check_in_time ?? '9999-99-99'; });
                break;
            case 'hours_desc':
                $allAttendances = $allAttendances->sortByDesc('total_hours');
                break;
            case 'late_desc':
                $allAttendances = $allAttendances->sortByDesc('late_minutes');
                break;
            case 'pending_checkout':
                $allAttendances = $allAttendances->sortByDesc(function($a) {
                    return ($a->check_in_time !== null && $a->check_out_time === null) ? 1 : 0;
                });
                break;
            case 'latest':
            default:
                $allAttendances = $allAttendances->sortByDesc(function($a) { return $a->check_in_time ?? '0000-00-00'; });
                break;
        }

        if ($request->input('export') === 'csv') {
            return $this->exportAttendanceCsvCollection($allAttendances, $date);
        }

        // Paginate the collection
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

        // Calculate statistics for the selected date
        $stats = [
            'active_employees' => $activeEmployees,
            'total' => $realAttendances->count(),
            'present' => $presentEmployeeCount,
            'late' => $realAttendances->where('is_late', true)->count(),
            'absent' => max(0, $activeEmployees - $presentEmployeeCount),
            'pending_checkout' => $realAttendances
                ->whereNotNull('check_in_time')
                ->whereNull('check_out_time')
                ->count(),
            'checked_out' => $realAttendances->whereNotNull('check_out_time')->count(),
            'early_leave' => $realAttendances->where('is_early_leave', true)->count(),
            'overtime' => $realAttendances->where('has_overtime', true)->count(),
            'total_hours' => round((float) $realAttendances->sum('total_hours'), 2),
            'average_hours' => round((float) ($realAttendances->whereNotNull('total_hours')->avg('total_hours') ?? 0), 2),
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

    private function exportAttendanceCsvCollection($records, string $date)
    {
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

    public function storeAttendance(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date_format:Y-m-d',
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,late,partial,half_day,full_day,absent',
            'notes' => 'nullable|string|max:255',
        ]);

        $user = User::findOrFail($validated['user_id']);
        
        // Prevent duplicate for the same date
        if (Attendance::where('user_id', $user->id)->whereDate('date', $validated['date'])->exists()) {
            return back()->with('error', 'يوجد سجل حضور مسبق لهذا الموظف في نفس اليوم.');
        }

        $checkIn = Carbon::parse($validated['date'] . ' ' . $validated['check_in_time']);
        $checkOut = $validated['check_out_time'] ? Carbon::parse($validated['date'] . ' ' . $validated['check_out_time']) : null;
        
        if ($checkOut && $checkOut->lt($checkIn)) {
            $checkOut->addDay(); // Handle overnight shifts
        }

        $totalHours = $checkOut ? round($checkOut->diffInMinutes($checkIn) / 60, 2) : 0;

        Attendance::create([
            'user_id' => $user->id,
            'date' => $validated['date'],
            'check_in_time' => $checkIn,
            'check_out_time' => $checkOut,
            'total_hours' => $totalHours,
            'status' => $validated['status'],
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', 'تم إضافة الحضور بنجاح.');
    }

    public function updateAttendance(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $validated = $request->validate([
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,late,partial,half_day,full_day,absent',
            'notes' => 'nullable|string|max:255',
        ]);

        $date = Carbon::parse($attendance->date)->format('Y-m-d');
        $checkIn = Carbon::parse($date . ' ' . $validated['check_in_time']);
        $checkOut = $validated['check_out_time'] ? Carbon::parse($date . ' ' . $validated['check_out_time']) : null;
        
        if ($checkOut && $checkOut->lt($checkIn)) {
            $checkOut->addDay(); // Handle overnight shifts
        }
        
        $totalHours = $checkOut ? round($checkOut->diffInMinutes($checkIn) / 60, 2) : 0;

        $attendance->skip_metrics = true;
        $attendance->update([
            'check_in_time' => $checkIn,
            'check_out_time' => $checkOut,
            'total_hours' => $totalHours,
            'status' => $validated['status'],
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', 'تم تحديث الحضور بنجاح.');
    }

    public function destroyAttendance($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return back()->with('success', 'تم حذف سجل الحضور بنجاح.');
    }
}
