<script>
// Alpine components for attendance
function clockWidget(startTime, endTime) {
    return {
        hours: '--',
        minutes: '--',
        ampm: '',
        progress: 0,
        remainingText: '',
        init() {
            this.updateClock();
            setInterval(() => this.updateClock(), 1000);
        },
        updateClock() {
            const now = new Date();
            const h = now.getHours();
            const m = String(now.getMinutes()).padStart(2, '0');
            const ampm = h >= 12 ? 'م' : 'ص';
            const h12 = String(h % 12 || 12).padStart(2, '0');
            this.hours = h12;
            this.minutes = m;
            this.ampm = ampm;
            const [startH, startM] = (startTime || '09:00').split(':').map(Number);
            const [endH, endM] = (endTime || '17:00').split(':').map(Number);
            const startMin = startH * 60 + startM;
            const endMin = endH * 60 + endM;
            const nowMin = h * 60 + now.getMinutes();
            this.progress = Math.min(100, Math.max(0, ((nowMin - startMin) / (endMin - startMin)) * 100));
            const remaining = Math.max(0, endMin - nowMin);
            const rh = Math.floor(remaining / 60);
            const rm = remaining % 60;
            const spent = Math.max(0, nowMin - startMin);
            const sh = Math.floor(spent / 60);
            const sm = spent % 60;
            this.remainingText = `مضت ${sh} ساعات — تبقى ${rh} ساعات`;
        }
    };
}

function liveCounter(startSeconds) {
    return {
        display: '0h 0m',
        init() {
            if (!startSeconds || startSeconds <= 0) { this.display = '0h 0m'; return; }
            const update = () => {
                const now = new Date();
                const checkIn = new Date(now.getTime() - startSeconds * 1000);
                const elapsed = Math.floor((now - checkIn) / 1000);
                const h = Math.floor(elapsed / 3600);
                const m = Math.floor((elapsed % 3600) / 60);
                this.display = `${h}h ${m}m`;
            };
            update();
            setInterval(update, 1000);
        }
    };
}
</script>

<script>
    (function() {
        function initLiveTimers() {
            document.querySelectorAll('.live-timer').forEach(function(el) {
                if (el._timerInterval) return;
                var startSeconds = parseInt(el.dataset.seconds, 10);
                if (isNaN(startSeconds) || startSeconds <= 0) return;
                function update() {
                    var now = new Date();
                    var checkIn = new Date(now.getTime() - startSeconds * 1000);
                    var elapsed = Math.floor((now - checkIn) / 1000);
                    var h = Math.floor(elapsed / 3600);
                    var m = Math.floor((elapsed % 3600) / 60);
                    el.textContent = h + 'h ' + m + 'm';
                }
                update();
                el._timerInterval = setInterval(update, 1000);
            });
        }
        initLiveTimers();
        setInterval(initLiveTimers, 3000);
    })();
</script>

