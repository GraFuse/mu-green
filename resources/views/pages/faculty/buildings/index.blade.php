<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">อาคาร (Buildings)</h1>
            @unless(auth()->user()->isReadOnly())
                <a href="{{ route('faculty.buildings.create') }}" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มอาคาร</a>
            @endunless
        </div>
    </x-slot>

    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="sticky top-0 bg-gray-50 text-left dark:bg-gray-800">
                    <tr>
                        <th class="px-4 py-3">ชื่ออาคาร</th>
                        <th class="px-4 py-3">ชั้น</th>
                        <th class="px-4 py-3">พื้นที่ใช้สอย (m²)</th>
                        <th class="px-4 py-3">Smart</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buildings as $b)
                        <tr class="border-t border-gray-100 odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3 font-medium">{{ $b->name }}</td>
                            <td class="px-4 py-3">{{ $b->floors }}</td>
                            <td class="px-4 py-3">{{ $b->total_usable_area_sqm }}</td>
                            <td class="px-4 py-3">
                                @if($b->is_smart_building)
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">Smart Building</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @unless(auth()->user()->isReadOnly())
                                    <a href="{{ route('faculty.buildings.edit', $b) }}" class="text-green-700 hover:underline dark:text-green-400">แก้ไข</a>
                                    <form action="{{ route('faculty.buildings.destroy', $b) }}" method="POST" class="inline" onsubmit="return confirm('ลบรายการนี้?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="ml-2 text-red-600 hover:underline">ลบ</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">ยังไม่มีข้อมูล</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-gray-100 px-4 py-3 dark:border-gray-800">{{ $buildings->links() }}</div>
    </div>
</x-app-layout>
