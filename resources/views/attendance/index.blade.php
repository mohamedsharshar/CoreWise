@extends('layouts.dashboard')

@section('title', __('attendance.title'))
@section('page_title', __('attendance.title'))

@push('styles')
<style>
    .clock-display {
        font-family: 'Courier New', monospace;
        font-size: 3rem;
        font-weight: bold;
        color: #00838f;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .status-present {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-late {
        background: #fed7aa;
        color: #92400e;
    }
    
    .status-absent {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .status-half_day {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }
    
    .pulse-animation {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    #live-hours {
        transition: all 0.3s ease;
    }
    
    #live-hours span {
        display: inline-block;
        min-width: 30px;
        text-align: center;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- Header Card with Clock --}}
    <div class="bg-gradient-to-r from-teal-50 via-blue-50 to-purple-50 rounded-3xl p-8 mb-6 shadow-sm">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-center md:text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                <h1 class="text-3xl font-bold text-[#00838f] mb-2">{{ __('attendance.title') }}</h1>
                <p class="text-gray-600">{{ __('attendance.subtitle') }}</p>
            </div>
            
            <div class="text-center">
                <p class="text-sm text-gray-600 mb-2">{{ __('attendance.current_time') }}</p>
                <div class="clock-display" id="current-time">--:--:--</div>
                <p class="text-sm text-gray-500 mt-2" id="current-date"></p>
            </div>
        </div>
    </div>

    {{-- Leave Balance Section --}}
    <div class="bg-white rounded-3xl shadow-lg p-8 mb-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fa-solid fa-umbrella-beach text-[#00838f] {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('dashboard.leave_balance') }}
            </h2>
            <button onclick="openLeaveRequestModal()" class="px-6 py-3 bg-[#00838f] text-white rounded-xl font-semibold hover:bg-[#006064] transition shadow-lg hover:shadow-xl">
                <i class="fa-solid fa-plus {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('dashboard.request_leave') }}
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Annual Leave --}}
            <div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-green-50 to-emerald-50 border-2 border-green-200">
                <div class="absolute top-0 {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}-0 w-32 h-32 bg-green-200 rounded-full -{{ app()->getLocale() == 'ar' ? 'translate-x' : 'translate-x' }}-16 -translate-y-16 opacity-20"></div>
                <div class="relative">
                    <div class="text-4xl mb-3">🏝️</div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2">{{ __('dashboard.annual_leave') }}</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-green-700">{{ number_format($leaveBalance->getRemaining('annual'), 1) }}</span>
                        <span class="text-lg text-gray-500">/{{ number_format($leaveBalance->annual_leave, 1) }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">{{ __('dashboard.day') }}</p>
                </div>
            </div>
            
            {{-- Sick Leave --}}
            <div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-red-50 to-pink-50 border-2 border-red-200">
                <div class="absolute top-0 {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}-0 w-32 h-32 bg-red-200 rounded-full -{{ app()->getLocale() == 'ar' ? 'translate-x' : 'translate-x' }}-16 -translate-y-16 opacity-20"></div>
                <div class="relative">
                    <div class="text-4xl mb-3">🤒</div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2">{{ __('dashboard.sick_leave') }}</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-red-700">{{ number_format($leaveBalance->getRemaining('sick'), 1) }}</span>
                        <span class="text-lg text-gray-500">/{{ number_format($leaveBalance->sick_leave, 1) }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">{{ __('dashboard.day') }}</p>
                </div>
            </div>
            
            {{-- Personal Leave --}}
            <div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-blue-50 to-cyan-50 border-2 border-blue-200">
                <div class="absolute top-0 {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}-0 w-32 h-32 bg-blue-200 rounded-full -{{ app()->getLocale() == 'ar' ? 'translate-x' : 'translate-x' }}-16 -translate-y-16 opacity-20"></div>
                <div class="relative">
                    <div class="text-4xl mb-3">🏠</div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2">{{ __('dashboard.personal_leave') }}</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-blue-700">{{ number_format($leaveBalance->getRemaining('personal'), 1) }}</span>
                        <span class="text-lg text-gray-500">/{{ number_format($leaveBalance->personal_leave, 1) }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">{{ __('dashboard.day') }}</p>
                </div>
            </div>
            
            {{-- Travel Allowance --}}
            <div class="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-purple-50 to-indigo-50 border-2 border-purple-200">
                <div class="absolute top-0 {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}-0 w-32 h-32 bg-purple-200 rounded-full -{{ app()->getLocale() == 'ar' ? 'translate-x' : 'translate-x' }}-16 -translate-y-16 opacity-20"></div>
                <div class="relative">
                    <div class="text-4xl mb-3">✈️</div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2">{{ __('dashboard.travel_hours') }}</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-purple-700">{{ number_format($leaveBalance->getRemaining('travel'), 1) }}</span>
                        <span class="text-lg text-gray-500">/{{ number_format($leaveBalance->travel_allowance, 1) }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">{{ __('dashboard.day') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        
        {{-- Check In/Out Card --}}
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">{{ __('attendance.todays_status') }}</h2>
            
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
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                        <button onclick="checkOut()" class="w-full bg-red-500 text-white py-4 rounded-xl font-bold text-lg hover:bg-red-600 transition shadow-lg hover:shadow-xl">
                            <i class="fa-solid fa-right-from-bracket {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('attendance.check_out') }}
                        </button>
                    @else
                        <div class="text-center py-4 bg-gray-50 rounded-xl">
                            <i class="fa-solid fa-check-circle text-4xl text-green-500 mb-2"></i>
                            <p class="text-gray-600 font-semibold">{{ __('attendance.checked_out') }}</p>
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
                    <p class="text-gray-600 mb-6">{{ __('attendance.work_schedule') }}: {{ $workStartTime }} - {{ $workEndTime }}</p>
                    
                    <button onclick="checkIn()" class="px-8 py-4 bg-[#00838f] text-white rounded-xl font-bold text-lg hover:bg-[#006064] transition shadow-lg hover:shadow-xl">
                        <i class="fa-solid fa-right-to-bracket {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('attendance.check_in') }}
                    </button>
                </div>
            @endif
        </div>
        
        {{-- Monthly Statistics --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">{{ __('attendance.monthly_statistics') }}</h3>
            
            <div class="space-y-4">
                <div class="stat-card border-{{ app()->getLocale() == 'ar' ? 'r' : 'l' }}-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">{{ __('attendance.present_days') }}</p>
                            <p class="text-3xl font-bold text-green-600">{{ $monthStats['present_days'] }}</p>
                        </div>
                        <i class="fa-solid fa-check-circle text-4xl text-green-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-{{ app()->getLocale() == 'ar' ? 'r' : 'l' }}-4 border-amber-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">{{ __('attendance.late_days') }}</p>
                            <p class="text-3xl font-bold text-amber-600">{{ $monthStats['late_days'] }}</p>
                        </div>
                        <i class="fa-solid fa-clock text-4xl text-amber-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-{{ app()->getLocale() == 'ar' ? 'r' : 'l' }}-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">{{ __('attendance.absent_days') }}</p>
                            <p class="text-3xl font-bold text-red-600">{{ $monthStats['absent_days'] }}</p>
                        </div>
                        <i class="fa-solid fa-times-circle text-4xl text-red-500 opacity-20"></i>
                    </div>
                </div>
                
                <div class="stat-card border-{{ app()->getLocale() == 'ar' ? 'r' : 'l' }}-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">{{ __('attendance.total_hours') }}</p>
                            <p class="text-2xl font-bold text-blue-600">{{ number_format($monthStats['total_hours'], 1) }}h</p>
                        </div>
                        <i class="fa-solid fa-business-time text-4xl text-blue-500 opacity-20"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Attendance History --}}
    <div class="bg-white rounded-3xl shadow-lg p-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800">{{ __('attendance.recent_attendance') }}</h3>
            <button class="px-4 py-2 text-[#00838f] hover:bg-[#00838f] hover:text-white rounded-lg transition font-semibold border-2 border-[#00838f]">
                {{ __('attendance.view_all') }}
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-gray-200">
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.date') }}</th>
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.check_in_time') }}</th>
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.check_out_time') }}</th>
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.hours_worked') }}</th>
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAttendance->take(10) as $record)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                            <td class="py-4 px-4">
                                <span class="font-semibold">{{ $record->date->format('d M Y') }}</span>
                                <br>
                                <span class="text-sm text-gray-500">{{ $record->date->format('l') }}</span>
                            </td>
                            <td class="py-4 px-4">
                                {{ $record->check_in_time ? $record->check_in_time->format('h:i A') : '--:--' }}
                            </td>
                            <td class="py-4 px-4">
                                {{ $record->check_out_time ? $record->check_out_time->format('h:i A') : '--:--' }}
                            </td>
                            <td class="py-4 px-4">
                                @if($record->total_hours)
                                    <span class="font-semibold text-blue-600">
                                        {{ floor($record->total_hours) }}h {{ round(($record->total_hours - floor($record->total_hours)) * 60) }}m
                                    </span>
                                @else
                                    <span class="text-gray-400">--</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="status-badge status-{{ $record->status }}">
                                    {{ __('attendance.' . $record->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-calendar-xmark text-5xl mb-3 opacity-20"></i>
                                <p>{{ __('attendance.no_records') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Loading Overlay --}}
    <div id="loading-overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 text-center max-w-sm">
            <div class="spinner mx-auto mb-4 w-12 h-12 border-4 border-gray-200 border-t-[#00838f] rounded-full animate-spin"></div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('attendance.processing') }}</h3>
            <p class="text-gray-600" id="loading-message"></p>
        </div>
    </div>

    {{-- Leave Request Modal --}}
    <div id="leave-request-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            {{-- Modal Header --}}
            <div class="bg-gradient-to-r from-[#00838f] to-[#006064] text-white p-6 rounded-t-3xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-calendar-days text-2xl" style="color: #0A6270;"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold">{{ __('dashboard.request_leave') }}</h3>
                            <p class="text-sm text-white text-opacity-80">{{ __('attendance.fill_leave_details') }}</p>
                        </div>
                    </div>
                    <button onclick="closeLeaveRequestModal()" class="w-10 h-10 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-xl transition">
                        <i class="fa-solid fa-times text-xl" style="color: #0A6270;"></i>
                    </button>
                </div>
            </div>

            {{-- Modal Body --}}
            <form id="leave-request-form" class="p-6 space-y-6">
                @csrf
                
                {{-- Leave Type --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fa-solid fa-list {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" style="color: #0A6270;"></i>
                        {{ __('attendance.leave_type') }}
                    </label>
                    <select name="leave_type" id="leave_type" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition">
                        <option value="">{{ __('attendance.select_leave_type') }}</option>
                        <option value="annual">🏝️ {{ __('dashboard.annual_leave') }} ({{ number_format($leaveBalance->getRemaining('annual'), 1) }} {{ __('dashboard.day') }})</option>
                        <option value="sick">🤒 {{ __('dashboard.sick_leave') }} ({{ number_format($leaveBalance->getRemaining('sick'), 1) }} {{ __('dashboard.day') }})</option>
                        <option value="personal">🏠 {{ __('dashboard.personal_leave') }} ({{ number_format($leaveBalance->getRemaining('personal'), 1) }} {{ __('dashboard.day') }})</option>
                        <option value="travel">✈️ {{ __('dashboard.travel_hours') }} ({{ number_format($leaveBalance->getRemaining('travel'), 1) }} {{ __('dashboard.day') }})</option>
                    </select>
                </div>

                {{-- Date Range --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fa-solid fa-calendar-day {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" style="color: #0A6270;"></i>
                            {{ __('attendance.start_date') }}
                        </label>
                        <input type="date" name="start_date" id="start_date" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fa-solid fa-calendar-check {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" style="color: #0A6270;"></i>
                            {{ __('attendance.end_date') }}
                        </label>
                        <input type="date" name="end_date" id="end_date" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition">
                    </div>
                </div>

                {{-- Duration Display --}}
                <div id="duration-display" class="hidden p-4 bg-blue-50 rounded-xl border-2 border-blue-200">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-clock text-2xl" style="color: #0A6270;"></i>
                        <div>
                            <p class="text-sm text-gray-600">{{ __('attendance.total_days') }}</p>
                            <p class="text-2xl font-bold text-blue-600"><span id="total-days">0</span> {{ __('dashboard.day') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Reason --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fa-solid fa-message {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" style="color: #0A6270;"></i>
                        {{ __('attendance.reason') }}
                    </label>
                    <textarea name="reason" id="reason" rows="4" required placeholder="{{ __('attendance.reason_placeholder') }}" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#00838f] focus:ring-2 focus:ring-[#00838f] focus:ring-opacity-20 transition resize-none"></textarea>
                </div>

                {{-- Attachment (Optional) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fa-solid fa-paperclip {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" style="color: #0A6270;"></i>
                        {{ __('attendance.attachment') }} <span class="text-gray-400 font-normal">({{ __('attendance.optional') }})</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-[#00838f] transition cursor-pointer" onclick="document.getElementById('attachment').click()">
                        <i class="fa-solid fa-cloud-arrow-up text-4xl mb-2" style="color: #0A6270;"></i>
                        <p class="text-sm text-gray-600">{{ __('attendance.click_to_upload') }}</p>
                        <p class="text-xs text-gray-400 mt-1">PDF, JPG, PNG ({{ __('attendance.max_5mb') }})</p>
                        <input type="file" name="attachment" id="attachment" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                    </div>
                    <p id="file-name" class="text-sm text-gray-600 mt-2 hidden"></p>
                </div>

                {{-- Action Buttons --}}
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeLeaveRequestModal()" class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition">
                        <i class="fa-solid fa-times {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('attendance.cancel') }}
                    </button>
                    <button type="submit" class="flex-1 px-6 py-3 bg-[#00838f] text-white rounded-xl font-semibold hover:bg-[#006064] transition shadow-lg hover:shadow-xl">
                        <i class="fa-solid fa-paper-plane {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                        {{ __('attendance.submit_request') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Check-in time from server
const checkInTime = @json($todayAttendance?->check_in_time);
const hasCheckedOut = @json($todayAttendance?->check_out_time !== null);

// Update clock every second
function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('{{ app()->getLocale() }}', { 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit',
        hour12: true 
    });
    const dateString = now.toLocaleDateString('{{ app()->getLocale() }}', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
    
    document.getElementById('current-time').textContent = timeString;
    document.getElementById('current-date').textContent = dateString;
}

// Update live hours counter
function updateLiveHours() {
    if (!checkInTime || hasCheckedOut) {
        return;
    }
    
    const checkIn = new Date(checkInTime);
    const now = new Date();
    
    // Calculate difference in milliseconds, then convert to seconds
    const diffInMs = now.getTime() - checkIn.getTime();
    const totalSeconds = Math.floor(diffInMs / 1000);
    
    // Calculate hours, minutes, seconds
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = totalSeconds % 60;
    
    // Update display with padding
    const hoursDisplay = document.getElementById('hours-display');
    const minutesDisplay = document.getElementById('minutes-display');
    const secondsDisplay = document.getElementById('seconds-display');
    
    if (hoursDisplay) hoursDisplay.textContent = hours;
    if (minutesDisplay) minutesDisplay.textContent = minutes;
    if (secondsDisplay) secondsDisplay.textContent = seconds;
}

updateClock();
updateLiveHours();

setInterval(updateClock, 1000);
setInterval(updateLiveHours, 1000);

// Check In
async function checkIn() {
    const loadingOverlay = document.getElementById('loading-overlay');
    const loadingMessage = document.getElementById('loading-message');
    
    loadingMessage.textContent = '{{ __("attendance.check_in") }}...';
    loadingOverlay.classList.remove('hidden');
    
    try {
        const response = await fetch('{{ route("dashboard.attendance.checkin") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                location: null // We can add geolocation later
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showToast(data.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('{{ __("ocr.error_processing") }}', 'error');
    } finally {
        loadingOverlay.classList.add('hidden');
    }
}

// Check Out
async function checkOut() {
    const loadingOverlay = document.getElementById('loading-overlay');
    const loadingMessage = document.getElementById('loading-message');
    
    loadingMessage.textContent = '{{ __("attendance.check_out") }}...';
    loadingOverlay.classList.remove('hidden');
    
    try {
        const response = await fetch('{{ route("dashboard.attendance.checkout") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                location: null
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            const hours = Math.floor(data.total_hours);
            const minutes = Math.round((data.total_hours - hours) * 60);
            const timeText = hours + '{{ __("attendance.hours") }} ' + minutes + '{{ __("attendance.minutes") }}';
            showToast(data.message + ' - ' + timeText, 'success');
            setTimeout(() => window.location.reload(), 2000);
        } else {
            showToast(data.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('{{ __("ocr.error_processing") }}', 'error');
    } finally {
        loadingOverlay.classList.add('hidden');
    }
}

// Toast Notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = 'fixed bottom-6 {{ app()->getLocale() == "ar" ? "left" : "right" }}-6 z-[9999] animate-fade-in';
    toast.innerHTML = `
        <div class="bg-${type === 'success' ? 'green' : 'red'}-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3">
            <i class="fa-solid fa-${type === 'success' ? 'check' : 'exclamation'}-circle text-2xl"></i>
            <span class="font-semibold">${message}</span>
        </div>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX({{ app()->getLocale() == "ar" ? "-" : "" }}400px)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Leave Request Modal Functions
function openLeaveRequestModal() {
    document.getElementById('leave-request-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeLeaveRequestModal() {
    document.getElementById('leave-request-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('leave-request-form').reset();
    document.getElementById('duration-display').classList.add('hidden');
    document.getElementById('file-name').classList.add('hidden');
}

// Calculate duration when dates change
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const attachmentInput = document.getElementById('attachment');
    
    if (startDateInput && endDateInput) {
        startDateInput.addEventListener('change', calculateDuration);
        endDateInput.addEventListener('change', calculateDuration);
    }
    
    if (attachmentInput) {
        attachmentInput.addEventListener('change', function() {
            const fileName = document.getElementById('file-name');
            if (this.files.length > 0) {
                fileName.textContent = '📎 ' + this.files[0].name;
                fileName.classList.remove('hidden');
            } else {
                fileName.classList.add('hidden');
            }
        });
    }
});

function calculateDuration() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        
        if (end >= start) {
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            
            document.getElementById('total-days').textContent = diffDays;
            document.getElementById('duration-display').classList.remove('hidden');
        } else {
            document.getElementById('duration-display').classList.add('hidden');
            showToast('{{ __("attendance.end_date_error") }}', 'error');
        }
    }
}

// Submit Leave Request
document.getElementById('leave-request-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const loadingOverlay = document.getElementById('loading-overlay');
    const loadingMessage = document.getElementById('loading-message');
    
    loadingMessage.textContent = '{{ __("attendance.submitting_request") }}...';
    loadingOverlay.classList.remove('hidden');
    
    try {
        const response = await fetch('{{ route("dashboard.attendance.leave.request") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast(data.message, 'success');
            closeLeaveRequestModal();
            
            // Reload page after 2 seconds
            setTimeout(() => window.location.reload(), 2000);
        } else {
            showToast(data.message, 'error');
        }
        
    } catch (error) {
        console.error('Error:', error);
        showToast('{{ __("ocr.error_processing") }}', 'error');
    } finally {
        loadingOverlay.classList.add('hidden');
    }
});

// Close modal on outside click
document.getElementById('leave-request-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLeaveRequestModal();
    }
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLeaveRequestModal();
    }
});
</script>
@endpush
