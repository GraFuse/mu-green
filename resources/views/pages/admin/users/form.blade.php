@php $edit = $mode === 'edit'; @endphp
<x-app-layout>
    <x-slot name="header"><h1 class="text-xl font-semibold">{{ $edit ? 'แก้ไขผู้ใช้' : 'เพิ่มผู้ใช้' }}</h1></x-slot>
    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ $edit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="grid max-w-xl gap-4">
            @csrf @if($edit) @method('PUT') @endif
            <div>
                <label class="text-sm font-medium">ชื่อ</label>
                <input name="name" required value="{{ old('name', $user->name) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">อีเมล</label>
                <input name="email" type="email" required value="{{ old('email', $user->email) }}" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" />
            </div>
            <div>
                <label class="text-sm font-medium">รหัสผ่าน {{ $edit ? '(เว้นว่างถ้าไม่เปลี่ยน)' : '' }}</label>
                <input name="password" type="password" @if(!$edit) required @endif class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800" autocomplete="new-password" />
            </div>
            <div>
                <label class="text-sm font-medium">บทบาท</label>
                <select name="role" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    @foreach($roles as $r)
                        <option value="{{ $r->value }}" @selected(old('role', $user->role?->value)===$r->value)>{{ $r->labelTh() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">คณะ</label>
                <select name="faculty_id" class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                    <option value="">—</option>
                    @foreach($faculties as $f)
                        <option value="{{ $f->id }}" @selected(old('faculty_id', $user->faculty_id)==$f->id)>{{ $f->name_th }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0" />
                <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="rounded border-gray-300 text-green-600 focus:ring-green-600" />
                <label for="is_active" class="text-sm">ใช้งาน (Active)</label>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">ยกเลิก</a>
                <button type="submit" class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">บันทึก</button>
            </div>
        </form>
    </div>
</x-app-layout>
