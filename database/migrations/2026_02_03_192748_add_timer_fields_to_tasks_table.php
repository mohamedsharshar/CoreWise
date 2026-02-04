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
        Schema::table('tasks', function (Blueprint $table) {
            $table->boolean('timer_running')->default(false)->after('completed_at');
            $table->timestamp('timer_started_at')->nullable()->after('timer_running');
            $table->integer('total_time_seconds')->default(0)->after('timer_started_at'); // Total accumulated time
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['timer_running', 'timer_started_at', 'total_time_seconds']);
        });
    }
};
