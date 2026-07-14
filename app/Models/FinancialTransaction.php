<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\PayrollRun|null $payrollRun
 * @property-read \App\Models\User|null $creator
 */
class FinancialTransaction extends Model
{
    public const INCOME_TYPES = ['income', 'allowance', 'bonus'];

    public const DEDUCTION_TYPES = ['deduction', 'penalty'];

    protected $fillable = [
        'user_id',
        'payroll_run_id',
        'type',
        'category',
        'name',
        'amount',
        'calculation_type',
        'is_taxable',
        'is_social_insurance',
        'is_recurring',
        'status',
        'effective_date',
        'end_date',
        'notes',
        'source',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'end_date' => 'date',
        'is_recurring' => 'boolean',
        'is_taxable' => 'boolean',
        'is_social_insurance' => 'boolean',
        'amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payrollRun(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function creator(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeIncome($query)
    {
        return $query->whereIn('type', self::INCOME_TYPES);
    }

    public function scopeDeduction($query)
    {
        return $query->whereIn('type', self::DEDUCTION_TYPES);
    }

    public function isIncomeType(): bool
    {
        return in_array($this->type, self::INCOME_TYPES, true);
    }

    public function isDeductionType(): bool
    {
        return in_array($this->type, self::DEDUCTION_TYPES, true);
    }
}
