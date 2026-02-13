<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\TaskTimeLog;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceManager extends Component
{
    public $todayAttendance;
    public $showCancelModal = false;
    public $canCancelCheckout = false;
    public $minutesRemaining = 0;
    public $todayLoggedTime = 0; // Total seconds logged on tasks today
    
    protected $listeners = [
        'refreshAttendance' => '$refresh',
        'timerStarted' => 'loadAttendance',
        'refreshTasks' => 'loadAttendance',
    ];

    public function mount()
    {
        $this->loadAttendance();
    }

    public function loadAttendance()
    {
        $user = Auth::user();
        $today = today();
        
        $this->todayAttendance = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();
        
        // Calculate today's logged time from tasks (completed logs)
        $completedLoggedTime = TaskTimeLog::where('user_id', $user->id)
            ->whereDate('started_at', $today)
            ->whereNotNull('ended_at')
            ->sum('duration_seconds');
        
        // Add time from active timers (currently running)
        $activeTimerTime = 0;
        $activeLogs = TaskTimeLog::where('user_id', $user->id)
            ->whereDate('started_at', $today)
            ->whereNull('ended_at')
            ->get();
        
        foreach ($activeLogs as $log) {
            if ($log->started_at) {
                $activeTimerTime += now()->diffInSeconds($log->started_at);
            }
        }
        
        $this->todayLoggedTime = $completedLoggedTime + $activeTimerTime;
        
        // Check if can cancel checkout
        if ($this->todayAttendance && $this->todayAttendance->check_out_time) {
            $checkOutTime = Carbon::parse($this->todayAttendance->check_out_time);
            $minutesSinceCheckout = now()->diffInMinutes($checkOutTime);
            $this->canCancelCheckout = $minutesSinceCheckout <= 30;
            $this->minutesRemaining = max(0, 30 - $minutesSinceCheckout);
        } else {
            $this->canCancelCheckout = false;
            $this->minutesRemaining = 0;
        }
    }

    public function checkIn()
    {
        $user = Auth::user();
        $today = today();
        
        // Check if already checked in today
        $existing = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();
        
        if ($existing && $existing->check_in_time) {
            session()->flash('error', __('attendance.already_checked_in'));
            return;
        }
        
        $checkInTime = now();
        $workStartTime = AttendanceSetting::getValue('work_start_time', '09:00');
        $lateThreshold = (int) AttendanceSetting::getValue('late_threshold_minutes', 15);
        
        // Determine status
        $startTime = Carbon::parse($today->format('Y-m-d') . ' ' . $workStartTime);
        $minutesLate = $checkInTime->diffInMinutes($startTime, false);
        $status = $minutesLate > $lateThreshold ? 'late' : 'present';
        
        // Create or update attendance
        Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today,
            ],
            [
                'check_in_time' => $checkInTime,
                'status' => $status,
                'check_in_ip' => request()->ip(),
            ]
        );
        
        $this->loadAttendance();
        session()->flash('success', __('attendance.check_in_success'));
        $this->dispatch('refreshAttendance');
    }

    public function checkOut()
    {
        $user = Auth::user();
        $today = today();
        
        $attendance = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();
        
        if (!$attendance || !$attendance->check_in_time) {
            session()->flash('error', __('attendance.not_checked_in'));
            return;
        }
        
        if ($attendance->check_out_time) {
            session()->flash('error', __('attendance.already_checked_out'));
            return;
        }
        
        $checkOutTime = now();
        
        // Update check out time
        $attendance->check_out_time = $checkOutTime;
        $attendance->check_out_ip = request()->ip();
        
        // Calculate total hours
        $checkIn = Carbon::parse($attendance->check_in_time);
        $checkOut = Carbon::parse($checkOutTime);
        $totalHours = $checkOut->diffInMinutes($checkIn) / 60;
        $attendance->total_hours = $totalHours;
        
        // Update status based on hours worked
        $halfDayHours = (int) AttendanceSetting::getValue('half_day_hours', 4);
        if ($totalHours < $halfDayHours) {
            $attendance->status = 'half_day';
        }
        
        $attendance->save();
        
        $this->loadAttendance();
        
        $hours = floor($totalHours);
        $minutes = round(($totalHours - $hours) * 60);
        session()->flash('success', __('attendance.check_out_success') . " - {$hours}h {$minutes}m");
        $this->dispatch('refreshAttendance');
    }

    public function openCancelModal()
    {
        if (!$this->canCancelCheckout) {
            session()->flash('error', __('attendance.cancel_timeout_exceeded'));
            return;
        }
        
        $this->showCancelModal = true;
    }

    public function closeCancelModal()
    {
        $this->showCancelModal = false;
    }

    public function confirmCancelCheckout()
    {
        $user = Auth::user();
        $today = today();
        
        $attendance = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();
        
        if (!$attendance || !$attendance->check_out_time) {
            session()->flash('error', __('attendance.no_checkout_to_cancel'));
            $this->closeCancelModal();
            return;
        }
        
        // Check if within 30 minutes
        $checkOutTime = Carbon::parse($attendance->check_out_time);
        $now = now();
        $minutesSinceCheckout = $now->diffInMinutes($checkOutTime);
        
        if ($minutesSinceCheckout > 30) {
            session()->flash('error', __('attendance.cancel_timeout_exceeded'));
            $this->closeCancelModal();
            return;
        }
        
        // Cancel check out
        $attendance->check_out_time = null;
        $attendance->check_out_ip = null;
        $attendance->check_out_location = null;
        $attendance->total_hours = null;
        
        // Restore status if it was changed to half_day
        if ($attendance->status === 'half_day') {
            $workStartTime = AttendanceSetting::getValue('work_start_time', '09:00');
            $lateThreshold = (int) AttendanceSetting::getValue('late_threshold_minutes', 15);
            
            $checkInTime = Carbon::parse($attendance->check_in_time);
            $startTime = Carbon::parse($today->format('Y-m-d') . ' ' . $workStartTime);
            $minutesLate = $checkInTime->diffInMinutes($startTime, false);
            $attendance->status = $minutesLate > $lateThreshold ? 'late' : 'present';
        }
        
        $attendance->save();
        
        $this->loadAttendance();
        $this->closeCancelModal();
        session()->flash('success', __('attendance.checkout_cancelled'));
        $this->dispatch('refreshAttendance');
    }

    public function render()
    {
        return view('livewire.attendance-manager');
    }
}
