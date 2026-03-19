
<div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-6">
    <div class="flex flex-col items-center">
        
        <div class="w-full max-w-xs mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-3 text-center">
                <?php echo e(__('tasks.estimated_hours')); ?>

            </label>

            
            <div class="circular-slider-container" id="time-slider-<?php echo e($taskId); ?>" style="position: relative; width: 180px; height: 180px; display: flex; align-items: center; justify-content: center; user-select: none; margin: 0 auto;">
                <div class="circular-slider">
                    <svg viewBox="0 0 100 100" style="width: 100%; height: 100%; transform: rotate(-90deg); overflow: visible;">
                        
                        <circle class="track" cx="50" cy="50" r="40" fill="none" stroke="#e2e8f0" stroke-width="8" stroke-linecap="round"></circle>
                        
                        <circle class="progress" cx="50" cy="50" r="40" id="progress-circle-<?php echo e($taskId); ?>" fill="none" stroke="#00838f" stroke-width="8" stroke-linecap="round" stroke-dasharray="251.2" stroke-dashoffset="251.2" style="transition: stroke-dashoffset 0.1s;"></circle>
                        
                        <circle class="knob" cx="50" cy="10" r="5" id="knob-<?php echo e($taskId); ?>" fill="#fff" stroke="#00838f" stroke-width="4" style="cursor: grab; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)); transition: transform 0.1s;"></circle>
                    </svg>
                </div>
                <div class="slider-text" style="position: absolute; text-align: center; pointer-events: none;">
                    <span class="text-xl font-black text-gray-800 num-font block leading-none" id="time-display-<?php echo e($taskId); ?>">0h 00m</span>
                    <span class="text-[10px] text-gray-400 font-bold">تقدير</span>
                </div>
            </div>

            <p class="text-xs text-gray-500 text-center mb-2 mt-4">
                <?php echo e(__('tasks.spent')); ?>: <span class="font-bold text-gray-700"><?php echo e($spentTime); ?></span>
            </p>
            <p class="text-xs text-center px-4 py-2 bg-blue-50 rounded-lg border border-blue-100">
                <i class="fa-solid fa-circle-info text-blue-500"></i>
                <span class="text-blue-700"><?php echo e(__('tasks.drag_to_set_hours')); ?></span>
            </p>

            
            <input type="hidden" wire:model.live="taskEstimatedHours" id="hours-input-<?php echo e($taskId); ?>">
        </div>

        
        <div class="flex gap-3 w-full max-w-xs mt-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($timerRunning): ?>
                <button wire:click="pauseTimer" class="flex-1 bg-amber-500 text-white py-3 rounded-xl font-semibold hover:bg-amber-600 transition">
                    <i class="fa-solid fa-pause"></i> <?php echo e(__('tasks.pause_timer')); ?>

                </button>
            <?php else: ?>
                <button wire:click="startTimer" class="flex-1 bg-green-500 text-white py-3 rounded-xl font-semibold hover:bg-green-600 transition">
                    <i class="fa-solid fa-play"></i> <?php echo e(__('tasks.start_timer')); ?>

                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>

