<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/icon1.svg') }}?v={{ config('app.version', '1.0') }}">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('images/logo/icon1.svg') }}?v={{ config('app.version', '1.0') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo/icon1.svg') }}?v={{ config('app.version', '1.0') }}">

    {{-- SEO Meta Tags --}}
    <title>@yield('title', 'Corewise - Smart Company Management')</title>
    <meta name="description" content="@yield('meta_description', 'Corewise - Intelligent Company Management System for modern businesses.')">
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', 'Corewise')">
    <meta property="og:description" content="@yield('meta_description', 'Intelligent Company Management System')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/logo/icon1.svg') }}">
    <meta property="og:locale" content="{{ app()->getLocale() }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title', 'Corewise')">
    <meta name="twitter:description" content="@yield('meta_description', 'Intelligent Company Management System')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Custom Scrollbar Styles --}}
    <style>
        /* For Webkit browsers (Chrome, Safari, Edge) */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #00838f;
            border-radius: 10px;
            transition: background 0.3s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #006064;
        }

        /* For Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: #00838f #f1f1f1;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-white border-r hidden md:block">
            <div class="p-4 flex items-center gap-3">
                <img src="{{ asset('images/logo/icon1.svg') }}" alt="Corewise Logo" class="w-10 h-10">
                <span class="font-bold text-xl">Corewise</span>
            </div>
            <nav class="px-2 space-y-1">
                @php
                    $layoutUser = Auth::user();
                    $layoutIsAdmin = $layoutUser?->hasRole(['admin', 'super-admin']) ?? false;
                    $layoutIsHr = !$layoutIsAdmin && ($layoutUser?->hasRole('hr') ?? false);
                    $layoutDashboardRoute = $layoutIsAdmin
                        ? route('dashboard.admin')
                        : ($layoutIsHr ? route('dashboard.hr') : route('dashboard'));
                    $layoutCandidatesRoute = $layoutIsAdmin
                        ? route('admin.candidates')
                        : route('hr.candidates');
                @endphp
                <a href="{{ $layoutDashboardRoute }}" class="block px-3 py-2 rounded hover:bg-gray-100">{{ __('dashboard.nav.dashboard') }}</a>
                <a href="{{ route('dashboard.jobs') }}" class="block px-3 py-2 rounded hover:bg-gray-100">{{ __('dashboard.nav.jobs') }}</a>
                @if($layoutIsHr || $layoutIsAdmin)
                <a href="{{ $layoutCandidatesRoute }}" class="block px-3 py-2 rounded hover:bg-gray-100">{{ __('dashboard.nav.candidates') }}</a>
                @endif
                <a href="{{ route('dashboard.chat') }}" class="block px-3 py-2 rounded hover:bg-gray-100">{{ __('dashboard.nav.chat') }}</a>
                <a href="{{ route('dashboard.settings') }}" class="block px-3 py-2 rounded hover:bg-gray-100">{{ __('dashboard.nav.settings') }}</a>
            </nav>
        </aside>

        {{-- Main --}}
        <main class="flex-1">
            {{-- Topbar --}}
            <header class="bg-white border-b">
                <div class="px-6 py-4 flex items-center justify-between">
                    <h1 class="text-lg font-semibold">@yield('page_title', __('dashboard.nav.dashboard'))</h1>
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="text-sm px-3 py-2 rounded bg-gray-900 text-white hover:opacity-90">{{ __('dashboard.nav.logout') }}</button>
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
    
    @include('components.ui.custom-modals')
</body>

</html>
