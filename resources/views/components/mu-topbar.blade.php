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
        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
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
                <svg class="h-3.5 w-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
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
                <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                </svg>
                ออกจากระบบ
            </button>
        </form>
    </div>
</header>
