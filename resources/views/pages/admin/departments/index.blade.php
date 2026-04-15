<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">จัดการส่วนงาน</h1>
            <button type="button" x-data @click="$dispatch('open-modal', 'create-department')"
                class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มส่วนงาน</button>
        </div>
    </x-slot>

    {{-- Search bar --}}
    <form method="GET" action="{{ route('admin.departments.index') }}" class="mb-4 flex gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="ค้นหาชื่อส่วนงาน / คณะ..."
            class="w-full max-w-sm rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
        <button type="submit" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200">ค้นหา</button>
        @if(request('q'))
            <a href="{{ route('admin.departments.index') }}" class="rounded-lg px-4 py-2 text-sm text-gray-500 hover:text-gray-700">ล้าง</a>
        @endif
    </form>

    <x-mu-table>
        <x-slot:pagination>{{ $departments->links() }}</x-slot:pagination>
        <thead class="border-b border-gray-100 bg-gray-50">
            <tr>
                <x-mu-th>ชื่อส่วนงาน</x-mu-th>
                <x-mu-th>คณะ</x-mu-th>
                <x-mu-th>วิทยาเขต</x-mu-th>
                <x-mu-th>ประเภทการดำเนินงาน</x-mu-th>
                <x-mu-th></x-mu-th>
            </tr>
        </thead>
        <tbody>
            @forelse($departments as $department)
                <x-mu-tr>
                    <x-mu-td class="font-medium">{{ $department->name_th }}</x-mu-td>
                    <x-mu-td muted>{{ $department->faculty?->name_th ?? '—' }}</x-mu-td>
                    <x-mu-td muted>{{ $department->campus?->name_th ?? '—' }}</x-mu-td>
                    <x-mu-td muted>{{ $department->operationType?->name_th ?? '—' }}</x-mu-td>
                    <x-mu-td align="right" :wrap="false">
                        <button type="button"
                            x-data
                            @click="$dispatch('open-modal', 'edit-department-{{ $department->id }}')"
                            class="rounded-lg px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-50 transition-colors">แก้ไข</button>
                        <form action="{{ route('admin.departments.destroy', $department) }}" method="POST" class="inline"
                            onsubmit="return confirm('ลบส่วนงาน &quot;{{ $department->name_th }}&quot; ?');">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 transition-colors">ลบ</button>
                        </form>
                    </x-mu-td>
                </x-mu-tr>

                {{-- Edit modal per row --}}
                        <x-mu-modal name="edit-department-{{ $department->id }}" title="แก้ไขส่วนงาน" maxWidth="lg">
                            <form id="edit-department-form-{{ $department->id }}"
                                  method="POST"
                                  action="{{ route('admin.departments.update', $department) }}"
                                  class="grid gap-4">
                                @csrf @method('PUT')
                                <div>
                                    <label class="text-sm font-medium">ชื่อส่วนงาน <span class="text-red-500">*</span></label>
                                    <input name="name_th" required value="{{ $department->name_th }}"
                                        class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
                                </div>
                                <div>
                                    <label class="text-sm font-medium">คณะ</label>
                                    <select name="faculty_id"
                                        class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800">
                                        <option value="">—</option>
                                        @foreach($faculties as $faculty)
                                            <option value="{{ $faculty->id }}" @selected($faculty->id === $department->faculty_id)>{{ $faculty->name_th }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm font-medium">วิทยาเขต <span class="text-red-500">*</span></label>
                                    <select name="campus_id" required
                                        class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800">
                                        @foreach($campuses as $campus)
                                            <option value="{{ $campus->id }}" @selected($campus->id === $department->campus_id)>{{ $campus->name_th }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm font-medium">ประเภทการดำเนินงาน</label>
                                    <select name="operation_type_id"
                                        class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800">
                                        <option value="">—</option>
                                        @foreach($operationTypes as $type)
                                            <option value="{{ $type->id }}" @selected($type->id === $department->operation_type_id)>{{ $type->name_th }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </form>
                            <x-slot:footer>
                                <button type="button" @click="$dispatch('close-modal', 'edit-department-{{ $department->id }}')"
                                    class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
                                <button type="submit" form="edit-department-form-{{ $department->id }}"
                                    class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
                            </x-slot:footer>
                        </x-mu-modal>
                    @empty
                        <x-mu-table-empty :columns="5" />
                    @endforelse
        </tbody>
    </x-mu-table>

    {{-- Create modal --}}
    <x-mu-modal name="create-department" title="เพิ่มส่วนงาน" maxWidth="lg">
        <form id="create-department-form" method="POST" action="{{ route('admin.departments.store') }}" class="grid gap-4">
            @csrf
            <div>
                <label class="text-sm font-medium">ชื่อส่วนงาน <span class="text-red-500">*</span></label>
                <input name="name_th" required
                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">คณะ</label>
                <select name="faculty_id"
                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800">
                    <option value="">—</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->name_th }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">วิทยาเขต <span class="text-red-500">*</span></label>
                <select name="campus_id" required
                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800">
                    <option value="">— เลือกวิทยาเขต —</option>
                    @foreach($campuses as $campus)
                        <option value="{{ $campus->id }}">{{ $campus->name_th }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">ประเภทการดำเนินงาน</label>
                <select name="operation_type_id"
                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800">
                    <option value="">—</option>
                    @foreach($operationTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name_th }}</option>
                    @endforeach
                </select>
            </div>
        </form>
        <x-slot:footer>
            <button type="button" @click="$dispatch('close-modal', 'create-department')"
                class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
            <button type="submit" form="create-department-form"
                class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
        </x-slot:footer>
    </x-mu-modal>
</x-app-layout>
