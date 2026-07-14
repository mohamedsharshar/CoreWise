<div>
    @if (session()->has('message'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-sm font-medium mb-4">
            <i class="fa-solid fa-circle-check text-emerald-500"></i> {{ session('message') }}
        </div>
    @endif

    <div class="d-card">
        <div class="card-header">
            <h3><span class="w-1 h-4 rounded-full bg-gradient-to-b from-blue-500 to-indigo-500 inline-block"></span> {{ __('إدارة نطاقات العمل (GPS)') }}</h3>
            <button wire:click="openModal" class="d-btn d-btn-primary">
                <i class="fa-solid fa-plus"></i> {{ __('إضافة نطاق عمل') }}
            </button>
        </div>

        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="d-table">
                    <thead>
                        <tr>
                            <th>{{ __('الاسم') }}</th>
                            <th>{{ __('العنوان') }}</th>
                            <th>{{ __('النطاق (متر)') }}</th>
                            <th>{{ __('الحالة') }}</th>
                            <th class="text-center">{{ __('إجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($locations as $location)
                            <tr>
                                <td>
                                    <strong>{{ $location->name }}</strong>
                                </td>
                                <td>
                                    <div class="text-sm text-gray-500">{{ $location->address ?: '-' }}</div>
                                    <div class="text-xs text-gray-400 mt-1"><i class="fa-solid fa-location-dot"></i> {{ $location->latitude }}, {{ $location->longitude }}</div>
                                </td>
                                <td>
                                    <span class="d-badge bg-blue-100 text-blue-800">
                                        {{ $location->radius_meters }}m
                                    </span>
                                </td>
                                <td>
                                    @if($location->is_active)
                                        <span class="d-badge bg-emerald-100 text-emerald-700">{{ __('نشط') }}</span>
                                    @else
                                        <span class="d-badge bg-red-100 text-red-700">{{ __('غير نشط') }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-action-group justify-center">
                                        <button wire:click="editLocation({{ $location->id }})" class="d-btn-outline d-btn-sm text-[#0b7d88] hover:text-[#065f66] border-[#0b7d88]/30 hover:border-[#0b7d88]/50 hover:bg-[#0b7d88]/10" title="{{ __('تعديل') }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button wire:click="confirmDelete({{ $location->id }})" class="d-btn-outline d-btn-sm text-red-500 hover:text-red-600 border-red-200 hover:border-red-300 hover:bg-red-50" title="{{ __('حذف') }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="d-empty">
                                        <div class="d-empty-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                                        <p>{{ __('لا توجد نطاقات عمل مسجلة حالياً.') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-4">
        {{ $locations->links() }}
    </div>

    <!-- Create/Edit Modal -->
    <div class="modal-overlay {{ $isModalOpen ? 'active' : '' }}">
        <div class="modal-content modal-content--md">
            <div class="modal-header">
                <h2>
                    <i class="fa-solid fa-map-location-dot text-[#0b7d88]"></i>
                    {{ $locationId ? __('تعديل نطاق العمل') : __('إضافة نطاق عمل جديد') }}
                </h2>
                <button wire:click="closeModal" type="button" class="modal-close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <form wire:submit.prevent="saveLocation">
                <div class="modal-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Name -->
                        <div class="col-span-2">
                            <label class="d-label">{{ __('اسم النطاق (الفرع)') }} <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="name" class="d-input" required>
                            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Address -->
                        <div class="col-span-2">
                            <label class="d-label">{{ __('العنوان') }}</label>
                            <input type="text" wire:model="address" class="d-input">
                            @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Latitude -->
                        <div>
                            <label class="d-label">{{ __('خط العرض (Latitude)') }} <span class="text-red-500">*</span></label>
                            <input type="number" step="any" wire:model="latitude" class="d-input" required>
                            @error('latitude') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Longitude -->
                        <div>
                            <label class="d-label">{{ __('خط الطول (Longitude)') }} <span class="text-red-500">*</span></label>
                            <input type="number" step="any" wire:model="longitude" class="d-input" required>
                            @error('longitude') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Radius -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="d-label">{{ __('نطاق السماح (بالمتر)') }} <span class="text-red-500">*</span></label>
                            <input type="number" wire:model="radius_meters" class="d-input" required>
                            <p class="text-xs text-gray-500 mt-1">{{ __('أقصى مسافة مسموح بها لتسجيل الحضور من هذا الموقع (مثال: 100 متر).') }}</p>
                            @error('radius_meters') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Is Active -->
                        <div class="col-span-2 md:col-span-1 flex items-center mt-6">
                            <label class="flex items-center space-x-2 rtl:space-x-reverse cursor-pointer">
                                <input type="checkbox" wire:model="is_active" class="w-4 h-4 text-[#0b7d88] border-gray-300 rounded focus:ring-[#0b7d88]">
                                <span class="text-sm font-medium text-gray-700">{{ __('نشط') }}</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" wire:click="closeModal" class="d-btn d-btn-outline">
                        {{ __('إلغاء') }}
                    </button>
                    <button type="submit" class="d-btn d-btn-primary">
                        {{ __('حفظ') }}
                    </button>
                </div>
            </form>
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
                <p class="text-gray-500 mb-6">هل أنت متأكد من رغبتك في حذف نطاق العمل هذا؟ لا يمكن التراجع عن هذا الإجراء.</p>
                <div class="flex justify-center gap-3">
                    <button wire:click="cancelDelete" class="d-btn d-btn-outline flex-1 justify-center">تراجع</button>
                    <button wire:click="deleteLocation" class="d-btn d-btn-danger flex-1 justify-center">حذف</button>
                </div>
            </div>
        </div>
    </div>
</div>
