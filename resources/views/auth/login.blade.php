@php
    $activeTab = Request::routeIs('register') ? 'register' : 'login';
    if ($errors->has('join_code') || old('join_code') !== null) {
        $activeTab = 'register';
    }
    $isRtl = app()->getLocale() == 'ar';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title id="page-title">{{ $activeTab == 'login' ? __('auth.login_title') : __('auth.register_title') }}</title>
    
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo2.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo2.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo2.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts - Almarai -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Almarai', sans-serif;
        }

        /* Hide scrollbar for clean UI */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Hero circle decoration transition */
        #hero-circle {
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1),
                        border-color 0.5s ease,
                        border-width 0.5s ease;
        }

        /* Panel text transitions */
        .panel-content {
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        /* Form crossfade */
        .form-transition {
            transition: opacity 300ms ease;
        }
    </style>
</head>
<body class="bg-bg-light min-h-screen flex items-center justify-center p-4 antialiased text-gray-800">

    <!-- Google Play Store Badge -->
    <div class="fixed bottom-4 {{ $isRtl ? 'right-4' : 'left-4' }} z-50 hidden lg:flex">
        <a href="https://play.google.com/store" target="_blank" class="block transition hover:scale-105 active:scale-95 duration-200">
            <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" class="h-[50px] w-auto">
        </a>
    </div>

    <!-- Main Container (Split Screen) -->
    <div class="bg-white w-full max-w-[1100px] rounded-[2.5rem] shadow-[0_20px_60px_-15px_rgba(0,168,150,0.2)] flex flex-col lg:flex-row overflow-hidden relative min-h-[750px]">
        
        <!-- ==================== RIGHT PANEL (Visuals) - RTL first ==================== -->
        <div class="hidden lg:flex w-full lg:w-1/2 bg-gradient-to-br from-panel-dark to-panel-darker relative overflow-hidden flex-col justify-between p-12 text-white {{ $isRtl ? 'order-first' : 'order-last' }}">
            
            <!-- Background Decorative Circle -->
            <div id="hero-circle" class="absolute top-1/2 {{ $isRtl ? '-right-48' : '-left-48' }} w-[600px] h-[600px] rounded-full border-[2px] border-white/20 transform -translate-y-1/2 pointer-events-none"></div>
            
            <!-- Dynamic Text Content Area -->
            <div class="relative z-10 h-[280px] w-full mt-4">
                <!-- Login Text Content -->
                <div id="panel-content-login" class="panel-content absolute inset-0 flex flex-col justify-center {{ $activeTab == 'login' ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-8 invisible' }}">
                    <h1 class="text-5xl font-extrabold leading-tight mb-6 tracking-wide">
                        {{ __('auth.branding_title') }}
                    </h1>
                    <p class="text-white/80 text-lg font-medium leading-relaxed max-w-md">
                        {{ __('auth.branding_subtitle') }}
                    </p>
                </div>

                <!-- Register Text Content -->
                <div id="panel-content-register" class="panel-content absolute inset-0 flex flex-col justify-center {{ $activeTab == 'register' ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8 invisible' }}">
                    <h1 class="text-5xl font-extrabold leading-tight mb-6 tracking-wide">
                        {{ __('auth.branding_register_title') }}
                    </h1>
                    <p class="text-white/80 text-lg font-medium leading-relaxed max-w-md">
                        {{ __('auth.branding_register_subtitle') }}
                    </p>
                </div>
            </div>

            <!-- Features List -->
            <div class="relative z-10 space-y-3">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center {{ $isRtl ? 'justify-end' : 'justify-start' }} gap-3 backdrop-blur-sm hover:bg-white/10 transition-colors cursor-default">
                    @if($isRtl)
                        <span class="text-sm font-bold">{{ __('auth.feature_session_encryption') }}</span>
                        <i class="fa-regular fa-circle-check text-primary bg-white rounded-full p-[1px]"></i>
                    @else
                        <i class="fa-regular fa-circle-check text-primary bg-white rounded-full p-[1px]"></i>
                        <span class="text-sm font-bold">{{ __('auth.feature_session_encryption') }}</span>
                    @endif
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center {{ $isRtl ? 'justify-end' : 'justify-start' }} gap-3 backdrop-blur-sm hover:bg-white/10 transition-colors cursor-default">
                    @if($isRtl)
                        <span class="text-sm font-bold">{{ __('auth.feature_full_rtl') }}</span>
                        <i class="fa-regular fa-circle-check text-primary bg-white rounded-full p-[1px]"></i>
                    @else
                        <i class="fa-regular fa-circle-check text-primary bg-white rounded-full p-[1px]"></i>
                        <span class="text-sm font-bold">{{ __('auth.feature_full_rtl') }}</span>
                    @endif
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center {{ $isRtl ? 'justify-end' : 'justify-start' }} gap-3 backdrop-blur-sm hover:bg-white/10 transition-colors cursor-default">
                    @if($isRtl)
                        <span class="text-sm font-bold">{{ __('auth.feature_smooth_experience') }}</span>
                        <i class="fa-regular fa-circle-check text-primary bg-white rounded-full p-[1px]"></i>
                    @else
                        <i class="fa-regular fa-circle-check text-primary bg-white rounded-full p-[1px]"></i>
                        <span class="text-sm font-bold">{{ __('auth.feature_smooth_experience') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- ==================== LEFT PANEL (Form) ==================== -->
        <div class="w-full lg:w-1/2 flex flex-col p-6 sm:p-10 no-scrollbar overflow-y-auto {{ $isRtl ? 'order-last' : 'order-first' }}">
            
            <div class="flex-grow max-w-[420px] w-full mx-auto flex flex-col justify-center">
                
                <!-- Icon & Header -->
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-[1.7rem] bg-[#f0fcfb] border-2 border-[#e0f7f5] text-primary shadow-[0_0_30px_rgba(0,168,150,0.2)] mb-4">
                        <i class="fa-solid fa-lock text-3xl"></i>
                    </div>
                    <p id="auth-welcome-text" class="text-primary font-bold text-sm mb-1">
                        {{ $activeTab == 'login' ? __('auth.welcome_back') : __('auth.welcome_new') }}
                    </p>
                    <h2 id="auth-title-text" class="text-3xl font-extrabold text-gray-900 mb-2 transition-all duration-300">
                        {{ $activeTab == 'login' ? __('auth.login') : __('auth.create_account') }}
                    </h2>
                    <p class="text-gray-500 text-sm">{{ __('auth.login_subtitle_glow') }}</p>
                </div>

                <!-- Tab Switcher -->
                <div class="relative flex p-1 bg-gray-50 border border-gray-100 rounded-full w-full mb-6">
                    <!-- Animated Background Pill -->
                    <div id="tab-pill" class="absolute top-1 bottom-1 w-[calc(50%-4px)] bg-primary rounded-full transition-all duration-300 ease-in-out z-0 shadow-sm"
                         style="{{ $activeTab == 'login' ? ($isRtl ? 'right: 4px; left: auto;' : 'left: 4px; right: auto;') : ($isRtl ? 'right: calc(50% + 0px); left: auto;' : 'left: calc(50% + 0px); right: auto;') }}"></div>
                    
                    <button type="button" id="tab-btn-login" class="flex-1 relative py-2.5 text-sm font-bold z-10 transition-colors {{ $activeTab == 'login' ? 'text-white' : 'text-gray-500' }}" onclick="showPane('login')">
                        {{ __('auth.login') }}
                    </button>
                    <button type="button" id="tab-btn-register" class="flex-1 relative py-2.5 text-sm font-bold z-10 transition-colors {{ $activeTab == 'register' ? 'text-white' : 'text-gray-500' }}" onclick="showPane('register')">
                        {{ __('auth.register') }}
                    </button>
                </div>

                <!-- Social Logins (Login mode - uses <a> tags) -->
                <div id="social-login-buttons" class="{{ $activeTab == 'register' ? 'hidden' : '' }}">
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <a href="{{ route('social.redirect', 'google') }}"
                           class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors font-semibold text-sm text-gray-700">
                            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" class="w-4 h-4">
                            Google
                        </a>
                        <a href="{{ route('social.redirect', 'github') }}"
                           class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#0d1117] hover:bg-[#161b22] transition-colors font-semibold text-sm text-white border border-[#0d1117]">
                            <i class="fa-brands fa-github text-lg"></i>
                            GitHub
                        </a>
                    </div>
                </div>

                <!-- Divider -->
                <div class="relative flex items-center mb-6">
                    <div class="flex-grow border-t border-gray-100"></div>
                    <span class="flex-shrink-0 mx-4 text-gray-400 text-xs font-medium">{{ __('auth.or_with_data') }}</span>
                    <div class="flex-grow border-t border-gray-100"></div>
                </div>

                <!-- Session & Alert Messages -->
                @if (session('status'))
                    <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-xs flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-green-500"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif
                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-xs flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-green-500"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-xs flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- FORM CONTAINER -->
                <div class="relative min-h-[280px]">
                    
                    <!-- ================= LOGIN FORM ================= -->
                    <form id="form-login" method="POST" action="{{ route('login') }}" class="space-y-4 absolute w-full top-0 {{ $isRtl ? 'right-0' : 'left-0' }} form-transition {{ $activeTab == 'login' ? 'opacity-100' : 'opacity-0 hidden' }}">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="login-email" class="block text-xs font-bold text-gray-700 mb-1.5 px-1">{{ __('auth.email') }}</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ $isRtl ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none text-primary">
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <input type="email" id="login-email" name="email" value="{{ old('email') }}" dir="ltr"
                                    class="block w-full {{ $isRtl ? 'pr-11 pl-4' : 'pl-11 pr-4' }} py-3 text-sm text-gray-900 bg-white rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" 
                                    placeholder="name@example.com" required>
                            </div>
                            @error('email')
                                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="login-password" class="block text-xs font-bold text-gray-700 mb-1.5 px-1">{{ __('auth.password') }}</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ $isRtl ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none text-primary">
                                    <i class="fa-solid fa-lock text-sm"></i>
                                </div>
                                <input type="password" id="login-password" name="password" dir="ltr"
                                    class="block w-full {{ $isRtl ? 'pr-11 pl-12' : 'pl-11 pr-12' }} py-3 text-sm tracking-widest text-gray-900 bg-white rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" 
                                    placeholder="••••••••" required>
                                <button type="button" class="absolute inset-y-0 {{ $isRtl ? 'left-0 pl-4' : 'right-0 pr-4' }} flex items-center text-gray-400 hover:text-primary transition-colors" onclick="togglePassword('login-password')">
                                    <i class="fa-regular fa-eye text-sm" id="login-password-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Options -->
                        <div class="flex items-center justify-between pt-1 pb-2">
                            <div class="flex items-center">
                                <input id="remember-me" type="checkbox" name="remember" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded cursor-pointer accent-primary">
                                <label for="remember-me" class="{{ $isRtl ? 'mr-2' : 'ml-2' }} block text-xs font-bold text-gray-600 cursor-pointer">{{ __('auth.remember_me') }}</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-bold text-primary hover:text-primary-hover transition-colors">{{ __('auth.forgot_password') }}</a>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl shadow-[0_8px_20px_-6px_rgba(0,168,150,0.4)] text-sm font-bold text-white bg-primary hover:bg-primary-hover focus:outline-none transform active:scale-[0.98] transition-all duration-200">
                            {{ __('auth.login_now') }}
                            <i class="fa-solid {{ $isRtl ? 'fa-arrow-left' : 'fa-arrow-right' }} text-xs"></i>
                        </button>
                        
                        <div class="text-center mt-4">
                            <p class="text-xs font-medium text-gray-500">
                                {{ __('auth.no_account') }} 
                                <button type="button" onclick="showPane('register')" class="font-bold text-primary hover:text-primary-hover transition-colors underline decoration-2 underline-offset-4">{{ __('auth.create_account') }}</button>
                            </p>
                        </div>
                    </form>

                    <!-- ================= REGISTER FORM ================= -->
                    <form id="form-register" method="POST" action="{{ route('register.send-otp') }}" class="space-y-4 absolute w-full top-0 {{ $isRtl ? 'right-0' : 'left-0' }} form-transition {{ $activeTab == 'register' ? 'opacity-100' : 'opacity-0 hidden' }}">
                        @csrf

                        <!-- Social Logins (inside register form for formaction support) -->
                        <div class="grid grid-cols-2 gap-3 mb-2">
                            <button type="submit" formaction="{{ route('social.register.redirect', 'google') }}" formmethod="POST" formnovalidate
                                    class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors font-semibold text-sm text-gray-700">
                                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" class="w-4 h-4">
                                Google
                            </button>
                            <button type="submit" formaction="{{ route('social.register.redirect', 'github') }}" formmethod="POST" formnovalidate
                                    class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#0d1117] hover:bg-[#161b22] transition-colors font-semibold text-sm text-white border border-[#0d1117]">
                                <i class="fa-brands fa-github text-lg"></i>
                                GitHub
                            </button>
                        </div>

                        <!-- Divider -->
                        <div class="relative flex items-center !mb-4 !mt-4">
                            <div class="flex-grow border-t border-gray-100"></div>
                            <span class="flex-shrink-0 mx-4 text-gray-400 text-xs font-medium">{{ __('auth.or_with_data') }}</span>
                            <div class="flex-grow border-t border-gray-100"></div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="register-email" class="block text-xs font-bold text-gray-700 mb-1.5 px-1">{{ __('auth.email') }}</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ $isRtl ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none text-primary">
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <input type="email" id="register-email" name="email" value="{{ old('email') }}" dir="ltr"
                                    class="block w-full {{ $isRtl ? 'pr-11 pl-4' : 'pl-11 pr-4' }} py-3 text-sm text-gray-900 bg-white rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" 
                                    placeholder="name@example.com" required>
                            </div>
                            @error('email')
                                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Join Code -->
                        <div>
                            <label for="register-join-code" class="block text-xs font-bold text-gray-700 mb-1.5 px-1">
                                {{ __('auth.join_code_required') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ $isRtl ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none text-primary">
                                    <i class="fa-solid fa-key text-sm"></i>
                                </div>
                                <input type="text" id="register-join-code" name="join_code" value="{{ old('join_code') }}" maxlength="8"
                                    class="block w-full {{ $isRtl ? 'pr-11 pl-4' : 'pl-11 pr-4' }} py-3 text-sm font-semibold text-gray-900 bg-white rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none uppercase" 
                                    placeholder="{{ __('auth.join_code_placeholder_required') }}" required>
                            </div>
                            @error('join_code')
                                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                            <p class="text-[10px] text-gray-400 mt-1.5 flex items-center gap-1">
                                <i class="fa-solid fa-circle-info text-primary"></i>
                                <span>{{ __('auth.join_code_help') }}</span>
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl shadow-[0_8px_20px_-6px_rgba(0,168,150,0.4)] text-sm font-bold text-white bg-primary hover:bg-primary-hover focus:outline-none transform active:scale-[0.98] transition-all duration-200">
                            {{ __('auth.continue_now') }}
                            <i class="fa-solid {{ $isRtl ? 'fa-arrow-left' : 'fa-arrow-right' }} text-xs"></i>
                        </button>

                        <!-- Terms Text -->
                        <div class="text-center text-[10px] text-gray-400 mt-3 leading-relaxed">
                            {{ __('auth.terms_agreement') }}
                            <a href="{{ route('terms') }}" class="text-primary font-bold hover:underline underline-offset-2">{{ __('auth.terms_of_service') }}</a>
                        </div>
                        
                        <div class="text-center mt-4">
                            <p class="text-xs font-medium text-gray-500">
                                {{ __('auth.have_account') }} 
                                <button type="button" onclick="showPane('login')" class="font-bold text-primary hover:text-primary-hover transition-colors underline decoration-2 underline-offset-4">{{ __('auth.login') }}</button>
                            </p>
                        </div>
                    </form>

                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="mt-8 pt-4 border-t border-gray-100 flex flex-col items-center">
                <div class="flex flex-wrap items-center justify-center gap-4 text-xs font-bold text-gray-400 mb-4 w-full">
                    <!-- Links -->
                    <div class="flex {{ $isRtl ? 'space-x-4 space-x-reverse' : 'space-x-4' }}">
                        <a href="{{ route('terms') }}" class="hover:text-primary transition-colors">{{ __('auth.terms') }}</a>
                        <span class="text-gray-200">•</span>
                        <a href="{{ route('privacy') }}" class="hover:text-primary transition-colors">{{ __('auth.privacy') }}</a>
                        <span class="text-gray-200">•</span>
                        <a href="{{ route('help') }}" class="hover:text-primary transition-colors">{{ __('auth.help') }}</a>
                    </div>

                    <div class="hidden sm:block text-gray-200">|</div>

                    <!-- Language -->
                    <div class="flex items-center">
                        <div class="flex items-center hover:text-primary transition-colors cursor-pointer">
                            <i class="fa-solid fa-globe {{ $isRtl ? 'ml-1.5' : 'mr-1.5' }} text-[10px] text-primary"></i>
                            <select onchange="window.location.href='/locale/' + this.value" class="bg-transparent border-none text-xs cursor-pointer focus:outline-none font-bold text-gray-500 {{ $isRtl ? 'pr-0' : 'pl-0' }}">
                                <option value="ar" {{ app()->getLocale() == 'ar' ? 'selected' : '' }}>العربية</option>
                                <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
                                <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>Français</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="text-center text-[10px] text-gray-400">
                    {{ __('auth.copyright') }}
                </div>
            </div>

        </div>
    </div>

    <!-- Animation & Toggle Logic -->
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const eye = document.getElementById(fieldId + '-eye');
            if (field.type === 'password') {
                field.type = 'text';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
                eye.classList.add('text-primary');
            } else {
                field.type = 'password';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
                eye.classList.remove('text-primary');
            }
        }

        function showPane(tab) {
            const pill = document.getElementById('tab-pill');
            const btnLogin = document.getElementById('tab-btn-login');
            const btnRegister = document.getElementById('tab-btn-register');
            const formLogin = document.getElementById('form-login');
            const formRegister = document.getElementById('form-register');
            const socialLoginBtns = document.getElementById('social-login-buttons');
            const titleText = document.getElementById('auth-title-text');
            const welcomeText = document.getElementById('auth-welcome-text');
            const pageTitle = document.getElementById('page-title');
            
            // Right panel elements
            const panelLogin = document.getElementById('panel-content-login');
            const panelRegister = document.getElementById('panel-content-register');
            const heroCircle = document.getElementById('hero-circle');

            const isRtl = document.documentElement.getAttribute('dir') === 'rtl';

            if (tab === 'login') {
                // Move pill to login position
                if (isRtl) {
                    pill.style.right = '4px';
                    pill.style.left = 'auto';
                } else {
                    pill.style.left = '4px';
                    pill.style.right = 'auto';
                }
                
                // Update button text colors
                btnLogin.classList.remove('text-gray-500');
                btnLogin.classList.add('text-white');
                btnRegister.classList.remove('text-white');
                btnRegister.classList.add('text-gray-500');

                // Show login social buttons
                socialLoginBtns.classList.remove('hidden');

                // Crossfade forms
                formRegister.classList.remove('opacity-100');
                formRegister.classList.add('opacity-0');
                
                // Right panel text animation
                if (panelRegister) {
                    panelRegister.classList.remove('opacity-100', 'translate-y-0');
                    panelRegister.classList.add('opacity-0', 'translate-y-8');
                }
                
                // Circle animation - reset
                if (heroCircle) {
                    heroCircle.style.transform = 'translateY(-50%) scale(1) rotate(0deg)';
                    heroCircle.style.borderColor = 'rgba(255, 255, 255, 0.2)';
                    heroCircle.style.borderWidth = '2px';
                }
                
                setTimeout(() => {
                    formRegister.classList.add('hidden');
                    formLogin.classList.remove('hidden');
                    if (panelRegister) panelRegister.classList.add('invisible');
                    if (panelLogin) panelLogin.classList.remove('invisible');
                    
                    setTimeout(() => {
                        formLogin.classList.remove('opacity-0');
                        formLogin.classList.add('opacity-100');
                        if (panelLogin) {
                            panelLogin.classList.remove('opacity-0', '-translate-y-8');
                            panelLogin.classList.add('opacity-100', 'translate-y-0');
                        }
                    }, 20);
                }, 300);

                titleText.textContent = @json(__('auth.login'));
                welcomeText.textContent = @json(__('auth.welcome_back'));
                window.history.pushState({}, '', '{{ route("login") }}');
                pageTitle.textContent = @json(__('auth.login_title'));
                
            } else if (tab === 'register') {
                // Move pill to register position
                if (isRtl) {
                    pill.style.right = 'calc(50% + 0px)';
                    pill.style.left = 'auto';
                } else {
                    pill.style.left = 'calc(50% + 0px)';
                    pill.style.right = 'auto';
                }
                
                // Update button text colors
                btnRegister.classList.remove('text-gray-500');
                btnRegister.classList.add('text-white');
                btnLogin.classList.remove('text-white');
                btnLogin.classList.add('text-gray-500');

                // Hide login social buttons (register form has its own)
                socialLoginBtns.classList.add('hidden');

                // Crossfade forms
                formLogin.classList.remove('opacity-100');
                formLogin.classList.add('opacity-0');
                
                // Right panel text animation
                if (panelLogin) {
                    panelLogin.classList.remove('opacity-100', 'translate-y-0');
                    panelLogin.classList.add('opacity-0', '-translate-y-8');
                }

                // Circle animation - transform
                if (heroCircle) {
                    heroCircle.style.transform = 'translateY(-50%) translateX(30px) scale(1.15) rotate(45deg)';
                    heroCircle.style.borderColor = 'rgba(255, 255, 255, 0.4)';
                    heroCircle.style.borderWidth = '4px';
                }
                
                setTimeout(() => {
                    formLogin.classList.add('hidden');
                    formRegister.classList.remove('hidden');
                    if (panelLogin) panelLogin.classList.add('invisible');
                    if (panelRegister) panelRegister.classList.remove('invisible');
                    
                    setTimeout(() => {
                        formRegister.classList.remove('opacity-0');
                        formRegister.classList.add('opacity-100');
                        if (panelRegister) {
                            panelRegister.classList.remove('opacity-0', 'translate-y-8');
                            panelRegister.classList.add('opacity-100', 'translate-y-0');
                        }
                    }, 20);
                }, 300);

                titleText.textContent = @json(__('auth.create_account'));
                welcomeText.textContent = @json(__('auth.welcome_new'));
                window.history.pushState({}, '', '{{ route("register") }}');
                pageTitle.textContent = @json(__('auth.register_title'));
            }
        }
    </script>
</body>
</html>
