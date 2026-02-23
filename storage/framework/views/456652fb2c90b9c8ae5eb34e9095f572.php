<div wire:poll.60s="loadAttendance">
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
        <div class="mb-4 bg-green-50 border-2 border-green-200 text-green-800 px-6 py-4 rounded-xl flex items-center gap-3 animate-fade-in">
            <i class="fa-solid fa-check-circle text-2xl"></i>
            <span class="font-semibold"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(session()->has('error')): ?>
        <div class="mb-4 bg-red-50 border-2 border-red-200 text-red-800 px-6 py-4 rounded-xl flex items-center gap-3 animate-fade-in">
            <i class="fa-solid fa-exclamation-circle text-2xl"></i>
            <span class="font-semibold"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance): ?>
        
        <div class="space-y-6">
            
            <div class="flex items-center justify-between">
                <span class="status-badge status-<?php echo e($todayAttendance->status); ?>">
                    <i class="fa-solid fa-circle-check"></i>
                    <?php echo e(__('attendance.' . $todayAttendance->status)); ?>

                </span>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->status === 'late'): ?>
                    <span class="text-amber-600 font-semibold">
                        <i class="fa-solid fa-clock"></i>
                        <?php echo e(__('attendance.you_are_late')); ?>

                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4" 
                 data-check-in-time="<?php echo e($todayAttendance->check_in_time); ?>"
                 data-logged-time="<?php echo e($todayLoggedTime); ?>">
                <div class="p-4 bg-green-50 rounded-xl border-2 border-green-200">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-arrow-right-to-bracket text-green-600"></i>
                        <p class="text-sm font-semibold text-green-800"><?php echo e(__('attendance.check_in_time')); ?></p>
                    </div>
                    <p class="text-3xl font-bold text-green-700">
                        <?php echo e($todayAttendance->check_in_time ? $todayAttendance->check_in_time->format('h:i A') : '--:--'); ?>

                    </p>
                    <p class="text-xs text-green-600 mt-1"><?php echo e(__('attendance.start_label')); ?></p>
                </div>

                <div class="p-4 bg-red-50 rounded-xl border-2 border-red-200">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-arrow-right-from-bracket text-red-600"></i>
                        <p class="text-sm font-semibold text-red-800"><?php echo e(__('attendance.check_out_time')); ?></p>
                    </div>
                    <p class="text-3xl font-bold text-red-700">
                        <?php echo e($todayAttendance->check_out_time ? $todayAttendance->check_out_time->format('h:i A') : '--:--'); ?>

                    </p>
                    <p class="text-xs text-red-600 mt-1"><?php echo e(__('attendance.end_label')); ?></p>
                </div>

                <div class="p-4 bg-purple-50 rounded-xl border-2 border-purple-200">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-tasks text-purple-600"></i>
                        <p class="text-sm font-semibold text-purple-800 flex items-center gap-2">
                            <?php echo e(__('attendance.logged_time')); ?>

                            <span class="group relative">
                                <i class="fa-solid fa-circle-info text-purple-500 cursor-help text-xs"></i>
                                <span class="invisible group-hover:visible absolute <?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?>-0 top-6 bg-gray-800 text-white text-xs rounded-lg px-3 py-2 whitespace-nowrap z-10 shadow-lg">
                                    <?php echo e(__('attendance.logged_time_tooltip')); ?>

                                </span>
                            </span>
                        </p>
                    </div>
                    <p class="text-3xl font-bold text-purple-700" id="logged-time-display" wire:ignore>
                        <?php
                            $loggedHours = floor($todayLoggedTime / 3600);
                            $loggedMinutes = floor(($todayLoggedTime % 3600) / 60);
                        ?>
                        <?php echo e($loggedHours); ?>h <?php echo e($loggedMinutes); ?>m
                    </p>
                    <div class="flex items-center gap-2 mt-2 text-xs">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($completedTasksCount > 0): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-full font-medium">
                                <i class="fa-solid fa-check-circle"></i>
                                <?php echo e($completedTasksCount); ?> <?php echo e(__('attendance.completed')); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTasksCount > 0): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-700 rounded-full font-medium">
                                <i class="fa-solid fa-play-circle"></i>
                                <?php echo e($activeTasksCount); ?> <?php echo e(__('attendance.active')); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($completedTasksCount == 0 && $activeTasksCount == 0): ?>
                            <span class="text-purple-600 font-medium">
                                <i class="fa-solid fa-calendar-day"></i>
                                <?php echo e(__('attendance.no_tasks_today')); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->check_out_time): ?>
                <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl border-2 border-blue-300 shadow-md">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-business-time text-blue-600 text-xl"></i>
                            <p class="text-sm font-semibold text-blue-800"><?php echo e(__('attendance.total_hours_today')); ?></p>
                        </div>
                        <span class="px-3 py-1 bg-blue-200 text-blue-800 rounded-full text-xs font-bold">
                            <?php echo e(__('attendance.checked_out')); ?>

                        </span>
                    </div>
                    <p class="text-4xl font-bold text-blue-700">
                        <?php
                            $hours = floor($todayAttendance->total_hours);
                            $minutes = round(($todayAttendance->total_hours - $hours) * 60);
                        ?>
                        <?php echo e($hours); ?>h <?php echo e($minutes); ?>m
                    </p>
                    <p class="text-xs text-blue-600 mt-2">
                        <i class="fa-solid fa-check-circle"></i>
                        <?php echo e(__('attendance.counting_live')); ?>

                    </p>
                </div>
            <?php else: ?>
                <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl border-2 border-blue-300 shadow-md">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-business-time text-blue-600 text-xl"></i>
                            <p class="text-sm font-semibold text-blue-800"><?php echo e(__('attendance.total_hours_today')); ?></p>
                        </div>
                        <span class="px-3 py-1 bg-green-200 text-green-800 rounded-full text-xs font-bold animate-pulse">
                            <i class="fa-solid fa-circle text-green-500"></i>
                            <?php echo e(__('attendance.counting_live')); ?>

                        </span>
                    </div>
                    <p class="text-4xl font-bold text-blue-700 num-font" id="live-hours" dir="ltr" style="text-align: right;" wire:ignore>
                        <span id="hours-display">0</span>h <span id="minutes-display">0</span>m <span id="seconds-display">0</span>s
                    </p>
                    <p class="text-xs text-blue-600 mt-2">
                        <i class="fa-solid fa-stopwatch"></i>
                        <?php echo e(__('attendance.counting_live')); ?>

                    </p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$todayAttendance->check_out_time): ?>
                <button wire:click="checkOut" wire:loading.attr="disabled" class="w-full bg-red-500 text-white py-4 rounded-xl font-bold text-lg hover:bg-red-600 transition shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="checkOut">
                        <i class="fa-solid fa-right-from-bracket <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('attendance.check_out')); ?>

                    </span>
                    <span wire:loading wire:target="checkOut">
                        <i class="fa-solid fa-spinner fa-spin <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                        <?php echo e(__('attendance.processing')); ?>...
                    </span>
                </button>
            <?php else: ?>
                <div class="space-y-3">
                    <div class="text-center py-4 bg-gray-50 rounded-xl">
                        <i class="fa-solid fa-check-circle text-4xl text-green-500 mb-2"></i>
                        <p class="text-gray-600 font-semibold"><?php echo e(__('attendance.checked_out')); ?></p>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canCancelCheckout): ?>
                        <div id="cancel-checkout-container" class="bg-amber-100 border-2 border-amber-400 rounded-xl p-4 shadow-md"
                             data-checkout-time="<?php echo e($todayAttendance->check_out_time); ?>">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-clock text-amber-700"></i>
                                    <span class="text-sm text-amber-900 font-bold">
                                        <span id="countdown-timer">5:00</span> <?php echo e(__('attendance.time_remaining')); ?>

                                    </span>
                                </div>
                            </div>
                            <button wire:click="openCancelModal" wire:loading.attr="disabled" class="w-full bg-amber-600 text-black py-3 rounded-lg font-bold hover:bg-amber-700 transition disabled:opacity-50 shadow-sm">
                                <span wire:loading.remove wire:target="openCancelModal">
                                    <i class="fa-solid fa-rotate-left <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                                    <?php echo e(__('attendance.cancel_checkout')); ?>

                                </span>
                                <span wire:loading wire:target="openCancelModal">
                                    <i class="fa-solid fa-spinner fa-spin"></i>
                                </span>
                            </button>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php else: ?>
        
        <div class="text-center py-12">
            <div class="w-24 h-24 bg-[#00838f] bg-opacity-10 rounded-full flex items-center justify-center mx-auto mb-6 pulse-animation">
                <i class="fa-solid fa-clock text-5xl text-[#00838f]"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e(__('attendance.not_checked_in_yet')); ?></h3>
            <p class="text-gray-600 mb-6"><?php echo e(__('attendance.work_schedule')); ?>: <?php echo e(\App\Models\AttendanceSetting::getValue('work_start_time', '09:00')); ?> - <?php echo e(\App\Models\AttendanceSetting::getValue('work_end_time', '17:00')); ?></p>

            <button wire:click="checkIn" wire:loading.attr="disabled" class="px-8 py-4 bg-[#00838f] text-white rounded-xl font-bold text-lg hover:bg-[#006064] transition shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                <span wire:loading.remove wire:target="checkIn">
                    <i class="fa-solid fa-right-to-bracket <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                    <?php echo e(__('attendance.check_in')); ?>

                </span>
                <span wire:loading wire:target="checkIn">
                    <i class="fa-solid fa-spinner fa-spin <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                    <?php echo e(__('attendance.processing')); ?>...
                </span>
            </button>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCancelModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 animate-fadeIn"
             wire:click.self="closeCancelModal"
             id="cancel-modal-overlay">
            <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full transform transition-all animate-scaleIn"
                 onclick="event.stopPropagation()">
                
                <div class="bg-gradient-to-r from-amber-500 to-orange-500 text-black p-6 rounded-t-3xl">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-exclamation-triangle text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold"><?php echo e(__('attendance.cancel_checkout')); ?></h3>
                                <p class="text-sm text-black text-opacity-80"><?php echo e(__('attendance.cancel_checkout_confirm')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="p-6" wire:ignore.self>
                    <div class="bg-amber-50 border-2 border-amber-200 rounded-xl p-4 mb-6"
                         data-checkout-time="<?php echo e($todayAttendance->check_out_time); ?>">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-info-circle text-2xl text-amber-600 mt-1"></i>
                            <div class="flex-1">
                                <p class="text-amber-800 font-semibold mb-2"><?php echo e(__('attendance.cancel_checkout_info_title')); ?></p>
                                <ul class="text-sm text-amber-700 space-y-1">
                                    <li>• <?php echo e(__('attendance.cancel_checkout_info_1')); ?></li>
                                    <li>• <?php echo e(__('attendance.cancel_checkout_info_2')); ?></li>
                                    <li>• <strong><span id="modal-countdown-timer">5:00</span> <?php echo e(__('attendance.time_remaining')); ?></strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    
                    <div class="flex gap-3">
                        <button wire:click="closeCancelModal" class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition">
                            <i class="fa-solid fa-times <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                            <?php echo e(__('attendance.cancel')); ?>

                        </button>
                        <button wire:click="confirmCancelCheckout" wire:loading.attr="disabled" class="flex-1 px-6 py-3 bg-amber-500 text-black rounded-xl font-semibold hover:bg-amber-600 transition shadow-lg hover:shadow-xl disabled:opacity-50">
                            <span wire:loading.remove wire:target="confirmCancelCheckout">
                                <i class="fa-solid fa-check <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                                <?php echo e(__('attendance.confirm')); ?>

                            </span>
                            <span wire:loading wire:target="confirmCancelCheckout">
                                <i class="fa-solid fa-spinner fa-spin"></i>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Real-time countdown in modal (5 minutes)
            (function() {
                const modalOverlay = document.getElementById('cancel-modal-overlay');
                if (!modalOverlay) return;

                const infoBox = modalOverlay.querySelector('[data-checkout-time]');
                if (!infoBox) return;

                const checkoutTime = new Date(infoBox.dataset.checkoutTime);
                const modalCountdownElement = document.getElementById('modal-countdown-timer');
                let modalCountdownInterval; // Declare first

                function updateModalCountdown() {
                    const now = new Date();
                    const diffInMs = now.getTime() - checkoutTime.getTime();
                    const totalSecondsPassed = Math.floor(diffInMs / 1000);

                    // Calculate remaining time (5 minutes = 300 seconds)
                    const totalSecondsRemaining = 300 - totalSecondsPassed;

                    if (totalSecondsRemaining <= 0) {
                        // Time's up - close modal
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('closeCancelModal');
                        if (modalCountdownInterval) clearInterval(modalCountdownInterval);
                        return;
                    }

                    // Calculate minutes and seconds remaining
                    const minutesRemaining = Math.floor(totalSecondsRemaining / 60);
                    const secondsRemaining = totalSecondsRemaining % 60;

                    // Display format: "4:45" (minutes:seconds)
                    modalCountdownElement.textContent = minutesRemaining + ':' +
                        (secondsRemaining < 10 ? '0' : '') + secondsRemaining;
                }

                // Update immediately
                updateModalCountdown();

                // Update every second
                modalCountdownInterval = setInterval(updateModalCountdown, 1000);

                // Clean up when modal is closed
                modalOverlay.addEventListener('click', function(e) {
                    if (e.target === modalOverlay) {
                        if (modalCountdownInterval) clearInterval(modalCountdownInterval);
                    }
                });
            })();
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <script>
        (function() {
            let countdownInterval = null;
            
            function initializeCancelCountdown() {
                // Clear any existing interval
                if (countdownInterval) {
                    clearInterval(countdownInterval);
                    countdownInterval = null;
                }
                
                const container = document.getElementById('cancel-checkout-container');
                if (!container) return;

                const checkoutTime = new Date(container.dataset.checkoutTime);
                const countdownElement = document.getElementById('countdown-timer');
                if (!countdownElement) return;

                function updateCountdown() {
                    if (!countdownElement) return;
                    
                    const now = new Date();
                    const diffInMs = now.getTime() - checkoutTime.getTime();
                    const totalSecondsPassed = Math.floor(diffInMs / 1000);

                    // Calculate remaining time (5 minutes = 300 seconds)
                    const totalSecondsRemaining = 300 - totalSecondsPassed;

                    if (totalSecondsRemaining <= 0) {
                        // Time's up - hide the cancel button
                        container.style.display = 'none';
                        if (countdownInterval) clearInterval(countdownInterval);

                        // Refresh the component to update state
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('loadAttendance');
                        return;
                    }

                    // Calculate minutes and seconds remaining
                    const minutesRemaining = Math.floor(totalSecondsRemaining / 60);
                    const secondsRemaining = totalSecondsRemaining % 60;

                    // Display format: "4:45" (minutes:seconds)
                    countdownElement.textContent = minutesRemaining + ':' +
                        (secondsRemaining < 10 ? '0' : '') + secondsRemaining;
                }

                // Update immediately
                updateCountdown();

                // Update every second
                countdownInterval = setInterval(updateCountdown, 1000);
            }
            
            // Initialize on page load
            initializeCancelCountdown();
            
            // Re-initialize after Livewire updates
            document.addEventListener('livewire:init', () => {
                Livewire.hook('morph.updated', (params) => {
                    setTimeout(initializeCancelCountdown, 100);
                });
            });
        })();
    </script>

    
    <script>
        (function() {
            let liveHoursInterval = null;
            
            function initializeLiveCounter() {
                // Clear any existing interval
                if (liveHoursInterval) {
                    clearInterval(liveHoursInterval);
                    liveHoursInterval = null;
                }
                
                const checkInTimeElement = document.querySelector('[data-check-in-time]');
                if (!checkInTimeElement) return;
                
                const checkInTime = checkInTimeElement.dataset.checkInTime;
                if (!checkInTime) return;
                
                const loggedTimeElement = document.querySelector('[data-logged-time]');
                let initialLoggedTime = loggedTimeElement ? parseInt(loggedTimeElement.dataset.loggedTime) : 0;

                function updateLiveHours() {
                    const checkIn = new Date(checkInTime);
                    const now = new Date();

                    const diffInMs = now.getTime() - checkIn.getTime();
                    const totalSeconds = Math.floor(diffInMs / 1000);

                    const hours = Math.floor(totalSeconds / 3600);
                    const minutes = Math.floor((totalSeconds % 3600) / 60);
                    const seconds = totalSeconds % 60;

                    const hoursDisplay = document.getElementById('hours-display');
                    const minutesDisplay = document.getElementById('minutes-display');
                    const secondsDisplay = document.getElementById('seconds-display');

                    if (hoursDisplay) hoursDisplay.textContent = hours;
                    if (minutesDisplay) minutesDisplay.textContent = minutes;
                    if (secondsDisplay) secondsDisplay.textContent = seconds;
                }

                function updateLoggedTimeDisplay() {
                    const loggedTimeDisplay = document.getElementById('logged-time-display');
                    if (loggedTimeDisplay && initialLoggedTime !== undefined) {
                        const loggedHours = Math.floor(initialLoggedTime / 3600);
                        const loggedMinutes = Math.floor((initialLoggedTime % 3600) / 60);
                        loggedTimeDisplay.textContent = loggedHours + 'h ' + loggedMinutes + 'm';
                    }
                }

                // Update immediately
                updateLiveHours();
                updateLoggedTimeDisplay();

                // Update live hours every second
                liveHoursInterval = setInterval(updateLiveHours, 1000);

                // Update logged time from server every 30 seconds
                setInterval(function() {
                    fetch(window.location.href, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).then(response => response.text()).then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newLoggedTimeElement = doc.getElementById('logged-time-display');
                        if (newLoggedTimeElement) {
                            const loggedTimeDisplay = document.getElementById('logged-time-display');
                            if (loggedTimeDisplay) {
                                loggedTimeDisplay.textContent = newLoggedTimeElement.textContent;
                            }
                        }
                    }).catch(err => {
                        console.info('Could not update logged time');
                    });
                }, 30000);
            }
            
            // Initialize on page load
            initializeLiveCounter();
            
            // Re-initialize after Livewire updates
            document.addEventListener('livewire:init', () => {
                Livewire.hook('morph.updated', (params) => {
                    // Small delay to ensure DOM is updated
                    setTimeout(initializeLiveCounter, 100);
                });
            });
        })();
    </script>

    
    <script>
        // GPS Geolocation support for check-in and check-out
        let userLocation = null;
        let gpsRetryCount = 0;
        const GPS_MAX_RETRIES = 2;

        // Request location - tries cached first, then high accuracy
        function requestLocation(highAccuracy = false) {
            if (!navigator.geolocation) {
                console.info('ℹ Geolocation API not supported');
                return Promise.resolve(null);
            }

            return new Promise((resolve) => {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        userLocation = {
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude,
                            accuracy: position.coords.accuracy
                        };
                        gpsRetryCount = 0;
                        console.log('✓ GPS Location obtained (accuracy: ' + Math.round(position.coords.accuracy) + 'm):', userLocation);
                        resolve(userLocation);
                    },
                    function(error) {
                        console.info('ℹ GPS attempt failed:', error.message, '(code: ' + error.code + ')');

                        // Retry with different settings
                        if (gpsRetryCount < GPS_MAX_RETRIES) {
                            gpsRetryCount++;
                            console.info('ℹ Retrying GPS... (attempt ' + (gpsRetryCount + 1) + ')');
                            // Toggle accuracy mode on retry
                            requestLocation(!highAccuracy).then(resolve);
                            return;
                        }

                        console.info('ℹ GPS not available after retries');
                        resolve(null);
                    },
                    {
                        enableHighAccuracy: highAccuracy,
                        timeout: highAccuracy ? 30000 : 15000,
                        maximumAge: highAccuracy ? 0 : 60000
                    }
                );
            });
        }

        // Request location on page load (use cached for speed)
        requestLocation(false);

        // Intercept Livewire calls to add GPS data
        document.addEventListener('livewire:init', () => {
            // Listen for wire:click events
            document.addEventListener('click', async function(e) {
                const wireClick = e.target.closest('[wire\\:click]');
                if (!wireClick) return;
                
                const action = wireClick.getAttribute('wire:click');
                
                if (action === 'checkIn') {
                    console.log('Intercepting checkIn call');
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Get fresh GPS if not available
                    if (!userLocation) {
                        console.info('ℹ Requesting GPS for check-in...');
                        await requestLocation(true);
                    }
                    
                    if (userLocation) {
                        console.log('✓ Calling checkIn with GPS:', userLocation);
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('checkIn', userLocation);
                    } else {
                        console.info('ℹ No GPS data available for checkIn');
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('checkIn', null);
                    }
                } else if (action === 'checkOut') {
                    console.log('Intercepting checkOut call');
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Get fresh GPS if not available
                    if (!userLocation) {
                        console.info('ℹ Requesting GPS for check-out...');
                        await requestLocation(true);
                    }
                    
                    if (userLocation) {
                        console.log('✓ Calling checkOut with GPS:', userLocation);
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('checkOut', userLocation);
                    } else {
                        console.info('ℹ No GPS data available for checkOut');
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('checkOut', null);
                    }
                }
            }, true); // Use capture phase
        });
    </script>
</div>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/livewire/attendance-manager.blade.php ENDPATH**/ ?>