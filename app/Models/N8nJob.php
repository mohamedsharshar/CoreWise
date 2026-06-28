<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;

class N8nJob extends Model
{
    use HasFactory, HasTranslations;

    protected $table = 'n8n_jobs';

    public $timestamps = false;

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'requirements',
        'status',
        'n8n_workflow_id',
        'n8n_webhook_url',
    ];

    public $translatable = ['title', 'description'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function applications()
    {
        return $this->hasMany(N8nApplication::class, 'job_id');
    }
}
