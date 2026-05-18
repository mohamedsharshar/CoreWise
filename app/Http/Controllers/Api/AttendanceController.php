<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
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
            'data' => $attendance ? $this->buildAttendancePayload($attendance) : null,
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Attendance::forUser($user->id)->orderByDesc('date');

        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->date('to'));
        }

        $perPage = (int) $request->integer('per_page', 20);
        $records = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $records->getCollection()->map(fn (Attendance $row) => $this->buildAttendancePayload($row)),
            'meta' => [
                'current_page' => $records->currentPage(),
                'last_page' => $records->lastPage(),
                'per_page' => $records->perPage(),
                'total' => $records->total(),
            ],
        ]);
    }

    private function buildAttendancePayload(Attendance $attendance): array
    {
        return [
            'id' => $attendance->id,
            'date' => $attendance->date?->format('Y-m-d'),
            'check_in_time' => $attendance->check_in_time?->format('Y-m-d H:i:s'),
            'check_out_time' => $attendance->check_out_time?->format('Y-m-d H:i:s'),
            'total_hours' => $attendance->total_hours !== null ? (float) $attendance->total_hours : null,
            'status' => $attendance->status,
            'is_late' => (bool) $attendance->is_late,
            'is_absent' => (bool) $attendance->is_absent,
            'is_early_leave' => (bool) $attendance->is_early_leave,
            'has_overtime' => (bool) $attendance->has_overtime,
            'late_minutes' => (int) ($attendance->late_minutes ?? 0),
            'early_leave_minutes' => (int) ($attendance->early_leave_minutes ?? 0),
            'overtime_hours' => $attendance->overtime_hours !== null ? (float) $attendance->overtime_hours : null,
        ];
    }
}