<div wire:poll.30s="loadAttendance">
    @if (session()->has('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-xl flex items-center gap-3 animate-fade-in-up">
            <i class="fa-solid fa-check-circle text-xl"></i>
            <span class="font-semibold text-sm">{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-5 py-3.5 rounded-xl flex items-center gap-3 animate-fade-in-up">
            <i class="fa-solid fa-exclamation-circle text-xl"></i>
            <span class="font-semibold text-sm">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Hero Card - 3 Column Grid --}}
    <div class="att-hero-grid">

        {{-- Column 1 (Right in RTL): Greeting + Action --}}
        <div class="att-card att-card--hero flex flex-col gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-800 mb-1">
                    {{ __('attendance.greeting') }}، {{ auth()->user()->name }}
                </h2>
                <p class="text-sm text-slate-500">{{ __('attendance.work_schedule') }}</p>
            </div>

            {{-- Work Schedule Badge --}}
            <div class="flex items-center gap-2 justify-end">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-teal-200 bg-teal-50 text-sm font-bold text-teal-700">
                    <i class="fa-regular fa-clock text-teal-500"></i>
                    {{ $workStartTime }} — {{ $workEndTime }}
                </span>
            </div>

            {{-- Status Indicator --}}
            @if($todayAttendance && $todayAttendance->check_in_time && !$todayAttendance->check_out_time)
                <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3">
                    <i class="fa-solid fa-circle-check text-emerald-500"></i>
                    <span class="text-sm font-semibold text-emerald-700">✓ {{ __('attendance.checked_in_at') }} {{ $todayAttendance->check_in_time->format('h:i A') }}</span>
                </div>
            @elseif($todayAttendance && $todayAttendance->check_out_time)
                <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3">
                    <i class="fa-solid fa-check-double text-emerald-500"></i>
                    <span class="text-sm font-semibold text-emerald-700">{{ __('attendance.day_completed') }}</span>
                </div>
            @else
                <div class="flex items-center gap-2 bg-yellow-50 border border-yellow-200 rounded-xl px-4 py-3">
                    <i class="fa-solid fa-circle-exclamation text-yellow-500"></i>
                    <span class="text-sm font-semibold text-yellow-700">{{ __('attendance.not_checked_in_yet') }}</span>
                </div>
            @endif

            {{-- Action Buttons --}}
            @if($todayAttendance && $todayAttendance->check_in_time && !$todayAttendance->check_out_time)
                <button type="button" onclick="window.handleAttendanceAction(this, 'checkOut')"
                    class="w-full py-3.5 bg-red-500 hover:bg-red-600 text-white text-sm font-bold rounded-xl transition-all shadow-sm hover:shadow-md disabled:opacity-50">
                    <i class="fa-solid fa-right-from-bracket me-1.5"></i>
                    {{ __('attendance.check_out') }}
                </button>
            @elseif($todayAttendance && $todayAttendance->check_out_time)
                <div class="space-y-2">
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-white text-emerald-600 flex items-center justify-center shadow-sm">
                                <i class="fa-solid fa-check-double text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-emerald-800">{{ __('attendance.day_completed') }}</p>
                                <p class="text-xs text-emerald-600">{{ __('attendance.check_out') }}: {{ $todayAttendance->check_out_time->format('h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="window.openAttendanceCancelModal()"
                        class="w-full py-2 text-xs font-semibold text-slate-500 hover:text-slate-700 bg-slate-50 hover:bg-slate-100 rounded-xl transition">
                        <i class="fa-solid fa-rotate-left me-1"></i>
                        {{ __('attendance.cancel_checkout') }}
                    </button>
                </div>
            @else
                <button type="button" onclick="window.handleAttendanceAction(this, 'checkIn')"
                    class="att-btn-checkin w-full py-3.5 text-white text-sm font-bold rounded-xl transition-all shadow-md hover:shadow-lg disabled:opacity-50">
                    <i class="fa-solid fa-right-to-bracket me-1.5"></i>
                    {{ __('attendance.check_in') }}
                </button>
            @endif

            {{-- Early Departure Request --}}
            <button type="button" onclick="openLeaveRequestModal()"
                class="w-full py-3 text-sm font-semibold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all">
                {{ __('attendance.request_early_departure') }}
            </button>

            {{-- Status Tags --}}
            @if($todayAttendance && $todayAttendance->check_in_time)
                <div class="flex flex-wrap gap-1.5">
                    @if($todayAttendance->is_late)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold">
                            <i class="fa-solid fa-clock"></i> {{ __('attendance.late') }} {{ \App\Models\Attendance::formatMinutesAsShortDuration($todayAttendance->late_minutes) }}
                        </span>
                    @endif
                    @if($todayAttendance->is_early_leave)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-yellow-50 text-yellow-700 text-[11px] font-semibold">
                            <i class="fa-solid fa-door-open"></i> {{ __('attendance.early') }} {{ \App\Models\Attendance::formatMinutesAsShortDuration($todayAttendance->early_leave_minutes) }}
                        </span>
                    @endif
                    @if($todayAttendance->has_overtime)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-teal-50 text-teal-700 text-[11px] font-semibold">
                            <i class="fa-solid fa-clock-rotate-left"></i> {{ number_format($todayAttendance->overtime_hours, 1) }}h {{ __('attendance.overtime') }}
                        </span>
                    @endif
                </div>
            @endif
        </div>

        {{-- Column 2 (Center): Live Clock --}}
        <div class="att-card att-card--clock flex flex-col items-center justify-center text-center gap-4" x-data="clockWidget('{{ $workStartTime }}', '{{ $workEndTime }}')">
            <p class="text-sm font-semibold text-slate-500">{{ __('attendance.current_time') }}</p>

            {{-- Large Clock Display --}}
            <div class="att-clock-display">
                <span class="att-clock-ampm" x-text="ampm">م</span>
                <span class="att-clock-time num-font" x-text="hours + ':' + minutes">--:--</span>
            </div>

            {{-- Progress Bar --}}
            <div class="w-full max-w-[280px]">
                <div class="flex justify-between text-xs text-slate-400 mb-1.5 num-font">
                    <span>{{ $workEndTime }}</span>
                    <span>{{ $workStartTime }}</span>
                </div>
                <div class="att-progress-track">
                    <div class="att-progress-fill" :style="'width: ' + progress + '%'"></div>
                </div>
                <p class="text-xs text-teal-600 mt-2 font-semibold" x-text="remainingText"></p>
            </div>

            {{-- Start/End Time Boxes --}}
            <div class="flex items-center gap-4 w-full justify-center">
                <div class="att-time-box">
                    <p class="text-lg font-bold text-slate-800 num-font">{{ $workEndTime }}</p>
                    <p class="text-[10px] text-slate-500 font-semibold">{{ __('attendance.end_time') }}</p>
                </div>
                <div class="att-time-box">
                    <p class="text-lg font-bold text-slate-800 num-font">{{ $workStartTime }}</p>
                    <p class="text-[10px] text-slate-500 font-semibold">{{ __('attendance.start_time') }}</p>
                </div>
            </div>
        </div>

        {{-- Column 3 (Left in RTL): Today's Summary --}}
        <div class="att-card att-card--summary">
            <p class="text-sm font-bold text-slate-700 mb-5">{{ __('attendance.today_summary') }}</p>
            <div class="space-y-4">
                {{-- Check-in Time --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-800 num-font">
                        {{ $todayAttendance && $todayAttendance->check_in_time ? $todayAttendance->check_in_time->format('h:i A') : '--:--' }}
                    </span>
                    <div class="flex items-center gap-2 text-sm text-slate-600">
                        <span>{{ __('attendance.check_in_time') }}</span>
                        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                    </div>
                </div>

                {{-- Check-out Time --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-800 num-font">
                        {{ $todayAttendance && $todayAttendance->check_out_time ? $todayAttendance->check_out_time->format('h:i A') : '--:--' }}
                    </span>
                    <div class="flex items-center gap-2 text-sm text-slate-600">
                        <span>{{ __('attendance.check_out_time') }}</span>
                        <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                    </div>
                </div>

                {{-- Hours Worked --}}
                <div class="flex items-center justify-between">
                    @if($todayAttendance && $todayAttendance->check_in_time && !$todayAttendance->check_out_time)
                        @php $elapsed = now()->diffInSeconds($todayAttendance->check_in_time); @endphp
                        <span class="text-sm font-bold text-teal-600 num-font live-timer" data-seconds="{{ $elapsed }}">{{ floor($elapsed / 3600) }}h {{ floor(($elapsed % 3600) / 60) }}m</span>
                    @elseif($todayLoggedTime > 0)
                        @php $h = floor($todayLoggedTime / 3600); $m = floor(($todayLoggedTime % 3600) / 60); @endphp
                        <span class="text-sm font-bold text-slate-800 num-font">{{ $h }}h {{ $m }}m</span>
                    @else
                        <span class="text-sm font-bold text-slate-400">0h 0m</span>
                    @endif
                    <div class="flex items-center gap-2 text-sm text-slate-600">
                        <span>{{ __('attendance.hours_worked_today') }}</span>
                        <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                    </div>
                </div>

                {{-- Status --}}
                <div class="flex items-center justify-between">
                    @if($todayAttendance)
                        <span class="att-status-badge att-status-{{ $todayAttendance->status }}">
                            {{ __("attendance.{$todayAttendance->status}") }}
                        </span>
                    @else
                        <span class="att-status-badge att-status-default">{{ __('attendance.not_yet') }}</span>
                    @endif
                    <div class="flex items-center gap-2 text-sm text-slate-600">
                        <span>{{ __('attendance.status') }}</span>
                        <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
