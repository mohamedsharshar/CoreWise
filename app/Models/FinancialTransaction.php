<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialTransaction extends Model
{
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payrollRun()
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function creator()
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
        return $query->where('type', 'income');
    }

    public function scopeDeduction($query)
    {
        return $query->where('type', 'deduction');
    }
}
