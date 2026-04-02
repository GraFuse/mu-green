<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MU Green — ระบบกำลังพัฒนา</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100">
<div class="flex min-h-screen flex-col items-center justify-center px-4">
    <div class="text-center">
        <h1 class="text-3xl font-bold text-green-600">MU Green</h1>
        <p class="mt-2 text-lg">ระบบกำลังพัฒนา (Environmental Data)</p>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">มหาวิทยาลัยมหิดล</p>
        <div class="mt-8">
            <a href="{{ route('login') }}" class="inline-flex rounded-lg bg-green-600 px-6 py-2 font-semibold text-white hover:bg-green-700">เข้าสู่ระบบ</a>
        </div>
    </div>
</div>
</body>
</html>
