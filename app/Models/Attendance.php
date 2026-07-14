<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\WorkLocation|null $workLocation
 * @property int|null $logged_time_seconds
 * @property string $status
 * @property int|null $absent_days
 * @property int|null $late_days
 * @property int|null $late_minutes
 */
class Attendance extends Model
{
    public const ATTENDED_STATUSES = ['present', 'late', 'partial', 'half_day', 'full_day'];

    protected $fillable = [
        'user_id',
        'shift_id',
        'date',
        'check_in_time',
        'check_out_time',
        'total_hours',
        'status',
        'check_in_ip',
        'check_out_ip',
        'check_in_location',
        'check_out_location',
        'check_in_latitude',
        'check_in_longitude',
        'check_out_latitude',
        'check_out_longitude',
        'work_location_id',
        'notes',
        'late_minutes',
        'early_leave_minutes',
        'overtime_hours',
        'is_absent',
        'is_late',
        'is_early_leave',
        'has_overtime',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'total_hours' => 'decimal:2',
        'check_in_latitude' => 'decimal:8',
        'check_in_longitude' => 'decimal:8',
        'check_out_latitude' => 'decimal:8',
        'check_out_longitude' => 'decimal:8',
        'overtime_hours' => 'decimal:2',
        'is_absent' => 'boolean',
        'is_late' => 'boolean',
        'is_early_leave' => 'boolean',
        'has_overtime' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workLocation(): BelongsTo
    {
        return $this->belongsTo(WorkLocation::class);
    }

    /**
     * Calculate total hours worked
     */
    /**
     * Calculate total hours worked
     */
    public function calculateTotalHours(): void
    {
        if ($this->check_in_time && $this->check_out_time) {
            // Ensure we're working with Carbon instances
            $checkIn = $this->check_in_time instanceof Carbon
                ? $this->check_in_time
                : Carbon::parse($this->check_in_time);
            $checkOut = $this->check_out_time instanceof Carbon
                ? $this->check_out_time
                : Carbon::parse($this->check_out_time);

            // Calculate difference in minutes (always positive)
            $totalMinutes = $checkIn->diffInMinutes($checkOut, false);

            // Convert to hours with 2 decimal precision
            $this->total_hours = round($totalMinutes / 60, 2);
        } elseif (! $this->check_in_time) {
            // If user forgot to check in, use task hours as fallback
            $taskHours = $this->calculateTaskHours();
            if ($taskHours > 0) {
                $this->total_hours = $taskHours;
                $this->notes = ($this->notes ? $this->notes.' | ' : '').'Hours calculated from task logs (no check-in recorded)';
            }
        }
    }

    /**
     * Calculate total hours from task time logs for the day
     */
    public function calculateTaskHours(): float
    {
        $taskHours = TaskTimeLog::where('user_id', $this->user_id)
            ->whereDate('started_at', $this->date)
            ->sum('duration_seconds');

        return round($taskHours / 3600, 2); // Convert seconds to hours
    }

    /**
     * Calculate all attendance metrics (Rules Engine)
     */
    public function calculateAttendanceMetrics(): void
    {
        // First, always calculate total hours if both times exist
        $this->calculateTotalHours();

        $dayOfWeek = $this->date->dayOfWeek; // 0 = Sunday, 6 = Saturday
        $schedule = $this->resolveScheduleForDate($dayOfWeek);
        $shift = $this->user->currentShift()->first();
        $gracePeriod = $shift && $shift->late_grace_time !== null 
            ? (int) $shift->late_grace_time 
            : (int) AttendanceSetting::getValue('late_threshold_minutes', 15);
            
        $halfDayHours = (float) AttendanceSetting::getValue('half_day_hours', 4);
        $fullDayHours = (float) AttendanceSetting::getValue('full_day_hours', 8);

        if (! $schedule->is_working_day) {
            $this->calculateNonWorkingDayMetrics($halfDayHours, $fullDayHours);

            return;
        }

        $startTimeStr = $schedule->start_time instanceof \Carbon\Carbon ? $schedule->start_time->format('H:i') : $schedule->start_time;
        $endTimeStr = $schedule->end_time instanceof \Carbon\Carbon ? $schedule->end_time->format('H:i') : $schedule->end_time;
        
        // Parse shift times
        $shiftStart = Carbon::parse($this->date->format('Y-m-d').' '.$startTimeStr);
        $shiftEnd = Carbon::parse($this->date->format('Y-m-d').' '.$endTimeStr);

        // Handle overnight shifts
        if ($shiftEnd->lt($shiftStart)) {
            $shiftEnd->addDay();
        }

        // Calculate expected shift hours
        $expectedHours = max(0, $shiftStart->diffInMinutes($shiftEnd, false)) / 60;

        // 1. Check for Absence
        if (! $this->check_in_time) {
            // Check if user has task hours for the day
            $taskHours = $this->calculateTaskHours();

            if ($taskHours > 0) {
                // User forgot to check in but has task hours
                $this->is_absent = false;
                $this->is_late = false;
                $this->is_early_leave = false;
                $this->late_minutes = 0;
                $this->early_leave_minutes = 0;

                // Calculate overtime based on task hours vs expected hours
                if ($taskHours > $expectedHours) {
                    $this->has_overtime = true;
                    $this->overtime_hours = $taskHours - $expectedHours;
                } else {
                    $this->has_overtime = false;
                    $this->overtime_hours = 0;
                }

                // Set status based on task hours
                if ($taskHours >= $fullDayHours) {
                    $this->status = 'full_day';
                } elseif ($taskHours >= $halfDayHours) {
                    $this->status = 'half_day';
                } else {
                    $this->status = 'partial';
                }

                return;
            }

            // No check-in and no task hours = absent
            $this->is_absent = true;
            $this->is_late = false;
            $this->is_early_leave = false;
            $this->has_overtime = false;
            $this->late_minutes = 0;
            $this->early_leave_minutes = 0;
            $this->overtime_hours = 0;
            $this->total_hours = 0;
            $this->status = 'absent';

            return;
        }

        $this->is_absent = false;
        $checkIn = $this->check_in_time instanceof Carbon
            ? $this->check_in_time
            : Carbon::parse($this->check_in_time);

        // 2. Calculate Late Minutes
        // Late minutes = (check_in - shift_start - grace)
        $lateMinutes = max(0, $shiftStart->diffInMinutes($checkIn, false));
        if ($lateMinutes > $gracePeriod) {
            $this->is_late = true;
            $this->late_minutes = $lateMinutes - $gracePeriod;
        } else {
            $this->is_late = false;
            $this->late_minutes = 0;
        }

        // 3. Calculate Early Leave Minutes (only if checked out)
        if ($this->check_out_time) {
            $checkOut = $this->check_out_time instanceof Carbon
                ? $this->check_out_time
                : Carbon::parse($this->check_out_time);

            // Early leave = (shift_end - check_out)
            $earlyLeaveMinutes = max(0, $checkOut->diffInMinutes($shiftEnd, false));
            if ($earlyLeaveMinutes > 0) {
                $this->is_early_leave = true;
                $this->early_leave_minutes = (int) $earlyLeaveMinutes;
            } else {
                $this->is_early_leave = false;
                $this->early_leave_minutes = 0;
            }

            // 4. Calculate Overtime
            // Overtime = total hours worked - expected shift hours
            if ($this->total_hours > $expectedHours) {
                $this->has_overtime = true;
                $this->overtime_hours = $this->total_hours - $expectedHours;
            } else {
                $this->has_overtime = false;
                $this->overtime_hours = 0;
            }

            $this->status = $this->resolveWorkedStatus($halfDayHours, $fullDayHours);
        } else {
            // Not checked out yet
            $this->is_early_leave = false;
            $this->early_leave_minutes = 0;
            $this->has_overtime = false;
            $this->overtime_hours = 0;
            $this->status = $this->is_late ? 'late' : 'present';
        }
    }

    /**
     * Non-working days should not inherit the default "present" status after check-out.
     */
    private function calculateNonWorkingDayMetrics(float $halfDayHours, float $fullDayHours): void
    {
        $this->is_absent = false;
        $this->is_late = false;
        $this->is_early_leave = false;
        $this->has_overtime = false;
        $this->late_minutes = 0;
        $this->early_leave_minutes = 0;
        $this->overtime_hours = 0;

        if (! $this->check_in_time) {
            $taskHours = $this->calculateTaskHours();

            if ($taskHours > 0) {
                $this->total_hours = $taskHours;
                $this->status = $this->resolveWorkedStatus($halfDayHours, $fullDayHours);

                return;
            }

            $this->is_absent = true;
            $this->total_hours = 0;
            $this->status = 'absent';

            return;
        }

        if ($this->check_out_time) {
            $this->status = $this->resolveWorkedStatus($halfDayHours, $fullDayHours);

            return;
        }

        $this->status = 'present';
    }

    /**
     * Flag to skip automatic metrics calculation
     */
    public $skip_metrics = false;

    /**
     * Auto-calculate metrics when checking in or out
     */
    public static function boot()
    {
        parent::boot();

        static::saving(function ($attendance) {
            if (!$attendance->skip_metrics) {
                $attendance->calculateAttendanceMetrics();
            }
        });

        static::saved(function ($attendance) {
            $attendance->syncOvertimeRecord();
        });
    }

    /**
     * Sync calculated overtime to the OvertimeRecord table
     */
    protected function syncOvertimeRecord(): void
    {
        $existingRecord = \App\Models\OvertimeRecord::where('user_id', $this->user_id)
            ->whereDate('overtime_date', $this->date)
            ->first();

        // Skip if record is locked by payroll or already approved by HR
        if ($existingRecord && ($existingRecord->payroll_run_id !== null || $existingRecord->status === 'approved')) {
            return;
        }

        if ($this->has_overtime && $this->overtime_hours > 0) {
            // Get basic salary
            $salary = \App\Models\EmployeeSalary::where('user_id', $this->user_id)
                ->where('is_active', true)
                ->first();
                
            $basicSalary = $salary ? (float) $salary->basic_salary : 0;
            $baseRate = $basicSalary > 0 ? ($basicSalary / 240) : 0;

            // Check if weekend or regular day
            $dayOfWeek = $this->date->dayOfWeek;
            $schedule = $this->resolveScheduleForDate($dayOfWeek);
            $isWeekend = !$schedule->is_working_day;
            
            $overtimeType = $isWeekend ? 'weekend' : 'regular';
            $multiplier = $isWeekend ? 1.5 : 1.0;
            
            $hourlyRate = round($baseRate * $multiplier, 2);
            $totalAmount = round($this->overtime_hours * $hourlyRate, 2);

            $data = [
                'hours' => $this->overtime_hours,
                'overtime_type' => $overtimeType,
                'hourly_rate' => $hourlyRate,
                'total_amount' => $totalAmount,
                'reason' => 'مزامنة تلقائية من سجل الحضور والانصراف (Auto-synced from attendance)',
            ];

            if ($existingRecord) {
                $existingRecord->update($data);
            } else {
                $data['user_id'] = $this->user_id;
                $data['overtime_date'] = $this->date;
                $data['status'] = 'pending';
                $data['created_by'] = auth()->id() ?? $this->user_id;
                
                \App\Models\OvertimeRecord::create($data);
            }
        } else {
            // If no overtime, delete the auto-generated pending record if it exists
            if ($existingRecord && $existingRecord->status === 'pending') {
                $existingRecord->delete();
            }
        }
    }

    /**
     * Check if user is late
     */
    public function isLate(): bool
    {
        if (! $this->check_in_time) {
            return false;
        }

        $workStartTime = AttendanceSetting::getValue('work_start_time', '09:00');
        $lateThreshold = (int) AttendanceSetting::getValue('late_threshold_minutes', 15);

        $checkInTime = Carbon::parse($this->check_in_time);
        $startTime = Carbon::parse($this->date->format('Y-m-d').' '.$workStartTime);

        return max(0, $startTime->diffInMinutes($checkInTime, false)) > $lateThreshold;
    }

    /**
     * Resolve work schedule for the day, falling back to default attendance settings.
     */
    private function resolveScheduleForDate(int $dayOfWeek): WorkSchedule
    {
        $shift = $this->user->currentShift()->first();
        
        if ($shift) {
            $workingDays = is_string($shift->working_days) ? json_decode($shift->working_days, true) : $shift->working_days;
            $workingDays = is_array($workingDays) ? $workingDays : [];
            
            return new WorkSchedule([
                'user_id' => $this->user_id,
                'day_of_week' => $dayOfWeek,
                'start_time' => $shift->start_time,
                'end_time' => $shift->end_time,
                'is_working_day' => in_array($dayOfWeek, $workingDays, true),
            ]);
        }
        
        $schedule = WorkSchedule::where('user_id', $this->user_id)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if ($schedule) {
            return $schedule;
        }

        return new WorkSchedule([
            'user_id' => $this->user_id,
            'day_of_week' => $dayOfWeek,
            'start_time' => AttendanceSetting::getValue('work_start_time', '09:00'),
            'end_time' => AttendanceSetting::getValue('work_end_time', '17:00'),
            'is_working_day' => ! in_array($dayOfWeek, [5, 6], true),
        ]);
    }

    private function resolveWorkedStatus(float $halfDayHours, float $fullDayHours): string
    {
        $totalHours = (float) ($this->total_hours ?? 0);

        if ($totalHours >= $fullDayHours) {
            return 'full_day';
        }

        if ($totalHours >= $halfDayHours) {
            return 'half_day';
        }

        return 'partial';
    }

    public static function formatMinutesAsShortDuration($minutes): string
    {
        $minutes = max(0, (int) round((float) $minutes));
        $hours = intdiv($minutes, 60);
        $remainingMinutes = $minutes % 60;

        if ($hours === 0) {
            return "{$remainingMinutes}m";
        }

        if ($remainingMinutes === 0) {
            return "{$hours}h";
        }

        return "{$hours}h {$remainingMinutes}m";
    }

    /**
     * Scope for today's attendance
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    /**
     * Scope for specific user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope for current month
     */
    public function scopeCurrentMonth($query)
    {
        return $query->whereYear('date', now()->year)
            ->whereMonth('date', now()->month);
    }
}
