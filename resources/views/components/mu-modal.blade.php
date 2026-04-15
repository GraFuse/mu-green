@props([
    'name',
    'title'    => '',
    'maxWidth' => 'lg',
    'type'     => 'default', {{-- default | info | warning | danger --}}
    'show'     => false,
])

@php
$widthClass = [
    'sm'  => 'sm:max-w-sm',
    'md'  => 'sm:max-w-md',
    'lg'  => 'sm:max-w-lg',
    'xl'  => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
    '3xl' => 'sm:max-w-3xl',
    '4xl' => 'sm:max-w-4xl',
][$maxWidth] ?? 'sm:max-w-lg';

$iconBg = [
    'default' => 'bg-green-100',
    'info'    => 'bg-blue-100',
    'warning' => 'bg-amber-100',
    'danger'  => 'bg-red-100',
][$type] ?? 'bg-green-100';

$iconColor = [
    'default' => 'text-green-700',
    'info'    => 'text-blue-600',
    'warning' => 'text-amber-600',
    'danger'  => 'text-red-600',
][$type] ?? 'text-green-700';
@endphp

<div
    x-data="{
        show: @js($show),
        focusables() {
            let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])'
            return [...$el.querySelectorAll(selector)].filter(el => !el.hasAttribute('disabled'))
        },
        firstFocusable() { return this.focusables()[0] },
        nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
        prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.focusables().slice(-1)[0] },
        nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
        prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) - 1 },
    }"
    x-init="$watch('show', val => {
        document.body.classList.toggle('overflow-hidden', val)
        if (val) $nextTick(() => firstFocusable()?.focus())
    })"
    x-on:open-modal.window="$event.detail === '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail === '{{ $name }}' ? show = false : null"
    x-on:keydown.escape.window="show = false"
    x-on:keydown.tab.prevent="$event.shiftKey ? prevFocusable().focus() : nextFocusable().focus()"
    x-show="show"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    style="display: {{ $show ? 'flex' : 'none' }};"
    role="dialog"
    aria-modal="true"
    @if($title) aria-labelledby="modal-title-{{ $name }}" @endif
>
    {{-- Backdrop --}}
    <div
        x-show="show"
        x-on:click="show = false"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"
        aria-hidden="true"
    ></div>

    {{-- Panel --}}
    <div
        x-show="show"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
        class="relative w-full {{ $widthClass }} rounded-xl bg-white shadow-2xl ring-1 ring-black/5"
    >
        {{-- Header --}}
        @if($title || isset($header))
        <div class="flex items-start gap-3 border-b border-gray-100 px-5 py-4">
            {{-- Type icon --}}
            @if($type !== 'default')
            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $iconBg }}">
                @if($type === 'info')
                <x-mu-icon name="info-circle" size="sm" class="{{ $iconColor }}" />
                @elseif($type === 'warning')
                <x-mu-icon name="warning-triangle" size="sm" class="{{ $iconColor }}" />
                @elseif($type === 'danger')
                <x-mu-icon name="x-circle" size="sm" class="{{ $iconColor }}" />
                @endif
            </div>
            @endif

            {{-- Title / custom header --}}
            <div class="flex-1 min-w-0">
                @if(isset($header))
                    {{ $header }}
                @else
                    <h3 id="modal-title-{{ $name }}" class="text-base font-semibold text-gray-900 leading-snug">
                        {{ $title }}
                    </h3>
                @endif
            </div>

            {{-- Close button --}}
            <button
                type="button"
                x-on:click="show = false"
                class="-mt-0.5 -mr-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-green-500"
                aria-label="ปิด"
            >
                <x-mu-icon name="x-mark" size="sm" />
            </button>
        </div>
        @endif

        {{-- Body --}}
        <div class="px-5 py-4 text-sm text-gray-700">
            {{ $slot }}
        </div>

        {{-- Footer --}}
        @if(isset($footer))
        <div class="flex items-center justify-end gap-2 border-t border-gray-100 px-5 py-3">
            {{ $footer }}
        </div>
        @endif
    </div>
</div>
