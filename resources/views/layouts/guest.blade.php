<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MU Green') }}</title>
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
                <svg class="h-9 w-9 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 0 1-1.161.886l-.143.048a1.107 1.107 0 0 0-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 0 1-1.652.928l-.679-.906a1.125 1.125 0 0 0-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 0 0-8.862 12.872M12.75 3.031a9 9 0 0 1 6.69 14.036m0 0-.177-.529A2.25 2.25 0 0 0 17.128 15H16.5l-.324-.324a1.453 1.453 0 0 0-2.328.377l-.036.073a1.586 1.586 0 0 1-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.105.627a2.25 2.25 0 0 1-1.912 2.59l-1.389.232" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-white">MU Green</h2>
            <p class="mt-2 text-sm font-medium text-green-300">ระบบข้อมูลสิ่งแวดล้อม</p>
            <p class="mt-4 text-sm leading-relaxed text-green-200/60">มหาวิทยาลัยมหิดล</p>

            <div class="mt-8 grid grid-cols-3 gap-4 text-center">
                @php
                    $stats = [
                        ['icon' => '⚡', 'label' => 'พลังงาน'],
                        ['icon' => '💧', 'label' => 'น้ำใช้'],
                        ['icon' => '♻️', 'label' => 'ของเสีย'],
                    ];
                @endphp
                @foreach($stats as $s)
                    <div class="rounded-xl bg-green-900/50 p-3">
                        <div class="text-2xl">{{ $s['icon'] }}</div>
                        <div class="mt-1 text-xs text-green-300">{{ $s['label'] }}</div>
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
