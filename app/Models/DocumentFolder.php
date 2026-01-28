<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentFolder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
        'icon',
        'order',
        'is_system',
    ];

    protected $casts = [
        'is_system' => 'boolean',
    ];

    public function documents()
    {
        return $this->hasMany(Document::class, 'folder_id');
    }

    public function getDocumentCountAttribute()
    {
        return $this->documents()->count();
    }

    public function getTotalSizeAttribute()
    {
        return $this->documents()->sum('file_size');
    }
}
