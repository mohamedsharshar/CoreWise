<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('auth.verify_email_title') }} - HR Genie</title>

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
        /* Fix double-click issue */
        a, button {
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
        }
        * {
            touch-action: manipulation;
        }
    </style>
</head>
<body class="custom-bg flex items-center justify-center p-4 relative overflow-x-hidden">

    <!-- Main Card Container -->
    <div class="w-full max-w-[550px] bg-white rounded-[30px] shadow-2xl border-2 border-[#0d7e8c] relative overflow-hidden my-8">

        <!-- Form Content -->
        <div class="p-8 pb-4">

            <!-- Logo Section -->
            <div class="flex justify-center mb-2">
                <div class="text-center">
                    <img src="/images/logo.png" alt="HR Genie" class="h-12 mx-auto">
                </div>
            </div>

            <!-- Headings -->
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-[#006064] mb-4">{{ __('auth.verify_email_title') }}</h1>
                <p class="text-sm text-[#00838f] font-medium">{{ __('auth.verify_email_text') }}</p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                    {{ __('auth.verification_link_sent') }}
                </div>
            @endif

            <div class="flex items-center justify-between">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button
                        type="submit"
                        class="bg-[#0d7e8c] hover:bg-[#0a6270] text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200 ease-in-out">
                        {{ __('auth.resend_verification') }}
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-600 hover:text-gray-900 underline">
                        {{ __('auth.logout') }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Card Footer -->
        <div class="bg-[#e0f2f1] border-t border-gray-200 px-6 py-3 flex flex-wrap justify-between items-center text-xs text-gray-500">
            <!-- Left Links -->
            <div class="flex gap-3 mb-2 sm:mb-0">
                <a href="#" class="hover:text-[#0d7e8c]">{{ __('auth.terms') }}</a>
                <span>•</span>
                <a href="#" class="hover:text-[#0d7e8c]">{{ __('auth.privacy') }}</a>
                <span>•</span>
                <a href="#" class="hover:text-[#0d7e8c]">{{ __('auth.help') }}</a>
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
            </div>
        </div>

        <!-- Copyright Footer -->
        <div class="bg-[#e0f2f1] text-[9px] text-center text-gray-400 pb-2">
            {{ __('auth.copyright') }}
        </div>
    </div>

</body>
</html>
