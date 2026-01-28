<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Genie - {{ __('dashboard.title') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --color-bg-body: #f3f6fc;
            --color-card-bg: #ffffff;
            --color-text-main: #1e293b;
            --color-text-sub: #64748b;
            --color-active: #1e293b;
            --color-accent: #00cba9;
        }
        
        body {
            font-family: 'Almarai', sans-serif;
            background-color: var(--color-bg-body);
            color: var(--color-text-main);
        }
        
        .num-font { font-family: 'Inter', sans-serif; }
        
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        
        .sidebar-item {
            width: 45px; height: 45px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 12px;
            color: #64748b;
            margin-bottom: 12px;
            transition: all 0.2s;
            font-size: 1.2rem;
        }
        
        .sidebar-item:hover { color: var(--color-active); background: #e2e8f0; }
        
        .sidebar-item.active {
            background-color: var(--color-active);
            color: white;
            box-shadow: 0 4px 12px rgba(30, 41, 59, 0.2);
        }
        
        .dash-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.01);
            border: 1px solid #ffffff;
        }
        
        .badge-pink { background-color: #fce7f3; color: #db2777; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
        .badge-orange { background-color: #ffedd5; color: #ea580c; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
        .badge-purple { background-color: #f3e8ff; color: #9333ea; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
        .badge-teal { background-color: #ccfbf1; color: #0f766e; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; }
        
        .calendar-day {
            width: 30px; height: 30px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
            font-size: 0.85rem;
            cursor: pointer;
            color: #64748b;
        }
        
        .calendar-day.active { background-color: #0f766e; color: white; }
        
        .calendar-day.has-event::after {
            content: '';
            display: block;
            width: 4px; height: 4px;
            background: #ef4444;
            border-radius: 50%;
            position: absolute;
            bottom: 2px;
        }
        
        .quick-action-btn {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s;
            cursor: pointer;
        }
        
        .quick-action-btn:hover { border-color: var(--color-accent); transform: translateY(-2px); }
        
        .toggle-group {
            background: white;
            padding: 4px;
            border-radius: 50px;
            display: inline-flex;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        
        .toggle-btn {
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: bold;
            transition: all 0.2s;
        }
        
        .toggle-btn.active { background: var(--color-active); color: white; }
        .toggle-btn.inactive { background: transparent; color: #64748b; }
        .toggle-btn.inactive:hover { background: #f1f5f9; }
        
        .circle-btn {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: 0.2s;
        }
        
        .circle-btn:hover { color: var(--color-active); transform: scale(1.05); }
    </style>
</head>
<body class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : 'flex-row' }} h-screen overflow-hidden">

<!-- SIDEBAR -->
<aside class="w-20 bg-[#f3f6fc] flex flex-col items-center py-6 shrink-0 z-20">
    <!-- Brand Icon -->
    <div class="mb-8">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-teal-500 to-teal-400 flex items-center justify-center text-white font-bold text-xl shadow-md">
            <i class="fa-solid fa-layer-group"></i>
        </div>
    </div>
    
    <!-- Menu -->
    <nav class="flex-1 flex flex-col items-center gap-1 w-full">
        <a href="{{ route('dashboard') }}" class="sidebar-item active" title="{{ __('dashboard.dashboard') }}">
            <i class="fa-solid fa-table-columns"></i>
        </a>
        <a href="#" class="sidebar-item" title="{{ __('dashboard.tasks') }}">
            <i class="fa-solid fa-list-check"></i>
        </a>
        <a href="#" class="sidebar-item" title="{{ __('dashboard.employees') }}">
            <i class="fa-regular fa-user"></i>
        </a>
        <a href="#" class="sidebar-item" title="{{ __('dashboard.payroll') }}">
            <i class="fa-solid fa-wallet"></i>
        </a>
        <a href="#" class="sidebar-item" title="{{ __('dashboard.attendance') }}">
            <i class="fa-regular fa-clock"></i>
        </a>
        <a href="{{ route('documents.index') }}" class="sidebar-item" title="{{ __('dashboard.documents') }}">
            <i class="fa-regular fa-folder"></i>
        </a>
        <a href="#" class="sidebar-item" title="{{ __('dashboard.reports') }}">
            <i class="fa-solid fa-chart-pie"></i>
        </a>
    </nav>
    
    <!-- Bottom Actions -->
    <div class="mt-auto flex flex-col items-center gap-2">
        <a href="#" class="sidebar-item">
            <i class="fa-regular fa-circle-question"></i>
        </a>
        <a href="{{ route('settings.index') }}" class="sidebar-item">
            <i class="fa-solid fa-gear"></i>
        </a>
    </div>
</aside>

<!-- MAIN CONTENT -->
<main class="flex-1 flex flex-col h-screen overflow-y-auto px-6 py-6 scroll-smooth">
    
    <!-- HEADER -->
    <header class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-6 mb-8">
        <!-- Welcome & Toggles -->
        <div class="flex flex-col gap-4">
            <h1 class="text-3xl font-bold text-gray-800">{{ __('dashboard.welcome') }}، {{ Auth::user()->name }}</h1>
            <div class="flex items-center gap-4">
                <!-- Toggle Switch -->
                <div class="toggle-group">
                    <button class="toggle-btn active">{{ __('dashboard.dashboard') }}</button>
                    <button class="toggle-btn inactive">{{ __('dashboard.performance') }}</button>
                </div>
                <!-- Action Buttons -->
                <button class="circle-btn">
                    <i class="fa-solid fa-plus"></i>
                </button>
                <button class="circle-btn">
                    <i class="fa-solid fa-pen"></i>
                </button>
            </div>
        </div>
        
        <!-- Top Bar Actions -->
        <div class="flex items-center gap-4 w-full xl:w-auto flex-wrap">
            <!-- Search -->
            <div class="relative flex-1 xl:w-80">
                <input type="text" placeholder="{{ __('dashboard.search') }}..." class="w-full bg-white border-none rounded-full py-3 px-5 {{ app()->getLocale() == 'ar' ? 'pr-10' : 'pl-10' }} shadow-sm text-sm focus:ring-2 focus:ring-teal-100 outline-none placeholder-gray-400">
                <i class="fa-solid fa-magnifying-glass absolute top-3.5 {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} text-gray-400"></i>
            </div>
            
            <!-- Company -->
            <div class="bg-white rounded-full px-4 py-2 flex items-center gap-2 shadow-sm cursor-pointer hover:bg-gray-50">
                <div class="w-6 h-6 rounded-full bg-[#00838f] text-white flex items-center justify-center text-[10px]">
                    <i class="fa-solid fa-building"></i>
                </div>
                <span class="text-sm font-bold text-gray-600">HR Genie</span>
            </div>
            
            <!-- Branch -->
            <div class="bg-white rounded-full px-4 py-2 flex items-center gap-2 shadow-sm cursor-pointer hover:bg-gray-50">
                <span class="text-sm font-bold text-gray-600">{{ __('dashboard.branch') }}</span>
                <i class="fa-solid fa-chevron-down text-xs text-gray-400"></i>
            </div>
            
            <!-- Notification -->
            <button class="circle-btn relative">
                <i class="fa-regular fa-bell"></i>
                <span class="absolute top-0 {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} w-3 h-3 bg-red-500 rounded-full border-2 border-white"></span>
            </button>
            
            <!-- Grid Menu -->
            <button class="circle-btn">
                <i class="fa-solid fa-grip"></i>
            </button>
            
            <!-- Profile -->
            <a href="{{ route('profile.index') }}">
                <img src="{{ Auth::user()->avatar_url }}" class="w-10 h-10 rounded-full border-2 border-white shadow-md cursor-pointer">
            </a>
        </div>
    </header>

    <!-- DASHBOARD GRID -->
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 pb-8">
        
        <!-- COLUMN 1: Leave Balance & Quick Actions & Attendance -->
        <div class="xl:col-span-1 space-y-6 flex flex-col">
            
            <!-- Leave Balance -->
            <div class="dash-card relative">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-700">{{ __('dashboard.leave_balance') }}</h3>
                    <a href="#" class="text-xs font-bold text-teal-600 hover:underline">{{ __('dashboard.request_leave') }}</a>
                </div>
                
                <!-- Navigation Arrows -->
                <button class="absolute top-1/2 {{ app()->getLocale() == 'ar' ? '-left-3' : '-right-3' }} w-8 h-8 bg-white rounded-full shadow-md flex items-center justify-center text-gray-400 hover:text-teal-600 z-10">
                    <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i>
                </button>
                <button class="absolute top-1/2 {{ app()->getLocale() == 'ar' ? '-right-3' : '-left-3' }} w-8 h-8 bg-white rounded-full shadow-md flex items-center justify-center text-gray-400 hover:text-teal-600 z-10">
                    <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"></i>
                </button>
                
                <div class="grid grid-cols-2 gap-4">
                    <!-- Sick -->
                    <div class="text-center p-2">
                        <div class="text-2xl mb-1">🤒</div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.sick_leave') }}</p>
                        <p class="font-bold text-gray-800 num-font text-sm">14.00<span class="text-gray-400 text-[10px]">/13.2</span></p>
                        <p class="text-[10px] text-gray-400">{{ __('dashboard.day') }}</p>
                    </div>
                    
                    <!-- Annual -->
                    <div class="text-center p-2">
                        <div class="text-2xl mb-1">🌴</div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.annual_leave') }}</p>
                        <p class="font-bold text-gray-800 num-font text-sm">{{ Auth::user()->vacation_balance ?? 21 }}<span class="text-gray-400 text-[10px]">/43.12</span></p>
                        <p class="text-[10px] text-gray-400">{{ __('dashboard.day') }}</p>
                    </div>
                    
                    <!-- Ticket -->
                    <div class="text-center p-2 border-t border-gray-50 pt-4">
                        <div class="text-2xl mb-1">✈️</div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.travel_hours') }}</p>
                        <p class="font-bold text-gray-800 num-font text-sm">6.00<span class="text-gray-400 text-[10px]">/5.4</span></p>
                        <p class="text-[10px] text-gray-400">{{ __('dashboard.day') }}</p>
                    </div>
                    
                    <!-- Personal -->
                    <div class="text-center p-2 border-t border-gray-50 pt-4">
                        <div class="text-2xl mb-1">🏠</div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.personal_leave') }}</p>
                        <p class="font-bold text-gray-800 num-font text-sm">16.00<span class="text-gray-400 text-[10px]">/12.03</span></p>
                        <p class="text-[10px] text-gray-400">{{ __('dashboard.day') }}</p>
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
                        <div class="w-8 h-8 rounded-full bg-gray-800 text-white flex items-center justify-center">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                    </div>
                    
                    <div class="quick-action-btn">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-500 mb-1">{{ __('dashboard.my_approvals') }}</span>
                            <span class="text-xs font-bold text-green-600">{{ __('dashboard.view') }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-white border border-gray-300 text-gray-800 flex items-center justify-center">
                            <i class="fa-solid fa-check"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Attendance -->
            <div class="dash-card flex-1">
                <h3 class="font-bold text-gray-700 mb-4">{{ __('dashboard.todays_movements') }}</h3>
                <div class="space-y-4">
                    <!-- Check In -->
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <button class="bg-white border border-gray-200 text-gray-600 px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-50">
                            {{ __('dashboard.check_out') }}
                        </button>
                        <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                            <p class="font-bold text-sm text-gray-800">{{ __('dashboard.check_in') }}</p>
                            <p class="text-[10px] text-teal-600 mt-1">{{ __('dashboard.check_in_time') }} <span class="num-font">08:00</span> {{ __('dashboard.am') }}</p>
                        </div>
                    </div>
                    
                    <!-- Break -->
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <button class="bg-white border border-gray-200 text-gray-600 px-6 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-50">
                            {{ __('dashboard.end') }}
                        </button>
                        <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                            <p class="font-bold text-sm text-gray-800">{{ __('dashboard.lunch') }}</p>
                            <p class="text-[10px] text-blue-600 mt-1">{{ __('dashboard.start') }} <span class="num-font">12:00</span> {{ __('dashboard.pm') }}</p>
                        </div>
                    </div>
                    
                    <!-- Smoke -->
                    <div class="bg-white border border-gray-100 rounded-xl p-4 flex items-center justify-between shadow-sm">
                        <div class="flex gap-2">
                            <button class="bg-white border border-gray-200 text-gray-600 px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-50">
                                {{ __('dashboard.start') }}
                            </button>
                        </div>
                        <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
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
                    @for($i = 0; $i < 5; $i++)
                    <div class="flex items-center justify-between">
                        <span class="badge-{{ ['pink', 'orange', 'pink', 'teal', 'purple'][$i] }}">
                            {{ __('dashboard.on_leave') }}
                        </span>
                        <div class="flex items-center gap-3 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                            <div>
                                <p class="font-bold text-sm text-gray-800">{{ __('dashboard.user_name') }} {{ $i + 1 }}</p>
                                <p class="text-[10px] text-gray-400 num-font">15 {{ __('dashboard.january') }} 2026 - 25 {{ __('dashboard.january') }} 2026</p>
                            </div>
                            <img src="https://ui-avatars.com/api/?name=User+{{ $i }}&background=00838f&color=fff" class="w-10 h-10 rounded-full object-cover">
                        </div>
                    </div>
                    @endfor
                </div>
                
                <!-- Birthdays -->
                <div class="mt-8 border-t border-gray-100 pt-6">
                    <h3 class="font-bold text-gray-700 mb-4">{{ __('dashboard.upcoming_birthdays') }}</h3>
                    <div class="space-y-4">
                        @for($i = 0; $i < 2; $i++)
                        <div class="flex items-center justify-between">
                            <div class="flex gap-2">
                                <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center text-lg">
                                    {{ $i == 0 ? '🎂' : '🎁' }}
                                </div>
                                <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                                    <p class="text-[10px] font-bold text-gray-800">{{ __('dashboard.user_name') }} {{ $i + 1 }}</p>
                                    <p class="text-[9px] text-gray-400">{{ __('dashboard.today') }}</p>
                                </div>
                            </div>
                            <img src="https://ui-avatars.com/api/?name=User+{{ $i }}&background=00838f&color=fff" class="w-8 h-8 rounded-full">
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
        
        <!-- COLUMN 3: Calendar & Events -->
        <div class="xl:col-span-1 space-y-6">
            <!-- Calendar -->
            <div class="dash-card">
                <div class="flex justify-between items-center mb-4">
                    <button class="w-6 h-6 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-full">
                        <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-[10px]"></i>
                    </button>
                    <h3 class="font-bold text-gray-800 text-sm num-font">{{ now()->format('F Y') }}</h3>
                    <button class="w-6 h-6 flex items-center justify-center text-gray-400 hover:bg-gray-100 rounded-full">
                        <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-[10px]"></i>
                    </button>
                </div>
                
                <div class="grid grid-cols-7 text-center mb-2">
                    @foreach(['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'] as $day)
                    <span class="text-[10px] text-gray-400 font-bold">{{ $day }}</span>
                    @endforeach
                </div>
                
                <div class="grid grid-cols-7 gap-y-2 place-items-center num-font text-xs text-gray-600">
                    @for($i = 1; $i <= 31; $i++)
                    <span class="calendar-day {{ $i == 9 ? 'active' : '' }} {{ in_array($i, [13, 23]) ? 'has-event' : '' }}">
                        {{ $i }}
                    </span>
                    @endfor
                </div>
            </div>
            
            <!-- Events -->
            <div class="dash-card flex-1">
                <h3 class="font-bold text-gray-700 mb-4 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">{{ __('dashboard.today') }}</h3>
                <div class="space-y-6 relative border-{{ app()->getLocale() == 'ar' ? 'r' : 'l' }}-2 border-gray-100 {{ app()->getLocale() == 'ar' ? 'mr-2 pr-4' : 'ml-2 pl-4' }}">
                    @foreach([
                        ['time' => '08:30 - 09:15', 'title' => __('dashboard.meeting_1'), 'color' => 'teal'],
                        ['time' => '10:30 - 11:15', 'title' => __('dashboard.meeting_2'), 'color' => 'green'],
                        ['time' => '12:30 - 01:00', 'title' => __('dashboard.meeting_3'), 'color' => 'purple'],
                        ['time' => '03:30 - 04:00', 'title' => __('dashboard.meeting_4'), 'color' => 'orange'],
                    ] as $event)
                    <div class="relative">
                        <div class="absolute top-1.5 {{ app()->getLocale() == 'ar' ? '-right-[21px]' : '-left-[21px]' }} w-3 h-3 bg-{{ $event['color'] }}-600 rounded-full border-2 border-white ring-1 ring-gray-100"></div>
                        <p class="font-bold text-sm text-gray-800">{{ $event['title'] }}</p>
                        <p class="text-[10px] text-gray-400 num-font mt-1">{{ $event['time'] }} {{ __('dashboard.am') }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        
    </div>
    
</main>

</body>
</html>
