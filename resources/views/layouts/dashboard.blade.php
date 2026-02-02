<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - HR Genie</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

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

        /* RTL Support */
        [dir="rtl"] {
            text-align: right;
        }
        [dir="ltr"] {
            text-align: left;
        }

        .num-font { font-family: 'Inter', sans-serif; }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* Sidebar Item with Text */
        .sidebar-item-text {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: #64748b;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
        }
        .sidebar-item-text i {
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }
        .sidebar-item-text span {
            flex: 1;
            white-space: nowrap;
        }
        .sidebar-item-text:hover {
            color: var(--color-active);
            background: #e2e8f0;
        }
        .sidebar-item-text:active {
            transform: scale(0.98);
        }
        .sidebar-item-text.active {
            background-color: var(--color-active);
            color: white;
            box-shadow: 0 4px 12px rgba(30, 41, 59, 0.15);
        }

        /* Sidebar Item Icon Only */
        .sidebar-item-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #64748b;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            font-size: 1.2rem;
            margin: 0 auto;
        }
        .sidebar-item-icon:hover {
            color: var(--color-active);
            background: #e2e8f0;
        }
        .sidebar-item-icon:active {
            transform: scale(0.95);
        }
        .sidebar-item-icon.active {
            background-color: var(--color-active);
            color: white;
            box-shadow: 0 4px 12px rgba(30, 41, 59, 0.15);
        }

        /* Dashboard Cards */
        .dash-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.01);
            border: 1px solid #ffffff;
        }

        /* Circle Button */
        .circle-btn {
            width: 40px; height: 40px; border-radius: 50%; background: white;
            display: flex; align-items: center; justify-content: center;
            color: #64748b; box-shadow: 0 2px 5px rgba(0,0,0,0.05); transition: 0.2s;
            position: relative;
            cursor: pointer;
        }
        .circle-btn:hover { color: var(--color-active); transform: scale(1.05); }
    </style>
    @stack('styles')
