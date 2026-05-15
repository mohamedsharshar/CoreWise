<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;

class AutoPauseEndOfDayTaskTimers extends Command
{
    protected $signature = 'tasks:auto-pause-end-of-day
                            {--chunk= : Chunk size for processing tasks}';

    protected $description = 'Auto-pause all running task timers at end of day';

    public function handle(): int
    {
        $configuredChunkSize = max(1, (int) config('tasks.timer.auto_pause_chunk_size', 200));
        $chunkSize = $this->option('chunk') !== null
            ? max(1, (int) $this->option('chunk'))
            : $configuredChunkSize;

        $now = now();
        $pausedCount = 0;

        Task::query()
            ->where('timer_running', true)
            ->whereNotNull('timer_started_at')
            ->orderBy('id')
            ->chunkById($chunkSize, function (Collection $tasks) use (&$pausedCount, $now): void {
                foreach ($tasks as $task) {
                    /** @var Task $task */
                    if (! $task->timer_running || ! $task->timer_started_at) {
                        continue;
                    }

                    $task->pauseTimerAt($now, 'Auto-paused at end of day.');
                    $pausedCount++;
                }
            });

        if ($pausedCount === 0) {
            $this->info('No running timers found for end-of-day pause.');

            return Command::SUCCESS;
        }

        $this->info("End-of-day auto pause completed: {$pausedCount} timer(s) stopped.");

        return Command::SUCCESS;
    }
}
