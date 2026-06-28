<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Laravel\Cashier\Billable;
use Spatie\Translatable\HasTranslations;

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
    ];

    public $translatable = ['name'];

    protected $casts = [
        'is_active' => 'boolean',
        'employee_count' => 'integer',
    ];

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
}
