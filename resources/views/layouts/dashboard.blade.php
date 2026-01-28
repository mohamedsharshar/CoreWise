<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - HR Genie</title>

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
        .sidebar-link {
            @apply flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-[#e0f2f1] hover:text-[#00838f] transition-all;
        }
        .sidebar-link.active {
            @apply bg-[#00838f] text-white shadow-lg;
        }
        .sidebar-link.active i {
            @apply text-white;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-20 lg:w-64 bg-white/90 backdrop-blur-md border-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} border-gray-200 fixed h-screen z-40 flex flex-col">

            {{-- Logo --}}
            <div class="p-4 lg:p-6 border-b border-gray-100">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img src="/images/Hrgenie.svg" alt="HR Genie" class="h-10 w-10">
                    <span class="hidden lg:block text-xl font-bold text-[#00838f]">HR Genie</span>
                </a>
            </div>

            {{-- User Info --}}
            <div class="p-4 border-b border-gray-100 hidden lg:block">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#00838f] to-[#006064] flex items-center justify-center text-white font-bold shadow-md">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="absolute bottom-0 {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->job_title ?? __('dashboard.employee') }}</p>
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-grid-2 text-lg w-6 text-center {{ request()->routeIs('dashboard') ? '' : 'text-[#00838f]' }}"></i>
                    <span class="hidden lg:block font-semibold">{{ __('dashboard.nav.dashboard') }}</span>
                </a>

                <a href="{{ route('dashboard.jobs') }}" class="sidebar-link {{ request()->routeIs('dashboard.jobs*') ? 'active' : '' }}">
                    <i class="fa-solid fa-briefcase text-lg w-6 text-center {{ request()->routeIs('dashboard.jobs*') ? '' : 'text-[#00838f]' }}"></i>
                    <span class="hidden lg:block font-semibold">{{ __('dashboard.nav.jobs') }}</span>
                </a>

                <a href="{{ route('dashboard.candidates') }}" class="sidebar-link {{ request()->routeIs('dashboard.candidates*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users text-lg w-6 text-center {{ request()->routeIs('dashboard.candidates*') ? '' : 'text-[#00838f]' }}"></i>
                    <span class="hidden lg:block font-semibold">{{ __('dashboard.nav.candidates') }}</span>
                </a>

                <a href="{{ route('dashboard.documents') }}" class="sidebar-link {{ request()->routeIs('dashboard.documents*') ? 'active' : '' }}">
                    <i class="fa-solid fa-folder-open text-lg w-6 text-center {{ request()->routeIs('dashboard.documents*') ? '' : 'text-[#00838f]' }}"></i>
                    <span class="hidden lg:block font-semibold">{{ __('dashboard.nav.documents') }}</span>
                </a>

                <a href="{{ route('dashboard.chat') }}" class="sidebar-link {{ request()->routeIs('dashboard.chat*') ? 'active' : '' }}">
                    <i class="fa-solid fa-comments text-lg w-6 text-center {{ request()->routeIs('dashboard.chat*') ? '' : 'text-[#00838f]' }}"></i>
                    <span class="hidden lg:block font-semibold">{{ __('dashboard.nav.chat') }}</span>
                </a>

                <div class="pt-4 border-t border-gray-100 mt-4">
                    <a href="{{ route('profile.index') }}" class="sidebar-link {{ request()->routeIs('profile*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user text-lg w-6 text-center {{ request()->routeIs('profile*') ? '' : 'text-[#00838f]' }}"></i>
                        <span class="hidden lg:block font-semibold">{{ __('dashboard.nav.profile') }}</span>
                    </a>

                    <a href="{{ route('dashboard.settings') }}" class="sidebar-link {{ request()->routeIs('dashboard.settings*') ? 'active' : '' }}">
                        <i class="fa-solid fa-gear text-lg w-6 text-center {{ request()->routeIs('dashboard.settings*') ? '' : 'text-[#00838f]' }}"></i>
                        <span class="hidden lg:block font-semibold">{{ __('dashboard.nav.settings') }}</span>
                    </a>
                </div>
            </nav>

            {{-- Logout --}}
            <div class="p-4 border-t border-gray-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link w-full text-red-500 hover:bg-red-50 hover:text-red-600">
                        <i class="fa-solid fa-right-from-bracket text-lg w-6 text-center"></i>
                        <span class="hidden lg:block font-semibold">{{ __('dashboard.nav.logout') }}</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 {{ app()->getLocale() == 'ar' ? 'mr-20 lg:mr-64' : 'ml-20 lg:ml-64' }}">

            {{-- Top Bar --}}
            <header class="bg-white/80 backdrop-blur-md border-b border-gray-200 px-6 py-4 sticky top-0 z-30">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <h1 class="text-xl font-bold text-gray-800">@yield('page_title', __('dashboard.nav.dashboard'))</h1>
                    </div>

                    <div class="flex items-center gap-4">
                        {{-- Search --}}
                        <div class="hidden md:flex items-center gap-2 bg-gray-100 rounded-full px-4 py-2">
                            <i class="fa-solid fa-search text-gray-400"></i>
                            <input type="text" placeholder="{{ __('dashboard.search') }}" class="bg-transparent border-none outline-none text-sm w-48">
                        </div>

                        {{-- Notifications --}}
                        <button class="relative w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center">
                            <i class="fa-solid fa-bell text-gray-600"></i>
                            <span class="absolute top-1 {{ app()->getLocale() == 'ar' ? 'left-1' : 'right-1' }} w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                        </button>

                        {{-- Language Switcher --}}
                        <div class="relative group">
                            <button class="w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center">
                                <i class="fa-solid fa-globe text-gray-600"></i>
                            </button>
                            <div class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-32 bg-white rounded-xl shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="{{ route('locale.switch', 'ar') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 {{ app()->getLocale() == 'ar' ? 'text-[#00838f] font-bold' : '' }}">العربية</a>
                                <a href="{{ route('locale.switch', 'en') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 {{ app()->getLocale() == 'en' ? 'text-[#00838f] font-bold' : '' }}">English</a>
                                <a href="{{ route('locale.switch', 'fr') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 {{ app()->getLocale() == 'fr' ? 'text-[#00838f] font-bold' : '' }}">Français</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <div class="p-6">
                @yield('content')
            </div>

        </main>

    </div>

    @stack('scripts')
</body>
</html>
