@props([
    'align' => 'left',   // left | center | right
    'width' => null,     // e.g. 'w-px' | 'w-32' — optional fixed width
])

@php
$alignClass = match($align) {
    'center' => 'text-center',
    'right'  => 'text-right',
    default  => 'text-left',
};
@endphp

<th
    {{ $attributes->merge(['class' => trim("px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 {$alignClass} " . ($width ?? ''))]) }}
>
    {{ $slot }}
</th>
