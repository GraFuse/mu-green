<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">จัดการผู้ใช้งาน (คณะ)</h1>
            <button type="button" x-data @click="$dispatch('open-modal', 'create-faculty-user')"
                class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มเจ้าหน้าที่คณะ</button>
        </div>
    </x-slot>
    <x-mu-table>
        <x-slot:pagination>{{ $users->links() }}</x-slot:pagination>
        <thead class="border-b border-gray-100 bg-gray-50">
            <tr>
                <x-mu-th>ชื่อ</x-mu-th>
                <x-mu-th>อีเมล</x-mu-th>
                <x-mu-th>บทบาท</x-mu-th>
                <x-mu-th>สถานะ</x-mu-th>
                <x-mu-th></x-mu-th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <x-mu-tr>
                    <x-mu-td class="font-medium">{{ $user->name }}</x-mu-td>
                    <x-mu-td muted>{{ $user->email }}</x-mu-td>
                    <x-mu-td muted>{{ $user->roles->map->labelTh()->join(', ') }}</x-mu-td>
                    <x-mu-td>
                        @if($user->is_active)
                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">Active</span>
                        @else
                            <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">Inactive</span>
                        @endif
                    </x-mu-td>
                    <x-mu-td align="right" :wrap="false">
                        @if($user->hasRole(\App\Enums\Role::FacultyStaff))
                            <a href="{{ route('faculty.team.users.edit', $user) }}"
                               class="rounded-lg px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-50 transition-colors">แก้ไข</a>
                        @endif
                    </x-mu-td>
                </x-mu-tr>
            @endforeach
        </tbody>
    </x-mu-table>

    <x-mu-modal name="create-faculty-user" title="เพิ่มเจ้าหน้าที่คณะ" maxWidth="md">
        <form method="POST" action="{{ route('faculty.team.users.store') }}" class="grid gap-4">
            @csrf
            <div>
                <label class="text-sm font-medium">ชื่อ <span class="text-red-500">*</span></label>
                <input name="name" required class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">อีเมล <span class="text-red-500">*</span></label>
                <input name="email" type="email" required class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">รหัสผ่าน <span class="text-red-500">*</span></label>
                <input name="password" type="password" required autocomplete="new-password" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0" />
                <input id="modal-faculty-user-active" type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-green-600 focus:ring-green-600" />
                <label for="modal-faculty-user-active" class="text-sm">ใช้งาน</label>
            </div>
            <p class="text-xs text-gray-500">บทบาทคงที่เป็น Faculty Staff ในคณะเดียวกับผู้สร้าง</p>
            <x-slot:footer>
                <button type="button" @click="$dispatch('close-modal', 'create-faculty-user')"
                    class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">ยกเลิก</button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">บันทึก</button>
            </x-slot:footer>
        </form>
    </x-mu-modal>
</x-app-layout>
