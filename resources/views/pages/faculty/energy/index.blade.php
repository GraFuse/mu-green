<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">พลังงานไฟฟ้า (Energy)</h1>
            @unless($readOnly)
                <a href="{{ route('faculty.energy.create') }}" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มรายการ</a>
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
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800"><tr>
                    <th class="px-4 py-3">เดือน</th><th class="px-4 py-3">ประเภท</th><th class="px-4 py-3">แหล่ง</th><th class="px-4 py-3">kWh</th><th class="px-4 py-3">อาคาร</th><th class="px-4 py-3"></th>
                </tr></thead>
                <tbody>
                    @forelse($records as $r)
                        <tr class="border-t odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3">{{ $r->month }}</td>
                            <td class="px-4 py-3">{{ $r->energy_type->labelTh() }}</td>
                            <td class="px-4 py-3">{{ $r->source }}</td>
                            <td class="px-4 py-3">{{ $r->quantity_kwh }}</td>
                            <td class="px-4 py-3">{{ $r->buildings->pluck('name')->join(', ') }}</td>
                            <td class="px-4 py-3 text-right">
                                @unless($readOnly)
                                    <a href="{{ route('faculty.energy.edit', $r) }}" class="text-green-700 hover:underline">แก้ไข</a>
                                    <form class="inline" method="POST" action="{{ route('faculty.energy.destroy', $r) }}" onsubmit="return confirm('ลบ?');">@csrf @method('DELETE')<button type="submit" class="ml-2 text-red-600 hover:underline">ลบ</button></form>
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
    <p class="mt-4 text-sm text-gray-500">คำนวณ GHG — Phase 2</p>
</x-app-layout>
