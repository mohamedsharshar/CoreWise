<?php

namespace App\Models\N8n;

use Illuminate\Database\Eloquent\Model;

class N8nCandidate extends Model
{
    protected $connection = 'n8n';
    protected $table = 'candidates';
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
