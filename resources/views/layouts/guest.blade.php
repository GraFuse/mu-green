<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MU Green') }}</title>
    <link rel="icon" type="image/png" href="/img/favicon.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="preconnect" href="https://fonts.bunny.net">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
<div class="flex min-h-screen">

    {{-- Left panel — nature illustration --}}
    <div class="relative hidden w-1/2 flex-col items-center justify-center overflow-hidden bg-green-950 lg:flex">

        {{-- Decorative background circles --}}
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="absolute -left-20 -top-20 h-80 w-80 rounded-full bg-green-900/60"></div>
            <div class="absolute -bottom-20 -right-20 h-96 w-96 rounded-full bg-green-900/40"></div>
            <div class="absolute inset-0 opacity-10"
                 style="background-image: radial-gradient(circle, #4ade80 1px, transparent 1px); background-size: 40px 40px;">
            </div>
        </div>

        {{-- Leaf decorations --}}
        <svg class="pointer-events-none absolute right-8 top-16 h-52 w-52 text-green-800/60" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
            <path d="M100 10 C60 10, 10 50, 10 100 C10 150, 60 190, 100 190 C100 190, 100 100, 100 10 Z"/>
            <path d="M100 10 C140 10, 190 50, 190 100 C190 150, 140 190, 100 190 C100 190, 100 100, 100 10 Z" opacity="0.6"/>
            <line x1="100" y1="10" x2="100" y2="190" stroke="currentColor" stroke-width="2" opacity="0.3"/>
            <line x1="100" y1="60" x2="60" y2="100" stroke="currentColor" stroke-width="1" opacity="0.3"/>
            <line x1="100" y1="80" x2="140" y2="120" stroke="currentColor" stroke-width="1" opacity="0.3"/>
        </svg>

        <svg class="pointer-events-none absolute bottom-12 left-8 h-40 w-40 rotate-12 text-green-800/40" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
            <path d="M100 10 C60 10, 10 50, 10 100 C10 150, 60 190, 100 190 C100 190, 100 100, 100 10 Z"/>
            <path d="M100 10 C140 10, 190 50, 190 100 C190 150, 140 190, 100 190 C100 190, 100 100, 100 10 Z" opacity="0.6"/>
        </svg>

        {{-- Content --}}
        <div class="relative z-10 px-12 text-center">
            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-green-700 shadow-xl">
                <x-mu-eco-icon size="lg" class="text-white" />
            </div>
            <h2 class="text-3xl font-bold text-white">MU Green</h2>
            <p class="mt-2 text-sm font-medium text-green-300">ระบบข้อมูลสิ่งแวดล้อม</p>
            <p class="mt-4 text-sm leading-relaxed text-green-200/60">มหาวิทยาลัยมหิดล</p>

            <div class="mt-8 grid grid-cols-3 gap-3 text-center">
                @php
                    $stats = [
                        ['label' => 'พลังงานไฟฟ้า', 'color' => 'text-yellow-400', 'icon' => 'bolt'],
                        ['label' => 'น้ำใช้',         'color' => 'text-blue-400',   'icon' => 'water'],
                        ['label' => 'กากของเสีย',    'color' => 'text-orange-400', 'icon' => 'trash'],
                        ['label' => 'การเดินทาง',    'color' => 'text-teal-400',   'icon' => 'vehicle'],
                        ['label' => 'วัตถุดิบ',       'color' => 'text-green-400',  'icon' => 'box'],
                        ['label' => 'การลงทุน',      'color' => 'text-emerald-400','icon' => 'chart-bar'],
                    ];
                @endphp
                @foreach($stats as $s)
                    <div class="rounded-xl bg-green-900/50 p-3">
                        <x-mu-icon :name="$s['icon']" size="md" class="mx-auto {{ $s['color'] }}" />
                        <div class="mt-1.5 text-xs text-green-300">{{ $s['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right panel — form --}}
    <div class="flex flex-1 flex-col items-center justify-center bg-white px-6 py-12 lg:px-16">
        {{-- Mobile brand --}}
        <div class="mb-8 text-center lg:hidden">
            <a href="/" class="text-2xl font-bold text-green-700">MU Green</a>
            <p class="mt-1 text-xs text-gray-500">ระบบข้อมูลสิ่งแวดล้อม มหาวิทยาลัยมหิดล</p>
        </div>

        <div class="w-full max-w-sm">
            {{ $slot }}
        </div>

        <p class="mt-10 text-xs text-gray-400">© {{ date('Y') }} Mahidol University</p>
    </div>

</div>
</body>
</html>
