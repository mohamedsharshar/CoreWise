<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $annual_total
 * @property int $sick_total
 * @property int $personal_total
 * @property int $travel_total
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Company|null $company
 */
class LeaveBalance extends Model
{
    protected $fillable = [
        'user_id',
        'year',
        'annual_leave',
        'sick_leave',
        'personal_leave',
        'travel_allowance',
        'annual_used',
        'sick_used',
        'personal_used',
        'travel_used',
    ];

    protected $casts = [
        'annual_leave' => 'decimal:2',
        'sick_leave' => 'decimal:2',
        'personal_leave' => 'decimal:2',
        'travel_allowance' => 'decimal:2',
        'annual_used' => 'decimal:2',
        'sick_used' => 'decimal:2',
        'personal_used' => 'decimal:2',
        'travel_used' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get remaining balance for a leave type
     */
    public function getRemaining(string $type): float
    {
        $total = $this->{$type.'_leave'} ?? $this->{$type.'_allowance'} ?? 0;
        $used = $this->{$type.'_used'} ?? 0;

        return max(0, $total - $used);
    }

    /**
     * Use leave days
     */
    public function useLeave(string $type, float $days): bool
    {
        $usedField = $type.'_used';

        if (! in_array($usedField, $this->getFillable(), true)) {
            return false;
        }

        $remaining = $this->getRemaining($type);

        if ($days > $remaining) {
            return false;
        }

        $this->$usedField += $days;
        $this->save();

        return true;
    }

    /**
     * Get or create balance for user and year
     */
    public static function getOrCreateForUser(int $userId, ?int $year = null): self
    {
        $year = $year ?? date('Y');

        return self::firstOrCreate(
            ['user_id' => $userId, 'year' => $year],
            [
                'annual_leave' => 21,
                'sick_leave' => 14,
                'personal_leave' => 5,
                'travel_allowance' => 6,
            ]
        );
    }
}
