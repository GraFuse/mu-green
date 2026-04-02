@php
    $isEdit = $mode === 'edit';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $isEdit ? 'แก้ไขอาคาร' : 'เพิ่มอาคาร' }}</h1>
    </x-slot>

    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900"
         x-data="{
            count: {{ count(old('smart_options', $selectedKeys ?? [])) }},
            recalc() {
                this.count = [...this.$refs.form.querySelectorAll('input[type=checkbox][name*=smart_options]:checked')].length;
            }
         }"
         x-init="recalc()"
    >
        <form
            x-ref="form"
            method="POST"
            action="{{ $isEdit ? route('faculty.buildings.update', $building) : route('faculty.buildings.store') }}"
            class="space-y-6"
        >
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">ชื่ออาคาร <span class="text-red-500">*</span></label>
                    <input name="name" required value="{{ old('name', $building->name) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="text-sm font-medium">จำนวนชั้น <span class="text-red-500">*</span></label>
                    <input name="floors" type="number" min="1" required value="{{ old('floors', $building->floors ?? 1) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="text-sm font-medium">พื้นที่ชั้นล่าง (m²)</label>
                    <input name="ground_floor_area_sqm" type="number" step="0.01" min="0" value="{{ old('ground_floor_area_sqm', $building->ground_floor_area_sqm) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="text-sm font-medium">พื้นที่ใช้สอยทุกชั้น (m²)</label>
                    <input name="total_usable_area_sqm" type="number" step="0.01" min="0" value="{{ old('total_usable_area_sqm', $building->total_usable_area_sqm) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="text-sm font-medium">พื้นที่ปรับอากาศ (m²)</label>
                    <input name="ac_area_sqm" type="number" step="0.01" min="0" value="{{ old('ac_area_sqm', $building->ac_area_sqm) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">ฟังก์ชันการใช้งาน</label>
                    <textarea name="usage_notes" rows="3" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800">{{ old('usage_notes', $building->usage_notes) }}</textarea>
                </div>
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-green-700 dark:text-green-400">Smart Building checklist</h2>
                    <span class="text-sm text-gray-600 dark:text-gray-300">
                        เลือกแล้ว: <span x-text="count">0</span> รายการ — หาก ≥ 5 จะแสดงป้าย Smart Building
                    </span>
                </div>
                <div class="grid gap-2 md:grid-cols-2">
                    @foreach($options as $opt)
                        <label class="flex items-center gap-2 rounded-lg border border-gray-100 px-3 py-2 dark:border-gray-800">
                            <input type="checkbox" name="smart_options[]" value="{{ $opt->option_key }}" @checked(in_array($opt->option_key, old('smart_options', $selectedKeys ?? []), true)) @change="recalc()" class="rounded border-gray-300 text-green-600 focus:ring-green-600" />
                            <span>{{ $opt->label_th }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('faculty.buildings.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">ยกเลิก</a>
                <button type="submit" class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">บันทึก</button>
            </div>
        </form>
    </div>
</x-app-layout>
