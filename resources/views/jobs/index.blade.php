@extends('layouts.dashboard')

@section('title', __('tasks.title'))
@section('page_title', __('tasks.my_tasks'))

@push('styles')
<style>
    .task-row {
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
        -webkit-user-select: none;
    }
    .task-row:last-child {
        border-bottom: none !important;
    }
    .task-row:hover {
        background: #f8fbfc;
    }

    /* Priority left-border helper */
    .task-row .priority-bar {
        position: absolute;
        top: 0.5rem;
        bottom: 0.5rem;
        width: 3px;
        border-radius: 999px;
    }

    .task-panel {
        animation: slideIn 0.2s ease-out;
    }
    @keyframes slideIn {
        from { transform: translateX(100%); }
        to { transform: translateX(0); }
    }
    [dir="rtl"] .task-panel {
        animation: slideInRtl 0.2s ease-out;
    }
    @keyframes slideInRtl {
        from { transform: translateX(-100%); }
        to { transform: translateX(0); }
    }

    /* Stat cards hover */
    .stat-card {
        transition: all 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* Kanban board visual language */
    .kanban-board {
        align-items: stretch;
    }
    .kanban-column {
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kanban-column:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    .kanban-column-header {
        position: sticky;
        top: 0;
        z-index: 2;
        backdrop-filter: blur(2px);
    }

    /* Kanban column accent colors */
    .kanban-col-todo {
        --col-accent: #8fa3b8;
        border-top: 4px solid #8fa3b8;
        background: linear-gradient(180deg, #f3f8fb 0%, #ffffff 35%);
    }
    .kanban-col-in_progress {
        --col-accent: #43a5de;
        border-top: 4px solid #43a5de;
        background: linear-gradient(180deg, #edf7ff 0%, #ffffff 35%);
    }
    .kanban-col-review {
        --col-accent: #f0b429;
        border-top: 4px solid #f0b429;
        background: linear-gradient(180deg, #fff8e7 0%, #ffffff 35%);
    }
    .kanban-col-done {
        --col-accent: #34b77b;
        border-top: 4px solid #34b77b;
        background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 35%);
    }

    .kanban-card {
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: grab;
        position: relative;
        user-select: none;
        -webkit-user-select: none;
    }
    .kanban-task-card {
        border-color: #e2e8f0;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    }
    .kanban-card:hover {
        transform: translateY(-3px) scale(1.005);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.1);
        border-color: #bfdbfe;
    }
    .kanban-card:active {
        cursor: grabbing;
    }

    /* Prevent ALL text selection while dragging */
    body.is-dragging,
    body.is-dragging * {
        user-select: none !important;
        -webkit-user-select: none !important;
        cursor: grabbing !important;
    }

    /* ═══════════════════════════════════════════
       Drag & Drop - TickTick / ClickUp Style
       ═══════════════════════════════════════════ */

    /* Drag handle indicator */
    .drag-handle {
        opacity: 0;
        transition: opacity 0.15s ease;
        cursor: grab;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        flex-shrink: 0;
    }
    .drag-handle:active {
        cursor: grabbing;
        color: #64748b;
    }
    .task-row:hover .drag-handle,
    .kanban-card:hover .drag-handle {
        opacity: 1;
    }

    /* Ghost element (placeholder in the list) */
    .sortable-ghost {
        opacity: 0 !important;
        height: 0 !important;
        overflow: hidden !important;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
    }

    /* Native Drag Styles */
    .task-dragging {
        opacity: 0.4 !important;
        transform: rotate(1.5deg) scale(1.02);
    }
    .kanban-drop-zone {
        border-radius: 0 0 1rem 1rem;
    }
    .kanban-drop-zone.task-drag-over,
    .sortable-list.task-drag-over {
        background: rgba(0, 131, 143, 0.06) !important;
        box-shadow: inset 0 0 0 1px rgba(0, 131, 143, 0.18);
    }

    /* Task row drag handle dots */
    .drag-dots {
        display: flex;
        flex-direction: column;
        gap: 2px;
        align-items: center;
    }
    .drag-dots span {
        width: 3px;
        height: 3px;
        background: currentColor;
        border-radius: 50%;
        display: block;
    }
    .drag-dots-row {
        display: flex;
        gap: 2px;
    }

    /* Smooth animation for reorder */
    .sortable-list .task-row,
    [data-kanban-col] .kanban-card {
        transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1),
                    box-shadow 0.2s ease,
                    opacity 0.2s ease;
    }

    /* Status change animation on drop */
    @keyframes cardDrop {
        0% { transform: scale(1.05); opacity: 0.7; }
        50% { transform: scale(0.98); }
        100% { transform: scale(1); opacity: 1; }
    }
    .task-just-moved {
        animation: cardDrop 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Column highlight when receiving a card */
    @keyframes colFlash {
        0% { box-shadow: inset 0 0 0 2px rgba(0, 131, 143, 0.4); }
        100% { box-shadow: inset 0 0 0 0px transparent; }
    }
    .kanban-col-receiving {
        animation: colFlash 0.6s ease-out;
    }

    /* Empty column invite to drop */
    .kanban-drop-zone:empty::after {
        content: '';
        display: block;
        width: 100%;
        height: 80px;
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        margin: 10px 0;
    }

    .kanban-empty-state {
        border: 1px dashed #dbe4ee;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.6);
    }

    /* Progress bar gradients */
    .progress-red { background: #f87171; }
    .progress-orange { background: #fb923c; }
    .progress-blue { background: #60a5fa; }
    .progress-green { background: #34d399; }

    .num-font {
        font-variant-numeric: tabular-nums;
        font-feature-settings: 'tnum';
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .task-sidebar {
        position: sticky;
        top: 1rem;
    }

    .task-nav-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.375rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.8125rem;
        color: #4b5563;
        transition: all 0.15s ease;
        text-align: left;
    }
    .task-nav-item:hover {
        background: #f1f5f9;
        color: #1e293b;
    }
    .task-nav-item.active {
        background: #e2e8f0;
        color: #0f172a;
        font-weight: 600;
    }
    [dir="rtl"] .task-nav-item {
        text-align: right;
    }

    .task-nav-count {
        font-size: 0.75rem;
        background: #e5e7eb;
        color: #6b7280;
        padding: 0.0625rem 0.5rem;
        border-radius: 999px;
        font-weight: 600;
        min-width: 1.25rem;
        text-align: center;
    }
    .task-nav-item.active .task-nav-count {
        background: #cbd5e1;
        color: #475569;
    }

    .task-group-header {
        user-select: none;
        -webkit-user-select: none;
    }
    .task-group-header:hover {
        background: #fafafa;
    }

    .task-mobile-sidebar {
        transition: opacity 0.2s ease;
    }
    .task-mobile-sidebar:not(.open) {
        opacity: 0;
        pointer-events: none;
    }
    .task-mobile-sidebar.open {
        opacity: 1;
    }

    /* Completion animation */
    .task-completing {
        animation: taskComplete 0.4s ease-out forwards;
    }
    @keyframes taskComplete {
        0% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(0.98); }
        100% { opacity: 0.4; height: 0; padding: 0; margin: 0; overflow: hidden; }
    }

    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type="number"] {
        -moz-appearance: textfield;
    }

    /* Better scrollbar for drawer */
    .task-panel .overflow-y-auto::-webkit-scrollbar {
        width: 4px;
    }
    .task-panel .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 99px;
    }

    /* Kanban column scrollbar */
    .kanban-drop-zone::-webkit-scrollbar {
        width: 4px;
    }
    .kanban-drop-zone::-webkit-scrollbar-track {
        background: transparent;
    }
    .kanban-drop-zone::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 99px;
    }
    .kanban-drop-zone:hover::-webkit-scrollbar-thumb {
        background: #cbd5e1;
    }

    /* Toast notification for drag */
    .drag-toast {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%) translateY(100px);
        background: #1e293b;
        color: white;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        z-index: 10000;
        opacity: 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .drag-toast.show {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
    .drag-toast i {
        margin-left: 6px;
        color: #34d399;
    }
</style>
@endpush

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
<script>
    let draggedTaskElement = null;
    let draggedTaskId = null;
    let draggedFromStatus = null;

    function handleTaskDragStart(e) {
        draggedTaskElement = e.currentTarget;
        draggedTaskId = draggedTaskElement.dataset.taskId;
        draggedFromStatus = draggedTaskElement.closest('[data-kanban-col]')?.dataset.kanbanCol || null;
        draggedTaskElement.classList.add('task-dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', draggedTaskId);
        document.body.classList.add('is-dragging');
    }

    function handleTaskDragEnd(e) {
        if (draggedTaskElement) draggedTaskElement.classList.remove('task-dragging');
        document.querySelectorAll('.kanban-drop-zone, .sortable-list').forEach(z => z.classList.remove('task-drag-over'));
        document.body.classList.remove('is-dragging');
        draggedTaskElement = null;
        draggedTaskId = null;
        draggedFromStatus = null;
    }

    function getDropInsertAfter(zone, clientY) {
        const cards = [...zone.querySelectorAll('[data-task-id]:not(.task-dragging)')];
        let nearest = null;
        let nearestOffset = Number.NEGATIVE_INFINITY;

        cards.forEach((card) => {
            const rect = card.getBoundingClientRect();
            const offset = clientY - rect.top - rect.height / 2;
            if (offset < 0 && offset > nearestOffset) {
                nearestOffset = offset;
                nearest = card;
            }
        });

        return nearest;
    }

    function handleTaskDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        const zone = e.currentTarget;
        zone.classList.add('task-drag-over');

        if (!draggedTaskElement) return;
        const insertBeforeNode = getDropInsertAfter(zone, e.clientY);
        if (insertBeforeNode) {
            zone.insertBefore(draggedTaskElement, insertBeforeNode);
        } else {
            zone.appendChild(draggedTaskElement);
        }
    }

    function handleTaskDragLeave(e) {
        e.currentTarget.classList.remove('task-drag-over');
    }

    function handleTaskDrop(e, targetStatus) {
        e.stopPropagation();
        e.preventDefault();
        const zone = e.currentTarget;
        zone.classList.remove('task-drag-over');

        if (!draggedTaskId || !targetStatus) return;

        // Keep card order exactly where user dropped it
        const insertBeforeNode = getDropInsertAfter(zone, e.clientY);
        if (insertBeforeNode) {
            zone.insertBefore(draggedTaskElement, insertBeforeNode);
        } else {
            zone.appendChild(draggedTaskElement);
        }

        // Optimistic UI updates
        const emptyState = zone.querySelector('.text-center.py-6');
        if (emptyState) emptyState.remove(); // Remove "Drop here" text if exists
        draggedTaskElement.classList.remove('task-dragging');

        // Call Livewire
        const comp = window.getComponent ? window.getComponent() : null;
        if (comp) {
            const calls = [];

            if (targetStatus && targetStatus !== draggedFromStatus) {
                calls.push(comp.moveTaskToStatus(draggedTaskId, targetStatus));
            }

            const orderedIds = Array.from(document.querySelectorAll('[data-task-id]'))
                .map((el) => parseInt(el.dataset.taskId, 10))
                .filter((id) => !Number.isNaN(id));

            if (orderedIds.length > 0) {
                calls.push(comp.reorderTasks(orderedIds));
            }

            Promise.all(calls).then(() => {
                showToast('{{ __("tasks.task_moved") }}');
            });
        }
    }

document.addEventListener('livewire:init', function() {
    let dragToast = null;

    // Create toast element
    function createToast() {
        if (dragToast) return;
        dragToast = document.createElement('div');
        dragToast.className = 'drag-toast';
        document.body.appendChild(dragToast);
    }
    createToast();

    function showToast(message, icon = 'fa-check-circle') {
        if (!dragToast) createToast();
        dragToast.innerHTML = message + ' <i class="fa-solid ' + icon + '"></i>';
        dragToast.classList.add('show');
        setTimeout(() => dragToast.classList.remove('show'), 2000);
    }

    function getComponent() {
        const el = document.getElementById('task-manager-component');
        if (!el) return null;
        // Livewire v3 compatible
        const id = el.getAttribute('wire:id');
        if (id) return Livewire.find(id);
        if (el.__livewire_id) return Livewire.find(el.__livewire_id);
        return null;
    }

    function getStatusLabel(status) {
        const labels = {
            'todo': '{{ __("tasks.todo") }}',
            'in_progress': '{{ __("tasks.in_progress") }}',
            'review': '{{ __("tasks.review") }}',
            'done': '{{ __("tasks.done") }}'
        };
        return labels[status] || status;
    }

    // Attach globally so drag functions can use them
    window.getComponent = getComponent;
    window.showToast = showToast;
});
</script>
@endpush

@section('content')
<div class="px-4 py-4">
    <livewire:task-manager />
</div>
@endsection
