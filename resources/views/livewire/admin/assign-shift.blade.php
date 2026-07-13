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
                                    <div class="d-action-group justify-center">
                                        @if($empCurrentShift)
                                            <button wire:click="openAssignModal({{ $emp->id }})" class="d-btn-outline d-btn-sm text-[#0b7d88] hover:text-[#065f66] border-[#0b7d88]/30 hover:border-[#0b7d88]/50 hover:bg-[#0b7d88]/10" title="تغيير الشيفت">
                                                <i class="fa-solid fa-exchange-alt"></i>
                                            </button>
                                            <button wire:click="openEditModal({{ $emp->id }})" class="d-btn-outline d-btn-sm text-blue-500 hover:text-blue-600 border-blue-200 hover:border-blue-300 hover:bg-blue-50" title="تعديل تاريخ البدء">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button wire:click="openHistoryModal({{ $emp->id }})" class="d-btn-outline d-btn-sm text-gray-500 hover:text-gray-600 border-gray-200 hover:border-gray-300 hover:bg-gray-50" title="سجل الشيفتات">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                            </button>
                                            <button wire:click="confirmUnassign({{ $emp->id }})" class="d-btn-outline d-btn-sm text-red-500 hover:text-red-600 border-red-200 hover:border-red-300 hover:bg-red-50" title="إلغاء التعيين">
                                                <i class="fa-solid fa-user-minus"></i>
                                            </button>
                                        @else
                                            <button wire:click="openAssignModal({{ $emp->id }})" class="d-btn d-btn-primary d-btn-sm" style="padding: 6px 12px; font-size: 0.75rem;">
                                                <i class="fa-solid fa-user-clock"></i> تعيين شيفت
                                            </button>
                                            <button wire:click="openHistoryModal({{ $emp->id }})" class="d-btn-outline d-btn-sm text-gray-500 hover:text-gray-600 border-gray-200 hover:border-gray-300 hover:bg-gray-50" title="سجل الشيفتات">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                            </button>
                                        @endif
                                    </div>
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

    <!-- Edit Assignment Modal -->
    <div class="modal-overlay {{ $isEditModalOpen ? 'active' : '' }}">
        <div class="modal-content modal-content--md">
            <div class="modal-header">
                <h2>
                    <i class="fa-solid fa-pen-to-square text-blue-500"></i>
                    تعديل تاريخ التعيين لـ {{ $employee ? $employee->name : '' }}
                </h2>
                <button wire:click="closeEditModal" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form wire:submit.prevent="updateAssignment">
                <div class="modal-body p-5">
                    <div>
                        <label class="d-label">تاريخ البدء الجديد <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="editStartDate" class="d-input">
                        @error('editStartDate') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer bg-gray-50 border-t border-gray-100 rounded-b-xl px-5 py-4 flex gap-3 justify-end">
                    <button type="button" wire:click="closeEditModal" class="d-btn d-btn-outline">إلغاء</button>
                    <button type="submit" class="d-btn bg-blue-500 text-white hover:bg-blue-600">
                        <i class="fa-solid fa-save"></i> حفظ التعديل
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- History Modal -->
    <div class="modal-overlay {{ $isHistoryModalOpen ? 'active' : '' }}">
        <div class="modal-content modal-content--md">
            <div class="modal-header">
                <h2>
                    <i class="fa-solid fa-clock-rotate-left text-gray-500"></i>
                    سجل شيفتات {{ $employee ? $employee->name : '' }}
                </h2>
                <button wire:click="closeHistoryModal" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="modal-body p-5">
                <div class="space-y-4">
                    @forelse($shiftHistory as $historyShift)
                        <div class="p-4 rounded-xl border {{ $historyShift->pivot->is_active ? 'border-emerald-200 bg-emerald-50' : 'border-gray-100 bg-gray-50' }}">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ app()->getLocale() == 'en' && $historyShift->name_en ? $historyShift->name_en : $historyShift->name }}</h4>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($historyShift->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($historyShift->end_time)->format('h:i A') }}
                                    </div>
                                </div>
                                @if($historyShift->pivot->is_active)
                                    <span class="d-badge bg-emerald-100 text-emerald-700">حالي</span>
                                @else
                                    <span class="d-badge bg-gray-200 text-gray-600">منتهي</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-4 text-xs text-gray-600 mt-3 pt-3 border-t {{ $historyShift->pivot->is_active ? 'border-emerald-100' : 'border-gray-200' }}">
                                <div>
                                    <span class="font-bold">تاريخ البدء:</span> {{ \Carbon\Carbon::parse($historyShift->pivot->start_date)->format('Y-m-d') }}
                                </div>
                                @if($historyShift->pivot->end_date)
                                <div>
                                    <span class="font-bold">تاريخ الانتهاء:</span> {{ \Carbon\Carbon::parse($historyShift->pivot->end_date)->format('Y-m-d') }}
                                </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center p-6 text-gray-500">
                            <i class="fa-regular fa-folder-open text-3xl mb-2 text-gray-300"></i>
                            <p>لا يوجد سجل شيفتات لهذا الموظف</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Unassign Confirmation Modal -->
    <div class="modal-overlay {{ $isUnassignModalOpen ? 'active' : '' }}">
        <div class="modal-content modal-content--md" style="max-width: 450px;">
            <div class="modal-body p-6 text-center">
                <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center text-red-500 text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">إلغاء تعيين الشيفت</h3>
                <p class="text-gray-500 mb-6">
                    هل أنت متأكد من إلغاء تعيين الشيفت للموظف <strong>{{ $employee ? $employee->name : '' }}</strong>؟ 
                    <br><span class="text-sm mt-1 inline-block">هذا الإجراء سيقوم بإنهاء الشيفت الحالي للموظف بتاريخ اليوم.</span>
                </p>
                <div class="flex gap-3 justify-center">
                    <button wire:click="closeUnassignModal" class="d-btn d-btn-outline w-full justify-center">إلغاء</button>
                    <button wire:click="unassignShift" class="d-btn d-btn-danger w-full justify-center">تأكيد الإلغاء</button>
                </div>
            </div>
        </div>
    </div>
</div>
