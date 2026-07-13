<div class="relative">
    <!-- Notification Button -->
    <button wire:click="toggle" class="circle-btn relative" data-header-dropdown-trigger>
        <i class="fa-solid fa-bell text-lg"></i>
        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 min-w-[20px] h-[20px] bg-red-500 rounded-full border-2 border-white flex items-center justify-center px-1 shadow-md">
                <span class="text-white text-[11px] font-bold leading-none">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
            </span>
        @endif
    </button>

    <!-- Dropdown Menu -->
    @if($isOpen)
        <div data-header-dropdown-panel class="absolute top-full right-0 mt-2 w-[min(92vw,24rem)] sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 z-[9999] max-h-[600px] overflow-hidden flex flex-col {{ app()->getLocale() == 'ar' ? 'sm:left-0 sm:right-auto' : 'sm:right-0 sm:left-auto' }}"
             dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
            
            <!-- Header -->
            <div class="p-5 border-b border-gray-200 flex items-center justify-between bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-bell text-teal-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-base">{{ __('dashboard.notifications') }}</h3>
                        @if($unreadCount > 0)
                            <p class="text-xs text-gray-500 mt-0.5">{{ $unreadCount }} {{ __('dashboard.unread') }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @if($unreadCount > 0)
                        <button wire:click="markAllAsRead" class="text-xs text-teal-600 hover:text-teal-700 font-semibold px-3 py-1.5 rounded-lg hover:bg-teal-50 transition">
                            <i class="fa-solid fa-check-double"></i>
                        </button>
                    @endif
                    <button wire:click="toggle" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>

            <!-- Notifications List -->
            <div class="overflow-y-auto flex-1" style="max-height: 450px;">
                @forelse($notifications as $notification)
                    @php
                        $borderClass = !$notification->is_read 
                            ? (app()->getLocale() == 'ar' ? 'border-r-4 border-r-blue-500' : 'border-l-4 border-l-blue-500')
                            : '';
                    @endphp
                    <div x-data="{ expanded: false }" class="p-4 border-b border-gray-100 hover:bg-gray-50 transition {{ !$notification->is_read ? 'bg-blue-50/50' : '' }} {{ $borderClass }}">
                        <div class="flex gap-3">
                            <!-- Icon -->
                            <div class="shrink-0">
                                @if($notification->icon)
                                    <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow-sm
                                        {{ $notification->type === 'success' ? 'bg-green-100 text-green-600' : '' }}
                                        {{ $notification->type === 'error' ? 'bg-red-100 text-red-600' : '' }}
                                        {{ $notification->type === 'warning' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                        {{ $notification->type === 'info' ? 'bg-blue-100 text-blue-600' : '' }}">
                                        <i class="{{ $notification->icon }} text-base"></i>
                                    </div>
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center shadow-sm">
                                        <i class="fa-solid fa-bell text-gray-600"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2 mb-1" @if(isset($notification->data['is_report'])) @click="expanded = !expanded; if(!$wire.notifications.find(n => n.id === {{ $notification->id }}).is_read) $wire.markAsRead({{ $notification->id }})" class="cursor-pointer" @endif>
                                    <h4 class="text-sm text-gray-800 {{ !$notification->is_read ? 'font-bold' : 'font-semibold' }}">
                                        {{ $notification->title }}
                                    </h4>
                                    @if(!$notification->is_read)
                                        <span class="w-2.5 h-2.5 bg-blue-500 rounded-full shrink-0 mt-1"></span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-600 leading-relaxed mb-2" :class="expanded ? '' : 'line-clamp-2'">{{ $notification->message }}</p>
                                
                                @if(isset($notification->data['is_report']) && isset($notification->data['report_data']))
                                    @php $report = $notification->data['report_data']; @endphp
                                    <div x-show="expanded" class="mt-2 mb-3 bg-white border border-gray-100 rounded-xl p-3 shadow-sm text-xs space-y-2">
                                        <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                                            <span class="text-gray-500">{{ __('dashboard.month') }}:</span>
                                            <span class="font-bold text-gray-800">{{ $report['month_label'] ?? '' }}</span>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 pb-2 border-b border-gray-50">
                                            <div>
                                                <span class="text-gray-500 block mb-1">{{ __('dashboard.attendance_rate') }}</span>
                                                <div class="flex items-center gap-1">
                                                    <span class="font-bold {{ ($report['attendance_rate'] ?? 0) >= 90 ? 'text-green-600' : (($report['attendance_rate'] ?? 0) >= 75 ? 'text-yellow-600' : 'text-red-600') }}">
                                                        {{ $report['attendance_rate'] ?? 0 }}%
                                                    </span>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="text-gray-500 block mb-1">{{ __('dashboard.efficiency') }}</span>
                                                <span class="font-bold text-gray-800">{{ $report['efficiency_score'] ?? 0 }}/100</span>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-3 gap-1 text-center py-1">
                                            <div class="bg-green-50 rounded p-1">
                                                <span class="block text-green-600 font-bold">{{ $report['present_days'] ?? 0 }}</span>
                                                <span class="text-[9px] text-green-700">{{ __('dashboard.present') }}</span>
                                            </div>
                                            <div class="bg-yellow-50 rounded p-1">
                                                <span class="block text-yellow-600 font-bold">{{ $report['late_days'] ?? 0 }}</span>
                                                <span class="text-[9px] text-yellow-700">{{ __('dashboard.late') }}</span>
                                            </div>
                                            <div class="bg-red-50 rounded p-1">
                                                <span class="block text-red-600 font-bold">{{ $report['absent_days'] ?? 0 }}</span>
                                                <span class="text-[9px] text-red-700">{{ __('dashboard.absent') }}</span>
                                            </div>
                                        </div>
                                        <div class="pt-2">
                                            <span class="text-gray-500 block mb-1">{{ __('dashboard.status') }}:</span>
                                            <span class="inline-block px-2 py-1 rounded-md bg-gray-50 font-medium text-gray-700">{{ $report['performance_status'] ?? '' }}</span>
                                        </div>
                                        <div class="pt-2">
                                            <span class="text-gray-500 block mb-1">{{ __('dashboard.recommendation') }}:</span>
                                            <p class="text-gray-700 italic">{{ $report['recommendation'] ?? '' }}</p>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="flex items-center justify-between mt-3 pt-2 border-t border-gray-100">
                                    <span class="text-[10px] text-gray-400 flex items-center gap-1">
                                        <i class="fa-regular fa-clock"></i>
                                        {{ $notification->created_at->diffForHumans() }}
                                    </span>
                                    <div class="flex gap-2 items-center">
                                        @if(isset($notification->data['is_report']))
                                            <button @click="expanded = !expanded; if(!$wire.notifications.find(n => n.id === {{ $notification->id }}).is_read) $wire.markAsRead({{ $notification->id }})" class="text-[10px] text-teal-600 hover:text-teal-700 font-semibold px-2 py-1 rounded hover:bg-teal-50 transition flex items-center gap-1">
                                                <span x-text="expanded ? '{{ __('dashboard.hide_details') }}' : '{{ __('dashboard.view_details') }}'"></span>
                                                <i class="fa-solid" :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                            </button>
                                        @endif
                                        @if(!$notification->is_read)
                                            <button wire:click="markAsRead({{ $notification->id }})" 
                                                    class="text-[10px] text-teal-600 hover:text-teal-700 font-semibold px-2 py-1 rounded hover:bg-teal-50 transition"
                                                    title="{{ __('dashboard.mark_read') }}">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        @endif
                                        @if($notification->link)
                                            <a href="{{ $notification->link }}" 
                                               class="text-[10px] text-blue-600 hover:text-blue-700 font-semibold px-2 py-1 rounded hover:bg-blue-50 transition"
                                               title="{{ __('dashboard.view_details') }}">
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        @endif
                                        <button wire:click="deleteNotification({{ $notification->id }})" 
                                                class="text-[10px] text-red-500 hover:text-red-600 font-semibold px-2 py-1 rounded hover:bg-red-50 transition"
                                                title="{{ __('dashboard.delete') }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                            <i class="fa-regular fa-bell-slash text-gray-400 text-3xl"></i>
                        </div>
                        <p class="text-sm text-gray-600 font-semibold mb-1">{{ __('dashboard.no_notifications') }}</p>
                        <p class="text-xs text-gray-400">{{ __('dashboard.notifications_appear_here') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Footer -->
            @if($notifications->count() > 0)
                <div class="p-4 border-t border-gray-200 bg-gradient-to-r from-white to-gray-50">
                    <a href="{{ route('notifications.index') }}" class="block text-center text-sm text-teal-600 hover:text-teal-700 font-bold py-2 px-4 rounded-lg hover:bg-teal-50 transition">
                        {{ __('dashboard.view_all_notifications') }}
                        <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-xs {{ app()->getLocale() == 'ar' ? 'mr-1' : 'ml-1' }}"></i>
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>
