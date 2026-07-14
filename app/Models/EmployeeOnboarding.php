<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read \App\Models\Company|null $company
 * @property-read \App\Models\User|null $employee
 * @property-read \App\Models\OnboardingTemplate|null $template
 * @property-read \App\Models\User|null $assigner
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EmployeeOnboardingTask> $tasks
 */
class EmployeeOnboarding extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'employee_id',
        'template_id',
        'type',
        'status',
        'start_date',
        'completed_date',
        'assigned_by',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'completed_date' => 'date',
    ];

    public function company(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function employee(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function template(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(OnboardingTemplate::class, 'template_id');
    }

    public function assigner(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function tasks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EmployeeOnboardingTask::class, 'employee_onboarding_id')->orderBy('order');
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }
}
