<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;

class AutoPauseStaleTaskTimers extends Command
{
    protected $signature = 'tasks:auto-pause-stale-timers
                            {--hours= : Max continuous timer session in hours before auto pause}
                            {--chunk= : Chunk size for processing tasks}';

    protected $description = 'Auto-pause stale running task timers and enforce estimated time limits';

    public function handle(): int
    {
        $configuredHours = max(1, (int) config('tasks.timer.max_continuous_hours', 12));
        $maxHours = $this->option('hours') !== null
            ? max(1, (int) $this->option('hours'))
            : $configuredHours;

        $configuredChunkSize = max(1, (int) config('tasks.timer.auto_pause_chunk_size', 200));
        $chunkSize = $this->option('chunk') !== null
            ? max(1, (int) $this->option('chunk'))
            : $configuredChunkSize;

        $now = now();
        $staleBefore = $now->copy()->subHours($maxHours);

        $pausedByEstimate = 0;
        $pausedByStaleRule = 0;

        Task::query()
            ->where('timer_running', true)
            ->whereNotNull('timer_started_at')
            ->orderBy('id')
            ->chunkById($chunkSize, function (Collection $tasks) use (&$pausedByEstimate, &$pausedByStaleRule, $staleBefore, $maxHours, $now): void {
                foreach ($tasks as $task) {
                    /** @var Task $task */
                    if ($task->autoStopTimerIfNeeded()) {
                        $pausedByEstimate++;

                        continue;
                    }

                    $task->refresh();

                    if (! $task->timer_running || ! $task->timer_started_at) {
                        continue;
                    }

                    if ($task->timer_started_at->lte($staleBefore)) {
                        $autoPauseAt = $task->timer_started_at->copy()->addHours($maxHours);

                        if ($autoPauseAt->gt($now)) {
                            $autoPauseAt = $now->copy();
                        }

                        $task->pauseTimerAt($autoPauseAt, 'Auto-paused after max continuous timer session.');
                        $pausedByStaleRule++;
                    }
                }
            });

        $totalPaused = $pausedByEstimate + $pausedByStaleRule;

        if ($totalPaused === 0) {
            $this->info('No running timers required auto pause.');

            return Command::SUCCESS;
        }

        $this->info("Auto pause completed: {$totalPaused} timer(s) stopped.");
        $this->line("- Paused by estimated limit: {$pausedByEstimate}");
        $this->line("- Paused by max continuous session ({$maxHours}h): {$pausedByStaleRule}");

        return Command::SUCCESS;
    }
}
