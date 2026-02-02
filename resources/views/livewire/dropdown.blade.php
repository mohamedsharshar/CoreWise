<div class="relative" x-data="{ open: @entangle('isOpen') }" @click.away="open = false">
    <div @click="open = !open" class="cursor-pointer">
        {{ $trigger }}
    </div>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute z-50 mt-2 {{ $width === '48' ? 'w-48' : 'w-full' }} rounded-md shadow-lg 
                {{ $align === 'left' ? 'left-0' : ($align === 'right' ? 'right-0' : 'left-1/2 -translate-x-1/2') }}"
         style="display: none;">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            {{ $slot }}
        </div>
    </div>
</div>
