<?php

namespace App\Http\Controllers;

use App\Events\TaskChanged;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Show the form for creating a new task
     */
    public function create()
    {
        return view('jobs.create');
    }

    /**
     * Store a newly created task
     */
    public function store(Request $request)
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
            'due_date' => 'required|date',
            'category' => 'nullable|string',
            'subtasks' => 'nullable|array',
            'subtasks.*' => 'nullable|string|max:255',
        ]);

        $validated['assigned_by'] = Auth::id();
        $validated['status'] = 'todo';
        $validated['progress'] = 0;

        $task = Task::create($validated);

        // Create subtasks if provided
        if ($request->has('subtasks') && is_array($request->subtasks)) {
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

        $this->broadcastTask($task, 'task.created');

        return redirect()->route('dashboard.jobs')->with('success', __('tasks.task_created_successfully'));
    }

    /**
     * Show the form for editing the specified task
     */
    public function edit($taskId)
    {
        $task = Task::findOrFail($taskId);
        return view('jobs.edit', compact('task'));
    }

    /**
     * Update the specified task
     */
    public function update(Request $request, Task $task)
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
            'due_date' => 'required|date',
            'category' => 'nullable|string',
            'status' => 'nullable|in:todo,in_progress,review,done',
            'subtasks' => 'nullable|array',
            'subtasks.*' => 'nullable|string|max:255',
        ]);

        $task->update($validated);

        // Update subtasks if provided
        if ($request->has('subtasks')) {
            // Delete existing subtasks
            $task->subtasks()->delete();

            // Create new subtasks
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

        $this->broadcastTask($task, 'task.updated');

        return redirect()->route('dashboard.jobs')->with('success', __('tasks.task_updated_successfully'));
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task)
    {
        $user = auth()->user();
        
        if (! $user->company_id && ! $user->hasRole('super-admin')) {
            abort(403, 'ليس لديك صلاحية لإدارة المهام');
        }

        if (! $user->hasRole(['admin', 'super-admin'])) {
            abort(403, 'ليس لديك صلاحية لإدارة المهام');
        }

        // Protect against cross-company deletion.
        if ($user->company_id && $task->assignedTo && $task->assignedTo->company_id !== $user->company_id) {
            abort(403, 'غير مصرح لك بحذف هذه المهمة');
        }

        $this->broadcastTask($task, 'task.deleted');
        $task->delete();

        return redirect()->route('dashboard.jobs')->with('success', __('tasks.task_deleted_successfully'));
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
