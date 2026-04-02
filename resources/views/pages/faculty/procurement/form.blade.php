@php $edit = $mode === 'edit'; @endphp
<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">{{ $edit ? 'แก้ไขรายการจัดซื้อ' : 'เพิ่มรายการจัดซื้อ' }}</h1></x-slot>
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ $edit ? route('faculty.procurement.update', $item) : route('faculty.procurement.store') }}" class="grid gap-4 md:grid-cols-2" x-data="{ transport: @js(old('transport_method', $item->transport_method ?? 'land')) }">
            @csrf @if($edit) @method('PUT') @endif
            <div class="md:col-span-2">
                <label class="text-sm font-medium">หมวดหมู่ <span class="text-red-500">*</span></label>
                <select name="category_id" required class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $item->category_id)==$c->id)>{{ $c->name_th }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ชื่อรายการ <span class="text-red-500">*</span></label>
                <input name="name" required value="{{ old('name', $item->name) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">จำนวน</label>
                <input name="quantity" type="number" step="0.0001" min="0" value="{{ old('quantity', $item->quantity) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">หน่วย</label>
                <input name="unit" value="{{ old('unit', $item->unit) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ราคา (THB)</label>
                <input name="price" type="number" step="0.01" min="0" value="{{ old('price', $item->price) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div class="md:col-span-2">
                <span class="text-sm font-medium">จัดซื้อโดย <span class="text-red-500">*</span></span>
                <div class="mt-2 flex gap-4">
                    <label class="inline-flex items-center gap-2"><input type="radio" name="purchased_by" value="self" @checked(old('purchased_by', $item->purchased_by ?? 'self')==='self') /> ส่วนงานจัดซื้อเอง</label>
                    <label class="inline-flex items-center gap-2"><input type="radio" name="purchased_by" value="contractor" @checked(old('purchased_by', $item->purchased_by)==='contractor') /> ผู้จ้างเหมา</label>
                </div>
            </div>
            <div>
                <label class="text-sm font-medium">วิธีการขนส่ง</label>
                <select name="transport_method" x-model="transport" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(['land'=>'ทางบก','water'=>'ทางน้ำ','air'=>'ทางอากาศ','none'=>'ไม่มีการขนส่ง'] as $k=>$v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="transport !== 'none'" x-cloak>
                <label class="text-sm font-medium">ระยะทาง (km)</label>
                <input name="transport_distance_km" type="number" step="0.01" min="0" value="{{ old('transport_distance_km', $item->transport_distance_km) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">ประเภทการใช้งาน</label>
                <select name="usage_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(\App\Enums\UsageType::cases() as $ut)
                        <option value="{{ $ut->value }}" @selected(old('usage_type', $item->usage_type?->value ?? 'self')===$ut->value)>{{ $ut->labelTh() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <a href="{{ route('faculty.procurement.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">ยกเลิก</a>
                <button class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700" type="submit">บันทึก</button>
            </div>
        </form>
    </div>
</x-app-layout>
