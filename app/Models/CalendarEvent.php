<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CalendarEvent extends Model
{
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
}
