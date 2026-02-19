<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class N8nJob extends Model
{
    protected $table = 'n8n_jobs';
    
    public $timestamps = false;
    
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
