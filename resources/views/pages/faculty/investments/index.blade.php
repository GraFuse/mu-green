<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">การลงทุน</h1>
            @unless($readOnly)
                <button type="button" x-data @click="$dispatch('open-modal', 'create-investment')"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มรายการ</button>
            @endunless
        </div>
    </x-slot>
    <x-mu-import-export-stub />
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800"><tr>
                    <th class="px-4 py-3">ชื่อ</th><th class="px-4 py-3">หน่วย</th><th class="px-4 py-3">จำนวนเงิน</th><th class="px-4 py-3">GHG/หน่วย</th><th class="px-4 py-3"></th>
                </tr></thead>
                <tbody>
                    @forelse($records as $r)
                        <tr class="border-t odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3 font-medium">{{ $r->name }}</td>
                            <td class="px-4 py-3">{{ $r->investment_unit }}</td>
                            <td class="px-4 py-3">{{ $r->amount }}</td>
                            <td class="px-4 py-3">{{ $r->ghg_per_unit }}</td>
                            <td class="px-4 py-3 text-right">
                                @unless($readOnly)
                                    <a href="{{ route('faculty.investments.edit', $r) }}" class="text-green-700 hover:underline">แก้ไข</a>
                                    <form class="inline" method="POST" action="{{ route('faculty.investments.destroy', $r) }}" onsubmit="return confirm('ลบ?');">@csrf @method('DELETE')<button type="submit" class="ml-2 text-red-600 hover:underline">ลบ</button></form>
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

    @unless($readOnly)
    <x-mu-modal name="create-investment" title="เพิ่มการลงทุน" maxWidth="md">
        <form method="POST" action="{{ route('faculty.investments.store') }}" class="grid gap-4">
            @csrf
            <div>
                <label class="text-sm font-medium">ชื่อรายการ <span class="text-red-500">*</span></label>
                <input name="name" required class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">หน่วยลงทุน</label>
                <input name="investment_unit" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">จำนวนเงิน (THB)</label>
                <input name="amount" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">GHG ต่อหน่วยลงทุน (tCO₂e)</label>
                <input name="ghg_per_unit" type="number" step="0.000001" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <x-slot:footer>
                <button type="button" @click="$dispatch('close-modal', 'create-investment')"
                    class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
            </x-slot:footer>
        </form>
    </x-mu-modal>
    @endunless
</x-app-layout>
