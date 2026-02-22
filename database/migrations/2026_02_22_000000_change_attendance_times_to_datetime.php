<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First, we need to convert existing time values to datetime
        // Get all attendances with check-in or check-out times
        $attendances = DB::table('attendances')
            ->whereNotNull('check_in_time')
            ->orWhereNotNull('check_out_time')
            ->get();
        
        // Store the data temporarily
        $tempData = [];
        foreach ($attendances as $attendance) {
            $tempData[] = [
                'id' => $attendance->id,
                'date' => $attendance->date,
                'check_in_time' => $attendance->check_in_time,
                'check_out_time' => $attendance->check_out_time,
            ];
        }
        
        // Alter the columns to datetime
        Schema::table('attendances', function (Blueprint $table) {
            $table->dateTime('check_in_time')->nullable()->change();
            $table->dateTime('check_out_time')->nullable()->change();
        });
        
        // Restore the data with proper datetime format
        foreach ($tempData as $data) {
            $updates = [];
            
            if ($data['check_in_time']) {
                // Combine date with time
                $updates['check_in_time'] = $data['date'] . ' ' . $data['check_in_time'];
            }
            
            if ($data['check_out_time']) {
                // Combine date with time
                $updates['check_out_time'] = $data['date'] . ' ' . $data['check_out_time'];
            }
            
            if (!empty($updates)) {
                DB::table('attendances')
                    ->where('id', $data['id'])
                    ->update($updates);
            }
        }
    }

    public function down(): void
    {
        // Convert back to time (will lose date information)
        Schema::table('attendances', function (Blueprint $table) {
            $table->time('check_in_time')->nullable()->change();
            $table->time('check_out_time')->nullable()->change();
        });
    }
};
