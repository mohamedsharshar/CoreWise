<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE attendances MODIFY COLUMN status ENUM('present', 'absent', 'late', 'partial', 'half_day', 'full_day', 'on_leave') DEFAULT 'present'");
    }

    public function down(): void
    {
        DB::table('attendances')
            ->where('status', 'partial')
            ->update(['status' => 'half_day']);

        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE attendances MODIFY COLUMN status ENUM('present', 'absent', 'late', 'half_day', 'full_day', 'on_leave') DEFAULT 'present'");
    }
};
