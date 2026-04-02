@php
    $edit = $mode === 'edit';
    $buildings = \App\Models\Building::query()->where('faculty_id', session('selected_faculty_id'))->where('fiscal_year', session('selected_fiscal_year'))->orderBy('name')->get();
@endphp
<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">{{ $edit ? 'แก้ไขกากของเสีย' : 'เพิ่มกากของเสีย' }}</h1></x-slot>
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900" x-data="{ period: @js(old('period_type', $record->period_type?->value ?? 'monthly')) }">
        <form method="POST" action="{{ $edit ? route('faculty.waste.update', $record) : route('faculty.waste.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf @if($edit) @method('PUT') @endif
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ประเภทกากของเสีย</label>
                <select name="waste_category_id" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('waste_category_id', $record->waste_category_id)==$c->id)>{{ $c->name_th }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <span class="text-sm font-medium">ช่วงเวลารายงาน</span>
                <div class="mt-2 flex flex-wrap gap-4">
                    @foreach(\App\Enums\WastePeriodType::cases() as $p)
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="period_type" value="{{ $p->value }}" x-model="period" @checked(old('period_type', $record->period_type?->value ?? 'monthly')===$p->value) />
                            {{ $p->labelTh() }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ค่าช่วงเวลา (เช่น วันที่ / เดือน / ไตรมาส)</label>
                <input name="period_value" value="{{ old('period_value', $record->period_value) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ปริมาณ (kg)</label>
                <input name="quantity_kg" type="number" step="0.0001" min="0" value="{{ old('quantity_kg', $record->quantity_kg) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">วิธีการจัดการ</label>
                <select name="management_method" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(['landfill'=>'ฝังกลบ','incineration'=>'เผา','recycle'=>'รีไซเคิล','compost'=>'Composting','other'=>'อื่นๆ'] as $k=>$v)
                        <option value="{{ $k }}" @selected(old('management_method', $record->management_method ?? 'landfill')===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">อาคารที่เกิดของเสีย</label>
                <select name="building_id" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    <option value="">—</option>
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}" @selected(old('building_id', $record->building_id)==$b->id)>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <a href="{{ route('faculty.waste.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">ยกเลิก</a>
                <button type="submit" class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">บันทึก</button>
            </div>
        </form>
    </div>
</x-app-layout>
