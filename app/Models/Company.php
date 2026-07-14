<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Laravel\Cashier\Billable;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read \App\Models\Plan|null $plan
 * @property-read int $active_users_count
 */
class Company extends Model
{
    use Billable, HasTranslations;

    protected $fillable = [
        'name',
        'name_en',
        'join_code',
        'email',
        'phone',
        'website',
        'address',
        'logo',
        'industry',
        'employee_count',
        'is_active',
        'plan_id',
        'subscription_status',
        'trial_ends_at',
        'subscription_ends_at',
        'paymob_order_id',
    ];

    public $translatable = ['name'];

    protected $casts = [
        'is_active' => 'boolean',
        'employee_count' => 'integer',
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($company) {
            // Set 14-day free trial on creation
            if (empty($company->trial_ends_at)) {
                $company->trial_ends_at = now()->addDays(14);
            }
        });
    }

    /**
     * Get all users belonging to this company
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get active users count
     */
    public function getActiveUsersCountAttribute(): int
    {
        return $this->users()->where('employment_status', 'active')->count();
    }

    /**
     * Generate unique join code
     */
    public static function generateJoinCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (self::where('join_code', $code)->exists());

        return $code;
    }

    /**
     * Verify join code
     */
    public static function verifyJoinCode(string $code): ?self
    {
        return self::where('join_code', $code)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get company by join code
     */
    public static function findByJoinCode(string $code): ?self
    {
        return self::where('join_code', $code)->first();
    }

    /**
     * Update employee count
     */
    public function updateEmployeeCount(): void
    {
        $this->update([
            'employee_count' => $this->users()->count(),
        ]);
    }

    /**
     * Subscription Methods
     */
    public function plan(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function hasFeature($featureSlug)
    {
        if (!$this->plan) return false;
        
        return $this->plan->features()->where('slug', $featureSlug)->exists();
    }
    
    public function isOnTrial()
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }
    
    public function hasActiveSubscription()
    {
        if ($this->isOnTrial()) return true;
        
        return $this->subscription_status === 'active' && 
               ($this->subscription_ends_at === null || $this->subscription_ends_at->isFuture());
    }
}
