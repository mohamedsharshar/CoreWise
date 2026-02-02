<div class="relative group">
    {{-- Avatar Container --}}
    <div class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-lg overflow-hidden relative bg-gray-200">
        @if($avatar && !$uploading)
            {{-- Preview of new avatar - only show if not uploading --}}
            @php
                try {
                    $previewUrl = $avatar->temporaryUrl();
                } catch (\Exception $e) {
                    $previewUrl = null;
                }
            @endphp
            
            @if($previewUrl)
                <img src="{{ $previewUrl }}" 
                     alt="Preview" 
                     class="w-full h-full object-cover">
            @else
                {{-- Fallback if preview fails --}}
                <img src="{{ $currentAvatar }}" 
                     alt="{{ auth()->user()->name }}" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                    <i class="fa-solid fa-spinner fa-spin text-white text-2xl"></i>
                </div>
            @endif
        @else
            {{-- Current avatar --}}
            <img src="{{ $currentAvatar }}" 
                 alt="{{ auth()->user()->name }}" 
                 class="w-full h-full object-cover">
        @endif

        {{-- Loading overlay --}}
        @if($uploading)
            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                <i class="fa-solid fa-spinner fa-spin text-white text-2xl"></i>
            </div>
        @endif

        {{-- Upload progress --}}
        <div wire:loading wire:target="avatar" class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="text-center text-white">
                <i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i>
                <p class="text-xs">{{ __('profile.uploading') }}...</p>
            </div>
        </div>
    </div>

    {{-- Upload Button --}}
    <label for="avatar-upload-{{ $this->getId() }}" 
           class="absolute bottom-0 {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:text-[#00838f] transition cursor-pointer">
        <i class="fa-solid fa-camera text-sm"></i>
        <input type="file" 
               id="avatar-upload-{{ $this->getId() }}" 
               wire:model="avatar" 
               accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" 
               class="hidden">
    </label>

    {{-- Error Messages --}}
    @error('avatar')
        <div class="absolute -bottom-8 left-0 right-0 text-center">
            <span class="text-red-500 text-xs">{{ $message }}</span>
        </div>
    @enderror
</div>

{{-- Success/Error Flash Messages --}}
@if (session()->has('avatar-success'))
    <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded text-sm" 
         data-auto-hide="3000">
        {{ session('avatar-success') }}
    </div>
@endif

@if (session()->has('avatar-error'))
    <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded text-sm"
         data-auto-hide="3000">
        {{ session('avatar-error') }}
    </div>
@endif
