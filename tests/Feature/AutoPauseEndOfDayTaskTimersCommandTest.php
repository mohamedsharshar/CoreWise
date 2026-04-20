<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\TaskTimeLog;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class AutoPauseEndOfDayTaskTimersCommandTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_it_auto_pauses_running_timers_at_end_of_day(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 10, 23, 59, 0));

        $user = User::factory()->create();
        $startedAt = now()->copy()->subHours(2);

        $task = Task::create([
            'title' => 'End of day task timer',
            'description' => 'Testing end of day auto pause',
            'assigned_to' => $user->id,
            'assigned_by' => $user->id,
            'status' => 'in_progress',
            'priority' => 'medium',
            'timer_running' => true,
            'timer_started_at' => $startedAt,
            'total_time_seconds' => 300,
            'estimated_hours' => 8,
        ]);

        TaskTimeLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'started_at' => $startedAt,
        ]);

        $this->artisan('tasks:auto-pause-end-of-day', [
            '--chunk' => 50,
        ])->assertExitCode(0);

        $task->refresh();
        $timeLog = TaskTimeLog::where('task_id', $task->id)->latest('id')->firstOrFail();

        $this->assertFalse($task->timer_running);
        $this->assertNull($task->timer_started_at);
        $this->assertSame(300 + (2 * 3600), (int) $task->total_time_seconds);
        $this->assertSame(now()->toDateTimeString(), $timeLog->ended_at?->toDateTimeString());
        $this->assertSame(2 * 3600, (int) $timeLog->duration_seconds);
        $this->assertStringContainsString('Auto-paused at end of day.', (string) $timeLog->note);
    }
}
