<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\User|null $receiver
 * @property-read \App\Models\ChatMessage|null $replyTo
 * @property-read \App\Models\ChatMessage|null $forwardedFrom
 */
class ChatMessage extends Model
{
    protected $fillable = [
        'user_id',
        'receiver_id',
        'reply_to_id',
        'forwarded_from_message_id',
        'message',
        'is_read',
        'read_at',
        'deleted_by_sender_at',
        'deleted_by_receiver_at',
        'deleted_for_everyone_at',
        'deleted_for_everyone_by',
        'attachment_path',
        'attachment_type',
        'attachment_name',
        'attachment_size',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'deleted_by_sender_at' => 'datetime',
        'deleted_by_receiver_at' => 'datetime',
        'deleted_for_everyone_at' => 'datetime',
    ];

    protected $with = ['user', 'replyTo.user'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reply_to_id');
    }

    public function forwardedFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'forwarded_from_message_id');
    }

    public function deletedForEveryoneBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_for_everyone_by');
    }

    public function scopeForConversation(Builder $query, int $firstUserId, int $secondUserId): Builder
    {
        return $query->where(function ($conversation) use ($firstUserId, $secondUserId) {
            $conversation->where(function ($outgoing) use ($firstUserId, $secondUserId) {
                $outgoing->where('user_id', $firstUserId)
                    ->where('receiver_id', $secondUserId);
            })->orWhere(function ($incoming) use ($firstUserId, $secondUserId) {
                $incoming->where('user_id', $secondUserId)
                    ->where('receiver_id', $firstUserId);
            });
        });
    }

    public function scopeVisibleTo(Builder $query, int $viewerId): Builder
    {
        return $query->where(function ($visibility) use ($viewerId) {
            $visibility->where(function ($senderSide) use ($viewerId) {
                $senderSide->where('user_id', $viewerId)
                    ->whereNull('deleted_by_sender_at');
            })->orWhere(function ($receiverSide) use ($viewerId) {
                $receiverSide->where('receiver_id', $viewerId)
                    ->whereNull('deleted_by_receiver_at');
            });
        });
    }

    public function markAsRead(): void
    {
        if (! $this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        if ($this->attachment_path) {
            return route('dashboard.chat.attachments.show', $this);
        }

        return null;
    }

    public function isImage(): bool
    {
        if (! $this->attachment_type) {
            return false;
        }

        return str_starts_with($this->attachment_type, 'image/');
    }

    public function isAudio(): bool
    {
        if (! $this->attachment_type && ! $this->attachment_name) {
            return false;
        }

        if ($this->attachment_type && str_starts_with($this->attachment_type, 'audio/')) {
            return true;
        }

        $extension = strtolower(pathinfo((string) $this->attachment_name, PATHINFO_EXTENSION));
        $audioExtensions = ['mp3', 'wav', 'm4a', 'ogg', 'aac', 'opus', 'webm'];
        $isAudioExtension = $extension !== '' && in_array($extension, $audioExtensions, true);

        $normalizedName = strtolower((string) $this->attachment_name);
        $isVoiceNoteName = str_starts_with($normalizedName, 'voice-note-');

        if ($isVoiceNoteName && ($this->attachment_type === 'video/webm' || $isAudioExtension)) {
            return true;
        }

        return $isAudioExtension
            && ($this->attachment_type === null
                || $this->attachment_type === ''
                || $this->attachment_type === 'video/webm');
    }

    public function isDeletedForEveryone(): bool
    {
        return $this->deleted_for_everyone_at !== null;
    }

    public function isDeletedFor(int $viewerId): bool
    {
        if ($this->isDeletedForEveryone()) {
            return true;
        }

        if ((int) $viewerId === (int) $this->user_id) {
            return $this->deleted_by_sender_at !== null;
        }

        if ((int) $viewerId === (int) $this->receiver_id) {
            return $this->deleted_by_receiver_at !== null;
        }

        return true;
    }

    public function canDeleteForEveryone(int $viewerId): bool
    {
        return (int) $viewerId === (int) $this->user_id && ! $this->isDeletedForEveryone();
    }

    public function deleteForUser(int $viewerId): void
    {
        if ((int) $viewerId === (int) $this->user_id && $this->deleted_by_sender_at === null) {
            $this->forceFill(['deleted_by_sender_at' => now()])->save();

            return;
        }

        if ((int) $viewerId === (int) $this->receiver_id && $this->deleted_by_receiver_at === null) {
            $this->forceFill(['deleted_by_receiver_at' => now()])->save();
        }
    }

    public function deleteForEveryone(int $viewerId): void
    {
        $this->forceFill([
            'deleted_for_everyone_at' => now(),
            'deleted_for_everyone_by' => $viewerId,
        ])->save();
    }

    public function hasRenderableAttachmentFor(int $viewerId): bool
    {
        return ! $this->isDeletedFor($viewerId) && ! empty($this->attachment_path);
    }

    public function toChatPayloadFor(int $viewerId): array
    {
        $this->loadMissing([
            'user:id,name,avatar',
            'replyTo.user:id,name,avatar',
        ]);

        $isDeletedForEveryone = $this->isDeletedForEveryone();
        $hasAttachment = $this->hasRenderableAttachmentFor($viewerId);

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'receiver_id' => $this->receiver_id,
            'message' => $isDeletedForEveryone ? '' : (string) $this->message,
            'is_mine' => (int) $this->user_id === (int) $viewerId,
            'is_read' => $this->is_read,
            'is_deleted_for_everyone' => $isDeletedForEveryone,
            'can_reply' => ! $isDeletedForEveryone,
            'can_forward' => ! $isDeletedForEveryone,
            'can_delete_for_me' => true,
            'can_delete_for_everyone' => $this->canDeleteForEveryone($viewerId),
            'is_forwarded' => $this->forwarded_from_message_id !== null,
            'attachment_url' => $hasAttachment ? $this->attachment_url : null,
            'attachment_name' => $hasAttachment ? $this->attachment_name : null,
            'attachment_type' => $hasAttachment ? $this->attachment_type : null,
            'attachment_size' => $hasAttachment ? $this->formatted_size : null,
            'is_image' => $hasAttachment && $this->isImage(),
            'is_audio' => $hasAttachment && $this->isAudio(),
            'reply_to' => $this->replyTo ? $this->replyTo->toReplyPayloadFor($viewerId) : null,
            'user' => [
                'id' => $this->user ? $this->user->id : null,
                'name' => $this->user ? $this->user->name : null,
                'avatar' => $this->user->avatar_url ?? null,
            ],
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'time' => $this->created_at->format('H:i'),
        ];
    }

    public function toReplyPayloadFor(int $viewerId): array
    {
        $this->loadMissing('user:id,name,avatar');

        $isDeleted = $this->isDeletedFor($viewerId);
        $hasAttachment = ! $isDeleted && $this->hasRenderableAttachmentFor($viewerId);

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user_name' => $this->user?->name,
            'is_mine' => (int) $this->user_id === (int) $viewerId,
            'is_deleted' => $isDeleted,
            'preview_text' => $isDeleted ? '' : $this->reply_preview,
            'has_attachment' => $hasAttachment,
            'attachment_name' => $hasAttachment ? $this->attachment_name : null,
            'is_audio' => $hasAttachment && $this->isAudio(),
            'is_image' => $hasAttachment && $this->isImage(),
        ];
    }

    public function getReplyPreviewAttribute(): string
    {
        if ($this->isDeletedForEveryone()) {
            return '';
        }

        if (! empty($this->message)) {
            return Str::limit($this->message, 90);
        }

        if ($this->isAudio()) {
            return 'voice_note';
        }

        if (! empty($this->attachment_name)) {
            return $this->attachment_name;
        }

        return '';
    }

    public function getFormattedSizeAttribute(): ?string
    {
        if (! $this->attachment_size) {
            return null;
        }

        $size = $this->attachment_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, 2).' '.$units[$i];
    }
}
