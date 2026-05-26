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
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.programs_menu.hr_system') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.programs_menu.hr_system_desc') }}</p>
                                </div>
                            </a>

                            <a href="{{ route('solutions.show', ['page' => 'payroll']) }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-money-bill-wave text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.programs_menu.payroll') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.programs_menu.payroll_desc') }}</p>
                                </div>
                            </a>

                            <a href="{{ route('solutions.show', ['page' => 'attendance']) }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-clock text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.programs_menu.attendance') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.programs_menu.attendance_desc') }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Menu Item: Careers --}}
            <a href="{{ route('careers.index') }}" class="text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors">
                {{ __('navbar.careers') }}
            </a>

            @auth
            <a href="{{ route('dashboard.chat') }}" class="text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors {{ request()->routeIs('dashboard.chat*') ? 'text-[#00838f]' : '' }}">
                {{ __('navbar.chat') }}
            </a>
            <a href="{{ route('chatbot.index') }}" class="text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors {{ request()->routeIs('chatbot.index') ? 'text-[#00838f]' : '' }}">
                Corewise (Chatbot)
            </a>
            @endauth

            {{-- Menu Item 2: Resources --}}
            <div class="relative group cursor-pointer">
                <button
                    class="flex items-center gap-1.5 text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors">
                    {{ __('navbar.resources') }}
                    <i class="fa-solid fa-chevron-down text-[10px] pt-0.5 opacity-60 group-hover:rotate-180 transition-transform"></i>
                </button>

                {{-- Resources Dropdown --}}
                <div class="absolute {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} top-full mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[100]">
                    <div class="p-4">
                        <div class="grid grid-cols-1 gap-2">
                            <a href="{{ route('resources.show', ['page' => 'blog']) }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-blog text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.resources_menu.blog') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.resources_menu.blog_desc') }}</p>
                                </div>
                            </a>

                            <a href="{{ route('resources.show', ['page' => 'guides']) }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-book text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.resources_menu.guides') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.resources_menu.guides_desc') }}</p>
                                </div>
                            </a>

                            <a href="{{ route('resources.show', ['page' => 'videos']) }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-video text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.resources_menu.videos') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.resources_menu.videos_desc') }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Menu Item 3: About --}}
            <div class="relative group cursor-pointer">
                <button
                    class="flex items-center gap-1.5 text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors">
                    {{ __('navbar.about') }}
                    <i class="fa-solid fa-chevron-down text-[10px] pt-0.5 opacity-60 group-hover:rotate-180 transition-transform"></i>
                </button>

                {{-- About Dropdown --}}
                <div class="absolute {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} top-full mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[100]">
                    <div class="p-4">
                        <div class="grid grid-cols-1 gap-2">
                            <a href="{{ route('company.show', ['page' => 'about']) }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-building text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.about_menu.company') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.about_menu.company_desc') }}</p>
                                </div>
                            </a>

                            <a href="{{ route('company.show', ['page' => 'team']) }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-user-group text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.about_menu.team') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.about_menu.team_desc') }}</p>
                                </div>
                            </a>

                            <a href="{{ route('company.show', ['page' => 'contact']) }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-envelope text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.about_menu.contact') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.about_menu.contact_desc') }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Menu Item 4: Market --}}
            <div class="relative group cursor-pointer">
                <button
                    class="flex items-center gap-1.5 text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors">
                    {{ __('navbar.market') }}
                    <i class="fa-solid fa-chevron-down text-[10px] pt-0.5 opacity-60 group-hover:rotate-180 transition-transform"></i>
                </button>

                {{-- Market Dropdown --}}
                <div class="absolute {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} top-full mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[100]">
                    <div class="p-4">
                        <div class="grid grid-cols-1 gap-2">
                            <a href="{{ route('pricing') }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-tag text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.market_menu.pricing') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.market_menu.pricing_desc') }}</p>
                                </div>
                            </a>

                            <a href="{{ route('demo') }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-desktop text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ app()->getLocale() === 'ar' ? 'احجز عرضاً توضيحياً' : __('navbar.market_menu.demo') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ app()->getLocale() === 'ar' ? 'شاهد كيف يناسب Corewise طريقة عمل شركتك' : __('navbar.market_menu.demo_desc') }}</p>
                                </div>
                            </a>

                            <a href="{{ route('register') }}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-10 h-10 rounded-lg bg-[#e0f2f1] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-gift text-[#0F696D]"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.market_menu.free_trial') }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('navbar.market_menu.free_trial_desc') }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>


        </div>

        {{-- Left Actions Section (Left for RTL) --}}
        <div
            class="flex items-center gap-2 sm:gap-3 xl:gap-6 shrink-0 {{ app()->getLocale() == 'ar' ? 'flex-row' : 'flex-row-reverse' }}">

            {{-- Let's Meet Link --}}
            <a href="{{ route('company.show', ['page' => 'contact']) }}"
                class="hidden 2xl:block text-[#00838f] font-bold text-sm hover:underline decoration-2 underline-offset-4 whitespace-nowrap">
                {{ __('navbar.lets_meet') }}
            </a>

            {{-- Country Switcher (Globe Icon) --}}
            <div class="relative group hidden lg:block">
                <button
                    class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-[#e0f2f1] text-gray-700 hover:text-[#00838f] transition-colors cursor-pointer">
                    <i class="fa-solid fa-globe text-lg"></i>
                </button>

                {{-- Countries Dropdown Menu --}}
                <div
                    class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-64 bg-white rounded-xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[100]">
                    <div class="p-3">
                        {{-- Countries Section --}}
                        <div class="px-3 py-2 border-b border-gray-100 mb-2">
                            <p class="text-xs font-bold text-gray-500 uppercase">{{ __('navbar.change_country') }}</p>
                        </div>

                        <div class="space-y-1 max-h-72 overflow-y-auto">
                            {{-- UAE --}}
                            <a href="{{ route('markets.show', ['page' => 'uae']) }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050ea0f413f2695ebc39_uae-flag-32.webp"
                                    alt="UAE" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">
                                        {{ __('navbar.countries.uae') }}
                                    </p>
                                </div>
                            </a>

                            {{-- Saudi Arabia --}}
                            <a href="{{ route('markets.show', ['page' => 'saudi']) }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050da4bd408ef8efa17a_saudi-flag-32.webp"
                                    alt="Saudi" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">
                                        {{ __('navbar.countries.saudi') }}
                                    </p>
                                </div>
                            </a>

                            {{-- Egypt --}}
                            <a href="{{ route('markets.show', ['page' => 'egypt']) }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d809a3e529cea2377_egypt-flag-32.webp"
                                    alt="Egypt" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">
                                        {{ __('navbar.countries.egypt') }}
                                    </p>
                                </div>
                            </a>

                            {{-- Jordan --}}
                            <a href="{{ route('markets.show', ['page' => 'jordan']) }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d75eaf45083632b30_jordan-flag-32.webp"
                                    alt="Jordan" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">
                                        {{ __('navbar.countries.jordan') }}
                                    </p>
                                </div>
                            </a>

                            {{-- Kuwait --}}
                            <a href="{{ route('markets.show', ['page' => 'kuwait']) }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d608741b4a2232cd0_kuwait-flag-32.webp"
                                    alt="Kuwait" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">
                                        {{ __('navbar.countries.kuwait') }}
                                    </p>
                                </div>
                            </a>

                            {{-- Iraq --}}
                            <a href="{{ route('markets.show', ['page' => 'iraq']) }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d1c7325da5123cca9_iraq-flag-32.webp"
                                    alt="Iraq" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">
                                        {{ __('navbar.countries.iraq') }}
                                    </p>
                                </div>
                            </a>

                            {{-- Middle East (General) --}}
                            <a href="{{ route('markets.show', ['page' => 'mena']) }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item border-t border-gray-100 mt-2 pt-3">
                                <div
                                    class="w-6 h-6 rounded-sm bg-gradient-to-br from-[#00838f] to-[#006064] flex items-center justify-center">
                                    <i class="fa-solid fa-earth-americas text-white text-xs"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">
                                        {{ __('navbar.countries.mena') }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Language Switcher --}}
            <div class="relative group hidden lg:block">
                <button
                    class="flex items-center gap-2 text-gray-800 font-semibold text-sm cursor-pointer hover:text-[#00838f] transition-colors px-3 py-2 rounded-full hover:bg-[#e0f2f1]">
                    <i class="fa-solid fa-language text-lg"></i>
                    <span>{{ __('navbar.language') }}</span>
                    <i class="fa-solid fa-chevron-down text-[10px] opacity-60"></i>
                </button>

                {{-- Languages Dropdown Menu --}}
                <div
                    class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-full mt-2 w-48 bg-white rounded-xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[100]">
                    <div class="p-3">
                        <div class="px-3 py-2 border-b border-gray-100 mb-2">
                            <p class="text-xs font-bold text-gray-500 uppercase">{{ __('navbar.change_language') }}</p>
                        </div>

                        <div class="space-y-1">
                            {{-- Arabic --}}
                            <a href="{{ route('locale.switch', 'ar') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item {{ app()->getLocale() == 'ar' ? 'bg-[#e0f2f1]' : '' }}">
                                <div
                                    class="w-6 h-6 rounded-full {{ app()->getLocale() == 'ar' ? 'bg-[#00838f]' : 'bg-gray-200' }} flex items-center justify-center">
                                    <span
                                        class="{{ app()->getLocale() == 'ar' ? 'text-white' : 'text-gray-700' }} text-xs font-bold">ع</span>
                                </div>
                                <div class="flex-1">
                                    <p
                                        class="text-sm font-semibold {{ app()->getLocale() == 'ar' ? 'text-[#00838f]' : 'text-gray-800 group-hover/item:text-[#00838f]' }}">
                                        العربية</p>
                                </div>
                                @if(app()->getLocale() == 'ar')
                                <i class="fa-solid fa-check text-[#00838f] text-sm"></i>
                                @endif
                            </a>

                            {{-- English --}}
                            <a href="{{ route('locale.switch', 'en') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item {{ app()->getLocale() == 'en' ? 'bg-[#e0f2f1]' : '' }}">
                                <div
                                    class="w-6 h-6 rounded-full {{ app()->getLocale() == 'en' ? 'bg-[#00838f]' : 'bg-gray-200' }} flex items-center justify-center">
                                    <span
                                        class="{{ app()->getLocale() == 'en' ? 'text-white' : 'text-gray-700' }} text-xs font-bold">EN</span>
                                </div>
                                <div class="flex-1">
                                    <p
                                        class="text-sm font-semibold {{ app()->getLocale() == 'en' ? 'text-[#00838f]' : 'text-gray-800 group-hover/item:text-[#00838f]' }}">
                                        English</p>
                                </div>
                                @if(app()->getLocale() == 'en')
                                <i class="fa-solid fa-check text-[#00838f] text-sm"></i>
                                @endif
                            </a>

                            {{-- French --}}
                            <a href="{{ route('locale.switch', 'fr') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item {{ app()->getLocale() == 'fr' ? 'bg-[#e0f2f1]' : '' }}">
                                <div
                                    class="w-6 h-6 rounded-full {{ app()->getLocale() == 'fr' ? 'bg-[#00838f]' : 'bg-gray-200' }} flex items-center justify-center">
                                    <span
                                        class="{{ app()->getLocale() == 'fr' ? 'text-white' : 'text-gray-700' }} text-xs font-bold">FR</span>
                                </div>
                                <div class="flex-1">
                                    <p
                                        class="text-sm font-semibold {{ app()->getLocale() == 'fr' ? 'text-[#00838f]' : 'text-gray-800 group-hover/item:text-[#00838f]' }}">
                                        Français</p>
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
                                    <span
                                        class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.profile.dashboard') }}</span>
                                </a>

                                <a href="{{ route('profile.index') }}"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                    <i class="fa-solid fa-user text-[#00838f]"></i>
                                    <span
                                        class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.profile.profile') }}</span>
                                </a>

                                <a href="{{ route('dashboard.file-manager') }}"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                    <i class="fa-solid fa-folder-open text-[#00838f]"></i>
                                    <span
                                        class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.profile.file_manager') }}</span>
                                </a>

                                <a href="{{ route('documents.index') }}"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                    <i class="fa-solid fa-file-lines text-[#00838f]"></i>
                                    <span
                                        class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.profile.documents') }}</span>
                                </a>

                                <a href="{{ route('dashboard.settings') }}"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                    <i class="fa-solid fa-gear text-[#00838f]"></i>
                                    <span
                                        class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">{{ __('navbar.profile.settings') }}</span>
                                </a>

                                <div class="border-t border-gray-100 my-2"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-red-50 transition-colors group/item">
                                        <i class="fa-solid fa-right-from-bracket text-red-500"></i>
                                        <span
                                            class="text-sm font-semibold text-gray-800 group-hover/item:text-red-500">{{ __('navbar.profile.logout') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                {{-- Login Button (Ghost/Outline style) --}}
                <a href="{{ route('login') }}"
                    class="hidden lg:flex items-center justify-center border border-gray-400 text-gray-800 font-semibold py-2 px-6 rounded-full hover:bg-gray-50 transition duration-200 text-sm h-10 min-w-[90px] whitespace-nowrap">
                    {{ __('navbar.auth.login') }}
                </a>

                {{-- Request Demo Button (Solid Teal style) --}}
                <a href="{{ route('register') }}"
                    class="hidden lg:flex items-center justify-center bg-[#00838f] text-white font-bold py-2 px-6 rounded-full hover:bg-[#006064] transition duration-200 shadow-md hover:shadow-lg text-sm h-10 whitespace-nowrap">
                    {{ __('navbar.auth.demo') }}
                </a>
                @endauth
            </div>

            {{-- Mobile Menu Toggle (Visible only on mobile) --}}
            <button class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/70 bg-white/90 text-gray-700 shadow-sm transition hover:border-[#bfe6e5] hover:text-[#00838f]" id="mobile-menu-button" aria-label="Open website menu">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>

        </div>
    </div>
</nav>

{{-- Mobile Menu Overlay --}}
<div class="fixed inset-0 bg-black bg-opacity-50 z-[50] hidden transition-opacity duration-300 pointer-events-none"
    id="mobile-menu-overlay"></div>

{{-- Mobile Menu Sidebar --}}
<div class="fixed top-0 {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} h-full w-80 bg-white shadow-2xl z-[80] transform {{ app()->getLocale() == 'ar' ? 'translate-x-full' : '-translate-x-full' }} transition-transform duration-300 ease-in-out"
    id="mobile-menu-sidebar" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="flex flex-col h-full">

        {{-- Header --}}
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logoV1.svg') }}" alt="Corewise" class="h-10 w-10">
                <span class="text-xl font-black text-gray-800">
                    Core<span class="text-[#00838f]">wise</span>
                </span>
            </div>
            <button class="text-gray-600 hover:text-gray-800 text-2xl" id="mobile-menu-close">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        {{-- Menu Content --}}
        <div class="flex-1 overflow-y-auto p-6">

            @auth
            {{-- User Info --}}
            <div class="flex items-center gap-3 p-4 bg-[#e0f2f1] rounded-xl mb-6">
                <div class="relative">
                    @if(Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar_url }}"
                        alt="{{ Auth::user()->name }}"
                        id="mobile-menu-avatar"
                        class="w-12 h-12 rounded-full object-cover shadow-md">
                    @else
                    <div
                        class="w-12 h-12 rounded-full bg-gradient-to-br from-[#00838f] to-[#006064] flex items-center justify-center text-white font-bold text-lg shadow-md">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    @endif
                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white">
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate" title="{{ Auth::user()->email }}">{{ Auth::user()->email }}</p>
                </div>
            </div>
            @endauth

            {{-- Navigation Links --}}
            <div class="space-y-2 mb-6">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group {{ request()->routeIs('home') ? 'bg-[#e0f2f1]' : '' }}">
                    <i class="fa-solid fa-house text-[#00838f]"></i>
                    <span
                        class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-[#00838f]' : 'text-gray-800 group-hover:text-[#00838f]' }}">{{ __('navbar.home') }}</span>
                </a>
                <a href="{{ route('solutions.show', ['page' => 'hr-system']) }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group">
                    <i class="fa-solid fa-layer-group text-[#00838f]"></i>
                    <span
                        class="text-sm font-semibold text-gray-800 group-hover:text-[#00838f]">{{ __('navbar.programs') }}</span>
                </a>
                <a href="{{ route('careers.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group">
                    <i class="fa-solid fa-user-tie text-[#00838f]"></i>
                    <span
                        class="text-sm font-semibold text-gray-800 group-hover:text-[#00838f]">{{ __('navbar.careers') }}</span>
                </a>
                <a href="{{ route('pricing') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group {{ request()->routeIs('pricing') ? 'bg-[#e0f2f1]' : '' }}">
                    <i class="fa-solid fa-tags text-[#00838f]"></i>
                    <span
                        class="text-sm font-semibold {{ request()->routeIs('pricing') ? 'text-[#00838f]' : 'text-gray-800 group-hover:text-[#00838f]' }}">{{ __('navbar.market_menu.pricing') }}</span>
                </a>
                @auth
                <a href="{{ route('dashboard.chat') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group {{ request()->routeIs('dashboard.chat*') ? 'bg-[#e0f2f1]' : '' }}">
                    <i class="fa-solid fa-comments text-[#00838f]"></i>
                    <span
                        class="text-sm font-semibold {{ request()->routeIs('dashboard.chat*') ? 'text-[#00838f]' : 'text-gray-800 group-hover:text-[#00838f]' }}">{{ __('navbar.chat') }}</span>
                </a>
                <a href="{{ route('chatbot.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group {{ request()->routeIs('chatbot.index') ? 'bg-[#e0f2f1]' : '' }}">
                    <i class="fa-solid fa-robot text-[#00838f]"></i>
                    <span
                        class="text-sm font-semibold {{ request()->routeIs('chatbot.index') ? 'text-[#00838f]' : 'text-gray-800 group-hover:text-[#00838f]' }}">Corewise (Chatbot)</span>
                </a>
                @endauth
            </div>

            @auth
            {{-- Profile Links --}}
            <div class="border-t border-gray-200 pt-4 mb-6">
                <p class="text-xs font-bold text-gray-500 uppercase mb-3 px-4">{{ __('navbar.account') }}</p>
                <div class="space-y-2">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group">
                        <i class="fa-solid fa-gauge text-[#00838f]"></i>
                        <span
                            class="text-sm font-semibold text-gray-800 group-hover:text-[#00838f]">{{ __('navbar.profile.dashboard') }}</span>
                    </a>
                    <a href="{{ route('profile.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group">
                        <i class="fa-solid fa-user text-[#00838f]"></i>
                        <span
                            class="text-sm font-semibold text-gray-800 group-hover:text-[#00838f]">{{ __('navbar.profile.profile') }}</span>
                    </a>
                    <a href="{{ route('dashboard.file-manager') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group">
                        <i class="fa-solid fa-folder-open text-[#00838f]"></i>
                        <span
                            class="text-sm font-semibold text-gray-800 group-hover:text-[#00838f]">{{ __('navbar.profile.file_manager') }}</span>
                    </a>
                    <a href="{{ route('documents.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group">
                        <i class="fa-solid fa-file-lines text-[#00838f]"></i>
                        <span
                            class="text-sm font-semibold text-gray-800 group-hover:text-[#00838f]">{{ __('navbar.profile.documents') }}</span>
                    </a>
                    <a href="{{ route('dashboard.settings') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors group">
                        <i class="fa-solid fa-gear text-[#00838f]"></i>
                        <span
                            class="text-sm font-semibold text-gray-800 group-hover:text-[#00838f]">{{ __('navbar.profile.settings') }}</span>
                    </a>
                </div>
            </div>
            @endauth

            {{-- Language Switcher --}}
            <div class="border-t border-gray-200 pt-4 mb-6">
                <p class="text-xs font-bold text-gray-500 uppercase mb-3 px-4">{{ __('navbar.change_language') }}</p>
                <div class="space-y-2">
                    <a href="{{ route('locale.switch', 'ar') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors {{ app()->getLocale() == 'ar' ? 'bg-[#e0f2f1]' : '' }}">
                        <div
                            class="w-8 h-8 rounded-full {{ app()->getLocale() == 'ar' ? 'bg-[#00838f]' : 'bg-gray-200' }} flex items-center justify-center">
                            <span
                                class="{{ app()->getLocale() == 'ar' ? 'text-white' : 'text-gray-700' }} text-xs font-bold">ع</span>
                        </div>
                        <span
                            class="text-sm font-semibold {{ app()->getLocale() == 'ar' ? 'text-[#00838f]' : 'text-gray-800' }}">العربية</span>
                        @if(app()->getLocale() == 'ar')
                        <i class="fa-solid fa-check text-[#00838f] text-sm mr-auto"></i>
                        @endif
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors {{ app()->getLocale() == 'en' ? 'bg-[#e0f2f1]' : '' }}">
                        <div
                            class="w-8 h-8 rounded-full {{ app()->getLocale() == 'en' ? 'bg-[#00838f]' : 'bg-gray-200' }} flex items-center justify-center">
                            <span
                                class="{{ app()->getLocale() == 'en' ? 'text-white' : 'text-gray-700' }} text-xs font-bold">EN</span>
                        </div>
                        <span
                            class="text-sm font-semibold {{ app()->getLocale() == 'en' ? 'text-[#00838f]' : 'text-gray-800' }}">English</span>
                        @if(app()->getLocale() == 'en')
                        <i class="fa-solid fa-check text-[#00838f] text-sm mr-auto"></i>
                        @endif
                    </a>
                    <a href="{{ route('locale.switch', 'fr') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-[#e0f2f1] transition-colors {{ app()->getLocale() == 'fr' ? 'bg-[#e0f2f1]' : '' }}">
                        <div
                            class="w-8 h-8 rounded-full {{ app()->getLocale() == 'fr' ? 'bg-[#00838f]' : 'bg-gray-200' }} flex items-center justify-center">
                            <span
                                class="{{ app()->getLocale() == 'fr' ? 'text-white' : 'text-gray-700' }} text-xs font-bold">FR</span>
                        </div>
                        <span
                            class="text-sm font-semibold {{ app()->getLocale() == 'fr' ? 'text-[#00838f]' : 'text-gray-800' }}">Français</span>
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
