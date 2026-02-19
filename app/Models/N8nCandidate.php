<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class N8nCandidate extends Model
{
    protected $connection = 'n8n';
    protected $table = 'candidates';
    
    protected $fillable = [
        'full_name',
        'phone',
    ];
    
    public function applications()
    {
        return $this->hasMany(N8nApplication::class, 'candidate_id');
    }
}
