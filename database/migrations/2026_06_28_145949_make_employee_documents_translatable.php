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
        // Convert existing string data to valid JSON first
        \Illuminate\Support\Facades\DB::statement("UPDATE employee_documents SET title = JSON_OBJECT('en', title, 'ar', title) WHERE title NOT LIKE '{%'");
        \Illuminate\Support\Facades\DB::statement("UPDATE employee_documents SET description = JSON_OBJECT('en', description, 'ar', description) WHERE description IS NOT NULL AND description NOT LIKE '{%'");

        Schema::table('employee_documents', function (Blueprint $table) {
            $table->json('title')->change();
            $table->json('description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_documents', function (Blueprint $table) {
            $table->string('title')->change();
            $table->text('description')->nullable()->change();
        });
    }
};
