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
