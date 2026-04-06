<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">การเดินทาง (Travel)</h1>
            @unless($readOnly)
                <div class="flex gap-2">
                    <button type="button" x-data @click="$dispatch('open-modal', 'create-travel-business')"
                        class="rounded-lg bg-green-600 px-3 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่ม (ธุรกิจ)</button>
                    <button type="button" x-data @click="$dispatch('open-modal', 'create-travel-commute')"
                        class="rounded-lg border border-green-600 px-3 py-2 text-sm font-semibold text-green-700 hover:bg-green-50 dark:text-green-400">เพิ่ม (มาทำงาน)</button>
                </div>
            @endunless
        </div>
    </x-slot>
    <div class="mb-4 flex gap-2 border-b border-gray-200 dark:border-gray-800">
        <a href="{{ route('faculty.travel.index', ['tab' => \App\Enums\TravelType::BusinessTrip->value]) }}" class="border-b-2 px-3 py-2 text-sm font-medium {{ $tab === \App\Enums\TravelType::BusinessTrip->value ? 'border-green-600 text-green-700' : 'border-transparent text-gray-600' }}">เดินทางเชิงธุรกิจ</a>
        <a href="{{ route('faculty.travel.index', ['tab' => \App\Enums\TravelType::Commute->value]) }}" class="border-b-2 px-3 py-2 text-sm font-medium {{ $tab === \App\Enums\TravelType::Commute->value ? 'border-green-600 text-green-700' : 'border-transparent text-gray-600' }}">เดินทางมาทำงาน</a>
    </div>
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800"><tr>
                    <th class="px-4 py-3">ต้นทาง</th><th class="px-4 py-3">ปลายทาง</th><th class="px-4 py-3">km</th><th class="px-4 py-3">ยานพาหนะ</th><th class="px-4 py-3">ผู้เดินทาง</th><th class="px-4 py-3"></th>
                </tr></thead>
                <tbody>
                    @forelse($records as $r)
                        <tr class="border-t odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3">{{ $r->origin }}</td>
                            <td class="px-4 py-3">{{ $r->destination }}</td>
                            <td class="px-4 py-3">{{ $r->distance_km }}</td>
                            <td class="px-4 py-3">{{ $r->vehicle_type }}</td>
                            <td class="px-4 py-3">{{ $r->traveler_count }}</td>
                            <td class="px-4 py-3 text-right">
                                @unless($readOnly)
                                    <a href="{{ route('faculty.travel.edit', $r) }}" class="text-green-700 hover:underline">แก้ไข</a>
                                    <form class="inline" method="POST" action="{{ route('faculty.travel.destroy', $r) }}" onsubmit="return confirm('ลบ?');">@csrf @method('DELETE')<button type="submit" class="ml-2 text-red-600 hover:underline">ลบ</button></form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">ยังไม่มีข้อมูล</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t px-4 py-3 dark:border-gray-800">{{ $records->links() }}</div>
    </div>

    @unless($readOnly)
    @php
        $travelFields = [
            'vehicle_type' => ['car'=>'รถยนต์ส่วนตัว','bus'=>'รถโดยสาร','train'=>'รถไฟ','plane'=>'เครื่องบิน','boat'=>'เรือ','other'=>'อื่นๆ'],
            'fuel_type' => ['gasoline'=>'น้ำมันเบนซิน','diesel'=>'น้ำมันดีเซล','electric'=>'ไฟฟ้า','ngv_lpg'=>'NGV/LPG','other'=>'อื่นๆ'],
        ];
    @endphp

    {{-- Modal: เดินทางเชิงธุรกิจ --}}
    <x-mu-modal name="create-travel-business" title="เพิ่มการเดินทางเชิงธุรกิจ" maxWidth="lg">
        <form method="POST" action="{{ route('faculty.travel.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf
            <input type="hidden" name="travel_type" value="{{ \App\Enums\TravelType::BusinessTrip->value }}" />
            <div>
                <label class="text-sm font-medium">ต้นทาง</label>
                <input name="origin" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ปลายทาง</label>
                <input name="destination" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ระยะทาง (km)</label>
                <input name="distance_km" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">จำนวนผู้เดินทาง</label>
                <input name="traveler_count" type="number" min="1" value="1" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ยานพาหนะ</label>
                <select name="vehicle_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($travelFields['vehicle_type'] as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">เชื้อเพลิง</label>
                <select name="fuel_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($travelFields['fuel_type'] as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <x-slot:footer>
                <button type="button" @click="$dispatch('close-modal', 'create-travel-business')"
                    class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
            </x-slot:footer>
        </form>
    </x-mu-modal>

    {{-- Modal: เดินทางมาทำงาน --}}
    <x-mu-modal name="create-travel-commute" title="เพิ่มการเดินทางมาทำงาน" maxWidth="lg">
        <form method="POST" action="{{ route('faculty.travel.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf
            <input type="hidden" name="travel_type" value="{{ \App\Enums\TravelType::Commute->value }}" />
            <div>
                <label class="text-sm font-medium">ต้นทาง</label>
                <input name="origin" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ปลายทาง</label>
                <input name="destination" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ระยะทาง (km)</label>
                <input name="distance_km" type="number" step="0.01" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">จำนวนผู้เดินทาง</label>
                <input name="traveler_count" type="number" min="1" value="1" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ยานพาหนะ</label>
                <select name="vehicle_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($travelFields['vehicle_type'] as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">เชื้อเพลิง</label>
                <select name="fuel_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($travelFields['fuel_type'] as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <x-slot:footer>
                <button type="button" @click="$dispatch('close-modal', 'create-travel-commute')"
                    class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
            </x-slot:footer>
        </form>
    </x-mu-modal>
    @endunless
</x-app-layout>