<script>
(function initCircularSlider() {
    const taskId = <?php echo e($taskId); ?>;
    const slider = document.getElementById('time-slider-' + taskId);
    const progress = document.getElementById('progress-circle-' + taskId);
    const knob = document.getElementById('knob-' + taskId);
    const display = document.getElementById('time-display-' + taskId);
    const hoursInput = document.getElementById('hours-input-' + taskId);

    if (!slider || !progress || !knob || !display) {
        console.error('Circular slider elements not found for task ' + taskId);
        return;
    }

    // Prevent duplicate initialization
    if (slider.dataset.initialized === 'true') return;
    slider.dataset.initialized = 'true';

    let isDragging = false;
    let accumulatedDegrees = 0; // Start from 0
    let lastAngle = 0;

    const radius = 40;
    const center = 50;
    const circumference = 2 * Math.PI * radius; // ~251.2

    // Initialize stroke dasharray
    progress.style.strokeDasharray = circumference;
    progress.style.strokeDashoffset = circumference;

    function getAngle(clientX, clientY) {
        const rect = slider.getBoundingClientRect();
        const x = clientX - rect.left - rect.width / 2;
        const y = clientY - rect.top - rect.height / 2;
        let angle = Math.atan2(y, x) * (180 / Math.PI);
        angle = angle + 90; // Rotate so 0 is at top
        if (angle < 0) angle += 360;
        return angle;
    }

    function updateUI() {
        // 360 degrees = 1 hour = 60 minutes, so 6 degrees = 1 minute
        let totalMinutes = Math.floor(accumulatedDegrees / 6);
        let hours = Math.floor(totalMinutes / 60);
        let minutes = totalMinutes % 60;
        display.innerText = hours + 'h ' + minutes.toString().padStart(2, '0') + 'm';

        // Update Progress Bar (only current hour rotation)
        let currentRotation = accumulatedDegrees % 360;
        const offset = circumference - (currentRotation / 360) * circumference;
        progress.style.strokeDashoffset = offset;

        // Update Knob Position
        const rad = (currentRotation - 90) * (Math.PI / 180);
        const kx = center + radius * Math.cos(rad);
        const ky = center + radius * Math.sin(rad);
        knob.setAttribute('cx', kx);
        knob.setAttribute('cy', ky);

        // Update Livewire input
        if (hoursInput) {
            let totalHours = (hours + (minutes / 60)).toFixed(1);
            if (hoursInput.value != totalHours) {
                hoursInput.value = totalHours;
                hoursInput.dispatchEvent(new Event('input', {bubbles: true}));
            }
        }
    }

    function startDrag(clientX, clientY) {
        isDragging = true;
        lastAngle = getAngle(clientX, clientY);
        knob.style.transform = 'scale(1.2)';
        // Snap to click position on first click if at 0
        if (accumulatedDegrees === 0) {
            accumulatedDegrees = lastAngle;
            updateUI();
        }
    }

    function onDrag(clientX, clientY) {
        if (!isDragging) return;

        let currentAngle = getAngle(clientX, clientY);
        let delta = currentAngle - lastAngle;

        // Handle crossing the 0/360 boundary
        if (delta < -180) delta += 360;
        if (delta > 180) delta -= 360;

        accumulatedDegrees += delta;

        // Clamp values
        if (accumulatedDegrees < 0) accumulatedDegrees = 0;
        // Max 24 hours = 24 * 360 = 8640 degrees
        if (accumulatedDegrees > 8640) accumulatedDegrees = 8640;

        lastAngle = currentAngle;
        updateUI();
    }

    function stopDrag() {
        isDragging = false;
        knob.style.transform = 'scale(1)';
    }

    // Mouse events
    slider.addEventListener('mousedown', function(e) {
        e.preventDefault();
        startDrag(e.clientX, e.clientY);
    });

    document.addEventListener('mousemove', function(e) {
        if (isDragging) {
            e.preventDefault();
            onDrag(e.clientX, e.clientY);
        }
    });

    document.addEventListener('mouseup', stopDrag);

    // Touch support
    slider.addEventListener('touchstart', function(e) {
        e.preventDefault();
        const touch = e.touches[0];
        startDrag(touch.clientX, touch.clientY);
    }, { passive: false });

    document.addEventListener('touchmove', function(e) {
        if (isDragging) {
            e.preventDefault();
            const touch = e.touches[0];
            onDrag(touch.clientX, touch.clientY);
        }
    }, { passive: false });

    document.addEventListener('touchend', stopDrag);

    // Initialize UI
    updateUI();

    console.log('Circular slider initialized for task ' + taskId);
})();
</script>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views\livewire\task-modal-circular.blade.php ENDPATH**/ ?>