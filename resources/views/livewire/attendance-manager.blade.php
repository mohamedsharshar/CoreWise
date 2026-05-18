<div>
    @if (session()->has('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-xl flex items-center gap-3">
            <i class="fa-solid fa-check-circle text-xl"></i>
            <span class="font-semibold text-sm">{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-5 py-3.5 rounded-xl flex items-center gap-3">
            <i class="fa-solid fa-exclamation-circle text-xl"></i>
            <span class="font-semibold text-sm">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Hero Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="xl:grid xl:grid-cols-[1.4fr_1fr_1fr] divide-y xl:divide-y-0 xl:divide-x rtl:divide-x-reverse divide-slate-100">

            {{-- Column 1: Greeting + Action --}}
            <div class="p-5 md:p-6 flex flex-col justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">
                        {{ __('attendance.greeting') }}, {{ auth()->user()->name }} <span class="inline-block">👋</span>
                    </h2>
                    <p class="text-sm text-slate-500 mt-0.5">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>

                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-600 mb-1">
                        <i class="fa-regular fa-clock text-slate-400"></i>
                        <span>{{ __('attendance.work_schedule') }}: <strong class="text-slate-800">{{ $workStartTime }} — {{ $workEndTime }}</strong></span>
                    </div>
                    @if($todayAttendance)
                        @php
                            $statusKey = $todayAttendance->status;
                            $statusLabel = __("attendance.{$statusKey}");
                        @endphp
                        <p class="text-sm {{ $todayAttendance->is_late ? 'text-amber-600' : ($todayAttendance->status === 'present' || $todayAttendance->status === 'full_day' ? 'text-emerald-600' : 'text-slate-500') }}">
                            <i class="fa-solid fa-circle text-[6px] align-middle me-1"></i>
                            {{ $statusLabel }}
                            @if($todayAttendance->is_late && $todayAttendance->late_minutes > 0)
                                ({{ \App\Models\Attendance::formatMinutesAsShortDuration($todayAttendance->late_minutes) }})
                            @endif
                        </p>
                    @else
                        <p class="text-sm text-slate-500">
                            <i class="fa-solid fa-circle text-[6px] text-slate-300 align-middle me-1"></i>
                            {{ __('attendance.not_checked_in_yet') }}
                        </p>
                    @endif
                </div>

                @if($todayAttendance && $todayAttendance->check_in_time && !$todayAttendance->check_out_time)
                    {{-- Checked in → Show check-out button --}}
                    <div>
                        <div class="flex items-center gap-2 text-xs text-emerald-600 bg-emerald-50 rounded-lg px-3 py-2 mb-3">
                            <i class="fa-solid fa-check-circle"></i>
                            <span>✓ {{ __('attendance.checked_in_at') }} {{ $todayAttendance->check_in_time->format('h:i A') }}</span>
                        </div>
                        <button type="button" onclick="window.handleAttendanceAction(this, 'checkOut')" wire:loading.attr="disabled"
                            class="w-full py-3.5 bg-red-500 hover:bg-red-600 text-white text-sm font-bold rounded-xl transition shadow-sm hover:shadow-md disabled:opacity-50">
                            <span wire:loading.remove wire:target="checkOut">
                                <i class="fa-solid fa-right-from-bracket me-1.5"></i>
                                {{ __('attendance.check_out') }}
                            </span>
                            <span wire:loading wire:target="checkOut">
                                <i class="fa-solid fa-spinner fa-spin me-1.5"></i>
                                {{ __('attendance.processing') }}...
                            </span>
                        </button>
                        <button type="button" onclick="window.openAttendanceCancelModal()" class="w-full mt-2 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700 bg-slate-50 hover:bg-slate-100 rounded-xl transition">
                            <i class="fa-solid fa-rotate-left me-1"></i>
                            {{ __('attendance.cancel_checkout') }}
                        </button>
                    </div>
                @elseif($todayAttendance && $todayAttendance->check_out_time)
                    {{-- Already checked out --}}
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white text-emerald-600 flex items-center justify-center shadow-sm">
                                <i class="fa-solid fa-check-double"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-emerald-800">{{ __('attendance.day_completed') }}</p>
                                <p class="text-xs text-emerald-600">
                                    {{ __('attendance.check_out') }}: {{ $todayAttendance->check_out_time->format('h:i A') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Not checked in → Show check-in button --}}
                    <button type="button" onclick="window.handleAttendanceAction(this, 'checkIn')" wire:loading.attr="disabled"
                        class="w-full py-4 bg-teal-600 hover:bg-teal-700 text-white text-base font-bold rounded-xl transition shadow-md hover:shadow-lg disabled:opacity-50">
                        <span wire:loading.remove wire:target="checkIn">
                            <i class="fa-solid fa-right-to-bracket me-1.5"></i>
                            {{ __('attendance.check_in') }}
                        </span>
                        <span wire:loading wire:target="checkIn">
                            <i class="fa-solid fa-spinner fa-spin me-1.5"></i>
                            {{ __('attendance.processing') }}...
                        </span>
                    </button>
                @endif

                @if($todayAttendance && $todayAttendance->check_in_time)
                    <div class="flex flex-wrap gap-1.5 mt-1">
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

            {{-- Column 2: Clock --}}
            <div class="p-5 md:p-6 flex flex-col items-center justify-center text-center gap-3">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ __('attendance.current_time') }}</p>
                <div class="clock-display text-teal-600 num-font" id="current-time">--:--:--</div>
                <div class="flex items-center gap-3 w-full justify-center">
                    <div class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-center min-w-[90px]">
                        <p class="text-[10px] text-slate-500 font-semibold">{{ __('attendance.start') }}</p>
                        <p class="text-base font-bold text-slate-800 num-font">{{ $workStartTime }}</p>
                    </div>
                    <div class="text-slate-300 text-lg">→</div>
                    <div class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-center min-w-[90px]">
                        <p class="text-[10px] text-slate-500 font-semibold">{{ __('attendance.end') }}</p>
                        <p class="text-base font-bold text-slate-800 num-font">{{ $workEndTime }}</p>
                    </div>
                </div>
            </div>

            {{-- Column 3: Today's Summary --}}
            <div class="p-5 md:p-6">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">{{ __('attendance.today_summary') }}</p>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600"><i class="fa-regular fa-clock text-slate-400 w-4 me-1.5"></i>{{ __('attendance.check_in_time') }}</span>
                        <span class="text-sm font-bold text-slate-800 num-font">
                            {{ $todayAttendance && $todayAttendance->check_in_time ? $todayAttendance->check_in_time->format('h:i A') : '--:--' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600"><i class="fa-regular fa-clock text-slate-400 w-4 me-1.5"></i>{{ __('attendance.check_out_time') }}</span>
                        <span class="text-sm font-bold text-slate-800 num-font">
                            {{ $todayAttendance && $todayAttendance->check_out_time ? $todayAttendance->check_out_time->format('h:i A') : '--:--' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600"><i class="fa-regular fa-hourglass text-slate-400 w-4 me-1.5"></i>{{ __('attendance.hours_worked_today') }}</span>
                        @if($todayAttendance && $todayAttendance->check_out_time)
                            @php $h = floor($todayAttendance->total_hours); $m = round(($todayAttendance->total_hours - $h) * 60); @endphp
                            <span class="text-sm font-bold text-slate-800 num-font">{{ $h }}h {{ $m }}m</span>
                        @else
                            <span class="text-sm font-bold text-teal-600 num-font" id="live-hours-side" dir="ltr">
                                <span id="hours-display">0</span>h <span id="minutes-display">0</span>m
                            </span>
                        @endif
                    </div>
                    <hr class="border-slate-100">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600"><i class="fa-regular fa-face-smile text-slate-400 w-4 me-1.5"></i>{{ __('attendance.status') }}</span>
                        @if($todayAttendance)
                            <span class="status-badge px-2.5 py-0.5 text-xs font-bold rounded-full status-{{ $todayAttendance->status }}">
                                {{ __("attendance.{$todayAttendance->status}") }}
                            </span>
                        @else
                            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-2.5 py-0.5 rounded-full">{{ __('attendance.not_yet') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('livewire:init', function() {
        const timeEl = document.getElementById('current-time');
        function updateClock() {
            const now = new Date();
            let h = now.getHours();
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            const ampm = h >= 12 ? 'م' : 'ص';
            h = h % 12 || 12;
            if (timeEl) timeEl.textContent = `${String(h).padStart(2, '0')}:${m}:${s} ${ampm}`;
        }
        updateClock();
        setInterval(updateClock, 1000);
    });
    </script>
</div>
