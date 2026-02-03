<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('folder_id')->nullable()->constrained('document_folders')->onDelete('set null');
            $table->string('name');
            $table->string('file_path');
            $table->string('file_type');
            $table->string('mime_type');
            $table->integer('file_size'); // in KB
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'folder_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
