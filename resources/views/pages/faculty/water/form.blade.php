@php $edit = $mode === 'edit'; @endphp
<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">{{ $edit ? 'แก้ไขน้ำใช้' : 'เพิ่มน้ำใช้' }}</h1></x-slot>
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ $edit ? route('faculty.water.update', $record) : route('faculty.water.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf @if($edit) @method('PUT') @endif
            <div>
                <label class="text-sm font-medium">เดือน</label>
                <select name="month" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @for($m=1;$m<=12;$m++)
                        <option value="{{ $m }}" @selected((int)old('month', $record->month) === $m)>{{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">แหล่งน้ำ</label>
                <select name="water_source" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(['mwa'=>'การประปานครหลวง','pwa'=>'การประปาส่วนภูมิภาค','groundwater'=>'น้ำบาดาล','rainwater'=>'น้ำฝน','other'=>'อื่นๆ'] as $k=>$v)
                        <option value="{{ $k }}" @selected(old('water_source', $record->water_source ?? 'mwa')===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">ปริมาณ (m³)</label>
                <input name="quantity_m3" type="number" step="0.0001" min="0" value="{{ old('quantity_m3', $record->quantity_m3) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ประเภทผู้ใช้</label>
                <select name="usage_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(\App\Enums\UsageType::cases() as $ut)
                        <option value="{{ $ut->value }}" @selected(old('usage_type', $record->usage_type?->value ?? 'self')===$ut->value)>{{ $ut->labelTh() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">อาคารภายใต้มิเตอร์</label>
                <select name="building_ids[]" multiple class="mt-1 h-40 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}" @selected(collect(old('building_ids', $edit ? $record->buildings->pluck('id')->all() : []))->contains($b->id))>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <a href="{{ route('faculty.water.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">ยกเลิก</a>
                <button type="submit" class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">บันทึก</button>
            </div>
        </form>
    </div>
</x-app-layout>
