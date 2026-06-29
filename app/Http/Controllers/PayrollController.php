<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CountryTaxRule;
use App\Models\EmployeeSalary;
use App\Models\FinancialTransaction;
use App\Models\OvertimeRecord;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PayrollController extends Controller
{
    // ==================== HR/Admin Methods ====================

    /**
     * Show employee salaries management page
     */
    public function salaries(Request $request)
    {
        $query = User::where('company_id', auth()->user()->company_id)
            ->with('employeeSalary');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $perPage = $request->get('per_page', 20);
        $employees = $query->orderBy('name')->paginate($perPage);

        return view('hr.payroll.salaries', compact('employees'));
    }

    /**
     * Store employee salary
     */
    public function storeSalary(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'basic_salary' => 'required|numeric|min:0',
                'total_allowances' => 'nullable|numeric|min:0',
                'total_deductions' => 'nullable|numeric|min:0',
                'currency' => 'nullable|string|max:3',
                'payment_method' => 'nullable|string',
                'bank_name' => 'nullable|string',
                'bank_account' => 'nullable|string',
                'iban' => 'nullable|string',
                'effective_date' => 'required|date',
            ]);

            // Calculate gross and net salary
            $basicSalary = $validated['basic_salary'];
            $allowances = $validated['total_allowances'] ?? 0;
            $deductions = $validated['total_deductions'] ?? 0;

            $grossSalary = $basicSalary + $allowances;

            // Calculate tax and insurance (simplified)
            $incomeTax = $this->calculateIncomeTax($grossSalary * 12, 'EG');
            $socialInsurance = $this->calculateSocialInsurance($basicSalary, 'EG');

            $netSalary = $grossSalary - $incomeTax - $socialInsurance - $deductions;

            // Deactivate any currently active salary rows before creating the new one.
            EmployeeSalary::where('user_id', $validated['user_id'])
                ->where('is_active', true)
                ->update(['is_active' => false]);

            // Create new salary
            $salary = EmployeeSalary::create([
                'user_id' => $validated['user_id'],
                'basic_salary' => $basicSalary,
                'gross_salary' => $grossSalary,
                'net_salary' => $netSalary,
                'total_allowances' => $allowances,
                'total_deductions' => $deductions,
                'income_tax' => $incomeTax,
                'social_insurance' => $socialInsurance,
                'currency' => $validated['currency'] ?? 'EGP',
                'payment_method' => $validated['payment_method'] ?? 'bank_transfer',
                'bank_name' => $validated['bank_name'] ?? null,
                'bank_account' => $validated['bank_account'] ?? null,
                'iban' => $validated['iban'] ?? null,
                'effective_date' => $validated['effective_date'],
                'is_active' => true,
            ]);

            return redirect()->back()->with('success', __('payroll.salary_created'));

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Error creating salary: '.$e->getMessage());

            return redirect()->back()->with('error', 'حدث خطأ: '.$e->getMessage())->withInput();
        }
    }

    /**
     * Update employee salary
     */
    public function updateSalary(Request $request, $id)
    {
        $salary = EmployeeSalary::findOrFail($id);

        $validated = $request->validate([
            'basic_salary' => 'required|numeric|min:0',
            'total_allowances' => 'nullable|numeric|min:0',
            'total_deductions' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'payment_method' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'bank_account' => 'nullable|string',
            'iban' => 'nullable|string',
            'effective_date' => 'required|date',
        ]);

        // Calculate gross and net salary
        $basicSalary = $validated['basic_salary'];
        $allowances = $validated['total_allowances'] ?? 0;
        $deductions = $validated['total_deductions'] ?? 0;

        $grossSalary = $basicSalary + $allowances;

        // Calculate tax and insurance
        $incomeTax = $this->calculateIncomeTax($grossSalary * 12, 'EG');
        $socialInsurance = $this->calculateSocialInsurance($basicSalary, 'EG');

        $netSalary = $grossSalary - $incomeTax - $socialInsurance - $deductions;

        $salary->update([
            'basic_salary' => $basicSalary,
            'gross_salary' => $grossSalary,
            'net_salary' => $netSalary,
            'total_allowances' => $allowances,
            'total_deductions' => $deductions,
            'income_tax' => $incomeTax,
            'social_insurance' => $socialInsurance,
            'currency' => $validated['currency'] ?? 'EGP',
            'payment_method' => $validated['payment_method'] ?? 'bank_transfer',
            'bank_name' => $validated['bank_name'] ?? null,
            'bank_account' => $validated['bank_account'] ?? null,
            'iban' => $validated['iban'] ?? null,
            'effective_date' => $validated['effective_date'],
        ]);

        return redirect()->back()->with('success', __('payroll.salary_updated'));
    }

    /**
     * Delete employee salary
     */
    public function deleteSalary($id)
    {
        $salary = EmployeeSalary::findOrFail($id);
        $salary->delete();

        return redirect()->back()->with('success', __('payroll.salary_deleted'));
    }

    /**
     * Show financial transactions management page
     */
    public function transactions(Request $request)
    {
        $query = FinancialTransaction::with(['user', 'creator', 'payrollRun']);

        // Filters
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('month')) {
            $query->whereMonth('effective_date', Carbon::parse($request->month)->month);
            $query->whereYear('effective_date', Carbon::parse($request->month)->year);
        }

        $perPage = $request->get('per_page', 20);
        $transactions = $query->latest()->paginate($perPage);

        $employees = User::where('company_id', auth()->user()->company_id)
            ->orderBy('name')
            ->get();

        return view('hr.payroll.transactions', compact('transactions', 'employees'));
    }

    /**
     * Store new financial transaction
     */
    public function storeTransaction(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:income,allowance,bonus,deduction,penalty',
            'category' => 'required|string|max:100',
            'name' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'effective_date' => 'required|date',
            'is_recurring' => 'boolean',
            'is_taxable' => 'boolean',
            'is_social_insurance' => 'boolean',
        ]);

        $validated['type'] = strtolower((string) $validated['type']);
        $validated['name'] = $validated['name'] ?: $validated['category'];

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'approved';
        $validated['calculation_type'] = 'inside_payroll';
        $validated['source'] = 'manual';

        FinancialTransaction::create($validated);

        return redirect()->back()->with('success', __('payroll.transaction_created'));
    }

    /**
     * Update financial transaction
     */
    public function updateTransaction(Request $request, $id)
    {
        $transaction = FinancialTransaction::findOrFail($id);

        $validated = $request->validate([
            'type' => 'nullable|in:income,allowance,bonus,deduction,penalty',
            'category' => 'nullable|string|max:100',
            'name' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'effective_date' => 'required|date',
            'is_taxable' => 'boolean',
            'is_social_insurance' => 'boolean',
        ]);

        $transaction->update($validated);

        return redirect()->back()->with('success', __('payroll.transaction_updated'));
    }

    /**
     * Delete financial transaction
     */
    public function deleteTransaction($id)
    {
        $transaction = FinancialTransaction::findOrFail($id);

        if ($transaction->payroll_run_id) {
            return redirect()->back()->with('error', __('payroll.cannot_delete_processed'));
        }

        $transaction->delete();

        return redirect()->back()->with('success', __('payroll.transaction_deleted'));
    }

    /**
     * Show overtime management page
     */
    public function overtime(Request $request)
    {
        $query = OvertimeRecord::with(['user', 'creator', 'approver']);

        // Filters
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('month')) {
            $query->whereMonth('overtime_date', Carbon::parse($request->month)->month);
            $query->whereYear('overtime_date', Carbon::parse($request->month)->year);
        }

        $perPage = $request->get('per_page', 20);
        $overtimes = $query->latest('overtime_date')->paginate($perPage);

        $employees = User::where('company_id', auth()->user()->company_id)
            ->with('employeeSalary')
            ->orderBy('name')
            ->get();

        return view('hr.payroll.overtime', compact('overtimes', 'employees'));
    }

    /**
     * Store overtime record
     */
    public function storeOvertime(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'overtime_date' => 'required|date',
            'hours' => 'required|numeric|min:0',
            'overtime_type' => 'required|in:regular,weekend,holiday',
            'hourly_rate' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'approved';
        $validated['approved_by'] = auth()->id();
        $validated['approved_at'] = now();
        $validated['total_amount'] = $validated['hours'] * $validated['hourly_rate'];

        OvertimeRecord::create($validated);

        return redirect()->back()->with('success', __('payroll.overtime_created'));
    }

    /**
     * Store batch overtime records
     */
    public function storeBatchOvertime(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'overtime_date' => 'required|date',
            'hours' => 'required|numeric|min:0',
            'overtime_type' => 'required|in:regular,weekend,holiday',
            'hourly_rate' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
        ]);

        $totalAmount = $validated['hours'] * $validated['hourly_rate'];

        foreach ($validated['user_ids'] as $userId) {
            OvertimeRecord::create([
                'user_id' => $userId,
                'overtime_date' => $validated['overtime_date'],
                'hours' => $validated['hours'],
                'overtime_type' => $validated['overtime_type'],
                'hourly_rate' => $validated['hourly_rate'],
                'total_amount' => $totalAmount,
                'reason' => $validated['reason'] ?? null,
                'created_by' => auth()->id(),
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', __('payroll.batch_overtime_created'));
    }

    /**
     * Update overtime record
     */
    public function updateOvertime(Request $request, $id)
    {
        $overtime = OvertimeRecord::findOrFail($id);

        if ($overtime->payroll_run_id) {
            return redirect()->back()->with('error', __('payroll.cannot_edit_processed'));
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'overtime_date' => 'required|date',
            'hours' => 'required|numeric|min:0',
            'overtime_type' => 'required|in:regular,weekend,holiday',
            'hourly_rate' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
        ]);

        $overtime->update($validated);
        $overtime->calculateAmount();
        $overtime->save();

        return redirect()->back()->with('success', __('payroll.overtime_updated'));
    }

    /**
     * Delete overtime record
     */
    public function deleteOvertime($id)
    {
        $overtime = OvertimeRecord::findOrFail($id);

        if ($overtime->payroll_run_id) {
            return redirect()->back()->with('error', __('payroll.cannot_delete_processed'));
        }

        $overtime->delete();

        return redirect()->back()->with('success', __('payroll.overtime_deleted'));
    }

    /**
     * Show calculate payroll page
     */
    public function calculate()
    {
        $employees = User::where('company_id', auth()->user()->company_id)
            ->with('employeeSalary')
            ->orderBy('name')
            ->get();

        $pendingTransactions = FinancialTransaction::where('status', 'pending')
            ->with('user')
            ->get();

        return view('hr.payroll.calculate', compact('employees', 'pendingTransactions'));
    }

    /**
     * Process payroll calculation
     */
    public function processCalculation(Request $request)
    {
        $validated = $request->validate([
            'period' => 'required|date_format:Y-m',
            'branch_id' => 'nullable|exists:branches,id',
            'department' => 'nullable|string',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
            'move_pending' => 'boolean',
        ]);

        $period = $validated['period'];
        $startDate = Carbon::parse($period)->startOfMonth();
        $endDate = Carbon::parse($period)->endOfMonth();

        // Create payroll run
        $payrollRun = PayrollRun::create([
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_date' => $endDate->copy()->addDay(),
            'status' => 'draft',
            'branch' => $validated['branch_id'] ?? null,
            'department' => $validated['department'] ?? null,
        ]);

        // Get employees
        $query = User::whereHas('employeeSalary', function ($q) {
                $q->where('is_active', true);
            });

        if (!auth()->user()->hasRole('super-admin')) {
            $query->where('company_id', auth()->user()->company_id);
        }

        if (! empty($validated['user_ids'])) {
            $query->whereIn('id', $validated['user_ids']);
        }

        if (! empty($validated['branch_id'])) {
            $query->where('branch_id', $validated['branch_id']);
        }

        if (! empty($validated['department'])) {
            $query->where('department', $validated['department']);
        }

        $employees = $query->with([
            'employeeSalary',
            'attendances' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate]);
            },
            'overtimeRecords' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('overtime_date', [$startDate, $endDate])
                  ->where('status', 'approved')
                  ->whereNull('payroll_run_id');
            },
            'financialTransactions' => function ($q) use ($startDate, $endDate) {
                $q->whereMonth('effective_date', $startDate->month)
                  ->whereYear('effective_date', $startDate->year)
                  ->where('status', 'approved')
                  ->whereNull('payroll_run_id');
            }
        ])->get();

        $totalGross = 0;
        $totalNet = 0;
        $totalTax = 0;
        $totalInsurance = 0;

        foreach ($employees as $employee) {
            $payslip = $this->calculateEmployeePayslip($employee, $payrollRun, $startDate, $endDate);

            $totalGross += $payslip->gross_salary;
            $totalNet += $payslip->net_salary;
            $totalTax += $payslip->income_tax;
            $totalInsurance += $payslip->social_insurance;
        }

        // Update payroll run totals
        $payrollRun->update([
            'total_gross' => $totalGross,
            'total_net' => $totalNet,
            'total_tax' => $totalTax,
            'total_insurance' => $totalInsurance,
            'employee_count' => $employees->count(),
            'include_pending_transactions' => (bool) $request->boolean('move_pending'),
            'move_pending_to_next_month' => (bool) $request->boolean('move_pending'),
            'calculated_by' => auth()->id(),
            'calculated_at' => now(),
        ]);

        $payrollRun->load('payslips');
        $payrollRun->update([
            'calculation_summary' => $payrollRun->buildAccountingSummary(),
        ]);

        // Handle pending transactions
        if ($request->move_pending) {
            FinancialTransaction::where('status', 'pending')
                ->update([
                    'effective_date' => $endDate->copy()->addMonth(),
                ]);
        }

        return redirect()->route('admin.payroll.runs.show', $payrollRun->id)
            ->with('success', __('payroll.calculation_completed'));
    }

    /**
     * Process payroll calculation via API
     */
    public function processCalculationApi(Request $request)
    {
        $validated = $request->validate([
            'period' => 'required|date_format:Y-m',
            'branch_id' => 'nullable|exists:branches,id',
            'department' => 'nullable|string',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
            'move_pending' => 'boolean',
        ]);

        $period = $validated['period'];
        $startDate = Carbon::parse($period)->startOfMonth();
        $endDate = Carbon::parse($period)->endOfMonth();

        // Create payroll run
        $payrollRun = PayrollRun::create([
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_date' => $endDate->copy()->addDay(),
            'status' => 'draft',
            'branch' => $validated['branch_id'] ?? null,
            'department' => $validated['department'] ?? null,
        ]);

        // Get employees
        $query = User::whereHas('employeeSalary', function ($q) {
                $q->where('is_active', true);
            });

        if (!auth()->user()->hasRole('super-admin')) {
            $query->where('company_id', auth()->user()->company_id);
        }

        if (! empty($validated['user_ids'])) {
            $query->whereIn('id', $validated['user_ids']);
        }

        if (! empty($validated['branch_id'])) {
            $query->where('branch_id', $validated['branch_id']);
        }

        if (! empty($validated['department'])) {
            $query->where('department', $validated['department']);
        }

        $employees = $query->with([
            'employeeSalary',
            'attendances' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate]);
            },
            'overtimeRecords' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('overtime_date', [$startDate, $endDate])
                  ->where('status', 'approved')
                  ->whereNull('payroll_run_id');
            },
            'financialTransactions' => function ($q) use ($startDate, $endDate) {
                $q->whereMonth('effective_date', $startDate->month)
                  ->whereYear('effective_date', $startDate->year)
                  ->where('status', 'approved')
                  ->whereNull('payroll_run_id');
            }
        ])->get();

        $totalGross = 0;
        $totalNet = 0;
        $totalTax = 0;
        $totalInsurance = 0;

        foreach ($employees as $employee) {
            $payslip = $this->calculateEmployeePayslip($employee, $payrollRun, $startDate, $endDate);

            $totalGross += $payslip->gross_salary;
            $totalNet += $payslip->net_salary;
            $totalTax += $payslip->income_tax;
            $totalInsurance += $payslip->social_insurance;
        }

        // Update payroll run totals
        $payrollRun->update([
            'total_gross' => $totalGross,
            'total_net' => $totalNet,
            'total_tax' => $totalTax,
            'total_insurance' => $totalInsurance,
            'employee_count' => $employees->count(),
            'include_pending_transactions' => (bool) $request->boolean('move_pending'),
            'move_pending_to_next_month' => (bool) $request->boolean('move_pending'),
            'calculated_by' => auth()->id(),
            'calculated_at' => now(),
        ]);

        $payrollRun->load('payslips');
        $accountingSummary = $payrollRun->buildAccountingSummary();
        $payrollRun->update([
            'calculation_summary' => $accountingSummary,
        ]);

        // Handle pending transactions
        if ($request->move_pending) {
            FinancialTransaction::where('status', 'pending')
                ->update([
                    'effective_date' => $endDate->copy()->addMonth(),
                ]);
        }

        return [
            'payroll_run_id' => $payrollRun->id,
            'period' => $payrollRun->period,
            'employee_count' => $payrollRun->employee_count,
            'total_gross' => $payrollRun->total_gross,
            'total_net' => $payrollRun->total_net,
            'accounting_summary' => $accountingSummary
        ];
    }

    /**
     * Calculate individual employee payslip
     */
    private function calculateEmployeePayslip($employee, $payrollRun, $startDate, $endDate)
    {
        // Check if payslip already exists for this employee in this payroll run
        $existingPayslip = Payslip::where('payroll_run_id', $payrollRun->id)
            ->where('user_id', $employee->id)
            ->first();

        if ($existingPayslip) {
            return $existingPayslip;
        }

        $salary = $employee->employeeSalary;

        // Get attendance data from eager loaded relation or query fallback
        $attendances = $employee->relationLoaded('attendances') 
            ? $employee->attendances 
            : Attendance::where('user_id', $employee->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->get();

        $workingDays = $attendances->where('status', 'present')->count();
        $absentDays = $attendances->where('status', 'absent')->count();
        $lateDays = $attendances->where('late_minutes', '>', 0)->count();

        // Calculate overtime from eager loaded relation or query fallback
        $overtimeRecords = $employee->relationLoaded('overtimeRecords')
            ? $employee->overtimeRecords
            : OvertimeRecord::where('user_id', $employee->id)
                ->whereBetween('overtime_date', [$startDate, $endDate])
                ->where('status', 'approved')
                ->whereNull('payroll_run_id')
                ->get();

        $overtimeHours = $overtimeRecords->sum('hours');
        $overtimeAmount = $overtimeRecords->sum('total_amount');

        // Mark overtime as processed
        $overtimeRecords->each(function (OvertimeRecord $record) use ($payrollRun): void {
            $record->update([
                'payroll_run_id' => $payrollRun->id,
            ]);
        });

        // Get financial transactions from eager loaded relation or query fallback
        $transactions = $employee->relationLoaded('financialTransactions')
            ? $employee->financialTransactions
            : FinancialTransaction::where('user_id', $employee->id)
                ->whereMonth('effective_date', $startDate->month)
                ->whereYear('effective_date', $startDate->year)
                ->where('status', 'approved')
                ->whereNull('payroll_run_id')
                ->get();

        $transactionTotals = $this->collectTransactionTotals($transactions);
        $additionalIncome = $transactionTotals['allowance_transactions']
            + $transactionTotals['bonuses']
            + $transactionTotals['other_income'];
        $additionalDeductions = $transactionTotals['penalties']
            + $transactionTotals['other_deductions'];

        // Mark transactions as processed
        $transactions->each(function (FinancialTransaction $transaction) use ($payrollRun): void {
            $transaction->update([
                'payroll_run_id' => $payrollRun->id,
            ]);
        });

        // Calculate deductions from attendance
        $lateDeduction = (float) ($attendances->sum('late_deduction') ?? 0);
        $absentDeduction = (float) ($attendances->sum('absent_deduction') ?? 0);

        // Calculate gross salary
        $basicSalary = (float) $salary->basic_salary;
        $baseAllowances = (float) $salary->total_allowances;
        $baseDeductions = (float) $salary->total_deductions;

        $totalAllowances = $baseAllowances + (float) $overtimeAmount + (float) $additionalIncome;
        $grossSalary = $basicSalary + $totalAllowances;

        // Calculate tax and insurance
        $incomeTax = $this->calculateIncomeTax($grossSalary * 12, $employee->country_code ?? 'EG');
        $socialInsurance = $this->calculateSocialInsurance($basicSalary, $employee->country_code ?? 'EG');

        // Calculate total deductions
        $totalDeductions = $baseDeductions + (float) $additionalDeductions + $lateDeduction + $absentDeduction;

        // Calculate net salary
        $netSalary = $grossSalary - $incomeTax - $socialInsurance - $totalDeductions;

        // Create payslip
        $payslip = Payslip::create([
            'payroll_run_id' => $payrollRun->id,
            'user_id' => $employee->id,
            'employee_salary_id' => $salary->id,
            'payslip_number' => $this->generatePayslipNumber($payrollRun, $employee),
            'basic_salary' => $basicSalary,
            'total_allowances' => $totalAllowances,
            'total_deductions' => $totalDeductions,
            'gross_salary' => $grossSalary,
            'income_tax' => $incomeTax,
            'social_insurance' => $socialInsurance,
            'net_salary' => $netSalary,
            'allowances_breakdown' => [
                'base_allowances' => round($baseAllowances, 2),
                'overtime' => $overtimeAmount,
                'allowance_transactions' => round($transactionTotals['allowance_transactions'], 2),
                'bonuses' => round($transactionTotals['bonuses'], 2),
                'other_income' => round($transactionTotals['other_income'], 2),
                'additional' => round($additionalIncome, 2),
            ],
            'deductions_breakdown' => [
                'base_deductions' => round($baseDeductions, 2),
                'late' => $lateDeduction,
                'absent' => $absentDeduction,
                'penalties' => round($transactionTotals['penalties'], 2),
                'other_deductions' => round($transactionTotals['other_deductions'], 2),
                'additional' => round($additionalDeductions, 2),
            ],
            'financial_transactions' => $transactionTotals['items'],
            'working_days' => $workingDays,
            'absent_days' => $absentDays,
            'late_days' => $lateDays,
            'overtime_hours' => $overtimeHours,
            'overtime_amount' => $overtimeAmount,
            'total_bonuses' => round($transactionTotals['bonuses'], 2),
            'total_penalties' => round($transactionTotals['penalties'], 2),
            'late_deduction' => $lateDeduction,
            'absent_deduction' => $absentDeduction,
            'status' => 'pending',
        ]);

        return $payslip;
    }

    /**
     * Calculate income tax based on country rules
     */
    private function calculateIncomeTax($annualIncome, $countryCode)
    {
        $taxRule = CountryTaxRule::where('country_code', $countryCode)->first();

        if (! $taxRule || ! $taxRule->tax_brackets) {
            return 0;
        }

        $brackets = is_array($taxRule->tax_brackets) ? $taxRule->tax_brackets : json_decode($taxRule->tax_brackets, true);

        if (! is_array($brackets)) {
            return 0;
        }

        $totalTax = 0;

        foreach ($brackets as $bracket) {
            $from = $bracket['from'] ?? 0;
            $to = $bracket['to'] ?? PHP_INT_MAX;
            $rate = $bracket['rate'] ?? 0;

            if ($annualIncome > $from) {
                $taxableAmount = min($annualIncome, $to) - $from;
                $totalTax += $taxableAmount * ($rate / 100);
            }
        }

        return $totalTax / 12; // Monthly tax
    }

    /**
     * Calculate social insurance based on country rules
     */
    private function calculateSocialInsurance($basicSalary, $countryCode)
    {
        $taxRule = CountryTaxRule::where('country_code', $countryCode)->first();

        if (! $taxRule || ! $taxRule->social_insurance_employee) {
            return 0;
        }

        // Egypt has a maximum cap of 10,900
        if ($countryCode === 'EG') {
            $basicSalary = min($basicSalary, 10900);
        }

        return $basicSalary * ($taxRule->social_insurance_employee / 100);
    }

    /**
     * Generate unique payslip number
     */
    private function generatePayslipNumber($payrollRun, $employee)
    {
        // Get the latest payslip number for this period across all runs
        $lastPayslip = Payslip::where('payslip_number', 'like', "PS-{$payrollRun->period}-%")
            ->orderBy('id', 'desc')
            ->first();

        if ($lastPayslip && preg_match('/PS-\d{4}-\d{2}-(\d+)/', $lastPayslip->payslip_number, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            // Start from 1 for the period
            $nextNumber = 1;
        }

        return sprintf(
            'PS-%s-%05d',
            $payrollRun->period,
            $nextNumber
        );
    }

    private function collectTransactionTotals($transactions): array
    {
        $totals = [
            'allowance_transactions' => 0.0,
            'bonuses' => 0.0,
            'other_income' => 0.0,
            'penalties' => 0.0,
            'other_deductions' => 0.0,
            'items' => [],
        ];

        foreach ($transactions as $transaction) {
            $type = $this->normalizeTransactionType((string) $transaction->type);
            $category = $this->normalizeTransactionCategory((string) $transaction->category);
            $amount = round((float) $transaction->amount, 2);

            if (in_array($type, FinancialTransaction::INCOME_TYPES, true)) {
                if ($type === 'bonus' || in_array($category, ['bonus', 'commission'], true)) {
                    $totals['bonuses'] += $amount;
                } elseif ($type === 'allowance' || in_array($category, ['allowance', 'transportation', 'housing', 'food', 'medical', 'education'], true)) {
                    $totals['allowance_transactions'] += $amount;
                } else {
                    $totals['other_income'] += $amount;
                }
            } else {
                if ($type === 'penalty' || in_array($category, ['penalty', 'fine', 'late', 'absent'], true)) {
                    $totals['penalties'] += $amount;
                } else {
                    $totals['other_deductions'] += $amount;
                }
            }

            $totals['items'][] = [
                'id' => $transaction->id,
                'type' => $type,
                'category' => $transaction->category,
                'name' => $transaction->name,
                'amount' => $amount,
                'effective_date' => optional($transaction->effective_date)->toDateString(),
                'is_taxable' => (bool) $transaction->is_taxable,
                'is_social_insurance' => (bool) $transaction->is_social_insurance,
            ];
        }

        $totals['allowance_transactions'] = round($totals['allowance_transactions'], 2);
        $totals['bonuses'] = round($totals['bonuses'], 2);
        $totals['other_income'] = round($totals['other_income'], 2);
        $totals['penalties'] = round($totals['penalties'], 2);
        $totals['other_deductions'] = round($totals['other_deductions'], 2);

        return $totals;
    }

    private function normalizeTransactionType(string $type): string
    {
        $normalized = strtolower(trim($type));

        return in_array($normalized, [...FinancialTransaction::INCOME_TYPES, ...FinancialTransaction::DEDUCTION_TYPES], true)
            ? $normalized
            : 'deduction';
    }

    private function normalizeTransactionCategory(string $category): string
    {
        return strtolower(trim($category));
    }

    /**
     * Show payroll runs list
     */
    public function runs(Request $request)
    {
        $query = PayrollRun::with(['approver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $perPage = $request->get('per_page', 20);
        $runs = $query->latest('period')->paginate($perPage);

        return view('hr.payroll.runs', compact('runs'));
    }

    /**
     * Show single payroll run
     */
    public function showRun($id)
    {
        $run = PayrollRun::with(['payslips.user', 'approver'])->findOrFail($id);

        $accountingSummary = is_array($run->calculation_summary)
            ? $run->calculation_summary
            : $run->buildAccountingSummary();

        return view('hr.payroll.run-detail', compact('run', 'accountingSummary'));
    }

    public function exportAccountingSheet($id)
    {
        $run = PayrollRun::with(['payslips.user'])->findOrFail($id);
        $summary = is_array($run->calculation_summary)
            ? $run->calculation_summary
            : $run->buildAccountingSummary();

        $fileName = 'payroll-register-'.$run->period.'.csv';

        return response()->streamDownload(function () use ($run, $summary): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['Payroll Register', $run->period]);
            fputcsv($handle, ['Start Date', optional($run->start_date)->toDateString()]);
            fputcsv($handle, ['End Date', optional($run->end_date)->toDateString()]);
            fputcsv($handle, ['Payment Date', optional($run->payment_date)->toDateString()]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'Employee Name',
                'Employee ID',
                'Basic Salary',
                'Allowances',
                'Bonuses',
                'Deductions',
                'Income Tax',
                'Social Insurance',
                'Net Salary',
            ]);

            foreach ($run->payslips as $payslip) {
                fputcsv($handle, [
                    $payslip->user?->name,
                    $payslip->user?->employee_id,
                    $payslip->basic_salary,
                    $payslip->total_allowances,
                    $payslip->total_bonuses,
                    $payslip->total_deductions,
                    $payslip->income_tax,
                    $payslip->social_insurance,
                    $payslip->net_salary,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Accounting Entry Type', 'Account', 'Amount']);

            foreach ($summary['accounting_entries'] ?? [] as $entry) {
                fputcsv($handle, [
                    strtoupper((string) ($entry['type'] ?? '')),
                    $entry['account'] ?? '',
                    $entry['amount'] ?? 0,
                ]);
            }

            fputcsv($handle, ['TOTAL DEBIT', '', $summary['totals']['debit'] ?? 0]);
            fputcsv($handle, ['TOTAL CREDIT', '', $summary['totals']['credit'] ?? 0]);

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Approve payroll run
     */
    public function approveRun($id)
    {
        $run = PayrollRun::findOrFail($id);
        $run->approve(auth()->id());

        return redirect()->back()->with('success', __('payroll.run_approved'));
    }

    /**
     * Send payslips to employees
     */
    public function sendPayslips($id)
    {
        $run = PayrollRun::findOrFail($id);

        if ($run->status !== 'approved') {
            return redirect()->back()->with('error', __('payroll.must_approve_first'));
        }

        $run->sendPayslips();

        return redirect()->back()->with('success', __('payroll.payslips_sent'));
    }

    /**
     * Delete payroll run
     */
    public function deleteRun($id)
    {
        $run = PayrollRun::findOrFail($id);

        if ($run->status === 'approved') {
            return redirect()->back()->with('error', __('payroll.cannot_delete_approved'));
        }

        // Reset processed flags
        FinancialTransaction::where('payroll_run_id', $id)
            ->update(['payroll_run_id' => null]);

        OvertimeRecord::where('payroll_run_id', $id)
            ->update(['payroll_run_id' => null]);

        $run->payslips()->delete();
        $run->delete();

        return redirect()->route('admin.payroll.runs')->with('success', __('payroll.run_deleted'));
    }

    // ==================== Employee Methods ====================

    /**
     * Show employee payroll page
     */
    public function myPayroll()
    {
        $salary = auth()->user()->employeeSalary;

        $payslips = Payslip::where('user_id', auth()->id())
            ->with('payrollRun')
            ->latest('created_at')
            ->paginate(12);

        $latestPayslip = Payslip::where('user_id', auth()->id())
            ->with('payrollRun')
            ->latest('created_at')
            ->first();

        if ($latestPayslip) {
            $latestPayslip->markAsViewed();
        }

        // Use latest payslip data if available, otherwise use salary template
        $displayData = $latestPayslip ?? $salary;

        return view('payroll.index', compact('salary', 'payslips', 'latestPayslip', 'displayData'));
    }

    /**
     * Show single payslip
     */
    public function viewPayslip($id)
    {
        $payslip = Payslip::where('user_id', auth()->id())
            ->with(['payrollRun', 'user'])
            ->findOrFail($id);

        $payslip->markAsViewed();

        return view('payroll.payslip', compact('payslip'));
    }
}
