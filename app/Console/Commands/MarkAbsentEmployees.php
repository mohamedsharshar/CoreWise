<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class MarkAbsentEmployees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:mark-absent';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'تسجيل الموظفين كغائبين بعد انتهاء فترة القبول الخاصة بشيفتاتهم';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
        $todayIndex = $now->dayOfWeek;
        $todayDate = $now->toDateString();

        // استدعاء كل الموظفين مع شيفتهم الحالي
        $employees = User::with('shifts')->get();

        foreach ($employees as $employee) {
            $shift = $employee->currentShift()->first();
            
            // إذا لم يكن لديه شيفت، تخطى
            if (!$shift) continue;

            // إذا كان اليوم ليس من أيام عمله، تخطى
            if ($shift->working_days && !in_array($todayIndex, $shift->working_days)) continue;

            // التحقق من وجود تسجيل حضور له اليوم
            $hasAttended = Attendance::where('user_id', $employee->id)
                                     ->where('date', $todayDate)
                                     ->exists();
            
            if ($hasAttended) continue; // حضر بالفعل

            // حساب وقت قطع الحضور (Cut-off)
            $shiftStartTime = Carbon::createFromFormat('H:i', $shift->start_time);
            $cutoffTime = $shiftStartTime->copy()->addMinutes($shift->attendance_cutoff_minutes);

            // لو الوقت الحالي عدى وقت القطع، إذن هو غائب
            if ($now->greaterThan($cutoffTime)) {
                Attendance::create([
                    'user_id' => $employee->id,
                    'shift_id' => $shift->id,
                    'date' => $todayDate,
                    'is_absent' => true,
                    // null values for check_in_time and check_out_time
                ]);
                
                $this->info("تم تسجيل غياب للموظف: {$employee->name}");
            }
        }
    }
}
