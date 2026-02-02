<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add indexes to users table
        Schema::table('users', function (Blueprint $table) {
            $table->index('email');
            $table->index('username');
            $table->index('manager_id');
            $table->index('department');
        });

        // Add indexes to documents table if exists
        if (Schema::hasTable('documents')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->index('user_id');
                $table->index('folder_id');
                $table->index('created_at');
            });
        }

        // Add indexes to document_folders table if exists
        if (Schema::hasTable('document_folders')) {
            Schema::table('document_folders', function (Blueprint $table) {
                $table->index('user_id');
                $table->index('parent_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['email']);
            $table->dropIndex(['username']);
            $table->dropIndex(['manager_id']);
            $table->dropIndex(['department']);
        });

        if (Schema::hasTable('documents')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropIndex(['user_id']);
                $table->dropIndex(['folder_id']);
                $table->dropIndex(['created_at']);
            });
        }

        if (Schema::hasTable('document_folders')) {
            Schema::table('document_folders', function (Blueprint $table) {
                $table->dropIndex(['user_id']);
                $table->dropIndex(['parent_id']);
            });
        }
    }
};
