<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        
        if ($driver === 'mysql') {
            // MySQL: Modify enum to add 'full_day' status
            DB::statement("ALTER TABLE attendances MODIFY COLUMN status ENUM('present', 'absent', 'late', 'half_day', 'full_day', 'on_leave') DEFAULT 'present'");
        } else {
            // SQLite/PostgreSQL: Column already exists, just update data
            // The status column should already support any string value
        }
        
        // Update existing records: 8+ hours = full_day
        DB::table('attendances')
            ->where('total_hours', '>=', 8)
            ->whereIn('status', ['present', 'late'])
            ->update(['status' => 'full_day']);
    }

    public function down(): void
    {
        // Revert full_day back to present
        DB::table('attendances')
            ->where('status', 'full_day')
            ->update(['status' => 'present']);
        
        $driver = DB::getDriverName();
        
        if ($driver === 'mysql') {
            // MySQL: Remove 'full_day' from enum
            DB::statement("ALTER TABLE attendances MODIFY COLUMN status ENUM('present', 'absent', 'late', 'half_day', 'on_leave') DEFAULT 'present'");
        }
    }
};
