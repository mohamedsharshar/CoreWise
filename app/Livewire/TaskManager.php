<?php

namespace App\Livewire;

use App\Models\Subtask;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TimeExtensionRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Livewire\WithPagination;

class TaskManager extends Component
{
    use WithPagination;

    public $selectedTask = null;

    public $showTaskModal = false;

    public $showTaskPanel = false;

    public $viewMode = 'list';

    public $groupBy = 'status';

    public $scope = 'all';

    public $filterStatus = 'all';

    public $filterPriority = 'all';

    public $searchTerm = '';

    public $perPage = 50;

    // Quick add
    public $quickAddShow = false;

    public $quickAddTitle = '';

    public $quickAddPriority = 'medium';

    public $quickAddDueDate = '';

    public $quickAddAssignedTo = null;

    // Task update properties
    public $taskStatus;

    public $taskProgress;

    public $actualHours;

    public $newComment = '';

    // Task CRUD properties
    public $showCreateModal = false;

    public $showEditModal = false;

    public $taskTitle = ['ar' => '', 'en' => ''];

    public $taskDescription = ['ar' => '', 'en' => ''];

    public $taskPriority = 'medium';

    public $taskDueDate = '';

    public $taskAssignedTo = null;

    public $autoDistributeEnabled = false;

    public $autoDistributionMode = 'random';

    public $showAutoDistributeModal = false;

    public $bulkTasksText = '';

    public $bulkDueDate = '';

    public $bulkPriority = 'medium';

    public $bulkDistributionMode = 'random';

    public $autoDistributionTargetRole = 'any';

    public $bulkTargetRole = 'any';

    public $editingTaskId = null;

    // Timer
    public $timerRunning = false;

    public $timerSeconds = 0;

    public $estimatedHours = null;

    public $taskEstimatedHours = null; // For modal

    // Subtasks
    public $newSubtaskTitle = '';

    public $subtasks = [];
    public $editingSubtaskId = null;
    public $editingSubtaskTitle = '';

    // Create modal subtasks
    public $createSubtasks = [];

    public $newCreateSubtaskTitle = '';

    // Edit modal subtasks
    public $editSubtasks = [];

    public $newEditSubtaskTitle = '';

    // Extension request
    public $extensionNewHours = null;

    public $extensionReason = '';

    public $showExtensionModal = false;

    public $showExtensionReview = false;

    public $reviewingRequestId = null;

    public $reviewNotes = '';

    public $pendingExtensionRequests = [];

    // Admin estimated hours edit
    public $editingEstimatedHours = false;

    public $adminNewEstimatedHours = null;

    // Delete confirmation
    public $showDeleteModal = false;

    public $taskToDelete = null;

    protected $listeners = ['refreshTasks' => '$refresh', 'updateTimer' => 'updateTimerDisplay'];

    public function mount()
    {
        $this->viewMode = session('tasks.view_mode', 'list');
        $this->groupBy = session('tasks.group_by', 'status');
        $this->scope = session('tasks.scope', 'all');
    }

    public function updatedViewMode($value)
    {
        session(['tasks.view_mode' => $value]);
    }

    public function updatedAutoDistributeEnabled($value)
    {
        if ($value) {
            $this->taskAssignedTo = null;
            $this->createSubtasks = [];
            $this->newCreateSubtaskTitle = '';
        }
    }

    public function openAutoDistributeModal()
    {
        if (! $this->isAdminUser() && ! $this->isManagerUser()) {
            session()->flash('error', 'غير مصرح لك بهذا الإجراء');
            return;
        }

        $this->bulkTasksText = '';
        $this->bulkDueDate = '';
        $this->bulkPriority = 'medium';
        $this->bulkDistributionMode = 'random';
        $this->showAutoDistributeModal = true;
    }

    public function closeAutoDistributeModal()
    {
        $this->showAutoDistributeModal = false;
        $this->bulkTasksText = '';
        $this->bulkDueDate = '';
        $this->bulkPriority = 'medium';
        $this->bulkDistributionMode = 'random';
    }

    public function updatedGroupBy($value)
    {
        session(['tasks.group_by' => $value]);
    }

    public function updatedScope($value)
    {
        session(['tasks.scope' => $value]);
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

    public function openTaskPanel($taskId)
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

        $this->loadPendingRequests();

        $this->showTaskPanel = true;
    }

