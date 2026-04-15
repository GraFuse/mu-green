<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">พลังงานไฟฟ้า (Energy)</h1>
            @unless($readOnly)
                <button type="button" x-data @click="$dispatch('open-modal', 'create-energy')"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มรายการ</button>
            @endunless
        </div>
    </x-slot>
    <x-mu-import-export-stub />
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <select name="month" class="rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800">
            <option value="">ทุกเดือน</option>
            @for($m=1;$m<=12;$m++)
                <option value="{{ $m }}" @selected(request('month')==$m)>เดือน {{ $m }}</option>
            @endfor
        </select>
        <select name="energy_type" class="rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800">
            <option value="">ทุกประเภท</option>
            @foreach(\App\Enums\EnergyType::cases() as $e)
                <option value="{{ $e->value }}" @selected(request('energy_type')===$e->value)>{{ $e->labelTh() }}</option>
            @endforeach
        </select>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="ค้นหาแหล่ง" class="rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
        <button class="rounded-lg bg-gray-800 px-3 py-2 text-sm text-white" type="submit">กรอง</button>
    </form>
    <x-mu-table>
        <x-slot:pagination>{{ $records->links() }}</x-slot:pagination>
        <thead class="border-b border-gray-100 bg-gray-50">
            <tr>
                <x-mu-th>เดือน</x-mu-th>
                <x-mu-th>ประเภท</x-mu-th>
                <x-mu-th>แหล่ง</x-mu-th>
                <x-mu-th align="right">kWh</x-mu-th>
                <x-mu-th>อาคาร</x-mu-th>
                @unless($readOnly)<x-mu-th></x-mu-th>@endunless
            </tr>
        </thead>
        <tbody>
            @forelse($records as $r)
                <x-mu-tr>
                    <x-mu-td mono>{{ $r->month }}</x-mu-td>
                    <x-mu-td>{{ $r->energy_type->labelTh() }}</x-mu-td>
                    <x-mu-td>{{ $r->source }}</x-mu-td>
                    <x-mu-td align="right" mono>{{ number_format($r->quantity_kwh, 2) }}</x-mu-td>
                    <x-mu-td muted>{{ $r->buildings->pluck('name')->join(', ') ?: '—' }}</x-mu-td>
                    @unless($readOnly)
                    <x-mu-td align="right" :wrap="false">
                        <a href="{{ route('faculty.energy.edit', $r) }}"
                           class="rounded-lg px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-50 transition-colors">แก้ไข</a>
                        <form class="inline" method="POST" action="{{ route('faculty.energy.destroy', $r) }}"
                              onsubmit="return confirm('ลบรายการนี้?');">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors">ลบ</button>
                        </form>
                    </x-mu-td>
                    @endunless
                </x-mu-tr>
            @empty
                <x-mu-table-empty :columns="$readOnly ? 5 : 6" icon="bolt" message="ยังไม่มีข้อมูลพลังงาน" />
            @endforelse
        </tbody>
    </x-mu-table>
    <p class="mt-4 text-sm text-gray-500">คำนวณ GHG — Phase 2</p>

    @unless($readOnly)
    <x-mu-modal name="create-energy" title="เพิ่มพลังงาน" maxWidth="xl">
        <form method="POST" action="{{ route('faculty.energy.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf
            <div>
                <label class="text-sm font-medium">เดือน</label>
                <select name="month" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @for($m=1;$m<=12;$m++)
                        <option value="{{ $m }}">{{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">ประเภทพลังงาน</label>
                <select name="energy_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(\App\Enums\EnergyType::cases() as $e)
                        <option value="{{ $e->value }}">{{ $e->labelTh() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">แหล่งพลังงาน</label>
                <input name="source" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ปริมาณ (kWh)</label>
                <input name="quantity_kwh" type="number" step="0.0001" min="0" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">ประเภทผู้ใช้</label>
                <select name="usage_type" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach(\App\Enums\UsageType::cases() as $ut)
                        <option value="{{ $ut->value }}">{{ $ut->labelTh() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium">อาคารภายใต้มิเตอร์ (เลือกได้หลายรายการ)</label>
                <select name="building_ids[]" multiple class="mt-1 h-32 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($createBuildings as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500">กด Ctrl/Cmd เพื่อเลือกหลายรายการ</p>
            </div>
            <x-slot:footer>
                <button type="button" @click="$dispatch('close-modal', 'create-energy')"
                    class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
            </x-slot:footer>
        </form>
    </x-mu-modal>
    @endunless
</x-app-layout>
