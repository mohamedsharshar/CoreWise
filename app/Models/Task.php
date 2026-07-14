<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read \App\Models\User|null $assignedTo
 * @property-read \App\Models\User|null $assignedBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TaskComment> $comments
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TaskAttachment> $attachments
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TaskTimeLog> $timeLogs
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Subtask> $subtasks
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TimeExtensionRequest> $extensionRequests
 * @property-read \App\Models\TaskTimeLog|null $activeTimeLog
 */
class Task extends Model
{
    use HasFactory, HasTranslations;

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
        'order',
    ];

    public $translatable = ['title', 'description'];

    protected $casts = [
        'due_date' => 'datetime',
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
     * Get time extension requests for this task
     */
    public function extensionRequests(): HasMany
    {
        return $this->hasMany(TimeExtensionRequest::class)->orderBy('created_at', 'desc');
    }

    /**
     * Check if task has pending extension request
     */
    public function hasPendingExtensionRequest(): bool
    {
        return $this->extensionRequests()->where('status', 'pending')->exists();
    }

    /**
     * Get remaining time in seconds
     */
    public function getRemainingSecondsAttribute(): int
    {
        $estimatedSeconds = ($this->estimated_hours ?? 0) * 3600;
        $spentSeconds = $this->total_time_seconds ?? 0;

        // Add current timer duration if running
        if ($this->timer_running && $this->timer_started_at) {
            $spentSeconds += abs((int) now()->diffInSeconds($this->timer_started_at));
        }

        return max(0, $estimatedSeconds - $spentSeconds);
    }

    /**
     * Check if time has exceeded
     */
    public function isTimeExceeded(): bool
    {
        return $this->remaining_seconds <= 0 && $this->estimated_hours > 0;
    }

    /**
     * Calculate progress based on completed subtasks
     */
    public function calculateSubtaskProgress(): int
    {
        return $this->calculateDynamicProgress();
    }

    /**
     * Calculate dynamic progress based on status, subtasks, and time
     */
    public function calculateDynamicProgress(): int
    {
        if ($this->status === 'done') {
            return 100;
        }
        

        $progress = 0;
        $totalSubtasks = $this->subtasks()->count();
        
        if ($totalSubtasks > 0) {
            $completed = $this->subtasks()->where('is_completed', true)->count();
            $progress = (int) round(($completed / $totalSubtasks) * 100);
        } else {
            $estimatedSeconds = ($this->estimated_hours ?? 0) * 3600;
            if ($estimatedSeconds > 0) {
                $spentSeconds = $this->total_time_seconds ?? 0;
                if ($this->timer_running && $this->timer_started_at) {
                    $spentSeconds += abs((int) now()->diffInSeconds($this->timer_started_at));
                }
                $progress = (int) round(($spentSeconds / $estimatedSeconds) * 100);
                $progress = min(99, $progress); // Cap at 99% unless status is 'done'
            }
        }
        
        return $progress;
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
               ! in_array($this->status, ['done', 'cancelled']);
    }

    /**
     * Get priority badge color
     */
    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority) {
            'urgent' => 'red',
            'high' => 'orange',
            'medium' => 'yellow',
            'low' => 'green',
        };
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'todo' => 'gray',
            'in_progress' => 'blue',
            'review' => 'purple',
            'done' => 'green',
            'cancelled' => 'red',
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
        if (! $this->timer_running || ! $this->timer_started_at) {
            return 0;
        }

        return abs((int) now()->diffInSeconds($this->timer_started_at));
    }

    /**
     * Start timer
     */
    public function startTimer($userId): void
    {
        if ($this->timer_running) {
            return; // Already running
        }

        // Don't start timer if task is done
        if ($this->status === 'done') {
            return;
        }

        // Don't start timer if time is already exceeded
        if ($this->isTimeExceeded()) {
            return;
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
        $this->pauseTimerAt(now());
    }

    /**
     * Pause/Stop timer at a specific timestamp.
     */
    public function pauseTimerAt($stoppedAt = null, ?string $note = null): void
    {
        if (! $this->timer_running) {
            return; // Not running
        }

        $stoppedAt = $stoppedAt ? Carbon::parse($stoppedAt) : now();

        // Calculate duration from timer_started_at to stoppedAt (always positive using abs)
        $duration = 0;
        if ($this->timer_started_at) {
            $startTime = Carbon::parse($this->timer_started_at);

            if ($stoppedAt->lt($startTime)) {
                $stoppedAt = $startTime->copy();
            }

            $duration = abs(intval($stoppedAt->diffInSeconds($startTime)));
        }

        // Get active time log and close it
        $activeLog = $this->activeTimeLog()->first();
        if ($activeLog) {
            $updates = [
                'ended_at' => $stoppedAt,
                'duration_seconds' => $duration,
            ];

            if ($note !== null && trim($note) !== '') {
                $existingNote = trim((string) $activeLog->note);
                $updates['note'] = $existingNote !== ''
                    ? $existingNote.' | '.trim($note)
                    : trim($note);
            }

            $activeLog->update($updates);
        }

        // Calculate new total (always positive)
        $newTotal = max(0, intval($this->total_time_seconds ?? 0) + $duration);

        // Add duration to total and stop timer
        $this->update([
            'total_time_seconds' => $newTotal,
            'timer_running' => false,
            'timer_started_at' => null,
            'actual_hours' => round($newTotal / 3600, 2),
        ]);
        
        // Update progress dynamically based on new time
        $this->update([
            'progress' => $this->calculateDynamicProgress()
        ]);
    }

    /**
     * Auto-stop timer if conditions are met
     * Returns true if timer was stopped
     */
    public function autoStopTimerIfNeeded(): bool
    {
        if (! $this->timer_running) {
            return false;
        }

        // Stop if task is done
        if ($this->status === 'done') {
            $this->pauseTimer();

            return true;
        }

        // Stop if time exceeded
        $estimatedSeconds = ($this->estimated_hours ?? 0) * 3600;
        $currentSpent = ($this->total_time_seconds ?? 0);

        if ($this->timer_started_at) {
            $currentSpent += abs((int) now()->diffInSeconds($this->timer_started_at));
        }

        if ($estimatedSeconds > 0 && $currentSpent >= $estimatedSeconds) {
            $stoppedAt = now();

            // Cap recorded duration exactly at the estimated limit when possible.
            if ($this->timer_started_at) {
                $alreadyRecorded = max(0, intval($this->total_time_seconds ?? 0));
                $secondsUntilCap = max(0, $estimatedSeconds - $alreadyRecorded);
                $stoppedAt = Carbon::parse($this->timer_started_at)->copy()->addSeconds($secondsUntilCap);
            }

            $this->pauseTimerAt($stoppedAt, 'Auto-stopped when estimated time was reached.');

            return true;
        }

        return false;
    }
}
