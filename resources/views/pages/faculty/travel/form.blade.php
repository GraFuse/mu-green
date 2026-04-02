@php $edit = $mode === 'edit'; @endphp
<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">{{ $edit ? 'แก้ไขการเดินทาง' : 'เพิ่มการเดินทาง' }}</h1></x-slot>
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ $edit ? route('faculty.travel.update', $record) : route('faculty.travel.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf @if($edit) @method('PUT') @endif
            <input type="hidden" name="travel_type" value="{{ old('travel_type', $record->travel_type?->value) }}" />
            <div class="md:col-span-2 text-sm text-gray-600 dark:text-gray-300">ประเภท: {{ $record->travel_type->labelTh() }}</div>
            <div>
                <label class="text-sm font-medium">ต้นทาง</label>
                <input name="origin" value="{{ old('origin', $record->origin) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ปลายทาง</label>
                <input name="destination" value="{{ old('destination', $record->destination) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ระยะทาง (km)</label>
                <input name="distance_km" type="number" step="0.01" min="0" value="{{ old('distance_km', $record->distance_km) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ยานพาหนะ</label>
                <select name="vehicle_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(['car'=>'รถยนต์ส่วนตัว','bus'=>'รถโดยสาร','train'=>'รถไฟ','plane'=>'เครื่องบิน','boat'=>'เรือ','other'=>'อื่นๆ'] as $k=>$v)
                        <option value="{{ $k }}" @selected(old('vehicle_type', $record->vehicle_type ?? 'car')===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">เชื้อเพลิง</label>
                <select name="fuel_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(['gasoline'=>'น้ำมันเบนซิน','diesel'=>'น้ำมันดีเซล','electric'=>'ไฟฟ้า','ngv_lpg'=>'NGV/LPG','other'=>'อื่นๆ'] as $k=>$v)
                        <option value="{{ $k }}" @selected(old('fuel_type', $record->fuel_type ?? 'gasoline')===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">จำนวนผู้เดินทาง</label>
                <input name="traveler_count" type="number" min="1" value="{{ old('traveler_count', $record->traveler_count ?? 1) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <a href="{{ route('faculty.travel.index', ['tab' => $record->travel_type->value]) }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">ยกเลิก</a>
                <button type="submit" class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">บันทึก</button>
            </div>
        </form>
    </div>
</x-app-layout>
