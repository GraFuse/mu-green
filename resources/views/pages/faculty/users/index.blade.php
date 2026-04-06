<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">จัดการผู้ใช้งาน (คณะ)</h1>
            <button type="button" x-data @click="$dispatch('open-modal', 'create-faculty-user')"
                class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มเจ้าหน้าที่คณะ</button>
        </div>
    </x-slot>
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800"><tr>
                    <th class="px-4 py-3">ชื่อ</th><th class="px-4 py-3">อีเมล</th><th class="px-4 py-3">บทบาท</th><th class="px-4 py-3">สถานะ</th><th class="px-4 py-3"></th>
                </tr></thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-t odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->roles->map->labelTh()->join(', ') }}</td>
                            <td class="px-4 py-3">{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3 text-right">
                                @if($user->hasRole(\App\Enums\Role::FacultyStaff))
                                    <a href="{{ route('faculty.team.users.edit', $user) }}" class="text-green-700 hover:underline">แก้ไข</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t px-4 py-3 dark:border-gray-800">{{ $users->links() }}</div>
    </div>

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
