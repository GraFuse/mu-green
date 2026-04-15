{{--
    Standard body row: subtle zebra + green hover + row separator.
    Usage:
        <x-mu-tr>
            <x-mu-td>…</x-mu-td>
        </x-mu-tr>
--}}
<tr {{ $attributes->merge(['class' => 'border-b border-gray-100 last:border-0 odd:bg-white even:bg-gray-50/60 hover:bg-green-50/50 transition-colors duration-100']) }}>
    {{ $slot }}
</tr>
