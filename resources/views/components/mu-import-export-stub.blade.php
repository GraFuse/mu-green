@props(['importRoute' => null, 'section' => 'data'])
<div class="mb-4 flex flex-wrap gap-2">
    <button type="button" class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" title="Coming in Phase 2" onclick="alert('นำออกข้อมูล — Phase 2')">นำออกข้อมูล (Export)</button>
    @if($importRoute)
        <form method="POST" action="{{ $importRoute }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
            @csrf
            <label class="text-sm text-gray-600 dark:text-gray-300">นำเข้า Excel (.xlsx)</label>
            <input type="file" name="file" accept=".xlsx,.xls" class="text-sm" />
            <button type="submit" class="rounded-lg bg-green-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-green-700">อัปโหลด</button>
        </form>
    @endif
</div>
