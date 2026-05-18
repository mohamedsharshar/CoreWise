<?php

namespace App\Events;

use App\Models\Attendance;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AttendanceChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Attendance $attendance,
        private string $eventName = 'attendance.updated',
        private ?int $targetUserId = null,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('attendance.'.($this->targetUserId ?? $this->attendance->user_id)),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'attendance' => [
                'id' => $this->attendance->id,
                'user_id' => $this->attendance->user_id,
                'date' => $this->attendance->date?->format('Y-m-d'),
                'check_in_time' => $this->attendance->check_in_time?->format('Y-m-d H:i:s'),
                'check_out_time' => $this->attendance->check_out_time?->format('Y-m-d H:i:s'),
                'total_hours' => $this->attendance->total_hours !== null ? (float) $this->attendance->total_hours : null,
                'status' => $this->attendance->status,
                'is_late' => (bool) $this->attendance->is_late,
                'is_absent' => (bool) $this->attendance->is_absent,
                'is_early_leave' => (bool) $this->attendance->is_early_leave,
                'has_overtime' => (bool) $this->attendance->has_overtime,
                'late_minutes' => (int) ($this->attendance->late_minutes ?? 0),
                'early_leave_minutes' => (int) ($this->attendance->early_leave_minutes ?? 0),
                'overtime_hours' => $this->attendance->overtime_hours !== null ? (float) $this->attendance->overtime_hours : null,
            ],
        ];
    }

    public function broadcastAs(): string
    {
        return $this->eventName;
    }
}
