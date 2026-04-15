@props([
    'align' => 'left',   // left | center | right
    'muted' => false,    // dimmer text for secondary data
    'mono'  => false,    // monospace font for numbers/codes
    'wrap'  => true,     // false → whitespace-nowrap
])

@php
$alignClass = match($align) {
    'center' => 'text-center',
    'right'  => 'text-right',
    default  => 'text-left',
};
$colorClass = $muted ? 'text-gray-500'  : 'text-gray-800';
$fontClass  = $mono  ? 'font-mono text-xs tabular-nums' : '';
$wrapClass  = $wrap  ? '' : 'whitespace-nowrap';
@endphp

<td {{ $attributes->merge(['class' => trim("px-4 py-3 {$alignClass} {$colorClass} {$fontClass} {$wrapClass}")]) }}>
    {{ $slot }}
</td>
