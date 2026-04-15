@php
    $u = auth()->user();
    $facultyName = $u->department?->name_th;
    $fy = \App\Models\FiscalYear::query()->where('is_active', true)->orderByDesc('year')->value('year');
@endphp
<header class="flex items-center justify-between border-b border-green-100 bg-white px-4 py-3">
    {{-- Mobile hamburger --}}
    <button
        @click="mobileDrawerOpen = true"
        class="mr-3 flex rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 md:hidden"
        aria-label="เปิดเมนู"
    >
        <x-mu-icon name="menu" />
    </button>

    {{-- Left: breadcrumb context --}}
    <div class="flex flex-wrap items-center gap-2 text-sm">
        <span class="font-semibold text-gray-800">{{ $u->name }}</span>
        @foreach($u->roles as $role)
            <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">
                {{ $role->labelTh() }}
            </span>
        @endforeach
        @if($facultyName)
            <span class="hidden items-center gap-1 text-gray-400 sm:flex">
                <x-mu-icon name="chevron-right" size="xs" class="shrink-0" />
                <span class="text-gray-600">{{ $facultyName }}</span>
            </span>
        @endif
        @if($fy)
            <span class="rounded-md bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700 ring-1 ring-green-200">
                ปีงบ {{ $fy }}
            </span>
        @endif
    </div>

    {{-- Right: actions --}}
    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                <x-mu-icon name="logout" size="xs" />
                ออกจากระบบ
            </button>
        </form>
    </div>
</header>
