<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HR Genie - نظام إدارة الموارد البشرية الذكي</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-white">
    
    {{-- Success Message --}}
    @if (session('success'))
        <div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 animate-fade-in">
            <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.animate-fade-in').style.opacity = '0';
                setTimeout(() => {
                    document.querySelector('.animate-fade-in').remove();
                }, 500);
            }, 3000);
        </script>
    @endif
    
    {{-- Navigation --}}
    <nav class="fixed w-full bg-white border-b border-gray-200 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                {{-- Logo --}}
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <img src="/images/logo.png" alt="HR Genie" class="h-10">
                    </a>
                </div>
                
                {{-- Desktop Menu --}}
                <div class="hidden lg:flex items-center space-x-8 space-x-reverse">
                    {{-- Dropdown: HR Software --}}
                    <div class="relative group">
                        <button class="flex items-center gap-1 text-gray-700 hover:text-[#0d7e8c] transition font-medium py-2">
                            برامج الموارد البشرية
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                    
                    {{-- Dropdown: Resources --}}
                    <div class="relative group">
                        <button class="flex items-center gap-1 text-gray-700 hover:text-[#0d7e8c] transition font-medium py-2">
                            الموارد
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                    
                    {{-- Dropdown: About Us --}}
                    <div class="relative group">
                        <button class="flex items-center gap-1 text-gray-700 hover:text-[#0d7e8c] transition font-medium py-2">
                            من نحن
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                    
                    {{-- Dropdown: Marketplace --}}
                    <div class="relative group">
                        <button class="flex items-center gap-1 text-gray-700 hover:text-[#0d7e8c] transition font-medium py-2">
                            السوق
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                    
                    {{-- Let's Meet --}}
                    <a href="#contact" class="text-[#0d7e8c] hover:text-[#0a6270] transition font-semibold py-2">
                        لنلتقي!
                    </a>
                </div>
                
                {{-- Right Side Actions --}}
                <div class="flex items-center gap-4">
                    {{-- Language Selector --}}
                    <button class="hidden lg:flex items-center gap-2 text-gray-700 hover:text-[#0d7e8c] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="font-medium">العربية</span>
                    </button>
                    
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-6 py-2.5 text-sm font-semibold text-white bg-[#0d7e8c] rounded-full hover:bg-[#0a6270] transition">
                            لوحة التحكم
                        </a>
                    @else
                        {{-- Login Button --}}
                        <a href="{{ route('login') }}" class="hidden lg:block px-6 py-2.5 text-sm font-semibold text-gray-700 border border-gray-300 rounded-full hover:border-[#0d7e8c] hover:text-[#0d7e8c] transition">
                            تسجيل الدخول
                        </a>
                        
                        {{-- Request Demo Button --}}
                        <a href="{{ route('register') }}" class="px-6 py-2.5 text-sm font-semibold text-white bg-[#0d7e8c] rounded-full hover:bg-[#0a6270] transition shadow-md hover:shadow-lg">
                            طلب عرض توضيحي
                        </a>
                    @endauth
                    
                    {{-- Mobile Menu Button --}}
                    <button class="lg:hidden p-2 text-gray-700 hover:text-[#0d7e8c]" id="mobile-menu-button">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        {{-- Mobile Menu --}}
        <div class="hidden lg:hidden border-t border-gray-200" id="mobile-menu">
            <div class="px-4 py-4 space-y-3">
                <a href="#features" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-[#0d7e8c] rounded-lg transition">
                    برامج الموارد البشرية
                </a>
                <a href="#modules" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-[#0d7e8c] rounded-lg transition">
                    الموارد
                </a>
                <a href="#pricing" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-[#0d7e8c] rounded-lg transition">
                    من نحن
                </a>
                <a href="#contact" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-[#0d7e8c] rounded-lg transition">
                    السوق
                </a>
                <a href="#contact" class="block px-4 py-2 text-[#0d7e8c] font-semibold hover:bg-gray-50 rounded-lg transition">
                    لنلتقي!
                </a>
                @guest
                    <a href="{{ route('login') }}" class="block px-4 py-2 text-center text-gray-700 border border-gray-300 rounded-full hover:border-[#0d7e8c] hover:text-[#0d7e8c] transition">
                        تسجيل الدخول
                    </a>
                @endguest
            </div>
        </div>
    </nav>
    
    {{-- Mobile Menu Toggle Script --}}
    <script>
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>

    {{-- Hero Section --}}
    <section class="pt-32 pb-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-[#effdfe] via-white to-[#defbfd]">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    @auth
                        <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                            مرحباً 
                            <span class="text-[#0d7e8c]">{{ Auth::user()->name }}</span>
                            👋
                        </h1>
                        <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                            سعداء بوجودك معنا! استكشف جميع أدوات الموارد البشرية والمساعد الذكي المتاحة لك.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('dashboard') }}" class="px-8 py-4 text-lg font-semibold text-white bg-[#0d7e8c] rounded-lg hover:bg-[#0a6270] transition shadow-lg hover:shadow-xl text-center">
                                انتقل إلى لوحة التحكم
                            </a>
                            <a href="#features" class="px-8 py-4 text-lg font-semibold text-[#0d7e8c] bg-white border-2 border-[#0d7e8c] rounded-lg hover:bg-[#defbfd] transition text-center">
                                استكشف المميزات
                            </a>
                        </div>
                    @else
                        <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                            نظام إدارة الموارد البشرية
                            <span class="text-[#0d7e8c]">الذكي</span>
                        </h1>
                        <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                            حلول متكاملة لإدارة الموارد البشرية مدعومة بالذكاء الاصطناعي. وفر الوقت، زد الإنتاجية، وحسّن تجربة الموظفين.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('register') }}" class="px-8 py-4 text-lg font-semibold text-white bg-[#0d7e8c] rounded-lg hover:bg-[#0a6270] transition shadow-lg hover:shadow-xl text-center">
                                ابدأ تجربتك المجانية
                            </a>
                            <a href="#demo" class="px-8 py-4 text-lg font-semibold text-[#0d7e8c] bg-white border-2 border-[#0d7e8c] rounded-lg hover:bg-[#defbfd] transition text-center">
                                شاهد العرض التوضيحي
                            </a>
                        </div>
                    @endauth
                    <div class="mt-8 flex items-center gap-8 text-sm text-gray-600">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>بدون بطاقة ائتمان</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>إعداد سريع</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>دعم فني 24/7</span>
                        </div>
                    </div>
                </div>
                
                <div class="relative">
                    <div class="relative z-10 bg-white rounded-2xl shadow-2xl p-8">
                        <img src="https://placehold.co/600x400/0d7e8c/ffffff?text=HR+Dashboard" alt="HR Dashboard" class="rounded-lg w-full">
                    </div>
                    <div class="absolute -bottom-4 -right-4 w-full h-full bg-[#defbfd] rounded-2xl"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats Section --}}
    <section class="py-16 bg-[#0d7e8c]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-white mb-2">500+</div>
                    <div class="text-[#defbfd]">شركة تثق بنا</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">50K+</div>
                    <div class="text-[#defbfd]">موظف نشط</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">99.9%</div>
                    <div class="text-[#defbfd]">وقت التشغيل</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">4.9/5</div>
                    <div class="text-[#defbfd]">تقييم العملاء</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="py-20 px-4 sm:px-6 lg:px-8 bg-[#effdfe]">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">مميزات استثنائية لإدارة أفضل</h2>
                <p class="text-xl text-gray-600">كل ما تحتاجه لإدارة موارد بشرية فعالة في مكان واحد</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Feature 1 --}}
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-[#defbfd] rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#0d7e8c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">إدارة الموظفين</h3>
                    <p class="text-gray-600">نظام متكامل لإدارة بيانات الموظفين، الحضور، والإجازات بكل سهولة</p>
                </div>
                
                {{-- Feature 2 --}}
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-[#defbfd] rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#0d7e8c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">نظام الرواتب</h3>
                    <p class="text-gray-600">حساب الرواتب تلقائياً مع الخصومات والبدلات والتأمينات</p>
                </div>
                
                {{-- Feature 3 --}}
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-[#defbfd] rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#0d7e8c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">التوظيف الذكي</h3>
                    <p class="text-gray-600">نظام ATS مدعوم بالذكاء الاصطناعي لتسريع عملية التوظيف</p>
                </div>
                
                {{-- Feature 4 --}}
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-[#defbfd] rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#0d7e8c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">تتبع الحضور</h3>
                    <p class="text-gray-600">تتبع دقيق للحضور والانصراف مع تقارير تفصيلية</p>
                </div>
                
                {{-- Feature 5 --}}
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-[#defbfd] rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#0d7e8c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">تقارير وتحليلات</h3>
                    <p class="text-gray-600">تقارير شاملة ورؤى تحليلية لاتخاذ قرارات مستنيرة</p>
                </div>
                
                {{-- Feature 6 --}}
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-[#defbfd] rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#0d7e8c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">مساعد HR الذكي</h3>
                    <p class="text-gray-600">دردشة ذكية للإجابة على استفسارات الموظفين فوراً</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Modules Section --}}
    <section id="modules" class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">وحدات متكاملة لكل احتياجاتك</h2>
                <p class="text-xl text-gray-600">منصة شاملة تغطي جميع جوانب إدارة الموارد البشرية</p>
            </div>
            
            <div class="grid lg:grid-cols-2 gap-12">
                {{-- Module 1 --}}
                <div class="flex gap-6">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0d7e8c] to-[#0a6270] rounded-xl flex items-center justify-center text-white text-2xl font-bold">
                            01
                        </div>
                    </div>
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3">إدارة البيانات الأساسية</h3>
                        <p class="text-gray-600 mb-4">إدارة شاملة لبيانات الموظفين، المستندات، الهيكل التنظيمي، والأصول</p>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                ملفات الموظفين الرقمية
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                إدارة المستندات والعقود
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                تتبع الأصول والمعدات
                            </li>
                        </ul>
                    </div>
                </div>
                
                {{-- Module 2 --}}
                <div class="flex gap-6">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0d7e8c] to-[#0a6270] rounded-xl flex items-center justify-center text-white text-2xl font-bold">
                            02
                        </div>
                    </div>
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3">الرواتب والمزايا</h3>
                        <p class="text-gray-600 mb-4">نظام رواتب متقدم مع حسابات تلقائية ومتوافق مع القوانين المحلية</p>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                حساب الرواتب التلقائي
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                إدارة البدلات والخصومات
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                تكامل مع الأنظمة البنكية
                            </li>
                        </ul>
                    </div>
                </div>
                
                {{-- Module 3 --}}
                <div class="flex gap-6">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0d7e8c] to-[#0a6270] rounded-xl flex items-center justify-center text-white text-2xl font-bold">
                            03
                        </div>
                    </div>
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3">الحضور والانصراف</h3>
                        <p class="text-gray-600 mb-4">تتبع دقيق للحضور مع تكامل مع أجهزة البصمة والموقع الجغرافي</p>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                تسجيل الحضور بالبصمة
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                تتبع الموقع الجغرافي
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                إدارة الورديات والمناوبات
                            </li>
                        </ul>
                    </div>
                </div>
                
                {{-- Module 4 --}}
                <div class="flex gap-6">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#0d7e8c] to-[#0a6270] rounded-xl flex items-center justify-center text-white text-2xl font-bold">
                            04
                        </div>
                    </div>
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3">التوظيف والاختيار</h3>
                        <p class="text-gray-600 mb-4">نظام ATS ذكي لإدارة عملية التوظيف من البداية للنهاية</p>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                تحليل السير الذاتية بالذكاء الاصطناعي
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                إدارة المقابلات والتقييمات
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#0d7e8c]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                نشر الوظائف على منصات متعددة
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- AI Assistant Section --}}
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-[#0d7e8c] to-[#0a6270] text-white">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold mb-6">مساعد HR الذكي المدعوم بالذكاء الاصطناعي</h2>
                    <p class="text-xl text-[#defbfd] mb-8">
                        احصل على إجابات فورية لجميع استفساراتك المتعلقة بالموارد البشرية. مساعدنا الذكي متاح 24/7 لمساعدتك.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-300 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <h4 class="font-semibold mb-1">إجابات فورية</h4>
                                <p class="text-[#defbfd]">احصل على إجابات دقيقة لأسئلتك حول السياسات والإجراءات</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-300 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <h4 class="font-semibold mb-1">تحليل البيانات</h4>
                                <p class="text-[#defbfd]">احصل على رؤى وتحليلات من بيانات الموارد البشرية</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-300 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <h4 class="font-semibold mb-1">توصيات ذكية</h4>
                                <p class="text-[#defbfd]">احصل على توصيات مخصصة لتحسين عمليات HR</p>
                            </div>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border border-white/20">
                    <div class="bg-white rounded-xl p-6 shadow-2xl">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-[#0d7e8c] rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">مساعد HR</div>
                                <div class="text-sm text-gray-500">متصل الآن</div>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="bg-gray-100 rounded-lg p-3 text-gray-800">
                                كم عدد أيام الإجازة المتبقية لي؟
                            </div>
                            <div class="bg-[#0d7e8c] text-white rounded-lg p-3">
                                لديك 15 يوم إجازة متبقية من أصل 21 يوم. هل تريد تقديم طلب إجازة؟
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Pricing Section --}}
    <section id="pricing" class="py-20 px-4 sm:px-6 lg:px-8 bg-[#effdfe]">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">خطط تسعير مرنة</h2>
                <p class="text-xl text-gray-600">اختر الخطة المناسبة لحجم شركتك</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                {{-- Basic Plan --}}
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">الخطة الأساسية</h3>
                    <p class="text-gray-600 mb-6">للشركات الصغيرة</p>
                    <div class="mb-6">
                        <span class="text-5xl font-bold text-gray-900">$49</span>
                        <span class="text-gray-600">/شهرياً</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">حتى 50 موظف</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">إدارة الموظفين</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">تتبع الحضور</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">تقارير أساسية</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">دعم فني</span>
                        </li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full text-center px-6 py-3 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-semibold">
                        ابدأ الآن
                    </a>
                </div>
                
                {{-- Professional Plan --}}
                <div class="bg-gradient-to-br from-[#0d7e8c] to-[#0a6270] rounded-2xl shadow-2xl p-8 transform scale-105 relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-yellow-400 text-gray-900 px-4 py-1 rounded-full text-sm font-semibold">
                        الأكثر شعبية
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">الخطة الاحترافية</h3>
                    <p class="text-[#defbfd] mb-6">للشركات المتوسطة</p>
                    <div class="mb-6">
                        <span class="text-5xl font-bold text-white">$99</span>
                        <span class="text-[#defbfd]">/شهرياً</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-white">حتى 200 موظف</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-white">جميع مميزات الخطة الأساسية</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-white">نظام الرواتب المتقدم</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-white">مساعد HR الذكي</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-white">تقارير متقدمة</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-white">دعم فني أولوية</span>
                        </li>
                    </ul>
                    <a href="{{ route('register') }}" class="block w-full text-center px-6 py-3 bg-white text-[#0d7e8c] rounded-lg hover:bg-gray-50 transition font-semibold">
                        ابدأ الآن
                    </a>
                </div>
                
                {{-- Enterprise Plan --}}
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">خطة المؤسسات</h3>
                    <p class="text-gray-600 mb-6">للشركات الكبيرة</p>
                    <div class="mb-6">
                        <span class="text-5xl font-bold text-gray-900">مخصص</span>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">عدد غير محدود من الموظفين</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">جميع المميزات</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">تخصيص كامل</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">تكامل مخصص</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">مدير حساب مخصص</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-700">دعم فني 24/7</span>
                        </li>
                    </ul>
                    <a href="#contact" class="block w-full text-center px-6 py-3 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-semibold">
                        تواصل معنا
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section id="contact" class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-[#0d7e8c] to-[#0a6270]">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl font-bold text-white mb-6">جاهز لتحويل إدارة الموارد البشرية؟</h2>
            <p class="text-xl text-[#defbfd] mb-8">
                ابدأ تجربتك المجانية اليوم ولا تحتاج لبطاقة ائتمان
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="px-8 py-4 text-lg font-semibold text-[#0d7e8c] bg-white rounded-lg hover:bg-gray-50 transition shadow-lg">
                    ابدأ تجربتك المجانية
                </a>
                <a href="#demo" class="px-8 py-4 text-lg font-semibold text-white border-2 border-white rounded-lg hover:bg-white/10 transition">
                    احجز عرض توضيحي
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-white text-xl font-bold mb-4">HR Genie</h3>
                    <p class="text-gray-400">نظام إدارة الموارد البشرية الذكي المدعوم بالذكاء الاصطناعي</p>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">المنتج</h4>
                    <ul class="space-y-2">
                        <li><a href="#features" class="hover:text-white transition">المميزات</a></li>
                        <li><a href="#modules" class="hover:text-white transition">الوحدات</a></li>
                        <li><a href="#pricing" class="hover:text-white transition">الأسعار</a></li>
                        <li><a href="#" class="hover:text-white transition">التحديثات</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">الشركة</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white transition">من نحن</a></li>
                        <li><a href="#" class="hover:text-white transition">المدونة</a></li>
                        <li><a href="#" class="hover:text-white transition">الوظائف</a></li>
                        <li><a href="#contact" class="hover:text-white transition">تواصل معنا</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4">الدعم</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-white transition">مركز المساعدة</a></li>
                        <li><a href="#" class="hover:text-white transition">الوثائق</a></li>
                        <li><a href="#" class="hover:text-white transition">الشروط والأحكام</a></li>
                        <li><a href="#" class="hover:text-white transition">سياسة الخصوصية</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2026 HR Genie. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

</body>
</html>
