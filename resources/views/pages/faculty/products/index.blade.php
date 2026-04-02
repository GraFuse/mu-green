<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">สินค้าที่จำหน่าย</h1>
            @unless($readOnly)
                <a href="{{ route('faculty.products.create') }}" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มรายการ</a>
            @endunless
        </div>
    </x-slot>
    <x-mu-import-export-stub />
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800"><tr>
                    <th class="px-4 py-3">ชื่อ</th><th class="px-4 py-3">จำนวน</th><th class="px-4 py-3">ราคา</th><th class="px-4 py-3">GHG (tCO₂e)</th><th class="px-4 py-3"></th>
                </tr></thead>
                <tbody>
                    @forelse($records as $r)
                        <tr class="border-t odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3 font-medium">{{ $r->name }}</td>
                            <td class="px-4 py-3">{{ $r->quantity }} {{ $r->unit }}</td>
                            <td class="px-4 py-3">{{ $r->price }}</td>
                            <td class="px-4 py-3 text-xs">ผลิต: {{ $r->ghg_production }} / ใช้: {{ $r->ghg_use }} / กำจัด: {{ $r->ghg_disposal }}</td>
                            <td class="px-4 py-3 text-right">
                                @unless($readOnly)
                                    <a href="{{ route('faculty.products.edit', $r) }}" class="text-green-700 hover:underline">แก้ไข</a>
                                    <form class="inline" method="POST" action="{{ route('faculty.products.destroy', $r) }}" onsubmit="return confirm('ลบ?');">@csrf @method('DELETE')<button type="submit" class="ml-2 text-red-600 hover:underline">ลบ</button></form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">ยังไม่มีข้อมูล</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t px-4 py-3 dark:border-gray-800">{{ $records->links() }}</div>
    </div>
    <p class="mt-4 text-sm text-gray-500">คำนวณ GHG — Phase 2</p>
</x-app-layout>
