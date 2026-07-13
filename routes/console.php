<?php

use App\Models\AttendanceSetting;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule OCR history cleanup daily at 2 AM
Schedule::command('ocr:cleanup')->daily()->at('02:00');

// Auto check-out for employees who forgot - runs daily at 1 AM
Schedule::command('attendance:auto-checkout')->daily()->at('01:00');

// Auto check-out at end of work day (closes attendance window automatically)
// Uses current AttendanceSetting work_end_time when available.
try {
    $workEndTime = (string) AttendanceSetting::getValue('work_end_time', '17:00');
    Schedule::command('attendance:auto-checkout --force')
        ->dailyAt($workEndTime)
        ->withoutOverlapping();
} catch (\Throwable $e) {
    // If DB isn't ready (e.g. during first install), fall back safely.
    Schedule::command('attendance:auto-checkout --force')
        ->dailyAt('17:00')
        ->withoutOverlapping();
}

// Calculate attendance from task hours for employees who forgot to check in - runs daily at 1:30 AM
Schedule::command('attendance:calculate-missing')->daily()->at('01:30');

// Auto-pause stale task timers and enforce estimated limits
Schedule::command('tasks:auto-pause-stale-timers')->everyFifteenMinutes()->withoutOverlapping();

if (config('tasks.timer.end_of_day_pause_enabled', true)) {
    Schedule::command('tasks:auto-pause-end-of-day')
        ->dailyAt(config('tasks.timer.end_of_day_pause_at', '23:59'))
        ->withoutOverlapping();
}

// Archive old calendar events - runs daily at 3 AM
Schedule::command('calendar:archive-old-events')->daily()->at('03:00');

// Mark absent employees based on their shift cutoff time - runs every 30 minutes
Schedule::command('attendance:mark-absent')->everyThirtyMinutes();
