<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read \App\Models\Company|null $company
 * @property-read \App\Models\User|null $reviewer
 * @property-read \App\Models\User|null $user
 * @property-read string $avatar_url
 */
class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'email',
        'phone',
        'position',
        'resume_path',
        'cover_letter',
        'status',
        'source',
        'notes',
        'applied_at',
        'reviewed_at',
        'reviewed_by',
        'ai_score',
        'match_percentage',
        'ai_analysis',
        'skills',
        'experience_years',
        'education',
        'ranking_score',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'ai_analysis' => 'array',
        'skills' => 'array',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function reviewer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the user account associated with this applicant (if hired).
     */
    public function user(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(User::class, 'email', 'email');
    }

    /**
     * Get the applicant's avatar URL.
     */
    public function getAvatarUrlAttribute(): string
    {
        // Check if there's a user with the same email (hired employee)
        if ($this->user && $this->user->avatar) {
            // Use the user's actual avatar
            return $this->user->avatar_url;
        }

        // Generate avatar using ui-avatars.com with applicant name
        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=00838f&color=fff&size=200';
    }
}
