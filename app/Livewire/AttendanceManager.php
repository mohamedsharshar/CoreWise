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
    public $completedTasksCount = 0; // Number of completed task logs today
    public $activeTasksCount = 0; // Number of active task timers
    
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
        $completedLogs = TaskTimeLog::where('user_id', $user->id)
            ->whereDate('started_at', $today)
            ->whereNotNull('ended_at')
            ->get();
        
        $this->completedTasksCount = $completedLogs->count();
        $completedLoggedTime = $completedLogs->sum('duration_seconds');
        
        // Add time from active timers (currently running)
        $activeTimerTime = 0;
        $activeLogs = TaskTimeLog::where('user_id', $user->id)
            ->whereDate('started_at', $today)
            ->whereNull('ended_at')
            ->get();
        
        $this->activeTasksCount = $activeLogs->count();
        
        foreach ($activeLogs as $log) {
            if ($log->started_at) {
                $activeTimerTime += $log->started_at->diffInSeconds(now());
            }
        }
        
        $this->todayLoggedTime = $completedLoggedTime + $activeTimerTime;
        
        // Check if can cancel checkout (within 5 minutes)
        if ($this->todayAttendance && $this->todayAttendance->check_out_time) {
            $checkOutTime = Carbon::parse($this->todayAttendance->check_out_time);
            $minutesSinceCheckout = now()->diffInMinutes($checkOutTime);
            $this->canCancelCheckout = $minutesSinceCheckout <= 5;
            $this->minutesRemaining = max(0, 5 - $minutesSinceCheckout);
        } else {
            $this->canCancelCheckout = false;
            $this->minutesRemaining = 0;
        }
    }

    public function checkIn($gpsData = null)
    {
        $user = Auth::user();
        $today = today();
        
        \Log::info('CheckIn called', [
            'gpsData' => $gpsData,
            'gpsData_type' => gettype($gpsData),
            'has_latitude' => $gpsData && isset($gpsData['latitude']),
            'has_longitude' => $gpsData && isset($gpsData['longitude']),
        ]);
        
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
        
        // Get GPS coordinates from parameter
        $locationData = [];
        if ($gpsData && isset($gpsData['latitude']) && isset($gpsData['longitude'])) {
            $latitude = (float) $gpsData['latitude'];
            $longitude = (float) $gpsData['longitude'];
            
            $locationData['check_in_latitude'] = $latitude;
            $locationData['check_in_longitude'] = $longitude;
            
            // Find nearest work location
            $locationResult = \App\Models\WorkLocation::findNearest($latitude, $longitude);
            if ($locationResult['location']) {
                $locationData['work_location_id'] = $locationResult['location']->id;
            }
            
            \Log::info('GPS Check-in', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'location' => $locationResult['location'] ? $locationResult['location']->name : 'None',
                'within_geofence' => $locationResult['within_geofence'],
                'locationData' => $locationData,
            ]);
        } else {
            \Log::warning('GPS data not available for check-in', [
                'gpsData' => $gpsData
            ]);
        }
        
        // Create or update attendance
        $attendanceData = array_merge([
            'check_in_time' => $checkInTime,
            'status' => $status,
            'check_in_ip' => request()->ip(),
        ], $locationData);
        
        \Log::info('Creating attendance with data', $attendanceData);
        
        Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today,
            ],
            $attendanceData
        );
        
        $this->loadAttendance();
        session()->flash('success', __('attendance.check_in_success'));
        $this->dispatch('refreshAttendance');
    }

    public function checkOut($gpsData = null)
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
        
        // Log the raw times for debugging
        \Log::info('Check-out - Raw times', [
            'check_in_time_raw' => $attendance->check_in_time,
            'check_in_time_type' => get_class($attendance->check_in_time),
            'check_out_time_raw' => $checkOutTime,
            'check_out_time_type' => get_class($checkOutTime),
        ]);
        
        // Update check out time
        $attendance->check_out_time = $checkOutTime;
        $attendance->check_out_ip = request()->ip();
        
        // Add GPS coordinates if available
        if ($gpsData && isset($gpsData['latitude']) && isset($gpsData['longitude'])) {
            $attendance->check_out_latitude = (float) $gpsData['latitude'];
            $attendance->check_out_longitude = (float) $gpsData['longitude'];
            
            \Log::info('GPS Check-out', [
                'latitude' => $gpsData['latitude'],
                'longitude' => $gpsData['longitude']
            ]);
        }
        
        // Don't manually calculate - let the model's boot method handle it
        // But we need to set status before save to avoid the boot method overriding it
        // Actually, the boot method calls calculateAttendanceMetrics which sets total_hours
        // So we just need to save and let it calculate
        
        $attendance->save();
        
        // Reload to get the calculated values
        $attendance->refresh();
        
        \Log::info('Check-out calculation', [
            'check_in' => $attendance->check_in_time->toDateTimeString(),
            'check_out' => $attendance->check_out_time->toDateTimeString(),
            'total_hours' => $attendance->total_hours,
        ]);
        
        $this->loadAttendance();
        
        $totalHours = $attendance->total_hours;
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
        
        // Check if within 5 minutes
        $checkOutTime = Carbon::parse($attendance->check_out_time);
        $now = now();
        $minutesSinceCheckout = $now->diffInMinutes($checkOutTime);
        
        if ($minutesSinceCheckout > 5) {
            session()->flash('error', __('attendance.cancel_timeout_exceeded'));
            $this->closeCancelModal();
            return;
        }
        
        // Cancel check out
        $attendance->check_out_time = null;
        $attendance->check_out_ip = null;
        $attendance->check_out_location = null;
        $attendance->total_hours = null;
        
        // Restore status to present or late (not full_day or half_day)
        if ($attendance->status === 'half_day' || $attendance->status === 'full_day') {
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
