<div>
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

    <div class="d-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> {{ __('shifts.assign_title') ?? 'تعيين شيفت للموظف' }}</h3>
        </div>

        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="d-table">
                    <thead>
                        <tr>
                            <th>الموظف</th>
                            <th>المسمى الوظيفي</th>
                            <th>الشيفت الحالي</th>
                            <th>الحالة</th>
                            <th class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                            @php
                                $empCurrentShift = $emp->currentShift()->first();
                            @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#0b7d88]/10 flex items-center justify-center text-[#0b7d88] font-bold text-xs">
                                            {{ mb_substr($emp->name, 0, 1) }}
                                        </div>
                                        <strong>{{ $emp->name }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-sm text-gray-500">{{ $emp->job_title ?? 'غير محدد' }}</span>
                                </td>
                                <td>
                                    @if($empCurrentShift)
                                        <span class="d-badge bg-blue-100 text-blue-800">
                                            {{ app()->getLocale() == 'en' && $empCurrentShift->name_en ? $empCurrentShift->name_en : $empCurrentShift->name }}
                                        </span>
                                        <div class="text-xs text-gray-400 mt-1">
                                            <i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($empCurrentShift->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($empCurrentShift->end_time)->format('h:i A') }}
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-sm">لا يوجد شيفت محدد</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="d-badge bg-emerald-100 text-emerald-700">نشط</span>
                                </td>
                                <td class="text-center">
                                    <button wire:click="openAssignModal({{ $emp->id }})" class="d-btn d-btn-primary d-btn-sm" style="padding: 6px 12px; font-size: 0.75rem;">
                                        <i class="fa-solid fa-user-clock"></i> تعيين شيفت
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="d-empty text-center p-6 text-gray-500">
                                        <i class="fa-regular fa-folder-open text-3xl mb-2 text-gray-300"></i>
                                        <p>لا يوجد موظفين لعرضهم</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($employees->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Assign Modal -->
    <div class="modal-overlay {{ $isAssignModalOpen ? 'active' : '' }}">
        <div class="modal-content modal-content--md">
            <div class="modal-header">
                <h2>
                    <i class="fa-solid fa-user-clock text-[#0b7d88]"></i>
                    تعيين شيفت لـ {{ $employee ? $employee->name : '' }}
                </h2>
                <button wire:click="closeAssignModal" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form wire:submit.prevent="assign">
                <div class="modal-body p-5">
                    
                    <div class="mb-5 p-4 bg-gray-50 rounded-xl border border-gray-100">
                        <p class="text-sm text-gray-700 flex items-center gap-2">
                            <strong>{{ __('shifts.current_shift') }}</strong>
                            @if($currentShift)
                                <span class="d-badge bg-blue-100 text-blue-800">
                                    {{ app()->getLocale() == 'en' && $currentShift->name_en ? $currentShift->name_en : $currentShift->name }}
                                </span>
                            @else
                                <span class="text-gray-500">{{ __('shifts.no_current_shift') }}</span>
                            @endif
                        </p>
                    </div>

                    <div class="space-y-4">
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
                    </div>

                </div>
                
                <div class="modal-footer bg-gray-50 border-t border-gray-100 rounded-b-xl px-5 py-4 flex gap-3 justify-end">
                    <button type="button" wire:click="closeAssignModal" class="d-btn d-btn-outline">{{ __('shifts.cancel') }}</button>
                    <button type="submit" class="d-btn d-btn-primary">
                        <i class="fa-solid fa-check"></i> {{ __('shifts.assign_btn') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
