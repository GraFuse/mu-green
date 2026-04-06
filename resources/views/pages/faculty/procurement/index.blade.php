<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">วัตถุดิบและบริการ (Procurement)</h1>
            @unless($readOnly)
                <button type="button" x-data @click="$dispatch('open-modal', 'create-procurement')"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มรายการ</button>
            @endunless
        </div>
    </x-slot>

    <x-mu-import-export-stub :importRoute="route('faculty.procurement.import')" section="procurement" />

    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="ค้นหาชื่อรายการ" class="rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
        <button type="submit" class="rounded-lg bg-gray-800 px-3 py-2 text-sm text-white hover:bg-gray-900">ค้นหา</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left dark:bg-gray-800">
                    <tr>
                        <th class="px-4 py-3"><a href="{{ request()->fullUrlWithQuery(['sort'=>'name','dir'=>request('sort')==='name'&&request('dir')==='asc'?'desc':'asc']) }}">ชื่อรายการ</a></th>
                        <th class="px-4 py-3">หมวดหมู่</th>
                        <th class="px-4 py-3">จำนวน</th>
                        <th class="px-4 py-3">ราคา</th>
                        <th class="px-4 py-3">จัดซื้อโดย</th>
                        <th class="px-4 py-3">ขนส่ง</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $row)
                        <tr class="border-t odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3 font-medium">{{ $row->name }}</td>
                            <td class="px-4 py-3">{{ $row->category?->name_th }}</td>
                            <td class="px-4 py-3">{{ $row->quantity }} {{ $row->unit }}</td>
                            <td class="px-4 py-3">{{ number_format((float) $row->price, 2) }}</td>
                            <td class="px-4 py-3">{{ $row->purchased_by === 'self' ? 'ส่วนงาน' : 'ผู้จ้างเหมา' }}</td>
                            <td class="px-4 py-3">{{ $row->transport_method }}</td>
                            <td class="px-4 py-3 text-right">
                                @unless($readOnly)
                                    <a href="{{ route('faculty.procurement.edit', $row) }}" class="text-green-700 hover:underline">แก้ไข</a>
                                    <form class="inline" method="POST" action="{{ route('faculty.procurement.destroy', $row) }}" onsubmit="return confirm('ลบ?');">@csrf @method('DELETE')<button class="ml-2 text-red-600 hover:underline" type="submit">ลบ</button></form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">ยังไม่มีข้อมูล</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t px-4 py-3 dark:border-gray-800">{{ $items->links() }}</div>
    </div>

    @unless($readOnly)
    <x-mu-modal name="create-procurement" title="เพิ่มรายการจัดซื้อ" maxWidth="xl">
        <form method="POST" action="{{ route('faculty.procurement.store') }}"
              class="grid gap-4 md:grid-cols-2"
              x-data="{ transport: 'land' }">
            @csrf
            <div class="md:col-span-2">
                <label class="text-sm font-medium">หมวดหมู่ <span class="text-red-500">*</span></label>
                <select name="category_id" required class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($createCategories as $c)
                        <option value="{{ $c->id }}">{{ $c->name_th }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ชื่อรายการ <span class="text-red-500">*</span></label>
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
            <div class="md:col-span-2">
                <span class="text-sm font-medium">จัดซื้อโดย <span class="text-red-500">*</span></span>
                <div class="mt-2 flex gap-4">
                    <label class="inline-flex items-center gap-2"><input type="radio" name="purchased_by" value="self" checked /> ส่วนงานจัดซื้อเอง</label>
                    <label class="inline-flex items-center gap-2"><input type="radio" name="purchased_by" value="contractor" /> ผู้จ้างเหมา</label>
                </div>
            </div>
            <div>
                <label class="text-sm font-medium">วิธีการขนส่ง</label>
                <select name="transport_method" x-model="transport" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    <option value="land">ทางบก</option>
                    <option value="water">ทางน้ำ</option>
                    <option value="air">ทางอากาศ</option>
                    <option value="none">ไม่มีการขนส่ง</option>
                </select>
            </div>
            <div x-show="transport !== 'none'" x-cloak>
                <label class="text-sm font-medium">ระยะทาง (km)</label>
                <input name="transport_distance_km" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ประเภทการใช้งาน</label>
                <select name="usage_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(\App\Enums\UsageType::cases() as $ut)
                        <option value="{{ $ut->value }}">{{ $ut->labelTh() }}</option>
                    @endforeach
                </select>
            </div>
            <x-slot:footer>
                <button type="button" @click="$dispatch('close-modal', 'create-procurement')"
                    class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
            </x-slot:footer>
        </form>
    </x-mu-modal>
    @endunless
</x-app-layout>
