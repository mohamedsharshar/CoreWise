{{-- Navigation Bar Component --}}
<nav class="w-full fixed top-0 left-0 right-0 bg-[#E7E9F8] backdrop-blur-sm z-[60] shadow-sm">
    <div class="max-w-[1400px] mx-auto flex items-center justify-between py-3 px-4 md:px-8 font-sans">
    
    {{-- Logo Section (Right for RTL) --}}
    <div class="flex items-center shrink-0">
        <a href="/" class="flex items-center gap-2">
            {{-- HR Genie Text Logo --}}
            <span class="text-2xl font-black tracking-tight text-gray-800">
                HR<span class="text-[#00838f]">Genie</span>
            </span>
        </a>
    </div>

    {{-- Center Pill Menu (Hidden on mobile) --}}
    <div class="hidden lg:flex items-center bg-[#E7EDFA] backdrop-blur-sm border border-white/50 rounded-full px-6 py-2.5 shadow-sm gap-6 mx-4">
        
        {{-- Menu Item 1 --}}
        <div class="relative group cursor-pointer">
            <button class="flex items-center gap-1.5 text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors">
                برامج HR Genie
                <i class="fa-solid fa-chevron-down text-[10px] pt-0.5 opacity-60"></i>
            </button>
        </div>

        {{-- Menu Item 2 --}}
        <div class="relative group cursor-pointer">
            <button class="flex items-center gap-1.5 text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors">
                الموارد
                <i class="fa-solid fa-chevron-down text-[10px] pt-0.5 opacity-60"></i>
            </button>
        </div>

        {{-- Menu Item 3 --}}
        <div class="relative group cursor-pointer">
            <button class="flex items-center gap-1.5 text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors">
                من نحن
                <i class="fa-solid fa-chevron-down text-[10px] pt-0.5 opacity-60"></i>
            </button>
        </div>

        {{-- Menu Item 4 --}}
        <div class="relative group cursor-pointer">
            <button class="flex items-center gap-1.5 text-gray-700 hover:text-[#00838f] font-medium text-sm transition-colors">
                السوق
                <i class="fa-solid fa-chevron-down text-[10px] pt-0.5 opacity-60"></i>
            </button>
        </div>

    </div>

    {{-- Left Actions Section (Left for RTL) --}}
    <div class="flex items-center gap-4 xl:gap-6 shrink-0">
        
        {{-- Let's Meet Link --}}
        <a href="#contact" class="hidden xl:block text-[#00838f] font-bold text-sm hover:underline decoration-2 underline-offset-4">
            لنلتقي!
        </a>

        {{-- Country/Language Switcher --}}
        <div class="relative group">
            <button class="flex items-center gap-2 text-gray-800 font-semibold text-sm cursor-pointer hover:text-[#00838f] transition-colors">
                <i class="fa-solid fa-globe text-lg"></i>
                <span class="hidden sm:inline">العربية</span>
                <i class="fa-solid fa-chevron-down text-[10px] opacity-60"></i>
            </button>
            
            {{-- Dropdown Menu --}}
            <div class="absolute left-0 top-full mt-2 w-72 bg-white rounded-xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[100]">
                <div class="p-3">
                    {{-- Countries Section --}}
                    <div class="mb-3">
                        <div class="px-3 py-2 border-b border-gray-100 mb-2">
                            <p class="text-xs font-bold text-gray-500 uppercase">تغيير الدولة</p>
                        </div>
                        
                        <div class="space-y-1">
                            {{-- UAE --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050ea0f413f2695ebc39_uae-flag-32.webp" alt="UAE" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">الإمارات العربية المتحدة</p>
                                </div>
                            </a>
                            
                            {{-- Saudi Arabia --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050da4bd408ef8efa17a_saudi-flag-32.webp" alt="Saudi" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">المملكة العربية السعودية</p>
                                </div>
                            </a>
                            
                            {{-- Egypt --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d809a3e529cea2377_egypt-flag-32.webp" alt="Egypt" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">مصر</p>
                                </div>
                            </a>
                            
                            {{-- Jordan --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d75eaf45083632b30_jordan-flag-32.webp" alt="Jordan" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">الأردن</p>
                                </div>
                            </a>
                            
                            {{-- Kuwait --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d608741b4a2232cd0_kuwait-flag-32.webp" alt="Kuwait" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">الكويت</p>
                                </div>
                            </a>
                            
                            {{-- Iraq --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <img src="https://cdn.prod.website-files.com/6512cbc4fa8d0ecb482a233b/6964050d1c7325da5123cca9_iraq-flag-32.webp" alt="Iraq" class="w-6 h-6 rounded-sm object-cover">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">العراق</p>
                                </div>
                            </a>
                            
                            {{-- Middle East (General) --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item border-t border-gray-100 mt-2 pt-3">
                                <div class="w-6 h-6 rounded-sm bg-gradient-to-br from-[#00838f] to-[#006064] flex items-center justify-center">
                                    <i class="fa-solid fa-globe text-white text-xs"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">الشرق الأوسط</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    {{-- Languages Section --}}
                    <div class="border-t border-gray-200 pt-3">
                        <div class="px-3 py-2 mb-2">
                            <p class="text-xs font-bold text-gray-500 uppercase">اللغة</p>
                        </div>
                        
                        <div class="space-y-1">
                            {{-- Arabic --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item bg-[#e0f2f1]">
                                <div class="w-6 h-6 rounded-full bg-[#00838f] flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">ع</span>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-[#00838f]">العربية</p>
                                </div>
                                <i class="fa-solid fa-check text-[#00838f] text-sm"></i>
                            </a>
                            
                            {{-- English --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-700 text-xs font-bold">EN</span>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">English</p>
                                </div>
                            </a>
                            
                            {{-- French --}}
                            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-700 text-xs font-bold">FR</span>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">Français</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center gap-3">
            @auth
                {{-- Profile Dropdown --}}
                <div class="relative group">
                    <button class="flex items-center gap-2 hover:opacity-80 transition">
                        <div class="relative">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#00838f] to-[#006064] flex items-center justify-center text-white font-bold shadow-md">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            {{-- Green Online Indicator --}}
                            <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-[#E7E9F8]"></div>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] text-gray-600 hidden md:block"></i>
                    </button>
                    
                    {{-- Profile Dropdown Menu --}}
                    <div class="absolute left-0 top-full mt-2 w-64 bg-white rounded-xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[100]">
                        <div class="p-3">
                            {{-- User Info --}}
                            <div class="px-3 py-3 border-b border-gray-100 mb-2">
                                <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ Auth::user()->email }}</p>
                            </div>
                            
                            {{-- Menu Items --}}
                            <div class="space-y-1">
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                    <i class="fa-solid fa-gauge text-[#00838f]"></i>
                                    <span class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">لوحة التحكم</span>
                                </a>
                                
                                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                    <i class="fa-solid fa-user text-[#00838f]"></i>
                                    <span class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">الملف الشخصي</span>
                                </a>
                                
                                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#e0f2f1] transition-colors group/item">
                                    <i class="fa-solid fa-gear text-[#00838f]"></i>
                                    <span class="text-sm font-semibold text-gray-800 group-hover/item:text-[#00838f]">الإعدادات</span>
                                </a>
                                
                                <div class="border-t border-gray-100 my-2"></div>
                                
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-red-50 transition-colors group/item">
                                        <i class="fa-solid fa-right-from-bracket text-red-500"></i>
                                        <span class="text-sm font-semibold text-gray-800 group-hover/item:text-red-500">تسجيل الخروج</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                {{-- Login Button (Ghost/Outline style) --}}
                <a href="{{ route('login') }}" class="hidden md:flex items-center justify-center border border-gray-400 text-gray-800 font-semibold py-2 px-6 rounded-full hover:bg-gray-50 transition duration-200 text-sm h-10 min-w-[90px]">
                    تسجيل الدخول
                </a>

                {{-- Request Demo Button (Solid Teal style) --}}
                <a href="{{ route('register') }}" class="flex items-center justify-center bg-[#00838f] text-white font-bold py-2 px-6 rounded-full hover:bg-[#006064] transition duration-200 shadow-md hover:shadow-lg text-sm h-10 whitespace-nowrap">
                    طلب عرض توضيحي
                </a>
            @endauth
        </div>

        {{-- Mobile Menu Toggle (Visible only on mobile) --}}
        <button class="lg:hidden text-gray-700 text-2xl ml-2" id="mobile-menu-button">
            <i class="fa-solid fa-bars"></i>
        </button>

    </div>
    </div>
</nav>

{{-- Mobile Menu --}}
<div class="hidden lg:hidden fixed top-[60px] left-0 right-0 bg-white border-b border-gray-200 shadow-lg z-40" id="mobile-menu">
    <div class="px-4 py-4 space-y-3">
        <a href="#features" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-[#00838f] rounded-lg transition">
            برامج HR Genie
        </a>
        <a href="#modules" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-[#00838f] rounded-lg transition">
            الموارد
        </a>
        <a href="#pricing" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-[#00838f] rounded-lg transition">
            من نحن
        </a>
        <a href="#contact" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-[#00838f] rounded-lg transition">
            السوق
        </a>
        <a href="#contact" class="block px-4 py-2 text-[#00838f] font-semibold hover:bg-gray-50 rounded-lg transition">
            لنلتقي!
        </a>
        @guest
            <a href="{{ route('login') }}" class="block px-4 py-2 text-center text-gray-700 border border-gray-300 rounded-full hover:border-[#00838f] hover:text-[#00838f] transition">
                تسجيل الدخول
            </a>
        @endguest
    </div>
</div>

{{-- Spacer for fixed nav --}}
<div class="h-[60px]"></div>

{{-- Mobile Menu Toggle Script --}}
<script>
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
