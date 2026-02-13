<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\LeaveBalance;
use App\Models\TaskTimeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display attendance page
     */
    public function index()
    {
        $user = Auth::user();
        $today = today();
        
        // Get today's attendance
        $todayAttendance = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();
        
        // Get current month statistics
        $monthStats = $this->getMonthStatistics($user->id);
        
        // Get recent attendance records (last 30 days)
        $recentAttendance = Attendance::forUser($user->id)
            ->whereBetween('date', [now()->subDays(30), now()])
            ->orderBy('date', 'desc')
            ->get();
        
        // Calculate logged time for each attendance record
        foreach ($recentAttendance as $record) {
            // Get completed logs
            $completedLoggedTime = TaskTimeLog::where('user_id', $user->id)
                ->whereDate('started_at', $record->date)
                ->whereNotNull('ended_at')
                ->sum('duration_seconds');
            
            // Add time from active timers if it's today
            $activeTimerTime = 0;
            if ($record->date->isToday()) {
                $activeLogs = TaskTimeLog::where('user_id', $user->id)
                    ->whereDate('started_at', $record->date)
                    ->whereNull('ended_at')
                    ->get();
                
                foreach ($activeLogs as $log) {
                    if ($log->started_at) {
                        $activeTimerTime += now()->diffInSeconds($log->started_at);
                    }
                }
            }
            
            $record->logged_time_seconds = $completedLoggedTime + $activeTimerTime;
        }
        
        // Get leave balance
        $leaveBalance = LeaveBalance::getOrCreateForUser($user->id);
        
        // Get settings
        $workStartTime = AttendanceSetting::getValue('work_start_time', '09:00');
        $workEndTime = AttendanceSetting::getValue('work_end_time', '17:00');
        
        return view('attendance.index', compact(
            'todayAttendance',
            'monthStats',
            'recentAttendance',
            'leaveBalance',
            'workStartTime',
            'workEndTime'
        ));
    }

    /**
     * Check in
     */
    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $today = today();
        
        // Check if already checked in today
        $existing = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();
        
        if ($existing && $existing->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => __('attendance.already_checked_in'),
            ], 400);
        }
        
        $checkInTime = now();
        $workStartTime = AttendanceSetting::getValue('work_start_time', '09:00');
        $lateThreshold = (int) AttendanceSetting::getValue('late_threshold_minutes', 15);
        
        // Determine status
        $startTime = Carbon::parse($today->format('Y-m-d') . ' ' . $workStartTime);
        $minutesLate = $checkInTime->diffInMinutes($startTime, false);
        $status = $minutesLate > $lateThreshold ? 'late' : 'present';
        
        // Create or update attendance
        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today,
            ],
            [
                'check_in_time' => $checkInTime,
                'status' => $status,
                'check_in_ip' => $request->ip(),
                'check_in_location' => $request->input('location'),
            ]
        );
        
        return response()->json([
            'success' => true,
            'message' => __('attendance.check_in_success'),
            'attendance' => $attendance,
            'is_late' => $status === 'late',
            'minutes_late' => max(0, $minutesLate),
        ]);
    }

    /**
     * Check out
     */
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $today = today();
        
        $attendance = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();
        
        if (!$attendance || !$attendance->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => __('attendance.not_checked_in'),
            ], 400);
        }
        
        if ($attendance->check_out_time) {
            return response()->json([
                'success' => false,
                'message' => __('attendance.already_checked_out'),
            ], 400);
        }
        
        $checkOutTime = now();
        
        // Update check out time and location
        $attendance->check_out_time = $checkOutTime;
        $attendance->check_out_ip = $request->ip();
        $attendance->check_out_location = $request->input('location');
        
        // Calculate total hours
        $checkIn = Carbon::parse($attendance->check_in_time);
        $checkOut = Carbon::parse($checkOutTime);
        $totalHours = $checkOut->diffInMinutes($checkIn) / 60;
        $attendance->total_hours = $totalHours;
        
        \Log::info('Check Out Calculation', [
            'check_in' => $checkIn->toDateTimeString(),
            'check_out' => $checkOut->toDateTimeString(),
            'total_minutes' => $checkOut->diffInMinutes($checkIn),
            'total_hours' => $totalHours,
        ]);
        
        // Update status based on hours worked
        $halfDayHours = (int) AttendanceSetting::getValue('half_day_hours', 4);
        if ($totalHours < $halfDayHours) {
            $attendance->status = 'half_day';
        }
        
        $attendance->save();
        
        return response()->json([
            'success' => true,
            'message' => __('attendance.check_out_success'),
            'attendance' => $attendance,
            'total_hours' => round($totalHours, 2),
        ]);
    }

    /**
     * Cancel check out (within 30 minutes)
     */
    public function cancelCheckOut(Request $request)
    {
        $user = Auth::user();
        $today = today();
        
        $attendance = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();
        
        if (!$attendance || !$attendance->check_out_time) {
            return response()->json([
                'success' => false,
                'message' => __('attendance.no_checkout_to_cancel'),
            ], 400);
        }
        
        // Check if within 30 minutes
        $checkOutTime = Carbon::parse($attendance->check_out_time);
        $now = now();
        $minutesSinceCheckout = $now->diffInMinutes($checkOutTime);
        
        if ($minutesSinceCheckout > 30) {
            return response()->json([
                'success' => false,
                'message' => __('attendance.cancel_timeout_exceeded'),
            ], 400);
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
        
        return response()->json([
            'success' => true,
            'message' => __('attendance.checkout_cancelled'),
            'minutes_remaining' => 30 - $minutesSinceCheckout,
        ]);
    }

    /**
     * Get month statistics
     */
    private function getMonthStatistics($userId)
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        
        $attendances = Attendance::forUser($userId)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get();
        
        return [
            'total_days' => $attendances->count(),
            'present_days' => $attendances->where('status', 'present')->count(),
            'late_days' => $attendances->where('status', 'late')->count(),
            'absent_days' => $this->calculateAbsentDays($userId, $startOfMonth, $endOfMonth),
            'half_days' => $attendances->where('status', 'half_day')->count(),
            'total_hours' => $attendances->sum('total_hours'),
            'average_hours' => $attendances->avg('total_hours') ?? 0,
        ];
    }

    /**
     * Calculate absent days
     */
    private function calculateAbsentDays($userId, $startDate, $endDate)
    {
        $workingDays = 0;
        $current = $startDate->copy();
        $today = now()->startOfDay();
        
        // Only count days up to yesterday (not including today)
        $countUntil = min($endDate, $today->copy()->subDay());
        
        while ($current <= $countUntil) {
            // Skip weekends (Friday & Saturday for Middle East)
            if (!in_array($current->dayOfWeek, [5, 6])) {
                $workingDays++;
            }
            $current->addDay();
        }
        
        $attendedDays = Attendance::forUser($userId)
            ->whereBetween('date', [$startDate, $countUntil])
            ->count();
        
        return max(0, $workingDays - $attendedDays);
    }

    /**
     * Get attendance history with pagination
     */
    public function history(Request $request)
    {
        $user = Auth::user();
        $perPage = $request->input('per_page', 15);
        
        $attendances = Attendance::forUser($user->id)
            ->orderBy('date', 'desc')
            ->paginate($perPage);
        
        return response()->json([
            'success' => true,
            'attendances' => $attendances->items(),
            'current_page' => $attendances->currentPage(),
            'last_page' => $attendances->lastPage(),
            'total' => $attendances->total(),
        ]);
    }

    /**
     * Submit leave request
     */
    public function submitLeaveRequest(Request $request)
    {
        $request->validate([
            'leave_type' => 'required|in:annual,sick,personal,travel',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10|max:500',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB
        ]);

        $user = Auth::user();
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        
        // Calculate total days
        $totalDays = $startDate->diffInDays($endDate) + 1;
        
        // Get leave balance
        $leaveBalance = LeaveBalance::getOrCreateForUser($user->id);
        
        // Check if user has enough balance
        $remaining = $leaveBalance->getRemaining($request->leave_type);
        if ($remaining < $totalDays) {
            return response()->json([
                'success' => false,
                'message' => __('attendance.insufficient_leave_balance'),
            ], 400);
        }
        
        // Handle file upload
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_attachments', 'public');
        }
        
        // Create leave request
        $leaveRequest = \App\Models\LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type' => $request->leave_type,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'days_count' => $totalDays,
            'total_days' => $totalDays,
            'reason' => $request->reason,
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => __('attendance.leave_request_submitted'),
            'leave_request' => $leaveRequest,
        ]);
    }
}

