{{-- Overview Tab Content --}}
<!-- General Information Section -->
<div class="glass-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800">{{ __('profile.general_info') }}</h3>
        <a href="{{ route('profile.edit') }}" class="text-sm text-[#00838f] font-bold hover:underline">{{ __('profile.edit') }}</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.full_name_ar') }}</p>
            <p class="font-semibold text-gray-700">{{ $user->name ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.full_name_en') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->name_en ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-1">{{ __('profile.birth_date') }}</p>
            <p class="font-semibold text-gray-700 num-font">{{ $user->birth_date ? $user->birth_date->format('d/m/Y') : '-' }}</p>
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
    </div>
</div>

<!-- Address Section -->
<div class="glass-card p-6 mt-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-bold text-lg text-gray-800">{{ __('profile.address') }}</h3>
        <a href="{{ route('profile.edit') }}" class="text-sm text-[#00838f] font-bold hover:underline">{{ __('profile.edit') }}</a>
    </div>
    <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 text-2xl shrink-0">
            <i class="fa-solid fa-map-location-dot"></i>
        </div>
        <div>
            @if($user->city || $user->district)
                <p class="font-bold text-gray-800 mb-1">{{ $user->city }}{{ $user->district ? '، ' . $user->district : '' }}</p>
            @endif
            @if($user->street || $user->building_number)
                <p class="text-sm text-gray-500 mb-2">
                    {{ $user->street }}
                    @if($user->building_number)
                        ، {{ __('profile.building_number') }}: {{ $user->building_number }}
                    @endif
                </p>
            @endif
            @if($user->zip_code)
                <p class="text-xs text-gray-400 num-font">{{ __('profile.zip_code') }}: {{ $user->zip_code }}</p>
            @endif
            @if(!$user->city && !$user->district && !$user->street)
                <p class="text-sm text-gray-400">-</p>
            @endif
        </div>
    </div>
</div>
