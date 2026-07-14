<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Attendance;
use App\Models\EmployeeDocument;
use App\Models\FinancialTransaction;
use App\Models\LeaveRequest;
use App\Models\PayrollRun;
use App\Models\User;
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
        $presentToday = Attendance::where('date', $today->toDateString())
            ->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->whereNotNull('check_in_time')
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
        // نحصل على جميع الـ payroll runs ثم نفلترها بناءً على الموظفين في الشركة
        $companyUserIds = User::where('company_id', $companyId)->pluck('id');

        $totalPayrollRuns = PayrollRun::whereHas('payslips', function ($q) use ($companyUserIds) {
            $q->whereIn('user_id', $companyUserIds);
        })->distinct()->count();

        $pendingPayrollRuns = PayrollRun::whereHas('payslips', function ($q) use ($companyUserIds) {
            $q->whereIn('user_id', $companyUserIds);
        })
            ->where('status', 'draft')
            ->distinct()
            ->count();

        $currentMonthPayroll = PayrollRun::whereHas('payslips', function ($q) use ($companyUserIds) {
            $q->whereIn('user_id', $companyUserIds);
        })
            ->whereYear('start_date', Carbon::now()->year)
            ->whereMonth('start_date', Carbon::now()->month)
            ->with(['payslips' => function ($q) use ($companyUserIds) {
                $q->whereIn('user_id', $companyUserIds);
            }])
            ->get()
            ->sum(function ($run) {
                return $run->payslips->sum('net_salary');
            });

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
            ->map(function (\App\Models\LeaveRequest $leave) {
                return (object) [
                    'type' => 'leave',
                    'title' => 'طلب إجازة جديد',
                    'description' => $leave->user->name.' - '.$leave->leave_type,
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
            ->map(function (\App\Models\EmployeeDocument $doc) {
                return (object) [
                    'type' => 'document',
                    'title' => 'مستند جديد',
                    'description' => $doc->employee->name.' - '.$doc->document_type,
                    'created_at' => $doc->created_at,
                ];
            });

        // أحدث سجلات الحضور
        $recentAttendance = Attendance::whereHas('user', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })
            ->with('user')
            ->whereNotNull('check_in_time')
            ->latest()
            ->take(3)
            ->get()
            ->map(function (\App\Models\Attendance $att) {
                return (object) [
                    'type' => 'attendance',
                    'title' => 'تسجيل حضور',
                    'description' => $att->user->name.' - '.\Carbon\Carbon::parse($att->check_in_time)->format('H:i'),
                    'created_at' => $att->created_at,
                ];
            });

        $recentActivities = $recentActivities
            ->concat($recentLeaves)
            ->concat($recentDocs)
            ->concat($recentAttendance)
            ->sortByDesc('created_at')
            ->take(10);

        // Company & Plan Info
        $company = \App\Models\Company::with('plan')->find($companyId);

        return view('admin.dashboard', compact(
            'company',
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
