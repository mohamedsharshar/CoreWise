<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->foreignId('reply_to_id')
                ->nullable()
                ->after('receiver_id')
                ->constrained('chat_messages')
                ->nullOnDelete();

            $table->foreignId('forwarded_from_message_id')
                ->nullable()
                ->after('reply_to_id')
                ->constrained('chat_messages')
                ->nullOnDelete();

            $table->timestamp('deleted_by_sender_at')
                ->nullable()
                ->after('read_at');

            $table->timestamp('deleted_by_receiver_at')
                ->nullable()
                ->after('deleted_by_sender_at');

            $table->timestamp('deleted_for_everyone_at')
                ->nullable()
                ->after('deleted_by_receiver_at');

            $table->foreignId('deleted_for_everyone_by')
                ->nullable()
                ->after('deleted_for_everyone_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('deleted_for_everyone_by');
            $table->dropColumn([
                'deleted_for_everyone_at',
                'deleted_by_receiver_at',
                'deleted_by_sender_at',
            ]);
            $table->dropConstrainedForeignId('forwarded_from_message_id');
            $table->dropConstrainedForeignId('reply_to_id');
        });
    }
};
