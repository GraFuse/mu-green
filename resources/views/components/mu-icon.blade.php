@props([
    'name',
    'size'   => 'md',    // xs | sm | md | lg
    'filled' => false,   // Material Symbols FILL axis (0 = outline, 1 = filled)
])

@php
$provider = config('icons.provider', 'material');
$icon     = config("icons.icons.{$name}", []);
$isSolid  = $icon['_solid'] ?? false;

[$fs, $opsz, $svgClass] = match($size) {
    'xs'    => ['14px', 20, 'h-3.5 w-3.5'],
    'sm'    => ['16px', 20, 'h-4 w-4'],
    'lg'    => ['36px', 40, 'h-9 w-9'],
    default => ['20px', 24, 'h-5 w-5'], // md
};
@endphp

@if($provider === 'material')
    <span
        {{ $attributes->merge(['class' => 'material-symbols-outlined']) }}
        style="font-size:{{ $fs }};font-variation-settings:'FILL' {{ $filled ? 1 : 0 }},'wght' 400,'GRAD' 0,'opsz' {{ $opsz }}"
    >{{ $icon['material'] ?? $name }}</span>
@else
    <svg
        {{ $attributes->merge(['class' => $svgClass]) }}
        xmlns="http://www.w3.org/2000/svg"
        fill="{{ $isSolid ? 'currentColor' : 'none' }}"
        viewBox="0 0 24 24"
        @if(!$isSolid) stroke-width="1.5" stroke="currentColor" @endif
    >
        {!! $icon['heroicons'] ?? '' !!}
    </svg>
@endif
