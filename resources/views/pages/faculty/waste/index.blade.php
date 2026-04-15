<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">กากของเสีย (Waste)</h1>
            @unless($readOnly)
                <button type="button" x-data @click="$dispatch('open-modal', 'create-waste')"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มรายการ</button>
            @endunless
        </div>
    </x-slot>
    <x-mu-import-export-stub />
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <select name="waste_category_id" class="rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800">
            <option value="">ทุกหมวด</option>
            @foreach(\App\Models\WasteCategory::query()->where('fiscal_year', $fiscalYear)->orderBy('name_th')->get() as $c)
                <option value="{{ $c->id }}" @selected(request('waste_category_id')==$c->id)>{{ $c->name_th }}</option>
            @endforeach
        </select>
        <select name="period_type" class="rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800">
            <option value="">ทุกช่วงเวลา</option>
            @foreach(\App\Enums\WastePeriodType::cases() as $p)
                <option value="{{ $p->value }}" @selected(request('period_type')===$p->value)>{{ $p->labelTh() }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-gray-800 px-3 py-2 text-sm text-white" type="submit">กรอง</button>
    </form>
    <x-mu-table>
        <x-slot:pagination>{{ $records->links() }}</x-slot:pagination>
        <thead class="border-b border-gray-100 bg-gray-50">
            <tr>
                <x-mu-th>หมวด</x-mu-th>
                <x-mu-th>ช่วงเวลา</x-mu-th>
                <x-mu-th align="right">kg</x-mu-th>
                <x-mu-th>วิธีการจัดการ</x-mu-th>
                @unless($readOnly)<x-mu-th></x-mu-th>@endunless
            </tr>
        </thead>
        <tbody>
            @forelse($records as $r)
                <x-mu-tr>
                    <x-mu-td>{{ $r->category?->name_th ?? '—' }}</x-mu-td>
                    <x-mu-td muted>{{ $r->period_type->labelTh() }} {{ $r->period_value }}</x-mu-td>
                    <x-mu-td align="right" mono>{{ number_format($r->quantity_kg, 2) }}</x-mu-td>
                    <x-mu-td muted>{{ $r->management_method }}</x-mu-td>
                    @unless($readOnly)
                    <x-mu-td align="right" :wrap="false">
                        <a href="{{ route('faculty.waste.edit', $r) }}"
                           class="rounded-lg px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-50 transition-colors">แก้ไข</a>
                        <form class="inline" method="POST" action="{{ route('faculty.waste.destroy', $r) }}" onsubmit="return confirm('ลบรายการนี้?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors">ลบ</button>
                        </form>
                    </x-mu-td>
                    @endunless
                </x-mu-tr>
            @empty
                <x-mu-table-empty :columns="$readOnly ? 4 : 5" icon="trash" message="ยังไม่มีข้อมูลกากของเสีย" />
            @endforelse
        </tbody>
    </x-mu-table>

    @unless($readOnly)
    <x-mu-modal name="create-waste" title="เพิ่มกากของเสีย" maxWidth="xl">
        <form method="POST" action="{{ route('faculty.waste.store') }}"
              class="grid gap-4 md:grid-cols-2"
              x-data="{ period: 'monthly' }">
            @csrf
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ประเภทกากของเสีย</label>
                <select name="waste_category_id" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($createCategories as $c)
                        <option value="{{ $c->id }}">{{ $c->name_th }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <span class="text-sm font-medium">ช่วงเวลารายงาน</span>
                <div class="mt-2 flex flex-wrap gap-4">
                    @foreach(\App\Enums\WastePeriodType::cases() as $p)
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="period_type" value="{{ $p->value }}" x-model="period" @checked($loop->first) />
                            {{ $p->labelTh() }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ค่าช่วงเวลา (เช่น วันที่ / เดือน / ไตรมาส)</label>
                <input name="period_value" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ปริมาณ (kg)</label>
                <input name="quantity_kg" type="number" step="0.0001" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">วิธีการจัดการ</label>
                <select name="management_method" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    <option value="landfill">ฝังกลบ</option>
                    <option value="incineration">เผา</option>
                    <option value="recycle">รีไซเคิล</option>
                    <option value="compost">Composting</option>
                    <option value="other">อื่นๆ</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">อาคารที่เกิดของเสีย</label>
                <select name="building_id" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    <option value="">—</option>
                    @foreach($createBuildings as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <x-slot:footer>
                <button type="button" @click="$dispatch('close-modal', 'create-waste')"
                    class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
            </x-slot:footer>
        </form>
    </x-mu-modal>
    @endunless
</x-app-layout>
