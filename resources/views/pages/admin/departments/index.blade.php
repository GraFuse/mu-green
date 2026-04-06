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

    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="sticky top-0 bg-gray-50 text-left dark:bg-gray-800">
                    <tr>
                        <th class="px-4 py-3">ชื่อส่วนงาน</th>
                        <th class="px-4 py-3">คณะ</th>
                        <th class="px-4 py-3">วิทยาเขต</th>
                        <th class="px-4 py-3">ประเภทการดำเนินงาน</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $department)
                        <tr class="border-t border-gray-100 odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3 font-medium">{{ $department->name_th }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $department->faculty?->name_th ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $department->campus?->name_th ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $department->operationType?->name_th ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <button type="button"
                                    x-data
                                    @click="$dispatch('open-modal', 'edit-department-{{ $department->id }}')"
                                    class="text-green-700 hover:underline dark:text-green-400">แก้ไข</button>
                                <form action="{{ route('admin.departments.destroy', $department) }}" method="POST" class="inline"
                                    onsubmit="return confirm('ลบส่วนงาน &quot;{{ $department->name_th }}&quot; ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="ml-2 text-red-600 hover:underline">ลบ</button>
                                </form>
                            </td>
                        </tr>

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
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">ยังไม่มีข้อมูล</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-gray-100 px-4 py-3 dark:border-gray-800">{{ $departments->links() }}</div>
    </div>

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
