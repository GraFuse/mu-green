<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">ตั้งค่าระบบ</h1></x-slot>

    <div class="mb-4 flex flex-wrap gap-2 border-b border-gray-200 dark:border-gray-800">
        @foreach(['smart'=>'Smart Building','waste'=>'หมวดของเสีย','procurement'=>'หมวดจัดซื้อ','fiscal'=>'ปีงบประมาณ','ghg'=>'GHG Factors','hierarchy'=>'โครงสร้าง'] as $k=>$lbl)
            <a href="{{ route('admin.settings.index', array_merge(request()->except('tab'), ['tab'=>$k, 'year'=>$year])) }}"
               class="border-b-2 px-3 py-2 text-sm font-medium {{ $tab===$k ? 'border-green-600 text-green-700' : 'border-transparent text-gray-600 hover:text-gray-900' }}">{{ $lbl }}</a>
        @endforeach
    </div>

    {{-- ══ Smart Building ══════════════════════════════════════════════════════ --}}
    @if($tab === 'smart')
        <div x-data="{
            editId: null, editKey: '', editLabel: '', editActive: true,
            deleteId: null, deleteName: '',
            openEdit(r) { this.editId = r.id; this.editKey = r.key; this.editLabel = r.label; this.editActive = r.active; $dispatch('open-modal','smart-edit'); },
            openDelete(id, name) { this.deleteId = id; this.deleteName = name; $dispatch('open-modal','smart-delete'); },
            get editAction()   { return '{{ url('admin/settings/smart-options') }}/' + this.editId; },
            get deleteAction() { return '{{ url('admin/settings/smart-options') }}/' + this.deleteId; }
        }">
            <div class="mb-4 flex justify-end">
                <button type="button" @click="$dispatch('open-modal','smart-create')"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">+ เพิ่มตัวเลือก</button>
            </div>
            <x-mu-table>
                <x-slot:pagination>{{ $smartOptions->links() }}</x-slot:pagination>
                <thead class="border-b border-gray-100 bg-gray-50">
                    <tr>
                        <x-mu-th>Key</x-mu-th>
                        <x-mu-th>Label</x-mu-th>
                        <x-mu-th>สถานะ</x-mu-th>
                        <x-mu-th></x-mu-th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($smartOptions as $row)
                        <x-mu-tr>
                            <x-mu-td mono muted>{{ $row->option_key }}</x-mu-td>
                            <x-mu-td>{{ $row->label_th }}</x-mu-td>
                            <x-mu-td>
                                @if($row->is_active)
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">ใช้งาน</span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">ปิด</span>
                                @endif
                            </x-mu-td>
                            <x-mu-td align="right" :wrap="false">
                                @include('pages.admin.settings._icon-edit', ['onClick' => "openEdit({id:{$row->id},key:".json_encode($row->option_key).",label:".json_encode($row->label_th).",active:".($row->is_active?'true':'false')."})" ])
                                @include('pages.admin.settings._icon-delete', ['onClick' => "openDelete({$row->id},".json_encode($row->label_th).")"])
                            </x-mu-td>
                        </x-mu-tr>
                    @endforeach
                </tbody>
            </x-mu-table>

            <x-mu-modal name="smart-create" title="เพิ่มตัวเลือก Smart Building">
                <form method="POST" action="{{ route('admin.settings.smart-options.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="fiscal_year" value="{{ $year }}" />
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Option Key <span class="text-red-500">*</span></label>
                        <input name="option_key" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" placeholder="เช่น has_solar_panel" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">ป้ายกำกับ (ไทย) <span class="text-red-500">*</span></label>
                        <input name="label_th" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300" /> ใช้งาน
                    </label>
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal','smart-create')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">บันทึก</button>
                    </x-slot>
                </form>
            </x-mu-modal>

            <x-mu-modal name="smart-edit" title="แก้ไขตัวเลือก Smart Building">
                <form method="POST" :action="editAction" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">Option Key</label>
                        <p class="rounded-lg bg-gray-50 px-3 py-2 font-mono text-sm text-gray-500 dark:bg-gray-800" x-text="editKey"></p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">ป้ายกำกับ (ไทย) <span class="text-red-500">*</span></label>
                        <input name="label_th" x-model="editLabel" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_active" value="1" x-model="editActive" class="rounded border-gray-300" /> ใช้งาน
                    </label>
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal','smart-edit')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">บันทึก</button>
                    </x-slot>
                </form>
            </x-mu-modal>

            <x-mu-modal name="smart-delete" title="ยืนยันการลบ" maxWidth="md" type="danger">
                <p class="text-sm text-gray-600">ต้องการลบ <span class="font-semibold text-gray-900" x-text="deleteName"></span> ใช่หรือไม่?</p>
                <form :action="deleteAction" method="POST">
                    @csrf @method('DELETE')
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal','smart-delete')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">ลบ</button>
                    </x-slot>
                </form>
            </x-mu-modal>
        </div>
    @endif

    {{-- ══ หมวดของเสีย ══════════════════════════════════════════════════════════ --}}
    @if($tab === 'waste')
        <div x-data="{
            editId: null, editName: '', editActive: true,
            deleteId: null, deleteName: '',
            openEdit(r) { this.editId = r.id; this.editName = r.name; this.editActive = r.active; $dispatch('open-modal','waste-edit'); },
            openDelete(id, name) { this.deleteId = id; this.deleteName = name; $dispatch('open-modal','waste-delete'); },
            get editAction()   { return '{{ url('admin/settings/waste-categories') }}/' + this.editId; },
            get deleteAction() { return '{{ url('admin/settings/waste-categories') }}/' + this.deleteId; }
        }">
            <div class="mb-4 flex justify-end">
                <button type="button" @click="$dispatch('open-modal','waste-create')"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">+ เพิ่มหมวด</button>
            </div>
            <x-mu-table>
                <x-slot:pagination>{{ $wasteCategories->links() }}</x-slot:pagination>
                <thead class="border-b border-gray-100 bg-gray-50">
                    <tr>
                        <x-mu-th>ชื่อหมวด</x-mu-th>
                        <x-mu-th>สถานะ</x-mu-th>
                        <x-mu-th></x-mu-th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wasteCategories as $row)
                        <x-mu-tr>
                            <x-mu-td>{{ $row->name_th }}</x-mu-td>
                            <x-mu-td>
                                @if($row->is_active)
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">ใช้งาน</span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">ปิด</span>
                                @endif
                            </x-mu-td>
                            <x-mu-td align="right" :wrap="false">
                                @include('pages.admin.settings._icon-edit', ['onClick' => "openEdit({id:{$row->id},name:".json_encode($row->name_th).",active:".($row->is_active?'true':'false')."])"])
                                @include('pages.admin.settings._icon-delete', ['onClick' => "openDelete({$row->id},".json_encode($row->name_th).")"])
                            </x-mu-td>
                        </x-mu-tr>
                    @endforeach
                </tbody>
            </x-mu-table>

            <x-mu-modal name="waste-create" title="เพิ่มหมวดของเสีย">
                <form method="POST" action="{{ route('admin.settings.waste.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="fiscal_year" value="{{ $year }}" />
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">ชื่อหมวด <span class="text-red-500">*</span></label>
                        <input name="name_th" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300" /> ใช้งาน
                    </label>
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal','waste-create')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">บันทึก</button>
                    </x-slot>
                </form>
            </x-mu-modal>

            <x-mu-modal name="waste-edit" title="แก้ไขหมวดของเสีย">
                <form method="POST" :action="editAction" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">ชื่อหมวด <span class="text-red-500">*</span></label>
                        <input name="name_th" x-model="editName" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_active" value="1" x-model="editActive" class="rounded border-gray-300" /> ใช้งาน
                    </label>
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal','waste-edit')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">บันทึก</button>
                    </x-slot>
                </form>
            </x-mu-modal>

            <x-mu-modal name="waste-delete" title="ยืนยันการลบ" maxWidth="md" type="danger">
                <p class="text-sm text-gray-600">ต้องการลบ <span class="font-semibold text-gray-900" x-text="deleteName"></span> ใช่หรือไม่?</p>
                <form :action="deleteAction" method="POST">
                    @csrf @method('DELETE')
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal','waste-delete')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">ลบ</button>
                    </x-slot>
                </form>
            </x-mu-modal>
        </div>
    @endif

    {{-- ══ หมวดจัดซื้อ ══════════════════════════════════════════════════════════ --}}
    @if($tab === 'procurement')
        <div x-data="{
            editId: null, editName: '', editActive: true,
            deleteId: null, deleteName: '',
            openEdit(r) { this.editId = r.id; this.editName = r.name; this.editActive = r.active; $dispatch('open-modal','proc-edit'); },
            openDelete(id, name) { this.deleteId = id; this.deleteName = name; $dispatch('open-modal','proc-delete'); },
            get editAction()   { return '{{ url('admin/settings/procurement-categories') }}/' + this.editId; },
            get deleteAction() { return '{{ url('admin/settings/procurement-categories') }}/' + this.deleteId; }
        }">
            <div class="mb-4 flex justify-end">
                <button type="button" @click="$dispatch('open-modal','proc-create')"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">+ เพิ่มหมวด</button>
            </div>
            <x-mu-table>
                <x-slot:pagination>{{ $procurementCategories->links() }}</x-slot:pagination>
                <thead class="border-b border-gray-100 bg-gray-50">
                    <tr>
                        <x-mu-th>ชื่อหมวดจัดซื้อ</x-mu-th>
                        <x-mu-th>สถานะ</x-mu-th>
                        <x-mu-th></x-mu-th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($procurementCategories as $row)
                        <x-mu-tr>
                            <x-mu-td>{{ $row->name_th }}</x-mu-td>
                            <x-mu-td>
                                @if($row->is_active)
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">ใช้งาน</span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">ปิด</span>
                                @endif
                            </x-mu-td>
                            <x-mu-td align="right" :wrap="false">
                                @include('pages.admin.settings._icon-edit', ['onClick' => "openEdit({id:{$row->id},name:".json_encode($row->name_th).",active:".($row->is_active?'true':'false')."])"])
                                @include('pages.admin.settings._icon-delete', ['onClick' => "openDelete({$row->id},".json_encode($row->name_th).")"])
                            </x-mu-td>
                        </x-mu-tr>
                    @endforeach
                </tbody>
            </x-mu-table>

            <x-mu-modal name="proc-create" title="เพิ่มหมวดจัดซื้อ">
                <form method="POST" action="{{ route('admin.settings.procurement.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="fiscal_year" value="{{ $year }}" />
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">ชื่อหมวดจัดซื้อ <span class="text-red-500">*</span></label>
                        <input name="name_th" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300" /> ใช้งาน
                    </label>
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal','proc-create')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">บันทึก</button>
                    </x-slot>
                </form>
            </x-mu-modal>

            <x-mu-modal name="proc-edit" title="แก้ไขหมวดจัดซื้อ">
                <form method="POST" :action="editAction" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">ชื่อหมวดจัดซื้อ <span class="text-red-500">*</span></label>
                        <input name="name_th" x-model="editName" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_active" value="1" x-model="editActive" class="rounded border-gray-300" /> ใช้งาน
                    </label>
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal','proc-edit')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">บันทึก</button>
                    </x-slot>
                </form>
            </x-mu-modal>

            <x-mu-modal name="proc-delete" title="ยืนยันการลบ" maxWidth="md" type="danger">
                <p class="text-sm text-gray-600">ต้องการลบ <span class="font-semibold text-gray-900" x-text="deleteName"></span> ใช่หรือไม่?</p>
                <form :action="deleteAction" method="POST">
                    @csrf @method('DELETE')
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal','proc-delete')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">ลบ</button>
                    </x-slot>
                </form>
            </x-mu-modal>
        </div>
    @endif

    {{-- ══ ปีงบประมาณ ════════════════════════════════════════════════════════════ --}}
    @if($tab === 'fiscal')
        <x-mu-table :scrollable="false">
            <thead class="border-b border-gray-100 bg-gray-50">
                <tr>
                    <x-mu-th>ปีงบประมาณ</x-mu-th>
                    <x-mu-th>สถานะ</x-mu-th>
                    <x-mu-th></x-mu-th>
                </tr>
            </thead>
            <tbody>
                @foreach($fiscalYears as $fy)
                    <x-mu-tr>
                        <x-mu-td class="font-medium">{{ $fy->year }}</x-mu-td>
                        <x-mu-td>
                            @if($fy->is_active)
                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">เปิดใช้งาน</span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">ปิด</span>
                            @endif
                        </x-mu-td>
                        <x-mu-td align="right" :wrap="false">
                            <form method="POST" action="{{ route('admin.settings.fiscal.toggle', $fy) }}" class="inline">
                                @csrf
                                <button type="submit" title="สลับสถานะ"
                                    class="inline-flex items-center justify-center rounded-lg p-1.5 text-gray-400 hover:bg-amber-50 hover:text-amber-600 transition-colors">
                                    <x-mu-icon name="refresh" size="sm" />
                                </button>
                            </form>
                        </x-mu-td>
                    </x-mu-tr>
                @endforeach
            </tbody>
        </x-mu-table>
    @endif

    {{-- ══ GHG Emission Factors ══════════════════════════════════════════════════ --}}
    @if($tab === 'ghg')
        <div x-data="{
            editId: null, editActivityId: '', editItemName: '', editUnit: '', editEmissionFactor: '', editRefSheet: '',
            deleteId: null, deleteItemName: '',
            openEdit(row) {
                this.editId             = row.id;
                this.editActivityId     = row.activityId;
                this.editItemName       = row.itemName;
                this.editUnit           = row.unit;
                this.editEmissionFactor = row.emissionFactor ?? '';
                this.editRefSheet       = row.refSheet ?? '';
                $dispatch('open-modal', 'ghg-edit');
            },
            openDelete(id, name) { this.deleteId = id; this.deleteItemName = name; $dispatch('open-modal', 'ghg-delete'); },
            get editAction()   { return '{{ url('admin/settings/ghg-factors') }}/' + this.editId; },
            get deleteAction() { return '{{ url('admin/settings/ghg-factors') }}/' + this.deleteId; }
        }">
            <div class="mb-4 flex justify-end">
                <button type="button" @click="$dispatch('open-modal', 'ghg-create')"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">+ เพิ่ม Emission Factor</button>
            </div>
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <x-mu-table>
                <x-slot:pagination>{{ $ghgFactors->links() }}</x-slot:pagination>
                <thead class="border-b border-gray-100 bg-gray-50">
                    <tr>
                        <x-mu-th>Scope</x-mu-th>
                        <x-mu-th>Activity</x-mu-th>
                        <x-mu-th>ชื่อรายการ</x-mu-th>
                        <x-mu-th>หน่วย</x-mu-th>
                        <x-mu-th align="right">Emission Factor</x-mu-th>
                        <x-mu-th>Ref.</x-mu-th>
                        <x-mu-th></x-mu-th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ghgFactors as $row)
                        <x-mu-tr>
                            <x-mu-td muted class="text-xs font-medium">{{ $row->activity->scope->scope }}</x-mu-td>
                            <x-mu-td class="text-xs">{{ $row->activity->activity_no }} {{ $row->activity->name_th }}</x-mu-td>
                            <x-mu-td>{{ $row->item_name }}</x-mu-td>
                            <x-mu-td muted>{{ $row->unit }}</x-mu-td>
                            <x-mu-td align="right" mono>{{ $row->emission_factor ?? '—' }}</x-mu-td>
                            <x-mu-td muted class="text-xs">{{ $row->ref_sheet ?? '—' }}</x-mu-td>
                            <x-mu-td align="right" :wrap="false">
                                @include('pages.admin.settings._icon-edit', ['onClick' => "openEdit({id:{$row->id},activityId:{$row->ghg_activity_id},itemName:".json_encode($row->item_name).",unit:".json_encode($row->unit).",emissionFactor:".($row->emission_factor ?? 'null').",refSheet:".json_encode($row->ref_sheet)."})"])
                                @include('pages.admin.settings._icon-delete', ['onClick' => "openDelete({$row->id},".json_encode($row->item_name).")"])
                            </x-mu-td>
                        </x-mu-tr>
                    @endforeach
                </tbody>
            </x-mu-table>
            </div>

            <x-mu-modal name="ghg-create" title="เพิ่ม Emission Factor" maxWidth="xl">
                <form method="POST" action="{{ route('admin.settings.ghg.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">กิจกรรม (Activity) <span class="text-red-500">*</span></label>
                        <select name="ghg_activity_id" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800">
                            <option value="">-- เลือก --</option>
                            @foreach($ghgActivities as $act)
                                <option value="{{ $act->id }}">{{ $act->scope->scope }} › {{ $act->activity_no }} {{ $act->name_th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">ชื่อรายการ <span class="text-red-500">*</span></label>
                            <input name="item_name" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">หน่วย <span class="text-red-500">*</span></label>
                            <input name="unit" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Emission Factor</label>
                            <input name="emission_factor" type="number" step="any" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Ref. Sheet</label>
                            <input name="ref_sheet" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                    </div>
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal', 'ghg-create')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">บันทึก</button>
                    </x-slot>
                </form>
            </x-mu-modal>

            <x-mu-modal name="ghg-edit" title="แก้ไข Emission Factor" maxWidth="xl">
                <form method="POST" :action="editAction" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="mb-1 block text-xs font-medium text-gray-600">กิจกรรม (Activity) <span class="text-red-500">*</span></label>
                        <select name="ghg_activity_id" x-model="editActivityId" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800">
                            <option value="">-- เลือก --</option>
                            @foreach($ghgActivities as $act)
                                <option value="{{ $act->id }}">{{ $act->scope->scope }} › {{ $act->activity_no }} {{ $act->name_th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">ชื่อรายการ <span class="text-red-500">*</span></label>
                            <input name="item_name" x-model="editItemName" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">หน่วย <span class="text-red-500">*</span></label>
                            <input name="unit" x-model="editUnit" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Emission Factor</label>
                            <input name="emission_factor" type="number" step="any" x-model="editEmissionFactor" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-600">Ref. Sheet</label>
                            <input name="ref_sheet" x-model="editRefSheet" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                    </div>
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal', 'ghg-edit')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">บันทึก</button>
                    </x-slot>
                </form>
            </x-mu-modal>

            <x-mu-modal name="ghg-delete" title="ยืนยันการลบ" maxWidth="md" type="danger">
                <p class="text-sm text-gray-600">ต้องการลบรายการ <span class="font-semibold text-gray-900" x-text="deleteItemName"></span> ใช่หรือไม่? การกระทำนี้ไม่สามารถย้อนกลับได้</p>
                <form :action="deleteAction" method="POST">
                    @csrf @method('DELETE')
                    <x-slot name="footer">
                        <button type="button" @click="$dispatch('close-modal', 'ghg-delete')" class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">ยกเลิก</button>
                        <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">ลบ</button>
                    </x-slot>
                </form>
            </x-mu-modal>
        </div>
    @endif

    {{-- ══ โครงสร้างมหาวิทยาลัย ════════════════════════════════════════════════ --}}
    @if($tab === 'hierarchy')
        <div class="rounded-xl border border-gray-100 bg-white p-4 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <p class="mb-4 text-gray-600 dark:text-gray-300">ดูโครงสร้างมหาวิทยาลัย — แก้ไขจะพัฒนาใน Phase ถัดไป</p>
            @foreach($universities as $uni)
                <div class="mb-3 font-semibold">{{ $uni->name_th }}</div>
                <ul class="ml-4 list-disc space-y-2">
                    @foreach($uni->campuses as $campus)
                        <li>{{ $campus->name_th }}
                            <ul class="ml-4 list-disc">
                                @foreach($campus->departments as $dept)
                                    <li>{{ $dept->name_th }}</li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    @endif
</x-app-layout>
