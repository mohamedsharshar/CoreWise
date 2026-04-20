<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryTemplate extends Model
{
    protected $fillable = [
        'name',
        'job_title',
        'department',
        'country_code',
        'basic_salary',
        'description',
        'is_active',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function allowances()
    {
        return $this->hasMany(SalaryAllowance::class, 'template_id');
    }

    public function deductions()
    {
        return $this->hasMany(SalaryDeduction::class, 'template_id');
    }

    public function employeeSalaries()
    {
        return $this->hasMany(EmployeeSalary::class, 'template_id');
    }
}
