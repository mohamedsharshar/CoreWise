<?php

namespace App\Http\Controllers\Api;

use App\Events\AttendanceChanged;
use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\LeaveBalance;
use App\Models\TaskTimeLog;
use App\Models\WorkLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function today(Request $request): JsonResponse
    {
        $user = $request->user();

        $attendance = Attendance::forUser($user->id)
            ->today()
            ->first();

        return response()->json([
            'success' => true,
            'data' => $attendance ? new AttendanceResource($attendance) : null,
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Attendance::forUser($user->id);

        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->date('to'));
        }

        if ($request->filled('status')) {
            $statuses = explode(',', $request->string('status'));
            $query->whereIn('status', $statuses);
        }

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereYear('date', $request->integer('year'))
                ->whereMonth('date', $request->integer('month'));
        } elseif ($request->filled('month')) {
            $query->whereMonth('date', $request->integer('month'))
                ->whereYear('date', now()->year);
        } elseif ($request->filled('year')) {
            $query->whereYear('date', $request->integer('year'));
        }

        $sortField = in_array($request->string('sort_by', 'date'), ['date', 'check_in_time', 'check_out_time', 'total_hours', 'created_at'])
            ? $request->string('sort_by', 'date')
            : 'date';

        $sortDir = $request->string('sort_dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortField, $sortDir);

        $perPage = min((int) $request->integer('per_page', 20), 100);
        $records = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => AttendanceResource::collection($records->getCollection()),
            'meta' => [
                'current_page' => $records->currentPage(),
                'last_page' => $records->lastPage(),
                'per_page' => $records->perPage(),
                'total' => $records->total(),
                'from' => $records->firstItem(),
                'to' => $records->lastItem(),
            ],
        ]);
    }

    public function checkIn(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = today();

        $validated = $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location' => 'nullable|string|max:255',
        ]);

        $existing = Attendance::forUser($user->id)
            ->whereDate('date', $today)
            ->first();

        if ($existing && $existing->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => __('attendance.already_checked_in'),
                'data' => new AttendanceResource($existing),
            ], 422);
        }

        $checkInTime = now();
        $locationData = [];
        $nearestLocation = null;
        $withinGeofence = false;

        if ($request->has('latitude') && $request->has('longitude')) {
            $latitude = (float) $request->input('latitude');
            $longitude = (float) $request->input('longitude');

            $locationData['check_in_latitude'] = $latitude;
            $locationData['check_in_longitude'] = $longitude;

            $locationResult = WorkLocation::findNearest($latitude, $longitude);
            $nearestLocation = $locationResult['location'];
            $withinGeofence = $locationResult['within_geofence'];

            if ($nearestLocation) {
                $locationData['work_location_id'] = $nearestLocation->id;
            }
        }

        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today,
            ],
            array_merge([
                'check_in_time' => $checkInTime,
                'check_in_ip' => $request->ip(),
                'check_in_location' => $request->input('location'),
            ], $locationData)
        );

        $attendance->refresh();

        broadcast(new AttendanceChanged($attendance, 'attendance.checked_in', $user->id))->toOthers();

        return response()->json([
            'success' => true,
            'message' => __('attendance.check_in_success'),
            'data' => new AttendanceResource($attendance),
            'meta' => [
                'is_late' => (bool) $attendance->is_late,
                'minutes_late' => (int) $attendance->late_minutes,
                'location_verified' => $withinGeofence,
                'nearest_location' => $nearestLocation?->name,
            ],
        ]);
    }

    public function checkOut(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = today();

        $validated = $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location' => 'nullable|string|max:255',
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
                'data' => new AttendanceResource($attendance),
            ], 422);
        }

        $attendance->check_out_time = now();
        $attendance->check_out_ip = $request->ip();
        $attendance->check_out_location = $request->input('location');

        if ($request->has('latitude') && $request->has('longitude')) {
            $attendance->check_out_latitude = (float) $request->input('latitude');
            $attendance->check_out_longitude = (float) $request->input('longitude');
        }

        $attendance->save();
        $attendance->refresh();

        broadcast(new AttendanceChanged($attendance, 'attendance.checked_out', $user->id))->toOthers();

        return response()->json([
            'success' => true,
            'message' => __('attendance.check_out_success'),
            'data' => new AttendanceResource($attendance),
            'meta' => [
                'total_hours' => (float) $attendance->total_hours,
            ],
        ]);
    }

    public function cancelCheckOut(Request $request): JsonResponse
    {
        $user = $request->user();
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

        $attendance->check_out_time = null;
        $attendance->check_out_ip = null;
        $attendance->check_out_location = null;
        $attendance->total_hours = null;
        $attendance->save();
        $attendance->refresh();

        return response()->json([
            'success' => true,
            'message' => __('attendance.checkout_cancelled'),
            'data' => new AttendanceResource($attendance),
        ]);
    }

    public function monthlyStats(Request $request): JsonResponse
    {
        $user = $request->user();

        $month = $request->integer('month', now()->month);
        $year = $request->integer('year', now()->year);

        $records = Attendance::forUser($user->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();

        $presentDays = $records->whereIn('status', ['present', 'late', 'full_day'])->count();
        $absentDays = $records->where('is_absent', true)->count();
        $lateDays = $records->where('is_late', true)->count();
        $earlyLeaveDays = $records->where('is_early_leave', true)->count();
        $partialDays = $records->where('status', 'partial')->count();
        $halfDays = $records->where('status', 'half_day')->count();

        $totalSeconds = TaskTimeLog::where('user_id', $user->id)
            ->whereYear('started_at', $year)
            ->whereMonth('started_at', $month)
            ->whereNotNull('ended_at')
            ->sum('duration_seconds');

        $totalHours = $totalSeconds > 0 ? round($totalSeconds / 3600, 2) : 0;

        $expectedWorkDays = now()->setDate($year, $month, 1)->daysInMonth;
        $weekends = 0;
        $startOfMonth = now()->setDate($year, $month, 1);
        for ($d = 1; $d <= $expectedWorkDays; $d++) {
            $date = $startOfMonth->copy()->day($d);
            if ($date->isFriday() || $date->isSaturday()) {
                $weekends++;
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'month' => $month,
                'year' => $year,
                'total_records' => $records->count(),
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'late_days' => $lateDays,
                'early_leave_days' => $earlyLeaveDays,
                'partial_days' => $partialDays,
                'half_days' => $halfDays,
                'total_hours_logged' => $totalHours,
                'expected_work_days' => $expectedWorkDays - $weekends,
            ],
        ]);
    }

    public function leaveBalance(Request $request): JsonResponse
    {
        $user = $request->user();
        $balance = LeaveBalance::getOrCreateForUser($user->id);

        return response()->json([
            'success' => true,
            'data' => [
                'annual' => [
                    'total' => (float) $balance->annual_total,
                    'used' => (float) $balance->annual_used,
                    'remaining' => (float) $balance->getRemaining('annual'),
                ],
                'sick' => [
                    'total' => (float) $balance->sick_total,
                    'used' => (float) $balance->sick_used,
                    'remaining' => (float) $balance->getRemaining('sick'),
                ],
                'personal' => [
                    'total' => (float) $balance->personal_total,
                    'used' => (float) $balance->personal_used,
                    'remaining' => (float) $balance->getRemaining('personal'),
                ],
                'travel' => [
                    'total' => (float) $balance->travel_total,
                    'used' => (float) $balance->travel_used,
                    'remaining' => (float) $balance->getRemaining('travel'),
                ],
                'year' => $balance->year,
            ],
        ]);
    }

    public function settings(Request $request): JsonResponse
    {
        $settings = [
            'work_start_time' => AttendanceSetting::getValue('work_start_time', '09:00'),
            'work_end_time' => AttendanceSetting::getValue('work_end_time', '17:00'),
            'full_day_hours' => (float) AttendanceSetting::getValue('full_day_hours', 8),
            'half_day_hours' => (float) AttendanceSetting::getValue('half_day_hours', 4),
            'late_grace_minutes' => (int) AttendanceSetting::getValue('late_grace_minutes', 15),
            'early_leave_grace_minutes' => (int) AttendanceSetting::getValue('early_leave_grace_minutes', 15),
            'auto_checkout_enabled' => (bool) AttendanceSetting::getValue('auto_checkout_enabled', false),
            'auto_checkout_time' => AttendanceSetting::getValue('auto_checkout_time'),
            'enable_geofence' => (bool) AttendanceSetting::getValue('enable_geofence', false),
            'weekend_days' => ['friday', 'saturday'],
            'timezone' => config('app.timezone'),
            'date_format' => config('app.date_format', 'Y-m-d'),
            'time_format' => 'h:i A',
        ];

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    public function todayInfo(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = today();

        $attendance = Attendance::forUser($user->id)->today()->first();

        $activeTimer = TaskTimeLog::where('user_id', $user->id)
            ->whereDate('started_at', $today)
            ->whereNull('ended_at')
            ->first();

        $completedSeconds = TaskTimeLog::where('user_id', $user->id)
            ->whereDate('started_at', $today)
            ->whereNotNull('ended_at')
            ->sum('duration_seconds');

        $activeSeconds = 0;
        if ($activeTimer && $activeTimer->started_at) {
            $activeSeconds = $activeTimer->started_at->diffInSeconds(now());
        }

        $totalTodaySeconds = $completedSeconds + $activeSeconds;

        return response()->json([
            'success' => true,
            'data' => [
                'attendance' => $attendance ? new AttendanceResource($attendance) : null,
                'active_timer' => $activeTimer ? [
                    'id' => $activeTimer->id,
                    'task_id' => $activeTimer->task_id,
                    'started_at' => $activeTimer->started_at?->format('Y-m-d H:i:s'),
                    'elapsed_seconds' => $activeSeconds,
                ] : null,
                'today_seconds' => $totalTodaySeconds,
                'today_hours_formatted' => $totalTodaySeconds > 0
                    ? floor($totalTodaySeconds / 3600) . 'h ' . floor(($totalTodaySeconds % 3600) / 60) . 'm'
                    : '0h 0m',
            ],
        ]);
    }
}
