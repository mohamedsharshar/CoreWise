@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-white'])

@php
$alignmentClasses = match ($align) {
    'left' => 'start-0',
    'top' => '',
    default => 'end-0',
};

$width = match ($width) {
    '48' => 'w-48',
    default => $width,
};

$dropdownId = 'dropdown-' . uniqid();
@endphp

<div class="relative dropdown-container">
    <div data-dropdown-toggle="{{ $dropdownId }}" class="cursor-pointer">
        {{ $trigger }}
    </div>

    <div id="{{ $dropdownId }}"
         data-dropdown
         class="hidden absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }} transition-all duration-200">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
