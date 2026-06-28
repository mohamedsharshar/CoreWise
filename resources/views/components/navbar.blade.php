{{-- Navigation Bar Component --}}
<nav class="w-full fixed top-0 left-0 right-0 bg-[#E7E9F8] backdrop-blur-sm z-[60] shadow-sm font-['Almarai']"
    dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div
        class="max-w-[1400px] mx-auto flex items-center justify-between gap-3 py-2.5 px-3 sm:px-4 md:px-8 font-sans {{ app()->getLocale() == 'ar' ? 'flex-row' : 'flex-row-reverse' }}">

        {{-- Logo Section (Right for RTL) --}}
        <div class="flex items-center shrink-0">
            <a href="/" class="flex items-center gap-3">
                {{-- Logo SVG --}}
                <img src="{{ asset('images/logoV1.svg') }}" alt="Corewise" class="h-10 sm:h-12">
            </a>
        </div>

        {{-- Center Pill Menu (Hidden on mobile) --}}
        <div
            class="hidden lg:flex items-center bg-[#E7EDFA] backdrop-blur-sm border border-white/50 rounded-full px-5 py-2.5 shadow-sm gap-5 mx-2 2xl:mx-4 {{ app()->getLocale() == 'ar' ? 'flex-row' : 'flex-row-reverse' }}">

            {{-- Menu Item 1: Programs --}}
            <div class="relative group cursor-pointer">
                <button
                    class="flex items-center gap-1.5 text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors">
                    {{ __('navbar.programs') }}
                    <i class="fa-solid fa-chevron-down text-[10px] pt-0.5 opacity-60 group-hover:rotate-180 transition-transform"></i>
                </button>

                {{-- Programs Dropdown --}}
                <div class="absolute {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} top-full mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[100]">
                    <div class="p-4">
                        <div class="grid grid-cols-1 gap-2">
                            <a href="{{ route('solutions.show', ['page' => 'hr-system']) }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-users text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    
                                </div>
                                @if(app()->getLocale() == 'fr')
                                <i class="fa-solid fa-check text-[#00838f] text-sm"></i>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-3 {{ app()->getLocale() == 'ar' ? 'flex-row' : 'flex-row-reverse' }}">
                @auth
                {{-- Profile Dropdown --}}
                <div class="relative hidden lg:block" id="profile-dropdown-container">
                    <button onclick="toggleProfileDropdown(event)"
                        class="flex items-center gap-2 hover:opacity-80 transition">
                        <div class="relative">
                            @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar_url }}"
                                alt="{{ Auth::user()->name }}"
                                id="navbar-avatar-img"
                                class="w-10 h-10 rounded-full object-cover shadow-md">
                            @else
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-[#00838f] to-[#006064] flex items-center justify-center text-white font-bold shadow-md">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            @endif
                            {{-- Green Online Indicator --}}
                            <div
                                class="absolute bottom-0 {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} w-3 h-3 bg-green-500 rounded-full border-2 border-[#E7E9F8]">
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] text-gray-600 hidden md:block transition-transform"
                            id="profile-chevron"></i>
                    </button>

                    {{-- Profile Dropdown Menu --}}
                    <div id="profile-dropdown-menu"
                        class="hidden absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-64 bg-white rounded-xl shadow-2xl border border-gray-100 z-[100]">
                        <div class="p-3">
                            {{-- User Info --}}
                            <div class="px-3 py-3 border-b border-gray-100 mb-2">
                                <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 mt-1 truncate" title="{{ Auth::user()->email }}">{{ Auth::user()->email }}</p>
                            </div>

                            {{-- Menu Items --}}
                            <div class="space-y-1">
                                <a href="{{ route('dashboard') }}"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                    <i class="fa-solid fa-gauge text-[#00838f]"></i>
                                    
                        @if(app()->getLocale() == 'fr')
                        <i class="fa-solid fa-check text-[#00838f] text-sm mr-auto"></i>
                        @endif
                    </a>
                </div>
            </div>

        </div>

        {{-- Footer Actions --}}
        <div class="p-6 border-t border-gray-200 space-y-3">
            @auth
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-red-50 text-red-600 font-semibold rounded-lg hover:bg-red-100 transition-colors">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>{{ __('navbar.profile.logout') }}</span>
                </button>
            </form>
            @else
            <a href="{{ route('login') }}"
                class="w-full flex items-center justify-center px-6 py-3 border-2 border-[#00838f] text-[#00838f] font-semibold rounded-lg hover:bg-[#e0f2f1] transition-colors">
                {{ __('navbar.auth.login') }}
            </a>
            <a href="{{ route('register') }}" class="w-full flex items-center justify-center px-6 py-3 bg-[#00838f] text-white font-semibold rounded-lg hover:bg-[#006064] transition-colors shadow-md">
                {{ __('navbar.auth.demo') }}
            </a>
            @endauth
        </div>

    </div>
