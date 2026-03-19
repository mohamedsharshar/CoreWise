<div>
    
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
        <?php
            $loggedHours = floor($todayLoggedTime / 3600);
            $loggedMinutes = floor(($todayLoggedTime % 3600) / 60);
        ?>

        <div class="space-y-4">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="status-badge status-<?php echo e($todayAttendance->status); ?>">
                        <i class="fa-solid fa-circle-check"></i>
                        <?php echo e(__('attendance.' . $todayAttendance->status)); ?>

                    </span>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->is_late): ?>
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-amber-100 text-amber-700 text-sm font-semibold">
                            <i class="fa-solid fa-clock"></i>
                            <?php echo e(__('attendance.you_are_late')); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->late_minutes > 0): ?>
                                <span class="num-font">(<?php echo e($todayAttendance->late_minutes); ?><?php echo e(__('attendance.min')); ?>)</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->check_out_time): ?>
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                            <i class="fa-solid fa-check-double"></i>
                            <?php echo e(__('attendance.checked_out')); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->status === 'partial'): ?>
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-violet-100 text-violet-700 text-sm font-semibold">
                            <i class="fa-solid fa-stopwatch-20"></i>
                            <?php echo e(__('attendance.partial')); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->is_early_leave && $todayAttendance->early_leave_minutes > 0): ?>
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">
                            <i class="fa-solid fa-door-open"></i>
                            <?php echo e(__('attendance.early_leave_by')); ?>

                            <span class="num-font"><?php echo e($todayAttendance->early_leave_minutes); ?><?php echo e(__('attendance.min')); ?></span>
                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->has_overtime && $todayAttendance->overtime_hours > 0): ?>
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-teal-100 text-teal-700 text-sm font-semibold">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <?php echo e(__('attendance.overtime')); ?>

                            <span class="num-font"><?php echo e(number_format($todayAttendance->overtime_hours, 1)); ?>h</span>
                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <p class="text-sm text-gray-500">
                    <i class="fa-solid fa-calendar-day <?php echo e(app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2'); ?>"></i>
                    <?php echo e(now()->translatedFormat('l d F Y')); ?>

                </p>
            </div>

            <div class="grid gap-3 [grid-template-columns:repeat(auto-fit,minmax(220px,1fr))]"
                 data-check-in-time="<?php echo e($todayAttendance->check_in_time); ?>"
                 data-logged-time="<?php echo e($todayLoggedTime); ?>">
                <div class="min-w-0 p-4 bg-green-50 rounded-2xl border border-green-200">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-arrow-right-to-bracket text-green-600"></i>
                        <p class="text-sm font-semibold text-green-800"><?php echo e(__('attendance.check_in_time')); ?></p>
                    </div>
                    <p class="text-2xl xl:text-3xl font-bold text-green-700 num-font">
                        <?php echo e($todayAttendance->check_in_time ? $todayAttendance->check_in_time->format('h:i A') : '--:--'); ?>

                    </p>
                    <p class="text-xs text-green-600 mt-1"><?php echo e(__('attendance.start_label')); ?></p>
                </div>

                <div class="min-w-0 p-4 bg-rose-50 rounded-2xl border border-rose-200">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-arrow-right-from-bracket text-rose-600"></i>
                        <p class="text-sm font-semibold text-rose-800"><?php echo e(__('attendance.check_out_time')); ?></p>
                    </div>
                    <p class="text-2xl xl:text-3xl font-bold text-rose-700 num-font">
                        <?php echo e($todayAttendance->check_out_time ? $todayAttendance->check_out_time->format('h:i A') : '--:--'); ?>

                    </p>
                    <p class="text-xs text-rose-600 mt-1"><?php echo e(__('attendance.end_label')); ?></p>
                </div>

                <div class="min-w-0 p-4 bg-blue-50 rounded-2xl border border-blue-200">
                    <div class="flex items-center justify-between gap-3 mb-2">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-business-time text-blue-600"></i>
                            <p class="text-sm font-semibold text-blue-800"><?php echo e(__('attendance.total_hours_today')); ?></p>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$todayAttendance->check_out_time): ?>
                            <span class="px-2.5 py-1 bg-green-200 text-green-800 rounded-full text-[11px] font-bold animate-pulse">
                                <?php echo e(__('attendance.counting_live')); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance->check_out_time): ?>
                        <?php
                            $hours = floor($todayAttendance->total_hours);
                            $minutes = round(($todayAttendance->total_hours - $hours) * 60);
                        ?>
                        <p class="text-2xl xl:text-3xl font-bold text-blue-700 num-font">
                            <?php echo e($hours); ?>h <?php echo e($minutes); ?>m
                        </p>
                    <?php else: ?>
                        <p class="text-2xl xl:text-3xl font-bold text-blue-700 num-font <?php echo e(app()->getLocale() == 'ar' ? 'text-right' : 'text-left'); ?>" id="live-hours" dir="ltr" wire:ignore>
                            <span id="hours-display">0</span>h <span id="minutes-display">0</span>m <span id="seconds-display">0</span>s
                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <p class="text-xs text-blue-600 mt-1">
                        <i class="fa-solid fa-stopwatch"></i>
                        <?php echo e(__('attendance.counting_live')); ?>

                    </p>
                </div>

                <div class="min-w-0 p-4 bg-purple-50 rounded-2xl border border-purple-200">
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
                    <p class="text-2xl xl:text-3xl font-bold text-purple-700 num-font" id="logged-time-display" wire:ignore>
                        <?php echo e($loggedHours); ?>h <?php echo e($loggedMinutes); ?>m
                    </p>
                    <div class="flex flex-wrap items-center gap-2 mt-2 text-xs">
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

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$todayAttendance->check_out_time): ?>
                <button wire:click="checkOut" wire:loading.attr="disabled" class="w-full bg-red-500 text-white py-3.5 rounded-2xl font-bold text-base lg:text-lg hover:bg-red-600 transition shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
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
                <div class="flex flex-col gap-3 lg:flex-row">
                    <div class="flex-1 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-white text-green-600 flex items-center justify-center shadow-sm">
                            <i class="fa-solid fa-check-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-green-800"><?php echo e(__('attendance.checked_out')); ?></p>
                            <p class="text-sm text-green-700 num-font">
                                <?php echo e($todayAttendance->check_out_time ? $todayAttendance->check_out_time->format('h:i A') : '--:--'); ?>

                            </p>
                        </div>
                    </div>

                    <button wire:click="openCancelModal" wire:loading.attr="disabled" class="lg:min-w-[220px] bg-amber-500 text-black py-3 rounded-2xl font-bold hover:bg-amber-600 transition disabled:opacity-50 shadow-md">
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
    <?php else: ?>
        <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_240px] lg:items-center">
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-3xl bg-[#00838f]/10 text-[#00838f] flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-clock text-3xl"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-xl font-bold text-gray-800 mb-1"><?php echo e(__('attendance.not_checked_in_yet')); ?></h3>
                    <p class="text-gray-600">
                        <?php echo e(__('attendance.work_schedule')); ?>:
                        <span class="num-font font-semibold text-gray-700"><?php echo e(\App\Models\AttendanceSetting::getValue('work_start_time', '09:00')); ?> - <?php echo e(\App\Models\AttendanceSetting::getValue('work_end_time', '17:00')); ?></span>
                    </p>
                    <div class="flex flex-wrap gap-2 mt-3 text-sm">
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-teal-50 text-teal-700 font-medium">
                            <i class="fa-solid fa-flag-checkered"></i>
                            <?php echo e(__('attendance.start_time')); ?>: <?php echo e(\App\Models\AttendanceSetting::getValue('work_start_time', '09:00')); ?>

                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-slate-100 text-slate-700 font-medium">
                            <i class="fa-solid fa-hourglass-end"></i>
                            <?php echo e(__('attendance.end_time')); ?>: <?php echo e(\App\Models\AttendanceSetting::getValue('work_end_time', '17:00')); ?>

                        </span>
                    </div>
                </div>
            </div>

            <button wire:click="checkIn" wire:loading.attr="disabled" class="w-full px-6 py-4 bg-[#00838f] text-white rounded-2xl font-bold text-lg hover:bg-[#006064] transition shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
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

                
                <div class="p-6">
                    <div class="bg-amber-50 border-2 border-amber-200 rounded-xl p-4 mb-6">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-info-circle text-2xl text-amber-600 mt-1"></i>
                            <div class="flex-1">
                                <p class="text-amber-800 font-semibold mb-2"><?php echo e(__('attendance.cancel_checkout_info_title')); ?></p>
                                <ul class="text-sm text-amber-700 space-y-1">
                                    <li><i class="fa-solid fa-circle text-[6px] me-2"></i><?php echo e(__('attendance.cancel_checkout_info_1')); ?></li>
                                    <li><i class="fa-solid fa-circle text-[6px] me-2"></i><?php echo e(__('attendance.cancel_checkout_info_2')); ?></li>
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
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <script>
        (function() {
            let liveHoursInterval = null;
            let loggedTimeSyncInterval = null;
            
            function initializeLiveCounter() {
                // Clear any existing interval
                if (liveHoursInterval) {
                    clearInterval(liveHoursInterval);
                    liveHoursInterval = null;
                }

                if (loggedTimeSyncInterval) {
                    clearInterval(loggedTimeSyncInterval);
                    loggedTimeSyncInterval = null;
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
                loggedTimeSyncInterval = setInterval(function() {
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
                        attendanceDebug('Could not update logged time');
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
        const ATTENDANCE_DEBUG = window.ATTENDANCE_DEBUG === true;

        function attendanceDebug(...args) {
            if (ATTENDANCE_DEBUG) {
                console.debug(...args);
            }
        }

        // Request location - tries cached first, then high accuracy
        function requestLocation(highAccuracy = false) {
            if (!navigator.geolocation) {
                attendanceDebug('Geolocation API not supported');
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
                        attendanceDebug('GPS location obtained (accuracy: ' + Math.round(position.coords.accuracy) + 'm):', userLocation);
                        resolve(userLocation);
                    },
                    function(error) {
                        attendanceDebug('GPS attempt failed:', error.message, '(code: ' + error.code + ')');

                        // Retry with different settings
                        if (gpsRetryCount < GPS_MAX_RETRIES) {
                            gpsRetryCount++;
                            attendanceDebug('Retrying GPS... (attempt ' + (gpsRetryCount + 1) + ')');
                            // Toggle accuracy mode on retry
                            requestLocation(!highAccuracy).then(resolve);
                            return;
                        }

                        attendanceDebug('GPS not available after retries');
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
                    attendanceDebug('Intercepting checkIn call');
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Get fresh GPS if not available
                    if (!userLocation) {
                        attendanceDebug('Requesting GPS for check-in...');
                        await requestLocation(true);
                    }
                    
                    if (userLocation) {
                        attendanceDebug('Calling checkIn with GPS:', userLocation);
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('checkIn', userLocation);
                    } else {
                        attendanceDebug('No GPS data available for checkIn');
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('checkIn', null);
                    }
                } else if (action === 'checkOut') {
                    attendanceDebug('Intercepting checkOut call');
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Get fresh GPS if not available
                    if (!userLocation) {
                        attendanceDebug('Requesting GPS for check-out...');
                        await requestLocation(true);
                    }
                    
                    if (userLocation) {
                        attendanceDebug('Calling checkOut with GPS:', userLocation);
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('checkOut', userLocation);
                    } else {
                        attendanceDebug('No GPS data available for checkOut');
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('checkOut', null);
                    }
                }
            }, true); // Use capture phase
        });
    </script>
</div>



<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/livewire/attendance-manager.blade.php ENDPATH**/ ?>