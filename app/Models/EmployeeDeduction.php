<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeDeduction extends Model
{
    protected $fillable = [
        'employee_salary_id',
        'name',
        'type',
        'amount',
        'is_mandatory',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_mandatory' => 'boolean',
    ];

    public function employeeSalary()
    {
        return $this->belongsTo(EmployeeSalary::class);
    }
}
