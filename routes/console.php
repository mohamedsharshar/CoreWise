<?php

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

// Archive old calendar events - runs daily at 3 AM
Schedule::command('calendar:archive-old-events')->daily()->at('03:00');
