{{-- Personal Information Tab Content --}}
<div class="glass-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800">{{ __('profile.tabs.personal_info') }}</h3>
        <a href="{{ route('profile.edit') }}" class="text-sm text-[#00838f] font-bold hover:underline">{{ __('profile.edit') }}</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <!-- Basic Info -->
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.full_name_ar') }}</p>
            <p class="font-semibold text-gray-700">{{ $user->name ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.full_name_en') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->name_en ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.email') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->email }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.phone') }}</p>
            <p class="font-semibold text-gray-700 num-font" dir="ltr">{{ $user->phone ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.birth_date') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->birth_date ? $user->birth_date->format('d/m/Y') : '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.gender') }}</p>
            <p class="font-semibold text-gray-700">
                @if($user->gender)
                    {{ __('profile.genders.' . $user->gender) }}
                @else
                    -
                @endif
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.nationality') }}</p>
            <p class="font-semibold text-gray-700">{{ $user->nationality ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.marital_status') }}</p>
            <p class="font-semibold text-gray-700">
                @if($user->marital_status)
                    {{ __('profile.marital_statuses.' . $user->marital_status) }}
                @else
                    -
                @endif
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.national_id') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->national_id ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.linkedin') }}</p>
            @if($user->linkedin)
                <a href="{{ $user->linkedin }}" target="_blank" class="font-semibold text-[#00838f] hover:underline num-font">{{ $user->linkedin }}</a>
            @else
                <p class="font-semibold text-gray-700">-</p>
            @endif
        </div>
    </div>
</div>

<!-- Address Section -->
<div class="glass-card p-6 mt-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800">{{ __('profile.address') }}</h3>
        <a href="{{ route('profile.edit') }}" class="text-sm text-[#00838f] font-bold hover:underline">{{ __('profile.edit') }}</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.country') }}</p>
            <p class="font-semibold text-gray-700">{{ $user->country ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.city') }}</p>
            <p class="font-semibold text-gray-700">{{ $user->city ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.district') }}</p>
            <p class="font-semibold text-gray-700">{{ $user->district ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.street') }}</p>
            <p class="font-semibold text-gray-700">{{ $user->street ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.building_number') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->building_number ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.zip_code') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->zip_code ?? '-' }}</p>
        </div>
    </div>
</div>
