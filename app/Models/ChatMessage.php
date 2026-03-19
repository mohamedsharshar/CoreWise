<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    protected $fillable = [
        'user_id',
        'receiver_id',
        'message',
        'is_read',
        'read_at',
        'attachment_path',
        'attachment_type',
        'attachment_name',
        'attachment_size',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    protected $with = ['user'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function markAsRead(): void
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
    }

    /**
     * Get attachment URL
     */
    public function getAttachmentUrlAttribute(): ?string
    {
        if ($this->attachment_path) {
            return route('dashboard.chat.attachments.show', $this);
        }

        return null;
    }

    /**
     * Check if attachment is image
     */
    public function isImage(): bool
    {
        if (!$this->attachment_type) {
            return false;
        }
        return str_starts_with($this->attachment_type, 'image/');
    }

    /**
     * Check if attachment is audio
     */
    public function isAudio(): bool
    {
        if (!$this->attachment_type && !$this->attachment_name) {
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

        return $isAudioExtension && ($this->attachment_type === null || $this->attachment_type === '' || $this->attachment_type === 'video/webm');
    }

    /**
     * Get formatted file size
     */
    public function getFormattedSizeAttribute(): ?string
    {
        if (!$this->attachment_size) {
            return null;
        }

        $size = $this->attachment_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, 2) . ' ' . $units[$i];
    }
}
