<?php

namespace App\Events;

use App\Models\Task;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Task $task,
        private string $eventName = 'task.updated',
        private ?int $targetUserId = null,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('tasks.'.($this->targetUserId ?? $this->task->assigned_to)),
        ];
    }

    public function broadcastWith(): array
    {
        $this->task->loadMissing([
            'assignedTo:id,name,avatar',
            'assignedBy:id,name,avatar',
            'subtasks:id,task_id,title,is_completed,order',
        ]);

        return [
            'task' => [
                'id' => $this->task->id,
                'title' => $this->task->title,
                'description' => $this->task->description,
                'status' => $this->task->status,
                'priority' => $this->task->priority,
                'progress' => $this->task->progress,
                'due_date' => $this->task->due_date?->format('Y-m-d'),
                'category' => $this->task->category,
                'tags' => $this->task->tags ?? [],
                'assigned_to' => $this->task->assigned_to,
                'assigned_by' => $this->task->assigned_by,
                'assigned_to_user' => $this->task->assignedTo ? [
                    'id' => $this->task->assignedTo->id,
                    'name' => $this->task->assignedTo->name,
                    'avatar' => $this->task->assignedTo->avatar_url ?? null,
                ] : null,
                'assigned_by_user' => $this->task->assignedBy ? [
                    'id' => $this->task->assignedBy->id,
                    'name' => $this->task->assignedBy->name,
                    'avatar' => $this->task->assignedBy->avatar_url ?? null,
                ] : null,
                'subtasks' => $this->task->subtasks->map(function ($subtask) {
                    return [
                        'id' => $subtask->id,
                        'title' => $subtask->title,
                        'is_completed' => (bool) $subtask->is_completed,
                        'order' => (int) $subtask->order,
                    ];
                })->values(),
                'created_at' => $this->task->created_at?->format('Y-m-d H:i:s'),
                'updated_at' => $this->task->updated_at?->format('Y-m-d H:i:s'),
            ],
        ];
    }

    public function broadcastAs(): string
    {
        return $this->eventName;
    }
}
