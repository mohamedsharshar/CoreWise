<aside class="bg-[#f3f6fc] flex flex-col py-6 shrink-0 z-20 transition-all duration-300 relative {{ $isOpen ? 'w-64 px-4' : 'w-20 px-2' }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <!-- Brand -->
    <div class="mb-8 {{ $isOpen ? 'px-2' : 'px-0' }}">
        @if($isOpen)
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="HR Genie Logo" class="w-10 h-10">
                <span class="text-xl font-black text-gray-800 whitespace-nowrap">
                    HR<span class="text-[#00838f]">Genie</span>
                </span>
            </a>
        @else
            <a href="{{ route('home') }}" class="w-10 h-10 mx-auto flex items-center justify-center hover:scale-105 transition-transform">
                <img src="{{ asset('images/logo.svg') }}" alt="HR Genie Logo" class="w-10 h-10">
            </a>
        @endif
    </div>

    <!-- Toggle Button -->
    <button wire:click="toggle" class="absolute top-6 {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} w-8 h-8 rounded-lg bg-white shadow-md flex items-center justify-center text-gray-600 hover:text-teal-600 hover:scale-105 transition-all z-30">
        <i class="text-sm {{ $isOpen ? 'fa-solid fa-angles-' . (app()->getLocale() == 'ar' ? 'right' : 'left') : 'fa-solid fa-bars' }}"></i>
    </button>

    <!-- Menu -->
    <nav class="flex-1 flex flex-col gap-2">
        <a href="{{ route('home') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('home') ? 'active' : '' }}" title="{{ __('navbar.home') }}">
            <i class="fa-solid fa-house text-lg"></i>
            @if($isOpen)<span>{{ __('navbar.home') }}</span>@endif
        </a>
        <a href="{{ route('dashboard') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'active' : '' }}" title="{{ __('dashboard.nav.dashboard') }}">
            <i class="fa-solid fa-table-columns text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.dashboard') }}</span>@endif
        </a>
        
        {{-- HR Dashboard - Only for HR users --}}
        @can('access-hr-dashboard')
        <a href="{{ route('dashboard.hr') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.hr') ? 'active' : '' }}" title="HR Dashboard">
            <i class="fa-solid fa-user-tie text-lg"></i>
            @if($isOpen)<span>HR Dashboard</span>@endif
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
        
        <a href="{{ route('dashboard.chat') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.chat*') ? 'active' : '' }} relative" title="{{ __('navbar.chat') }}">
            <i class="fa-solid fa-comments text-lg"></i>
            @if($isOpen)
                <span>{{ __('navbar.chat') }}</span>
                <span id="sidebar-chat-badge" class="hidden absolute top-1 {{ app()->getLocale() == 'ar' ? 'left-1' : 'right-1' }} bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold"></span>
            @else
                <span id="sidebar-chat-badge-icon" class="hidden absolute -top-1 -{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold"></span>
            @endif
        </a>
        <a href="{{ route('dashboard.ocr') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.ocr*') ? 'active' : '' }}" title="OCR">
            <i class="fa-solid fa-file-image text-lg"></i>
            @if($isOpen)<span>OCR</span>@endif
        </a>
        <a href="{{ route('notifications.index') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('notifications.*') ? 'active' : '' }} relative" title="{{ __('dashboard.notifications') }}">
            <i class="fas fa-bell text-lg"></i>
            @if($isOpen)
                <span>{{ __('dashboard.notifications') }}</span>
                @php
                    $unreadCount = \App\Models\Notification::forUser(Auth::id())->unread()->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="absolute top-1 {{ app()->getLocale() == 'ar' ? 'left-1' : 'right-1' }} bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                @endif
            @else
                @php
                    $unreadCount = \App\Models\Notification::forUser(Auth::id())->unread()->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="absolute -top-1 -{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold text-[10px]">
                        {{ $unreadCount > 9 ? '9' : $unreadCount }}
                    </span>
                @endif
            @endif
        </a>
        <a href="{{ route('dashboard.attendance') }}" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.attendance*') ? 'active' : '' }}" title="{{ __('dashboard.attendance') }}">
            <i class="fa-regular fa-clock text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.attendance') }}</span>@endif
        </a>
        
        {{-- Payroll - Only for HR --}}
        @can('manage-payroll')
        <a href="#" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }}" title="{{ __('dashboard.payroll') }}">
            <i class="fa-solid fa-wallet text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.payroll') }}</span>@endif
        </a>
        @endcan
        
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
        
        {{-- Reports - Only for HR --}}
        @can('view-reports')
        <a href="#" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }}" title="{{ __('dashboard.reports') }}">
            <i class="fa-solid fa-chart-pie text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.reports') }}</span>@endif
        </a>
        @endcan
    </nav>

    <!-- Bottom Actions -->
    <div class="mt-auto flex flex-col gap-2 pt-4 border-t border-gray-200">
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
