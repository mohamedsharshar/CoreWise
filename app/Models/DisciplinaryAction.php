<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read \App\Models\Company|null $company
 * @property-read \App\Models\User|null $employee
 * @property-read \App\Models\User|null $actionBy
 */
class DisciplinaryAction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'employee_id',
        'action_by',
        'action_type',
        'violation_type',
        'description',
        'status',
        'acknowledged_at',
        'employee_notes',
        'suspension_days',
        'suspension_start_date',
        'suspension_end_date',
        'hr_notes',
        'is_immediate',
    ];

    protected $casts = [
        'acknowledged_at' => 'datetime',
        'suspension_start_date' => 'date',
        'suspension_end_date' => 'date',
        'is_immediate' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function employee(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function actionBy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'action_by');
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public static function actionTypes(): array
    {
        return [
            'verbal_warning' => ['level' => 1, 'label_en' => 'Verbal Warning'],
            'written_warning' => ['level' => 2, 'label_en' => 'Written Warning'],
            'final_warning' => ['level' => 3, 'label_en' => 'Final Warning'],
            'suspension' => ['level' => 4, 'label_en' => 'Suspension'],
            'termination' => ['level' => 5, 'label_en' => 'Termination'],
        ];
    }

    public static function violationTypes(): array
    {
        return [
            'late_attendance' => 'Late Attendance',
            'unauthorized_absence' => 'Unauthorized Absence',
            'misconduct' => 'Misconduct with Colleagues',
            'insubordination' => 'Insubordination',
            'negligence' => 'Negligence of Duties',
            'policy_violation' => 'Company Policy Violation',
            'data_breach' => 'Confidential Data Breach',
            'theft' => 'Theft',
            'fraud' => 'Fraud',
            'harassment' => 'Harassment',
            'attendance_tampering' => 'Attendance Record Tampering',
            'other' => 'Other',
        ];
    }
}
