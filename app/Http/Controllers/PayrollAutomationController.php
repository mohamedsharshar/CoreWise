<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CountryTaxRule;
use App\Models\DisciplinaryAction;
use App\Models\EmployeeSalary;
use App\Models\FinancialTransaction;
use App\Models\LeaveRequest;
use App\Models\OvertimeRecord;
use App\Models\PayrollRun;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PayrollAutomationController extends Controller
{
    /**
     * Authenticate n8n requests using the automation token.
     */
    private function authenticate(Request $request)
    {
        $token = (string) config('services.n8n.automation_token', '');
        if ($token !== '' && $request->header('X-Automation-Token') !== $token) {
            abort(401, 'Unauthorized');
        }
    }

    /**
     * Get employees data with active salaries for a specific company
     */
    public function getEmployeesData(Request $request)
    {
        $this->authenticate($request);

        $validated = $request->validate([
            'company_id' => ['required', 'integer'],
            'period' => ['required', 'date_format:Y-m'],
            'branch' => ['nullable', 'string'],
            'department' => ['nullable', 'string'],
        ]);

        $query = User::where('company_id', $validated['company_id'])
            ->where('employment_status', 'active')
            ->with(['employeeSalary' => function ($q) {
                $q->where('is_active', true);
            }]);

        if (!empty($validated['branch'])) {
            $query->where('branch_id', $validated['branch']); // Assuming branch_id or we need to join
        }

        if (!empty($validated['department'])) {
            $query->where('department', $validated['department']);
        }

        $employees = $query->get()->map(function ($emp) {
            return [
                'user_id' => $emp->id,
                'employee_name' => $emp->name,
                'employee_id' => $emp->employee_id,
                'department' => $emp->department,
                'country_code' => $emp->country_code ?? 'EG',
                'basic_salary' => $emp->employeeSalary ? (float) $emp->employeeSalary->basic_salary : null,
                'total_allowances' => $emp->employeeSalary ? (float) $emp->employeeSalary->total_allowances : 0,
                'total_deductions' => $emp->employeeSalary ? (float) $emp->employeeSalary->total_deductions : 0,
                'currency' => $emp->employeeSalary ? $emp->employeeSalary->currency : 'EGP',
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $employees,
        ]);
    }

    /**
     * Get attendance summary (working days, absent days, late days)
     */
    public function getAttendanceSummary(Request $request)
    {
        $this->authenticate($request);

        $validated = $request->validate([
            'company_id' => ['required', 'integer'],
            'period' => ['required', 'date_format:Y-m'],
        ]);

        $startDate = Carbon::createFromFormat('Y-m', $validated['period'])->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $validated['period'])->endOfMonth();

        $users = User::where('company_id', $validated['company_id'])
            ->where('employment_status', 'active')
            ->pluck('id');

        $attendances = Attendance::whereIn('user_id', $users)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $summary = [];
        $workingDaysInMonth = $this->countWorkingDaysInRange($startDate, $endDate);

        foreach ($users as $userId) {
            $userAttendances = $attendances->where('user_id', $userId);
            
            $presentDays = $userAttendances->whereIn('status', Attendance::ATTENDED_STATUSES)->count();
            $lateDays = $userAttendances->where('is_late', true)->count();
            $lateMinutes = $userAttendances->sum('late_minutes');
            $absentDays = max(0, $workingDaysInMonth - $presentDays);
            
            // Assume missing Attendance statuses or constants
            $lateDeduction = $userAttendances->sum('late_deduction');
            $absentDeduction = $userAttendances->sum('absent_deduction');

            $summary[] = [
                'user_id' => $userId,
                'working_days' => $presentDays,
                'absent_days' => $absentDays,
                'late_days' => $lateDays,
                'late_minutes' => $lateMinutes,
                'late_deduction' => (float) $lateDeduction,
                'absent_deduction' => (float) $absentDeduction,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $summary,
        ]);
    }

    /**
     * Get approved financial transactions
     */
    public function getFinancialTransactions(Request $request)
    {
        $this->authenticate($request);

        $validated = $request->validate([
            'company_id' => ['required', 'integer'],
            'period' => ['required', 'date_format:Y-m'],
        ]);

        $startDate = Carbon::createFromFormat('Y-m', $validated['period'])->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $validated['period'])->endOfMonth();

        $users = User::where('company_id', $validated['company_id'])->pluck('id');

        $transactions = FinancialTransaction::whereIn('user_id', $users)
            ->whereBetween('effective_date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->whereNull('payroll_run_id')
            ->get()
            ->map(function ($t) {
                return [
                    'id' => $t->id,
                    'user_id' => $t->user_id,
                    'type' => $t->type,
                    'category' => $t->category,
                    'amount' => (float) $t->amount,
                    'name' => $t->name,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $transactions,
        ]);
    }

    /**
     * Get approved overtime records
     */
    public function getOvertimeRecords(Request $request)
    {
        $this->authenticate($request);

        $validated = $request->validate([
            'company_id' => ['required', 'integer'],
            'period' => ['required', 'date_format:Y-m'],
        ]);

        $startDate = Carbon::createFromFormat('Y-m', $validated['period'])->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $validated['period'])->endOfMonth();

        $users = User::where('company_id', $validated['company_id'])->pluck('id');

        $records = OvertimeRecord::whereIn('user_id', $users)
            ->whereBetween('overtime_date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->whereNull('payroll_run_id')
            ->get()
            ->map(function ($o) {
                return [
                    'id' => $o->id,
                    'user_id' => $o->user_id,
                    'hours' => (float) $o->hours,
                    'total_amount' => (float) $o->total_amount,
                    'overtime_type' => $o->overtime_type,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $records,
        ]);
    }

    /**
     * Get disciplinary actions (suspensions)
     */
    public function getDisciplinaryActions(Request $request)
    {
        $this->authenticate($request);

        $validated = $request->validate([
            'company_id' => ['required', 'integer'],
            'period' => ['required', 'date_format:Y-m'],
        ]);

        $startDate = Carbon::createFromFormat('Y-m', $validated['period'])->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $validated['period'])->endOfMonth();

        $actions = DisciplinaryAction::where('company_id', $validated['company_id'])
            ->where('action_type', 'suspension')
            ->where('suspension_start_date', '<=', $endDate)
            ->where('suspension_end_date', '>=', $startDate)
            ->get()
            ->map(function ($d) {
                return [
                    'id' => $d->id,
                    'employee_id' => $d->employee_id,
                    'suspension_days' => $d->suspension_days,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $actions,
        ]);
    }

    /**
     * Get leave data (especially unpaid leaves)
     */
    public function getLeaveData(Request $request)
    {
        $this->authenticate($request);

        $validated = $request->validate([
            'company_id' => ['required', 'integer'],
            'period' => ['required', 'date_format:Y-m'],
        ]);

        $startDate = Carbon::createFromFormat('Y-m', $validated['period'])->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $validated['period'])->endOfMonth();

        $users = User::where('company_id', $validated['company_id'])->pluck('id');

        $leaves = LeaveRequest::whereIn('user_id', $users)
            ->whereBetween('start_date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->get()
            ->map(function ($l) {
                return [
                    'id' => $l->id,
                    'user_id' => $l->user_id,
                    'leave_type' => $l->leave_type,
                    'days_count' => (float) $l->days_count,
                    'status' => $l->status,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $leaves,
        ]);
    }

    /**
     * Trigger payroll calculation from n8n
     */
    public function triggerCalculation(Request $request)
    {
        $this->authenticate($request);

        $validated = $request->validate([
            'period' => 'required|date_format:Y-m',
            'company_id' => 'required|integer',
            'admin_id' => 'nullable|integer',
            'branch' => 'nullable|string',
            'department' => 'nullable|string',
            'include_pending_transactions' => 'boolean',
        ]);

        // Mock a request object to pass to PayrollController's API method
        $calcRequest = new \App\Http\Requests\Payroll\ProcessPayrollRequest([
            'period' => $validated['period'],
            'branch_id' => $validated['branch'] ?? null,
            'department' => $validated['department'] ?? null,
            'move_pending' => $validated['include_pending_transactions'] ?? false,
        ]);

        // Auth needs to be set if the controller relies on it
        if (!empty($validated['admin_id'])) {
            $admin = User::find($validated['admin_id']);
            if ($admin) {
                auth()->login($admin);
            }
        } else {
            // Fallback to first admin of the company
            $admin = User::where('company_id', $validated['company_id'])
                ->whereHas('roles', function($q) { $q->where('name', 'admin'); })
                ->first();
            if ($admin) {
                auth()->login($admin);
            }
        }

        try {
            $payrollController = new PayrollController();
            $result = $payrollController->processCalculationApi($calcRequest);
            
            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * Approve payroll run
     */
    public function approveRun(Request $request)
    {
        $this->authenticate($request);

        $validated = $request->validate([
            'payroll_run_id' => 'required|exists:payroll_runs,id',
            'admin_id' => 'required|exists:users,id',
        ]);

        $run = PayrollRun::findOrFail($validated['payroll_run_id']);
        $run->approve($validated['admin_id']);

        return response()->json([
            'success' => true,
            'message' => 'Payroll run approved successfully',
        ]);
    }

    /**
     * Send payslips
     */
    public function sendPayslips(Request $request)
    {
        $this->authenticate($request);

        $validated = $request->validate([
            'payroll_run_id' => 'required|exists:payroll_runs,id',
        ]);

        $run = PayrollRun::findOrFail($validated['payroll_run_id']);
        
        if ($run->status !== 'approved') {
            return response()->json(['success' => false, 'message' => 'Run must be approved first'], 400);
        }

        $run->sendPayslips();

        return response()->json([
            'success' => true,
            'message' => 'Payslips sent successfully',
        ]);
    }

    /**
     * Send calculation request from Laravel backend to n8n webhook (Avoids CORS)
     */
    public function triggerN8nCalculation(Request $request)
    {
        $webhookUrl = config('services.n8n.calculate_webhook_url');
        
        $data = $request->all();
        $data['company_id'] = auth()->user()->company_id ?? 1;
        $data['admin_id'] = auth()->id() ?? 1;
        $data['dry_run'] = false;
        
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(5)->post($webhookUrl, $data);
            
            if ($response->successful()) {
                return redirect()->route('admin.payroll.runs')->with('success', 'تم إرسال الطلب بنجاح إلى n8n وجاري الحساب');
            } else {
                return back()->with('error', 'حدث خطأ من جهة n8n: ' . $response->status());
            }
        } catch (\Exception $e) {
            return back()->with('error', 'فشل الاتصال بـ n8n: يرجى التأكد من تشغيل الـ Webhook الخاص بك');
        }
    }

    /**
     * Receive payslips sending result from n8n(Callback)
     */
    public function receiveAutomationResult(Request $request)
    {
        $this->authenticate($request);
        
        // Just log the result for now, or you could save it to a database table like `n8n_automation_logs`
        \Log::info('N8n Payroll Automation Result', $request->all());

        return response()->json([
            'success' => true,
            'message' => 'Result received',
        ]);
    }

    private function countWorkingDaysInRange(Carbon $startDate, Carbon $endDate): int
    {
        $workingDays = 0;
        $current = $startDate->copy()->startOfDay();
        $last = $endDate->copy()->startOfDay();

        while ($current->lte($last)) {
            if (!in_array($current->dayOfWeek, [5, 6], true)) {
                $workingDays++;
            }
            $current->addDay();
        }

        return $workingDays;
    }

    /**
     * Download Payslip PDF for n8n
     */
    public function downloadPayslipPdf(Request $request, $id)
    {
        $this->authenticate($request);

        $payslip = \App\Models\Payslip::with(['payrollRun', 'user'])->findOrFail($id);

        $pdf = \Mccarlosen\LaravelMpdf\Facades\LaravelMpdf::loadView('payroll.payslip-pdf', compact('payslip'));
        
        return $pdf->download("payslip_{$payslip->payslip_number}.pdf");
    }
}
