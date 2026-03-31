<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HR Genie - {{ __('profile.edit_profile') }}</title>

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

        .num-font { font-family: 'Inter', sans-serif; }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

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

        .glass-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            transition: all 0.2s;
            background: #f8fafc;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(0, 131, 143, 0.1);
            background: white;
        }
        .form-input:disabled {
            background: #f1f5f9;
            cursor: not-allowed;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-section {
            padding: 1.5rem;
            border-radius: 1rem;
            background: #f8fafc;
            margin-bottom: 1.5rem;
        }

        .form-section-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--color-primary-light);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        select.form-input {
            cursor: pointer;
        }
    </style>
</head>
<body class="bg-slate-50 relative min-h-screen pb-12">

    {{-- Include Navbar --}}
    @include('components.navbar')

    <!-- Colored Header Background -->
    <div class="profile-bg shadow-lg">
        <div class="bg-pattern"></div>
        <div class="absolute top-[-50%] {{ app()->getLocale() == 'ar' ? 'right-[-10%]' : 'left-[-10%]' }} w-[500px] h-[500px] bg-white opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-20%] {{ app()->getLocale() == 'ar' ? 'left-[-10%]' : 'right-[-10%]' }} w-[300px] h-[300px] bg-teal-300 opacity-10 rounded-full blur-3xl"></div>
    </div>

    <!-- Main Content Container -->
    <div class="relative z-10 container mx-auto px-4 mt-8">

        {{-- Header --}}
        <div class="glass-card p-6 mb-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('profile.index') }}" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200 transition">
                        <i class="fa-solid {{ app()->getLocale() == 'ar' ? 'fa-arrow-right' : 'fa-arrow-left' }}"></i>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">{{ __('profile.edit_profile') }}</h1>
                        <p class="text-gray-500 text-sm">{{ __('profile.edit_profile_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Edit Form --}}
        <form action="{{ route('profile.update') }}" method="POST" class="glass-card p-6 md:p-8">
            @csrf
            @method('PATCH')

            {{-- Basic Information Section --}}
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fa-solid fa-user"></i>
                    {{ __('profile.basic_info') }}
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Name (Arabic) --}}
                    <div>
                        <label class="form-label" for="name">{{ __('profile.full_name_ar') }} <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Name (English) --}}
                    <div>
                        <label class="form-label" for="name_en">{{ __('profile.full_name_en') }}</label>
                        <input type="text" id="name_en" name="name_en" class="form-input" value="{{ old('name_en', $user->name_en) }}" dir="ltr">
                        @error('name_en')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="form-label" for="email">{{ __('profile.email') }} <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" class="form-input num-font" value="{{ old('email', $user->email) }}" required dir="ltr">
                        @error('email')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label class="form-label" for="phone">{{ __('profile.phone') }}</label>
                        <input type="tel" id="phone" name="phone" class="form-input num-font" value="{{ old('phone', $user->phone) }}" dir="ltr" placeholder="+966 5XX XXX XXXX">
                        @error('phone')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- LinkedIn --}}
                    <div class="md:col-span-2">
                        <label class="form-label" for="linkedin">{{ __('profile.linkedin') }}</label>
                        <input type="url" id="linkedin" name="linkedin" class="form-input num-font" value="{{ old('linkedin', $user->linkedin) }}" dir="ltr" placeholder="https://linkedin.com/in/username">
                        @error('linkedin')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Bio --}}
                    <div class="md:col-span-2">
                        <label class="form-label" for="bio">{{ __('profile.bio') }}</label>
                        <textarea id="bio" name="bio" rows="3" class="form-input" placeholder="{{ __('profile.bio_placeholder') }}">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Personal Information Section --}}
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fa-solid fa-id-card"></i>
                    {{ __('profile.tabs.personal_info') }}
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {{-- Birth Date --}}
                    <div>
                        <label class="form-label" for="birth_date">{{ __('profile.birth_date') }}</label>
                        <input type="date" id="birth_date" name="birth_date" class="form-input num-font" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}">
                        @error('birth_date')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nationality --}}
                    <div>
                        <label class="form-label" for="nationality">{{ __('profile.nationality') }}</label>
                        <input type="text" id="nationality" name="nationality" class="form-input" value="{{ old('nationality', $user->nationality) }}">
                        @error('nationality')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gender --}}
                    <div>
                        <label class="form-label" for="gender">{{ __('profile.gender') }}</label>
                        <select id="gender" name="gender" class="form-input">
                            <option value="">{{ __('profile.select') }}</option>
                            <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>{{ __('profile.genders.male') }}</option>
                            <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>{{ __('profile.genders.female') }}</option>
                        </select>
                        @error('gender')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Marital Status --}}
                    <div>
                        <label class="form-label" for="marital_status">{{ __('profile.marital_status') }}</label>
                        <select id="marital_status" name="marital_status" class="form-input">
                            <option value="">{{ __('profile.select') }}</option>
                            <option value="single" {{ old('marital_status', $user->marital_status) == 'single' ? 'selected' : '' }}>{{ __('profile.marital_statuses.single') }}</option>
                            <option value="married" {{ old('marital_status', $user->marital_status) == 'married' ? 'selected' : '' }}>{{ __('profile.marital_statuses.married') }}</option>
                            <option value="divorced" {{ old('marital_status', $user->marital_status) == 'divorced' ? 'selected' : '' }}>{{ __('profile.marital_statuses.divorced') }}</option>
                            <option value="widowed" {{ old('marital_status', $user->marital_status) == 'widowed' ? 'selected' : '' }}>{{ __('profile.marital_statuses.widowed') }}</option>
                        </select>
                        @error('marital_status')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- National ID --}}
                    <div>
                        <label class="form-label" for="national_id">{{ __('profile.national_id') }}</label>
                        <input type="text" id="national_id" name="national_id" class="form-input num-font" value="{{ old('national_id', $user->national_id) }}" dir="ltr">
                        @error('national_id')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Address Section --}}
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fa-solid fa-location-dot"></i>
                    {{ __('profile.address') }}
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {{-- Country --}}
                    <div>
                        <label class="form-label" for="country">{{ __('profile.country') }}</label>
                        <input type="text" id="country" name="country" class="form-input" value="{{ old('country', $user->country) }}">
                        @error('country')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- City --}}
                    <div>
                        <label class="form-label" for="city">{{ __('profile.city') }}</label>
                        <input type="text" id="city" name="city" class="form-input" value="{{ old('city', $user->city) }}">
                        @error('city')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- District --}}
                    <div>
                        <label class="form-label" for="district">{{ __('profile.district') }}</label>
                        <input type="text" id="district" name="district" class="form-input" value="{{ old('district', $user->district) }}">
                        @error('district')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Street --}}
                    <div>
                        <label class="form-label" for="street">{{ __('profile.street') }}</label>
                        <input type="text" id="street" name="street" class="form-input" value="{{ old('street', $user->street) }}">
                        @error('street')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Building Number --}}
                    <div>
                        <label class="form-label" for="building_number">{{ __('profile.building_number') }}</label>
                        <input type="text" id="building_number" name="building_number" class="form-input num-font" value="{{ old('building_number', $user->building_number) }}" dir="ltr">
                        @error('building_number')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Zip Code --}}
                    <div>
                        <label class="form-label" for="zip_code">{{ __('profile.zip_code') }}</label>
                        <input type="text" id="zip_code" name="zip_code" class="form-input num-font" value="{{ old('zip_code', $user->zip_code) }}" dir="ltr">
                        @error('zip_code')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Job Information Section --}}
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fa-solid fa-briefcase"></i>
                    {{ __('profile.job_info') }}
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Job Title (Arabic) --}}
                    <div>
                        <label class="form-label" for="job_title">{{ __('profile.job_title') }} ({{ __('profile.arabic') }})</label>
                        <input type="text" id="job_title" name="job_title" class="form-input" value="{{ old('job_title', $user->job_title) }}">
                        @error('job_title')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Job Title (English) --}}
                    <div>
                        <label class="form-label" for="job_title_en">{{ __('profile.job_title') }} ({{ __('profile.english') }})</label>
                        <input type="text" id="job_title_en" name="job_title_en" class="form-input" value="{{ old('job_title_en', $user->job_title_en) }}" dir="ltr">
                        @error('job_title_en')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Department --}}
                    <div>
                        <label class="form-label" for="department">{{ __('profile.department') }}</label>
                        <input type="text" id="department" name="department" class="form-input" value="{{ old('department', $user->department) }}">
                        @error('department')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Employee ID --}}
                    <div>
                        <label class="form-label" for="employee_id">{{ __('profile.employee_id') }}</label>
                        <input type="text" id="employee_id" name="employee_id" class="form-input num-font" value="{{ old('employee_id', $user->employee_id) }}" dir="ltr">
                        @error('employee_id')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Hire Date --}}
                    <div>
                        <label class="form-label" for="hire_date">{{ __('profile.hire_date') }}</label>
                        <input type="date" id="hire_date" name="hire_date" class="form-input num-font" value="{{ old('hire_date', $user->hire_date?->format('Y-m-d')) }}">
                        @error('hire_date')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Employment Type --}}
                    <div>
                        <label class="form-label" for="employment_type">{{ __('profile.employment_type') }}</label>
                        <select id="employment_type" name="employment_type" class="form-input">
                            <option value="">{{ __('profile.select') }}</option>
                            @foreach(['full_time', 'part_time', 'contract', 'freelance'] as $employmentType)
                                <option value="{{ $employmentType }}" @selected(old('employment_type', $user->employment_type) === $employmentType)>
                                    {{ __('profile.employment_types.' . $employmentType) }}
                                </option>
                            @endforeach
                        </select>
                        @error('employment_type')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Employment Status --}}
                    <div>
                        <label class="form-label" for="employment_status">{{ __('profile.employment_status') }}</label>
                        <select id="employment_status" name="employment_status" class="form-input">
                            <option value="">{{ __('profile.select') }}</option>
                            @foreach(['active', 'on_leave', 'suspended', 'terminated'] as $employmentStatus)
                                <option value="{{ $employmentStatus }}" @selected(old('employment_status', $user->employment_status) === $employmentStatus)>
                                    {{ __('profile.employment_statuses.' . $employmentStatus) }}
                                </option>
                            @endforeach
                        </select>
                        @error('employment_status')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Salary Information Section --}}
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    {{ __('profile.salary_info') }}
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Salary --}}
                    <div>
                        <label class="form-label" for="salary">{{ __('profile.basic_salary') }}</label>
                        <input type="number" step="0.01" min="0" id="salary" name="salary" class="form-input num-font" value="{{ old('salary', $user->salary) }}" dir="ltr">
                        @error('salary')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Salary Currency --}}
                    <div>
                        <label class="form-label" for="salary_currency">{{ __('profile.currency') }}</label>
                        <input type="text" id="salary_currency" name="salary_currency" class="form-input num-font" value="{{ old('salary_currency', $user->salary_currency ?? 'EGP') }}" dir="ltr" maxlength="10">
                        @error('salary_currency')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Vacation Balance --}}
                    <div>
                        <label class="form-label" for="vacation_balance">{{ __('profile.vacation_balance') }}</label>
                        <input type="number" min="0" id="vacation_balance" name="vacation_balance" class="form-input num-font" value="{{ old('vacation_balance', $user->vacation_balance ?? 0) }}" dir="ltr">
                        @error('vacation_balance')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8 pt-6 border-t">
                <a href="{{ route('profile.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-center font-semibold">
                    <i class="fa-solid fa-times {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('profile.cancel') }}
                </a>
                <button type="submit" class="px-8 py-3 bg-[#00838f] hover:bg-[#006064] text-white rounded-lg shadow-md transition font-semibold">
                    <i class="fa-solid fa-check {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}"></i>
                    {{ __('profile.save_changes') }}
                </button>
            </div>
        </form>

    </div>

</body>
</html>
