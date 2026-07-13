@extends('layouts.dashboard')

@section('title', __('dashboard.notifications'))
@section('page_title', __('dashboard.notifications'))

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-bell text-teal-600 text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ __('dashboard.notifications') }}</h1>
                    <p class="text-sm text-gray-500 mt-1">{{ __('dashboard.manage_notifications') }}</p>
                </div>
            </div>
            @if($notifications->where('is_read', false)->count() > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition font-semibold text-sm">
                        <i class="fa-solid fa-check-double {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('dashboard.mark_all_read') }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Notifications List -->
    <div class="space-y-4">
        @forelse($notifications as $notification)
            @php
                $borderClass = !$notification->is_read 
                    ? (app()->getLocale() == 'ar' ? 'border-r-4 border-r-blue-500' : 'border-l-4 border-l-blue-500')
                    : '';
            @endphp
            <div x-data="{ expanded: false }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition {{ !$notification->is_read ? 'bg-blue-50/30' : '' }} {{ $borderClass }}">
                <div class="flex gap-4">
                    <!-- Icon -->
                    <div class="shrink-0">
                        @if($notification->icon)
                            <div class="w-14 h-14 rounded-xl flex items-center justify-center shadow-sm
                                {{ $notification->type === 'success' ? 'bg-green-100 text-green-600' : '' }}
                                {{ $notification->type === 'error' ? 'bg-red-100 text-red-600' : '' }}
                                {{ $notification->type === 'warning' ? 'bg-yellow-100 text-yellow-600' : '' }}
                                {{ $notification->type === 'info' ? 'bg-blue-100 text-blue-600' : '' }}">
                                <i class="{{ $notification->icon }} text-xl"></i>
                            </div>
                        @else
                            <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center shadow-sm">
                                <i class="fa-solid fa-bell text-gray-600 text-xl"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-3 mb-2" @if(isset($notification->data['is_report'])) @click="expanded = !expanded" class="cursor-pointer" @endif>
                            <h3 class="text-lg font-bold text-gray-800 {{ !$notification->is_read ? 'text-gray-900' : '' }}">
                                {{ $notification->title }}
                            </h3>
                            @if(!$notification->is_read)
                                <span class="w-3 h-3 bg-blue-500 rounded-full shrink-0 mt-2"></span>
                            @endif
                        </div>
                        
                        <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ $notification->message }}</p>
                        
                        @if(isset($notification->data['is_report']) && isset($notification->data['report_data']))
                            @php $report = $notification->data['report_data']; @endphp
                            <div x-show="expanded" class="mt-4 mb-6 bg-gray-50 border border-gray-100 rounded-2xl p-6 shadow-sm">
                                <div class="flex justify-between items-center border-b border-gray-200 pb-4 mb-4">
                                    <h4 class="font-bold text-gray-800 text-base flex items-center gap-2">
                                        <i class="fa-solid fa-calendar-alt text-teal-600"></i>
                                        {{ __('dashboard.month') }}: {{ $report['month_label'] ?? '' }}
                                    </h4>
                                    <span class="px-3 py-1 bg-white border border-gray-200 rounded-lg text-sm font-bold text-gray-700 shadow-sm">
                                        {{ __('dashboard.efficiency') }}: {{ $report['efficiency_score'] ?? 0 }}/100
                                    </span>
                                </div>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
                                    <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm flex flex-col justify-center items-center">
                                        <span class="text-sm text-gray-500 mb-1">{{ __('dashboard.attendance_rate') }}</span>
                                        <span class="text-2xl font-black {{ ($report['attendance_rate'] ?? 0) >= 90 ? 'text-green-600' : (($report['attendance_rate'] ?? 0) >= 75 ? 'text-yellow-600' : 'text-red-600') }}">
                                            {{ $report['attendance_rate'] ?? 0 }}%
                                        </span>
                                    </div>
                                    <div class="bg-green-50 rounded-xl p-4 border border-green-100 shadow-sm flex flex-col justify-center items-center">
                                        <span class="text-sm text-green-700 mb-1">{{ __('dashboard.present') }}</span>
                                        <span class="text-2xl font-black text-green-600">{{ $report['present_days'] ?? 0 }}</span>
                                    </div>
                                    <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-100 shadow-sm flex flex-col justify-center items-center">
                                        <span class="text-sm text-yellow-700 mb-1">{{ __('dashboard.late') }}</span>
                                        <span class="text-2xl font-black text-yellow-600">{{ $report['late_days'] ?? 0 }}</span>
                                    </div>
                                    <div class="bg-red-50 rounded-xl p-4 border border-red-100 shadow-sm flex flex-col justify-center items-center">
                                        <span class="text-sm text-red-700 mb-1">{{ __('dashboard.absent') }}</span>
                                        <span class="text-2xl font-black text-red-600">{{ $report['absent_days'] ?? 0 }}</span>
                                    </div>
                                </div>
                                
                                <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm space-y-3">
                                    <div>
                                        <span class="text-sm text-gray-500 block mb-1 font-semibold">{{ __('dashboard.status') }}:</span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg bg-teal-50 text-teal-700 font-bold border border-teal-100">
                                            <i class="fa-solid fa-chart-pie {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                            {{ $report['performance_status'] ?? '' }}
                                        </span>
                                    </div>
                                    <div class="pt-2 border-t border-gray-100">
                                        <span class="text-sm text-gray-500 block mb-2 font-semibold">{{ __('dashboard.recommendation') }}:</span>
                                        <div class="flex items-start gap-3 bg-blue-50/50 p-4 rounded-lg border border-blue-100">
                                            <i class="fa-solid fa-lightbulb text-blue-500 mt-1"></i>
                                            <p class="text-gray-700 leading-relaxed font-medium">{{ $report['recommendation'] ?? '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <span class="text-xs text-gray-400 flex items-center gap-2">
                                <i class="fa-regular fa-clock"></i>
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                            
                            <div class="flex gap-2 items-center">
                                @if(isset($notification->data['is_report']))
                                    <button @click="expanded = !expanded" class="px-3 py-1.5 text-xs text-teal-600 hover:text-teal-700 font-semibold rounded-lg hover:bg-teal-50 transition flex items-center gap-1 border border-transparent hover:border-teal-100">
                                        <span x-text="expanded ? '{{ __('dashboard.hide_details') }}' : '{{ __('dashboard.view_details') }}'"></span>
                                        <i class="fa-solid" :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                    </button>
                                @endif
                                @if(!$notification->is_read)
                                    <form action="{{ route('notifications.mark-read', $notification->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 text-xs text-teal-600 hover:text-teal-700 font-semibold rounded-lg hover:bg-teal-50 transition border border-transparent hover:border-teal-100">
                                            <i class="fa-solid fa-check {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                                            {{ __('dashboard.mark_read') }}
                                        </button>
                                    </form>
                                @endif
                                
                                @if($notification->link)
                                    <a href="{{ $notification->link }}" class="px-3 py-1.5 text-xs text-blue-600 hover:text-blue-700 font-semibold rounded-lg hover:bg-blue-50 transition border border-transparent hover:border-blue-100">
                                        <i class="fa-solid fa-arrow-up-right-from-square {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                                        {{ __('dashboard.view_details') }}
                                    </a>
                                @endif
                                
                                <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 text-xs text-red-500 hover:text-red-600 font-semibold rounded-lg hover:bg-red-50 transition border border-transparent hover:border-red-100"
                                            onclick="event.preventDefault(); showConfirm('{{ __('dashboard.confirm_delete_notification') }}', () => this.closest('form').submit(), { type: 'danger' });">
                                        <i class="fa-solid fa-trash {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                                        {{ __('dashboard.delete') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                    <i class="fa-regular fa-bell-slash text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">{{ __('dashboard.no_notifications') }}</h3>
                <p class="text-sm text-gray-500">{{ __('dashboard.notifications_appear_here') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
