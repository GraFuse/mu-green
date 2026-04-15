<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">จัดการผู้ใช้งาน (Admin)</h1>
            <a href="{{ route('admin.users.create') }}"
                class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่มผู้ใช้</a>
        </div>
    </x-slot>
    <x-mu-table>
        <x-slot:pagination>{{ $users->links() }}</x-slot:pagination>
        <thead class="border-b border-gray-100 bg-gray-50">
            <tr>
                <x-mu-th>ชื่อ</x-mu-th>
                <x-mu-th>อีเมล</x-mu-th>
                <x-mu-th>บทบาท</x-mu-th>
                <x-mu-th>คณะ</x-mu-th>
                <x-mu-th>สถานะ</x-mu-th>
                <x-mu-th></x-mu-th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <x-mu-tr>
                    <x-mu-td class="font-medium">{{ $user->name }}</x-mu-td>
                    <x-mu-td muted>{{ $user->email }}</x-mu-td>
                    <x-mu-td>
                        <div class="flex flex-wrap gap-1">
                            @forelse($user->roles as $role)
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">
                                    {{ $role->labelTh() }}
                                </span>
                            @empty
                                <span class="text-gray-400">—</span>
                            @endforelse
                        </div>
                    </x-mu-td>
                    <x-mu-td muted>{{ $user->department?->name_th ?? '—' }}</x-mu-td>
                    <x-mu-td>
                        @if($user->is_active)
                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">Active</span>
                        @else
                            <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">Inactive</span>
                        @endif
                    </x-mu-td>
                    <x-mu-td align="right" :wrap="false">
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="rounded-lg px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-50 transition-colors">แก้ไข</a>
                    </x-mu-td>
                </x-mu-tr>
            @endforeach
        </tbody>
    </x-mu-table>
</x-app-layout>
