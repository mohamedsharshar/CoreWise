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
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['price_monthly', 'price_yearly']);
        });

        Schema::table('plans', function (Blueprint $table) {
            $table->json('price_monthly')->nullable()->after('name');
            $table->json('price_yearly')->nullable()->after('price_monthly');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['price_monthly', 'price_yearly']);
        });

        Schema::table('plans', function (Blueprint $table) {
            $table->decimal('price_monthly', 8, 2)->default(0)->after('name');
            $table->decimal('price_yearly', 8, 2)->default(0)->after('price_monthly');
        });
    }
};
