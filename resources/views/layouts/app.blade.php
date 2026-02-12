<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <title>@yield('title', 'HR Genie')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-white border-r hidden md:block">
            <div class="p-4 flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="HR Genie Logo" class="w-10 h-10">
                <span class="font-bold text-xl">HR Genie</span>
            </div>
            <nav class="px-2 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Dashboard</a>
                <a href="{{ route('dashboard.jobs') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Jobs</a>
                <a href="{{ route('dashboard.candidates') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Candidates</a>
                <a href="{{ route('dashboard.chat') }}" class="block px-3 py-2 rounded hover:bg-gray-100">HR Chat</a>
                <a href="{{ route('dashboard.settings') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Settings</a>
            </nav>
        </aside>

        {{-- Main --}}
        <main class="flex-1">
            {{-- Topbar --}}
            <header class="bg-white border-b">
                <div class="px-6 py-4 flex items-center justify-between">
                    <h1 class="text-lg font-semibold">@yield('page_title', 'Dashboard')</h1>
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="text-sm px-3 py-2 rounded bg-gray-900 text-white hover:opacity-90">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <section class="p-6">
                @yield('content')
            </section>
        </main>
    </div>
    @livewireScripts
</body>
</html>
