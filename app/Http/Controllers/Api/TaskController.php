<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Events\TaskChanged;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Task::query()->with([
            'assignedTo:id,name,avatar',
            'assignedBy:id,name,avatar',
            'subtasks:id,task_id,title,is_completed,order',
        ]);

        if (! $user->hasRole(['admin', 'super-admin'])) {
            $query->where(function ($filter) use ($user) {
                $filter->where('assigned_to', $user->id)
                    ->orWhere('assigned_by', $user->id);
            });
        } elseif ($user->company_id) {
            $query->whereHas('assignedTo', function ($companyScope) use ($user) {
                $companyScope->where('company_id', $user->company_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->string('priority'));
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->integer('assigned_to'));
        }

        if ($request->filled('search')) {
            $search = '%'.$request->string('search').'%';
            $query->where(function ($filter) use ($search) {
                $filter->where('title', 'like', $search)
                    ->orWhere('description', 'like', $search);
            });
        }

        $perPage = (int) $request->integer('per_page', 20);
        $tasks = $query->orderByDesc('created_at')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $tasks->getCollection()->map(fn (Task $task) => $this->buildTaskPayload($task)),
            'meta' => [
                'current_page' => $tasks->currentPage(),
                'last_page' => $tasks->lastPage(),
                'per_page' => $tasks->perPage(),
                'total' => $tasks->total(),
            ],
        ]);
    }

    public function show(Task $task, Request $request): JsonResponse
    {
        $this->authorizeTaskAccess($task, $request->user());

        $task->load([
            'assignedTo:id,name,avatar',
            'assignedBy:id,name,avatar',
            'subtasks:id,task_id,title,is_completed,order',
        ]);

        return response()->json([
            'success' => true,
            'data' => $this->buildTaskPayload($task),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|array',
            'title.en' => 'required|string|max:255',
            'title.ar' => 'required|string|max:255',
            'description' => 'nullable|array',
            'description.en' => 'nullable|string',
            'description.ar' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|array',
            'tags.*' => 'nullable|string|max:50',
            'subtasks' => 'nullable|array',
            'subtasks.*' => 'nullable|string|max:255',
        ]);

        $validated['assigned_by'] = Auth::id();
        $validated['status'] = 'todo';
        $validated['progress'] = 0;

        $task = Task::create($validated);

        if (! empty($validated['subtasks'])) {
            foreach ($validated['subtasks'] as $index => $subtaskTitle) {
                if (! empty($subtaskTitle)) {
                    $task->subtasks()->create([
                        'title' => $subtaskTitle,
                        'order' => $index,
                        'is_completed' => false,
                    ]);
                }
            }
        }

        $task->load([
            'assignedTo:id,name,avatar',
            'assignedBy:id,name,avatar',
            'subtasks:id,task_id,title,is_completed,order',
        ]);

        $this->broadcastTask($task, 'task.created');

        return response()->json([
            'success' => true,
            'data' => $this->buildTaskPayload($task),
        ], 201);
    }

    public function update(Task $task, Request $request): JsonResponse
    {
        $this->authorizeTaskAccess($task, $request->user());

        $validated = $request->validate([
            'title' => 'sometimes|required|array',
            'title.en' => 'sometimes|required|string|max:255',
            'title.ar' => 'sometimes|required|string|max:255',
            'description' => 'nullable|array',
            'description.en' => 'nullable|string',
            'description.ar' => 'nullable|string',
            'assigned_to' => 'sometimes|required|exists:users,id',
            'priority' => 'sometimes|required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'category' => 'nullable|string|max:100',
            'status' => 'sometimes|required|in:todo,in_progress,review,done,cancelled',
            'progress' => 'nullable|integer|min:0|max:100',
            'tags' => 'nullable|array',
            'tags.*' => 'nullable|string|max:50',
            'subtasks' => 'nullable|array',
            'subtasks.*' => 'nullable|string|max:255',
        ]);

        $task->update($validated);

        if ($request->has('subtasks')) {
            $task->subtasks()->delete();

            if (is_array($request->subtasks)) {
                foreach ($request->subtasks as $index => $subtaskTitle) {
                    if (! empty($subtaskTitle)) {
                        $task->subtasks()->create([
                            'title' => $subtaskTitle,
                            'order' => $index,
                            'is_completed' => false,
                        ]);
                    }
                }
            }
        }

        $task->load([
            'assignedTo:id,name,avatar',
            'assignedBy:id,name,avatar',
            'subtasks:id,task_id,title,is_completed,order',
        ]);

        $this->broadcastTask($task, 'task.updated');

        return response()->json([
            'success' => true,
            'data' => $this->buildTaskPayload($task),
        ]);
    }

    public function destroy(Task $task, Request $request): JsonResponse
    {
        $this->authorizeTaskAccess($task, $request->user());

        $this->broadcastTask($task, 'task.deleted');
        $task->delete();

        return response()->json([
            'success' => true,
        ]);
    }

    private function authorizeTaskAccess(Task $task, $user): void
    {
        if (! $user->hasRole(['admin', 'super-admin'])) {
            if ($task->assigned_to !== $user->id && $task->assigned_by !== $user->id) {
                abort(403, 'Unauthorized');
            }

            return;
        }

        if ($user->company_id && $task->assignedTo && $task->assignedTo->company_id !== $user->company_id) {
            abort(403, 'Unauthorized');
        }
    }

    private function buildTaskPayload(Task $task): array
    {
        return [
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status,
            'priority' => $task->priority,
            'progress' => $task->progress,
            'due_date' => $task->due_date?->format('Y-m-d'),
            'category' => $task->category,
            'tags' => $task->tags ?? [],
            'assigned_to' => $task->assigned_to,
            'assigned_by' => $task->assigned_by,
            'assigned_to_user' => $task->assignedTo ? [
                'id' => $task->assignedTo->id,
                'name' => $task->assignedTo->name,
                'avatar' => $task->assignedTo->avatar_url ?? null,
            ] : null,
            'assigned_by_user' => $task->assignedBy ? [
                'id' => $task->assignedBy->id,
                'name' => $task->assignedBy->name,
                'avatar' => $task->assignedBy->avatar_url ?? null,
            ] : null,
            'subtasks' => $task->subtasks->map(function ($subtask) {
                return [
                    'id' => $subtask->id,
                    'title' => $subtask->title,
                    'is_completed' => (bool) $subtask->is_completed,
                    'order' => (int) $subtask->order,
                ];
            })->values(),
            'created_at' => $task->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $task->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

    private function broadcastTask(Task $task, string $eventName): void
    {
        $targets = collect([$task->assigned_to, $task->assigned_by])
            ->filter()
            ->unique();

        foreach ($targets as $targetId) {
            broadcast(new TaskChanged($task, $eventName, (int) $targetId))->toOthers();
        }
    }
}
