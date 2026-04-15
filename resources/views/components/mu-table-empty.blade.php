@props([
    'columns' => 1,
    'message' => 'ยังไม่มีข้อมูล',
    'icon'    => 'document',
])

<tr>
    <td colspan="{{ $columns }}" class="px-4 py-14 text-center">
        <div class="flex flex-col items-center gap-3">
            <x-mu-icon :name="$icon" size="lg" class="text-gray-300" />
            <span class="text-sm text-gray-400">{{ $message }}</span>
        </div>
    </td>
</tr>
