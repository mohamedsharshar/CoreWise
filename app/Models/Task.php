<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'assigned_to',
        'assigned_by',
        'priority',
        'status',
        'due_date',
        'estimated_hours',
        'actual_hours',
        'progress',
        'category',
        'tags',
        'started_at',
        'completed_at',
        'timer_running',
        'timer_started_at',
        'total_time_seconds',
    ];

    protected $casts = [
        'due_date' => 'date',
        'estimated_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
        'progress' => 'integer',
        'tags' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'timer_running' => 'boolean',
        'timer_started_at' => 'datetime',
        'total_time_seconds' => 'integer',
    ];

    /**
     * Get the user assigned to this task
     */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the user who assigned this task
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Get comments for this task
     */
    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get attachments for this task
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(TaskAttachment::class);
    }

    /**
     * Get time logs for this task
     */
    public function timeLogs(): HasMany
    {
        return $this->hasMany(TaskTimeLog::class)->orderBy('started_at', 'desc');
    }

    /**
     * Get subtasks for this task
     */
    public function subtasks(): HasMany
    {
        return $this->hasMany(Subtask::class)->orderBy('order');
    }

    /**
     * Calculate progress based on completed subtasks
     */
    public function calculateSubtaskProgress(): int
    {
        $total = $this->subtasks()->count();
        if ($total === 0) return 0;

        $completed = $this->subtasks()->where('is_completed', true)->count();
        return (int) round(($completed / $total) * 100);
    }

    /**
     * Get active time log (timer running)
     */
    public function activeTimeLog()
    {
        return $this->hasOne(TaskTimeLog::class)
            ->whereNull('ended_at')
            ->latest('started_at');
    }

    /**
     * Scope for tasks assigned to a specific user
     */
    public function scopeAssignedToUser($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    /**
     * Scope for tasks by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for overdue tasks
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                     ->whereNotIn('status', ['done', 'cancelled']);
    }

    /**
     * Check if task is overdue
     */
    public function isOverdue(): bool
    {
        return $this->due_date &&
               $this->due_date->isPast() &&
               !in_array($this->status, ['done', 'cancelled']);
    }

    /**
     * Get priority badge color
     */
    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'urgent' => 'red',
            'high' => 'orange',
            'medium' => 'yellow',
            'low' => 'green',
            default => 'gray',
        };
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'todo' => 'gray',
            'in_progress' => 'blue',
            'review' => 'purple',
            'done' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }

    /**
     * Get total time in human readable format
     */
    public function getTotalTimeHumanAttribute(): string
    {
        $seconds = $this->total_time_seconds;

        if ($seconds === 0) {
            return '0h 0m';
        }

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);

        return "{$hours}h {$minutes}m";
    }

    /**
     * Get current timer duration (if running)
     */
    public function getCurrentTimerDuration(): int
    {
        if (!$this->timer_running || !$this->timer_started_at) {
            return 0;
        }

        return now()->diffInSeconds($this->timer_started_at);
    }

    /**
     * Start timer
     */
    public function startTimer($userId): void
    {
        if ($this->timer_running) {
            return; // Already running
        }

        $this->update([
            'timer_running' => true,
            'timer_started_at' => now(),
            'status' => $this->status === 'todo' ? 'in_progress' : $this->status,
            'started_at' => $this->started_at ?? now(),
        ]);

        // Create time log entry
        TaskTimeLog::create([
            'task_id' => $this->id,
            'user_id' => $userId,
            'started_at' => now(),
        ]);
    }

    /**
     * Pause/Stop timer
     */
    public function pauseTimer(): void
    {
        if (!$this->timer_running) {
            return; // Not running
        }

        // Get active time log
        $activeLog = $this->activeTimeLog;

        if ($activeLog) {
            $activeLog->update([
                'ended_at' => now(),
            ]);
            $activeLog->calculateDuration();

            // Add duration to total
            $this->increment('total_time_seconds', $activeLog->duration_seconds);
        }

        $this->update([
            'timer_running' => false,
            'timer_started_at' => null,
        ]);

        // Update actual hours
        $this->update([
            'actual_hours' => round($this->total_time_seconds / 3600, 2),
        ]);
    }
}
