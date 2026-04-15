@props([
    'text'     => '',
    'position' => 'top',   {{-- top | bottom | left | right --}}
])

@php
$wrapperPos = match($position) {
    'bottom' => 'top-full left-1/2 -translate-x-1/2 mt-2',
    'left'   => 'right-full top-1/2 -translate-y-1/2 mr-2',
    'right'  => 'left-full top-1/2 -translate-y-1/2 ml-2',
    default  => 'bottom-full left-1/2 -translate-x-1/2 mb-2',   {{-- top --}}
};

$arrowPos = match($position) {
    'bottom' => 'bottom-full left-1/2 -translate-x-1/2 border-b-gray-800',
    'left'   => 'left-full top-1/2 -translate-y-1/2 border-l-gray-800',
    'right'  => 'right-full top-1/2 -translate-y-1/2 border-r-gray-800',
    default  => 'top-full left-1/2 -translate-x-1/2 border-t-gray-800',   {{-- top --}}
};
@endphp

<div
    x-data="{ show: false }"
    @mouseenter="show = true"
    @mouseleave="show = false"
    @focus="show = true"
    @blur="show = false"
    class="relative inline-flex"
>
    {{ $slot }}

    <div
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="pointer-events-none absolute z-50 whitespace-nowrap rounded-md bg-gray-800 px-2.5 py-1.5 text-xs font-medium text-white shadow-lg {{ $wrapperPos }}"
        role="tooltip"
    >
        @if(isset($content))
            {{ $content }}
        @else
            {{ $text }}
        @endif

        {{-- Arrow --}}
        <span class="absolute h-0 w-0 border-4 border-transparent {{ $arrowPos }}"></span>
    </div>
</div>
