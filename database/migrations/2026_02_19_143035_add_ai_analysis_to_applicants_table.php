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
        Schema::table('applicants', function (Blueprint $table) {
            $table->integer('ai_score')->default(0)->after('notes');
            $table->integer('match_percentage')->default(0)->after('ai_score');
            $table->json('ai_analysis')->nullable()->after('match_percentage');
            $table->json('skills')->nullable()->after('ai_analysis');
            $table->integer('experience_years')->default(0)->after('skills');
            $table->string('education')->nullable()->after('experience_years');
            $table->integer('ranking_score')->default(0)->after('education');
            
            $table->index('ranking_score');
            $table->index('ai_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn([
                'ai_score',
                'match_percentage',
                'ai_analysis',
                'skills',
                'experience_years',
                'education',
                'ranking_score'
            ]);
        });
    }
};
