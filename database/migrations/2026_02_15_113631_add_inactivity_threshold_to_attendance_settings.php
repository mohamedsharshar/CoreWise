<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add inactivity threshold setting
        DB::table('attendance_settings')->insert([
            [
                'key' => 'inactivity_threshold_minutes',
                'value' => '30',
                'type' => 'integer',
                'description' => 'Minutes to add after last activity for auto check-out',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'full_day_hours',
                'value' => '8',
                'type' => 'integer',
                'description' => 'Minimum hours for full day',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('attendance_settings')
            ->whereIn('key', ['inactivity_threshold_minutes', 'full_day_hours'])
            ->delete();
    }
};
