<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $attendees
 */
class CalendarEvent extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'type',
        'description',
        'date',
        'start_time',
        'end_time',
        'location',
        'is_online',
        'meeting_link',
        'color',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'is_online' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\User, $this>
     */
    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'calendar_event_user');
    }

    /**
     * Scope to get only past events
     */
    public function scopePast($query)
    {
        return $query->where('date', '<', today());
    }

    /**
     * Scope to get only upcoming events
     */
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', today());
    }

    /**
     * Check if event is in the past
     */
    public function isPast(): bool
    {
        return $this->date->isPast();
    }
}
