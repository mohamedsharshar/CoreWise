<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('dashboard.title') }} - HR Genie</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Almarai', sans-serif;
            background: linear-gradient(135deg, #E7E9F8 0%, #F0E6F0 50%, #E6EBF5 100%);
        }
        .num-font { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body class="min-h-screen">

    {{-- NEW DASHBOARD DESIGN 2026 --}}
    
    {{-- Include Navbar --}}
    @include('components.navbar')

    <div class="max-w-[1400px] mx-auto px-4 py-6">
        
        {{-- Top Section: Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            
            {{-- Annual Leave Card --}}
            <div class="glass-card rounded-2xl p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.annual_leave') }}</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-bold text-gray-800 num-font">{{ Auth::user()->vacation_balance ?? 21 }}</span>
                            <span class="text-sm text-gray-400">{{ __('dashboard.days') }}</span>
                        </div>
                    </div>
                    <div class="text-2xl">😊</div>
                </div>
                <div class="flex items-center gap-2 text-xs text-gray-400">
                    <i class="fa-solid fa-arrow-up text-green-500"></i>
                    <span class="num-font">48.00</span>
                </div>
            </div>

            {{-- Sick Leave Card --}}
            <div class="glass-card rounded-2xl p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.sick_leave') }}</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-bold text-gray-800 num-font">43.12</span>
                            <span class="text-sm text-gray-400">{{ __('dashboard.days') }}</span>
                        </div>
                    </div>
                    <div class="text-2xl">🤒</div>
                </div>
                <div class="flex items-center gap-2 text-xs text-gray-400">
                    <i class="fa-solid fa-arrow-down text-red-500"></i>
                    <span class="num-font">16.00</span>
                </div>
            </div>

            {{-- Personal Leave Card --}}
            <div class="glass-card rounded-2xl p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.personal_leave') }}</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-bold text-gray-800 num-font">5.4</span>
                            <span class="text-sm text-gray-400">{{ __('dashboard.days') }}</span>
                        </div>
                    </div>
                    <div class="text-2xl">✈️</div>
                </div>
                <div class="text-xs text-gray-400">{{ __('dashboard.travel_hours') }}</div>
            </div>

            {{-- Work Hours Card --}}
            <div class="glass-card rounded-2xl p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">{{ __('dashboard.work_hours') }}</p>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-bold text-gray-800 num-font">12.03</span>
                            <span class="text-sm text-gray-400">{{ __('dashboard.hours') }}</span>
                        </div>
                    </div>
                    <div class="text-2xl">🏢</div>
                </div>
                <div class="flex items-center gap-2 text-xs text-gray-400">
                    <i class="fa-solid fa-arrow-down text-red-500"></i>
                    <span class="num-font">16.00</span>
                </div>
            </div>

        </div>

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            {{-- Left Column: Calendar + Who's Out + Birthdays --}}
            <div class="lg:col-span-4 space-y-6">
                
                {{-- Calendar Card --}}
                <div class="glass-card rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <button class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                            <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-gray-600"></i>
                        </button>
                        <h3 class="font-bold text-gray-800">October 2026</h3>
                        <button class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                            <i class="fa-solid fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} text-gray-600"></i>
                        </button>
                    </div>
                    
                    {{-- Calendar Grid --}}
                    <div class="grid grid-cols-7 gap-2 text-center text-sm">
                        <div class="text-gray-400 font-semibold py-2">Mo</div>
                        <div class="text-gray-400 font-semibold py-2">Tu</div>
                        <div class="text-gray-400 font-semibold py-2">We</div>
                        <div class="text-gray-400 font-semibold py-2">Th</div>
                        <div class="text-gray-400 font-semibold py-2">Fr</div>
                        <div class="text-gray-400 font-semibold py-2">Sa</div>
                        <div class="text-gray-400 font-semibold py-2">Su</div>
                        
                        @for($i = 1; $i <= 31; $i++)
                            <div class="py-2 rounded-lg hover:bg-gray-100 cursor-pointer {{ $i == 9 ? 'bg-[#00838f] text-white font-bold' : 'text-gray-700' }}">
                                {{ $i }}
                            </div>
                        @endfor
                    </div>
                </div>

                {{-- Who's Out Card --}}
                <div class="glass-card rounded-2xl p-5 shadow-sm">
                    <h3 class="font-bold text-gray-800 mb-4">{{ __('dashboard.whos_out') }}</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-semibold text-gray-700">{{ __('dashboard.remote_work') }}</span>
                            <span class="text-xs text-gray-500">{{ __('dashboard.today') }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-semibold text-gray-700">{{ __('dashboard.on_leave') }}</span>
                            <span class="text-xs text-gray-500">{{ __('dashboard.today') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Upcoming Birthdays --}}
                <div class="glass-card rounded-2xl p-5 shadow-sm">
                    <h3 class="font-bold text-gray-800 mb-4">{{ __('dashboard.upcoming_birthdays') }}</h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="text-3xl">🎂</div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">{{ __('dashboard.no_birthdays') }}</p>
                                <p class="text-xs text-gray-400">{{ __('dashboard.this_week') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Middle Column: Who's In/Out List --}}
            <div class="lg:col-span-4">
                <div class="glass-card rounded-2xl p-5 shadow-sm h-full">
                    <h3 class="font-bold text-gray-800 mb-4">{{ __('dashboard.who_in_out') }}</h3>
                    <div class="space-y-3">
                        @for($i = 0; $i < 5; $i++)
                        <div class="flex items-center gap-3 p-3 hover:bg-gray-50 rounded-lg transition">
                            <img src="https://ui-avatars.com/api/?name=User+{{ $i }}&background=00838f&color=fff" class="w-10 h-10 rounded-full">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-700">User Name {{ $i }}</p>
                                <p class="text-xs text-gray-400">Position</p>
                            </div>
                            <span class="px-3 py-1 bg-pink-100 text-pink-600 text-xs rounded-full font-semibold">
                                {{ __('dashboard.on_leave') }}
                            </span>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- Right Column: Today's Movements + Quick Actions --}}
            <div class="lg:col-span-4 space-y-6">
                
                {{-- Today's Movements --}}
                <div class="glass-card rounded-2xl p-5 shadow-sm">
                    <h3 class="font-bold text-gray-800 mb-4">{{ __('dashboard.todays_movements') }}</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">{{ __('dashboard.check_in') }}</span>
                                <button class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">
                                    {{ __('dashboard.check_in') }}
                                </button>
                            </div>
                            <p class="text-xs text-gray-400">{{ __('dashboard.check_in_time') }}: <span class="num-font">08:00</span></p>
                        </div>
                        
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">{{ __('dashboard.lunch') }}</span>
                                <button class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">
                                    {{ __('dashboard.start') }}
                                </button>
                            </div>
                            <p class="text-xs text-gray-400">{{ __('dashboard.lunch_time') }}: <span class="num-font">12:00 - 13:00</span></p>
                        </div>
                        
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold text-gray-700">{{ __('dashboard.check_out') }}</span>
                                <button class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">
                                    {{ __('dashboard.check_out') }}
                                </button>
                            </div>
                            <p class="text-xs text-gray-400">{{ __('dashboard.check_out_time') }}: <span class="num-font">17:00</span></p>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="glass-card rounded-2xl p-5 shadow-sm">
                    <h3 class="font-bold text-gray-800 mb-4">{{ __('dashboard.quick_actions') }}</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('profile.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl hover:bg-[#e0f2f1] transition">
                            <div class="w-12 h-12 rounded-full bg-[#00838f]/10 flex items-center justify-center">
                                <i class="fa-solid fa-user text-[#00838f] text-xl"></i>
                            </div>
                            <span class="text-xs font-semibold text-gray-700 text-center">{{ __('dashboard.profile') }}</span>
                        </a>
                        
                        <a href="{{ route('documents.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl hover:bg-[#e0f2f1] transition">
                            <div class="w-12 h-12 rounded-full bg-[#00838f]/10 flex items-center justify-center">
                                <i class="fa-solid fa-folder-open text-[#00838f] text-xl"></i>
                            </div>
                            <span class="text-xs font-semibold text-gray-700 text-center">{{ __('dashboard.documents') }}</span>
                        </a>
                        
                        <a href="{{ route('settings.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl hover:bg-[#e0f2f1] transition">
                            <div class="w-12 h-12 rounded-full bg-[#00838f]/10 flex items-center justify-center">
                                <i class="fa-solid fa-gear text-[#00838f] text-xl"></i>
                            </div>
                            <span class="text-xs font-semibold text-gray-700 text-center">{{ __('dashboard.settings') }}</span>
                        </a>
                        
                        <a href="{{ route('chat.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl hover:bg-[#e0f2f1] transition">
                            <div class="w-12 h-12 rounded-full bg-[#00838f]/10 flex items-center justify-center">
                                <i class="fa-solid fa-comments text-[#00838f] text-xl"></i>
                            </div>
                            <span class="text-xs font-semibold text-gray-700 text-center">{{ __('dashboard.chat') }}</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>

</body>
</html>
