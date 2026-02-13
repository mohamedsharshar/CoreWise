<div wire:poll.5s="loadAttendance">
    {{-- Flash Messages --}}
    @if (session()->has('success'))
        <div class="mb-4 bg-green-50 border-2 border-green-200 text-green-800 px-6 py-4 rounded-xl flex items-center gap-3 animate-fade-in">
            <i class="fa-solid fa-check-circle text-2xl"></i>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 bg-red-50 border-2 border-red-200 text-red-800 px-6 py-4 rounded-xl flex items-center gap-3 animate-fade-in">
            <i class="fa-solid fa-exclamation-circle text-2xl"></i>
            <span class="font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    @if($todayAttendance)
        {{-- Already Checked In --}}
        <div class="space-y-6">
            {{-- Status Badge --}}
            <div class="flex items-center justify-between">
                <span class="status-badge status-{{ $todayAttendance->status }}">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ __('attendance.' . $todayAttendance->status) }}
                </span>

                @if($todayAttendance->status === 'late')
                    <span class="text-amber-600 font-semibold">
                        <i class="fa-solid fa-clock"></i>
                        {{ __('attendance.you_are_late') }}
                    </span>
                @endif
            </div>

            {{-- Time Info --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-4 bg-green-50 rounded-xl">
                    <p class="text-sm text-gray-600 mb-1">{{ __('attendance.check_in_time') }}</p>
                    <p class="text-2xl font-bold text-green-700">
                        {{ $todayAttendance->check_in_time ? $todayAttendance->check_in_time->format('h:i A') : '--:--' }}
                    </p>
                </div>

                <div class="p-4 bg-red-50 rounded-xl">
                    <p class="text-sm text-gray-600 mb-1">{{ __('attendance.check_out_time') }}</p>
                    <p class="text-2xl font-bold text-red-700">
                        {{ $todayAttendance->check_out_time ? $todayAttendance->check_out_time->format('h:i A') : '--:--' }}
                    </p>
                </div>

                <div class="p-4 bg-purple-50 rounded-xl">
                    <p class="text-sm text-gray-600 mb-1 flex items-center gap-2">
                        {{ __('attendance.logged_time') }}
                        <span class="group relative">
                            <i class="fa-solid fa-circle-info text-purple-500 cursor-help"></i>
                            <span class="invisible group-hover:visible absolute {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}-0 top-6 bg-gray-800 text-white text-xs rounded-lg px-3 py-2 whitespace-nowrap z-10">
                                {{ __('attendance.logged_time_tooltip') }}
                            </span>
                        </span>
                    </p>
                    <p class="text-2xl font-bold text-purple-700" id="logged-time-display">
                        @php
                            $loggedHours = floor($todayLoggedTime / 3600);
                            $loggedMinutes = floor(($todayLoggedTime % 3600) / 60);
                        @endphp
                        {{ $loggedHours }}h {{ $loggedMinutes }}m
                    </p>
                </div>
            </div>

            {{-- Total Hours --}}
            @if($todayAttendance->check_out_time)
                <div class="p-4 bg-blue-50 rounded-xl">
                    <p class="text-sm text-gray-600 mb-1">{{ __('attendance.total_hours_today') }}</p>
                    <p class="text-3xl font-bold text-blue-700">
                        @php
                            $hours = floor($todayAttendance->total_hours);
                            $minutes = round(($todayAttendance->total_hours - $hours) * 60);
                        @endphp
                        {{ $hours }}h {{ $minutes }}m
                    </p>
                </div>
            @else
                <div class="p-4 bg-blue-50 rounded-xl">
                    <p class="text-sm text-gray-600 mb-1">{{ __('attendance.total_hours_today') }}</p>
                    <p class="text-3xl font-bold text-blue-700 num-font" id="live-hours" dir="ltr" style="text-align: right;">
                        <span id="seconds-display">0</span>s <span id="minutes-display">0</span>m <span id="hours-display">0</span>h
                    </p>
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fa-solid fa-circle text-green-500 animate-pulse"></i>
                        {{ __('attendance.counting_live') }}
                    </p>
                </div>
            @endif

            {{-- Action Button --}}
            @if(!$todayAttendance->check_out_time)
                <button wire:click="checkOut" wire:loading.attr="disabled" class="w-full bg-red-500 text-white py-4 rounded-xl font-bold text-lg hover:bg-red-600 transition shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="checkOut">
                        <i class="fa-solid fa-right-from-bracket {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('attendance.check_out') }}
                    </span>
                    <span wire:loading wire:target="checkOut">
                        <i class="fa-solid fa-spinner fa-spin {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('attendance.processing') }}...
                    </span>
                </button>
            @else
                <div class="space-y-3">
                    <div class="text-center py-4 bg-gray-50 rounded-xl">
                        <i class="fa-solid fa-check-circle text-4xl text-green-500 mb-2"></i>
                        <p class="text-gray-600 font-semibold">{{ __('attendance.checked_out') }}</p>
                    </div>

                    @if($canCancelCheckout)
                        <div id="cancel-checkout-container" class="bg-amber-100 border-2 border-amber-400 rounded-xl p-4 shadow-md"
                             data-checkout-time="{{ $todayAttendance->check_out_time }}">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-clock text-amber-700"></i>
                                    <span class="text-sm text-amber-900 font-bold">
                                        <span id="countdown-timer">{{ $minutesRemaining }}</span> {{ __('attendance.minutes_remaining') }}
                                    </span>
                                </div>
                            </div>
                            <button wire:click="openCancelModal" wire:loading.attr="disabled" class="w-full bg-amber-600 text-white py-3 rounded-lg font-bold hover:bg-amber-700 transition disabled:opacity-50 shadow-sm">
                                <span wire:loading.remove wire:target="openCancelModal">
                                    <i class="fa-solid fa-rotate-left {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                    {{ __('attendance.cancel_checkout') }}
                                </span>
                                <span wire:loading wire:target="openCancelModal">
                                    <i class="fa-solid fa-spinner fa-spin"></i>
                                </span>
                            </button>
                        </div>

                        <script>
                            // Real-time countdown for cancel checkout
                            (function() {
                                const container = document.getElementById('cancel-checkout-container');
                                if (!container) return;

                                const checkoutTime = new Date(container.dataset.checkoutTime);
                                const countdownElement = document.getElementById('countdown-timer');

                                function updateCountdown() {
                                    const now = new Date();
                                    const diffInMs = now.getTime() - checkoutTime.getTime();
                                    const totalSecondsPassed = Math.floor(diffInMs / 1000);

                                    // Calculate remaining time (30 minutes = 1800 seconds)
                                    const totalSecondsRemaining = 1800 - totalSecondsPassed;

                                    if (totalSecondsRemaining <= 0) {
                                        // Time's up - hide the cancel button
                                        container.style.display = 'none';
                                        clearInterval(countdownInterval);

                                        // Refresh the component to update state
                                        @this.call('loadAttendance');
                                        return;
                                    }

                                    // Calculate minutes and seconds remaining
                                    const minutesRemaining = Math.floor(totalSecondsRemaining / 60);
                                    const secondsRemaining = totalSecondsRemaining % 60;

                                    // Display format: "29:45" (minutes:seconds)
                                    countdownElement.textContent = minutesRemaining + ':' +
                                        (secondsRemaining < 10 ? '0' : '') + secondsRemaining;
                                }

                                // Update immediately
                                updateCountdown();

                                // Update every second
                                const countdownInterval = setInterval(updateCountdown, 1000);
                            })();
                        </script>
                    @endif
                </div>
            @endif
        </div>
    @else
        {{-- Not Checked In Yet --}}
        <div class="text-center py-12">
            <div class="w-24 h-24 bg-[#00838f] bg-opacity-10 rounded-full flex items-center justify-center mx-auto mb-6 pulse-animation">
                <i class="fa-solid fa-clock text-5xl text-[#00838f]"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('attendance.not_checked_in_yet') }}</h3>
            <p class="text-gray-600 mb-6">{{ __('attendance.work_schedule') }}: {{ \App\Models\AttendanceSetting::getValue('work_start_time', '09:00') }} - {{ \App\Models\AttendanceSetting::getValue('work_end_time', '17:00') }}</p>

            <button wire:click="checkIn" wire:loading.attr="disabled" class="px-8 py-4 bg-[#00838f] text-white rounded-xl font-bold text-lg hover:bg-[#006064] transition shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                <span wire:loading.remove wire:target="checkIn">
                    <i class="fa-solid fa-right-to-bracket {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('attendance.check_in') }}
                </span>
                <span wire:loading wire:target="checkIn">
                    <i class="fa-solid fa-spinner fa-spin {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('attendance.processing') }}...
                </span>
            </button>
        </div>
    @endif

    {{-- Cancel Checkout Modal --}}
    @if($showCancelModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4"
             wire:click.self="closeCancelModal"
             id="cancel-modal-overlay">
            <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full transform transition-all" @click.stop>
                {{-- Modal Header --}}
                <div class="bg-gradient-to-r from-amber-500 to-orange-500 text-white p-6 rounded-t-3xl">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-exclamation-triangle text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold">{{ __('attendance.cancel_checkout') }}</h3>
                                <p class="text-sm text-white text-opacity-80">{{ __('attendance.cancel_checkout_confirm') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Body --}}
                <div class="p-6">
                    <div class="bg-amber-50 border-2 border-amber-200 rounded-xl p-4 mb-6"
                         data-checkout-time="{{ $todayAttendance->check_out_time }}">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-info-circle text-2xl text-amber-600 mt-1"></i>
                            <div class="flex-1">
                                <p class="text-amber-800 font-semibold mb-2">{{ __('attendance.cancel_checkout_info_title') }}</p>
                                <ul class="text-sm text-amber-700 space-y-1">
                                    <li>• {{ __('attendance.cancel_checkout_info_1') }}</li>
                                    <li>• {{ __('attendance.cancel_checkout_info_2') }}</li>
                                    <li>• <strong><span id="modal-countdown-timer">{{ $minutesRemaining }}</span> {{ __('attendance.minutes_remaining') }}</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex gap-3">
                        <button wire:click="closeCancelModal" class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition">
                            <i class="fa-solid fa-times {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('attendance.cancel') }}
                        </button>
                        <button wire:click="confirmCancelCheckout" wire:loading.attr="disabled" class="flex-1 px-6 py-3 bg-amber-500 text-white rounded-xl font-semibold hover:bg-amber-600 transition shadow-lg hover:shadow-xl disabled:opacity-50">
                            <span wire:loading.remove wire:target="confirmCancelCheckout">
                                <i class="fa-solid fa-check {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                {{ __('attendance.confirm') }}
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
            // Real-time countdown in modal
            (function() {
                const modalOverlay = document.getElementById('cancel-modal-overlay');
                if (!modalOverlay) return;

                const infoBox = modalOverlay.querySelector('[data-checkout-time]');
                if (!infoBox) return;

                const checkoutTime = new Date(infoBox.dataset.checkoutTime);
                const modalCountdownElement = document.getElementById('modal-countdown-timer');

                function updateModalCountdown() {
                    const now = new Date();
                    const diffInMs = now.getTime() - checkoutTime.getTime();
                    const totalSecondsPassed = Math.floor(diffInMs / 1000);

                    // Calculate remaining time (30 minutes = 1800 seconds)
                    const totalSecondsRemaining = 1800 - totalSecondsPassed;

                    if (totalSecondsRemaining <= 0) {
                        // Time's up - close modal
                        @this.call('closeCancelModal');
                        clearInterval(modalCountdownInterval);
                        return;
                    }

                    // Calculate minutes and seconds remaining
                    const minutesRemaining = Math.floor(totalSecondsRemaining / 60);
                    const secondsRemaining = totalSecondsRemaining % 60;

                    // Display format: "29:45" (minutes:seconds)
                    modalCountdownElement.textContent = minutesRemaining + ':' +
                        (secondsRemaining < 10 ? '0' : '') + secondsRemaining;
                }

                // Update immediately
                updateModalCountdown();

                // Update every second
                const modalCountdownInterval = setInterval(updateModalCountdown, 1000);

                // Clean up when modal is closed
                modalOverlay.addEventListener('click', function(e) {
                    if (e.target === modalOverlay) {
                        clearInterval(modalCountdownInterval);
                    }
                });
            })();
        </script>
    @endif

    {{-- Live Hours Counter Script --}}
    @if($todayAttendance && !$todayAttendance->check_out_time)
        <script>
            const checkInTime = @json($todayAttendance->check_in_time);
            const initialLoggedTime = {{ $todayLoggedTime }};

            function updateLiveHours() {
                if (!checkInTime) return;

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

            function updateLoggedTime() {
                // Refresh logged time from server every 5 seconds
                @this.call('loadAttendance').then(() => {
                    const loggedTimeDisplay = document.getElementById('logged-time-display');
                    if (loggedTimeDisplay) {
                        const loggedSeconds = {{ $todayLoggedTime }};
                        const loggedHours = Math.floor(loggedSeconds / 3600);
                        const loggedMinutes = Math.floor((loggedSeconds % 3600) / 60);
                        loggedTimeDisplay.textContent = loggedHours + 'h ' + loggedMinutes + 'm';
                    }
                });
            }

            updateLiveHours();
            setInterval(updateLiveHours, 1000);
            
            // Update logged time every 5 seconds
            setInterval(updateLoggedTime, 5000);

            // Refresh logged time every minute to catch task timer updates
            setInterval(function() {
                @this.call('loadAttendance');
            }, 60000); // 60 seconds
        </script>
    @endif
</div>
