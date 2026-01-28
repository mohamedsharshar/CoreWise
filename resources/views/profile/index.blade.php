<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HR Genie - {{ __('profile.title') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fonts: Almarai + Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --color-primary: #00838f;
            --color-primary-light: #e0f7fa;
            --color-text: #1f2937;
        }

        body {
            font-family: 'Almarai', sans-serif;
            background-color: #f8fafc;
            color: var(--color-text);
        }

        /* Number Font */
        .num-font { font-family: 'Inter', sans-serif; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Aurora Background Effect */
        .profile-bg {
            position: absolute; top: 0; left: 0; width: 100%; height: 300px;
            background: linear-gradient(135deg, #00838f 0%, #006064 100%);
            overflow: hidden; z-index: 0;
            border-bottom-right-radius: 50px;
            border-bottom-left-radius: 50px;
        }
        .bg-pattern {
            position: absolute; inset: 0; opacity: 0.1;
            background-image: radial-gradient(#fff 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* Glass Card */
        .glass-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* Tabs Active State */
        .tab-btn {
            transition: all 0.2s ease;
        }
        .tab-btn.active {
            color: var(--color-primary);
            border-bottom: 2px solid var(--color-primary);
            background-color: var(--color-primary-light);
        }

        /* Tab Content */
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body class="bg-slate-50 relative min-h-screen pb-12">

    {{-- Include Navbar --}}
    @include('components.navbar')

    <!-- Colored Header Background -->
    <div class="profile-bg shadow-lg">
        <div class="bg-pattern"></div>
        <!-- Decorative blobs -->
        <div class="absolute top-[-50%] {{ app()->getLocale() == 'ar' ? 'right-[-10%]' : 'left-[-10%]' }} w-[500px] h-[500px] bg-white opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-20%] {{ app()->getLocale() == 'ar' ? 'left-[-10%]' : 'right-[-10%]' }} w-[300px] h-[300px] bg-teal-300 opacity-10 rounded-full blur-3xl"></div>
    </div>

    <!-- Main Content Container -->
    <div class="relative z-10 container mx-auto px-4 mt-8">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-6 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3" id="success-alert">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Top Profile Header Card -->
        <div class="glass-card p-6 mb-6 flex flex-col md:flex-row items-center md:items-end gap-6 relative overflow-hidden">

            <!-- Avatar -->
            <div class="relative group">
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-lg overflow-hidden relative bg-gray-200">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                </div>
                <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data" id="avatar-form">
                    @csrf
                    @method('PATCH')
                    <label class="absolute bottom-2 {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} bg-white text-gray-700 w-8 h-8 rounded-full shadow-md flex items-center justify-center hover:text-[#00838f] transition cursor-pointer">
                        <i class="fa-solid fa-camera text-sm"></i>
                        <input type="file" name="avatar" class="hidden" accept="image/*" onchange="document.getElementById('avatar-form').submit()">
                    </label>
                </form>
            </div>

            <!-- Basic Info -->
            <div class="flex-1 text-center md:{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} mb-2">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-1">{{ $user->name }}</h1>
                @if($user->job_title)
                    <p class="text-[#00838f] font-bold text-lg mb-1">
                        {{ $user->job_title }}
                        @if($user->job_title_en)
                            ({{ $user->job_title_en }})
                        @endif
                    </p>
                @endif
                <div class="flex flex-wrap justify-center md:{{ app()->getLocale() == 'ar' ? 'justify-start' : 'justify-start' }} gap-4 text-sm text-gray-500 mt-2">
                    @if($user->department)
                        <span class="flex items-center gap-1"><i class="fa-regular fa-building"></i> {{ $user->department }}</span>
                    @endif
                    @if($user->city && $user->country)
                        <span class="flex items-center gap-1"><i class="fa-solid fa-location-dot"></i> {{ $user->city }}، {{ $user->country }}</span>
                    @endif
                    @if($user->hire_date)
                        <span class="flex items-center gap-1">
                            <i class="fa-regular fa-calendar"></i>
                            {{ __('profile.joined_since') }}:
                            <span class="num-font">{{ $user->hire_date->format('Y') }}</span>
                        </span>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-3 mb-2">
                <a href="{{ route('settings.index') }}" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold py-2 px-6 rounded-lg shadow-sm transition">
                    <i class="fa-solid fa-gear {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i> {{ __('profile.settings') }}
                </a>
                <a href="{{ route('profile.edit') }}" class="bg-[#00838f] hover:bg-[#006064] text-white font-bold py-2 px-6 rounded-lg shadow-md transition">
                    <i class="fa-solid fa-pen-to-square {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i> {{ __('profile.edit') }}
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Sidebar -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Contact Info Card -->
                <div class="glass-card p-6">
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">{{ __('profile.contact_info') }}</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-[#00838f] shrink-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">{{ __('profile.email') }}</p>
                                <p class="font-medium text-sm num-font">{{ $user->email }}</p>
                            </div>
                        </li>
                        @if($user->phone)
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-[#00838f] shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">{{ __('profile.phone') }}</p>
                                <p class="font-medium text-sm num-font" dir="ltr">{{ $user->phone }}</p>
                            </div>
                        </li>
                        @endif
                        @if($user->linkedin)
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 flex items-center justify-center text-[#00838f] shrink-0">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">{{ __('profile.linkedin') }}</p>
                                <a href="{{ $user->linkedin }}" target="_blank" class="font-medium text-sm text-[#00838f] hover:underline">{{ basename($user->linkedin) }}</a>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>

                <!-- Manager Card -->
                @if($user->manager)
                <div class="glass-card p-6">
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">{{ __('profile.direct_manager') }}</h3>
                    <div class="flex items-center gap-3">
                        <img src="{{ $user->manager->avatar_url }}" class="w-12 h-12 rounded-full border border-gray-200" alt="{{ $user->manager->name }}">
                        <div>
                            <p class="font-bold text-sm">{{ $user->manager->name }}</p>
                            <p class="text-xs text-gray-500">{{ $user->manager->job_title }}</p>
                        </div>
                        <button class="{{ app()->getLocale() == 'ar' ? 'mr-auto' : 'ml-auto' }} text-gray-400 hover:text-[#00838f]" title="{{ __('profile.message') }}">
                            <i class="fa-solid fa-comment-dots"></i>
                        </button>
                    </div>
                </div>
                @endif

                <!-- Skills Card -->
                <div class="glass-card p-6">
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">{{ __('profile.skills') }}</h3>
                    @if($user->skills && count($user->skills) > 0)
                        @php
                            $displaySkills = array_slice($user->skills, 0, 5);
                            $remainingCount = count($user->skills) - 5;
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            @foreach($displaySkills as $skill)
                                <span class="px-4 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-700 hover:bg-teal-50 hover:text-[#00838f] transition cursor-default">{{ $skill }}</span>
                            @endforeach
                            @if($remainingCount > 0)
                                <button class="px-4 py-2 bg-[#00838f] text-white rounded-full text-sm font-semibold hover:bg-[#006064] transition" onclick="toggleAllSkills()">
                                    +{{ $remainingCount }} {{ __('profile.more_skills') }}
                                </button>
                            @endif
                        </div>
                        @if($remainingCount > 0)
                            <div id="all-skills" class="hidden flex-wrap gap-2 mt-3 pt-3 border-t border-dashed">
                                @foreach(array_slice($user->skills, 5) as $skill)
                                    <span class="px-4 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-700 hover:bg-teal-50 hover:text-[#00838f] transition cursor-default">{{ $skill }}</span>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <p class="text-gray-400 text-sm">{{ __('profile.no_skills') }}</p>
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 mt-3 text-sm text-[#00838f] hover:underline">
                            <i class="fa-solid fa-plus"></i>
                            {{ __('profile.add_skills') }}
                        </a>
                    @endif
                </div>

            </div>

            <!-- Main Content -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Quick Stats Row -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Vacation Balance -->
                    <div class="glass-card p-4 flex items-center justify-between border-b-4 border-b-[#00838f]">
                        <div>
                            <p class="text-gray-500 text-xs font-bold mb-1">{{ __('profile.vacation_balance') }}</p>
                            <h4 class="text-2xl font-black text-gray-800 num-font">{{ $user->vacation_balance ?? 0 }} <span class="text-sm font-normal text-gray-400">{{ __('profile.days') }}</span></h4>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-teal-50 flex items-center justify-center text-[#00838f] text-xl">
                            <i class="fa-solid fa-umbrella-beach"></i>
                        </div>
                    </div>
                    <!-- Next Salary -->
                    <div class="glass-card p-4 flex items-center justify-between border-b-4 border-b-purple-500">
                        <div>
                            <p class="text-gray-500 text-xs font-bold mb-1">{{ __('profile.next_salary') }}</p>
                            <h4 class="text-2xl font-black text-gray-800 num-font">
                                {{ now()->endOfMonth()->format('d') }}
                                <span class="text-sm font-normal text-gray-400">{{ now()->translatedFormat('F') }}</span>
                            </h4>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 text-xl">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>
                    </div>
                    <!-- Pending Tasks -->
                    <div class="glass-card p-4 flex items-center justify-between border-b-4 border-b-orange-400">
                        <div>
                            <p class="text-gray-500 text-xs font-bold mb-1">{{ __('profile.pending_tasks') }}</p>
                            <h4 class="text-2xl font-black text-gray-800 num-font">{{ $pendingTasks ?? 0 }}</h4>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 text-xl">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                    </div>
                </div>

                <!-- Tabs Navigation -->
                <div class="glass-card px-2 overflow-x-auto">
                    <nav class="flex gap-4 min-w-max" id="profile-tabs">
                        <button class="tab-btn px-6 py-4 text-sm font-bold active transition" data-tab="overview">{{ __('profile.tabs.overview') }}</button>
                        <button class="tab-btn px-6 py-4 text-sm font-bold text-gray-500 hover:text-[#00838f] transition" data-tab="personal">{{ __('profile.tabs.personal_info') }}</button>
                        <button class="tab-btn px-6 py-4 text-sm font-bold text-gray-500 hover:text-[#00838f] transition" data-tab="job">{{ __('profile.tabs.job_salary') }}</button>
                        <button class="tab-btn px-6 py-4 text-sm font-bold text-gray-500 hover:text-[#00838f] transition" data-tab="documents">{{ __('profile.tabs.documents') }}</button>
                    </nav>
                </div>

                <!-- Tab Contents -->
                <div class="space-y-6">

                    <!-- Overview Tab -->
                    <div class="tab-content active" id="tab-overview">
                        @include('profile.partials.overview')
                    </div>

                    <!-- Personal Info Tab -->
                    <div class="tab-content" id="tab-personal">
                        @include('profile.partials.personal-info')
                    </div>

                    <!-- Job & Salary Tab -->
                    <div class="tab-content" id="tab-job">
                        @include('profile.partials.job-info')
                    </div>

                    <!-- Documents Tab -->
                    <div class="tab-content" id="tab-documents">
                        @include('profile.partials.documents')
                    </div>

                </div>

            </div>
        </div>
    </div>

    <script>
        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active from all tabs
                document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

                // Add active to clicked tab
                this.classList.add('active');
                document.getElementById('tab-' + this.dataset.tab).classList.add('active');
            });
        });

        // Toggle all skills visibility
        function toggleAllSkills() {
            const container = document.getElementById('all-skills');
            if (container) {
                container.classList.toggle('hidden');
                container.classList.toggle('flex');
            }
        }

        // Auto-hide success message
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                setTimeout(() => successAlert.remove(), 500);
            }, 3000);
        }
    </script>
</body>
</html>
