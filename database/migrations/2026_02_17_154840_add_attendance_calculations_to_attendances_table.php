<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->integer('late_minutes')->default(0)->after('total_hours');
            $table->integer('early_leave_minutes')->default(0)->after('late_minutes');
            $table->decimal('overtime_hours', 5, 2)->default(0)->after('early_leave_minutes');
            $table->boolean('is_absent')->default(false)->after('overtime_hours');
            $table->boolean('is_late')->default(false)->after('is_absent');
            $table->boolean('is_early_leave')->default(false)->after('is_late');
            $table->boolean('has_overtime')->default(false)->after('is_early_leave');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'late_minutes',
                'early_leave_minutes',
                'overtime_hours',
                'is_absent',
                'is_late',
                'is_early_leave',
                'has_overtime',
            ]);
        });
    }
};
