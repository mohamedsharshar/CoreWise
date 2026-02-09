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
        // Employee Documents Table
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('document_type'); // contract, id_card, passport, certificate, etc.
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type');
            $table->integer('file_size');
            $table->enum('status', ['pending', 'approved', 'rejected', 'expired'])->default('pending');
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('uploaded_by')->constrained('users');
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['employee_id', 'status']);
            $table->index('document_type');
            $table->index('expiry_date');
        });

        // Document Access/Permissions Table
        Schema::create('employee_document_access', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('employee_documents')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('permission', ['view', 'edit', 'delete'])->default('view');
            $table->foreignId('granted_by')->constrained('users');
            $table->timestamps();
            
            $table->unique(['document_id', 'user_id', 'permission']);
        });

        // Document Audit Log Table
        Schema::create('employee_document_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('employee_documents')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->string('action'); // created, updated, viewed, downloaded, approved, rejected, deleted
            $table->text('description')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            
            $table->index(['document_id', 'created_at']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_document_logs');
        Schema::dropIfExists('employee_document_access');
        Schema::dropIfExists('employee_documents');
    }
};
