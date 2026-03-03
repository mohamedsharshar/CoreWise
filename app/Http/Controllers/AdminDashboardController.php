<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\EmployeeDocument;
use App\Models\Applicant;
use App\Models\PayrollRun;
use App\Models\FinancialTransaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->company_id;

        // إحصائيات الموظفين
        $totalEmployees = User::where('company_id', $companyId)->count();
        $activeEmployees = User::where('company_id', $companyId)
            ->where('employment_status', 'active')
            ->count();

        // إحصائيات الحضور
        $today = Carbon::today();
        $presentToday = Attendance::whereDate('check_in', $today)
            ->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->distinct('user_id')
            ->count('user_id');

        $onLeaveToday = LeaveRequest::where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->count();

        // إحصائيات الرواتب
        $totalPayrollRuns = PayrollRun::where('company_id', $companyId)->count();
        $pendingPayrollRuns = PayrollRun::where('company_id', $companyId)
            ->where('status', 'draft')
            ->count();
        
        $currentMonthPayroll = PayrollRun::where('company_id', $companyId)
            ->whereYear('period_start', Carbon::now()->year)
            ->whereMonth('period_start', Carbon::now()->month)
            ->sum('total_amount');

        // إحصائيات المعاملات المالية
        $totalTransactions = FinancialTransaction::whereHas('user', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->count();

        $pendingTransactions = FinancialTransaction::whereHas('user', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->where('status', 'pending')->count();

        // طلبات معلقة
        $pendingLeaveRequests = LeaveRequest::where('status', 'pending')
            ->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->count();

        $pendingDocuments = EmployeeDocument::where('status', 'pending')
            ->whereHas('employee', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->count();

        // إحصائيات أخرى
        $candidatesCount = Applicant::where('company_id', $companyId)->count();
        $documentsCount = EmployeeDocument::whereHas('employee', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->count();

        // النشاطات الأخيرة
        $recentActivities = collect();

        // أحدث طلبات الإجازة
        $recentLeaves = LeaveRequest::whereHas('user', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })
            ->with('user')
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($leave) {
                return (object) [
                    'type' => 'leave',
                    'title' => 'طلب إجازة جديد',
                    'description' => $leave->user->name . ' - ' . $leave->leave_type,
                    'created_at' => $leave->created_at,
                ];
            });

        // أحدث المستندات
        $recentDocs = EmployeeDocument::whereHas('employee', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })
            ->with('employee')
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($doc) {
                return (object) [
                    'type' => 'document',
                    'title' => 'مستند جديد',
                    'description' => $doc->employee->name . ' - ' . $doc->document_type,
                    'created_at' => $doc->created_at,
                ];
            });

        // أحدث سجلات الحضور
        $recentAttendance = Attendance::whereHas('user', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })
            ->with('user')
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($att) {
                return (object) [
                    'type' => 'attendance',
                    'title' => 'تسجيل حضور',
                    'description' => $att->user->name . ' - ' . $att->check_in->format('H:i'),
                    'created_at' => $att->created_at,
                ];
            });

        $recentActivities = $recentActivities
            ->concat($recentLeaves)
            ->concat($recentDocs)
            ->concat($recentAttendance)
            ->sortByDesc('created_at')
            ->take(10);

        return view('admin.dashboard', compact(
            'totalEmployees',
            'activeEmployees',
            'presentToday',
            'onLeaveToday',
            'totalPayrollRuns',
            'pendingPayrollRuns',
            'currentMonthPayroll',
            'totalTransactions',
            'pendingTransactions',
            'pendingLeaveRequests',
            'pendingDocuments',
            'candidatesCount',
            'documentsCount',
            'recentActivities'
        ));
    }
}
