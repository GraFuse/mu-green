@php
    $u = auth()->user();
@endphp
<aside class="hidden w-64 shrink-0 flex-col border-r border-gray-800 bg-gray-800 text-gray-100 md:flex">
    <div class="border-b border-gray-700 px-4 py-5">
        <a href="{{ session()->has('selected_faculty_id') ? route('dashboard') : route('select-context') }}" class="text-lg font-semibold text-white">MU Green</a>
        <p class="mt-1 text-xs text-gray-400">ระบบข้อมูลสิ่งแวดล้อม มหาวิทยาลัยมหิดล</p>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto px-2 py-4 text-sm">
        @auth
            @if(session()->has('selected_faculty_id'))
                <x-mu-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">หน้าหลัก</x-mu-nav-link>
            @else
                <x-mu-nav-link :href="route('select-context')" :active="request()->routeIs('select-context')">เลือกบริบทการทำงาน</x-mu-nav-link>
            @endif
            @if(session()->has('selected_faculty_id'))
                <div class="pt-3 text-xs font-semibold uppercase tracking-wide text-gray-500">ข้อมูลส่วนงาน</div>
                <x-mu-nav-link :href="route('faculty.general-info.edit')" :active="request()->routeIs('faculty.general-info.*')">ข้อมูลทั่วไป</x-mu-nav-link>
                <x-mu-nav-link :href="route('faculty.buildings.index')" :active="request()->routeIs('faculty.buildings.*')">อาคาร</x-mu-nav-link>
                <div class="pt-3 text-xs font-semibold uppercase tracking-wide text-gray-500">การนำเข้าข้อมูล</div>
                <x-mu-nav-link :href="route('faculty.procurement.index')" :active="request()->routeIs('faculty.procurement.*')">วัตถุดิบและบริการ</x-mu-nav-link>
                <x-mu-nav-link :href="route('faculty.energy.index')" :active="request()->routeIs('faculty.energy.*')">พลังงานไฟฟ้า</x-mu-nav-link>
                <x-mu-nav-link :href="route('faculty.water.index')" :active="request()->routeIs('faculty.water.*')">น้ำใช้</x-mu-nav-link>
                <x-mu-nav-link :href="route('faculty.waste.index')" :active="request()->routeIs('faculty.waste.*')">กากของเสีย</x-mu-nav-link>
                <x-mu-nav-link :href="route('faculty.travel.index')" :active="request()->routeIs('faculty.travel.*')">การเดินทาง</x-mu-nav-link>
                <x-mu-nav-link :href="route('faculty.products.index')" :active="request()->routeIs('faculty.products.*')">สินค้าที่จำหน่าย</x-mu-nav-link>
                <x-mu-nav-link :href="route('faculty.investments.index')" :active="request()->routeIs('faculty.investments.*')">การลงทุน</x-mu-nav-link>
            @endif
            @if($u->canManageUsers())
                <div class="pt-3 text-xs font-semibold uppercase tracking-wide text-gray-500">ผู้ใช้งาน</div>
                @if($u->isSuperAdmin())
                    <x-mu-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">จัดการผู้ใช้งาน (ทั้งมหาวิทยาลัย)</x-mu-nav-link>
                @endif
                @if($u->role === \App\Enums\Role::FacultyStaff && session()->has('selected_faculty_id'))
                    <x-mu-nav-link :href="route('faculty.team.users.index')" :active="request()->routeIs('faculty.team.users.*')">จัดการผู้ใช้งาน (คณะ)</x-mu-nav-link>
                @endif
            @endif
            @if($u->canManageSystemSettings())
                <div class="pt-3 text-xs font-semibold uppercase tracking-wide text-gray-500">ระบบ</div>
                <x-mu-nav-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')">ตั้งค่าระบบ</x-mu-nav-link>
            @endif
        @endauth
    </nav>
    <div class="border-t border-gray-700 p-3 text-xs text-gray-500">
        <a href="{{ route('select-context') }}" class="text-emerald-400 hover:text-emerald-300">เปลี่ยนบริบท (คณะ / ปีงบ)</a>
    </div>
</aside>
