{{-- Job & Salary Tab Content --}}
<div class="glass-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800">{{ __('profile.job_info') }}</h3>
        <a href="{{ route('profile.edit') }}" class="text-sm text-[#00838f] font-bold hover:underline">{{ __('profile.edit') }}</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.job_title') }} ({{ app()->getLocale() == 'ar' ? 'عربي' : 'Arabic' }})</p>
            <p class="font-semibold text-gray-700">{{ $user->job_title ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.job_title') }} ({{ app()->getLocale() == 'ar' ? 'إنجليزي' : 'English' }})</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->job_title_en ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.department') }}</p>
            <p class="font-semibold text-gray-700">{{ $user->department ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.employee_id') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->employee_id ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.hire_date') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->hire_date ? $user->hire_date->format('d/m/Y') : '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.employment_type') }}</p>
            <p class="font-semibold text-gray-700">
                @if($user->employment_type)
                    {{ __('profile.employment_types.' . $user->employment_type) }}
                @else
                    -
                @endif
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.employment_status') }}</p>
            <p class="font-semibold">
                @if($user->employment_status)
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs
                        @if($user->employment_status == 'active') bg-green-100 text-green-700
                        @elseif($user->employment_status == 'on_leave') bg-yellow-100 text-yellow-700
                        @elseif($user->employment_status == 'suspended') bg-red-100 text-red-700
                        @else bg-gray-100 text-gray-700
                        @endif
                    ">
                        <span class="w-2 h-2 rounded-full
                            @if($user->employment_status == 'active') bg-green-500
                            @elseif($user->employment_status == 'on_leave') bg-yellow-500
                            @elseif($user->employment_status == 'suspended') bg-red-500
                            @else bg-gray-500
                            @endif
                        "></span>
                        {{ __('profile.employment_statuses.' . $user->employment_status) }}
                    </span>
                @else
                    -
                @endif
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.direct_manager') }}</p>
            @if($user->manager)
                <div class="flex items-center gap-2">
                    <img src="{{ $user->manager->avatar_url }}" class="w-6 h-6 rounded-full" alt="">
                    <p class="font-semibold text-gray-700">{{ $user->manager->name }}</p>
                </div>
            @else
                <p class="font-semibold text-gray-700">-</p>
            @endif
        </div>
    </div>
</div>

<!-- Salary Section (Only visible to user themselves or admins) -->
@if(Auth::id() === $user->id)
<div class="glass-card p-6 mt-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800">{{ __('profile.salary_info') }}</h3>
        <a href="{{ route('profile.edit') }}" class="text-sm text-[#00838f] font-bold hover:underline">{{ __('profile.edit') }}</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.basic_salary') }}</p>
            <p class="font-semibold text-gray-700 num-font text-xl">
                @if($user->salary)
                    {{ number_format($user->salary, 2) }}
                    <span class="text-sm text-gray-400">{{ $user->salary_currency }}</span>
                @else
                    -
                @endif
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.vacation_balance') }}</p>
            <p class="font-semibold text-gray-700 num-font text-xl">
                {{ $user->vacation_balance ?? 0 }}
                <span class="text-sm text-gray-400">{{ __('profile.days') }}</span>
            </p>
        </div>
    </div>
</div>
@endif

<!-- Skills Section -->
@if($user->skills && count($user->skills) > 0)
<div class="glass-card p-6 mt-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-lg text-gray-800">{{ __('profile.skills') }}</h3>
        <button type="button" onclick="openSkillsModal()" class="text-sm text-[#00838f] font-bold hover:underline">{{ __('profile.edit') }}</button>
    </div>
    <div class="flex flex-wrap gap-2">
        @foreach($user->skills as $skill)
            <span class="px-4 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-600">{{ $skill }}</span>
        @endforeach
    </div>
</div>
@endif
