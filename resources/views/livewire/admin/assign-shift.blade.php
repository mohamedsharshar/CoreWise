<div class="d-card mt-4">
    <div class="card-header">
        <h3><i class="fa-solid fa-business-time text-[#0b7d88]"></i> {{ __('shifts.assign_title') }}</h3>
    </div>
    
    <div class="card-body">
        @if (session()->has('success'))
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium mb-4">
                <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('success') }}
            </div>
        @endif
        @if (session()->has('warning'))
            <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-700 rounded-xl px-4 py-3 text-sm font-medium mb-4">
                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i> {{ session('warning') }}
            </div>
        @endif

        <div class="mb-5 p-4 bg-gray-50 rounded-xl border border-gray-100">
            <p class="text-sm text-gray-700 flex items-center gap-2">
                <strong>{{ __('shifts.current_shift') }}</strong>
                @if($employee && $currentShift)
                    <span class="d-badge bg-blue-100 text-blue-800">
                        {{ app()->getLocale() == 'en' && $currentShift->name_en ? $currentShift->name_en : $currentShift->name }}
                    </span>
                    <span class="text-xs text-gray-500">
                        (<i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($currentShift->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($currentShift->end_time)->format('h:i A') }})
                    </span>
                @elseif($employee)
                    <span class="text-gray-500">{{ __('shifts.no_current_shift') }}</span>
                @else
                    <span class="text-gray-500">اختر موظفاً أولاً لعرض الشيفت الحالي</span>
                @endif
            </p>
        </div>

        <form wire:submit.prevent="assign" class="space-y-4">
            @if(count($employees) > 0)
            <div>
                <label class="d-label">اختر الموظف <span class="text-red-500">*</span></label>
                <select wire:model.live="employeeId" class="d-select">
                    <option value="">-- اختر الموظف --</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                    @endforeach
                </select>
                @error('employeeId') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            @endif
            <div>
                <label class="d-label">{{ __('shifts.choose_shift') }} <span class="text-red-500">*</span></label>
                <select wire:model="selectedShiftId" class="d-select">
                    <option value="">{{ __('shifts.select_shift') }}</option>
                    @foreach($shifts as $shift)
                        <option value="{{ $shift->id }}">
                            {{ app()->getLocale() == 'en' && $shift->name_en ? $shift->name_en : $shift->name }} ({{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }})
                        </option>
                    @endforeach
                </select>
                @error('selectedShiftId') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="d-label">{{ __('shifts.start_date') }} <span class="text-red-500">*</span></label>
                <input type="date" wire:model="startDate" class="d-input">
                <span class="text-xs text-gray-400 mt-1 block">{{ __('shifts.start_date_hint') }}</span>
                @error('startDate') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="pt-2">
                <button type="submit" class="d-btn d-btn-primary w-full justify-center">
                    <i class="fa-solid fa-check"></i> {{ __('shifts.assign_btn') }}
                </button>
            </div>
        </form>
    </div>
</div>
