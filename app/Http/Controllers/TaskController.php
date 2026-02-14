<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Store a newly created task
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'required|date',
            'category' => 'nullable|string',
        ]);

        $validated['assigned_by'] = auth()->id();
        $validated['status'] = 'todo';
        $validated['progress'] = 0;

        Task::create($validated);

        return redirect()->route('dashboard.jobs')->with('success', 'تم إضافة المهمة بنجاح');
    }

    /**
     * Update the specified task
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'required|date',
            'category' => 'nullable|string',
            'status' => 'nullable|in:todo,in_progress,review,done',
        ]);

        $task->update($validated);

        return redirect()->route('dashboard.jobs')->with('success', 'تم تحديث المهمة بنجاح');
    }
}
