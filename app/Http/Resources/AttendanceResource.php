<?php

namespace App\Http\Resources;

use App\Models\Attendance;
use App\Models\TaskTimeLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Attendance
 */
class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $loggedTimeSeconds = 0;

        if ($this->resource) {
            $loggedTimeSeconds = TaskTimeLog::where('user_id', $this->user_id)
                ->whereDate('started_at', $this->date)
                ->whereNotNull('ended_at')
                ->sum('duration_seconds');

            if ($this->date?->isToday()) {
                $activeLogs = TaskTimeLog::where('user_id', $this->user_id)
                    ->whereDate('started_at', $this->date)
                    ->whereNull('ended_at')
                    ->get();

                foreach ($activeLogs as $log) {
                    if ($log->started_at) {
                        $loggedTimeSeconds += $log->started_at->diffInSeconds(now());
                    }
                }
            }
        }

        $hours = floor($loggedTimeSeconds / 3600);
        $minutes = floor(($loggedTimeSeconds % 3600) / 60);

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'date' => $this->date?->format('Y-m-d'),
            'check_in_time' => $this->check_in_time?->format('Y-m-d H:i:s'),
            'check_out_time' => $this->check_out_time?->format('Y-m-d H:i:s'),
            'total_hours' => $this->total_hours !== null ? (float) $this->total_hours : null,
            'status' => $this->status,
            'is_late' => (bool) $this->is_late,
            'is_absent' => (bool) $this->is_absent,
            'is_early_leave' => (bool) $this->is_early_leave,
            'has_overtime' => (bool) $this->has_overtime,
            'late_minutes' => (int) ($this->late_minutes ?? 0),
            'early_leave_minutes' => (int) ($this->early_leave_minutes ?? 0),
            'overtime_hours' => $this->overtime_hours !== null ? (float) $this->overtime_hours : null,
            'check_in_location' => $this->check_in_location,
            'check_out_location' => $this->check_out_location,
            'work_location_id' => $this->work_location_id,
            'notes' => $this->notes,
            'logged_time_from_tasks' => $loggedTimeSeconds > 0 ? [
                'seconds' => $loggedTimeSeconds,
                'formatted' => "{$hours}h {$minutes}m",
            ] : null,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
