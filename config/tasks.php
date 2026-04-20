<?php

return [
    'timer' => [
        'max_continuous_hours' => (int) env('TASK_TIMER_MAX_CONTINUOUS_HOURS', 12),
        'auto_pause_chunk_size' => (int) env('TASK_TIMER_AUTO_PAUSE_CHUNK_SIZE', 200),
    ],
];
