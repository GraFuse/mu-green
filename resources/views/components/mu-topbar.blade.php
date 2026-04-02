@php
    $u = auth()->user();
    $fid = session('selected_faculty_id');
    $fy = session('selected_fiscal_year');
    $facultyName = $fid ? \App\Models\Faculty::query()->whereKey($fid)->value('name_th') : null;
@endphp
<header class="flex items-center justify-between border-b border-gray-200 bg-white px-4 py-3 dark:border-gray-800 dark:bg-gray-900">
    <div class="flex flex-wrap items-center gap-3 text-sm">
        <span class="font-medium text-gray-900 dark:text-gray-100">{{ $u->name }}</span>
        <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-800 dark:bg-green-950 dark:text-green-200">{{ $u->role->labelTh() }}</span>
        @if($facultyName)
            <span class="text-gray-600 dark:text-gray-300">คณะ: {{ $facultyName }}</span>
        @endif
        @if($fy)
            <span class="text-gray-600 dark:text-gray-300">ปีงบ: {{ $fy }}</span>
        @endif
    </div>
    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">{{ __('Logout') }}</button>
        </form>
    </div>
</header>
