<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\ChatMessage
 */
class ChatMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $currentUserId = $request->user()?->id;

        return [
            'id' => $this->id,
            'sender_id' => $this->user_id,
            'receiver_id' => $this->receiver_id,
            'message' => $this->isDeletedForEveryone() ? null : $this->message,
            'is_mine' => $this->user_id === $currentUserId,
            'is_read' => (bool) $this->is_read,
            'read_at' => $this->read_at?->format('Y-m-d H:i:s'),
            'is_deleted_for_everyone' => $this->isDeletedForEveryone(),
            'reply_to' => $this->whenLoaded('replyTo', function () {
                return $this->replyTo ? [
                    'id' => $this->replyTo->id,
                    'message' => $this->replyTo->message,
                    'sender' => $this->replyTo->user ? [
                        'id' => $this->replyTo->user->id,
                        'name' => $this->replyTo->user->name,
                    ] : null,
                ] : null;
            }),
            'sender' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'avatar' => $this->user->avatar_url ?? null,
                ];
            }),
            'attachment' => $this->attachment_path ? [
                'name' => $this->attachment_name,
                'type' => $this->attachment_type,
                'size' => $this->attachment_size,
                'is_image' => $this->isImage(),
                'is_audio' => $this->isAudio(),
                'url' => route('dashboard.chat.attachments.show', $this->id),
            ] : null,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }

    private function isDeletedForEveryone(): bool
    {
        return $this->deleted_for_everyone_at !== null;
    }
}
