@php
    $u = auth()->user();
@endphp
<aside
    :class="sidebarCollapsed ? 'w-16' : 'w-64'"
    class="relative hidden h-screen shrink-0 flex-col bg-green-950 text-green-100 transition-all duration-300 md:flex"
>

    {{-- Logo --}}
    <div class="flex items-center border-b border-green-900/60 px-3 py-4">
        <a href="{{ route('dashboard') }}"
           class="flex min-w-0 flex-1 items-center gap-3 overflow-hidden">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-700 shadow">
                <x-mu-eco-icon class="text-white" />
            </div>
            <div x-show="!sidebarCollapsed" x-transition:enter="transition-opacity duration-200 delay-100" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="min-w-0 overflow-hidden whitespace-nowrap">
                <div class="text-sm font-bold text-white leading-tight">MU Green</div>
                <div class="text-xs text-green-500 leading-tight">ระบบข้อมูลสิ่งแวดล้อม</div>
            </div>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-0.5 overflow-y-auto px-2 py-4">
        @auth
            <x-mu-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" :title="'หน้าหลัก'">
                <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                    <x-mu-icon name="home" size="sm" class="shrink-0" />
                    <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">หน้าหลัก</span>
                </span>
            </x-mu-nav-link>

            @if($u->department_id)
                <div x-show="!sidebarCollapsed" class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">
                    ข้อมูลส่วนงาน
                </div>
                <div x-show="sidebarCollapsed" class="my-2 border-t border-green-900/40"></div>

                <x-mu-nav-link :href="route('faculty.general-info.edit')" :active="request()->routeIs('faculty.general-info.*')" :title="'ข้อมูลทั่วไป'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="document" size="sm" class="shrink-0" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">ข้อมูลทั่วไป</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.buildings.index')" :active="request()->routeIs('faculty.buildings.*')" :title="'อาคาร'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="building" size="sm" class="shrink-0" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">อาคาร</span>
                    </span>
                </x-mu-nav-link>

                <div x-show="!sidebarCollapsed" class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">
                    การนำเข้าข้อมูล
                </div>
                <div x-show="sidebarCollapsed" class="my-2 border-t border-green-900/40"></div>

                <x-mu-nav-link :href="route('faculty.procurement.index')" :active="request()->routeIs('faculty.procurement.*')" :title="'วัตถุดิบและบริการ'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="box" size="sm" class="shrink-0" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">วัตถุดิบและบริการ</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.energy.index')" :active="request()->routeIs('faculty.energy.*')" :title="'พลังงานไฟฟ้า'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="bolt" size="sm" class="shrink-0 text-yellow-400" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">พลังงานไฟฟ้า</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.water.index')" :active="request()->routeIs('faculty.water.*')" :title="'น้ำใช้'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="water" size="sm" class="shrink-0 text-blue-400" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">น้ำใช้</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.waste.index')" :active="request()->routeIs('faculty.waste.*')" :title="'กากของเสีย'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="trash" size="sm" class="shrink-0 text-orange-400" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">กากของเสีย</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.travel.index')" :active="request()->routeIs('faculty.travel.*')" :title="'การเดินทาง'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="vehicle" size="sm" class="shrink-0 text-teal-400" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">การเดินทาง</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.products.index')" :active="request()->routeIs('faculty.products.*')" :title="'สินค้าที่จำหน่าย'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="tag" size="sm" class="shrink-0" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">สินค้าที่จำหน่าย</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.investments.index')" :active="request()->routeIs('faculty.investments.*')" :title="'การลงทุน'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="chart-bar" size="sm" class="shrink-0 text-emerald-400" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">การลงทุน</span>
                    </span>
                </x-mu-nav-link>
            @endif

            @if($u->canManageUsers())
                <div x-show="!sidebarCollapsed" class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">
                    ผู้ใช้งาน
                </div>
                <div x-show="sidebarCollapsed" class="my-2 border-t border-green-900/40"></div>

                @if($u->isSuperAdmin())
                    <x-mu-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" :title="'จัดการผู้ใช้งาน'">
                        <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                            <x-mu-icon name="users" size="sm" class="shrink-0" />
                            <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">จัดการผู้ใช้งาน (ทั้งมหาวิทยาลัย)</span>
                        </span>
                    </x-mu-nav-link>
                    <x-mu-nav-link :href="route('admin.departments.index')" :active="request()->routeIs('admin.departments.*')" :title="'จัดการส่วนงาน'">
                        <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                            <x-mu-icon name="building" size="sm" class="shrink-0" />
                            <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">จัดการส่วนงาน</span>
                        </span>
                    </x-mu-nav-link>
                @endif
                @if($u->hasRole(\App\Enums\Role::FacultyStaff) && $u->department_id)
                    <x-mu-nav-link :href="route('faculty.team.users.index')" :active="request()->routeIs('faculty.team.users.*')" :title="'จัดการผู้ใช้งาน (คณะ)'">
                        <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                            <x-mu-icon name="users" size="sm" class="shrink-0" />
                            <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">จัดการผู้ใช้งาน (คณะ)</span>
                        </span>
                    </x-mu-nav-link>
                @endif
            @endif

            @if($u->canManageSystemSettings())
                <div x-show="!sidebarCollapsed" class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">
                    ระบบ
                </div>
                <div x-show="sidebarCollapsed" class="my-2 border-t border-green-900/40"></div>

                <x-mu-nav-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" :title="'ตั้งค่าระบบ'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <x-mu-icon name="settings" size="sm" class="shrink-0" />
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">ตั้งค่าระบบ</span>
                    </span>
                </x-mu-nav-link>
            @endif
        @endauth
    </nav>

    {{-- User Section --}}
    @auth
    <div class="border-t border-green-900/60 px-2 py-3">
        {{-- Expanded --}}
        <div x-show="!sidebarCollapsed" class="flex items-center gap-2.5">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-700 text-xs font-semibold uppercase text-white">
                {{ strtoupper(substr($u->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <div class="truncate text-sm font-medium text-green-100">{{ $u->name }}</div>
                <div class="truncate text-xs text-green-500">{{ $u->email }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="ออกจากระบบ" class="rounded-lg p-1.5 text-green-500 transition hover:bg-green-900 hover:text-red-400">
                    <x-mu-icon name="logout" size="sm" />
                </button>
            </form>
        </div>
        {{-- Collapsed --}}
        <div x-show="sidebarCollapsed" class="flex flex-col items-center gap-1.5">
            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-green-700 text-xs font-semibold uppercase text-white" :title="'{{ $u->name }}'">
                {{ strtoupper(substr($u->name, 0, 1)) }}
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="ออกจากระบบ" class="rounded-lg p-1 text-green-500 transition hover:bg-green-900 hover:text-red-400">
                    <x-mu-icon name="logout" size="xs" />
                </button>
            </form>
        </div>
    </div>
    @endauth

    {{-- Pull-tab Toggle Button --}}
    <button
        @click.stop="toggleSidebar()"
        :title="sidebarCollapsed ? 'ดึง sidebar ออก' : 'ดัน sidebar เข้า'"
        class="group absolute right-0 top-1/2 z-20 flex translate-x-full -translate-y-1/2 cursor-grab select-none flex-col items-center justify-center gap-1 rounded-r-xl border border-l-0 border-green-700/50 bg-green-800 px-1.5 py-5 text-green-400 shadow-[2px_2px_10px_rgba(0,0,0,0.4)] transition-all duration-150 hover:bg-green-700 hover:text-green-200 hover:shadow-[3px_3px_14px_rgba(0,0,0,0.5)] active:cursor-grabbing active:scale-95"
    >
        {{-- Grip lines (หน้ากระดาษหนังสือ) --}}
        <span class="block h-px w-3 rounded-full bg-current opacity-40 transition-opacity group-hover:opacity-80"></span>
        <span class="block h-px w-3 rounded-full bg-current opacity-40 transition-opacity group-hover:opacity-80"></span>
        <span class="block h-px w-3 rounded-full bg-current opacity-40 transition-opacity group-hover:opacity-80"></span>
        <span class="block h-px w-3 rounded-full bg-current opacity-40 transition-opacity group-hover:opacity-80"></span>
        {{-- Direction arrow --}}
        <svg x-show="sidebarCollapsed" class="mt-1.5 h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
        </svg>
        <svg x-show="!sidebarCollapsed" class="mt-1.5 h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
        </svg>
    </button>

</aside>

{{-- Mobile Drawer --}}
<template x-teleport="body">
    <div x-show="mobileDrawerOpen" x-cloak class="fixed inset-0 z-50 md:hidden" style="display:none">

        {{-- Backdrop --}}
        <div
            x-show="mobileDrawerOpen"
            x-transition:enter="transition-opacity ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="mobileDrawerOpen = false"
            class="absolute inset-0 bg-black/60"
        ></div>

        {{-- Drawer Panel --}}
        <div
            x-show="mobileDrawerOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            x-data="{ sidebarCollapsed: false }"
            class="relative flex h-full w-72 flex-col bg-green-950 text-green-100 shadow-2xl"
        >
            {{-- Close button --}}
            <button
                @click="mobileDrawerOpen = false"
                class="absolute right-3 top-3 z-10 rounded-lg p-1.5 text-green-400 transition hover:bg-green-900 hover:text-green-200"
                aria-label="ปิดเมนู"
            >
                <x-mu-icon name="x-mark" />
            </button>

            {{-- Logo --}}
            <div class="flex items-center border-b border-green-900/60 px-3 py-4">
                <a href="{{ route('dashboard') }}"
                   class="flex min-w-0 flex-1 items-center gap-3 overflow-hidden">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-700 shadow">
                        <x-mu-eco-icon class="text-white" />
                    </div>
                    <div class="min-w-0 overflow-hidden whitespace-nowrap">
                        <div class="text-sm font-bold leading-tight text-white">MU Green</div>
                        <div class="text-xs leading-tight text-green-500">ระบบข้อมูลสิ่งแวดล้อม</div>
                    </div>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-0.5 overflow-y-auto px-2 py-4">
                @auth
                    <x-mu-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" :title="'หน้าหลัก'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="home" size="sm" class="shrink-0" />
                                <span>หน้าหลัก</span>
                            </span>
                        </x-mu-nav-link>

                    @if($u->department_id)
                        <div class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">ข้อมูลส่วนงาน</div>

                        <x-mu-nav-link :href="route('faculty.general-info.edit')" :active="request()->routeIs('faculty.general-info.*')" :title="'ข้อมูลทั่วไป'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="document" size="sm" class="shrink-0" />
                                <span>ข้อมูลทั่วไป</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.buildings.index')" :active="request()->routeIs('faculty.buildings.*')" :title="'อาคาร'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="building" size="sm" class="shrink-0" />
                                <span>อาคาร</span>
                            </span>
                        </x-mu-nav-link>

                        <div class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">การนำเข้าข้อมูล</div>

                        <x-mu-nav-link :href="route('faculty.procurement.index')" :active="request()->routeIs('faculty.procurement.*')" :title="'วัตถุดิบและบริการ'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="box" size="sm" class="shrink-0" />
                                <span>วัตถุดิบและบริการ</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.energy.index')" :active="request()->routeIs('faculty.energy.*')" :title="'พลังงานไฟฟ้า'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="bolt" size="sm" class="shrink-0 text-yellow-400" />
                                <span>พลังงานไฟฟ้า</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.water.index')" :active="request()->routeIs('faculty.water.*')" :title="'น้ำใช้'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="water" size="sm" class="shrink-0 text-blue-400" />
                                <span>น้ำใช้</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.waste.index')" :active="request()->routeIs('faculty.waste.*')" :title="'กากของเสีย'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="trash" size="sm" class="shrink-0 text-orange-400" />
                                <span>กากของเสีย</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.travel.index')" :active="request()->routeIs('faculty.travel.*')" :title="'การเดินทาง'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="vehicle" size="sm" class="shrink-0 text-teal-400" />
                                <span>การเดินทาง</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.products.index')" :active="request()->routeIs('faculty.products.*')" :title="'สินค้าที่จำหน่าย'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="tag" size="sm" class="shrink-0" />
                                <span>สินค้าที่จำหน่าย</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.investments.index')" :active="request()->routeIs('faculty.investments.*')" :title="'การลงทุน'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="chart-bar" size="sm" class="shrink-0 text-emerald-400" />
                                <span>การลงทุน</span>
                            </span>
                        </x-mu-nav-link>
                    @endif

                    @if($u->canManageUsers())
                        <div class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">ผู้ใช้งาน</div>

                        @if($u->isSuperAdmin())
                            <x-mu-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" :title="'จัดการผู้ใช้งาน'">
                                <span class="flex items-center gap-2.5">
                                    <x-mu-icon name="users" size="sm" class="shrink-0" />
                                    <span>จัดการผู้ใช้งาน (ทั้งมหาวิทยาลัย)</span>
                                </span>
                            </x-mu-nav-link>
                            <x-mu-nav-link :href="route('admin.departments.index')" :active="request()->routeIs('admin.departments.*')" :title="'จัดการส่วนงาน'">
                                <span class="flex items-center gap-2.5">
                                    <x-mu-icon name="building" size="sm" class="shrink-0" />
                                    <span>จัดการส่วนงาน</span>
                                </span>
                            </x-mu-nav-link>
                        @endif
                        @if($u->hasRole(\App\Enums\Role::FacultyStaff) && $u->department_id)
                            <x-mu-nav-link :href="route('faculty.team.users.index')" :active="request()->routeIs('faculty.team.users.*')" :title="'จัดการผู้ใช้งาน (คณะ)'">
                                <span class="flex items-center gap-2.5">
                                    <x-mu-icon name="users" size="sm" class="shrink-0" />
                                    <span>จัดการผู้ใช้งาน (คณะ)</span>
                                </span>
                            </x-mu-nav-link>
                        @endif
                    @endif

                    @if($u->canManageSystemSettings())
                        <div class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">ระบบ</div>

                        <x-mu-nav-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" :title="'ตั้งค่าระบบ'">
                            <span class="flex items-center gap-2.5">
                                <x-mu-icon name="settings" size="sm" class="shrink-0" />
                                <span>ตั้งค่าระบบ</span>
                            </span>
                        </x-mu-nav-link>
                    @endif
                @endauth
            </nav>

            {{-- User Section --}}
            @auth
            <div class="border-t border-green-900/60 px-4 py-3">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-700 text-xs font-semibold uppercase text-white">
                        {{ strtoupper(substr($u->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1 overflow-hidden">
                        <div class="truncate text-sm font-medium text-green-100">{{ $u->name }}</div>
                        <div class="truncate text-xs text-green-500">{{ $u->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="ออกจากระบบ" class="rounded-lg p-1.5 text-green-500 transition hover:bg-green-900 hover:text-red-400">
                            <x-mu-icon name="logout" size="sm" />
                        </button>
                    </form>
                </div>
            </div>
            @endauth

        </div>
    </div>
</template>
