<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">อาคาร (Buildings)</h1>
            @unless(auth()->user()->isReadOnly())
                <button type="button" x-data @click="$dispatch('open-modal', 'create-building')"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มอาคาร</button>
            @endunless
        </div>
    </x-slot>

    <x-mu-table>
        <x-slot:pagination>{{ $buildings->links() }}</x-slot:pagination>
        <thead class="border-b border-gray-100 bg-gray-50">
            <tr>
                <x-mu-th>ชื่ออาคาร</x-mu-th>
                <x-mu-th align="right">ชั้น</x-mu-th>
                <x-mu-th align="right">พื้นที่ใช้สอย (m²)</x-mu-th>
                <x-mu-th>Smart</x-mu-th>
                <x-mu-th></x-mu-th>
            </tr>
        </thead>
        <tbody>
            @forelse($buildings as $b)
                <x-mu-tr>
                    <x-mu-td class="font-medium">{{ $b->name }}</x-mu-td>
                    <x-mu-td align="right" mono>{{ $b->floors }}</x-mu-td>
                    <x-mu-td align="right" mono>{{ number_format($b->total_usable_area_sqm, 2) }}</x-mu-td>
                    <x-mu-td>
                        @if($b->is_smart_building)
                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Smart Building</span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </x-mu-td>
                    <x-mu-td align="right" :wrap="false">
                        @unless(auth()->user()->isReadOnly())
                            <a href="{{ route('faculty.buildings.edit', $b) }}"
                               class="rounded-lg px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-50 transition-colors">แก้ไข</a>
                            <form action="{{ route('faculty.buildings.destroy', $b) }}" method="POST" class="inline" onsubmit="return confirm('ลบรายการนี้?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors">ลบ</button>
                            </form>
                        @endunless
                    </x-mu-td>
                </x-mu-tr>
            @empty
                <x-mu-table-empty :columns="5" icon="building" message="ยังไม่มีข้อมูลอาคาร" />
            @endforelse
        </tbody>
    </x-mu-table>

    @unless(auth()->user()->isReadOnly())
    <x-mu-modal name="create-building" title="เพิ่มอาคาร" maxWidth="2xl">
        <div x-data="{
            count: 0,
            recalc() {
                this.count = [...document.querySelectorAll('#create-building-form input[type=checkbox][name*=smart_options]:checked')].length;
            }
        }" x-init="recalc()">
            <form id="create-building-form"
                  method="POST"
                  action="{{ route('faculty.buildings.store') }}"
                  class="space-y-5">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">ชื่ออาคาร <span class="text-red-500">*</span></label>
                        <input name="name" required class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <div>
                        <label class="text-sm font-medium">จำนวนชั้น <span class="text-red-500">*</span></label>
                        <input name="floors" type="number" min="1" required value="1" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <div>
                        <label class="text-sm font-medium">พื้นที่ชั้นล่าง (m²)</label>
                        <input name="ground_floor_area_sqm" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <div>
                        <label class="text-sm font-medium">พื้นที่ใช้สอยทุกชั้น (m²)</label>
                        <input name="total_usable_area_sqm" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <div>
                        <label class="text-sm font-medium">พื้นที่ปรับอากาศ (m²)</label>
                        <input name="ac_area_sqm" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">ฟังก์ชันการใช้งาน</label>
                        <textarea name="usage_notes" rows="2" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800"></textarea>
                    </div>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-green-700 dark:text-green-400">Smart Building checklist</h3>
                        <span class="text-xs text-gray-500">เลือกแล้ว: <span x-text="count">0</span> รายการ (≥5 = Smart)</span>
                    </div>
                    <div class="grid gap-2 md:grid-cols-2">
                        @foreach($createOptions as $opt)
                            <label class="flex items-center gap-2 rounded-lg border border-gray-100 px-3 py-2 dark:border-gray-800">
                                <input type="checkbox" name="smart_options[]" value="{{ $opt->option_key }}"
                                    @change="recalc()"
                                    class="rounded border-gray-300 text-green-600 focus:ring-green-600" />
                                <span class="text-sm">{{ $opt->label_th }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal', 'create-building')"
                class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
            <button type="submit" form="create-building-form"
                class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
        </x-slot:footer>
    </x-mu-modal>
    @endunless
</x-app-layout>
