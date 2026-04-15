@props([
    'scrollable' => true, // wrap in overflow-x-auto
])

<div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
    @if($scrollable)
    <div class="overflow-x-auto">
        <table {{ $attributes->merge(['class' => 'min-w-full text-sm']) }}>
            {{ $slot }}
        </table>
    </div>
    @else
    <table {{ $attributes->merge(['class' => 'min-w-full text-sm']) }}>
        {{ $slot }}
    </table>
    @endif

    @isset($pagination)
    <div class="border-t border-gray-100 px-4 py-3">
        {{ $pagination }}
    </div>
    @endisset
</div>
