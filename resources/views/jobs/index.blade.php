@extends('layouts.dashboard')

@section('title', __('tasks.title'))
@section('page_title', __('tasks.my_tasks'))

@push('styles')
<style>
    .task-row {
        transition: all 0.15s ease;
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

    /* Kanban column accent colors */
    .kanban-col-todo { --col-accent: #94a3b8; border-top: 3px solid #94a3b8; }
    .kanban-col-in_progress { --col-accent: #3b82f6; border-top: 3px solid #3b82f6; }
    .kanban-col-review { --col-accent: #f59e0b; border-top: 3px solid #f59e0b; }
    .kanban-col-done { --col-accent: #10b981; border-top: 3px solid #10b981; }

    .kanban-card {
        transition: all 0.15s ease;
    }
    .kanban-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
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
</style>
@endpush

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('livewire:init', function() {
    let kanbanSortables = [];
    let listSortables = [];

    function getComponent() {
        const el = document.querySelector('[wire\\:id]');
        if (!el || !el.__livewire_id) return null;
        return Livewire.find(el.__livewire_id);
    }

    function initKanbanSortable() {
        document.querySelectorAll('[data-kanban-col]').forEach(el => {
            const status = el.dataset.kanbanCol;
            const sortable = new Sortable(el, {
                group: 'kanban',
                animation: 200,
                ghostClass: 'opacity-30',
                dragClass: 'shadow-lg scale-105',
                handle: '.kanban-card',
                direction: 'vertical',
                onEnd: function(evt) {
                    const taskId = evt.item.dataset.taskId;
                    const newStatus = evt.to.dataset.kanbanCol;
                    const oldStatus = evt.from.dataset.kanbanCol;
                    const comp = getComponent();
                    if (!comp) return;
                    if (newStatus !== oldStatus) {
                        comp.moveTaskToStatus(taskId, newStatus);
                    } else {
                        const orderedIds = [];
                        evt.to.querySelectorAll('[data-task-id]').forEach(card => {
                            orderedIds.push(card.dataset.taskId);
                        });
                        if (orderedIds.length) {
                            comp.reorderTasks(orderedIds);
                        }
                    }
                }
            });
            kanbanSortables.push(sortable);
        });
    }

    function initListSortable() {
        document.querySelectorAll('.sortable-list').forEach(el => {
            const sortable = new Sortable(el, {
                group: 'list',
                animation: 200,
                ghostClass: 'opacity-30',
                dragClass: 'shadow-lg',
                handle: '.task-row',
                direction: 'vertical',
                onEnd: function(evt) {
                    const orderedIds = [];
                    evt.to.querySelectorAll('[data-task-id]').forEach(row => {
                        orderedIds.push(row.dataset.taskId);
                    });
                    const comp = getComponent();
                    if (comp && orderedIds.length) {
                        comp.reorderTasks(orderedIds);
                    }
                }
            });
            listSortables.push(sortable);
        });
    }

    function initAll() {
        kanbanSortables.forEach(s => s.destroy());
        listSortables.forEach(s => s.destroy());
        kanbanSortables = [];
        listSortables = [];
        initKanbanSortable();
        initListSortable();
    }

    initAll();

    Livewire.hook('message.processed', () => {
        setTimeout(initAll, 50);
    });
});
</script>
@endpush

@section('content')
<div class="px-4 py-4">
    <livewire:task-manager />
</div>
@endsection