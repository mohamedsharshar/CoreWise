<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\AttendanceSetting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add full_day_hours setting (8 hours = full day for Egypt)
        AttendanceSetting::updateOrCreate(
            ['key' => 'full_day_hours'],
            [
                'value' => '8',
                'description' => 'Number of hours required for a full working day',
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        AttendanceSetting::where('key', 'full_day_hours')->delete();
    }
};
