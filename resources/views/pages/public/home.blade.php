<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MU Green — ระบบข้อมูลสิ่งแวดล้อม มหาวิทยาลัยมหิดล</title>
    <link rel="icon" type="image/png" href="/img/favicon.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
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
        {{-- Eco icon badge --}}
        <div class="mb-6 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-green-700 shadow-lg">
            <x-mu-eco-icon size="lg" class="text-white" />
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
                <x-mu-icon name="login" />
                เข้าสู่ระบบ
            </a>
        </div>

        {{-- Category cards --}}
        <div class="mt-20 grid w-full max-w-4xl grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @php
                $categories = [
                    ['label' => 'พลังงานไฟฟ้า', 'color' => 'text-yellow-400', 'bg' => 'bg-yellow-900/30', 'icon' => 'bolt'],
                    ['label' => 'น้ำใช้',         'color' => 'text-blue-400',   'bg' => 'bg-blue-900/30',   'icon' => 'water'],
                    ['label' => 'กากของเสีย',    'color' => 'text-orange-400', 'bg' => 'bg-orange-900/30', 'icon' => 'trash'],
                    ['label' => 'การเดินทาง',    'color' => 'text-teal-400',   'bg' => 'bg-teal-900/30',   'icon' => 'vehicle'],
                    ['label' => 'วัตถุดิบ',       'color' => 'text-green-400',  'bg' => 'bg-green-900/30',  'icon' => 'box'],
                    ['label' => 'การลงทุน',      'color' => 'text-emerald-400','bg' => 'bg-emerald-900/30','icon' => 'chart-bar'],
                ];
            @endphp

            @foreach($categories as $cat)
                <div class="flex flex-col items-center gap-2 rounded-2xl {{ $cat['bg'] }} p-4">
                    <x-mu-icon :name="$cat['icon']" size="lg" class="{{ $cat['color'] }}" />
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
