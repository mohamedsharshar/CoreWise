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
        
        // Get recent attendance records (last 30 days) with pagination
        $recentAttendance = Attendance::forUser($user->id)
            ->whereBetween('date', [now()->subDays(30), now()])
            ->orderBy('date', 'desc')
            ->limit(10)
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
                        $activeTimerTime += $log->started_at->diffInSeconds(now());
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
        
        // Validate GPS coordinates if provided
        $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);
        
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
        
        // Validate location if GPS is provided
        $locationData = [];
        $nearestLocation = null;
        $withinGeofence = false;
        
        if ($request->has('latitude') && $request->has('longitude')) {
            $latitude = (float) $request->input('latitude');
            $longitude = (float) $request->input('longitude');
            
            $locationData['check_in_latitude'] = $latitude;
            $locationData['check_in_longitude'] = $longitude;
            
            // Find nearest work location
            $locationResult = \App\Models\WorkLocation::findNearest($latitude, $longitude);
            $nearestLocation = $locationResult['location'];
            $withinGeofence = $locationResult['within_geofence'];
            
            if ($nearestLocation) {
                $locationData['work_location_id'] = $nearestLocation->id;
            }
            
            // Optional: Enforce geo-fence (uncomment to require being within location)
            // if (!$withinGeofence) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => __('attendance.outside_geofence'),
            //         'nearest_location' => $nearestLocation ? $nearestLocation->name : null,
            //         'distance' => round($locationResult['distance']),
            //     ], 400);
            // }
        }
        
        // Create or update attendance
        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today,
            ],
            array_merge([
                'check_in_time' => $checkInTime,
                'status' => $status,
                'check_in_ip' => $request->ip(),
                'check_in_location' => $request->input('location'),
            ], $locationData)
        );
        
        return response()->json([
            'success' => true,
            'message' => __('attendance.check_in_success'),
            'attendance' => $attendance,
            'is_late' => $status === 'late',
            'minutes_late' => max(0, $minutesLate),
            'location_verified' => $withinGeofence,
            'nearest_location' => $nearestLocation ? $nearestLocation->name : null,
        ]);
    }

    /**
     * Check out
     */
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $today = today();
        
        // Validate GPS coordinates if provided
        $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);
        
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
        
        // Add GPS coordinates if provided
        if ($request->has('latitude') && $request->has('longitude')) {
            $attendance->check_out_latitude = (float) $request->input('latitude');
            $attendance->check_out_longitude = (float) $request->input('longitude');
        }
        
        // Calculate total hours
        $checkIn = Carbon::parse($attendance->check_in_time);
        $checkOut = Carbon::parse($checkOutTime);
        $totalMinutes = $checkOut->diffInMinutes($checkIn);
        $totalHours = $totalMinutes / 60;
        $attendance->total_hours = $totalHours;
        
        \Log::info('Check Out Calculation', [
            'check_in' => $checkIn->toDateTimeString(),
            'check_out' => $checkOut->toDateTimeString(),
            'total_minutes' => $totalMinutes,
            'total_hours' => $totalHours,
        ]);
        
        // Update status based on hours worked
        $fullDayHours = (float) AttendanceSetting::getValue('full_day_hours', 8);
        
        if ($totalHours >= $fullDayHours) {
            // 8 hours or more = full day
            $attendance->status = 'full_day';
        } else {
            // Less than 8 hours = half day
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
     * Cancel check out (within 5 minutes)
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
        
        // Check if within 5 minutes
        $checkOutTime = Carbon::parse($attendance->check_out_time);
        $now = now();
        $minutesSinceCheckout = $now->diffInMinutes($checkOutTime);
        
        if ($minutesSinceCheckout > 5) {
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
        
        return response()->json([
            'success' => true,
            'message' => __('attendance.checkout_cancelled'),
            'minutes_remaining' => 5 - $minutesSinceCheckout,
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
        
        // Calculate total logged time for the month
        $totalLoggedSeconds = TaskTimeLog::where('user_id', $userId)
            ->whereBetween('started_at', [$startOfMonth, $endOfMonth])
            ->whereNotNull('ended_at')
            ->sum('duration_seconds');
        
        // Add active timer time if today is in this month
        if (now()->between($startOfMonth, $endOfMonth)) {
            $activeLogs = TaskTimeLog::where('user_id', $userId)
                ->whereDate('started_at', now())
                ->whereNull('ended_at')
                ->get();
            
            foreach ($activeLogs as $log) {
                if ($log->started_at) {
                    $totalLoggedSeconds += $log->started_at->diffInSeconds(now());
                }
            }
        }
        
        $totalLoggedHours = $totalLoggedSeconds / 3600;
        
        // Count present days (present + late + half_day + full_day = attended)
        $presentDays = $attendances->whereIn('status', ['present', 'late', 'half_day', 'full_day'])->count();
        $lateDays = $attendances->where('status', 'late')->count();
        $halfDays = $attendances->where('status', 'half_day')->count();
        $fullDays = $attendances->where('status', 'full_day')->count();
        
        // Calculate bonus hours (hours over 8 per day)
        $fullDayHours = (float) AttendanceSetting::getValue('full_day_hours', 8);
        $bonusHours = 0;
        foreach ($attendances as $attendance) {
            if ($attendance->total_hours && $attendance->total_hours > $fullDayHours) {
                $bonusHours += ($attendance->total_hours - $fullDayHours);
            }
        }
        
        // Calculate new metrics
        $totalLateMinutes = $attendances->sum('late_minutes');
        $totalEarlyLeaveMinutes = $attendances->sum('early_leave_minutes');
        $totalOvertimeHours = $attendances->sum('overtime_hours');
        $lateDaysCount = $attendances->where('is_late', true)->count();
        $earlyLeaveDaysCount = $attendances->where('is_early_leave', true)->count();
        $overtimeDaysCount = $attendances->where('has_overtime', true)->count();
        $absentDaysCount = $attendances->where('is_absent', true)->count();
        
        return [
            'total_days' => $attendances->count(),
            'present_days' => $presentDays,
            'late_days' => $lateDays,
            'absent_days' => $this->calculateAbsentDays($userId, $startOfMonth, $endOfMonth),
            'half_days' => $halfDays,
            'full_days' => $fullDays,
            'total_hours' => round($attendances->sum('total_hours'), 2),
            'average_hours' => round($attendances->avg('total_hours') ?? 0, 2),
            'total_logged_hours' => round($totalLoggedHours, 2),
            'total_logged_seconds' => $totalLoggedSeconds,
            'bonus_hours' => round($bonusHours, 2),
            // New metrics
            'total_late_minutes' => $totalLateMinutes,
            'total_early_leave_minutes' => $totalEarlyLeaveMinutes,
            'total_overtime_hours' => round($totalOvertimeHours, 2),
            'late_days_count' => $lateDaysCount,
            'early_leave_days_count' => $earlyLeaveDaysCount,
            'overtime_days_count' => $overtimeDaysCount,
            'absent_days_count' => $absentDaysCount,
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
            // Skip weekends (Friday & Saturday - Egypt)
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
     * Show all attendance records page
     */
    public function all()
    {
        $user = Auth::user();
        
        // Get all attendance records with pagination
        $attendances = Attendance::forUser($user->id)
            ->orderBy('date', 'desc')
            ->paginate(20);
        
        // Calculate logged time for each attendance record
        foreach ($attendances as $record) {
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
                        $activeTimerTime += $log->started_at->diffInSeconds(now());
                    }
                }
            }
            
            $record->logged_time_seconds = $completedLoggedTime + $activeTimerTime;
        }
        
        return view('attendance.all', compact('attendances'));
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

    /**
     * Manual check-out by HR (for employees who forgot)
     */
    public function manualCheckOut(Request $request)
    {
        // Only HR can do this
        if (!Auth::user()->hasRole('hr')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'check_out_time' => 'required|date_format:Y-m-d H:i:s',
            'notes' => 'nullable|string|max:500',
        ]);

        $attendance = Attendance::findOrFail($request->attendance_id);

        if (!$attendance->check_in_time) {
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

        $checkOutTime = Carbon::parse($request->check_out_time);
        $checkIn = Carbon::parse($attendance->check_in_time);

        // Validate check_out is after check_in
        if ($checkOutTime->lte($checkIn)) {
            return response()->json([
                'success' => false,
                'message' => 'Check-out time must be after check-in time',
            ], 400);
        }

        // Update attendance
        $attendance->check_out_time = $checkOutTime;
        $totalMinutes = $checkOutTime->diffInMinutes($checkIn);
        $totalHours = $totalMinutes / 60;
        $attendance->total_hours = $totalHours;

        // Update status
        $fullDayHours = (float) AttendanceSetting::getValue('full_day_hours', 8);
        if ($totalHours >= $fullDayHours) {
            $attendance->status = 'full_day';
        } else {
            $attendance->status = 'half_day';
        }

        // Add notes
        $hrNote = 'Manual check-out by HR: ' . Auth::user()->name;
        if ($request->notes) {
            $hrNote .= ' - ' . $request->notes;
        }
        $attendance->notes = ($attendance->notes ? $attendance->notes . ' | ' : '') . $hrNote;

        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Check-out time updated successfully',
            'attendance' => $attendance,
        ]);
    }

    /**
     * Update check-out time by HR
     */
    public function updateCheckOut(Request $request)
    {
        // Only HR can do this
        if (!Auth::user()->hasRole('hr')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'check_out_time' => 'required|date_format:Y-m-d H:i:s',
            'notes' => 'nullable|string|max:500',
        ]);

        $attendance = Attendance::findOrFail($request->attendance_id);

        if (!$attendance->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => __('attendance.not_checked_in'),
            ], 400);
        }

        $checkOutTime = Carbon::parse($request->check_out_time);
        $checkIn = Carbon::parse($attendance->check_in_time);

        // Validate check_out is after check_in
        if ($checkOutTime->lte($checkIn)) {
            return response()->json([
                'success' => false,
                'message' => 'Check-out time must be after check-in time',
            ], 400);
        }

        // Update attendance
        $attendance->check_out_time = $checkOutTime;
        $totalMinutes = $checkOutTime->diffInMinutes($checkIn);
        $totalHours = $totalMinutes / 60;
        $attendance->total_hours = $totalHours;

        // Update status
        $fullDayHours = (float) AttendanceSetting::getValue('full_day_hours', 8);
        if ($totalHours >= $fullDayHours) {
            $attendance->status = 'full_day';
        } else {
            $attendance->status = 'half_day';
        }

        // Add notes
        $hrNote = 'Check-out time updated by HR: ' . Auth::user()->name;
        if ($request->notes) {
            $hrNote .= ' - ' . $request->notes;
        }
        $attendance->notes = ($attendance->notes ? $attendance->notes . ' | ' : '') . $hrNote;

        $attendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Check-out time updated successfully',
            'attendance' => $attendance,
        ]);
    }

    /**
     * Get last activity for a user on a specific date (for HR)
     */
    public function getLastActivity(Request $request)
    {
        // Only HR can do this
        if (!Auth::user()->hasRole('hr')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
        ]);

        $userId = $request->user_id;
        $date = Carbon::parse($request->date);
        $activities = [];

        // Check task time logs
        $taskLogs = \App\Models\TaskTimeLog::where('user_id', $userId)
            ->whereDate('ended_at', $date)
            ->orderBy('ended_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                return [
                    'type' => 'task',
                    'time' => $log->ended_at,
                    'description' => 'Task: ' . ($log->task->title ?? 'N/A'),
                ];
            });

        // Check document logs
        $docLogs = \App\Models\DocumentLog::where('user_id', $userId)
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                return [
                    'type' => 'document',
                    'time' => $log->created_at,
                    'description' => 'Document: ' . $log->action,
                ];
            });

        // Check employee document logs
        $empDocLogs = \App\Models\EmployeeDocumentLog::where('user_id', $userId)
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                return [
                    'type' => 'employee_document',
                    'time' => $log->created_at,
                    'description' => 'Employee Document: ' . $log->action,
                ];
            });

        // Check chat messages
        $chatLogs = \App\Models\ChatMessage::where('user_id', $userId)
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                return [
                    'type' => 'chat',
                    'time' => $log->created_at,
                    'description' => 'Chat message sent',
                ];
            });

        // Merge and sort all activities
        $allActivities = collect()
            ->merge($taskLogs)
            ->merge($docLogs)
            ->merge($empDocLogs)
            ->merge($chatLogs)
            ->sortByDesc('time')
            ->take(10)
            ->values();

        $lastActivity = $allActivities->first();

        return response()->json([
            'success' => true,
            'last_activity' => $lastActivity,
            'recent_activities' => $allActivities,
            'suggested_checkout' => $lastActivity 
                ? Carbon::parse($lastActivity['time'])->addMinutes(30)->format('Y-m-d H:i:s')
                : null,
        ]);
    }
}

