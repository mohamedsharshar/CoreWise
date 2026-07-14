<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\User|null $granter
 */
class DocumentAccess extends Model
{
    use HasFactory;

    protected $table = 'document_access';

    protected $fillable = [
        'folder_id',
        'document_id',
        'user_id',
        'granted_by',
        'permission',
    ];

    /**
     * Get the folder this access is for.
     */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(DocumentFolder::class, 'folder_id');
    }

    /**
     * Get the document this access is for.
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    /**
     * Get the user who has access.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who granted access.
     */
    public function grantedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }

    /**
     * Check if this is a view-only permission.
     */
    public function isViewOnly(): bool
    {
        return $this->permission === 'view';
    }

    /**
     * Check if this allows editing.
     */
    public function canEdit(): bool
    {
        return in_array($this->permission, ['edit', 'full']);
    }

    /**
     * Check if this is full access.
     */
    public function hasFullAccess(): bool
    {
        return $this->permission === 'full';
    }
}
