<aside id="dashboard-sidebar" class="dashboard-sidebar-shell fixed lg:relative inset-y-0 lg:inset-auto {{ app()->getLocale() == 'ar' ? 'right-0 lg:right-auto' : 'left-0 lg:left-auto' }} flex flex-col py-5 lg:py-6 shrink-0 z-40 lg:z-20 transition-all duration-300 ease-out h-screen overflow-visible w-[min(82vw,18rem)] px-4 {{ app()->getLocale() == 'ar' ? 'translate-x-full lg:translate-x-0' : '-translate-x-full lg:translate-x-0' }} {{ $isOpen ? 'lg:w-64 lg:px-4' : 'lg:w-0 lg:px-0' }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <style>
        .dashboard-sidebar-shell {
            background:
                radial-gradient(circle at top, rgba(13, 141, 152, 0.08), transparent 26%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.72) 0%, rgba(244, 248, 252, 0.9) 100%);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .dashboard-sidebar-shell::before {
            content: '';
            position: absolute;
            inset: 10px;
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.55);
            pointer-events: none;
            opacity: 0.8;
        }

        @media (max-width: 1023px) {
            .dashboard-sidebar-shell {
                box-shadow: 0 22px 50px rgba(15, 23, 42, 0.18);
                overflow: hidden;
                visibility: hidden;
                pointer-events: none;
            }

            .dashboard-sidebar-shell::before {
                inset: 8px;
                border-radius: 24px;
            }

            [dir="rtl"] .dashboard-sidebar-shell {
                transform: translateX(calc(100% + 32px));
            }

            [dir="ltr"] .dashboard-sidebar-shell {
                transform: translateX(calc(-100% - 32px));
            }

            [dir="rtl"] .dashboard-sidebar-shell.is-mobile-open {
                transform: translateX(0);
                visibility: visible;
                pointer-events: auto;
            }

            [dir="ltr"] .dashboard-sidebar-shell.is-mobile-open {
                transform: translateX(0);
                visibility: visible;
                pointer-events: auto;
            }
        }

        @media (min-width: 1024px) {
            .dashboard-sidebar-shell {
                position: relative !important;
                top: auto !important;
                right: auto !important;
                bottom: auto !important;
                left: auto !important;
                transform: translateX(0) !important;
            }
        }

        .dashboard-sidebar-toggle {
            position: absolute;
            top: 1.5rem;
            width: 42px;
            height: 42px;
            border-radius: 14px;
            border: 1px solid rgba(226, 232, 240, 0.9);
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            transition: transform 0.2s ease, color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            z-index: 35;
        }

        [dir="rtl"] .dashboard-sidebar-toggle {
            left: -16px;
        }

        [dir="ltr"] .dashboard-sidebar-toggle {
            right: -16px;
        }

        .dashboard-sidebar-toggle:hover {
            transform: translateY(-1px);
            color: #0b7d88;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.16);
        }

        .dashboard-sidebar-brand {
            position: relative;
            z-index: 1;
        }

        .dashboard-sidebar-menu {
            position: relative;
            z-index: 1;
        }

        .dashboard-sidebar-footer {
            position: relative;
            z-index: 1;
            border-top: 1px solid rgba(203, 213, 225, 0.7);
        }

        .dashboard-sidebar-content {
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: opacity 0.2s ease;
        }

        /* Custom Scrollbar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #e5e7eb;
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #00838f 0%, #006064 100%);
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #006064 0%, #004d40 100%);
        }
    </style>
    <!-- Brand -->
    <div class="dashboard-sidebar-brand mb-7 lg:mb-8 {{ $isOpen ? 'px-2' : 'px-0' }}">
        @if($isOpen)
            <div class="flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo.svg') }}" alt="HR Genie Logo" class="w-10 h-10">
                <span class="text-xl font-black text-gray-800 whitespace-nowrap">
                    HR<span class="text-[#00838f]">Genie</span>
                </span>
            </a>
            <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white/90 text-slate-600 shadow-sm transition hover:text-[#0b7d88] lg:hidden" data-dashboard-sidebar-close aria-label="Close sidebar">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
            </div>
        @else
            <a href="{{ route('home') }}" class="w-10 h-10 mx-auto flex items-center justify-center hover:scale-105 transition-transform">
                <img src="{{ asset('images/logo.svg') }}" alt="HR Genie Logo" class="w-10 h-10">
            </a>
        @endif
    </div>

    <!-- Toggle Button -->
    <button wire:click="toggle" class="dashboard-sidebar-toggle hidden lg:flex" aria-label="Toggle sidebar">
        <i class="text-sm {{ $isOpen ? 'fa-solid fa-angles-' . (app()->getLocale() == 'ar' ? 'right' : 'left') : 'fa-solid fa-bars' }}"></i>
    </button>

    <!-- Menu -->
    <nav class="dashboard-sidebar-menu flex-1 flex flex-col gap-2 overflow-y-auto sidebar-scroll {{ app()->getLocale() == 'ar' ? 'pl-2' : 'pr-2' }} pb-4">
        <a href="{{ route('home') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('home') ? 'active' : '' }}" title="{{ __('navbar.home') }}">
            <i class="fa-solid fa-house text-lg"></i>
            @if($isOpen)<span>{{ __('navbar.home') }}</span>@endif
        </a>

        {{-- Dashboard - Show Admin Dashboard for Admin, HR Dashboard for HR users, regular Dashboard for others --}}
        @can('access-admin-dashboard')
            <a href="{{ route('dashboard.admin') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.admin') || request()->routeIs('admin.*') ? 'active' : '' }}" title="ظ„ظˆط­ط© طھط­ظƒظ… ط§ظ„ظ…ط¯ظٹط±">
                <i class="fa-solid fa-shield-halved text-lg"></i>
                @if($isOpen)<span>ظ„ظˆط­ط© طھط­ظƒظ… ط§ظ„ظ…ط¯ظٹط±</span>@endif
            </a>
        @endcan

        @can('access-hr-dashboard')
            <a href="{{ route('dashboard.hr') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.hr') || (request()->routeIs('dashboard') && !request()->routeIs('dashboard.admin')) ? 'active' : '' }}" title="{{ __('dashboard.nav.dashboard') }}">
                <i class="fa-solid fa-table-columns text-lg"></i>
                @if($isOpen)<span>{{ __('dashboard.nav.dashboard') }}</span>@endif
            </a>
        @else
            @cannot('access-admin-dashboard')
            <a href="{{ route('dashboard') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'active' : '' }}" title="{{ __('dashboard.nav.dashboard') }}">
                <i class="fa-solid fa-table-columns text-lg"></i>
                @if($isOpen)<span>{{ __('dashboard.nav.dashboard') }}</span>@endif
            </a>
            @endcannot
        @endcan

        <a href="{{ route('dashboard.attendance') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.attendance*') && !request()->routeIs('hr.attendance.*') ? 'active' : '' }}" title="{{ __('dashboard.attendance') }}">
            <i class="fa-regular fa-clock text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.attendance') }}</span>@endif
        </a>

        {{-- Attendance Management - Only for Admin --}}
        @can('access-admin-dashboard')
        <a href="{{ route('admin.attendance.management') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}" title="ط¥ط¯ط§ط±ط© ط­ط¶ظˆط± ط§ظ„ظ…ظˆط¸ظپظٹظ†">
            <i class="fa-solid fa-clipboard-user text-lg"></i>
            @if($isOpen)<span>ط¥ط¯ط§ط±ط© ط­ط¶ظˆط± ط§ظ„ظ…ظˆط¸ظپظٹظ†</span>@endif
        </a>
        @endcan

        <a href="{{ route('dashboard.jobs') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.jobs*') ? 'active' : '' }}" title="{{ __('dashboard.nav.jobs') }}">
            <i class="fa-solid fa-list-check text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.jobs') }}</span>@endif
        </a>

        {{-- Candidates - Only for HR --}}
        @can('manage-candidates')
        <a href="{{ route('dashboard.candidates') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.candidates*') ? 'active' : '' }}" title="{{ __('dashboard.nav.candidates') }}">
            <i class="fa-regular fa-user text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.candidates') }}</span>@endif
        </a>
        @endcan

        {{-- ATS - Only for HR --}}
        @can('manage-candidates')
        <a href="{{ route('hr.ats.index') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('hr.ats.*') ? 'active' : '' }}" title="ظ†ط¸ط§ظ… طھطھط¨ط¹ ط§ظ„ظ…طھظ‚ط¯ظ…ظٹظ†">
            <i class="fa-solid fa-user-check text-lg"></i>
            @if($isOpen)<span>ظ†ط¸ط§ظ… طھطھط¨ط¹ ط§ظ„ظ…طھظ‚ط¯ظ…ظٹظ† (ATS)</span>@endif
        </a>
        @endcan

        <a href="{{ route('dashboard.chat') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.chat*') ? 'active' : '' }} relative" title="{{ __('navbar.chat') }}">
            <i class="fa-solid fa-comments text-lg"></i>
            @if($isOpen)
                <span>{{ __('navbar.chat') }}</span>
                <span id="sidebar-chat-badge" class="hidden absolute top-1 {{ app()->getLocale() == 'ar' ? 'left-1' : 'right-1' }} bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold"></span>
            @else
                <span id="sidebar-chat-badge-icon" class="hidden absolute -top-1 -{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold"></span>
            @endif
        </a>

        <a href="{{ route('dashboard.calendar') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.calendar*') ? 'active' : '' }}" title="{{ __('calendar.title') }}">
            <i class="fa-regular fa-calendar text-lg"></i>
            @if($isOpen)<span>{{ __('calendar.title') }}</span>@endif
        </a>

        <a href="{{ route('dashboard.file-manager') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.file-manager*') || request()->routeIs('dashboard.folders*') ? 'active' : '' }}" title="{{ __('dashboard.file_manager') }}">
            <i class="fa-regular fa-folder text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.file_manager') }}</span>@endif
        </a>

        {{-- My Documents - For all users --}}
        <a href="{{ route('documents.index') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('documents.index') ? 'active' : '' }}" title="{{ __('dashboard.my_documents') }}">
            <i class="fa-solid fa-file-lines text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.my_documents') }}</span>@endif
        </a>

        {{-- Employee Documents - Only for HR --}}
        @can('manage-employees')
        <a href="{{ route('hr.documents.index') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('hr.documents*') ? 'active' : '' }}" title="{{ __('dashboard.employee_documents') }}">
            <i class="fa-solid fa-file-contract text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.employee_documents') }}</span>@endif
        </a>
        @endcan

        {{-- Payroll - For all employees --}}
        <a href="{{ route('payroll.index') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('payroll.*') && !request()->routeIs('hr.payroll.*') ? 'active' : '' }}" title="{{ __('payroll.my_salary') }}">
            <i class="fa-solid fa-money-bill-wave text-lg"></i>
            @if($isOpen)<span>{{ __('payroll.my_salary') }}</span>@endif
        </a>

        {{-- Payroll Management - Only for Admin --}}
        @can('access-admin-dashboard')
        <a href="{{ route('admin.payroll.transactions') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('admin.payroll.*') ? 'active' : '' }}" title="ط¥ط¯ط§ط±ط© ط§ظ„ط±ظˆط§طھط¨">
            <i class="fa-solid fa-money-check-dollar text-lg"></i>
            @if($isOpen)<span>ط¥ط¯ط§ط±ط© ط§ظ„ط±ظˆط§طھط¨</span>@endif
        </a>
        @endcan

        <a href="{{ route('dashboard.ocr') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.ocr*') ? 'active' : '' }}" title="OCR">
            <i class="fa-solid fa-file-image text-lg"></i>
            @if($isOpen)<span>OCR</span>@endif
        </a>

        {{-- Reports - Only for HR --}}
        @can('view-reports')
        <a href="#" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }}" title="{{ __('dashboard.reports') }}">
            <i class="fa-solid fa-chart-pie text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.reports') }}</span>@endif
        </a>
        @endcan
    </nav>

    <!-- Bottom Actions -->
    <div class="dashboard-sidebar-footer mt-auto flex flex-col gap-2 pt-4">
        <a href="#" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }}" title="{{ __('dashboard.help') }}">
            <i class="fa-regular fa-circle-question text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.help') }}</span>@endif
        </a>
        <a href="{{ route('dashboard.settings') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.settings*') ? 'active' : '' }}" title="{{ __('dashboard.nav.settings') }}">
            <i class="fa-solid fa-gear text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.settings') }}</span>@endif
        </a>
    </div>
</aside>
