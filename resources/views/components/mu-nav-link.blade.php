@props(['href', 'active' => false, 'title' => null])

<div
    x-data="{
        tt: false,
        pos: { top: 0, left: 0 },
        showTip() {
            if (!sidebarCollapsed) return;
            const r = $el.getBoundingClientRect();
            this.pos = { top: r.top + r.height / 2, left: r.right };
            this.tt = true;
        },
    }"
    x-effect="if (!sidebarCollapsed) tt = false"
    @mouseenter="showTip()"
    @mouseleave="tt = false"
    class="relative"
>
    <a
        href="{{ $href }}"
        {{ $attributes->merge([
            'class' => 'block rounded-lg px-3 py-2 text-sm font-medium transition-colors '
                . ($active
                    ? 'bg-green-800 text-white font-semibold'
                    : 'text-green-200 hover:bg-green-900/70 hover:text-white'),
        ]) }}
    >
        {{ $slot }}
    </a>

    @if($title)
    <template x-teleport="body">
        <div
            x-show="tt"
            x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 translate-x-1"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-1"
            :style="`position:fixed;top:${pos.top}px;left:${pos.left + 12}px;transform:translateY(-50%)`"
            class="pointer-events-none z-[9999] whitespace-nowrap rounded-md bg-gray-800 px-2.5 py-1.5 text-xs font-medium text-white shadow-lg"
            role="tooltip"
        >
            {{ $title }}
            <span class="absolute right-full top-1/2 -translate-y-1/2 h-0 w-0 border-4 border-transparent border-r-gray-800"></span>
        </div>
    </template>
    @endif
</div>
