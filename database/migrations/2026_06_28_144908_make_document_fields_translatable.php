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
        \Illuminate\Support\Facades\DB::statement("UPDATE documents SET name = JSON_OBJECT('en', name, 'ar', name) WHERE name NOT LIKE '{%'");
        \Illuminate\Support\Facades\DB::statement("UPDATE documents SET description = JSON_OBJECT('en', description, 'ar', description) WHERE description IS NOT NULL AND description NOT LIKE '{%'");

        Schema::table('documents', function (Blueprint $table) {
            $table->json('name')->change();
            $table->json('description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('name')->change();
            $table->text('description')->nullable()->change();
        });
    }
};
