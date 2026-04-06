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
                <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 0 1-1.161.886l-.143.048a1.107 1.107 0 0 0-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 0 1-1.652.928l-.679-.906a1.125 1.125 0 0 0-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 0 0-8.862 12.872M12.75 3.031a9 9 0 0 1 6.69 14.036m0 0-.177-.529A2.25 2.25 0 0 0 17.128 15H16.5l-.324-.324a1.453 1.453 0 0 0-2.328.377l-.036.073a1.586 1.586 0 0 1-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.105.627a2.25 2.25 0 0 1-1.912 2.59l-1.389.232" />
                </svg>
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
                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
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
                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">ข้อมูลทั่วไป</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.buildings.index')" :active="request()->routeIs('faculty.buildings.*')" :title="'อาคาร'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">อาคาร</span>
                    </span>
                </x-mu-nav-link>

                <div x-show="!sidebarCollapsed" class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">
                    การนำเข้าข้อมูล
                </div>
                <div x-show="sidebarCollapsed" class="my-2 border-t border-green-900/40"></div>

                <x-mu-nav-link :href="route('faculty.procurement.index')" :active="request()->routeIs('faculty.procurement.*')" :title="'วัตถุดิบและบริการ'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">วัตถุดิบและบริการ</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.energy.index')" :active="request()->routeIs('faculty.energy.*')" :title="'พลังงานไฟฟ้า'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <svg class="h-4 w-4 shrink-0 text-yellow-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">พลังงานไฟฟ้า</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.water.index')" :active="request()->routeIs('faculty.water.*')" :title="'น้ำใช้'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <svg class="h-4 w-4 shrink-0 text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15M14.25 3.104c.251.023.501.05.75.082M19.8 15a2.25 2.25 0 0 1 .45 1.546 2.25 2.25 0 0 1-2.25 2.25H5.79a2.25 2.25 0 0 1-2.25-2.25c0-.526.166-1.038.45-1.546m13.8 0H4.2" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">น้ำใช้</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.waste.index')" :active="request()->routeIs('faculty.waste.*')" :title="'กากของเสีย'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <svg class="h-4 w-4 shrink-0 text-orange-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">กากของเสีย</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.travel.index')" :active="request()->routeIs('faculty.travel.*')" :title="'การเดินทาง'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <svg class="h-4 w-4 shrink-0 text-teal-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">การเดินทาง</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.products.index')" :active="request()->routeIs('faculty.products.*')" :title="'สินค้าที่จำหน่าย'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">สินค้าที่จำหน่าย</span>
                    </span>
                </x-mu-nav-link>

                <x-mu-nav-link :href="route('faculty.investments.index')" :active="request()->routeIs('faculty.investments.*')" :title="'การลงทุน'">
                    <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                        <svg class="h-4 w-4 shrink-0 text-emerald-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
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
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                            <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">จัดการผู้ใช้งาน (ทั้งมหาวิทยาลัย)</span>
                        </span>
                    </x-mu-nav-link>
                    <x-mu-nav-link :href="route('admin.departments.index')" :active="request()->routeIs('admin.departments.*')" :title="'จัดการส่วนงาน'">
                        <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                            </svg>
                            <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">จัดการส่วนงาน</span>
                        </span>
                    </x-mu-nav-link>
                @endif
                @if($u->hasRole(\App\Enums\Role::FacultyStaff) && $u->department_id)
                    <x-mu-nav-link :href="route('faculty.team.users.index')" :active="request()->routeIs('faculty.team.users.*')" :title="'จัดการผู้ใช้งาน (คณะ)'">
                        <span class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'justify-center' : ''">
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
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
                        <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="whitespace-nowrap overflow-hidden">ตั้งค่าระบบ</span>
                    </span>
                </x-mu-nav-link>
            @endif
        @endauth
    </nav>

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
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>

            {{-- Logo --}}
            <div class="flex items-center border-b border-green-900/60 px-3 py-4">
                <a href="{{ route('dashboard') }}"
                   class="flex min-w-0 flex-1 items-center gap-3 overflow-hidden">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-700 shadow">
                        <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 0 1-1.161.886l-.143.048a1.107 1.107 0 0 0-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 0 1-1.652.928l-.679-.906a1.125 1.125 0 0 0-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 0 0-8.862 12.872M12.75 3.031a9 9 0 0 1 6.69 14.036m0 0-.177-.529A2.25 2.25 0 0 0 17.128 15H16.5l-.324-.324a1.453 1.453 0 0 0-2.328.377l-.036.073a1.586 1.586 0 0 1-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.105.627a2.25 2.25 0 0 1-1.912 2.59l-1.389.232" />
                        </svg>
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
                                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                </svg>
                                <span>หน้าหลัก</span>
                            </span>
                        </x-mu-nav-link>

                    @if($u->department_id)
                        <div class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">ข้อมูลส่วนงาน</div>

                        <x-mu-nav-link :href="route('faculty.general-info.edit')" :active="request()->routeIs('faculty.general-info.*')" :title="'ข้อมูลทั่วไป'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                <span>ข้อมูลทั่วไป</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.buildings.index')" :active="request()->routeIs('faculty.buildings.*')" :title="'อาคาร'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                </svg>
                                <span>อาคาร</span>
                            </span>
                        </x-mu-nav-link>

                        <div class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">การนำเข้าข้อมูล</div>

                        <x-mu-nav-link :href="route('faculty.procurement.index')" :active="request()->routeIs('faculty.procurement.*')" :title="'วัตถุดิบและบริการ'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                </svg>
                                <span>วัตถุดิบและบริการ</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.energy.index')" :active="request()->routeIs('faculty.energy.*')" :title="'พลังงานไฟฟ้า'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 text-yellow-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                                </svg>
                                <span>พลังงานไฟฟ้า</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.water.index')" :active="request()->routeIs('faculty.water.*')" :title="'น้ำใช้'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15M14.25 3.104c.251.023.501.05.75.082M19.8 15a2.25 2.25 0 0 1 .45 1.546 2.25 2.25 0 0 1-2.25 2.25H5.79a2.25 2.25 0 0 1-2.25-2.25c0-.526.166-1.038.45-1.546m13.8 0H4.2" />
                                </svg>
                                <span>น้ำใช้</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.waste.index')" :active="request()->routeIs('faculty.waste.*')" :title="'กากของเสีย'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 text-orange-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                                <span>กากของเสีย</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.travel.index')" :active="request()->routeIs('faculty.travel.*')" :title="'การเดินทาง'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 text-teal-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                </svg>
                                <span>การเดินทาง</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.products.index')" :active="request()->routeIs('faculty.products.*')" :title="'สินค้าที่จำหน่าย'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                </svg>
                                <span>สินค้าที่จำหน่าย</span>
                            </span>
                        </x-mu-nav-link>

                        <x-mu-nav-link :href="route('faculty.investments.index')" :active="request()->routeIs('faculty.investments.*')" :title="'การลงทุน'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0 text-emerald-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                </svg>
                                <span>การลงทุน</span>
                            </span>
                        </x-mu-nav-link>
                    @endif

                    @if($u->canManageUsers())
                        <div class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">ผู้ใช้งาน</div>

                        @if($u->isSuperAdmin())
                            <x-mu-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" :title="'จัดการผู้ใช้งาน'">
                                <span class="flex items-center gap-2.5">
                                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <span>จัดการผู้ใช้งาน (ทั้งมหาวิทยาลัย)</span>
                                </span>
                            </x-mu-nav-link>
                            <x-mu-nav-link :href="route('admin.departments.index')" :active="request()->routeIs('admin.departments.*')" :title="'จัดการส่วนงาน'">
                                <span class="flex items-center gap-2.5">
                                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                    </svg>
                                    <span>จัดการส่วนงาน</span>
                                </span>
                            </x-mu-nav-link>
                        @endif
                        @if($u->hasRole(\App\Enums\Role::FacultyStaff) && $u->department_id)
                            <x-mu-nav-link :href="route('faculty.team.users.index')" :active="request()->routeIs('faculty.team.users.*')" :title="'จัดการผู้ใช้งาน (คณะ)'">
                                <span class="flex items-center gap-2.5">
                                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <span>จัดการผู้ใช้งาน (คณะ)</span>
                                </span>
                            </x-mu-nav-link>
                        @endif
                    @endif

                    @if($u->canManageSystemSettings())
                        <div class="px-3 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-widest text-green-600">ระบบ</div>

                        <x-mu-nav-link :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" :title="'ตั้งค่าระบบ'">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <span>ตั้งค่าระบบ</span>
                            </span>
                        </x-mu-nav-link>
                    @endif
                @endauth
            </nav>

        </div>
    </div>
</template>
