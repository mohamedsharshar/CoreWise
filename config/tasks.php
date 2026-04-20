<?php

return [
    'timer' => [
        'max_continuous_hours' => (int) env('TASK_TIMER_MAX_CONTINUOUS_HOURS', 12),
        'auto_pause_chunk_size' => (int) env('TASK_TIMER_AUTO_PAUSE_CHUNK_SIZE', 200),
        'end_of_day_pause_enabled' => (bool) env('TASK_TIMER_END_OF_DAY_PAUSE_ENABLED', true),
        'end_of_day_pause_at' => env('TASK_TIMER_END_OF_DAY_PAUSE_AT', '23:59'),
    ],
];
