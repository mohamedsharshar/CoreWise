<?php

namespace App\Livewire;

use App\Models\Subtask;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TimeExtensionRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class TaskManager extends Component
{
    use WithPagination;

    public $selectedTask = null;

    public $showTaskModal = false;

    public $filterStatus = 'all';

    public $filterPriority = 'all';

    public $searchTerm = '';

    public $perPage = 3;

    // Task update properties
    public $taskStatus;

    public $taskProgress;

    public $actualHours;

    public $newComment = '';

    // Task CRUD properties
    public $showCreateModal = false;

    public $showEditModal = false;

    public $taskTitle = '';

    public $taskDescription = '';

    public $taskPriority = 'medium';

    public $taskDueDate = '';

    public $taskAssignedTo = null;

    public $editingTaskId = null;

    // Timer
    public $timerRunning = false;

    public $timerSeconds = 0;

    public $estimatedHours = null;

    public $taskEstimatedHours = null; // For modal

    // Subtasks
    public $newSubtaskTitle = '';

    public $subtasks = [];

    // Create modal subtasks
    public $createSubtasks = [];

    public $newCreateSubtaskTitle = '';

    // Edit modal subtasks
    public $editSubtasks = [];

    public $newEditSubtaskTitle = '';

    // Extension request
    public $extensionMinutes = 30;

    public $extensionReason = '';

    public $showExtensionModal = false;

    // Delete confirmation
    public $showDeleteModal = false;

    public $taskToDelete = null;

    protected $listeners = ['refreshTasks' => '$refresh', 'updateTimer' => 'updateTimerDisplay'];

    public function mount()
    {
        //
    }

    public function getTasks()
    {
        $user = Auth::user();
        $canManageTasks = $this->userCanManageTasks($user);

        $query = Task::with(['assignedBy', 'comments', 'attachments'])
            ->when(! $canManageTasks, function ($q) use ($user) {
                $q->assignedToUser($user->id);
            })
            ->orderBy('created_at', 'desc');

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterPriority !== 'all') {
            $query->where('priority', $this->filterPriority);
        }

        if ($this->searchTerm) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->searchTerm.'%')
                    ->orWhere('description', 'like', '%'.$this->searchTerm.'%');
            });
        }

        return $query->get();
    }

    public function getTasksByStatus($status)
    {
        $user = Auth::user();
        $canManageTasks = $this->userCanManageTasks($user);

        return Task::with(['assignedBy'])
            ->when(! $canManageTasks, function ($q) use ($user) {
                $q->assignedToUser($user->id);
            })
            ->where('status', $status)
            ->orderBy('priority', 'desc')
            ->orderBy('due_date', 'asc')
            ->get();
    }

    public function openTask($taskId)
    {
        $task = Task::with(['assignedBy', 'assignedTo', 'comments.user', 'attachments.uploadedBy', 'timeLogs.user', 'subtasks'])
            ->findOrFail($taskId);

        if (! $this->canAccessTask($task)) {
            session()->flash('error', 'غير مصرح لك بالوصول إلى هذه المهمة');

            return;
        }

        $this->selectedTask = $task;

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
        if (! $this->selectedTask) {
            return;
        }

        // Validate status is selected
        if (! $this->taskStatus) {
            session()->flash('error', 'يرجى اختيار حالة المهمة');

            return;
        }

        // Auto-stop timer if task is being marked as done
        if ($this->taskStatus === 'done' && $this->selectedTask->timer_running) {
            $this->selectedTask->pauseTimer();
        }

        $this->selectedTask->update([
            'status' => $this->taskStatus,
            'progress' => $this->taskProgress,
            'actual_hours' => $this->actualHours,
            'started_at' => $this->taskStatus === 'in_progress' && ! $this->selectedTask->started_at
                ? now()
                : $this->selectedTask->started_at,
            'completed_at' => $this->taskStatus === 'done'
                ? now()
                : null,
        ]);

        $this->selectedTask->refresh();

        // Close modal and refresh the task list
        $this->showTaskModal = false;
        $this->selectedTask = null;

        // This will trigger re-render and refresh all task lists from database
        session()->flash('success', 'تم تحديث حالة المهمة بنجاح');
    }

    public function addComment()
    {
        if (! $this->selectedTask || ! $this->newComment) {
            return;
        }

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
        if (! $this->selectedTask) {
            return;
        }

        // Validate that estimated hours is set
        if (! $this->taskEstimatedHours || $this->taskEstimatedHours <= 0) {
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
        if (! $this->selectedTask) {
            return;
        }

        // Refresh to get latest data
        $this->selectedTask->refresh();

        // Only pause if actually running
        if (! $this->selectedTask->timer_running) {
            return;
        }

        $this->selectedTask->pauseTimer();
        $this->selectedTask->refresh();

        $this->timerRunning = false;
        $this->timerSeconds = intval($this->selectedTask->total_time_seconds);
        $this->actualHours = $this->selectedTask->actual_hours;

        session()->flash('success', __('tasks.timer_paused'));
        $this->dispatch('refreshTasks');
    }

    public function pauseTaskById($taskId)
    {
        $task = Task::findOrFail($taskId);
        $user = Auth::user();

        if (! $this->isAdminUser($user) && $task->assigned_to !== $user->id) {
            return;
        }

        if (! $task->timer_running) {
            return;
        }

        $task->pauseTimer();
        $task->refresh();

        if ($this->selectedTask && $this->selectedTask->id === $task->id) {
            $this->selectedTask = $task;
            $this->timerRunning = false;
            $this->timerSeconds = intval($task->total_time_seconds);
            $this->actualHours = $task->actual_hours;
        }

        session()->flash('success', __('tasks.timer_paused'));
        $this->dispatch('refreshTasks');
    }

    public function updateTimerDisplay()
    {
        if ($this->selectedTask) {
            $this->selectedTask->refresh();

            // Auto-stop timer if needed
            $wasStopped = $this->selectedTask->autoStopTimerIfNeeded();

            if ($wasStopped) {
                $this->selectedTask->refresh();
                session()->flash('info', __('tasks.timer_auto_paused'));
            }

            $this->timerRunning = $this->selectedTask->timer_running;
            $this->timerSeconds = intval($this->selectedTask->total_time_seconds);
            if ($this->timerRunning && $this->selectedTask->timer_started_at) {
                $this->timerSeconds += abs((int) now()->diffInSeconds($this->selectedTask->timer_started_at));
            }
        }
    }

    public function updateSidebarTimer()
    {
        // This method is called by wire:poll to refresh the sidebar timer
        // The view will recalculate the values automatically
    }

    public function startTaskWithEstimation($taskId)
    {
        if (! $this->estimatedHours || $this->estimatedHours <= 0) {
            session()->flash('error', __('tasks.estimation_required'));

            return;
        }

        $task = Task::findOrFail($taskId);
        if (! $this->canAccessTask($task)) {
            session()->flash('error', 'غير مصرح لك بالوصول إلى هذه المهمة');

            return;
        }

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
        if (! $this->selectedTask || ! $this->taskEstimatedHours || $this->taskEstimatedHours <= 0) {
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
        if ($this->taskEstimatedHours > 24) {
            $this->taskEstimatedHours = 24;
        }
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
        $minutes = round((($this->taskEstimatedHours ?? 0) - $hours) * 60);
        $minutes += 1; // Add 1 minute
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
        $minutes = round((($this->taskEstimatedHours ?? 0) - $hours) * 60);
        $minutes -= 1; // Subtract 1 minute
        if ($minutes < 0) {
            if ($hours > 0) {
                $hours--;
                $minutes = 59;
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
        if (! $this->selectedTask || ! $this->newSubtaskTitle) {
            return;
        }

        // Allow HR or the assigned employee to add subtasks
        $user = Auth::user();
        if (! $this->isAdminUser($user) && $this->selectedTask->assigned_to !== $user->id) {
            session()->flash('error', 'غير مصرح لك بإضافة مهام فرعية');

            return;
        }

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

    // Add subtask to create modal list (before task is created)
    public function addCreateSubtask()
    {
        if (! $this->newCreateSubtaskTitle || strlen(trim($this->newCreateSubtaskTitle)) < 2) {
            return;
        }

        $this->createSubtasks[] = [
            'title' => trim($this->newCreateSubtaskTitle),
        ];

        $this->newCreateSubtaskTitle = '';
    }

    public function removeCreateSubtask($index)
    {
        unset($this->createSubtasks[$index]);
        $this->createSubtasks = array_values($this->createSubtasks);
    }

    public function toggleSubtask($subtaskId)
    {
        $subtask = Subtask::find($subtaskId);
        if ($subtask && $subtask->task_id === $this->selectedTask->id) {
            // Allow HR or the assigned employee
            $user = Auth::user();
            if (! $this->isAdminUser($user) && $this->selectedTask->assigned_to !== $user->id) {
                return;
            }
            $subtask->update(['is_completed' => ! $subtask->is_completed]);
            $this->refreshSubtasks();
            $this->updateProgressFromSubtasks();
        }
    }

    public function deleteSubtask($subtaskId)
    {
        $subtask = Subtask::find($subtaskId);
        if ($subtask && $subtask->task_id === $this->selectedTask->id) {
            // Allow HR or the assigned employee
            $user = Auth::user();
            if (! $this->isAdminUser($user) && $this->selectedTask->assigned_to !== $user->id) {
                return;
            }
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
        if (! $this->selectedTask) {
            return;
        }

        $progress = $this->selectedTask->calculateSubtaskProgress();
        $this->selectedTask->update(['progress' => $progress]);
        $this->taskProgress = $progress;
    }

    // Time Extension Request Methods
    public function openExtensionModal()
    {
        $this->extensionMinutes = 30;
        $this->extensionReason = '';
        $this->showExtensionModal = true;
    }

    public function closeExtensionModal()
    {
        $this->showExtensionModal = false;
        $this->extensionMinutes = 30;
        $this->extensionReason = '';
    }

    public function incrementExtensionMinutes()
    {
        $this->extensionMinutes = min(480, $this->extensionMinutes + 1); // Max 8 hours
    }

    public function decrementExtensionMinutes()
    {
        $this->extensionMinutes = max(1, $this->extensionMinutes - 1); // Min 1 minute
    }

    public function requestTimeExtension()
    {
        if (! $this->selectedTask) {
            session()->flash('error', 'لم يتم تحديد مهمة');

            return;
        }

        $this->validate([
            'extensionMinutes' => 'required|numeric|min:1|max:480',
            'extensionReason' => 'required|string|min:10|max:500',
        ], [
            'extensionReason.required' => 'يرجى كتابة سبب طلب التمديد',
            'extensionReason.min' => 'يجب أن يكون السبب على الأقل 10 حروف',
            'extensionMinutes.required' => 'يرجى تحديد عدد الدقائق المطلوبة',
        ]);

        // Check if there's already a pending request
        if ($this->selectedTask->hasPendingExtensionRequest()) {
            session()->flash('error', 'يوجد طلب تمديد قيد المراجعة بالفعل');

            return;
        }

        try {
            // Convert minutes to hours for storage
            $requestedHours = $this->extensionMinutes / 60;

            TimeExtensionRequest::create([
                'task_id' => $this->selectedTask->id,
                'user_id' => Auth::id(),
                'requested_hours' => $requestedHours,
                'reason' => $this->extensionReason,
                'status' => 'pending',
            ]);

            $this->closeExtensionModal();
            $this->selectedTask->refresh();
            session()->flash('success', 'تم إرسال طلب التمديد بنجاح وسيتم مراجعته من قبل الإدارة');
            $this->dispatch('refreshTasks');
        } catch (\Exception $e) {
            session()->flash('error', 'حدث خطأ أثناء إرسال الطلب: '.$e->getMessage());
        }
    }

    public function getRemainingTime()
    {
        if (! $this->selectedTask) {
            return null;
        }

        $estimatedSeconds = ($this->selectedTask->estimated_hours ?? 0) * 3600;
        $spentSeconds = $this->selectedTask->total_time_seconds ?? 0;

        // If timer is running, add current session time
        if ($this->selectedTask->timer_running) {
            $spentSeconds += $this->selectedTask->getCurrentTimerDuration();
        }

        return max(0, $estimatedSeconds - $spentSeconds);
    }

    public function isTimeExceeded()
    {
        return $this->getRemainingTime() <= 0 && ($this->selectedTask->estimated_hours ?? 0) > 0;
    }

    public function confirmDeleteTask($taskId)
    {
        if (! $this->isAdminUser()) {
            session()->flash('error', 'غير مصرح لك بحذف المهام');

            return;
        }

        $this->taskToDelete = Task::findOrFail($taskId);
        $this->showDeleteModal = true;
    }

    public function deleteTask()
    {
        if (! $this->taskToDelete) {
            return;
        }

        if (! $this->isAdminUser()) {
            session()->flash('error', 'غير مصرح لك بحذف المهام');
            $this->closeDeleteModal();

            return;
        }

        $this->taskToDelete->delete();

        session()->flash('success', 'تم حذف المهمة بنجاح');
        $this->closeDeleteModal();
        $this->dispatch('refreshTasks');
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->taskToDelete = null;
    }

    // Create Task Methods
    public function openCreateModal()
    {
        $this->resetTaskForm();
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
        $this->resetTaskForm();
    }

    public function createTask()
    {
        if (! $this->isAdminUser()) {
            session()->flash('error', 'غير مصرح لك بإنشاء المهام');

            return;
        }

        $this->validate([
            'taskTitle' => 'required|string|min:3|max:255',
            'taskDescription' => 'nullable|string|max:1000',
            'taskPriority' => 'required|in:low,medium,high',
            'taskDueDate' => 'required|date|after:today',
            'taskAssignedTo' => 'required|exists:users,id',
        ], [
            'taskTitle.required' => 'عنوان المهمة مطلوب',
            'taskTitle.min' => 'يجب أن يكون العنوان على الأقل 3 أحرف',
            'taskDueDate.required' => 'تاريخ الاستحقاق مطلوب',
            'taskDueDate.after' => 'يجب أن يكون تاريخ الاستحقاق في المستقبل',
            'taskAssignedTo.required' => 'يجب اختيار موظف',
        ]);

        $task = Task::create([
            'title' => $this->taskTitle,
            'description' => $this->taskDescription,
            'priority' => $this->taskPriority,
            'due_date' => $this->taskDueDate,
            'assigned_to' => $this->taskAssignedTo,
            'assigned_by' => Auth::id(),
            'status' => 'todo',
            'progress' => 0,
        ]);

        // Create subtasks if any were added
        foreach ($this->createSubtasks as $index => $subtask) {
            Subtask::create([
                'task_id' => $task->id,
                'title' => $subtask['title'],
                'is_completed' => false,
                'order' => $index + 1,
            ]);
        }

        $this->closeCreateModal();
        session()->flash('success', 'تم إنشاء المهمة بنجاح');
        $this->dispatch('refreshTasks');
    }

    // Edit Task Methods
    public function openEditModal($taskId)
    {
        if (! $this->isAdminUser()) {
            session()->flash('error', 'غير مصرح لك بتعديل المهام');

            return;
        }

        $task = Task::with('subtasks')->findOrFail($taskId);

        $this->editingTaskId = $task->id;
        $this->taskTitle = $task->title;
        $this->taskDescription = $task->description;
        $this->taskPriority = $task->priority;
        $this->taskDueDate = $task->due_date ? $task->due_date->format('Y-m-d') : '';
        $this->taskAssignedTo = $task->assigned_to;

        // Load existing subtasks
        $this->editSubtasks = $task->subtasks->map(function ($s) {
            return ['id' => $s->id, 'title' => $s->title, 'is_new' => false];
        })->toArray();
        $this->newEditSubtaskTitle = '';

        $this->showEditModal = true;
    }

    // Edit modal subtask methods
    public function addEditSubtask()
    {
        if (! $this->newEditSubtaskTitle || strlen(trim($this->newEditSubtaskTitle)) < 2) {
            return;
        }

        $this->editSubtasks[] = [
            'id' => null,
            'title' => trim($this->newEditSubtaskTitle),
            'is_new' => true,
        ];

        $this->newEditSubtaskTitle = '';
    }

    public function removeEditSubtask($index)
    {
        unset($this->editSubtasks[$index]);
        $this->editSubtasks = array_values($this->editSubtasks);
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->resetTaskForm();
    }

    public function updateTask()
    {
        if (! $this->isAdminUser()) {
            session()->flash('error', 'غير مصرح لك بتعديل المهام');

            return;
        }

        $this->validate([
            'taskTitle' => 'required|string|min:3|max:255',
            'taskDescription' => 'nullable|string|max:1000',
            'taskPriority' => 'required|in:low,medium,high',
            'taskDueDate' => 'required|date',
            'taskAssignedTo' => 'required|exists:users,id',
        ], [
            'taskTitle.required' => 'عنوان المهمة مطلوب',
            'taskTitle.min' => 'يجب أن يكون العنوان على الأقل 3 أحرف',
            'taskDueDate.required' => 'تاريخ الاستحقاق مطلوب',
            'taskAssignedTo.required' => 'يجب اختيار موظف',
        ]);

        $task = Task::findOrFail($this->editingTaskId);

        $task->update([
            'title' => $this->taskTitle,
            'description' => $this->taskDescription,
            'priority' => $this->taskPriority,
            'due_date' => $this->taskDueDate,
            'assigned_to' => $this->taskAssignedTo,
        ]);

        // Sync subtasks
        $existingIds = collect($this->editSubtasks)
            ->where('is_new', false)
            ->pluck('id')
            ->filter()
            ->toArray();

        // Delete removed subtasks
        Subtask::where('task_id', $task->id)
            ->whereNotIn('id', $existingIds)
            ->delete();

        // Add new subtasks
        $maxOrder = Subtask::where('task_id', $task->id)->max('order') ?? 0;
        foreach ($this->editSubtasks as $sub) {
            if (! empty($sub['is_new']) && $sub['is_new']) {
                $maxOrder++;
                Subtask::create([
                    'task_id' => $task->id,
                    'title' => $sub['title'],
                    'is_completed' => false,
                    'order' => $maxOrder,
                ]);
            }
        }

        // Recalculate progress
        $progress = $task->calculateSubtaskProgress();
        $task->update(['progress' => $progress]);

        $this->closeEditModal();
        session()->flash('success', 'تم تحديث المهمة بنجاح');
        $this->dispatch('refreshTasks');
    }

    private function resetTaskForm()
    {
        $this->taskTitle = '';
        $this->taskDescription = '';
        $this->taskPriority = 'medium';
        $this->taskDueDate = '';
        $this->taskAssignedTo = null;
        $this->editingTaskId = null;
        $this->createSubtasks = [];
        $this->newCreateSubtaskTitle = '';
        $this->editSubtasks = [];
        $this->newEditSubtaskTitle = '';
    }

    public function changePerPage($value)
    {
        $this->perPage = (int) $value;
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterPriority()
    {
        $this->resetPage();
    }

    public function updatingSearchTerm()
    {
        $this->resetPage();
    }

    public function updatedPerPage($value)
    {
        $this->perPage = max(1, (int) $value);
        $this->resetPage();
    }

    private function makeTaskScope(bool $isAdmin, int $userId)
    {
        return $isAdmin
            ? Task::query()
            : Task::query()->assignedToUser($userId);
    }

    private function isAdminUser($user = null): bool
    {
        $user = $user ?? Auth::user();

        if (! $user instanceof \App\Models\User) {
            return false;
        }

        return $user->hasRole('admin');
    }

    private function canAccessTask(Task $task, $user = null): bool
    {
        $user = $user ?? Auth::user();

        if (! $user instanceof \App\Models\User) {
            return false;
        }

        return $this->isAdminUser($user) || (int) $task->assigned_to === (int) $user->id;
    }

    private function calculateRecordedSummarySeconds($tasks): int
    {
        return (int) $tasks->sum(function ($task) {
            $recordedSeconds = max(0, (int) ($task->total_time_seconds ?? 0));
            $estimatedSeconds = max(0, (int) round(((float) ($task->estimated_hours ?? 0)) * 3600));

            if ($task->status === 'done') {
                $recordedSeconds = max($recordedSeconds, $estimatedSeconds);
            }

            if ($task->timer_running && $task->timer_started_at) {
                $recordedSeconds += abs((int) now()->diffInSeconds($task->timer_started_at));
            }

            return $recordedSeconds;
        });
    }

    public function render()
    {
        $user = Auth::user();

        $isAdmin = $this->isAdminUser($user);

        // Build base query: admin sees all tasks, others only their own tasks.
        $baseQuery = $this->makeTaskScope($isAdmin, $user->id)
            ->with($isAdmin ? ['assignedBy', 'assignedTo', 'subtasks'] : ['assignedBy', 'subtasks']);

        // Apply priority filter
        if ($this->filterPriority !== 'all') {
            $baseQuery->where('priority', $this->filterPriority);
        }

        // Apply search filter
        if ($this->searchTerm) {
            $baseQuery->where(function ($q) {
                $q->where('title', 'like', '%'.$this->searchTerm.'%')
                    ->orWhere('description', 'like', '%'.$this->searchTerm.'%');
            });
        }

        // Get tasks based on status filter with pagination
        if ($this->filterStatus === 'all') {
            $tasks = (clone $baseQuery)
                ->orderByRaw("FIELD(status, 'in_progress', 'todo', 'review', 'done')")
                ->orderBy('priority', 'desc')
                ->orderBy('due_date', 'asc')
                ->paginate($this->perPage);
        } else {
            $tasks = (clone $baseQuery)
                ->where('status', $this->filterStatus)
                ->orderBy('priority', 'desc')
                ->orderBy('due_date', 'asc')
                ->paginate($this->perPage);
        }

        // Auto-stop timers if needed for all tasks
        foreach ($tasks as $task) {
            $task->autoStopTimerIfNeeded();
        }

        $summaryTasks = $this->makeTaskScope($isAdmin, $user->id)
            ->select(['id', 'title', 'status', 'assigned_to', 'estimated_hours', 'total_time_seconds', 'timer_running', 'timer_started_at'])
            ->get();

        $activeSummaryTask = $summaryTasks->firstWhere('timer_running', true);
        $recordedTotalSeconds = $this->calculateRecordedSummarySeconds($summaryTasks);

        // Get stats - admin sees all tasks stats, others see only their tasks.
        if ($isAdmin) {
            $stats = [
                'total' => Task::count(),
                'todo' => Task::where('status', 'todo')->count(),
                'in_progress' => Task::where('status', 'in_progress')->count(),
                'review' => Task::where('status', 'review')->count(),
                'done' => Task::where('status', 'done')->count(),
                'overdue' => Task::overdue()->count(),
            ];
        } else {
            $stats = [
                'total' => Task::assignedToUser($user->id)->count(),
                'todo' => Task::assignedToUser($user->id)->where('status', 'todo')->count(),
                'in_progress' => Task::assignedToUser($user->id)->where('status', 'in_progress')->count(),
                'review' => Task::assignedToUser($user->id)->where('status', 'review')->count(),
                'done' => Task::assignedToUser($user->id)->where('status', 'done')->count(),
                'overdue' => Task::assignedToUser($user->id)->overdue()->count(),
            ];
        }

        return view('livewire.task-manager', [
            'tasks' => $tasks,
            'stats' => $stats,
            'isHR' => $isAdmin,
            'activeSummaryTask' => $activeSummaryTask,
            'recordedTotalSeconds' => $recordedTotalSeconds,
        ]);
    }
}
