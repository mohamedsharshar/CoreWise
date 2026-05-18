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
        DB::statement("ALTER TABLE users MODIFY COLUMN employment_status ENUM('active', 'on_leave', 'suspended', 'terminated', 'onboarding') NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN employment_status ENUM('active', 'on_leave', 'suspended', 'terminated') NOT NULL DEFAULT 'active'");
    }
};