</head>
<body class="flex h-screen overflow-hidden" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

    <!-- SIDEBAR (Static HTML with Alpine.js for toggle) -->
    <aside id="sidebar" class="bg-[#f3f6fc] flex flex-col py-6 shrink-0 z-20 transition-all duration-300 relative w-64 px-4" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <!-- Brand -->
        <div class="mb-8 px-2" id="brand-section">
            <a href="{{ route('home') }}" class="flex items-center gap-3" id="brand-link">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-teal-500 to-teal-400 flex items-center justify-center text-white font-bold text-xl shadow-md">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <span class="text-xl font-black text-gray-800 whitespace-nowrap" id="brand-text">
                    HR<span class="text-[#00838f]">Genie</span>
                </span>
            </a>
        </div>

        <!-- Toggle Button -->
        <button id="toggle-btn" class="absolute top-6 {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} w-8 h-8 rounded-lg bg-white shadow-md flex items-center justify-center text-gray-600 hover:text-teal-600 hover:scale-105 transition-all z-30">
            <i class="fa-solid fa-angles-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-sm" id="toggle-icon"></i>
        </button>

        <!-- Menu -->
        <nav class="flex-1 flex flex-col gap-2">
            <a href="{{ route('home') }}" class="sidebar-item-text {{ request()->routeIs('home') ? 'active' : '' }}" title="{{ __('navbar.home') }}">
                <i class="fa-solid fa-house text-lg"></i>
                <span>{{ __('navbar.home') }}</span>
            </a>
            <a href="{{ route('dashboard') }}" class="sidebar-item-text {{ request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'active' : '' }}" title="{{ __('dashboard.nav.dashboard') }}">
                <i class="fa-solid fa-table-columns text-lg"></i>
                <span>{{ __('dashboard.nav.dashboard') }}</span>
            </a>
            <a href="{{ route('dashboard.jobs') }}" class="sidebar-item-text {{ request()->routeIs('dashboard.jobs*') ? 'active' : '' }}" title="{{ __('dashboard.nav.jobs') }}">
                <i class="fa-solid fa-briefcase text-lg"></i>
                <span>{{ __('dashboard.nav.jobs') }}</span>
            </a>
            <a href="{{ route('dashboard.candidates') }}" class="sidebar-item-text {{ request()->routeIs('dashboard.candidates*') ? 'active' : '' }}" title="{{ __('dashboard.nav.candidates') }}">
                <i class="fa-regular fa-user text-lg"></i>
                <span>{{ __('dashboard.nav.candidates') }}</span>
            </a>
            <a href="{{ route('dashboard.chat') }}" class="sidebar-item-text {{ request()->routeIs('dashboard.chat*') ? 'active' : '' }}" title="{{ __('dashboard.nav.chat') }}">
                <i class="fa-solid fa-robot text-lg"></i>
                <span>{{ __('dashboard.nav.chat') }}</span>
            </a>
            <a href="{{ route('dashboard.ocr') }}" class="sidebar-item-text {{ request()->routeIs('dashboard.ocr*') ? 'active' : '' }}" title="OCR">
                <i class="fa-solid fa-file-image text-lg"></i>
                <span>OCR</span>
            </a>
            <a href="#" class="sidebar-item-text" title="{{ __('dashboard.payroll') }}">
                <i class="fa-solid fa-wallet text-lg"></i>
                <span>{{ __('dashboard.payroll') }}</span>
            </a>
            <a href="#" class="sidebar-item-text" title="{{ __('dashboard.attendance') }}">
                <i class="fa-regular fa-clock text-lg"></i>
                <span>{{ __('dashboard.attendance') }}</span>
            </a>
            <a href="{{ route('dashboard.documents') }}" class="sidebar-item-text {{ request()->routeIs('dashboard.documents*') || request()->routeIs('dashboard.folders*') ? 'active' : '' }}" title="{{ __('dashboard.nav.documents') }}">
                <i class="fa-regular fa-folder text-lg"></i>
                <span>{{ __('dashboard.nav.documents') }}</span>
            </a>
            <a href="#" class="sidebar-item-text" title="{{ __('dashboard.reports') }}">
                <i class="fa-solid fa-chart-pie text-lg"></i>
                <span>{{ __('dashboard.reports') }}</span>
            </a>
        </nav>

        <!-- Bottom Actions -->
        <div class="mt-auto flex flex-col gap-2 pt-4 border-t border-gray-200">
            <a href="#" class="sidebar-item-text" title="{{ __('dashboard.help') }}">
                <i class="fa-regular fa-circle-question text-lg"></i>
                <span>{{ __('dashboard.help') }}</span>
            </a>
            <a href="{{ route('dashboard.settings') }}" class="sidebar-item-text {{ request()->routeIs('dashboard.settings*') ? 'active' : '' }}" title="{{ __('dashboard.nav.settings') }}">
                <i class="fa-solid fa-gear text-lg"></i>
                <span>{{ __('dashboard.nav.settings') }}</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <main class="flex-1 flex flex-col h-screen overflow-y-auto px-6 py-6 scroll-smooth">

        <!-- HEADER -->
        <header class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-6 mb-8">

            <!-- Welcome & Page Title -->
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-bold text-gray-800">@yield('page_title', __('dashboard.nav.dashboard'))</h1>
            </div>

            <!-- Top Bar Actions -->
            <div class="flex items-center gap-4 w-full xl:w-auto flex-wrap">
                <!-- Search -->
                <div class="relative flex-1 xl:w-80">
                    <input type="text" placeholder="{{ __('dashboard.search') }}..." class="w-full bg-white border-none rounded-full py-3 px-5 {{ app()->getLocale() == 'ar' ? 'pr-10' : 'pl-10' }} shadow-sm text-sm focus:ring-2 focus:ring-teal-100 outline-none placeholder-gray-400">
                    <i class="fa-solid fa-magnifying-glass absolute top-3.5 {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} text-gray-400"></i>
                </div>

                <!-- Notification -->
                <button class="circle-btn relative">
                    <i class="fa-regular fa-bell"></i>
                    <span class="absolute top-0 {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} w-3 h-3 bg-red-500 rounded-full border-2 border-white"></span>
                </button>

                <!-- Language Switcher -->
                <div class="relative">
                    <button data-menu="lang-menu" class="circle-btn menu-toggle">
                        <i class="fa-solid fa-globe"></i>
                    </button>
                    <div id="lang-menu" class="hidden absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-32 bg-white rounded-xl shadow-lg border z-50">
                        <a href="{{ route('locale.switch', 'ar') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 rounded-t-xl {{ app()->getLocale() == 'ar' ? 'text-teal-600 font-bold' : '' }}">العربية</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 {{ app()->getLocale() == 'en' ? 'text-teal-600 font-bold' : '' }}">English</a>
                        <a href="{{ route('locale.switch', 'fr') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 rounded-b-xl {{ app()->getLocale() == 'fr' ? 'text-teal-600 font-bold' : '' }}">Français</a>
                    </div>
                </div>

                <!-- Profile -->
                <div class="relative">
                    <img src="{{ Auth::user()->avatar_url }}" 
                         id="dashboard-avatar-main"
                         alt="{{ Auth::user()->name }}" 
                         data-menu="profile-menu"
                         class="w-10 h-10 rounded-full border-2 border-white shadow-md cursor-pointer object-cover menu-toggle">
                    <div id="profile-menu" class="hidden absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-48 bg-white rounded-xl shadow-lg border z-50">
                        <div class="p-3 border-b flex items-center gap-3">
                            <img src="{{ Auth::user()->avatar_url }}" 
                                 id="dashboard-avatar-menu"
                                 alt="{{ Auth::user()->name }}" 
                                 class="w-8 h-8 rounded-full object-cover">
                            <div>
                                <p class="font-bold text-gray-800 text-sm">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">
                            <i class="fa-regular fa-user {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('dashboard.nav.profile') }}
                        </a>
                        <a href="{{ route('dashboard.settings') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">
                            <i class="fa-solid fa-gear {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                            {{ __('dashboard.nav.settings') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} px-4 py-2 text-sm text-red-500 hover:bg-red-50 rounded-b-xl">
                                <i class="fa-solid fa-right-from-bracket {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                                {{ __('dashboard.nav.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        @yield('content')

    </main>

    <script>
        // Use event delegation - NO onclick attributes!
        document.addEventListener('DOMContentLoaded', function() {
            const isRTL = document.documentElement.dir === 'rtl';
            let sidebarOpen = true;

            // Sidebar toggle
            document.getElementById('toggle-btn').addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const sidebar = document.getElementById('sidebar');
                const toggleIcon = document.getElementById('toggle-icon');
                const brandSection = document.getElementById('brand-section');
                const brandLink = document.getElementById('brand-link');
                const brandText = document.getElementById('brand-text');
                const allLinks = sidebar.querySelectorAll('a:not(#brand-link)');
                
                sidebarOpen = !sidebarOpen;
                
                if (sidebarOpen) {
                    sidebar.classList.remove('w-20', 'px-2');
                    sidebar.classList.add('w-64', 'px-4');
                    brandSection.classList.remove('px-0');
                    brandSection.classList.add('px-2');
                    brandLink.classList.remove('w-10', 'h-10', 'mx-auto', 'rounded-xl', 'bg-gradient-to-tr', 'from-teal-500', 'to-teal-400', 'flex', 'items-center', 'justify-center', 'text-white', 'font-bold', 'text-xl', 'shadow-md', 'hover:scale-105', 'transition-transform');
                    brandLink.classList.add('flex', 'items-center', 'gap-3');
                    brandText.classList.remove('hidden');
                    toggleIcon.className = `fa-solid fa-angles-${isRTL ? 'right' : 'left'} text-sm`;
                    
                    allLinks.forEach(link => {
                        link.classList.remove('sidebar-item-icon');
                        link.classList.add('sidebar-item-text');
                        const span = link.querySelector('span');
                        if (span) span.classList.remove('hidden');
                    });
                } else {
                    sidebar.classList.remove('w-64', 'px-4');
                    sidebar.classList.add('w-20', 'px-2');
                    brandSection.classList.remove('px-2');
                    brandSection.classList.add('px-0');
                    brandLink.classList.remove('flex', 'items-center', 'gap-3');
                    brandLink.classList.add('w-10', 'h-10', 'mx-auto', 'rounded-xl', 'bg-gradient-to-tr', 'from-teal-500', 'to-teal-400', 'flex', 'items-center', 'justify-center', 'text-white', 'font-bold', 'text-xl', 'shadow-md', 'hover:scale-105', 'transition-transform');
                    brandText.classList.add('hidden');
                    toggleIcon.className = 'fa-solid fa-layer-group text-sm';
                    
                    allLinks.forEach(link => {
                        link.classList.remove('sidebar-item-text');
                        link.classList.add('sidebar-item-icon');
                        const span = link.querySelector('span');
                        if (span) span.classList.add('hidden');
                    });
                }
            });

            // Menu toggles
            document.querySelectorAll('.menu-toggle').forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const menuId = this.getAttribute('data-menu');
                    const menu = document.getElementById(menuId);
                    const allMenus = document.querySelectorAll('[id$="-menu"]');
                    
                    allMenus.forEach(m => {
                        if (m.id !== menuId) {
                            m.classList.add('hidden');
                        }
                    });
                    
                    menu.classList.toggle('hidden');
                });
            });

            // Close menus when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.menu-toggle') && !e.target.closest('[id$="-menu"]')) {
                    document.querySelectorAll('[id$="-menu"]').forEach(menu => {
                        menu.classList.add('hidden');
                    });
                }
            });

            // Avatar update listener
            window.addEventListener('avatar-updated', (event) => {
                if (event.detail && event.detail.avatarUrl) {
                    const avatarMain = document.getElementById('dashboard-avatar-main');
                    const avatarMenu = document.getElementById('dashboard-avatar-menu');
                    
                    [avatarMain, avatarMenu].forEach(img => {
                        if (img) {
                            img.src = event.detail.avatarUrl;
                            img.style.opacity = '0';
                            setTimeout(() => {
                                img.style.transition = 'opacity 0.3s ease';
                                img.style.opacity = '1';
                            }, 100);
                        }
                    });
                }
            });
        });
    </script>

    @livewireScripts
    @stack('scripts')
</body>
</html>
