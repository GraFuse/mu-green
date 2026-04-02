@props(['href', 'active' => false])
<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'block rounded-lg px-3 py-2 font-medium transition ' . ($active ? 'bg-emerald-600 text-white' : 'text-gray-200 hover:bg-gray-700'),
    ]) }}
>
    {{ $slot }}
</a>
