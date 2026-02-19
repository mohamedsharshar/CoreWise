<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // N8N Jobs table (للوظائف المعلنة)
        Schema::create('n8n_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->timestamps();
        });

        // Applications table
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->onDelete('cascade');
            $table->foreignId('job_id')->references('id')->on('n8n_jobs')->onDelete('cascade');
            $table->longText('resume_text')->nullable();
            $table->string('ats_status', 50)->default('pending');
            $table->integer('overall_score')->nullable();
            $table->string('recommendation', 20)->nullable();
            $table->integer('ats_score')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        // ATS Evaluations table
        Schema::create('ats_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->foreignId('candidate_id')->constrained('candidates')->onDelete('cascade');
            $table->foreignId('job_id')->references('id')->on('n8n_jobs')->onDelete('cascade');
            $table->string('model')->nullable();
            $table->integer('overall_score')->nullable();
            $table->integer('skills_score')->nullable();
            $table->integer('experience_score')->nullable();
            $table->integer('education_score')->nullable();
            $table->integer('language_score')->nullable();
            $table->string('recommendation', 20)->nullable();
            $table->json('strengths')->nullable();
            $table->json('gaps')->nullable();
            $table->json('suggested_questions')->nullable();
            $table->text('summary')->nullable();
            $table->json('raw_json')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ats_evaluations');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('n8n_jobs');
    }
};
