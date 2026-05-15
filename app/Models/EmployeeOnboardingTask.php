<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeOnboardingTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_onboarding_id',
        'template_item_id',
        'title',
        'description',
        'is_required',
        'is_completed',
        'completed_at',
        'completed_by',
        'notes',
        'order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function employeeOnboarding()
    {
        return $this->belongsTo(EmployeeOnboarding::class, 'employee_onboarding_id');
    }

    public function templateItem()
    {
        return $this->belongsTo(OnboardingTemplateItem::class, 'template_item_id');
    }

    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
}