</div>

{{-- Spacer for fixed nav --}}
<div class="h-[60px]"></div>

{{-- Mobile Menu Script --}}
<script>
    (function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenuClose = document.getElementById('mobile-menu-close');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        const mobileMenuSidebar = document.getElementById('mobile-menu-sidebar');
        const navIsRTL = document.documentElement.lang === 'ar';

        function openMobileMenu() {
            mobileMenuOverlay.classList.remove('hidden', 'pointer-events-none');
            mobileMenuOverlay.classList.add('pointer-events-auto');
            setTimeout(() => {
                mobileMenuOverlay.classList.add('opacity-100');
                if (navIsRTL) {
                    mobileMenuSidebar.classList.remove('translate-x-full');
                } else {
                    mobileMenuSidebar.classList.remove('-translate-x-full');
                }
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileMenuOverlay.classList.remove('opacity-100', 'pointer-events-auto');
            mobileMenuOverlay.classList.add('pointer-events-none');
            if (navIsRTL) {
                mobileMenuSidebar.classList.add('translate-x-full');
            } else {
                mobileMenuSidebar.classList.add('-translate-x-full');
            }
            setTimeout(() => {
                mobileMenuOverlay.classList.add('hidden');
            }, 300);
            document.body.style.overflow = '';
        }

        mobileMenuButton?.addEventListener('click', openMobileMenu);
        mobileMenuClose?.addEventListener('click', closeMobileMenu);
        mobileMenuOverlay?.addEventListener('click', closeMobileMenu);
        mobileMenuSidebar?.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });

        // Profile Dropdown Toggle
        function toggleProfileDropdown(event) {
            // Only prevent default if it's not a link
            if (!event.target.closest('a')) {
                event.stopPropagation();
                event.preventDefault();
            }

            const menu = document.getElementById('profile-dropdown-menu');
            const chevron = document.getElementById('profile-chevron');

            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                chevron?.classList.add('rotate-180');
            } else {
                menu.classList.add('hidden');
                chevron?.classList.remove('rotate-180');
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const container = document.getElementById('profile-dropdown-container');
            const menu = document.getElementById('profile-dropdown-menu');
            const chevron = document.getElementById('profile-chevron');

            // If clicking a link inside the menu, allow navigation
            if (event.target.closest('a') && menu && menu.contains(event.target)) {
                menu.classList.add('hidden');
                chevron?.classList.remove('rotate-180');
                return; // Allow default link behavior
            }

            // Don't close if clicking inside the menu (for forms/buttons)
            if (menu && menu.contains(event.target)) {
                return;
            }

            if (container && !container.contains(event.target)) {
                menu?.classList.add('hidden');
                chevron?.classList.remove('rotate-180');
            }
        });

        // Make function available globally
        window.toggleProfileDropdown = toggleProfileDropdown;
    })();

    // Listen for avatar update event from Livewire
    window.addEventListener('avatar-updated', (event) => {
        if (event.detail && event.detail.avatarUrl) {
            // Update all avatar images in navbar
            const navbarAvatar = document.getElementById('navbar-avatar-img');
            const mobileAvatar = document.getElementById('mobile-menu-avatar');

            [navbarAvatar, mobileAvatar].forEach(img => {
                if (img) {
                    img.src = event.detail.avatarUrl;
                    // Add a subtle animation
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
