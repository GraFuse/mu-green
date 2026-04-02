<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">ตั้งค่าระบบ</h1></x-slot>

    <div class="mb-4 flex flex-wrap gap-2 border-b border-gray-200 dark:border-gray-800">
        @foreach(['smart'=>'Smart Building','waste'=>'หมวดของเสีย','procurement'=>'หมวดจัดซื้อ','fiscal'=>'ปีงบประมาณ','hierarchy'=>'โครงสร้าง'] as $k=>$lbl)
            <a href="{{ route('admin.settings.index', array_merge(request()->except('tab'), ['tab'=>$k, 'year'=>$year])) }}" class="border-b-2 px-3 py-2 text-sm font-medium {{ $tab===$k ? 'border-green-600 text-green-700' : 'border-transparent text-gray-600' }}">{{ $lbl }}</a>
        @endforeach
    </div>

    @if($tab === 'smart')
        <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <form method="POST" action="{{ route('admin.settings.smart-options.store') }}" class="mb-6 grid gap-3 md:grid-cols-4">
                @csrf
                <input type="hidden" name="fiscal_year" value="{{ $year }}" />
                <input name="option_key" placeholder="option_key" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" required />
                <input name="label_th" placeholder="ป้ายกำกับ (ไทย)" class="md:col-span-2 rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" required />
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked /> ใช้งาน</label>
                <button class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 md:col-span-4">เพิ่ม</button>
            </form>
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800"><tr><th class="px-3 py-2">Key</th><th class="px-3 py-2">Label</th><th class="px-3 py-2">Active</th><th></th></tr></thead>
                <tbody>
                    @foreach($smartOptions as $row)
                        <tr class="border-t dark:border-gray-800">
                            <td class="px-3 py-2 font-mono text-xs">{{ $row->option_key }}</td>
                            <td class="px-3 py-2">
                                <form method="POST" action="{{ route('admin.settings.smart-options.update', $row->id) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf @method('PUT')
                                    <input name="label_th" value="{{ $row->label_th }}" class="flex-1 rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                                    <label class="text-xs"><input type="checkbox" name="is_active" value="1" @checked($row->is_active) /> ใช้งาน</label>
                                    <button class="text-green-700 hover:underline">บันทึก</button>
                                </form>
                            </td>
                            <td class="px-3 py-2">{{ $row->is_active ? 'ใช่' : 'ไม่' }}</td>
                            <td class="px-3 py-2 text-right">
                                <form method="POST" action="{{ route('admin.settings.smart-options.destroy', $row->id) }}" onsubmit="return confirm('ลบ?');">@csrf @method('DELETE')<button class="text-red-600 hover:underline" type="submit">ลบ</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">{{ $smartOptions->links() }}</div>
        </div>
    @endif

    @if($tab === 'waste')
        <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <form method="POST" action="{{ route('admin.settings.waste.store') }}" class="mb-6 flex flex-wrap gap-2">
                @csrf
                <input type="hidden" name="fiscal_year" value="{{ $year }}" />
                <input name="name_th" placeholder="ชื่อหมวด" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" required />
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked /> ใช้งาน</label>
                <button class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่ม</button>
            </form>
            <table class="min-w-full text-sm">
                @foreach($wasteCategories as $row)
                    <tr class="border-t dark:border-gray-800">
                        <td class="px-3 py-2">
                            <form method="POST" action="{{ route('admin.settings.waste.update', $row->id) }}" class="flex flex-wrap items-center gap-2">
                                @csrf @method('PUT')
                                <input name="name_th" value="{{ $row->name_th }}" class="rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                                <label class="text-xs"><input type="checkbox" name="is_active" value="1" @checked($row->is_active) /> ใช้งาน</label>
                                <button class="text-green-700 hover:underline">บันทึก</button>
                            </form>
                        </td>
                        <td class="px-3 py-2 text-right">
                            <form method="POST" action="{{ route('admin.settings.waste.destroy', $row->id) }}" onsubmit="return confirm('ลบ?');">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:underline">ลบ</button></form>
                        </td>
                    </tr>
                @endforeach
            </table>
            <div class="mt-3">{{ $wasteCategories->links() }}</div>
        </div>
    @endif

    @if($tab === 'procurement')
        <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <form method="POST" action="{{ route('admin.settings.procurement.store') }}" class="mb-6 flex flex-wrap gap-2">
                @csrf
                <input type="hidden" name="fiscal_year" value="{{ $year }}" />
                <input name="name_th" placeholder="ชื่อหมวดจัดซื้อ" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" required />
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked /> ใช้งาน</label>
                <button class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่ม</button>
            </form>
            <table class="min-w-full text-sm">
                @foreach($procurementCategories as $row)
                    <tr class="border-t dark:border-gray-800">
                        <td class="px-3 py-2">
                            <form method="POST" action="{{ route('admin.settings.procurement.update', $row->id) }}" class="flex flex-wrap items-center gap-2">
                                @csrf @method('PUT')
                                <input name="name_th" value="{{ $row->name_th }}" class="rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                                <label class="text-xs"><input type="checkbox" name="is_active" value="1" @checked($row->is_active) /> ใช้งาน</label>
                                <button class="text-green-700 hover:underline">บันทึก</button>
                            </form>
                        </td>
                        <td class="px-3 py-2 text-right">
                            <form method="POST" action="{{ route('admin.settings.procurement.destroy', $row->id) }}" onsubmit="return confirm('ลบ?');">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:underline">ลบ</button></form>
                        </td>
                    </tr>
                @endforeach
            </table>
            <div class="mt-3">{{ $procurementCategories->links() }}</div>
        </div>
    @endif

    @if($tab === 'fiscal')
        <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800"><tr><th class="px-3 py-2">ปี</th><th class="px-3 py-2">สถานะ</th><th></th></tr></thead>
                <tbody>
                    @foreach($fiscalYears as $fy)
                        <tr class="border-t dark:border-gray-800">
                            <td class="px-3 py-2 font-medium">{{ $fy->year }}</td>
                            <td class="px-3 py-2">{{ $fy->is_active ? 'เปิดใช้งาน' : 'ปิด' }}</td>
                            <td class="px-3 py-2 text-right">
                                <form method="POST" action="{{ route('admin.settings.fiscal.toggle', $fy) }}">@csrf<button type="submit" class="text-green-700 hover:underline">สลับสถานะ</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($tab === 'hierarchy')
        <div class="rounded-xl border border-gray-100 bg-white p-4 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <p class="mb-4 text-gray-600 dark:text-gray-300">ดูโครงสร้างมหาวิทยาลัย — แก้ไขจะพัฒนาใน Phase ถัดไป</p>
            @foreach($universities as $uni)
                <div class="mb-3 font-semibold">{{ $uni->name_th }}</div>
                <ul class="ml-4 list-disc space-y-2">
                    @foreach($uni->campuses as $campus)
                        <li>{{ $campus->name_th }}
                            <ul class="ml-4 list-disc">
                                @foreach($campus->faculties as $fac)
                                    <li>{{ $fac->name_th }}</li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    @endif
</x-app-layout>
