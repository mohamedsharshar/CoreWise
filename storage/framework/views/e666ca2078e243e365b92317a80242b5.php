<?php $__env->startSection('title', __('tasks.title')); ?>
<?php $__env->startSection('page_title', __('tasks.my_tasks')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ===== Task Page Redesign ===== */
    .task-page {
        width: 100%;
    }

    /* ===== Stat Cards ===== */
    .t-stat {
        background: #fff;
        border-radius: 18px;
        padding: 24px 22px;
        border: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .t-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.05);
    }

    .t-stat::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        border-radius: 0 0 18px 18px;
        transition: opacity 0.3s ease;
        opacity: 0;
    }

    .t-stat:hover::after {
        opacity: 1;
    }

    .t-stat.pending::after {
        background: linear-gradient(90deg, #f59e0b, #f97316);
    }

    .t-stat.progress::after {
        background: linear-gradient(90deg, #3b82f6, #6366f1);
    }

    .t-stat.done::after {
        background: linear-gradient(90deg, #10b981, #059669);
    }

    .t-stat.overdue::after {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }

    .t-stat .t-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .t-stat .t-num {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.5px;
    }

    /* ===== White Card ===== */
    .t-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #eef2f7;
        overflow: hidden;
    }

    .t-card-head {
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f5f7fa;
    }

    .t-card-head h3 {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .t-card-head h3 .dot {
        width: 4px;
        height: 20px;
        border-radius: 3px;
    }

    /* ===== Task Card ===== */
    .task-card {
        transition: all 0.3s ease;
        border: 1px solid #eef2f7;
    }

    .task-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        border-color: #d1ecee;
    }

    .border-l-high {
        border-left-width: 4px;
        border-left-color: #ef4444;
    }

    .border-l-medium {
        border-left-width: 4px;
        border-left-color: #f59e0b;
    }

    .border-l-low {
        border-left-width: 4px;
        border-left-color: #10b981;
    }

    /* ===== Timer Widget ===== */
    .timer-widget {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #eef2f7;
        overflow: hidden;
    }

    .timer-display {
        background: linear-gradient(135deg, #00838f 0%, #006064 100%);
        border-radius: 14px;
        padding: 20px;
        margin: 20px;
    }

    /* ===== Deadline Card ===== */
    .deadline-header {
        background: linear-gradient(135deg, #00838f 0%, #006064 100%);
        padding: 22px 24px;
    }

    /* ===== Circular Progress ===== */
    .circular-progress {
        position: relative;
        width: 200px;
        height: 200px;
    }

    .circular-progress svg {
        transform: rotate(-90deg);
    }

    .circular-progress-circle {
        fill: none;
        stroke-width: 10;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.5s ease, stroke 0.3s ease;
    }

    .circular-progress-bg {
        stroke: #e5e7eb;
    }

    .circular-progress-bar {
        stroke: #00838f;
    }

    .circular-progress-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }

    /* ===== Number Font ===== */
    .num-font {
        font-variant-numeric: tabular-nums;
        font-feature-settings: 'tnum';
    }

    /* ===== Custom Range Slider ===== */
    input[type="range"] {
        -webkit-appearance: none;
        appearance: none;
        background: transparent;
    }

    input[type="range"]::-webkit-slider-track {
        background: #e5e7eb;
        height: 8px;
        border-radius: 4px;
    }

    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #00838f;
        cursor: pointer;
        margin-top: -6px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    input[type="range"]::-webkit-slider-thumb:hover {
        background: #006064;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    input[type="range"]::-moz-range-track {
        background: #e5e7eb;
        height: 8px;
        border-radius: 4px;
    }

    input[type="range"]::-moz-range-thumb {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #00838f;
        cursor: pointer;
        border: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    input[type="range"]::-moz-range-thumb:hover {
        background: #006064;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    /* ===== Knob ===== */
    #knob {
        transition: transform 0.1s ease;
    }

    /* ===== Filter Pill ===== */
    .filter-pill {
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .filter-pill:hover {
        transform: translateY(-1px);
    }

    .filter-pill.active {
        box-shadow: 0 3px 10px rgba(0, 131, 143, 0.15);
    }

    /* ===== Scrollbar ===== */
    .nice-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .nice-scroll::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 5px;
    }

    .nice-scroll {
        scrollbar-width: thin;
        scrollbar-color: #e2e8f0 transparent;
    }

    /* ===== Animations ===== */
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        opacity: 0;
    }

    .fade-in-1 {
        animation-delay: 0.05s;
    }

    .fade-in-2 {
        animation-delay: 0.1s;
    }

    .fade-in-3 {
        animation-delay: 0.15s;
    }

    .fade-in-4 {
        animation-delay: 0.2s;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="task-page px-4 py-6">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('task-manager', []);

$key = null;
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3110992895-0', $key);

$__html = app('livewire')->mount($__name, $__params, $key, $__componentSlots);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\jobs\index.blade.php ENDPATH**/ ?>