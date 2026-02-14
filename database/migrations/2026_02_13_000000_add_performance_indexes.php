<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add performance indexes to frequently queried columns.
     */
    public function up(): void
    {
        // Documents
        if (Schema::hasTable('documents')) {
            Schema::table('documents', function (Blueprint $table) {
                if (!$this->hasIndex('documents', 'documents_user_id_index')) {
                    $table->index('user_id');
                }
                if (Schema::hasColumn('documents', 'folder_id') && !$this->hasIndex('documents', 'documents_folder_id_index')) {
                    $table->index('folder_id');
                }
                if (Schema::hasColumn('documents', 'category') && !$this->hasIndex('documents', 'documents_category_index')) {
                    $table->index('category');
                }
            });
        }

        // Attendances
        if (Schema::hasTable('attendances')) {
            Schema::table('attendances', function (Blueprint $table) {
                if (!$this->hasIndex('attendances', 'attendances_user_id_date_index')) {
                    $table->index(['user_id', 'date']);
                }
                if (Schema::hasColumn('attendances', 'status') && !$this->hasIndex('attendances', 'attendances_status_index')) {
                    $table->index('status');
                }
            });
        }

        // Chat Messages
        if (Schema::hasTable('chat_messages')) {
            Schema::table('chat_messages', function (Blueprint $table) {
                if (!$this->hasIndex('chat_messages', 'chat_messages_user_id_receiver_id_index')) {
                    $table->index(['user_id', 'receiver_id']);
                }
                if (Schema::hasColumn('chat_messages', 'is_read') && !$this->hasIndex('chat_messages', 'chat_messages_receiver_id_is_read_index')) {
                    $table->index(['receiver_id', 'is_read']);
                }
            });
        }

        // Notifications
        if (Schema::hasTable('notifications') && Schema::hasColumn('notifications', 'user_id')) {
            Schema::table('notifications', function (Blueprint $table) {
                if (!$this->hasIndex('notifications', 'notifications_user_id_is_read_index') && Schema::hasColumn('notifications', 'is_read')) {
                    $table->index(['user_id', 'is_read']);
                }
            });
        }

        // Employee Documents
        if (Schema::hasTable('employee_documents') && Schema::hasColumn('employee_documents', 'user_id')) {
            Schema::table('employee_documents', function (Blueprint $table) {
                if (!$this->hasIndex('employee_documents', 'employee_documents_user_id_index')) {
                    $table->index('user_id');
                }
            });
        }

        // OCR History
        if (Schema::hasTable('ocr_histories')) {
            Schema::table('ocr_histories', function (Blueprint $table) {
                if (!$this->hasIndex('ocr_histories', 'ocr_histories_user_id_index')) {
                    $table->index('user_id');
                }
            });
        }

        // Calendar Events
        if (Schema::hasTable('calendar_events')) {
            Schema::table('calendar_events', function (Blueprint $table) {
                if (Schema::hasColumn('calendar_events', 'created_by') && !$this->hasIndex('calendar_events', 'calendar_events_created_by_date_index')) {
                    $table->index(['created_by', 'date']);
                }
            });
        }

        // Document Folders
        if (Schema::hasTable('document_folders')) {
            Schema::table('document_folders', function (Blueprint $table) {
                if (!$this->hasIndex('document_folders', 'document_folders_user_id_index')) {
                    $table->index('user_id');
                }
                if (Schema::hasColumn('document_folders', 'parent_id') && !$this->hasIndex('document_folders', 'document_folders_parent_id_index')) {
                    $table->index('parent_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $indexes = [
            'documents' => ['documents_user_id_index', 'documents_folder_id_index', 'documents_category_index'],
            'attendances' => ['attendances_user_id_date_index', 'attendances_status_index'],
            'chat_messages' => ['chat_messages_user_id_receiver_id_index', 'chat_messages_receiver_id_is_read_index'],
            'notifications' => ['notifications_user_id_is_read_index'],
            'employee_documents' => ['employee_documents_user_id_index'],
            'ocr_histories' => ['ocr_histories_user_id_index'],
            'calendar_events' => ['calendar_events_created_by_date_index'],
            'document_folders' => ['document_folders_user_id_index', 'document_folders_parent_id_index'],
        ];

        foreach ($indexes as $tableName => $tableIndexes) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName, $tableIndexes) {
                    foreach ($tableIndexes as $indexName) {
                        if ($this->hasIndex($tableName, $indexName)) {
                            $table->dropIndex($indexName);
                        }
                    }
                });
            }
        }
    }

    /**
     * Check if an index exists on a table.
     */
    private function hasIndex(string $table, string $index): bool
    {
        try {
            $conn = Schema::getConnection();
            
            // For SQLite (used in testing)
            if ($conn->getDriverName() === 'sqlite') {
                $indexes = $conn->select("PRAGMA index_list({$table})");
                foreach ($indexes as $idx) {
                    if (isset($idx->name) && $idx->name === $index) {
                        return true;
                    }
                }
                return false;
            }
            
            // For MySQL/MariaDB
            $dbName = $conn->getDatabaseName();
            $indexes = $conn->select(
                "SELECT INDEX_NAME FROM INFORMATION_SCHEMA.STATISTICS 
                 WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND INDEX_NAME = ?",
                [$dbName, $table, $index]
            );
            
            return count($indexes) > 0;
        } catch (\Exception $e) {
            // If any error occurs, assume index doesn't exist
            return false;
        }
    }
};
