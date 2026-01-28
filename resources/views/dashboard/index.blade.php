@extends('layouts.dashboard')

@section('title', __('dashboard.title'))
@section('page_title', __('dashboard.welcome') . '، ' . Auth::user()->name)

@push('styles')
<style>
    /* Leave Badges */
    .badge-pink { background-color: #fce7f3; color: #db2777; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
    .badge-orange { background-color: #ffedd5; color: #ea580c; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
    .badge-purple { background-color: #f3e8ff; color: #9333ea; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
    .badge-teal { background-color: #ccfbf1; color: #0f766e; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }

    /* Calendar */
    .calendar-day {
        width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;
        border-radius: 50%; font-size: 0.85rem; cursor: pointer; color: #64748b;
        position: relative;
    }
    .calendar-day.active { background-color: #0f766e; color: white; }
    .calendar-day.has-event::after {
        content: ''; display: block; width: 4px; height: 4px; background: #ef4444; border-radius: 50%; position: absolute; bottom: 2px;
    }

    /* Quick Action Button */
    .quick-action-btn {
        background: white; border: 1px solid #e2e8f0; border-radius: 20px;
        padding: 16px; display: flex; align-items: center; justify-content: space-between;
        transition: all 0.2s; cursor: pointer;
    }
    .quick-action-btn:hover { border-color: #00cba9; transform: translateY(-2px); }

    /* Toggle Button Group */
    .toggle-group {
        background: white; padding: 4px; border-radius: 50px; display: inline-flex;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }
    .toggle-btn {
        padding: 8px 24px; border-radius: 50px; font-size: 0.9rem; font-weight: bold; transition: all 0.2s;
    }
    .toggle-btn.active { background: #1e293b; color: white; }
    .toggle-btn.inactive { background: transparent; color: #64748b; }
    .toggle-btn.inactive:hover { background: #f1f5f9; }
</style>
@endpush

@section('content')
    <!-- Toggle & Actions -->
    <div class="flex items-center gap-4 mb-8">
        <div class="toggle-group">
            <button class="toggle-btn active">{{ __('dashboard.dashboard') }}</button>
            <button class="toggle-btn inactive">{{ __('dashboard.performance') }}</button>
        </div>
        <button class="circle-btn"><i class="fa-solid fa-plus"></i></button>
        <button class="circle-btn"><i class="fa-solid fa-pen"></i></button>
    </div>

    <!-- DASHBOARD GRID LAYOUT -->
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 pb-8">

        <!-- COLUMN 1: Leave Balance, Quick Actions, Attendance -->
        <div class="xl:col-span-1 space-y-6 flex flex-col">

            <!-- Leave Balance -->
            <div class="dash-card relative">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-700">{{ __('dashboard.leave_balance') }}</h3>
                    <a href="#" class="text-xs font-bold text-teal-600 hover:underline">{{ __('dashboard.request_leave') }}</a>
                </div>

                <!-- Navigation Arrows -->
                <button class="absolute top-1/2 {{ app()->getLocale() == 'ar' ? '-right-3' : '-left-3' }} w-8 h-8 bg-white rounded-full shadow-md flex items-center justify-center text-gray-400 hover:text-teal-600 z-10">
                    <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i>
                </button>
                <button class="absolute top-1/2 {{ app()->getLocale() == 'ar' ? '-left-3' : '-right-3' }} w-8 h-8 bg-white rounded-full shadow-md flex items-center justify-center text-gray-400 hover:text-teal-600 z-10">
                    <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i>
                </button>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Sick -->
                    <div class="text-center p-2">
                        <div class="text-2xl mb-1">🤒</div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.sick_leave') }}</p>
                        <p class="font-bold text-gray-800 num-font text-sm">14.00<span class="text-gray-400 text-[10px]">/13.2</span></p>
                        <p class="text-[10px] text-gray-400">{{ __('dashboard.days') }}</p>
                    </div>
                    <!-- Annual -->
                    <div class="text-center p-2">
                        <div class="text-2xl mb-1">🌴</div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.annual_leave') }}</p>
                        <p class="font-bold text-gray-800 num-font text-sm">48.00<span class="text-gray-400 text-[10px]">/43.12</span></p>
                        <p class="text-[10px] text-gray-400">{{ __('dashboard.days') }}</p>
                    </div>
                    <!-- Ticket -->
                    <div class="text-center p-2 border-t border-gray-50 pt-4">
                        <div class="text-2xl mb-1">✈️</div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.travel_hours') }}</p>
                        <p class="font-bold text-gray-800 num-font text-sm">6.00<span class="text-gray-400 text-[10px]">/5.4</span></p>
                        <p class="text-[10px] text-gray-400">{{ __('dashboard.days') }}</p>
                    </div>
                    <!-- Personal -->
                    <div class="text-center p-2 border-t border-gray-50 pt-4">
                        <div class="text-2xl mb-1">🏠</div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.personal_leave') }}</p>
                        <p class="font-bold text-gray-800 num-font text-sm">16.00<span class="text-gray-400 text-[10px]">/12.03</span></p>
                        <p class="text-[10px] text-gray-400">{{ __('dashboard.days') }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-transparent">
                <h3 class="font-bold text-gray-700 mb-3 px-1">{{ __('dashboard.quick_actions') }}</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="quick-action-btn">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 mb-1">{{ __('dashboard.my_schedule') }}</span>
                            <span class="text-xs font-bold text-teal-600">{{ __('dashboard.view') }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gray-800 text-white flex items-center justify-center"><i class="fa-regular fa-calendar"></i></div>
                    </div>
                    <div class="quick-action-btn">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 mb-1">{{ __('dashboard.my_approvals') }}</span>
                            <span class="text-xs font-bold text-green-600">{{ __('dashboard.view') }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-white border border-gray-300 text-gray-800 flex items-center justify-center"><i class="fa-solid fa-check"></i></div>
                    </div>
                </div>
            </div>

            <!-- Attendance -->
            <div class="dash-card flex-1">
                <h3 class="font-bold text-gray-700 mb-4">{{ __('dashboard.todays_movements') }}</h3>
                <div class="space-y-4">
                    <!-- Check In -->
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <button class="bg-white border border-gray-200 text-gray-600 px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-50">{{ __('dashboard.check_out') }}</button>
                        <div class="text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}">
                            <p class="font-bold text-sm text-gray-800">{{ __('dashboard.check_in') }}</p>
                            <p class="text-[10px] text-teal-600 mt-1">{{ __('dashboard.check_in_time') }} <span class="num-font">08:00</span> {{ __('dashboard.am') }}</p>
                        </div>
                    </div>
                    <!-- Break -->
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <button class="bg-white border border-gray-200 text-gray-600 px-6 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-50">{{ __('dashboard.end') }}</button>
                        <div class="text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}">
                            <p class="font-bold text-sm text-gray-800">{{ __('dashboard.lunch') }}</p>
                            <p class="text-[10px] text-blue-600 mt-1">{{ __('dashboard.start') }} <span class="num-font">12:00</span> {{ __('dashboard.pm') }}</p>
                        </div>
                    </div>
                    <!-- Smoke -->
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <button class="bg-white border border-gray-200 text-gray-600 px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-50">{{ __('dashboard.start') }}</button>
                        <div class="text-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}">
                            <p class="font-bold text-sm text-gray-800">{{ __('dashboard.break') }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- COLUMN 2: Who is on Leave -->
        <div class="xl:col-span-2 space-y-6">

            <div class="dash-card h-full">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-700">{{ __('dashboard.who_in_out') }}</h3>
                </div>

                <div class="space-y-6">
                    <!-- User 1 -->
                    <div class="flex items-center justify-between">
                        <span class="badge-pink">{{ __('dashboard.on_leave') }}</span>
                        <div class="flex items-center gap-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                            <div>
                                <p class="font-bold text-sm text-gray-800">نور محمد</p>
                                <p class="text-[10px] text-gray-400 num-font">15 {{ __('dashboard.january') }} 2026 - 25 {{ __('dashboard.january') }} 2026</p>
                            </div>
                            <img src="https://i.pravatar.cc/150?img=5" class="w-10 h-10 rounded-full object-cover">
                        </div>
                    </div>

                    <!-- User 2 -->
                    <div class="flex items-center justify-between">
                        <span class="badge-orange">{{ __('dashboard.remote_work') }}</span>
                        <div class="flex items-center gap-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                            <div>
                                <p class="font-bold text-sm text-gray-800">سلمى الفارسي</p>
                                <p class="text-[10px] text-gray-400 num-font">13 {{ __('dashboard.january') }} 2026</p>
                            </div>
                            <img src="https://i.pravatar.cc/150?img=9" class="w-10 h-10 rounded-full object-cover">
                        </div>
                    </div>

                    <!-- User 3 -->
                    <div class="flex items-center justify-between">
                        <span class="badge-teal">{{ __('dashboard.remote_work') }}</span>
                        <div class="flex items-center gap-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                            <div>
                                <p class="font-bold text-sm text-gray-800">عمر السيد</p>
                                <p class="text-[10px] text-gray-400 num-font">07 {{ __('dashboard.january') }} 2026</p>
                            </div>
                            <img src="https://i.pravatar.cc/150?img=13" class="w-10 h-10 rounded-full object-cover">
                        </div>
                    </div>

                    <!-- User 4 -->
                    <div class="flex items-center justify-between">
                        <span class="badge-purple">{{ __('dashboard.sick_leave') }}</span>
                        <div class="flex items-center gap-3 text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                            <div>
                                <p class="font-bold text-sm text-gray-800">ليلى الزهراني</p>
                                <p class="text-[10px] text-gray-400 num-font">07 {{ __('dashboard.january') }} 2026</p>
                            </div>
                            <img src="https://i.pravatar.cc/150?img=32" class="w-10 h-10 rounded-full object-cover">
                        </div>
                    </div>
                </div>

                <!-- Birthdays -->
                <div class="mt-8 border-t border-gray-100 pt-6">
                    <h3 class="font-bold text-gray-700 mb-4">{{ __('dashboard.upcoming_birthdays') }}</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex gap-2">
                                <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center text-lg">🎂</div>
                                <div class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                                    <p class="text-[10px] font-bold text-gray-800">سلمى الفارسي</p>
                                    <p class="text-[9px] text-gray-400">{{ __('dashboard.today') }}</p>
                                </div>
                            </div>
                            <img src="https://i.pravatar.cc/150?img=9" class="w-8 h-8 rounded-full">
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex gap-2">
                                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center text-lg">🎁</div>
                                <div class="text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                                    <p class="text-[10px] font-bold text-gray-800">سارة القاضي</p>
                                    <p class="text-[9px] text-gray-400">{{ __('dashboard.this_week') }}</p>
                                </div>
                            </div>
                            <img src="https://i.pravatar.cc/150?img=20" class="w-8 h-8 rounded-full">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUMN 3: Calendar & Events -->
        <div class="xl:col-span-1 space-y-6">

            <!-- Calendar Card -->
            <div class="dash-card">
                <div class="flex justify-between items-center mb-4">
                    <button class="w-6 h-6 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-full">
                        <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-[10px]"></i>
                    </button>
                    <h3 class="font-bold text-gray-800 text-sm num-font">{{ __('dashboard.january') }} 2026</h3>
                    <button class="w-6 h-6 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-full">
                        <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-[10px]"></i>
                    </button>
                </div>

                <div class="grid grid-cols-7 text-center mb-2">
                    <span class="text-[10px] text-gray-400 font-bold">Su</span>
                    <span class="text-[10px] text-gray-400 font-bold">Sa</span>
                    <span class="text-[10px] text-gray-400 font-bold">Fr</span>
                    <span class="text-[10px] text-gray-400 font-bold">Th</span>
                    <span class="text-[10px] text-gray-400 font-bold">We</span>
                    <span class="text-[10px] text-gray-400 font-bold">Tu</span>
                    <span class="text-[10px] text-gray-400 font-bold">Mo</span>
                </div>

                <div class="grid grid-cols-7 gap-y-2 place-items-center num-font text-xs text-gray-600">
                    <span class="text-gray-300">28</span><span class="text-gray-300">29</span><span class="text-gray-300">30</span><span class="text-gray-300">31</span>
                    <span class="calendar-day">1</span><span class="calendar-day">2</span><span class="calendar-day">3</span>
                    <span class="calendar-day">4</span><span class="calendar-day">5</span><span class="calendar-day">6</span><span class="calendar-day">7</span><span class="calendar-day">8</span><span class="calendar-day">9</span><span class="calendar-day">10</span>
                    <span class="calendar-day">11</span><span class="calendar-day">12</span><span class="calendar-day">13</span><span class="calendar-day">14</span><span class="calendar-day">15</span><span class="calendar-day">16</span><span class="calendar-day">17</span>
                    <span class="calendar-day">18</span><span class="calendar-day">19</span><span class="calendar-day">20</span><span class="calendar-day">21</span><span class="calendar-day">22</span><span class="calendar-day">23</span><span class="calendar-day">24</span>
                    <span class="calendar-day">25</span><span class="calendar-day">26</span><span class="calendar-day">27</span><span class="calendar-day active">28</span><span class="calendar-day">29</span><span class="calendar-day">30</span><span class="calendar-day">31</span>
                </div>
            </div>

            <!-- Events -->
            <div class="dash-card flex-1">
                <h3 class="font-bold text-gray-700 mb-4">{{ __('dashboard.today') }}</h3>
                <div class="space-y-6 relative border-{{ app()->getLocale() == 'ar' ? 'r' : 'l' }}-2 border-gray-100 {{ app()->getLocale() == 'ar' ? 'mr-2 pr-4' : 'ml-2 pl-4' }}">

                    <!-- Event 1 -->
                    <div class="relative">
                        <div class="absolute top-1.5 {{ app()->getLocale() == 'ar' ? '-right-[21px]' : '-left-[21px]' }} w-3 h-3 bg-teal-600 rounded-full border-2 border-white ring-1 ring-gray-100"></div>
                        <p class="font-bold text-sm text-gray-800">{{ __('dashboard.meeting_1') }}</p>
                        <p class="text-[10px] text-gray-400 num-font mt-1">08:30 {{ __('dashboard.am') }} - 09:15 {{ __('dashboard.am') }}</p>
                    </div>

                    <!-- Event 2 -->
                    <div class="relative">
                        <div class="absolute top-1.5 {{ app()->getLocale() == 'ar' ? '-right-[21px]' : '-left-[21px]' }} w-3 h-3 bg-green-400 rounded-full border-2 border-white ring-1 ring-gray-100"></div>
                        <p class="font-bold text-sm text-gray-800">{{ __('dashboard.meeting_2') }}</p>
                        <p class="text-[10px] text-gray-400 num-font mt-1">10:30 {{ __('dashboard.am') }} - 11:15 {{ __('dashboard.am') }}</p>
                    </div>

                    <!-- Event 3 -->
                    <div class="relative">
                        <div class="absolute top-1.5 {{ app()->getLocale() == 'ar' ? '-right-[21px]' : '-left-[21px]' }} w-3 h-3 bg-purple-400 rounded-full border-2 border-white ring-1 ring-gray-100"></div>
                        <p class="font-bold text-sm text-gray-800">{{ __('dashboard.meeting_3') }}</p>
                        <p class="text-[10px] text-gray-400 num-font mt-1">12:30 {{ __('dashboard.pm') }} - 01:00 {{ __('dashboard.pm') }}</p>
                    </div>

                    <!-- Event 4 -->
                    <div class="relative">
                        <div class="absolute top-1.5 {{ app()->getLocale() == 'ar' ? '-right-[21px]' : '-left-[21px]' }} w-3 h-3 bg-orange-400 rounded-full border-2 border-white ring-1 ring-gray-100"></div>
                        <p class="font-bold text-sm text-gray-800">{{ __('dashboard.meeting_4') }}</p>
                        <p class="text-[10px] text-gray-400 num-font mt-1">03:30 {{ __('dashboard.pm') }} - 04:00 {{ __('dashboard.pm') }}</p>
                    </div>

                </div>
            </div>

        </div>

    </div>
@endsection
