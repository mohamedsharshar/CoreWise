<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeSalary extends Model
{
    protected $fillable = [
        'user_id',
        'template_id',
        'basic_salary',
        'gross_salary',
        'net_salary',
        'total_allowances',
        'total_deductions',
        'income_tax',
        'social_insurance',
        'currency',
        'payment_method',
        'bank_name',
        'bank_account',
        'iban',
        'effective_date',
        'is_active',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'income_tax' => 'decimal:2',
        'social_insurance' => 'decimal:2',
        'effective_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(SalaryTemplate::class, 'template_id');
    }

    public function allowances()
    {
        return $this->hasMany(EmployeeAllowance::class);
    }

    public function deductions()
    {
        return $this->hasMany(EmployeeDeduction::class);
    }
}
