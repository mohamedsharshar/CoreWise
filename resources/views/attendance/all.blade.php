@extends('layouts.dashboard')

@section('title', __('attendance.all_attendance'))
@section('page_title', __('attendance.all_attendance'))

@push('styles')
<style>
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

    .status-partial {
        background: #ede9fe;
        color: #6d28d9;
    }
    
    .status-half_day {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-full_day {
        background: #d1fae5;
        color: #065f46;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- Header --}}
    <div class="bg-white rounded-3xl shadow-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ __('attendance.all_attendance') }}</h1>
                <p class="text-gray-600">{{ __('attendance.view_all_records') }}</p>
            </div>
            <a href="{{ route('dashboard.attendance') }}" class="px-6 py-3 bg-[#00838f] text-white rounded-xl font-semibold hover:bg-[#006064] transition shadow-lg hover:shadow-xl">
                <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                {{ __('attendance.back_to_attendance') }}
            </a>
        </div>
    </div>

    {{-- Attendance Table --}}
    <div class="bg-white rounded-3xl shadow-lg p-8">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-gray-200">
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.date') }}</th>
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.check_in_time') }}</th>
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.check_out_time') }}</th>
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.hours_worked') }}</th>
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.logged_time') }}</th>
                        <th class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} py-3 px-4 font-semibold text-gray-700">{{ __('attendance.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $record)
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
                                @if(isset($record->logged_time_seconds) && $record->logged_time_seconds > 0)
                                    <span class="font-semibold text-purple-600">
                                        {{ floor($record->logged_time_seconds / 3600) }}h {{ floor(($record->logged_time_seconds % 3600) / 60) }}m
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
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-calendar-xmark text-5xl mb-3 opacity-20"></i>
                                <p>{{ __('attendance.no_records') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($attendances->hasPages())
            <div class="mt-6">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
