@props(['href', 'active' => false])
<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'block rounded-lg px-3 py-2 text-sm font-medium transition-colors '
            . ($active
                ? 'bg-zinc-100 text-zinc-900 font-semibold'
                : 'text-green-200 hover:bg-green-900/70 hover:text-white'),
    ]) }}
>
    {{ $slot }}
</a>
