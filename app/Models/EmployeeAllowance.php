<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAllowance extends Model
{
    protected $fillable = [
        'employee_salary_id',
        'name',
        'type',
        'amount',
        'is_taxable',
        'is_social_insurance',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_taxable' => 'boolean',
        'is_social_insurance' => 'boolean',
    ];

    public function employeeSalary()
    {
        return $this->belongsTo(EmployeeSalary::class);
    }
}
