<?php

namespace Tests\Unit;

use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\Task;
use App\Models\TaskTimeLog;
use App\Models\User;
use Tests\TestCase;

class AttendanceMetricsTest extends TestCase
{
    public function test_attendance_uses_task_logs_when_check_in_is_missing(): void
    {
        $this->configureAttendanceSettings();

        $user = User::factory()->create();
        $task = Task::create([
            'title' => 'Prepare monthly report',
            'assigned_to' => $user->id,
            'assigned_by' => $user->id,
        ]);

        TaskTimeLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'started_at' => '2026-03-19 09:00:00',
            'ended_at' => '2026-03-19 12:00:00',
            'duration_seconds' => 10800,
        ]);

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'date' => '2026-03-19',
        ])->fresh();

        $this->assertSame('partial', $attendance->status);
        $this->assertFalse($attendance->is_absent);
        $this->assertEquals(3.0, (float) $attendance->total_hours);
        $this->assertStringContainsString('Hours calculated from task logs', (string) $attendance->notes);
    }

    public function test_attendance_marks_full_day_and_overtime_from_worked_hours(): void
    {
        $this->configureAttendanceSettings();
        $user = User::factory()->create();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'date' => '2026-03-19',
            'check_in_time' => '2026-03-19 09:00:00',
            'check_out_time' => '2026-03-19 18:30:00',
        ])->fresh();

        $this->assertSame('full_day', $attendance->status);
        $this->assertFalse($attendance->is_late);
        $this->assertTrue($attendance->has_overtime);
        $this->assertEquals(1.5, round((float) $attendance->overtime_hours, 2));
    }

    public function test_format_minutes_as_short_duration_prefers_hours_when_applicable(): void
    {
        $this->assertSame('45m', Attendance::formatMinutesAsShortDuration(45));
        $this->assertSame('6h 15m', Attendance::formatMinutesAsShortDuration(375));
        $this->assertSame('2h', Attendance::formatMinutesAsShortDuration(120));
    }

    private function configureAttendanceSettings(array $overrides = []): void
    {
        $settings = array_merge([
            'work_start_time' => '09:00',
            'work_end_time' => '17:00',
            'late_threshold_minutes' => 15,
            'half_day_hours' => 4,
            'full_day_hours' => 8,
        ], $overrides);

        foreach ($settings as $key => $value) {
            AttendanceSetting::setValue($key, $value);
        }
    }
}
