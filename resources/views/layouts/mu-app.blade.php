<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100">
<div class="flex min-h-screen">
    @include('components.mu-sidebar')
    <div class="flex min-h-screen flex-1 flex-col">
        @include('components.mu-topbar')
        <main class="flex-1 p-4 md:p-8">
            @isset($header)
                <div class="mb-6">
                    {{ $header }}
                </div>
            @endisset
            @include('components.mu-flash')
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
