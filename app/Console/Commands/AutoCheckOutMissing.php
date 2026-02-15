<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\TaskTimeLog;
use App\Models\DocumentLog;
use App\Models\EmployeeDocumentLog;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AutoCheckOutMissing extends Command
{
    protected $signature = 'attendance:auto-checkout 
                            {--force : Force check-out even for today}
                            {--user= : Specific user ID to process}';
    protected $description = 'Automatically check out users who forgot to check out based on their last activity';

    public function handle()
    {
        $targetDate = $this->option('force') ? Carbon::today() : Carbon::yesterday();
        $workEndTime = AttendanceSetting::getValue('work_end_time', '17:00');
        $fullDayHours = (float) AttendanceSetting::getValue('full_day_hours', 8);
        $inactivityThreshold = (int) AttendanceSetting::getValue('inactivity_threshold_minutes', 30);
        
        // Build query
        $query = Attendance::where('date', $targetDate->toDateString())
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time');
        
        if ($this->option('user')) {
            $query->where('user_id', $this->option('user'));
        }
        
        $missingCheckouts = $query->get();
        
        if ($missingCheckouts->isEmpty()) {
            $this->info('No missing check-outs found.');
            return Command::SUCCESS;
        }
        
        $count = 0;
        $this->info("Processing {$missingCheckouts->count()} attendance records...");
        
        foreach ($missingCheckouts as $attendance) {
            $lastActivity = $this->getLastActivity($attendance->user_id, $targetDate);
            
            // Determine check-out time
            if ($lastActivity) {
                // Use last activity + threshold
                $checkOutTime = $lastActivity->copy()->addMinutes($inactivityThreshold);
                $method = 'last_activity';
                $this->info("User {$attendance->user_id}: Last activity at {$lastActivity->format('H:i')}");
            } else {
                // Fallback to work end time
                $checkOutTime = Carbon::parse($targetDate->format('Y-m-d') . ' ' . $workEndTime);
                $method = 'work_end_time';
                $this->warn("User {$attendance->user_id}: No activity found, using work end time");
            }
            
            // Don't set check-out time beyond work end time
            $maxCheckOutTime = Carbon::parse($targetDate->format('Y-m-d') . ' ' . $workEndTime);
            if ($checkOutTime->gt($maxCheckOutTime)) {
                $checkOutTime = $maxCheckOutTime;
            }
            
            // Don't set check-out before check-in
            $checkIn = Carbon::parse($attendance->check_in_time);
            if ($checkOutTime->lte($checkIn)) {
                $this->error("User {$attendance->user_id}: Invalid check-out time, skipping");
                continue;
            }
            
            $attendance->check_out_time = $checkOutTime;
            
            // Calculate total hours
            $totalMinutes = $checkOutTime->diffInMinutes($checkIn);
            $totalHours = $totalMinutes / 60;
            $attendance->total_hours = $totalHours;
            
            // Update status
            if ($totalHours >= $fullDayHours) {
                $attendance->status = 'full_day';
            } else {
                $attendance->status = 'half_day';
            }
            
            $note = "Auto check-out applied (method: {$method})";
            $attendance->notes = ($attendance->notes ? $attendance->notes . ' | ' : '') . $note;
            
            $attendance->save();
            $count++;
        }
        
        $this->info("✓ Auto check-out completed for {$count} attendance records.");
        
        return Command::SUCCESS;
    }
    
    /**
     * Get the last activity timestamp for a user on a specific date
     */
    private function getLastActivity(int $userId, Carbon $date): ?Carbon
    {
        $activities = [];
        
        // Check task time logs
        $lastTaskLog = TaskTimeLog::where('user_id', $userId)
            ->whereDate('ended_at', $date)
            ->orderBy('ended_at', 'desc')
            ->first();
        
        if ($lastTaskLog && $lastTaskLog->ended_at) {
            $activities[] = $lastTaskLog->ended_at;
        }
        
        // Check document logs
        $lastDocLog = DocumentLog::where('user_id', $userId)
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->first();
        
        if ($lastDocLog) {
            $activities[] = $lastDocLog->created_at;
        }
        
        // Check employee document logs
        $lastEmpDocLog = EmployeeDocumentLog::where('user_id', $userId)
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->first();
        
        if ($lastEmpDocLog) {
            $activities[] = $lastEmpDocLog->created_at;
        }
        
        // Check chat messages
        $lastMessage = DB::table('chat_messages')
            ->where('user_id', $userId)
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->first();
        
        if ($lastMessage) {
            $activities[] = Carbon::parse($lastMessage->created_at);
        }
        
        // Return the most recent activity
        if (empty($activities)) {
            return null;
        }
        
        return collect($activities)->max();
    }
}

