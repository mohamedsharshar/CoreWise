<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ __('auth.complete_registration_title') }}</title>
    
    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/icon1.svg') }}">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('images/logo/icon1.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo/icon1.svg') }}">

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
            background-color: #f4fbfb;
        }

        /* Glassmorphism checkmark container on right */
        .glass-feature-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .glass-feature-card:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Gradient for branding column */
        .branding-gradient {
            background: linear-gradient(135deg, #023a37 0%, #064e4a 50%, #0d7e8c 100%);
        }

        /* Floating vector blobs animation */
        @keyframes float-blob {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-15px) scale(1.05); }
        }
        .animate-blob-1 {
            animation: float-blob 8s ease-in-out infinite;
        }
        .animate-blob-2 {
            animation: float-blob 10s ease-in-out infinite 2s;
        }
    </style>
</head>
<body class="min-height-screen flex items-center justify-center p-2 sm:p-6 md:p-12 relative overflow-x-hidden bg-[#eaf7f7]">

    <!-- Main Outer Container -->
    <div class="w-full max-w-[1050px] bg-white rounded-[32px] shadow-[0_20px_60px_rgba(13,126,140,0.15)] border border-[#0d7e8c]/10 overflow-hidden my-4 flex flex-col md:flex-row relative min-h-[650px]">
        
        <!-- ==================== LEFT COLUMN: FORM SIDE ==================== -->
        <div class="w-full md:w-[53%] p-6 sm:p-10 flex flex-col justify-between bg-white relative">
            <div>
                <!-- Top Header Icon -->
                <div class="relative flex justify-center mb-4">
                    <div class="absolute w-28 h-28 bg-[#defbfd]/60 rounded-full blur-xl -top-4"></div>
                    <div class="relative w-16 h-16 bg-white border border-green-200 rounded-2xl flex items-center justify-center shadow-[0_8px_30px_rgba(34,197,94,0.08)]">
                        <i class="fa-solid fa-circle-check text-green-500 text-3xl"></i>
                    </div>
                </div>

                <!-- Titles Block -->
                <div class="text-center mb-4">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#023a37] tracking-tight">
                        {{ __('auth.complete_your_info') }}
                    </h1>
                    <p class="text-xs text-[#00a896] mt-2 font-bold uppercase tracking-wider">
                        {{ __('auth.complete_registration_subtitle') }}
                    </p>
                </div>

                <!-- Verified email & company info block -->
                <div class="mt-4 mb-6 bg-[#f0f9f9] border border-[#00a896]/10 rounded-2xl p-4 max-w-[420px] mx-auto text-xs text-gray-500 flex flex-col gap-2 font-medium">
                    <div class="flex items-center gap-2.5">
                        @if(session('social_registration_pending.avatar'))
                            <img src="{{ session('social_registration_pending.avatar') }}" class="w-5 h-5 rounded-full" alt="avatar">
                        @else
                            <i class="fa-solid fa-envelope text-[#00a896] text-base"></i>
                        @endif
                        <span class="break-all font-bold text-gray-700">{{ $email }}</span>
                    </div>
                </div>

                <!-- Session & Alert Messages -->
                <div class="max-w-[420px] mx-auto">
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
                </div>

                <!-- Complete Registration Form Container -->
                <div class="max-w-[420px] mx-auto">
                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf

                        <!-- Company Badge -->
                        @if(isset($company))
                            <div class="mb-6 flex items-center justify-between bg-white border border-[#00a896]/20 rounded-2xl p-3 shadow-sm">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-[#eaf7f7] rounded-xl flex items-center justify-center text-[#00a896]">
                                        <i class="fa-solid fa-building text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">تم الانضمام إلى شركة</p>
                                        <p class="text-sm font-extrabold text-[#023a37]">{{ $company->name }}</p>
                                    </div>
                                </div>
                                <div class="text-[#00a896]">
                                    <i class="fa-solid fa-circle-check text-xl"></i>
                                </div>
                            </div>
                        @endif

                        <!-- Row 1: First Name & Last Name -->
                        @php
                            $firstName = old('first_name');
                            $lastName = old('last_name');
                            if (!$firstName && !$lastName && session('social_registration_pending')) {
                                $pending = session('social_registration_pending');
                                $names = explode(' ', $pending['name'] ?? $pending['nickname'] ?? '');
                                $firstName = $names[0] ?? '';
                                $lastName = count($names) > 1 ? end($names) : '';
                            }
                        @endphp
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <!-- First Name -->
                            <div>
                                <label for="first_name" class="block text-xs font-bold text-[#023a37] mb-1.5 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">
                                    {{ __('auth.first_name') }}
                                </label>
                                <div class="relative">
                                    <input type="text" id="first_name" name="first_name" value="{{ $firstName }}"
                                           class="block w-full {{ app()->getLocale() == 'ar' ? 'pr-10 pl-3' : 'pl-10 pr-3' }} py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-[#00a896] focus:ring-2 focus:ring-[#00a896]/10 transition-all font-medium text-[#023a37] placeholder-gray-300 text-sm"
                                           placeholder="{{ __('auth.first_name_placeholder') }}" required autofocus>
                                    <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-3.5' : 'left-0 pl-3.5' }} flex items-center pointer-events-none">
                                        <i class="fa-regular fa-user text-[#00a896] text-sm"></i>
                                    </div>
                                </div>
                                @error('first_name')
                                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label for="last_name" class="block text-xs font-bold text-[#023a37] mb-1.5 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">
                                    {{ __('auth.last_name') }}
                                </label>
                                <div class="relative">
                                    <input type="text" id="last_name" name="last_name" value="{{ $lastName }}"
                                           class="block w-full {{ app()->getLocale() == 'ar' ? 'pr-10 pl-3' : 'pl-10 pr-3' }} py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-[#00a896] focus:ring-2 focus:ring-[#00a896]/10 transition-all font-medium text-[#023a37] placeholder-gray-300 text-sm"
                                           placeholder="{{ __('auth.last_name_placeholder') }}" required>
                                    <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-3.5' : 'left-0 pl-3.5' }} flex items-center pointer-events-none">
                                        <i class="fa-solid fa-user-plus text-[#00a896] text-xs"></i>
                                    </div>
                                </div>
                                @error('last_name')
                                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Username Input -->
                        <div class="mb-4">
                            <label for="username" class="block text-xs font-bold text-[#023a37] mb-1.5 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">
                                {{ __('auth.username') }}
                            </label>
                            <div class="relative">
                                <input type="text" id="username" name="username" value="{{ old('username') }}"
                                       class="block w-full {{ app()->getLocale() == 'ar' ? 'pr-11 pl-4' : 'pl-11 pr-4' }} py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-[#00a896] focus:ring-2 focus:ring-[#00a896]/10 transition-all font-medium text-[#023a37] placeholder-gray-300 text-sm"
                                       placeholder="{{ __('auth.username_placeholder') }}" required>
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <i class="fa-regular fa-circle-user text-[#00a896] text-base"></i>
                                </div>
                            </div>
                            @error('username')
                                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Password Input -->
                        <div class="mb-4">
                            <label for="password" class="block text-xs font-bold text-[#023a37] mb-1.5 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">
                                {{ __('auth.password') }}
                            </label>
                            <div class="relative">
                                <input type="password" id="password" name="password"
                                       class="block w-full {{ app()->getLocale() == 'ar' ? 'pr-11 pl-10' : 'pl-11 pr-10' }} py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-[#00a896] focus:ring-2 focus:ring-[#00a896]/10 transition-all font-medium text-[#023a37] placeholder-gray-300 text-sm"
                                       placeholder="••••••••" required>
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <i class="fa-solid fa-lock text-[#00a896] text-base"></i>
                                </div>
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'left-0 pl-3.5' : 'right-0 pr-3.5' }} flex items-center cursor-pointer" onclick="togglePassword('password')">
                                    <i class="fa-regular fa-eye-slash text-gray-400 text-sm hover:text-[#00a896] transition" id="password-eye"></i>
                                </div>
                            </div>
                            @error('password')
                                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                            <p class="text-[10px] text-gray-400 mt-1.5 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">
                                {{ __('auth.password_min_length') }}
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full bg-[#00a896] hover:bg-[#00838f] text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-[#00a896]/15 transition-all duration-300 flex items-center justify-center gap-2 hover:-translate-y-0.5 mt-2">
                            <span>{{ __('auth.create_account_button') }}</span>
                            <i class="fa-solid {{ app()->getLocale() == 'ar' ? 'fa-arrow-left' : 'fa-arrow-right' }} text-sm"></i>
                        </button>
                    </form>

                    <!-- Terms Text -->
                    <div class="text-center text-[10px] text-gray-400 mt-4 leading-relaxed">
                        {{ __('auth.terms_agreement') }}
                        <a href="{{ route('terms') }}" class="text-[#00a896] font-bold hover:underline underline-offset-2">{{ __('auth.terms_of_service') }}</a>
                    </div>
                </div>
            </div>

            <!-- Footer Section (Links, Language) -->
            <div class="mt-8 pt-6 border-t border-gray-100 text-xs text-gray-400">
                <!-- Footer Links -->
                <div class="flex items-center justify-center gap-4 mb-4 font-bold text-gray-500">
                    <a href="{{ route('terms') }}" class="hover:text-[#00a896] transition">{{ __('auth.terms') }}</a>
                    <span class="text-gray-200">•</span>
                    <a href="{{ route('privacy') }}" class="hover:text-[#00a896] transition">{{ __('auth.privacy') }}</a>
                    <span class="text-gray-200">•</span>
                    <a href="{{ route('help') }}" class="hover:text-[#00a896] transition">{{ __('auth.help') }}</a>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <!-- Language Selector -->
                    <div class="flex items-center gap-1.5 cursor-pointer hover:text-[#00a896] font-semibold transition">
                        <i class="fa-solid fa-globe text-[#00a896]"></i>
                        <select onchange="window.location.href='/locale/' + this.value" class="bg-transparent border-none text-xs cursor-pointer focus:outline-none font-bold text-gray-500">
                            <option value="ar" {{ app()->getLocale() == 'ar' ? 'selected' : '' }}>العربية</option>
                            <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
                            <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>Français</option>
                        </select>
                    </div>
                    
                    <span class="text-[9px] text-gray-300">
                        {{ __('auth.copyright') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- ==================== RIGHT COLUMN: BRANDING SIDE ==================== -->
        <div class="hidden md:flex w-[47%] branding-gradient p-10 flex-col justify-between relative text-white overflow-hidden select-none">
            <!-- Background Glow Circles -->
            <div class="absolute -top-12 -left-12 w-64 h-64 bg-white/5 rounded-full blur-2xl animate-blob-1"></div>
            <div class="absolute -bottom-16 -right-16 w-80 h-80 bg-[#00a896]/15 rounded-full blur-3xl animate-blob-2"></div>
            
            <!-- Graphic circular vector outlines -->
            <div class="absolute inset-0 opacity-10 flex items-center justify-center pointer-events-none">
                <svg width="400" height="400" viewBox="0 0 100 100" class="w-full max-w-[350px]">
                    <circle cx="50" cy="50" r="45" fill="none" stroke="currentColor" stroke-width="0.5" />
                    <circle cx="50" cy="50" r="35" fill="none" stroke="currentColor" stroke-width="0.3" stroke-dasharray="2,2" />
                    <circle cx="50" cy="50" r="25" fill="none" stroke="currentColor" stroke-width="0.2" />
                </svg>
            </div>

            <!-- Top Tag Capsule -->
            <div class="relative self-start">
                <div class="glass-feature-card rounded-full px-4 py-1.5 flex items-center gap-2 border border-white/10 shadow-sm text-xs font-semibold tracking-wide">
                    <span>{{ __('auth.tag_carefully_designed') }}</span>
                </div>
            </div>

            <!-- Middle Text content -->
            <div class="relative my-auto py-8">
                <h2 class="text-3xl font-extrabold leading-tight mb-4 tracking-wide text-shadow-sm">
                    {{ __('auth.branding_title') }}
                </h2>
                <p class="text-sm text-white/80 leading-relaxed font-light">
                    {{ __('auth.branding_subtitle') }}
                </p>
            </div>

            <!-- Bottom Checkmarks Features -->
            <div class="relative flex flex-col gap-3">
                <div class="glass-feature-card rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-7 h-7 bg-[#defbfd]/10 rounded-full flex items-center justify-center border border-white/15">
                        <i class="fa-solid fa-check text-xs text-[#defbfd]"></i>
                    </div>
                    <span class="text-xs font-bold tracking-wide">{{ __('auth.feature_session_encryption') }}</span>
                </div>

                <div class="glass-feature-card rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-7 h-7 bg-[#defbfd]/10 rounded-full flex items-center justify-center border border-white/15">
                        <i class="fa-solid fa-check text-xs text-[#defbfd]"></i>
                    </div>
                    <span class="text-xs font-bold tracking-wide">{{ __('auth.feature_full_rtl') }}</span>
                </div>

                <div class="glass-feature-card rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-7 h-7 bg-[#defbfd]/10 rounded-full flex items-center justify-center border border-white/15">
                        <i class="fa-solid fa-check text-xs text-[#defbfd]"></i>
                    </div>
                    <span class="text-xs font-bold tracking-wide">{{ __('auth.feature_smooth_experience') }}</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Password visibility toggle script -->
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const eye = document.getElementById(fieldId + '-eye');

            if (field.type === 'password') {
                field.type = 'text';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
                eye.classList.add('text-[#00a896]');
            } else {
                field.type = 'password';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
                eye.classList.remove('text-[#00a896]');
            }
        }
    </script>
</body>
</html>
