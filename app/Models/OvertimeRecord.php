<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OvertimeRecord extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'hours',
        'overtime_type',
        'hourly_rate',
        'total_amount',
        'description',
        'status',
        'approved_by',
        'approved_at',
        'processed_in_payroll',
        'payroll_run_id',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'hours' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'processed_in_payroll' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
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

    public function calculateAmount()
    {
        $this->total_amount = $this->hours * $this->hourly_rate;
        return $this->total_amount;
    }
}
