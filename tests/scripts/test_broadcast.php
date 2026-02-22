<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\ChatMessage;
use App\Events\MessageSent;

echo "Testing Broadcasting...\n\n";

// Get two users
$user1 = User::first();
$user2 = User::skip(1)->first();

if (!$user1 || !$user2) {
    echo "❌ Need at least 2 users in database\n";
    exit(1);
}

echo "✅ User 1: {$user1->name} (ID: {$user1->id})\n";
echo "✅ User 2: {$user2->name} (ID: {$user2->id})\n\n";

// Create a test message
$message = ChatMessage::create([
    'user_id' => $user1->id,
    'receiver_id' => $user2->id,
    'message' => 'Test message at ' . now()->format('H:i:s'),
]);

$message->load('user');

echo "✅ Message created (ID: {$message->id})\n\n";

// Try to broadcast
echo "📡 Broadcasting message...\n";

try {
    broadcast(new MessageSent($message));
    echo "✅ Broadcast successful!\n\n";
    
    echo "Expected channels:\n";
    echo "  - presence-chat\n";
    echo "  - private-chat.{$user2->id}\n\n";
    
    echo "Event name: message.sent\n\n";
    
    echo "Data:\n";
    print_r([
        'id' => $message->id,
        'user_id' => $message->user_id,
        'receiver_id' => $message->receiver_id,
        'message' => $message->message,
        'user' => [
            'id' => $message->user->id,
            'name' => $message->user->name,
        ],
    ]);
    
} catch (\Exception $e) {
    echo "❌ Broadcast failed!\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\n✅ Test complete!\n";
echo "\nCheck Reverb terminal for activity.\n";
echo "Check browser console for received messages.\n";
