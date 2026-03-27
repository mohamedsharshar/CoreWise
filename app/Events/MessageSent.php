<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public ChatMessage $message,
        private string $eventName = 'message.sent',
        private ?int $targetUserId = null,
    )
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . ($this->targetUserId ?? $this->message->receiver_id)),
        ];
    }

    public function broadcastWith(): array
    {
        return $this->message->toChatPayloadFor($this->targetUserId ?? $this->message->receiver_id);
    }

    public function broadcastAs(): string
    {
        return $this->eventName;
    }
}
