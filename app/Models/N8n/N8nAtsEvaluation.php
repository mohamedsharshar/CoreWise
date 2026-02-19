<?php

namespace App\Models\N8n;

use Illuminate\Database\Eloquent\Model;

class N8nAtsEvaluation extends Model
{
    protected $connection = 'n8n';
    protected $table = 'ats_evaluations';
    public $timestamps = false;

    protected $fillable = [
        'application_id',
        'candidate_id',
        'job_id',
        'model',
        'overall_score',
        'skills_score',
        'experience_score',
        'education_score',
        'language_score',
        'recommendation',
        'strengths',
        'gaps',
        'suggested_questions',
        'summary',
        'raw_json',
    ];

    protected $casts = [
        'strengths' => 'array',
        'gaps' => 'array',
        'suggested_questions' => 'array',
        'raw_json' => 'array',
        'created_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(N8nApplication::class, 'application_id');
    }

    public function candidate()
    {
        return $this->belongsTo(N8nCandidate::class, 'candidate_id');
    }

    public function job()
    {
        return $this->belongsTo(N8nJob::class, 'job_id');
    }
}
