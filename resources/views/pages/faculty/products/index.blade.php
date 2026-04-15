<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">สินค้าที่จำหน่าย</h1>
            @unless($readOnly)
                <button type="button" x-data @click="$dispatch('open-modal', 'create-product')"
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
                <x-mu-th align="right">จำนวน</x-mu-th>
                <x-mu-th align="right">ราคา (฿)</x-mu-th>
                <x-mu-th>GHG (tCO₂e)</x-mu-th>
                @unless($readOnly)<x-mu-th></x-mu-th>@endunless
            </tr>
        </thead>
        <tbody>
            @forelse($records as $r)
                <x-mu-tr>
                    <x-mu-td class="font-medium">{{ $r->name }}</x-mu-td>
                    <x-mu-td align="right" mono>{{ $r->quantity }} {{ $r->unit }}</x-mu-td>
                    <x-mu-td align="right" mono>{{ number_format((float) $r->price, 2) }}</x-mu-td>
                    <x-mu-td muted class="text-xs">ผลิต: {{ $r->ghg_production }} / ใช้: {{ $r->ghg_use }} / กำจัด: {{ $r->ghg_disposal }}</x-mu-td>
                    @unless($readOnly)
                    <x-mu-td align="right" :wrap="false">
                        <a href="{{ route('faculty.products.edit', $r) }}"
                           class="rounded-lg px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-50 transition-colors">แก้ไข</a>
                        <form class="inline" method="POST" action="{{ route('faculty.products.destroy', $r) }}" onsubmit="return confirm('ลบรายการนี้?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors">ลบ</button>
                        </form>
                    </x-mu-td>
                    @endunless
                </x-mu-tr>
            @empty
                <x-mu-table-empty :columns="$readOnly ? 4 : 5" icon="tag" message="ยังไม่มีข้อมูลสินค้า" />
            @endforelse
        </tbody>
    </x-mu-table>
    <p class="mt-4 text-sm text-gray-500">คำนวณ GHG — Phase 2</p>

    @unless($readOnly)
    <x-mu-modal name="create-product" title="เพิ่มสินค้า/ผลิตภัณฑ์" maxWidth="xl">
        <form method="POST" action="{{ route('faculty.products.store') }}"
              class="grid gap-4 md:grid-cols-2"
              x-data="{ transport: 'land' }">
            @csrf
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ชื่อสินค้า/ผลิตภัณฑ์ <span class="text-red-500">*</span></label>
                <input name="name" required class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">จำนวน</label>
                <input name="quantity" type="number" step="0.0001" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">หน่วย</label>
                <input name="unit" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ราคา (THB)</label>
                <input name="price" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ขนส่ง</label>
                <select name="transport_method" x-model="transport" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    <option value="land">ทางบก</option>
                    <option value="water">ทางน้ำ</option>
                    <option value="air">ทางอากาศ</option>
                    <option value="none">ไม่มี</option>
                </select>
            </div>
            <div x-show="transport !== 'none'" x-cloak>
                <label class="text-sm font-medium">ระยะทาง (km)</label>
                <input name="transport_distance_km" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            @foreach(['ghg_production'=>'GHG การผลิต (tCO₂e)','ghg_use'=>'GHG การใช้งาน','ghg_disposal'=>'GHG การกำจัด'] as $f=>$lbl)
                <div>
                    <label class="text-sm font-medium">{{ $lbl }}</label>
                    <input name="{{ $f }}" type="number" step="0.000001" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
                </div>
            @endforeach
            <x-slot:footer>
                <button type="button" @click="$dispatch('close-modal', 'create-product')"
                    class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
            </x-slot:footer>
        </form>
    </x-mu-modal>
    @endunless
</x-app-layout>
