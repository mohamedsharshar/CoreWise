<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use App\Models\User;
use App\Models\TaskTimeLog;
use Carbon\Carbon;

class CalculateMissingAttendance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:calculate-missing {--date= : The date to process (Y-m-d format)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate attendance from task hours for employees who forgot to check in';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $date = $this->option('date') ? Carbon::parse($this->option('date')) : Carbon::yesterday();
        
        $this->info("Processing attendance for: {$date->format('Y-m-d')}");
        
        // Get all users who have task logs but no attendance record for the date
        $usersWithTasks = TaskTimeLog::whereDate('started_at', '=', $date)
            ->select('user_id')
            ->distinct()
            ->pluck('user_id');
        
        $processed = 0;
        $created = 0;
        
        foreach ($usersWithTasks as $userId) {
            // Check if attendance record exists
            $attendance = Attendance::where('user_id', $userId)
                ->whereDate('date', $date)
                ->first();
            
            if (!$attendance) {
                // Create attendance record from task hours
                $attendance = Attendance::create([
                    'user_id' => $userId,
                    'date' => $date,
                    'check_in_time' => null,
                    'check_out_time' => null,
                ]);
                
                $created++;
                $this->info("Created attendance record for user {$userId} with {$attendance->total_hours} hours from tasks");
            } elseif (!$attendance->check_in_time) {
                // Update existing record without check-in
                $attendance->calculateAttendanceMetrics();
                $attendance->save();
                
                $this->info("Updated attendance record for user {$userId} with {$attendance->total_hours} hours from tasks");
            }
            
            $processed++;
        }
        
        $this->info("Processed {$processed} users, created {$created} new attendance records");
        
        return Command::SUCCESS;
    }
}
