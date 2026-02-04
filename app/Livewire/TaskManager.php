<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\Subtask;
use Illuminate\Support\Facades\Auth;

class TaskManager extends Component
{
    public $selectedTask = null;
    public $showTaskModal = false;
    public $filterStatus = 'all';
    public $filterPriority = 'all';
    public $searchTerm = '';

    // Task update properties
    public $taskStatus;
    public $taskProgress;
    public $actualHours;
    public $newComment = '';

    // Timer
    public $timerRunning = false;
    public $timerSeconds = 0;
    public $estimatedHours = null;
    public $taskEstimatedHours = null; // For modal

    // Subtasks
    public $newSubtaskTitle = '';
    public $subtasks = [];

    protected $listeners = ['refreshTasks' => '$refresh', 'updateTimer' => 'updateTimerDisplay'];

    public function mount()
    {
        //
    }

    public function getTasks()
    {
        $query = Task::with(['assignedBy', 'comments', 'attachments'])
            ->assignedToUser(Auth::id())
            ->orderBy('created_at', 'desc');

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterPriority !== 'all') {
            $query->where('priority', $this->filterPriority);
        }

        if ($this->searchTerm) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $this->searchTerm . '%');
            });
        }

        return $query->get();
    }

    public function getTasksByStatus($status)
    {
        return Task::with(['assignedBy'])
            ->assignedToUser(Auth::id())
            ->where('status', $status)
            ->orderBy('priority', 'desc')
            ->orderBy('due_date', 'asc')
            ->get();
    }

    public function openTask($taskId)
    {
        $this->selectedTask = Task::with(['assignedBy', 'assignedTo', 'comments.user', 'attachments.uploadedBy', 'timeLogs.user', 'subtasks'])
            ->findOrFail($taskId);

        $this->taskStatus = $this->selectedTask->status;
        $this->taskProgress = $this->selectedTask->progress;
        $this->actualHours = $this->selectedTask->actual_hours;
        $this->timerRunning = $this->selectedTask->timer_running;
        $this->timerSeconds = $this->selectedTask->total_time_seconds;
        $this->taskEstimatedHours = $this->selectedTask->estimated_hours;
        $this->subtasks = $this->selectedTask->subtasks->toArray();

        $this->showTaskModal = true;
    }

    public function closeTaskModal()
    {
        $this->showTaskModal = false;
        $this->selectedTask = null;
        $this->newComment = '';
        $this->newSubtaskTitle = '';
        $this->subtasks = [];
        $this->reset(['taskStatus', 'taskProgress', 'actualHours']);
    }

    public function updateTaskStatus()
    {
        if (!$this->selectedTask) return;

        // Validate status is selected
        if (!$this->taskStatus) {
            session()->flash('error', 'يرجى اختيار حالة المهمة');
            return;
        }

        $this->selectedTask->update([
            'status' => $this->taskStatus,
            'progress' => $this->taskProgress,
            'actual_hours' => $this->actualHours,
            'started_at' => $this->taskStatus === 'in_progress' && !$this->selectedTask->started_at
                ? now()
                : $this->selectedTask->started_at,
            'completed_at' => $this->taskStatus === 'done'
                ? now()
                : null,
        ]);

        $this->selectedTask->refresh();

        // Show success notification and keep modal open for feedback
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'تم تحديث حالة المهمة بنجاح'
        ]);

        // Close modal after short delay for user feedback
        $this->showTaskModal = false;
        $this->selectedTask = null;
    }

    public function addComment()
    {
        if (!$this->selectedTask || !$this->newComment) return;

        $this->validate([
            'newComment' => 'required|string|min:3|max:1000',
        ]);

        TaskComment::create([
            'task_id' => $this->selectedTask->id,
            'user_id' => Auth::id(),
            'comment' => $this->newComment,
        ]);

        $this->newComment = '';

        // Reload task with comments
        $this->selectedTask = Task::with(['assignedBy', 'assignedTo', 'comments.user', 'attachments.uploadedBy', 'timeLogs.user'])
            ->findOrFail($this->selectedTask->id);

        session()->flash('success', __('tasks.comment_added_successfully'));
    }

    public function startTimer()
    {
        if (!$this->selectedTask) return;

        // Validate that estimated hours is set
        if (!$this->taskEstimatedHours || $this->taskEstimatedHours <= 0) {
            session()->flash('error', __('tasks.estimation_required'));
            return;
        }

        // Save estimated hours before starting timer
        $this->selectedTask->update([
            'estimated_hours' => $this->taskEstimatedHours,
            'status' => 'in_progress',
            'started_at' => $this->selectedTask->started_at ?? now(),
        ]);

        $this->selectedTask->startTimer(Auth::id());
        $this->selectedTask->refresh();

        $this->timerRunning = true;
        $this->taskStatus = 'in_progress';
        session()->flash('success', __('tasks.timer_started'));
        $this->dispatch('refreshTasks');
        $this->dispatch('timerStarted');
    }

    public function pauseTimer()
    {
        if (!$this->selectedTask) return;

        $this->selectedTask->pauseTimer();
        $this->selectedTask->refresh();

        $this->timerRunning = false;
        $this->timerSeconds = $this->selectedTask->total_time_seconds;
        $this->actualHours = $this->selectedTask->actual_hours;

        session()->flash('success', __('tasks.timer_paused'));
        $this->dispatch('refreshTasks');
        $this->dispatch('timerStopped', ['spentSeconds' => $this->timerSeconds]);
    }

    public function updateTimerDisplay()
    {
        if ($this->selectedTask && $this->selectedTask->timer_running) {
            $this->timerSeconds = $this->selectedTask->total_time_seconds + $this->selectedTask->getCurrentTimerDuration();
        }
    }

    public function startTaskWithEstimation($taskId)
    {
        if (!$this->estimatedHours || $this->estimatedHours <= 0) {
            session()->flash('error', __('tasks.estimation_required'));
            return;
        }

        $task = Task::findOrFail($taskId);
        $task->update([
            'estimated_hours' => $this->estimatedHours,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $task->startTimer(Auth::id());

        $this->estimatedHours = null;
        session()->flash('success', __('tasks.task_started_successfully'));
        $this->dispatch('refreshTasks');
    }

    public function updateEstimatedHours()
    {
        if (!$this->selectedTask || !$this->taskEstimatedHours || $this->taskEstimatedHours <= 0) {
            session()->flash('error', __('tasks.invalid_estimation'));
            return;
        }

        $this->selectedTask->update([
            'estimated_hours' => $this->taskEstimatedHours,
        ]);

        $this->selectedTask->refresh();
        session()->flash('success', __('tasks.estimation_updated'));
    }

    public function updatedTaskEstimatedHours()
    {
        // Auto-save when value changes
        if ($this->selectedTask && $this->taskEstimatedHours >= 0) {
            $this->selectedTask->update([
                'estimated_hours' => $this->taskEstimatedHours,
            ]);
            $this->selectedTask->refresh();
        }
    }

    // Time increment/decrement methods
    public function incrementHours()
    {
        $this->taskEstimatedHours = ($this->taskEstimatedHours ?? 0) + 1;
        if ($this->taskEstimatedHours > 24) $this->taskEstimatedHours = 24;
        $this->saveEstimatedHours();
    }

    public function decrementHours()
    {
        $hours = floor($this->taskEstimatedHours ?? 0);
        $minutes = (($this->taskEstimatedHours ?? 0) - $hours) * 60;
        $hours = max(0, $hours - 1);
        $this->taskEstimatedHours = $hours + ($minutes / 60);
        $this->saveEstimatedHours();
    }

    public function incrementMinutes()
    {
        $hours = floor($this->taskEstimatedHours ?? 0);
        $minutes = (($this->taskEstimatedHours ?? 0) - $hours) * 60;
        $minutes += 15; // Add 15 minutes
        if ($minutes >= 60) {
            $minutes = 0;
            $hours++;
        }
        if ($hours > 24) {
            $hours = 24;
            $minutes = 0;
        }
        $this->taskEstimatedHours = $hours + ($minutes / 60);
        $this->saveEstimatedHours();
    }

    public function decrementMinutes()
    {
        $hours = floor($this->taskEstimatedHours ?? 0);
        $minutes = (($this->taskEstimatedHours ?? 0) - $hours) * 60;
        $minutes -= 15; // Subtract 15 minutes
        if ($minutes < 0) {
            if ($hours > 0) {
                $hours--;
                $minutes = 45;
            } else {
                $minutes = 0;
            }
        }
        $this->taskEstimatedHours = $hours + ($minutes / 60);
        $this->saveEstimatedHours();
    }

    private function saveEstimatedHours()
    {
        if ($this->selectedTask) {
            $this->selectedTask->update([
                'estimated_hours' => $this->taskEstimatedHours,
            ]);
            $this->selectedTask->refresh();
        }
    }

    // Subtask methods
    public function addSubtask()
    {
        if (!$this->selectedTask || !$this->newSubtaskTitle) return;

        $this->validate([
            'newSubtaskTitle' => 'required|string|min:2|max:255',
        ]);

        $maxOrder = Subtask::where('task_id', $this->selectedTask->id)->max('order') ?? 0;

        Subtask::create([
            'task_id' => $this->selectedTask->id,
            'title' => $this->newSubtaskTitle,
            'is_completed' => false,
            'order' => $maxOrder + 1,
        ]);

        $this->newSubtaskTitle = '';
        $this->refreshSubtasks();
        $this->updateProgressFromSubtasks();
    }

    public function toggleSubtask($subtaskId)
    {
        $subtask = Subtask::find($subtaskId);
        if ($subtask && $subtask->task_id === $this->selectedTask->id) {
            $subtask->update(['is_completed' => !$subtask->is_completed]);
            $this->refreshSubtasks();
            $this->updateProgressFromSubtasks();
        }
    }

    public function deleteSubtask($subtaskId)
    {
        $subtask = Subtask::find($subtaskId);
        if ($subtask && $subtask->task_id === $this->selectedTask->id) {
            $subtask->delete();
            $this->refreshSubtasks();
            $this->updateProgressFromSubtasks();
        }
    }

    private function refreshSubtasks()
    {
        $this->selectedTask->refresh();
        $this->subtasks = $this->selectedTask->subtasks->toArray();
    }

    private function updateProgressFromSubtasks()
    {
        if (!$this->selectedTask) return;

        $progress = $this->selectedTask->calculateSubtaskProgress();
        $this->selectedTask->update(['progress' => $progress]);
        $this->taskProgress = $progress;
    }

    public function render()
    {
        $user = Auth::user();

        $todoTasks = Task::with(['assignedBy'])
            ->assignedToUser($user->id)
            ->where('status', 'todo')
            ->orderBy('priority', 'desc')
            ->orderBy('due_date', 'asc')
            ->get();

        $inProgressTasks = Task::with(['assignedBy'])
            ->assignedToUser($user->id)
            ->where('status', 'in_progress')
            ->orderBy('priority', 'desc')
            ->orderBy('due_date', 'asc')
            ->get();

        $reviewTasks = Task::with(['assignedBy'])
            ->assignedToUser($user->id)
            ->where('status', 'review')
            ->orderBy('priority', 'desc')
            ->orderBy('due_date', 'asc')
            ->get();

        $doneTasks = Task::with(['assignedBy'])
            ->assignedToUser($user->id)
            ->where('status', 'done')
            ->orderBy('completed_at', 'desc')
            ->get();

        $stats = [
            'total' => Task::assignedToUser($user->id)->count(),
            'todo' => $todoTasks->count(),
            'in_progress' => $inProgressTasks->count(),
            'review' => $reviewTasks->count(),
            'done' => $doneTasks->count(),
            'overdue' => Task::assignedToUser($user->id)->overdue()->count(),
        ];

        return view('livewire.task-manager', [
            'todoTasks' => $todoTasks,
            'inProgressTasks' => $inProgressTasks,
            'reviewTasks' => $reviewTasks,
            'doneTasks' => $doneTasks,
            'stats' => $stats,
        ]);
    }
}
