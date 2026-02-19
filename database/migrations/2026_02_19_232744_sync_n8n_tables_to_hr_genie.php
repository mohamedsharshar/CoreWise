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
        // Create n8n_candidates table
        Schema::create('n8n_candidates', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 255);
            $table->string('phone', 30)->unique();
            $table->timestamp('created_at')->useCurrent();
        });

        // Create n8n_jobs table
        Schema::create('n8n_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // Create n8n_applications table
        Schema::create('n8n_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('n8n_candidates')->onDelete('cascade');
            $table->foreignId('job_id')->constrained('n8n_jobs')->onDelete('cascade');
            $table->longText('resume_text')->nullable();
            $table->string('ats_status', 50)->default('pending');
            $table->integer('overall_score')->nullable();
            $table->string('recommendation', 20)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->integer('ats_score')->default(0);
            $table->string('status', 50)->default('pending');
            
            $table->index('candidate_id');
            $table->index('job_id');
        });

        // Create n8n_ats_evaluations table
        Schema::create('n8n_ats_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('n8n_applications')->onDelete('cascade');
            $table->foreignId('candidate_id')->constrained('n8n_candidates')->onDelete('cascade');
            $table->foreignId('job_id')->constrained('n8n_jobs')->onDelete('cascade');
            $table->string('model', 120)->nullable();
            $table->integer('overall_score');
            $table->integer('skills_score')->nullable();
            $table->integer('experience_score')->nullable();
            $table->integer('education_score')->nullable();
            $table->integer('language_score')->nullable();
            $table->string('recommendation', 20);
            $table->text('strengths')->nullable();
            $table->text('gaps')->nullable();
            $table->text('suggested_questions')->nullable();
            $table->text('summary')->nullable();
            $table->json('raw_json')->nullable();
            $table->timestamp('created_at')->useCurrent();
            
            $table->index('application_id');
            $table->index('candidate_id');
            $table->index('job_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('n8n_ats_evaluations');
        Schema::dropIfExists('n8n_applications');
        Schema::dropIfExists('n8n_jobs');
        Schema::dropIfExists('n8n_candidates');
    }
};
