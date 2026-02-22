<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Modify the enum to include 'full_day'
        DB::statement("ALTER TABLE attendances MODIFY COLUMN status ENUM('present', 'absent', 'late', 'half_day', 'full_day', 'on_leave') DEFAULT 'present'");
    }

    public function down(): void
    {
        // Remove 'full_day' from enum (will convert any full_day to present)
        DB::statement("UPDATE attendances SET status = 'present' WHERE status = 'full_day'");
        DB::statement("ALTER TABLE attendances MODIFY COLUMN status ENUM('present', 'absent', 'late', 'half_day', 'on_leave') DEFAULT 'present'");
    }
};
