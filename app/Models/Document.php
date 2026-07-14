<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\DocumentFolder|null $folder
 * @property-read \App\Models\User|null $uploader
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DocumentLog> $logs
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DocumentAccess> $accessPermissions
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $sharedUsers
 * @property-read string $file_size_formatted
 * @property-read string $category_label
 * @property-read string $title
 * @property-read string $file_url
 * @property-read string $file_icon
 * @property-read string $file_icon_color
 */
class Document extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['name', 'description'];

    protected $fillable = [
        'user_id',
        'folder_id',
        'uploaded_by',
        'name',
        'file_name',
        'description',
        'file_path',
        'file_type',
        'file_size',
        'mime_type',
        'category',
        'version',
        'parent_version_id',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function folder(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(DocumentFolder::class, 'folder_id');
    }

    public function uploader(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function logs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DocumentLog::class);
    }

    /**
     * Get the access permissions for the document.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\DocumentAccess, $this>
     */
    public function accessPermissions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DocumentAccess::class, 'document_id');
    }

    /**
     * Get users who have access to this document.
     */
    public function sharedUsers(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'document_access', 'document_id', 'user_id')
            ->withPivot('permission', 'granted_by')
            ->withTimestamps();
    }

    // Log an action on this document
    public function logAction(string $action, ?string $description = null, ?array $oldValues = null, ?array $newValues = null): void
    {
        $this->logs()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    // Accessor for title (returns name)
    public function getTitleAttribute()
    {
        return $this->name;
    }

    public function getFileUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    public function getFileSizeFormattedAttribute()
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2).' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2).' KB';
        } else {
            return $bytes.' B';
        }
    }

    public function getFileIconAttribute()
    {
        $extension = strtolower($this->file_type);

        $icons = [
            'pdf' => 'fa-file-pdf',
            'doc' => 'fa-file-word',
            'docx' => 'fa-file-word',
            'xls' => 'fa-file-excel',
            'xlsx' => 'fa-file-excel',
            'ppt' => 'fa-file-powerpoint',
            'pptx' => 'fa-file-powerpoint',
            'jpg' => 'fa-file-image',
            'jpeg' => 'fa-file-image',
            'png' => 'fa-file-image',
            'gif' => 'fa-file-image',
            'zip' => 'fa-file-zipper',
            'rar' => 'fa-file-zipper',
            'txt' => 'fa-file-lines',
        ];

        return $icons[$extension] ?? 'fa-file';
    }

    public function getFileIconColorAttribute()
    {
        $extension = strtolower($this->file_type);

        $colors = [
            'pdf' => 'text-red-500',
            'doc' => 'text-blue-500',
            'docx' => 'text-blue-500',
            'xls' => 'text-green-500',
            'xlsx' => 'text-green-500',
            'ppt' => 'text-orange-500',
            'pptx' => 'text-orange-500',
            'jpg' => 'text-purple-500',
            'jpeg' => 'text-purple-500',
            'png' => 'text-purple-500',
            'gif' => 'text-purple-500',
            'zip' => 'text-yellow-600',
            'rar' => 'text-yellow-600',
            'txt' => 'text-gray-500',
        ];

        return $colors[$extension] ?? 'text-gray-400';
    }

    public function getCategoryLabelAttribute()
    {
        $labels = [
            'cv' => __('profile.doc_categories.cv'),
            'certificate' => __('profile.doc_categories.certificate'),
            'contract' => __('profile.doc_categories.contract'),
            'id' => __('profile.doc_categories.id'),
            'passport' => __('profile.doc_categories.passport'),
            'training' => __('profile.doc_categories.training'),
            'other' => __('profile.doc_categories.other'),
        ];

        return $labels[$this->category] ?? $this->category;
    }

    public static function allowedTypes(): array
    {
        return ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'txt', 'zip', 'rar'];
    }

    public static function maxSize(): int
    {
        return 10 * 1024 * 1024; // 10MB
    }

    public static function categories(): array
    {
        return ['cv', 'certificate', 'contract', 'id', 'passport', 'training', 'other'];
    }
}
