<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('year')->default(date('Y'));
            $table->decimal('annual_leave', 5, 2)->default(21); // 21 days per year
            $table->decimal('sick_leave', 5, 2)->default(14); // 14 days per year
            $table->decimal('personal_leave', 5, 2)->default(5); // 5 days per year
            $table->decimal('travel_allowance', 5, 2)->default(6); // 6 days per year (معاملات تذاكر)
            $table->decimal('annual_used', 5, 2)->default(0);
            $table->decimal('sick_used', 5, 2)->default(0);
            $table->decimal('personal_used', 5, 2)->default(0);
            $table->decimal('travel_used', 5, 2)->default(0);
            $table->timestamps();
            
            $table->unique(['user_id', 'year']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_balances');
    }
};
