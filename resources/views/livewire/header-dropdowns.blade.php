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
        <button wire:click="toggleLangMenu" class="circle-btn">
            <i class="fa-solid fa-globe"></i>
        </button>
        @if($langMenuOpen)
            <div class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-32 bg-white rounded-xl shadow-lg border z-50">
                <a href="{{ route('locale.switch', 'ar') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 rounded-t-xl {{ app()->getLocale() == 'ar' ? 'text-teal-600 font-bold' : '' }}">العربية</a>
                <a href="{{ route('locale.switch', 'en') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 {{ app()->getLocale() == 'en' ? 'text-teal-600 font-bold' : '' }}">English</a>
                <a href="{{ route('locale.switch', 'fr') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 rounded-b-xl {{ app()->getLocale() == 'fr' ? 'text-teal-600 font-bold' : '' }}">Français</a>
            </div>
        @endif
    </div>

    <!-- Profile -->
    <div class="relative">
        <img src="{{ Auth::user()->avatar_url }}" 
             id="dashboard-avatar-main"
             alt="{{ Auth::user()->name }}" 
             wire:click="toggleProfileMenu"
             class="w-10 h-10 rounded-full border-2 border-white shadow-md cursor-pointer object-cover">
        @if($profileMenuOpen)
            <div class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-48 bg-white rounded-xl shadow-lg border z-50">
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
        @endif
    </div>
</div>

<script>
    // Listen for avatar update event from Livewire
    window.addEventListener('avatar-updated', (event) => {
        if (event.detail && event.detail.avatarUrl) {
            // Update all avatar images in dashboard
            const avatarMain = document.getElementById('dashboard-avatar-main');
            const avatarMenu = document.getElementById('dashboard-avatar-menu');
            
            [avatarMain, avatarMenu].forEach(img => {
                if (img) {
                    img.src = event.detail.avatarUrl;
                    // Add subtle animation
                    img.style.opacity = '0';
                    setTimeout(() => {
                        img.style.transition = 'opacity 0.3s ease';
                        img.style.opacity = '1';
                    }, 100);
                }
            });
        }
    });
</script>
