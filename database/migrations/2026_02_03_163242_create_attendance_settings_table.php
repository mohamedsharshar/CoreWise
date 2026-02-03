<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value');
            $table->string('type')->default('string'); // string, integer, boolean, time
            $table->text('description')->nullable();
            $table->timestamps();
        });
        
        // Insert default settings
        DB::table('attendance_settings')->insert([
            [
                'key' => 'work_start_time',
                'value' => '09:00',
                'type' => 'time',
                'description' => 'Default work start time',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'work_end_time',
                'value' => '17:00',
                'type' => 'time',
                'description' => 'Default work end time',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'late_threshold_minutes',
                'value' => '15',
                'type' => 'integer',
                'description' => 'Minutes after start time to mark as late',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'half_day_hours',
                'value' => '4',
                'type' => 'integer',
                'description' => 'Minimum hours for half day',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'enable_geolocation',
                'value' => 'false',
                'type' => 'boolean',
                'description' => 'Enable location tracking for attendance',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};
