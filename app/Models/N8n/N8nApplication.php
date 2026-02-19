<?php

namespace App\Models\N8n;

use Illuminate\Database\Eloquent\Model;

class N8nApplication extends Model
{
    protected $connection = 'n8n';
    protected $table = 'applications';
    public $timestamps = false;

    protected $fillable = [
        'candidate_id',
        'job_id',
        'resume_text',
        'ats_status',
        'overall_score',
        'recommendation',
        'ats_score',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function candidate()
    {
        return $this->belongsTo(N8nCandidate::class, 'candidate_id');
    }

    public function job()
    {
        return $this->belongsTo(N8nJob::class, 'job_id');
    }

    public function evaluation()
    {
        return $this->hasOne(N8nAtsEvaluation::class, 'application_id');
    }
}
