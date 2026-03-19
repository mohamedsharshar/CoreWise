<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Document;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Carbon\Carbon;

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
            ->whereHas('user', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->whereNotNull('check_in_time')
            ->count();
        
        // On leave today
        $onLeaveToday = LeaveRequest::where('status', 'approved')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->whereHas('user', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->count();
        
        // Pending leave requests
        $pendingLeaveRequests = LeaveRequest::where('status', 'pending')
            ->whereHas('user', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->count();
        
        // Pending documents (if you have a status field)
        $pendingDocuments = EmployeeDocument::where('status', 'pending')
            ->whereHas('employee', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->count();
        
        // Candidates count (assuming you have a candidates table or users with role 'candidate')
        $candidatesCount = User::where('company_id', $companyId)
            ->whereHas('roles', function($query) {
                $query->where('name', 'candidate');
            })
            ->count();
        
        // Documents count
        $documentsCount = EmployeeDocument::whereHas('employee', function($query) use ($companyId) {
            $query->where('company_id', $companyId);
        })->count();
        
        // Recent activities (last 10)
        $recentActivities = collect();
        
        // Add recent attendance
        $recentAttendance = Attendance::whereHas('user', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->whereDate('date', '>=', today()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function($attendance) {
                return (object)[
                    'title' => $attendance->user->name . ' - حضور',
                    'description' => 'تسجيل دخول في ' . Carbon::parse($attendance->check_in_time)->format('h:i A'),
                    'type' => 'attendance',
                    'created_at' => $attendance->created_at,
                ];
            });
        
        // Add recent leave requests
        $recentLeaves = LeaveRequest::whereHas('user', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function($leave) {
                return (object)[
                    'title' => $leave->user->name . ' - طلب إجازة',
                    'description' => 'من ' . Carbon::parse($leave->start_date)->format('d/m') . ' إلى ' . Carbon::parse($leave->end_date)->format('d/m'),
                    'type' => 'leave',
                    'created_at' => $leave->created_at,
                ];
            });
        
        // Add recent documents
        $recentDocuments = EmployeeDocument::with('employee')
            ->whereHas('employee', function($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function($doc) {
                return (object)[
                    'title' => $doc->employee->name . ' - مستند جديد',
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
        
        // Check if it's an AJAX request for monthly data
        if ($request->has('ajax') && $request->input('tab') === 'monthly') {
            return $this->getMonthlyAttendanceData($request, $companyId);
        }
        
        // Get filter parameters
        $date = $request->input('date', today()->format('Y-m-d'));
        $userId = $request->input('user_id');
        $status = $request->input('status');
        
        // Get all employees in company
        $employees = User::where('company_id', $companyId)
            ->where('employment_status', 'active')
            ->orderBy('name')
            ->get();
        
        // Build attendance query
        $query = Attendance::whereHas('user', function($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->with('user');
        
        // Apply filters
        if ($date) {
            $query->whereDate('date', $date);
        }
        
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        if ($status === 'late') {
            $query->where('is_late', true);
        } elseif ($status) {
            $query->where('status', $status);
        }
        
        // Get attendance records
        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('check_in_time', 'desc')
            ->paginate(20);
        
        // Calculate statistics for the selected date
        $stats = [
            'total' => Attendance::whereDate('date', $date)
                ->whereHas('user', function($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })->count(),
            'present' => Attendance::whereDate('date', $date)
                ->whereHas('user', function($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })
                ->whereIn('status', Attendance::ATTENDED_STATUSES)
                ->count(),
            'late' => Attendance::whereDate('date', $date)
                ->whereHas('user', function($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })
                ->where('is_late', true)
                ->count(),
            'absent' => User::where('company_id', $companyId)
                ->where('employment_status', 'active')
                ->whereDoesntHave('attendances', function($q) use ($date) {
                    $q->whereDate('date', $date);
                })
                ->count(),
        ];
        
        return view('hr.attendance-management', compact(
            'attendances',
            'employees',
            'stats',
            'date',
            'userId',
            'status'
        ));
    }

    /**
     * Get monthly attendance data for all employees
     */
    private function getMonthlyAttendanceData(Request $request, $companyId)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();
        
        $employees = User::where('company_id', $companyId)
            ->where('employment_status', 'active')
            ->get();
        
        $employeeData = [];
        
        foreach ($employees as $employee) {
            $attendances = Attendance::where('user_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->get();
            
            // Calculate working days (excluding weekends)
            $workingDays = 0;
            $current = $startDate->copy();
            while ($current <= $endDate && $current <= now()) {
                if (!in_array($current->dayOfWeek, [5, 6])) { // Friday & Saturday
                    $workingDays++;
                }
                $current->addDay();
            }
            
            $presentDays = $attendances->whereIn('status', Attendance::ATTENDED_STATUSES)->count();
            $lateDays = $attendances->where('is_late', true)->count();
            $absentDays = max(0, $workingDays - $presentDays);
            
            $employeeData[] = [
                'id' => $employee->id,
                'name' => $employee->name,
                'job_title' => $employee->job_title,
                'present_days' => $presentDays,
                'late_days' => $lateDays,
                'absent_days' => $absentDays,
                'working_days' => $workingDays,
                'total_hours' => round($attendances->sum('total_hours'), 2),
                'total_employees' => $employees->count(),
            ];
        }
        
        return response()->json([
            'success' => true,
            'employees' => $employeeData,
            'month' => $month,
        ]);
    }

    /**
     * Get monthly attendance report for an employee
     */
    public function monthlyReport(Request $request, $userId)
    {
        $companyId = auth()->user()->company_id;
        $month = $request->input('month', now()->format('Y-m'));
        
        $user = User::where('company_id', $companyId)->findOrFail($userId);
        
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();
        
        $attendances = Attendance::where('user_id', $userId)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();
        
        $stats = [
            'total_days' => $attendances->count(),
            'present_days' => $attendances->whereIn('status', Attendance::ATTENDED_STATUSES)->count(),
            'late_days' => $attendances->where('is_late', true)->count(),
            'total_hours' => round($attendances->sum('total_hours'), 2),
            'average_hours' => round($attendances->avg('total_hours') ?? 0, 2),
        ];
        
        return response()->json([
            'success' => true,
            'user' => $user,
            'attendances' => $attendances,
            'stats' => $stats,
            'month' => $month,
        ]);
    }
}