    private function loadPendingRequests()
    {
        if (! $this->selectedTask) {
            $this->pendingExtensionRequests = [];
            return;
        }

        $this->pendingExtensionRequests = TimeExtensionRequest::with(['user', 'reviewer'])
            ->where('task_id', $this->selectedTask->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();
    }

    public function closeTaskPanel()
    {
        $this->showTaskPanel = false;
        $this->selectedTask = null;
        $this->newComment = '';
        $this->newSubtaskTitle = '';
        $this->subtasks = [];
        $this->reset(['taskStatus', 'taskProgress', 'actualHours']);
    }

    public function toggleViewMode()
    {
        $this->viewMode = $this->viewMode === 'list' ? 'board' : 'list';
    }

    public function setScope($scope)
    {
        $this->scope = $scope;
        $this->filterStatus = 'all';
        $this->filterPriority = 'all';
        $this->resetPage();
    }

    public function setFilter($type, $value)
    {
        if ($type === 'status') {
            $this->filterStatus = $value;
        } elseif ($type === 'priority') {
            $this->filterPriority = $value;
        }
        $this->resetPage();
    }

    public function quickAddToggle()
    {
        $this->quickAddShow = !$this->quickAddShow;
        if (!$this->quickAddShow) {
            $this->quickAddTitle = '';
        }
    }

    public function quickCreateTask()
    {
        if (! $this->isAdminUser() && ! $this->isManagerUser()) {
            session()->flash('error', 'غير مصرح لك بإنشاء المهام');
            return;
        }

        $this->validate([
            'quickAddTitle' => 'required|string|min:2|max:255',
        ], [
            'quickAddTitle.required' => 'عنوان المهمة مطلوب',
        ]);

        Task::create([
            'title' => $this->quickAddTitle,
            'description' => '',
            'priority' => $this->quickAddPriority,
            'due_date' => $this->quickAddDueDate ?: null,
            'assigned_to' => $this->quickAddAssignedTo,
            'assigned_by' => Auth::id(),
            'status' => 'todo',
            'progress' => 0,
        ]);

        $this->quickAddTitle = '';
        $this->quickAddDueDate = '';
        $this->quickAddAssignedTo = null;
        $this->quickAddShow = false;

        session()->flash('success', __('tasks.task_created_successfully'));
        $this->dispatch('refreshTasks');
    }

    public function toggleComplete($taskId)
    {
        $task = Task::findOrFail($taskId);
        if (! $this->canAccessTask($task)) return;

        $newStatus = $task->status === 'done' ? 'todo' : 'done';
        $task->update([
            'status' => $newStatus,
            'completed_at' => $newStatus === 'done' ? now() : null,
        ]);
        $this->dispatch('refreshTasks');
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

        // Close modal/panel and refresh the task list
        $this->showTaskModal = false;
        $this->showTaskPanel = false;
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

        // Only the assigned user can control the timer
        if (! $this->canControlTimer($this->selectedTask)) {
            session()->flash('error', 'غير مصرح لك بالتحكم في المؤقت');
            return;
        }

        // Check if estimated hours is set by admin
        $estHours = (float) ($this->selectedTask->estimated_hours ?? 0);
        if ($estHours <= 0) {
            session()->flash('error', 'يجب على المسؤول تحديد وقت المهمة أولاً.');
            return;
        }

        // Check if time is already exceeded
        $spentS = intval($this->selectedTask->total_time_seconds);
        $estS = intval(round($estHours * 3600));
        if ($spentS >= $estS) {
            session()->flash('error', 'لقد انتهى الوقت المخصص للمهمة. يرجى طلب تمديد الوقت.');
            return;
        }

        // Update status and started_at
        $this->selectedTask->update([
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

        // Only the assigned user can control the timer
        if (! $this->canControlTimer($this->selectedTask)) {
            session()->flash('error', 'غير مصرح لك بإيقاف المؤقت');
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
        $this->taskProgress = $this->selectedTask->progress;

        session()->flash('success', __('tasks.timer_paused'));
        $this->dispatch('refreshTasks');
    }

    public function pauseTaskById($taskId)
    {
        $task = Task::findOrFail($taskId);

        // Only the assigned user can control the timer
        if (! $this->canControlTimer($task)) {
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
            $this->taskProgress = $task->progress;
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

            // Periodically refresh taskProgress if time-based progress changed
            $this->taskProgress = $this->selectedTask->calculateDynamicProgress();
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
        if (! $this->isAdminUser()) {
            session()->flash('error', 'غير مصرح لك بتعديل الوقت المقدر');
            return;
        }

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
        if (! $this->isAdminUser()) {
            return;
        }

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
        if (! $this->isAdminUser()) {
            return;
        }

        $this->taskEstimatedHours = ($this->taskEstimatedHours ?? 0) + 1;
        if ($this->taskEstimatedHours > 24) {
            $this->taskEstimatedHours = 24;
        }
        $this->saveEstimatedHours();
    }

    public function decrementHours()
    {
        if (! $this->isAdminUser()) {
            return;
        }

        $hours = floor($this->taskEstimatedHours ?? 0);
        $minutes = (($this->taskEstimatedHours ?? 0) - $hours) * 60;
        $hours = max(0, $hours - 1);
        $this->taskEstimatedHours = $hours + ($minutes / 60);
        $this->saveEstimatedHours();
    }

    public function incrementMinutes()
    {
        if (! $this->isAdminUser()) {
            return;
        }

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
        if (! $this->isAdminUser()) {
            return;
        }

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
        if (! $this->isAdminUser()) {
            return;
        }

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

        // Only the assigned user or admin can add subtasks
        $user = Auth::user();
        if ((int) $this->selectedTask->assigned_to !== (int) $user->id && ! $this->isAdminUser($user)) {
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
            'is_completed' => false,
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
            // Only the assigned user or admin can toggle subtasks
            $user = Auth::user();
            if ((int) $this->selectedTask->assigned_to !== (int) $user->id && ! $this->isAdminUser($user)) {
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
            // Only the assigned user or admin can delete subtasks
            $user = Auth::user();
            if ((int) $this->selectedTask->assigned_to !== (int) $user->id && ! $this->isAdminUser($user)) {
                return;
            }
            $subtask->delete();
            $this->refreshSubtasks();
            $this->updateProgressFromSubtasks();
        }
    }

    public function editSubtask($subtaskId)
    {
        $subtask = Subtask::find($subtaskId);
        if ($subtask && $subtask->task_id === $this->selectedTask->id) {
            $user = Auth::user();
            if ((int) $this->selectedTask->assigned_to !== (int) $user->id && ! $this->isAdminUser($user)) {
                return;
            }
            $this->editingSubtaskId = $subtask->id;
            $this->editingSubtaskTitle = $subtask->title;
        }
    }

    public function saveSubtask()
    {
        if (! $this->editingSubtaskId || ! trim($this->editingSubtaskTitle)) {
            return;
        }

        $subtask = Subtask::find($this->editingSubtaskId);
        if ($subtask && $subtask->task_id === $this->selectedTask->id) {
            $subtask->update(['title' => trim($this->editingSubtaskTitle)]);
            $this->editingSubtaskId = null;
            $this->editingSubtaskTitle = '';
            $this->refreshSubtasks();
        }
    }

    public function cancelEditSubtask()
    {
        $this->editingSubtaskId = null;
        $this->editingSubtaskTitle = '';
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
        $this->extensionNewHours = $this->selectedTask ? (float) ($this->selectedTask->estimated_hours ?? 0) : 0;
        $this->extensionReason = '';
        $this->showExtensionModal = true;
        $this->showExtensionReview = false;
    }

    public function closeExtensionModal()
    {
        $this->showExtensionModal = false;
        $this->showExtensionReview = false;
        $this->extensionNewHours = null;
        $this->extensionReason = '';
        $this->reviewingRequestId = null;
        $this->reviewNotes = '';
    }

    public function openExtensionReview($requestId)
    {
        $this->reviewingRequestId = $requestId;
        $this->reviewNotes = '';
        $this->showExtensionReview = true;
        $this->showExtensionModal = false;
    }

    public function closeExtensionReview()
    {
        $this->reviewingRequestId = null;
        $this->reviewNotes = '';
        $this->showExtensionReview = false;
    }

    public function requestTimeExtension()
    {
        if (! $this->selectedTask) {
            session()->flash('error', 'لم يتم تحديد مهمة');
            return;
        }

        // Only the assigned user can request
        $user = Auth::user();
        if ((int) $this->selectedTask->assigned_to !== (int) $user->id) {
            session()->flash('error', 'غير مصرح لك بطلب تمديد لهذه المهمة');
            return;
        }

        $this->validate([
            'extensionNewHours' => 'required|numeric|min:0.25|max:999',
            'extensionReason' => 'required|string|min:10|max:500',
        ], [
            'extensionReason.required' => 'يرجى كتابة سبب طلب التمديد',
            'extensionReason.min' => 'يجب أن يكون السبب على الأقل 10 حروف',
            'extensionNewHours.required' => 'يرجى تحديد الوقت المقدر الجديد',
        ]);

        // Check if there's already a pending request
        if ($this->selectedTask->hasPendingExtensionRequest()) {
            session()->flash('error', 'يوجد طلب تمديد قيد المراجعة بالفعل');
            return;
        }

        try {
            TimeExtensionRequest::create([
                'task_id' => $this->selectedTask->id,
                'user_id' => Auth::id(),
                'requested_hours' => $this->extensionNewHours,
                'reason' => $this->extensionReason,
                'status' => 'pending',
            ]);

            $this->closeExtensionModal();
            $this->selectedTask->refresh();
            $this->loadPendingRequests();
            session()->flash('success', 'تم إرسال طلب تغيير التقدير الزمني بنجاح وسيتم مراجعته من قبل الإدارة');
            $this->dispatch('refreshTasks');
        } catch (\Exception $e) {
            session()->flash('error', 'حدث خطأ أثناء إرسال الطلب: '.$e->getMessage());
        }
    }

    public function approveExtensionRequest($requestId)
    {
        $user = Auth::user();
        if (! $this->isAdminUser($user)) {
            session()->flash('error', 'غير مصرح لك بهذا الإجراء');
            return;
        }

        $request = TimeExtensionRequest::findOrFail($requestId);
        if ($request->status !== 'pending') {
            return;
        }

        $request->update([
            'status' => 'approved',
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
            'review_notes' => $this->reviewNotes ?: null,
        ]);

        // Update task estimated_hours to the requested new total
        $request->task->update([
            'estimated_hours' => $request->requested_hours,
        ]);

        // Refresh
        $this->selectedTask = $request->task->fresh();
        $this->loadPendingRequests();
        $this->closeExtensionReview();

        $this->dispatch('refreshTasks');
        session()->flash('success', 'تم اعتماد التقدير الزمني الجديد بنجاح');
    }

    public function rejectExtensionRequest($requestId)
    {
        $user = Auth::user();
        if (! $this->isAdminUser($user)) {
            session()->flash('error', 'غير مصرح لك بهذا الإجراء');
            return;
        }

        $this->validate([
            'reviewNotes' => 'required|string|min:5|max:500',
        ], [
            'reviewNotes.required' => 'يرجى كتابة سبب الرفض',
            'reviewNotes.min' => 'يجب أن يكون السبب على الأقل 5 حروف',
        ]);

        $request = TimeExtensionRequest::findOrFail($requestId);
        if ($request->status !== 'pending') {
            return;
        }

        $request->update([
            'status' => 'rejected',
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
            'review_notes' => $this->reviewNotes,
        ]);

        $this->selectedTask->refresh();
        $this->loadPendingRequests();
        $this->closeExtensionReview();

        $this->dispatch('refreshTasks');
        session()->flash('success', 'تم رفض طلب تغيير التقدير الزمني');
    }

    public function toggleEditEstimatedHours()
    {
        $this->editingEstimatedHours = ! $this->editingEstimatedHours;
        if ($this->editingEstimatedHours && $this->selectedTask) {
            $this->adminNewEstimatedHours = (float) ($this->selectedTask->estimated_hours ?? 0);
        }
    }

    public function adminSaveEstimatedHours()
    {
        $user = Auth::user();
        if (! $this->isAdminUser($user)) {
            session()->flash('error', 'غير مصرح لك بهذا الإجراء');
            return;
        }

        $this->validate([
            'adminNewEstimatedHours' => 'required|numeric|min:0.25|max:999',
        ]);

        if (! $this->selectedTask) {
            return;
        }

        $this->selectedTask->update([
            'estimated_hours' => $this->adminNewEstimatedHours,
        ]);

        $this->selectedTask->refresh();
        $this->editingEstimatedHours = false;
        $this->dispatch('refreshTasks');
        session()->flash('success', 'تم تحديث تقدير الوقت بنجاح');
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


    public function confirmDelete($taskId)
    {
        $task = Task::findOrFail($taskId);
        if (! $this->canEditOrDeleteTask($task)) {
            session()->flash('error', 'غير مصرح لك بحذف المهام');

            return;
        }

        $this->taskToDelete = $task;
        $this->showDeleteModal = true;
    }

    public function deleteTask()
    {
        if (! $this->taskToDelete) {
            return;
        }

        if (! $this->canEditOrDeleteTask($this->taskToDelete)) {
            session()->flash('error', 'غير مصرح لك بحذف المهام');
            $this->closeDeleteModal();

            return;
        }

        $deletedId = $this->taskToDelete->id;
        $this->taskToDelete->delete();

        if ($this->selectedTask && $this->selectedTask->id === $deletedId) {
            $this->selectedTask = null;
        }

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
        if (! $this->isAdminUser() && ! $this->isManagerUser()) {
            session()->flash('error', 'غير مصرح لك بإنشاء المهام');

            return;
        }

        $rules = [
            'taskTitle' => 'required|array',
            'taskTitle.ar' => 'required|string|min:3|max:255',
            'taskTitle.en' => 'required|string|min:3|max:255',
            'taskDescription' => 'nullable|array',
            'taskDescription.ar' => 'nullable|string|max:1000',
            'taskDescription.en' => 'nullable|string|max:1000',
            'taskPriority' => 'required|in:low,medium,high,urgent',
            'taskDueDate' => 'required|date|after:today',
            'taskEstimatedHours' => 'nullable|numeric|min:0|max:999',
        ];

        $messages = [
            'taskTitle.ar.required' => 'عنوان المهمة مطلوب (عربي)',
            'taskTitle.en.required' => 'عنوان المهمة مطلوب (English)',
            'taskTitle.ar.min' => 'يجب أن يكون العنوان على الأقل 3 أحرف',
            'taskTitle.en.min' => 'يجب أن يكون العنوان على الأقل 3 أحرف',
            'taskDueDate.required' => 'تاريخ الاستحقاق مطلوب',
            'taskDueDate.after' => 'يجب أن يكون تاريخ الاستحقاق في المستقبل',
            'taskAssignedTo.required' => 'يجب اختيار موظف',
        ];

        if (! $this->autoDistributeEnabled) {
            $rules['taskAssignedTo'] = 'required|exists:users,id';
        }

        $this->validate($rules, $messages);

        if ($this->autoDistributeEnabled && count($this->createSubtasks) > 0) {
            session()->flash('error', 'التوزيع التلقائي لا يدعم المهام الفرعية حالياً');
            return;
        }

        if ($this->autoDistributeEnabled) {
            $payload = [
                'company_id' => Auth::user()->company_id,
                'admin_id' => Auth::id(),
                'approved' => true,
                'dry_run' => false,
                'distribution_mode' => $this->autoDistributionMode,
                'tasks' => [[
                    'title' => $this->taskTitle,
                    'description' => $this->taskDescription,
                    'priority' => $this->taskPriority,
                    'category' => 'automation',
                    'due_date' => $this->taskDueDate,
                    'preferred_role' => $this->autoDistributionTargetRole,
                    'estimated_hours' => null,
                ]],
            ];

            try {
                $url = config('services.n8n.task_auto_distribute_url', 'http://localhost:5678/webhook/task-auto-distribute');
                $response = Http::timeout(12)->post($url, $payload);

                if (! $response->successful()) {
                    throw new \RuntimeException('Webhook error: '.$response->status());
                }

                $data = $response->json();
                $message = $data['message'] ?? 'تم توزيع المهمة تلقائياً بنجاح';
                $this->closeCreateModal();
                session()->flash('success', $message);
                $this->dispatch('refreshTasks');
                return;
            } catch (\Throwable $e) {
                session()->flash('error', 'فشل التوزيع التلقائي: '.$e->getMessage());
                return;
            }
        }

        $task = Task::create([
            'title' => $this->taskTitle,
            'description' => $this->taskDescription,
            'priority' => $this->taskPriority,
            'due_date' => $this->taskDueDate,
            'assigned_to' => $this->taskAssignedTo,
            'assigned_by' => Auth::id(),
            'status' => 'todo',
            'progress' => 0,
            'estimated_hours' => $this->taskEstimatedHours ?: null,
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

    public function submitAutoDistribute()
    {
        if (! $this->isAdminUser()) {
            session()->flash('error', 'غير مصرح لك بهذا الإجراء');
            return;
        }

        $this->validate([
            'bulkTasksText' => 'required|string|min:3',
            'bulkDueDate' => 'required|date|after:today',
            'bulkPriority' => 'required|in:low,medium,high,urgent',
            'bulkDistributionMode' => 'required|in:balanced,random',
            'bulkTargetRole' => 'required|string',
        ], [
            'bulkTasksText.required' => 'يرجى إدخال قائمة المهام',
            'bulkDueDate.required' => 'تاريخ الاستحقاق مطلوب',
            'bulkDueDate.after' => 'يجب أن يكون تاريخ الاستحقاق في المستقبل',
        ]);

        $lines = preg_split('/\r\n|\r|\n/', $this->bulkTasksText);
        $tasks = [];

        foreach ($lines as $line) {
            $clean = trim($line);
            if ($clean === '') {
                continue;
            }
            $clean = preg_replace('/^[-*•\d\.)\s]+/', '', $clean);
            if ($clean !== '') {
                $tasks[] = [
                    'title' => $clean,
                    'description' => '',
                    'priority' => $this->bulkPriority,
                    'category' => 'automation',
                    'due_date' => $this->bulkDueDate,
                    'preferred_role' => $this->bulkTargetRole,
                    'estimated_hours' => null,
                ];
            }
        }

        if (! count($tasks)) {
            session()->flash('error', 'القائمة لا تحتوي على مهام صالحة');
            return;
        }

        if (count($tasks) > 50) {
            session()->flash('error', 'الحد الأقصى 50 مهمة في المرة الواحدة');
            return;
        }

        $payload = [
            'company_id' => Auth::user()->company_id,
            'admin_id' => Auth::id(),
            'approved' => true,
            'dry_run' => false,
            'distribution_mode' => $this->bulkDistributionMode,
            'tasks' => $tasks,
        ];

        try {
            $url = config('services.n8n.task_auto_distribute_url', 'http://localhost:5678/webhook/task-auto-distribute');
            $response = Http::timeout(15)->post($url, $payload);

            if (! $response->successful()) {
                throw new \RuntimeException('Webhook error: '.$response->status());
            }

            $data = $response->json();
            $message = $data['message'] ?? 'تم توزيع المهام تلقائياً بنجاح';
            $this->closeAutoDistributeModal();
            session()->flash('success', $message);
            $this->dispatch('refreshTasks');
        } catch (\Throwable $e) {
            session()->flash('error', 'فشل توزيع المهام: '.$e->getMessage());
        }
    }

    // Edit Task Methods
    public function openEditModal($taskId)
    {
        $task = Task::with('subtasks')->findOrFail($taskId);

        if (! $this->canEditOrDeleteTask($task)) {
            session()->flash('error', 'غير مصرح لك بتعديل المهام');

            return;
        }

        $this->editingTaskId = $task->id;
        $this->taskTitle = $task->getTranslations('title');
        $this->taskDescription = $task->getTranslations('description') ?: ['ar' => '', 'en' => ''];
        $this->taskPriority = $task->priority;
        $this->taskDueDate = $task->due_date ? $task->due_date->format('Y-m-d') : '';
        $this->taskAssignedTo = $task->assigned_to;
        $this->taskEstimatedHours = $task->estimated_hours;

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
        $task = Task::findOrFail($this->editingTaskId);

        if (! $this->canEditOrDeleteTask($task)) {
            session()->flash('error', 'غير مصرح لك بتعديل المهام');

            return;
        }

        $this->validate([
            'taskTitle' => 'required|array',
            'taskTitle.ar' => 'required|string|min:3|max:255',
            'taskTitle.en' => 'required|string|min:3|max:255',
            'taskDescription' => 'nullable|array',
            'taskDescription.ar' => 'nullable|string|max:1000',
            'taskDescription.en' => 'nullable|string|max:1000',
            'taskPriority' => 'required|in:low,medium,high,urgent',
            'taskDueDate' => 'required|date',
            'taskAssignedTo' => 'required|exists:users,id',
            'taskEstimatedHours' => 'nullable|numeric|min:0|max:999',
        ], [
            'taskTitle.ar.required' => 'عنوان المهمة مطلوب (عربي)',
            'taskTitle.en.required' => 'عنوان المهمة مطلوب (English)',
            'taskTitle.ar.min' => 'يجب أن يكون العنوان على الأقل 3 أحرف',
            'taskTitle.en.min' => 'يجب أن يكون العنوان على الأقل 3 أحرف',
            'taskDueDate.required' => 'تاريخ الاستحقاق مطلوب',
            'taskAssignedTo.required' => 'يجب اختيار موظف',
        ]);

        $task->update([
            'title' => $this->taskTitle,
            'description' => $this->taskDescription,
            'priority' => $this->taskPriority,
            'due_date' => $this->taskDueDate,
            'assigned_to' => $this->taskAssignedTo,
            'estimated_hours' => $this->taskEstimatedHours ?: null,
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
        $this->taskTitle = ['ar' => '', 'en' => ''];
        $this->taskDescription = ['ar' => '', 'en' => ''];
        $this->taskPriority = 'medium';
        $this->taskDueDate = '';
        $this->taskAssignedTo = null;
        $this->autoDistributeEnabled = false;
        $this->autoDistributionMode = 'random';
        $this->editingTaskId = null;
        $this->createSubtasks = [];
        $this->newCreateSubtaskTitle = '';
        $this->editSubtasks = [];
        $this->newEditSubtaskTitle = '';
        $this->taskEstimatedHours = null;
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

        return $user->hasRole('admin') || $user->hasRole('hr') || $user->hasRole('super-admin');
    }

    private function isManagerUser($user = null): bool
    {
        $user = $user ?? Auth::user();

        if (! $user instanceof \App\Models\User) {
            return false;
        }

        return $user->hasRole('manager');
    }

    private function canAccessTask(Task $task, $user = null): bool
    {
        $user = $user ?? Auth::user();

        if (! $user instanceof \App\Models\User) {
            return false;
        }

        if ($this->isAdminUser($user) || (int) $task->assigned_to === (int) $user->id) {
            return true;
        }

        if ($this->isManagerUser($user)) {
            if ((int) $task->assigned_by === (int) $user->id) {
                return true;
            }
            $assignedUser = \App\Models\User::find($task->assigned_to);
            if ($assignedUser && (int) $assignedUser->manager_id === (int) $user->id) {
                return true;
            }
        }

        return false;
    }

    private function canEditOrDeleteTask(Task $task): bool
    {
        $user = Auth::user();
        
        if ($this->isAdminUser($user)) {
            return true;
        }

        if ($this->isManagerUser($user)) {
            if ((int) $task->assigned_by === (int) $user->id) {
                return true;
            }
            $assignedUser = \App\Models\User::find($task->assigned_to);
            if ($assignedUser && (int) $assignedUser->manager_id === (int) $user->id) {
                return true;
            }
        }

        return false;
    }

    private function canControlTimer(Task $task): bool
    {
        $user = Auth::user();

        if (! $user instanceof \App\Models\User) {
            return false;
        }

        // Only the assigned user can control the timer
        return (int) $task->assigned_to === (int) $user->id;
    }

    public function reorderTasks($orderedIds)
    {
        $user = Auth::user();
        $isAdmin = $this->isAdminUser($user);

        $tasks = Task::whereIn('id', $orderedIds)->get()->keyBy('id');

        foreach (array_values($orderedIds) as $index => $id) {
            if (isset($tasks[$id])) {
                $task = $tasks[$id];
                // Only reorder tasks the user has access to
                if ($isAdmin || (int) $task->assigned_to === (int) $user->id) {
                    $task->update(['order' => $index + 1]);
                }
            }
        }

        $this->dispatch('refreshTasks');
    }

    public function moveTaskToStatus($taskId, $newStatus)
    {
        $task = Task::findOrFail($taskId);

        if (! $this->canAccessTask($task)) {
            return;
        }

        $allowedStatuses = ['todo', 'in_progress', 'review', 'done'];
        if (! in_array($newStatus, $allowedStatuses)) {
            return;
        }

        $updates = ['status' => $newStatus];
        if ($newStatus === 'done') {
            $updates['completed_at'] = now();
            $updates['progress'] = 100;
            $updates['timer_running'] = false;
        } elseif ($newStatus === 'todo') {
            $updates['progress'] = 0;
            $updates['timer_running'] = false; // Optionally stop timer if moved to todo
        } elseif ($newStatus === 'in_progress' && $task->status === 'todo') {
            $updates['started_at'] = $task->started_at ?? now();
        }

        $task->update($updates);

        // Pause timer if it was running and task moved to done or todo
        if (in_array($newStatus, ['done', 'todo']) && $task->timer_running) {
            $task->pauseTimer();
        }

        // Recalculate progress dynamically if not done and not todo
        if (in_array($newStatus, ['in_progress', 'review'])) {
            $task->update(['progress' => $task->calculateDynamicProgress()]);
        }

        $this->dispatch('refreshTasks');
        $this->dispatch('notify', ['message' => 'تم نقل المهمة بنجاح', 'type' => 'success']);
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

        $isManager = $this->isManagerUser($user);

        // Scope: Scope filter (all / my)
        if ($isAdmin) {
            $scopeQuery = Task::query();
        } elseif ($isManager) {
            $scopeQuery = Task::query()->where(function ($q) use ($user) {
                $q->where('assigned_to', $user->id)
                  ->orWhere('assigned_by', $user->id)
                  ->orWhereHas('assignedTo', function ($sq) use ($user) {
                      $sq->where('manager_id', $user->id);
                  });
            });
        } else {
            $scopeQuery = Task::query()->assignedToUser($user->id);
        }

        // Build base query
        if ($isAdmin || $isManager) {
            $baseQuery = clone $scopeQuery;
            $baseQuery->with(['assignedBy', 'assignedTo', 'subtasks']);
            if ($this->scope === 'my') {
                $baseQuery->assignedToUser($user->id);
            }
        } else {
            $baseQuery = (clone $scopeQuery)->with(['assignedBy', 'subtasks']);
        }

        // Apply status filter
        if ($this->filterStatus !== 'all') {
            $baseQuery->where('status', $this->filterStatus);
        }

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

        // Get all tasks for grouping (no pagination in grouped mode)
        $allTasks = (clone $baseQuery)
            ->orderBy('order', 'asc')
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->orderBy('due_date', 'asc')
            ->get();

        // Auto-stop timers
        foreach ($allTasks as $task) {
            $task->autoStopTimerIfNeeded();
        }

        // Group data
        $groupedTasks = [];
        if ($this->groupBy === 'status') {
            $statuses = ['todo' => __('tasks.todo'), 'in_progress' => __('tasks.in_progress'), 'review' => __('tasks.review'), 'done' => __('tasks.done')];
            foreach ($statuses as $key => $label) {
                $items = $allTasks->where('status', $key);
                if ($items->count() > 0) {
                    $groupedTasks[] = ['key' => $key, 'label' => $label, 'tasks' => $items];
                }
            }
        } elseif ($this->groupBy === 'priority') {
            $priorities = ['urgent' => __('tasks.urgent'), 'high' => __('tasks.high'), 'medium' => __('tasks.medium'), 'low' => __('tasks.low')];
            foreach ($priorities as $key => $label) {
                $items = $allTasks->where('priority', $key);
                if ($items->count() > 0) {
                    $groupedTasks[] = ['key' => $key, 'label' => $label, 'tasks' => $items];
                }
            }
        } elseif ($this->groupBy === 'due_date') {
            $groups = [
                'overdue' => ['label' => __('tasks.overdue'), 'filter' => fn($t) => $t->due_date && $t->due_date->isPast() && $t->status !== 'done'],
                'today' => ['label' => __('tasks.today'), 'filter' => fn($t) => $t->due_date && $t->due_date->isToday()],
                'tomorrow' => ['label' => __('tasks.tomorrow'), 'filter' => fn($t) => $t->due_date && $t->due_date->isTomorrow()],
                'this_week' => ['label' => __('tasks.this_week'), 'filter' => fn($t) => $t->due_date && $t->due_date->isCurrentWeek() && !$t->due_date->isToday() && !$t->due_date->isTomorrow()],
                'later' => ['label' => __('tasks.later'), 'filter' => fn($t) => $t->due_date && $t->due_date->isFuture() && !$t->due_date->isCurrentWeek()],
                'no_date' => ['label' => __('tasks.no_date'), 'filter' => fn($t) => !$t->due_date],
            ];
            foreach ($groups as $key => $g) {
                $items = $allTasks->filter($g['filter']);
                if ($items->count() > 0) {
                    $groupedTasks[] = ['key' => $key, 'label' => $g['label'], 'tasks' => $items];
                }
            }
        } else {
            if ($allTasks->count() > 0) {
                $groupedTasks[] = ['key' => 'all', 'label' => __('tasks.all_tasks'), 'tasks' => $allTasks];
            }
        }

        // Board view data
        $boardTasks = [];
        if ($this->viewMode === 'board') {
            $statuses = ['todo', 'in_progress', 'review', 'done'];
            foreach ($statuses as $status) {
                $boardTasks[$status] = $allTasks->where('status', $status);
            }
        }

        // Summary for timer
        $summaryTasks = (clone $scopeQuery)
            ->select(['id', 'title', 'status', 'assigned_to', 'estimated_hours', 'total_time_seconds', 'timer_running', 'timer_started_at'])
            ->get();
        $activeSummaryTask = $summaryTasks->firstWhere('timer_running', true);
        $recordedTotalSeconds = $this->calculateRecordedSummarySeconds($summaryTasks);

        // Sidebar stats
        $suffix = fn($q) => $isAdmin ? $q : ($isManager ? clone $scopeQuery : $q->assignedToUser($user->id));
        $stats = [
            'total' => $suffix(Task::query())->count(),
            'todo' => $suffix(Task::query())->where('status', 'todo')->count(),
            'in_progress' => $suffix(Task::query())->where('status', 'in_progress')->count(),
            'review' => $suffix(Task::query())->where('status', 'review')->count(),
            'done' => $suffix(Task::query())->where('status', 'done')->count(),
            'overdue' => $suffix(Task::query())->overdue()->count(),
            'my' => ($isAdmin || $isManager) ? Task::query()->assignedToUser($user->id)->count() : $suffix(Task::query())->count(),
        ];
        $priorityCounts = [
            'urgent' => $suffix(Task::query())->where('priority', 'urgent')->count(),
            'high' => $suffix(Task::query())->where('priority', 'high')->count(),
            'medium' => $suffix(Task::query())->where('priority', 'medium')->count(),
            'low' => $suffix(Task::query())->where('priority', 'low')->count(),
        ];
        
        $assignableUsers = collect();
        if ($isAdmin) {
            if ($user->hasRole('super-admin')) {
                $assignableUsers = \App\Models\User::orderBy('name')->get();
            } else {
                $assignableUsers = \App\Models\User::where('company_id', $user->company_id)->orderBy('name')->get();
            }
        } elseif ($isManager) {
            $assignableUsers = \App\Models\User::where('company_id', $user->company_id)->where('manager_id', $user->id)->orderBy('name')->get();
            $assignableUsers->push($user); // Allow manager to assign tasks to themselves
            $assignableUsers = $assignableUsers->unique('id');
        }

        return view('livewire.task-manager', [
            'groupedTasks' => $groupedTasks,
            'stats' => $stats,
            'priorityCounts' => $priorityCounts,
            'isHR' => $isAdmin,
            'isManager' => $isManager,
            'assignableUsers' => $assignableUsers,
            'activeSummaryTask' => $activeSummaryTask,
            'recordedTotalSeconds' => $recordedTotalSeconds,
            'boardTasks' => $boardTasks,
            'allTasksCount' => $allTasks->count(),
        ]);
    }
}
