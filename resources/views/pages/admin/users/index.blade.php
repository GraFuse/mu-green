<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">จัดการผู้ใช้งาน (Admin)</h1>
            <a href="{{ route('admin.users.create') }}" class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มผู้ใช้</a>
        </div>
    </x-slot>
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800"><tr>
                    <th class="px-4 py-3">ชื่อ</th><th class="px-4 py-3">อีเมล</th><th class="px-4 py-3">บทบาท</th><th class="px-4 py-3">คณะ</th><th class="px-4 py-3">สถานะ</th><th class="px-4 py-3"></th>
                </tr></thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-t odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->role->labelTh() }}</td>
                            <td class="px-4 py-3">{{ $user->faculty?->name_th ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-green-700 hover:underline">แก้ไข</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t px-4 py-3 dark:border-gray-800">{{ $users->links() }}</div>
    </div>
</x-app-layout>
