<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MU Green — ระบบข้อมูลสิ่งแวดล้อม มหาวิทยาลัยมหิดล</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

{{-- Hero Section --}}
<div class="relative min-h-screen overflow-hidden bg-green-950">

    {{-- Decorative SVG background --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        {{-- Large background circle --}}
        <div class="absolute -left-32 -top-32 h-[600px] w-[600px] rounded-full bg-green-900/40"></div>
        <div class="absolute -right-24 bottom-0 h-[500px] w-[500px] rounded-full bg-green-900/30"></div>

        {{-- Floating leaf shapes --}}
        <svg class="absolute right-16 top-20 h-64 w-64 text-green-800/50" viewBox="0 0 200 200" fill="currentColor">
            <path d="M100 10 C60 10, 10 50, 10 100 C10 150, 60 190, 100 190 C100 190, 100 100, 100 10 Z"/>
            <path d="M100 10 C140 10, 190 50, 190 100 C190 150, 140 190, 100 190 C100 190, 100 100, 100 10 Z" opacity="0.6"/>
            <line x1="100" y1="10" x2="100" y2="190" stroke="currentColor" stroke-width="1.5" opacity="0.4"/>
        </svg>

        <svg class="absolute left-24 bottom-24 h-48 w-48 rotate-45 text-green-800/40" viewBox="0 0 200 200" fill="currentColor">
            <path d="M100 10 C60 10, 10 50, 10 100 C10 150, 60 190, 100 190 C100 190, 100 100, 100 10 Z"/>
            <path d="M100 10 C140 10, 190 50, 190 100 C190 150, 140 190, 100 190 C100 190, 100 100, 100 10 Z" opacity="0.6"/>
        </svg>

        <svg class="absolute left-1/2 top-12 h-32 w-32 -translate-x-1/2 text-green-700/20" viewBox="0 0 200 200" fill="currentColor">
            <path d="M100 10 C60 10, 10 50, 10 100 C10 150, 60 190, 100 190 C100 190, 100 100, 100 10 Z"/>
            <path d="M100 10 C140 10, 190 50, 190 100 C190 150, 140 190, 100 190 C100 190, 100 100, 100 10 Z" opacity="0.6"/>
        </svg>

        {{-- Small dots grid pattern --}}
        <div class="absolute inset-0 opacity-10"
             style="background-image: radial-gradient(circle, #4ade80 1px, transparent 1px); background-size: 48px 48px;">
        </div>
    </div>

    {{-- Content --}}
    <div class="relative flex min-h-screen flex-col items-center justify-center px-6 py-20 text-center">
        {{-- Leaf icon badge --}}
        <div class="mb-6 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-green-700 shadow-lg">
            <svg class="h-9 w-9 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" />
                {{-- Use leaf/sprout alternative --}}
            </svg>
        </div>

        {{-- Brand --}}
        <h1 class="text-5xl font-bold tracking-tight text-white sm:text-6xl">
            MU <span class="text-green-400">Green</span>
        </h1>
        <p class="mt-3 text-lg font-medium text-green-300">ระบบข้อมูลสิ่งแวดล้อม มหาวิทยาลัยมหิดล</p>
        <p class="mt-4 max-w-xl text-sm leading-relaxed text-green-200/70">
            รวบรวมและวิเคราะห์ข้อมูลการใช้พลังงาน น้ำ ของเสีย และการปล่อยก๊าซเรือนกระจก
            เพื่อมุ่งสู่มหาวิทยาลัยสีเขียวที่ยั่งยืน
        </p>

        {{-- CTA --}}
        <div class="mt-10">
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-green-500 px-8 py-3 text-base font-semibold text-white shadow-lg transition hover:bg-green-400 focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-offset-2 focus:ring-offset-green-950">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                </svg>
                เข้าสู่ระบบ
            </a>
        </div>

        {{-- Category cards --}}
        <div class="mt-20 grid w-full max-w-4xl grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @php
                $categories = [
                    ['label' => 'พลังงานไฟฟ้า', 'color' => 'text-yellow-400', 'bg' => 'bg-yellow-900/30', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z"/>'],
                    ['label' => 'น้ำใช้', 'color' => 'text-blue-400', 'bg' => 'bg-blue-900/30', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15M14.25 3.104c.251.023.501.05.75.082M19.8 15a2.25 2.25 0 0 1 .45 1.546 2.25 2.25 0 0 1-2.25 2.25H5.79a2.25 2.25 0 0 1-2.25-2.25c0-.526.166-1.038.45-1.546m13.8 0H4.2"/>'],
                    ['label' => 'กากของเสีย', 'color' => 'text-orange-400', 'bg' => 'bg-orange-900/30', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>'],
                    ['label' => 'การเดินทาง', 'color' => 'text-teal-400', 'bg' => 'bg-teal-900/30', 'icon' => '<path d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>'],
                    ['label' => 'วัตถุดิบ', 'color' => 'text-green-400', 'bg' => 'bg-green-900/30', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>'],
                    ['label' => 'การลงทุน', 'color' => 'text-emerald-400', 'bg' => 'bg-emerald-900/30', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>'],
                ];
            @endphp

            @foreach($categories as $cat)
                <div class="flex flex-col items-center gap-2 rounded-2xl {{ $cat['bg'] }} p-4">
                    <svg class="h-7 w-7 {{ $cat['color'] }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        {!! $cat['icon'] !!}
                    </svg>
                    <span class="text-xs font-medium text-white/80">{{ $cat['label'] }}</span>
                </div>
            @endforeach
        </div>

        {{-- Footer note --}}
        <p class="mt-16 text-xs text-green-600">© {{ date('Y') }} Mahidol University · MU Green Environmental Data System</p>
    </div>
</div>

</body>
</html>
