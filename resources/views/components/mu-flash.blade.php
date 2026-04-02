@if (session('success'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 4000)"
        x-show="show"
        x-transition
        class="fixed right-4 top-4 z-50 max-w-sm rounded-lg border border-green-200 bg-white px-4 py-3 text-sm text-green-800 shadow-lg dark:border-green-900 dark:bg-gray-900 dark:text-green-200"
        role="status"
    >
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 4000)"
        x-show="show"
        x-transition
        class="fixed right-4 top-4 z-50 max-w-sm rounded-lg border border-red-200 bg-white px-4 py-3 text-sm text-red-800 shadow-lg dark:border-red-900 dark:bg-gray-900 dark:text-red-200"
        role="alert"
    >
        {{ session('error') }}
    </div>
@endif
