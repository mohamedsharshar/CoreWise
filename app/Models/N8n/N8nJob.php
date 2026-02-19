<?php

namespace App\Models\N8n;

use Illuminate\Database\Eloquent\Model;

class N8nJob extends Model
{
    protected $connection = 'n8n';
    protected $table = 'jobs';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'requirements',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function applications()
    {
        return $this->hasMany(N8nApplication::class, 'job_id');
    }
}
