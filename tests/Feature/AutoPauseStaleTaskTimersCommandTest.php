<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\TaskTimeLog;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class AutoPauseStaleTaskTimersCommandTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_it_auto_pauses_stale_running_timers_at_threshold(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 10, 20, 0, 0));

        $user = User::factory()->create();
        $startedAt = now()->copy()->subHours(13);

        $task = $this->createRunningTask($user, $startedAt, [
            'total_time_seconds' => 600,
            'estimated_hours' => 100,
        ]);

        $this->artisan('tasks:auto-pause-stale-timers', [
            '--hours' => 12,
            '--chunk' => 50,
        ])->assertExitCode(0);

        $task->refresh();
        $timeLog = TaskTimeLog::where('task_id', $task->id)->latest('id')->firstOrFail();

        $expectedStoppedAt = $startedAt->copy()->addHours(12);

        $this->assertFalse($task->timer_running);
        $this->assertNull($task->timer_started_at);
        $this->assertSame(600 + (12 * 3600), (int) $task->total_time_seconds);
        $this->assertSame($expectedStoppedAt->toDateTimeString(), $timeLog->ended_at?->toDateTimeString());
        $this->assertSame(12 * 3600, (int) $timeLog->duration_seconds);
        $this->assertStringContainsString('Auto-paused after max continuous timer session.', (string) $timeLog->note);
    }

    public function test_it_does_not_pause_recent_running_timers(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 10, 20, 0, 0));

        $user = User::factory()->create();
        $startedAt = now()->copy()->subHours(2);

        $task = $this->createRunningTask($user, $startedAt, [
            'total_time_seconds' => 120,
            'estimated_hours' => 100,
        ]);

        $this->artisan('tasks:auto-pause-stale-timers', [
            '--hours' => 12,
        ])->assertExitCode(0);

        $task->refresh();
        $timeLog = TaskTimeLog::where('task_id', $task->id)->latest('id')->firstOrFail();

        $this->assertTrue($task->timer_running);
        $this->assertNotNull($task->timer_started_at);
        $this->assertSame(120, (int) $task->total_time_seconds);
        $this->assertNull($timeLog->ended_at);
        $this->assertNull($timeLog->duration_seconds);
    }

    public function test_task_model_stops_at_estimated_limit_with_precise_cap(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 10, 20, 0, 0));

        $user = User::factory()->create();
        $startedAt = now()->copy()->subHours(3);

        $task = $this->createRunningTask($user, $startedAt, [
            'total_time_seconds' => 0,
            'estimated_hours' => 1,
        ]);

        $this->assertTrue($task->timer_running);
        $this->assertNotNull($task->timer_started_at);
        $this->assertGreaterThanOrEqual(3600, abs((int) now()->diffInSeconds($task->timer_started_at)));
        $this->assertGreaterThan(0, (float) $task->estimated_hours);

        $wasStopped = $task->autoStopTimerIfNeeded();

        $task->refresh();
        $timeLog = TaskTimeLog::where('task_id', $task->id)->latest('id')->firstOrFail();

        $expectedStoppedAt = $startedAt->copy()->addHour();

        $this->assertTrue($wasStopped);
        $this->assertFalse($task->timer_running);
        $this->assertNull($task->timer_started_at);
        $this->assertSame(3600, (int) $task->total_time_seconds);
        $this->assertSame($expectedStoppedAt->toDateTimeString(), $timeLog->ended_at?->toDateTimeString());
        $this->assertSame(3600, (int) $timeLog->duration_seconds);
        $this->assertStringContainsString('Auto-stopped when estimated time was reached.', (string) $timeLog->note);
    }

    private function createRunningTask(User $user, Carbon $startedAt, array $overrides = []): Task
    {
        $task = Task::create(array_merge([
            'title' => 'Timer Test Task',
            'description' => 'Testing timer command behavior',
            'assigned_to' => $user->id,
            'assigned_by' => $user->id,
            'status' => 'in_progress',
            'priority' => 'medium',
            'timer_running' => true,
            'timer_started_at' => $startedAt,
            'total_time_seconds' => 0,
            'estimated_hours' => null,
        ], $overrides));

        TaskTimeLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'started_at' => $startedAt,
        ]);

        return $task;
    }
}
