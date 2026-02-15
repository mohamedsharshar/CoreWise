<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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

