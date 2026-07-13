<div>
    @if (session()->has('message'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium mb-4">
            <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('message') }}
        </div>
    @endif

    <div class="d-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> {{ __('shifts.title') }}</h3>
            <button wire:click="openModal" class="d-btn d-btn-primary">
                <i class="fa-solid fa-plus"></i> {{ __('shifts.add_new') }}
            </button>
        </div>

        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="d-table">
                    <thead>
                        <tr>
                            <th>{{ __('shifts.shift_name') }}</th>
                            <th>{{ __('shifts.shift_type') }}</th>
                            <th>{{ __('shifts.timings') }}</th>
                            <th>{{ __('shifts.duration') }}</th>
                            <th>{{ __('shifts.status') }}</th>
                            <th class="text-center">{{ __('shifts.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shifts as $shift)
                            <tr>
                                <td>
                                    <strong>{{ app()->getLocale() == 'en' && $shift->name_en ? $shift->name_en : $shift->name }}</strong>
                                </td>
                                <td>
                                    <span class="d-badge" style="background: #e0f2fe; color: #0369a1;">
                                        {{ $shift->shift_type == 'fixed' ? __('shifts.fixed') : __('shifts.flexible') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-xs text-gray-500">
                                        <i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }}
                                        @if($shift->is_overnight) 
                                            <span class="text-red-500 text-xs font-bold">({{ __('shifts.overnight_badge') }})</span> 
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="text-sm font-medium">{{ round($shift->expected_work_minutes / 60, 2) }} {{ __('shifts.hours') }}</span>
                                </td>
                                <td>
                                    @if($shift->is_active)
                                        <span class="d-badge bg-emerald-100 text-emerald-700">{{ __('shifts.active') }}</span>
                                    @else
                                        <span class="d-badge bg-red-100 text-red-700">{{ __('shifts.inactive') }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-action-group justify-center">
                                        <button wire:click="showShift({{ $shift->id }})" class="d-btn-outline d-btn-sm text-blue-500 hover:text-blue-600 border-blue-200 hover:border-blue-300 hover:bg-blue-50" title="عرض التفاصيل">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                        <button wire:click="editShift({{ $shift->id }})" class="d-btn-outline d-btn-sm text-[#0b7d88] hover:text-[#065f66] border-[#0b7d88]/30 hover:border-[#0b7d88]/50 hover:bg-[#0b7d88]/10" title="{{ __('shifts.edit') }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button wire:click="confirmDelete({{ $shift->id }})" class="d-btn-outline d-btn-sm text-red-500 hover:text-red-600 border-red-200 hover:border-red-300 hover:bg-red-50" title="{{ __('shifts.delete') }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="d-empty">
                                        <div class="d-empty-icon"><i class="fa-regular fa-calendar-xmark"></i></div>
                                        <p>{{ __('shifts.no_shifts') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <div class="modal-overlay {{ $isModalOpen ? 'active' : '' }}">
        <div class="modal-content modal-content--md">
            <div class="modal-header">
                <h2>
                    <i class="fa-solid fa-business-time text-[#0b7d88]"></i>
                    {{ $shiftId ? __('shifts.edit_shift') : __('shifts.add_new') }}
                </h2>
                <button wire:click="closeModal" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form wire:submit.prevent="saveShift">
                <div class="modal-body">
                    <div class="modal-grid">
                        
                        <!-- Name (Ar) -->
                        <div>
                            <label class="d-label">{{ __('shifts.shift_name_ar') }} <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="name" class="d-input" placeholder="{{ __('shifts.shift_name_ar') }}">
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Name (En) -->
                        <div>
                            <label class="d-label">{{ __('shifts.shift_name_en') }}</label>
                            <input type="text" wire:model="name_en" class="d-input" placeholder="{{ __('shifts.shift_name_en') }}">
                            @error('name_en') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Type -->
                        <div class="full-width">
                            <label class="d-label">{{ __('shifts.shift_type') }} <span class="text-red-500">*</span></label>
                            <select wire:model="shift_type" class="d-select">
                                <option value="fixed">{{ __('shifts.fixed') }}</option>
                                <option value="flexible">{{ __('shifts.flexible') }}</option>
                            </select>
                            @error('shift_type') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Start Time -->
                        <div>
                            <label class="d-label">{{ __('shifts.start_time') }} <span class="text-red-500">*</span></label>
                            <input type="time" wire:model="start_time" class="d-input">
                            @error('start_time') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- End Time -->
                        <div>
                            <label class="d-label">{{ __('shifts.end_time') }} <span class="text-red-500">*</span></label>
                            <input type="time" wire:model="end_time" class="d-input">
                            @error('end_time') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Grace Before -->
                        <div>
                            <label class="d-label">{{ __('shifts.grace_before') }}</label>
                            <input type="number" wire:model="grace_before" class="d-input" min="0">
                            @error('grace_before') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Late Grace -->
                        <div>
                            <label class="d-label">{{ __('shifts.late_grace_time') }}</label>
                            <input type="number" wire:model="late_grace_time" class="d-input" min="0">
                            @error('late_grace_time') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Attendance Cutoff -->
                        <div>
                            <label class="d-label">{{ __('shifts.attendance_cutoff') }}</label>
                            <input type="number" wire:model="attendance_cutoff_minutes" class="d-input" min="0">
                            <span class="text-xs text-gray-400 mt-1 block">{{ __('shifts.attendance_cutoff_hint') }}</span>
                            @error('attendance_cutoff_minutes') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Early Leave Grace -->
                        <div>
                            <label class="d-label">{{ __('shifts.early_leave_grace') }}</label>
                            <input type="number" wire:model="early_leave_grace_time" class="d-input" min="0">
                            @error('early_leave_grace_time') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Break Duration -->
                        <div class="full-width">
                            <label class="d-label">{{ __('shifts.break_duration') }}</label>
                            <input type="number" wire:model="break_duration" class="d-input" min="0">
                            <span class="text-xs text-gray-400 mt-1 block">{{ __('shifts.break_duration_hint') }}</span>
                            @error('break_duration') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Working Days -->
                        <div class="full-width mt-2">
                            <label class="d-label mb-3">{{ __('shifts.working_days') }}</label>
                            <div class="flex flex-wrap gap-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                @foreach(['sun' => 0, 'mon' => 1, 'tue' => 2, 'wed' => 3, 'thu' => 4, 'fri' => 5, 'sat' => 6] as $dayKey => $dayValue)
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="working_days" value="{{ $dayValue }}" class="w-4 h-4 text-[#0b7d88] border-gray-300 rounded focus:ring-[#0b7d88]">
                                        <span class="ml-2 mr-2 text-sm text-gray-700 font-medium">{{ __('shifts.days.' . $dayKey) }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('working_days') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Toggles -->
                        <div class="full-width flex flex-wrap gap-6 mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model="is_overnight" class="w-4 h-4 text-[#0b7d88] border-gray-300 rounded focus:ring-[#0b7d88]">
                                <span class="ml-2 mr-2 text-sm text-gray-700 font-medium">{{ __('shifts.is_overnight') }}</span>
                            </label>
                            
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model="is_overtime_allowed" class="w-4 h-4 text-[#0b7d88] border-gray-300 rounded focus:ring-[#0b7d88]">
                                <span class="ml-2 mr-2 text-sm text-gray-700 font-medium">{{ __('shifts.is_overtime_allowed') }}</span>
                            </label>
                            
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model="is_active" class="w-4 h-4 text-[#0b7d88] border-gray-300 rounded focus:ring-[#0b7d88]">
                                <span class="ml-2 mr-2 text-sm text-gray-700 font-medium">{{ __('shifts.is_active') }}</span>
                            </label>
                        </div>

                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" wire:click="closeModal" class="d-btn d-btn-outline">{{ __('shifts.cancel') }}</button>
                    <button type="submit" class="d-btn d-btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> {{ __('shifts.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Show Shift Modal -->
    <div class="modal-overlay {{ $isShowModalOpen ? 'active' : '' }}">
        <div class="modal-content modal-content--md">
            <div class="modal-header">
                <h2>
                    <i class="fa-solid fa-eye text-blue-500"></i>
                    تفاصيل الشيفت
                </h2>
                <button wire:click="closeShowModal" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <div class="modal-body">
                @if($shiftToShow)
                    <div class="space-y-4">
                        <div>
                            <span class="text-gray-500 text-sm font-semibold">اسم الشيفت:</span>
                            <p class="text-lg font-bold text-gray-800">{{ app()->getLocale() == 'en' && $shiftToShow->name_en ? $shiftToShow->name_en : $shiftToShow->name }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-100">
                                <span class="text-gray-500 text-xs font-semibold block mb-1">نوع الشيفت:</span>
                                <span class="font-medium text-gray-800">{{ $shiftToShow->shift_type == 'fixed' ? __('shifts.fixed') : __('shifts.flexible') }}</span>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-100">
                                <span class="text-gray-500 text-xs font-semibold block mb-1">الحالة:</span>
                                <span class="font-medium {{ $shiftToShow->is_active ? 'text-emerald-600' : 'text-red-600' }}">{{ $shiftToShow->is_active ? __('shifts.active') : __('shifts.inactive') }}</span>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-100">
                                <span class="text-gray-500 text-xs font-semibold block mb-1">مواعيد العمل:</span>
                                <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($shiftToShow->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($shiftToShow->end_time)->format('h:i A') }}</span>
                                @if($shiftToShow->is_overnight) <span class="text-xs text-red-500 font-bold block mt-1">(مسائي)</span> @endif
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg border border-gray-100">
                                <span class="text-gray-500 text-xs font-semibold block mb-1">مدة الشيفت:</span>
                                <span class="font-medium text-gray-800">{{ round($shiftToShow->expected_work_minutes / 60, 2) }} {{ __('shifts.hours') }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            
            <div class="modal-footer">
                <button wire:click="closeShowModal" type="button" class="d-btn d-btn-outline">
                    إغلاق
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay {{ $isDeleteModalOpen ? 'active' : '' }}">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-body text-center py-6">
                <div class="w-16 h-16 rounded-full bg-red-100 text-red-500 flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">تأكيد الحذف</h3>
                <p class="text-gray-500 mb-6">هل أنت متأكد من حذف هذا الشيفت؟ لا يمكن التراجع عن هذا الإجراء.</p>
                <div class="flex justify-center gap-3">
                    <button wire:click="cancelDelete" class="d-btn d-btn-outline flex-1 justify-center">إلغاء</button>
                    <button wire:click="deleteShift" class="d-btn d-btn-danger flex-1 justify-center">حذف</button>
                </div>
            </div>
        </div>
    </div>
</div>
