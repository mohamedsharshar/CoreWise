<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class N8nCandidate extends Model
{
    protected $table = 'n8n_candidates';
    
    public $timestamps = false;
    
    protected $fillable = [
        'full_name',
        'phone',
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
    ];
    
    public function applications()
    {
        return $this->hasMany(N8nApplication::class, 'candidate_id');
    }
}
