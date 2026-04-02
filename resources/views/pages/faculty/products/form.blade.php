@php $edit = $mode === 'edit'; @endphp
<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">{{ $edit ? 'แก้ไขสินค้า' : 'เพิ่มสินค้า' }}</h1></x-slot>
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900" x-data="{ transport: @js(old('transport_method', $record->transport_method ?? 'land')) }">
        <form method="POST" action="{{ $edit ? route('faculty.products.update', $record) : route('faculty.products.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf @if($edit) @method('PUT') @endif
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ชื่อสินค้า/ผลิตภัณฑ์</label>
                <input name="name" required value="{{ old('name', $record->name) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">จำนวน</label>
                <input name="quantity" type="number" step="0.0001" min="0" value="{{ old('quantity', $record->quantity) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">หน่วย</label>
                <input name="unit" value="{{ old('unit', $record->unit) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ราคา (THB)</label>
                <input name="price" type="number" step="0.01" min="0" value="{{ old('price', $record->price) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ขนส่ง</label>
                <select name="transport_method" x-model="transport" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(['land'=>'ทางบก','water'=>'ทางน้ำ','air'=>'ทางอากาศ','none'=>'ไม่มี'] as $k=>$v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="transport !== 'none'" x-cloak>
                <label class="text-sm font-medium">ระยะทาง (km)</label>
                <input name="transport_distance_km" type="number" step="0.01" min="0" value="{{ old('transport_distance_km', $record->transport_distance_km) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            @foreach(['ghg_production'=>'GHG การผลิต (tCO₂e)','ghg_use'=>'GHG การใช้งาน','ghg_disposal'=>'GHG การกำจัด'] as $f=>$lbl)
                <div>
                    <label class="text-sm font-medium">{{ $lbl }}</label>
                    <input name="{{ $f }}" type="number" step="0.000001" min="0" value="{{ old($f, $record->$f) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
                </div>
            @endforeach
            <div class="md:col-span-2 flex justify-end gap-2">
                <a href="{{ route('faculty.products.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">ยกเลิก</a>
                <button type="submit" class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">บันทึก</button>
            </div>
        </form>
    </div>
</x-app-layout>
