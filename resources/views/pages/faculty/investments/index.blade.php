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
    <x-mu-table>
        <x-slot:pagination>{{ $records->links() }}</x-slot:pagination>
        <thead class="border-b border-gray-100 bg-gray-50">
            <tr>
                <x-mu-th>ชื่อ</x-mu-th>
                <x-mu-th>หน่วย</x-mu-th>
                <x-mu-th align="right">จำนวนเงิน (฿)</x-mu-th>
                <x-mu-th align="right">GHG/หน่วย</x-mu-th>
                @unless($readOnly)<x-mu-th></x-mu-th>@endunless
            </tr>
        </thead>
        <tbody>
            @forelse($records as $r)
                <x-mu-tr>
                    <x-mu-td class="font-medium">{{ $r->name }}</x-mu-td>
                    <x-mu-td muted>{{ $r->investment_unit }}</x-mu-td>
                    <x-mu-td align="right" mono>{{ number_format((float) $r->amount, 2) }}</x-mu-td>
                    <x-mu-td align="right" mono>{{ $r->ghg_per_unit ?? '—' }}</x-mu-td>
                    @unless($readOnly)
                    <x-mu-td align="right" :wrap="false">
                        <a href="{{ route('faculty.investments.edit', $r) }}"
                           class="rounded-lg px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-50 transition-colors">แก้ไข</a>
                        <form class="inline" method="POST" action="{{ route('faculty.investments.destroy', $r) }}" onsubmit="return confirm('ลบรายการนี้?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors">ลบ</button>
                        </form>
                    </x-mu-td>
                    @endunless
                </x-mu-tr>
            @empty
                <x-mu-table-empty :columns="$readOnly ? 4 : 5" icon="chart-bar" message="ยังไม่มีข้อมูลการลงทุน" />
            @endforelse
        </tbody>
    </x-mu-table>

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
