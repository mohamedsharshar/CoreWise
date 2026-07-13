<?php

namespace App\Models;


use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Shift extends Model
{


    protected $fillable = [
        'company_id',
        'name',
        'name_en',
        'shift_type',
        'color',
        'start_time',
        'end_time',
        'expected_work_minutes',
        'is_overnight',
        'grace_before',
        'grace_after',
        'attendance_cutoff_minutes',
        'late_grace_time',
        'early_leave_grace_time',
        'break_duration',
        'working_days',
        'is_overtime_allowed',
        'is_active',
    ];

    protected $casts = [
        'working_days' => 'array', // حتى يتعامل لارافل معها كـ Array مباشرة
        'is_overnight' => 'boolean',
        'is_overtime_allowed' => 'boolean',
        'is_active' => 'boolean',
        'start_time' => 'datetime:H:i', // لتسهيل التعامل مع الوقت
        'end_time' => 'datetime:H:i',
    ];

    // علاقة الشيفت بالموظفين (سنستخدمها في الخطوات القادمة)
    public function users()
    {
        return $this->belongsToMany(User::class, 'shift_user')
                    ->withPivot(['start_date', 'end_date', 'is_active'])
                    ->withTimestamps();
    }
}
