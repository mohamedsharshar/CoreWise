<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ __('auth.register_title') }}</title>
    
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
        .custom-bg {
            background: #defbfd;
            min-height: 100vh;
        }
    </style>
</head>
<body class="custom-bg flex items-center justify-center p-4 relative overflow-x-hidden">

    <!-- App Store / Play Store Badges -->
    <div class="fixed bottom-4 {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} z-10 flex flex-col gap-2 hidden md:flex">
        <button class="bg-white border border-gray-300 rounded-lg px-3 py-1 flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fab fa-google-play text-xl text-gray-700"></i>
            <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                <p class="text-[10px] uppercase font-bold text-gray-500 leading-none">{{ __('auth.get_from') }}</p>
                <p class="text-sm font-bold text-gray-800 leading-none">Google Play</p>
            </div>
        </button>
        <button class="bg-white border border-gray-300 rounded-lg px-3 py-1 flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fab fa-apple text-2xl text-gray-800"></i>
            <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                <p class="text-[10px] uppercase font-bold text-gray-500 leading-none">{{ __('auth.download_from') }}</p>
                <p class="text-sm font-bold text-gray-800 leading-none">App Store</p>
            </div>
        </button>
    </div>

    <!-- Main Card Container -->
    <div class="w-full max-w-[650px] bg-white rounded-[30px] shadow-2xl border-2 border-[#0d7e8c] relative overflow-hidden my-8">

        <!-- Form Content -->
        <div class="p-8 pb-4">

            <!-- Logo Section -->
            <div class="flex justify-center mb-2">
                <div class="text-center">
                    <img src="{{ asset('images/logo2.png') }}" alt="Corewise" class="h-16 w-16 rounded-full object-contain mx-auto">
                </div>
            </div>

            <!-- Headings -->
            <div class="text-center mb-8">
                @auth
                    <h1 class="text-2xl font-bold text-[#006064] mb-1">{{ __('auth.welcome_user', ['name' => Auth::user()->name]) }}</h1>
                    <p class="text-sm text-[#00838f] font-medium">{{ __('auth.happy_to_have_you') }}</p>
                @else
                    <h1 class="text-2xl font-bold text-[#006064] mb-1">{{ __('auth.welcome_new') }}</h1>
                    <p class="text-sm text-[#00838f] font-medium">{{ __('auth.register_subtitle') }}</p>
                @endauth
            </div>

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Laravel Form Start -->
            <form method="POST" action="{{ route('register.send-otp') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-[#00695c] mb-1">{{ __('auth.email') }}</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3' }} flex items-center pointer-events-none">
                            <i class="fa-regular fa-envelope text-[#00838f]"></i>
                        </div>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="block w-full {{ app()->getLocale() == 'ar' ? 'pr-10 pl-3' : 'pl-10 pr-3' }} py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0d7e8c] focus:border-transparent placeholder-gray-300 text-sm"
                            placeholder="{{ __('auth.email_placeholder') }}"
                            required
                            autofocus>
                    </div>
                    @error('email')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Join Code (Required) -->
                <div class="mb-4">
                    <label for="join_code" class="block text-sm font-semibold text-[#00695c] mb-1">
                        {{ __('auth.join_code_required') }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-3' : 'left-0 pl-3' }} flex items-center pointer-events-none">
                            <i class="fa-solid fa-key text-[#00838f]"></i>
                        </div>
                        <input
                            type="text"
                            id="join_code"
                            name="join_code"
                            value="{{ old('join_code') }}"
                            maxlength="8"
                            class="block w-full {{ app()->getLocale() == 'ar' ? 'pr-10 pl-3' : 'pl-10 pr-3' }} py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0d7e8c] focus:border-transparent placeholder-gray-300 text-sm uppercase"
                            placeholder="{{ __('auth.join_code_placeholder_required') }}"
                            style="text-transform: uppercase;"
                            required>
                    </div>
                    @error('join_code')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fa-solid fa-info-circle text-[#00838f]"></i>
                        {{ __('auth.join_code_help') }}
                    </p>
                </div>

                <!-- Social Registration -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                    <button
                        type="submit"
                        formaction="{{ route('social.register.redirect', 'google') }}"
                        formmethod="POST"
                        formnovalidate
                        class="flex items-center justify-center gap-2 border border-gray-300 rounded-lg py-2.5 px-4 text-sm font-bold text-gray-700 hover:bg-gray-50 transition">
                        <i class="fa-brands fa-google text-red-500"></i>
                        <span>Google</span>
                    </button>
                    <button
                        type="submit"
                        formaction="{{ route('social.register.redirect', 'github') }}"
                        formmethod="POST"
                        formnovalidate
                        class="flex items-center justify-center gap-2 border border-gray-300 rounded-lg py-2.5 px-4 text-sm font-bold text-gray-700 hover:bg-gray-50 transition">
                        <i class="fa-brands fa-github text-gray-900"></i>
                        <span>GitHub</span>
                    </button>
                </div>

                <div class="flex items-center gap-3 mb-4">
                    <div class="h-px bg-gray-200 flex-1"></div>
                    <span class="text-xs text-gray-400">{{ app()->getLocale() == 'ar' ? 'أو' : 'or' }}</span>
                    <div class="h-px bg-gray-200 flex-1"></div>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-[#0d7e8c] hover:bg-[#0a6270] text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-200 ease-in-out mb-4">
                    {{ __('auth.continue_button') }}
                </button>

                <!-- Terms Text -->
                <div class="text-center text-xs text-gray-500 mb-2">
                    {{ __('auth.terms_agreement') }}
                    <a href="{{ route('terms') }}" class="text-[#0d7e8c] font-bold underline decoration-dotted">{{ __('auth.terms_of_service') }}</a>
                </div>

                <!-- Login Link -->
                <div class="text-center text-sm font-medium text-gray-600 mb-4">
                    {{ __('auth.have_account') }}
                    <a href="{{ route('login') }}" class="text-yellow-500 font-bold hover:text-yellow-600">{{ __('auth.login') }}</a>
                </div>
            </form>
        </div>

        <!-- Card Footer -->
        <div class="bg-[#e0f2f1] border-t border-gray-200 px-6 py-3 flex flex-wrap justify-between items-center text-xs text-gray-500">
            <!-- Left Links -->
            <div class="flex gap-3 mb-2 sm:mb-0">
                <a href="{{ route('terms') }}" class="hover:text-[#0d7e8c]">{{ __('auth.terms') }}</a>
                <span>•</span>
                <a href="{{ route('privacy') }}" class="hover:text-[#0d7e8c]">{{ __('auth.privacy') }}</a>
                <span>•</span>
                <a href="{{ route('help') }}" class="hover:text-[#0d7e8c]">{{ __('auth.help') }}</a>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-4">
                <!-- Language Selector -->
                <div class="flex items-center gap-1 cursor-pointer hover:text-[#0d7e8c]">
                    <i class="fa-solid fa-globe"></i>
                    <select onchange="window.location.href='/locale/' + this.value" class="bg-transparent border-none text-xs cursor-pointer focus:outline-none">
                        <option value="ar" {{ app()->getLocale() == 'ar' ? 'selected' : '' }}>العربية</option>
                        <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
                        <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>Français</option>
                    </select>
                </div>

                <!-- Dark/Light Toggle -->
                <div class="flex items-center gap-2">
                    <span class="text-[10px] text-gray-400">{{ __('auth.dark') }}</span>
                    <button class="w-10 h-5 rounded-full bg-gradient-to-r from-teal-500 to-green-400 relative p-1 flex items-center">
                        <div class="w-3 h-3 bg-white rounded-full shadow-md absolute {{ app()->getLocale() == 'ar' ? 'left-1' : 'right-1' }}"></div>
                    </button>
                    <span class="text-[10px] text-gray-500">{{ __('auth.light') }}</span>
                </div>
            </div>
        </div>

        <!-- Copyright Footer -->
        <div class="bg-[#e0f2f1] text-[9px] text-center text-gray-400 pb-2">
            {{ __('auth.copyright') }}
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const eye = document.getElementById(fieldId + '-eye');

            if (field.type === 'password') {
                field.type = 'text';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
            } else {
                field.type = 'password';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
            }
        }
    </script>

</body>
</html>
