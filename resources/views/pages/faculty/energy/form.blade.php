@php $edit = $mode === 'edit'; @endphp
<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">{{ $edit ? 'แก้ไขพลังงาน' : 'เพิ่มพลังงาน' }}</h1></x-slot>
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ $edit ? route('faculty.energy.update', $record) : route('faculty.energy.store') }}" class="grid gap-4 md:grid-cols-2">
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
                <label class="text-sm font-medium">ประเภทพลังงาน</label>
                <select name="energy_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(\App\Enums\EnergyType::cases() as $e)
                        <option value="{{ $e->value }}" @selected(old('energy_type', $record->energy_type?->value)===$e->value)>{{ $e->labelTh() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">แหล่งพลังงาน</label>
                <input name="source" value="{{ old('source', $record->source) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ปริมาณ (kWh)</label>
                <input name="quantity_kwh" type="number" step="0.0001" min="0" value="{{ old('quantity_kwh', $record->quantity_kwh) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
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
                <label class="text-sm font-medium">อาคารภายใต้มิเตอร์ (เลือกได้หลายรายการ)</label>
                <select name="building_ids[]" multiple class="mt-1 h-40 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}" @selected(collect(old('building_ids', $edit ? $record->buildings->pluck('id')->all() : []))->contains($b->id))>{{ $b->name }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500">กด Ctrl/Cmd เพื่อเลือกหลายรายการ</p>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <a href="{{ route('faculty.energy.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">ยกเลิก</a>
                <button type="submit" class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">บันทึก</button>
            </div>
        </form>
    </div>
</x-app-layout>
