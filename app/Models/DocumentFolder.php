<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

class DocumentFolder extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'user_id',
        'parent_id',
        'created_by',
        'name',
        'slug',
        'description',
        'color',
        'icon',
        'is_system',
    ];

    public $translatable = ['name', 'description'];

    protected $casts = [
        'is_system' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($folder) {
            if (empty($folder->slug)) {
                $folder->slug = Str::slug($folder->name).'-'.Str::random(6);
            }
        });
    }

    /**
     * Get the user that owns the folder.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the creator of the folder.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the parent folder.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(DocumentFolder::class, 'parent_id');
    }

    /**
     * Get the child folders.
     */
    public function children(): HasMany
    {
        return $this->hasMany(DocumentFolder::class, 'parent_id');
    }

    /**
     * Get the documents in this folder.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'folder_id');
    }

    /**
     * Get the access permissions for this folder.
     */
    public function accessPermissions(): HasMany
    {
        return $this->hasMany(DocumentAccess::class, 'folder_id');
    }

    /**
     * Get users who have access to this folder.
     */
    public function sharedWith()
    {
        return $this->belongsToMany(User::class, 'document_access', 'folder_id', 'user_id')
            ->withPivot('permission', 'granted_by')
            ->withTimestamps();
    }

    /**
     * Get users who have access to this folder (alias).
     */
    public function sharedUsers()
    {
        return $this->belongsToMany(User::class, 'document_access', 'folder_id', 'user_id')
            ->withPivot('permission', 'granted_by')
            ->withTimestamps();
    }

    /**
     * Get total files count including subfolders.
     */
    public function getTotalFilesAttribute(): int
    {
        $count = $this->documents()->count();
        foreach ($this->children as $child) {
            $count += $child->total_files;
        }

        return $count;
    }

    /**
     * Get total size in bytes.
     */
    public function getTotalSizeAttribute(): int
    {
        $size = $this->documents()->sum('file_size');
        foreach ($this->children as $child) {
            $size += $child->total_size;
        }

        return $size;
    }

    /**
     * Get formatted total size.
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->total_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 1).' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        } else {
            return $bytes.' B';
        }
    }

    /**
     * Get file types in this folder.
     */
    public function getFileTypesAttribute(): string
    {
        $types = $this->documents()->distinct()->pluck('file_type')->toArray();
        if (empty($types)) {
            $childTypes = [];
            foreach ($this->children as $child) {
                $childTypes = array_merge($childTypes, $child->documents()->distinct()->pluck('file_type')->toArray());
            }
            if (empty($childTypes)) {
                return 'Folders';
            }
            $types = array_unique($childTypes);
        }

        return strtoupper(implode(', ', array_slice($types, 0, 3)));
    }

    /**
     * Get breadcrumbs for this folder.
     */
    public function getBreadcrumbsAttribute(): array
    {
        $breadcrumbs = [];
        $folder = $this;

        while ($folder) {
            array_unshift($breadcrumbs, [
                'id' => $folder->id,
                'name' => $folder->name,
            ]);
            $folder = $folder->parent;
        }

        return $breadcrumbs;
    }

    /**
     * Check if this is the uncategorized folder.
     */
    public function getIsUncategorizedAttribute(): bool
    {
        return $this->is_system && $this->name === 'Uncategorized Files';
    }
}
