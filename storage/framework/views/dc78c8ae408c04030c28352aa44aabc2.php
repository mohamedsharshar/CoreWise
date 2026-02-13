<?php $__env->startSection('title', __('tasks.title')); ?>
<?php $__env->startSection('page_title', __('tasks.my_tasks')); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .task-card {
        transition: all 0.3s ease;
    }
    
    .task-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }
    
    .border-l-high { border-left-width: 4px; border-left-color: #ef4444; }
    .border-l-medium { border-left-width: 4px; border-left-color: #f59e0b; }
    .border-l-low { border-left-width: 4px; border-left-color: #10b981; }
    
    /* Circular Progress */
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
    
    /* Number font for better readability */
    .num-font {
        font-variant-numeric: tabular-nums;
        font-feature-settings: 'tnum';
    }
    
    /* Custom Range Slider */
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
    
    /* Circular Slider Knob Animation */
    #knob {
        transition: transform 0.1s ease;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6 md:p-8 max-w-7xl mx-auto w-full">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('task-manager', []);

$key = null;
$__componentSlots = [];

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-470811698-0', $key);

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

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/jobs/index.blade.php ENDPATH**/ ?>