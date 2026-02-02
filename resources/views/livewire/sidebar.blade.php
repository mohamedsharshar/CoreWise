<aside class="bg-[#f3f6fc] flex flex-col py-6 shrink-0 z-20 transition-all duration-300 relative {{ $isOpen ? 'w-64 px-4' : 'w-20 px-2' }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <!-- Brand -->
    <div class="mb-8 {{ $isOpen ? 'px-2' : 'px-0' }}">
        @if($isOpen)
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-teal-500 to-teal-400 flex items-center justify-center text-white font-bold text-xl shadow-md">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <span class="text-xl font-black text-gray-800 whitespace-nowrap">
                    HR<span class="text-[#00838f]">Genie</span>
                </span>
            </a>
        @else
            <a href="{{ route('home') }}" wire:navigate class="w-10 h-10 mx-auto rounded-xl bg-gradient-to-tr from-teal-500 to-teal-400 flex items-center justify-center text-white font-bold text-xl shadow-md hover:scale-105 transition-transform">
                <i class="fa-solid fa-layer-group"></i>
            </a>
        @endif
    </div>

    <!-- Toggle Button (when open) -->
    @if($isOpen)
        <button wire:click="toggle" class="absolute top-6 {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} w-8 h-8 rounded-lg bg-white shadow-md flex items-center justify-center text-gray-600 hover:text-teal-600 hover:scale-105 transition-all z-30">
            <i class="fa-solid fa-angles-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }} text-sm"></i>
        </button>
    @endif

    <!-- Menu -->
    <nav class="flex-1 flex flex-col gap-2">
        <a href="{{ route('home') }}" wire:navigate class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('home') ? 'active' : '' }}" title="{{ __('navbar.home') }}">
            <i class="fa-solid fa-house text-lg"></i>
            @if($isOpen)<span>{{ __('navbar.home') }}</span>@endif
        </a>
        <a href="{{ route('dashboard') }}" wire:navigate class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'active' : '' }}" title="{{ __('dashboard.nav.dashboard') }}">
            <i class="fa-solid fa-table-columns text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.dashboard') }}</span>@endif
        </a>
        <a href="{{ route('dashboard.jobs') }}" wire:navigate class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.jobs*') ? 'active' : '' }}" title="{{ __('dashboard.nav.jobs') }}">
            <i class="fa-solid fa-briefcase text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.jobs') }}</span>@endif
        </a>
        <a href="{{ route('dashboard.candidates') }}" wire:navigate class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.candidates*') ? 'active' : '' }}" title="{{ __('dashboard.nav.candidates') }}">
            <i class="fa-regular fa-user text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.candidates') }}</span>@endif
        </a>
        <a href="{{ route('dashboard.chat') }}" wire:navigate class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.chat*') ? 'active' : '' }}" title="{{ __('dashboard.nav.chat') }}">
            <i class="fa-solid fa-robot text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.chat') }}</span>@endif
        </a>
        <a href="{{ route('dashboard.ocr') }}" wire:navigate class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.ocr*') ? 'active' : '' }}" title="OCR">
            <i class="fa-solid fa-file-image text-lg"></i>
            @if($isOpen)<span>OCR</span>@endif
        </a>
        <a href="#" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }}" title="{{ __('dashboard.payroll') }}">
            <i class="fa-solid fa-wallet text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.payroll') }}</span>@endif
        </a>
        <a href="#" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }}" title="{{ __('dashboard.attendance') }}">
            <i class="fa-regular fa-clock text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.attendance') }}</span>@endif
        </a>
        <a href="{{ route('dashboard.documents') }}" wire:navigate class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.documents*') || request()->routeIs('dashboard.folders*') ? 'active' : '' }}" title="{{ __('dashboard.nav.documents') }}">
            <i class="fa-regular fa-folder text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.documents') }}</span>@endif
        </a>
        <a href="#" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }}" title="{{ __('dashboard.reports') }}">
            <i class="fa-solid fa-chart-pie text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.reports') }}</span>@endif
        </a>
    </nav>

    <!-- Bottom Actions -->
    <div class="mt-auto flex flex-col gap-2 pt-4 border-t border-gray-200">
        <a href="#" class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }}" title="{{ __('dashboard.help') }}">
            <i class="fa-regular fa-circle-question text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.help') }}</span>@endif
        </a>
        <a href="{{ route('dashboard.settings') }}" wire:navigate class="sidebar-item-{{ $isOpen ? 'text' : 'icon' }} {{ request()->routeIs('dashboard.settings*') ? 'active' : '' }}" title="{{ __('dashboard.nav.settings') }}">
            <i class="fa-solid fa-gear text-lg"></i>
            @if($isOpen)<span>{{ __('dashboard.nav.settings') }}</span>@endif
        </a>
    </div>
</aside>
