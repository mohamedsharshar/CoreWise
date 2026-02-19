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
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('position');
            $table->string('resume_path')->nullable();
            $table->text('cover_letter')->nullable();
            $table->enum('status', ['new', 'reviewing', 'shortlisted', 'interview', 'rejected', 'hired'])->default('new');
            $table->string('source')->default('automation');
            $table->text('notes')->nullable();
            $table->timestamp('applied_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('ai_score', 5, 2)->default(0);
            $table->decimal('match_percentage', 5, 2)->default(0);
            $table->json('ai_analysis')->nullable();
            $table->json('skills')->nullable();
            $table->integer('experience_years')->nullable();
            $table->string('education')->nullable();
            $table->decimal('ranking_score', 8, 2)->default(0);
            $table->timestamps();
            
            $table->index(['company_id', 'status']);
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
