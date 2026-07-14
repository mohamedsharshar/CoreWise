<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read \App\Models\PayrollRun|null $payrollRun
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\EmployeeSalary|null $employeeSalary
 */
class Payslip extends Model
{
    protected $fillable = [
        'payroll_run_id',
        'user_id',
        'employee_salary_id',
        'payslip_number',
        'basic_salary',
        'total_allowances',
        'total_deductions',
        'gross_salary',
        'income_tax',
        'social_insurance',
        'net_salary',
        'allowances_breakdown',
        'deductions_breakdown',
        'financial_transactions',
        'working_days',
        'absent_days',
        'late_days',
        'overtime_hours',
        'overtime_amount',
        'total_bonuses',
        'total_penalties',
        'late_deduction',
        'absent_deduction',
        'status',
        'is_approved',
        'is_locked',
        'sent_at',
        'viewed_at',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'income_tax' => 'decimal:2',
        'social_insurance' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'overtime_amount' => 'decimal:2',
        'total_bonuses' => 'decimal:2',
        'total_penalties' => 'decimal:2',
        'late_deduction' => 'decimal:2',
        'absent_deduction' => 'decimal:2',
        'allowances_breakdown' => 'array',
        'deductions_breakdown' => 'array',
        'financial_transactions' => 'array',
        'is_approved' => 'boolean',
        'is_locked' => 'boolean',
        'sent_at' => 'datetime',
        'viewed_at' => 'datetime',
    ];

    public function payrollRun(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function employeeSalary(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(EmployeeSalary::class);
    }

    public function send()
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        // TODO: Send email notification
    }

    public function markAsViewed()
    {
        if (! $this->viewed_at) {
            $this->update(['viewed_at' => now()]);
        }
    }
}
