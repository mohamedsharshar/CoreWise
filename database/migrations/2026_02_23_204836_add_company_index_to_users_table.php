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
        if (! Schema::hasIndex('users', 'users_company_id_index')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index('company_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasIndex('users', 'users_company_id_index')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex('users_company_id_index');
            });
        }
    }
};
