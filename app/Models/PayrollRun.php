<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payslip> $payslips
 * @property-read \App\Models\User|null $approver
 * @property-read \App\Models\User|null $calculator
 */
class PayrollRun extends Model
{
    protected $fillable = [
        'period',
        'branch',
        'department',
        'start_date',
        'end_date',
        'payment_date',
        'status',
        'include_pending_transactions',
        'move_pending_to_next_month',
        'total_gross',
        'total_net',
        'total_tax',
        'total_insurance',
        'employee_count',
        'approved_by',
        'approved_at',
        'calculated_by',
        'calculated_at',
        'notes',
        'calculation_summary',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'payment_date' => 'date',
        'include_pending_transactions' => 'boolean',
        'move_pending_to_next_month' => 'boolean',
        'approved_at' => 'datetime',
        'calculated_at' => 'datetime',
        'total_gross' => 'decimal:2',
        'total_net' => 'decimal:2',
        'total_tax' => 'decimal:2',
        'total_insurance' => 'decimal:2',
        'calculation_summary' => 'array',
    ];

    public function payslips(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Payslip::class);
    }

    public function approver(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function calculator()
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }

    public function financialTransactions()
    {
        return $this->hasMany(FinancialTransaction::class);
    }

    public function overtimeRecords()
    {
        return $this->hasMany(OvertimeRecord::class);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function approve($userId)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $userId,
            'approved_at' => now(),
        ]);

        $webhookUrl = config('services.n8n.payroll_webhook_url');

        if ($webhookUrl) {
            $this->loadMissing('payslips.user');
            try {
                \Illuminate\Support\Facades\Http::post($webhookUrl, [
                    'payroll_run_id' => $this->id,
                    'period' => $this->period,
                    'company_name' => config('app.name', 'CoreWise'),
                    'laravel_base_url' => url('/'),
                    'api_token' => config('services.n8n.automation_token'),
                    'hr_email' => auth()->user()->email ?? 'hr@corewise.com',
                    'employees' => $this->payslips->map(function ($payslip) {
                        return [
                            'id' => $payslip->id,
                            'name' => $payslip->user->name ?? null,
                            'email' => $payslip->user->email ?? null,
                            'payslip_url' => "/webhook/payroll/payslip/{$payslip->id}/pdf",
                            'net_salary' => $payslip->net_salary,
                        ];
                    })->toArray(),
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to trigger payroll-approved webhook: ' . $e->getMessage());
            }
        }
    }

    public function sendPayslips()
    {
        $webhookUrl = config('services.n8n.payroll_webhook_url');

        if ($webhookUrl) {
            $this->loadMissing('payslips.user');
            // Already handled by webhook in approve(), but keep here if triggered manually
            \Illuminate\Support\Facades\Http::post($webhookUrl, [
                'payroll_run_id' => $this->id,
                'period' => $this->period,
                'company_name' => config('app.name', 'CoreWise'),
                'laravel_base_url' => url('/'),
                'api_token' => config('services.n8n.automation_token'),
                'hr_email' => auth()->user()->email ?? 'hr@corewise.com',
                'employees' => $this->payslips->map(function ($payslip) {
                    return [
                        'id' => $payslip->id,
                        'name' => $payslip->user->name ?? null,
                        'email' => $payslip->user->email ?? null,
                        'payslip_url' => "/webhook/payroll/payslip/{$payslip->id}/pdf",
                        'net_salary' => $payslip->net_salary,
                    ];
                })->toArray(),
            ]);
            return;
        }

        foreach ($this->payslips as $payslip) {
            $payslip->send();
        }
    }



    public function buildAccountingSummary(): array
    {
        $payslips = $this->relationLoaded('payslips')
            ? $this->payslips
            : $this->payslips()->get();

        $components = [
            'basic_salaries' => round((float) $payslips->sum('basic_salary'), 2),
            'allowances' => round((float) $payslips->sum('total_allowances'), 2),
            'bonuses' => round((float) $payslips->sum('total_bonuses'), 2),
            'penalties' => round((float) $payslips->sum('total_penalties'), 2),
            'other_deductions' => round((float) $payslips->sum('total_deductions'), 2),
            'tax' => round((float) $payslips->sum('income_tax'), 2),
            'insurance' => round((float) $payslips->sum('social_insurance'), 2),
            'net' => round((float) $payslips->sum('net_salary'), 2),
        ];

        $salaryExpense = round((float) $payslips->sum('gross_salary'), 2);

        $entries = [
            [
                'account' => 'Salaries & Benefits Expense',
                'type' => 'debit',
                'amount' => $salaryExpense,
            ],
            [
                'account' => 'Payroll Payable',
                'type' => 'credit',
                'amount' => $components['net'],
            ],
            [
                'account' => 'Income Tax Payable',
                'type' => 'credit',
                'amount' => $components['tax'],
            ],
            [
                'account' => 'Social Insurance Payable',
                'type' => 'credit',
                'amount' => $components['insurance'],
            ],
        ];

        if ($components['other_deductions'] > 0) {
            $entries[] = [
                'account' => 'Other Deductions Payable',
                'type' => 'credit',
                'amount' => $components['other_deductions'],
            ];
        }

        $totalDebit = round((float) collect($entries)->where('type', 'debit')->sum('amount'), 2);
        $totalCredit = round((float) collect($entries)->where('type', 'credit')->sum('amount'), 2);

        return [
            'components' => $components,
            'accounting_entries' => $entries,
            'totals' => [
                'debit' => $totalDebit,
                'credit' => $totalCredit,
                'is_balanced' => abs($totalDebit - $totalCredit) < 0.01,
            ],
        ];
    }
}
