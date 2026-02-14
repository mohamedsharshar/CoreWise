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
}
