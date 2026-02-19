<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class N8nJob extends Model
{
    protected $connection = 'n8n';
    protected $table = 'jobs';
    
    protected $fillable = [
        'title',
        'description',
        'requirements',
    ];
    
    public function applications()
    {
        return $this->hasMany(N8nApplication::class, 'job_id');
    }
}
