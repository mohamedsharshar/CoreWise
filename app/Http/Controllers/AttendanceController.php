<?php

namespace App\Http\Controllers;

use App\Events\AttendanceChanged;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\LeaveBalance;
use App\Models\TaskTimeLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Display attendance page
     */
    public function index()
    {
        if ($adminRedirect = $this->redirectAdminToAttendanceManagement()) {
            return $adminRedirect;
        }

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
            ->paginate(5, ['*'], 'recent_page');

        // Pre-fetch time logs for the recent attendance dates to avoid N+1 queries
        $attendanceDates = $recentAttendance->pluck('date');
        $minDate = $attendanceDates->min();
        $maxDate = $attendanceDates->max();

        $timeLogs = collect();
        if ($minDate && $maxDate) {
            $timeLogs = TaskTimeLog::where('user_id', $user->id)
                ->whereBetween('started_at', [
                    Carbon::parse($minDate)->startOfDay(), 
                    Carbon::parse($maxDate)->endOfDay()
                ])->get();
        }

        // Calculate logged time for each attendance record
        $recentAttendance->getCollection()->transform(function ($record) use ($timeLogs) {
            $dateString = $record->date->format('Y-m-d');
            
            // Filter logs for this specific date
            $logsForDate = $timeLogs->filter(function($log) use ($dateString) {
                return $log->started_at && $log->started_at->format('Y-m-d') === $dateString;
            });

            // Get completed logs duration
            $completedLoggedTime = $logsForDate->whereNotNull('ended_at')->sum('duration_seconds');

            // Add time from active timers if it's today
            $activeTimerTime = 0;
            if ($record->date->isToday()) {
                $activeLogs = $logsForDate->whereNull('ended_at');
                foreach ($activeLogs as $log) {
                    $activeTimerTime += $log->started_at->diffInSeconds(now());
                }
            }

            $record->logged_time_seconds = $completedLoggedTime + $activeTimerTime;

            return $record;
        });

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
        if ($guardError = $this->ensureRegularAttendanceAccess()) {
            return $guardError;
        }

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
        $shift = $user->currentShift()->first();
        
        if (!$shift) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم تعيين شيفت لك بعد، يرجى مراجعة الـ HR.',
            ], 403);
        }

        $todayIndex = $checkInTime->dayOfWeek; // Sunday = 0
        if ($shift->working_days && !in_array($todayIndex, $shift->working_days)) {
            return response()->json([
                'success' => false,
                'message' => 'اليوم ليس من أيام عملك المحددة في الشيفت.',
            ], 403);
        }

        $shiftStartTime = Carbon::createFromFormat('H:i', $shift->start_time);
        $earliestCheckIn = $shiftStartTime->copy()->subMinutes($shift->grace_before);
        $latestCheckIn = $shiftStartTime->copy()->addMinutes($shift->attendance_cutoff_minutes);

        if ($checkInTime->lessThan($earliestCheckIn)) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكنك تسجيل الحضور مبكراً جداً.',
            ], 403);
        }

        if ($checkInTime->greaterThan($latestCheckIn)) {
            return response()->json([
                'success' => false,
                'message' => 'لقد تجاوزت الوقت المسموح لتسجيل الحضور.',
            ], 403);
        }

        $lateGraceEnd = $shiftStartTime->copy()->addMinutes($shift->late_grace_time);
        $isLate = $checkInTime->greaterThan($lateGraceEnd);
        $minutesLate = $isLate ? $checkInTime->diffInMinutes($shiftStartTime) : 0;

        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today,
            ],
            array_merge([
                'shift_id' => $shift->id,
                'check_in_time' => $checkInTime,
                'check_in_ip' => $request->ip(),
                'check_in_location' => $request->input('location'),
                'is_late' => $isLate,
                'late_minutes' => $minutesLate,
            ], $locationData)
        );

        $attendance->refresh();

        broadcast(new AttendanceChanged($attendance, 'attendance.checked_in', $user->id))->toOthers();

        return response()->json([
            'success' => true,
            'message' => __('attendance.check_in_success'),
            'attendance' => $attendance,
            'is_late' => (bool) $attendance->is_late,
            'minutes_late' => (int) $attendance->late_minutes,
            'location_verified' => $withinGeofence,
            'nearest_location' => $nearestLocation ? $nearestLocation->name : null,
        ]);
    }

    /**
     * Check out
     */
    public function checkOut(Request $request)
    {
        if ($guardError = $this->ensureRegularAttendanceAccess()) {
            return $guardError;
        }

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

        if (! $attendance || ! $attendance->check_in_time) {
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

        $now = now();
        $attendance->check_out_time = $now;
        $attendance->check_out_ip = $request->ip();
        $attendance->check_out_location = $request->input('location');

        // Add GPS coordinates if provided
        if ($request->has('latitude') && $request->has('longitude')) {
            $attendance->check_out_latitude = (float) $request->input('latitude');
            $attendance->check_out_longitude = (float) $request->input('longitude');
        }

        // Shift logic for Check Out
        $shift = $user->currentShift()->first();
        if ($shift) {
            $shiftEndTime = Carbon::createFromFormat('H:i', $shift->end_time);
            if ($shift->is_overnight && $now->format('H:i') < $shift->start_time) {
                $shiftEndTime->addDay();
            }

            // Early Leave
            $earlyLeaveLimit = $shiftEndTime->copy()->subMinutes($shift->early_leave_grace_time);
            $attendance->is_early_leave = $now->lessThan($earlyLeaveLimit);
            $attendance->early_leave_minutes = $attendance->is_early_leave ? $now->diffInMinutes($shiftEndTime) : 0;

            // Overtime
            if ($shift->is_overtime_allowed && $now->greaterThan($shiftEndTime)) {
                $attendance->has_overtime = true;
                $overtimeMinutes = $now->diffInMinutes($shiftEndTime);
                $attendance->overtime_hours = round($overtimeMinutes / 60, 2);
            } else {
                $attendance->has_overtime = false;
                $attendance->overtime_hours = 0;
            }
        }

        $attendance->save();
        $attendance->refresh();

        broadcast(new AttendanceChanged($attendance, 'attendance.checked_out', $user->id))->toOthers();

        return response()->json([
            'success' => true,
            'message' => __('attendance.check_out_success'),
            'attendance' => $attendance,
            'total_hours' => round((float) $attendance->total_hours, 2),
        ]);
    }

    /**
     * Cancel check out
     */
    public function cancelCheckOut(Request $request)
    {
        if ($guardError = $this->ensureRegularAttendanceAccess()) {
            return $guardError;
        }

        $user = Auth::user();
        $today = today();

        $attendance = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();

        if (! $attendance || ! $attendance->check_out_time) {
            return response()->json([
                'success' => false,
                'message' => __('attendance.no_checkout_to_cancel'),
            ], 400);
        }

        // Cancel check out
        $attendance->check_out_time = null;
        $attendance->check_out_ip = null;
        $attendance->check_out_location = null;
        $attendance->total_hours = null;

        $attendance->save();

        $attendance->refresh();
        broadcast(new AttendanceChanged($attendance, 'attendance.updated', $user->id))->toOthers();

        return response()->json([
            'success' => true,
            'message' => __('attendance.checkout_cancelled'),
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
        $presentDays = $attendances->whereIn('status', Attendance::ATTENDED_STATUSES)->count();
        $lateDays = $attendances->where('is_late', true)->count();
        $partialDays = $attendances->where('status', 'partial')->count();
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
        $lateDaysCount = $lateDays;
        $earlyLeaveDaysCount = $attendances->where('is_early_leave', true)->count();
        $overtimeDaysCount = $attendances->where('has_overtime', true)->count();
        $absentDaysCount = $attendances->where('is_absent', true)->count();

        return [
            'total_days' => $attendances->count(),
            'present_days' => $presentDays,
            'late_days' => $lateDays,
            'absent_days' => $this->calculateAbsentDays($userId, $startOfMonth, $endOfMonth),
            'partial_days' => $partialDays,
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
            if (! in_array($current->dayOfWeek, [5, 6])) {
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
        if ($guardError = $this->ensureRegularAttendanceAccess()) {
            return $guardError;
        }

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
        if ($adminRedirect = $this->redirectAdminToAttendanceManagement()) {
            return $adminRedirect;
        }

        $user = Auth::user();

        // Get all attendance records with pagination
        $attendances = Attendance::forUser($user->id)
            ->orderBy('date', 'desc')
            ->paginate(20);

        // Pre-fetch time logs for the given attendances
        $attendanceDates = collect($attendances->items())->pluck('date');
        $minDate = $attendanceDates->min();
        $maxDate = $attendanceDates->max();

        $timeLogs = collect();
        if ($minDate && $maxDate) {
            $timeLogs = TaskTimeLog::where('user_id', $user->id)
                ->whereBetween('started_at', [
                    Carbon::parse($minDate)->startOfDay(), 
                    Carbon::parse($maxDate)->endOfDay()
                ])->get();
        }

        // Calculate logged time for each attendance record
        foreach ($attendances as $record) {
            $dateString = $record->date->format('Y-m-d');
            
            // Filter logs for this specific date
            $logsForDate = $timeLogs->filter(function($log) use ($dateString) {
                return $log->started_at && $log->started_at->format('Y-m-d') === $dateString;
            });

            // Get completed logs
            $completedLoggedTime = $logsForDate->whereNotNull('ended_at')->sum('duration_seconds');

            // Add time from active timers if it's today
            $activeTimerTime = 0;
            if ($record->date->isToday()) {
                $activeLogs = $logsForDate->whereNull('ended_at');

                foreach ($activeLogs as $log) {
                    $activeTimerTime += $log->started_at->diffInSeconds(now());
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
        if ($guardError = $this->ensureRegularAttendanceAccess()) {
            return $guardError;
        }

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
     * Manual check-out by admin (for employees who forgot)
     */
    public function manualCheckOut(Request $request)
    {
        $guardError = $this->ensureAttendanceManagerAccess();
        if ($guardError) {
            return $guardError;
        }

        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'check_out_time' => 'required|date_format:Y-m-d H:i:s',
            'notes' => 'nullable|string|max:500',
        ]);

        $attendance = Attendance::findOrFail($request->attendance_id);

        if (! $this->canManageAttendanceRecord($attendance)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if (! $attendance->check_in_time) {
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

        $attendance->check_out_time = $checkOutTime;
        $hrNote = 'Manual check-out by admin: '.Auth::user()->name;
        if ($request->notes) {
            $hrNote .= ' - '.$request->notes;
        }
        $attendance->notes = ($attendance->notes ? $attendance->notes.' | ' : '').$hrNote;

        $attendance->save();
        $attendance->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Check-out time updated successfully',
            'attendance' => $attendance,
        ]);
    }

    /**
     * Update check-out time by admin
     */
    public function updateCheckOut(Request $request)
    {
        $guardError = $this->ensureAttendanceManagerAccess();
        if ($guardError) {
            return $guardError;
        }

        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'check_out_time' => 'required|date_format:Y-m-d H:i:s',
            'notes' => 'nullable|string|max:500',
        ]);

        $attendance = Attendance::findOrFail($request->attendance_id);

        if (! $this->canManageAttendanceRecord($attendance)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if (! $attendance->check_in_time) {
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

        $attendance->check_out_time = $checkOutTime;
        $hrNote = 'Check-out time updated by admin: '.Auth::user()->name;
        if ($request->notes) {
            $hrNote .= ' - '.$request->notes;
        }
        $attendance->notes = ($attendance->notes ? $attendance->notes.' | ' : '').$hrNote;

        $attendance->save();
        $attendance->refresh();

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
        $guardError = $this->ensureAttendanceManagerAccess();
        if ($guardError) {
            return $guardError;
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
        ]);

        $userId = $request->user_id;
        $date = Carbon::parse($request->date);
        $activities = [];

        $companyId = Auth::user()->company_id;
        $targetUser = \App\Models\User::where('company_id', $companyId)->find($userId);

        if (! $targetUser) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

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
                    'description' => 'Task: '.($log->task->title ?? 'N/A'),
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
                    'description' => 'Document: '.$log->action,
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
                    'description' => 'Employee Document: '.$log->action,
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

    private function ensureAttendanceManagerAccess()
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        return null;
    }

    private function redirectAdminToAttendanceManagement()
    {
        // Keep attendance pages separated:
        // admins can access personal attendance page and management page independently.
        return null;
    }

    private function ensureRegularAttendanceAccess()
    {
        // Allow all authenticated users (including admins) to use personal attendance actions.
        return null;
    }

    private function isAdminUser(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        return $user?->hasRole('admin') ?? false;
    }

    private function canManageAttendanceRecord(Attendance $attendance): bool
    {
        $manager = Auth::user();

        if (! $manager || ! $manager->company_id) {
            return false;
        }

        return $attendance->user()->where('company_id', $manager->company_id)->exists();
    }

    /**
     * Show leave requests management page (Admin/HR)
     */
    public function leaveRequests(Request $request)
    {
        $guardError = $this->ensureAttendanceManagerAccess();
        if ($guardError) {
            return $guardError;
        }

        $companyId = Auth::user()->company_id;
        $status = $request->input('status', 'all');

        $query = \App\Models\LeaveRequest::with('user')
            ->whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            });

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('hr.leave-requests', compact('leaveRequests', 'status'));
    }

    /**
     * Approve leave request
     */
    public function approveLeave($id)
    {
        $guardError = $this->ensureAttendanceManagerAccess();
        if ($guardError) {
            return $guardError;
        }

        $companyId = Auth::user()->company_id;
        $leave = \App\Models\LeaveRequest::whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->findOrFail($id);

        $leave->status = 'approved';
        $leave->save();

        return back()->with('success', 'تمت الموافقة على طلب الإجازة بنجاح.');
    }

    /**
     * Reject leave request
     */
    public function rejectLeave($id, Request $request)
    {
        $guardError = $this->ensureAttendanceManagerAccess();
        if ($guardError) {
            return $guardError;
        }

        $companyId = Auth::user()->company_id;
        $leave = \App\Models\LeaveRequest::whereHas('user', function ($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })->findOrFail($id);

        $leave->status = 'rejected';
        $leave->save();

        return back()->with('success', 'تم رفض طلب الإجازة بنجاح.');
    }
}
