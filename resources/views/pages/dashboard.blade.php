<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h1 class="text-lg font-semibold text-gray-800">ภาพรวมสิ่งแวดล้อม</h1>
                <p class="mt-0.5 text-xs text-gray-400">
                    @if($dashView === 'mu')
                        มหาวิทยาลัยมหิดล · ทุกส่วนงาน
                    @elseif($dashView === 'faculty' && $selectedFaculty)
                        คณะ{{ $selectedFaculty->name_th }}
                    @elseif($dashView === 'department' && $selectedDepartment)
                        {{ $selectedDepartment->name_th }}
                    @else
                        —
                    @endif
                </p>
            </div>
            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                ข้อมูลตัวอย่าง · ปีงบประมาณ {{ $selectedFiscalYear }}
            </span>
        </div>
    </x-slot>

    {{-- ── Toolbar: Level Switcher + Fiscal Year ──────────────────────────────── --}}
    @php
        $fyParam = $selectedFiscalYear !== $fiscalYears->firstWhere('is_active', true)?->year ? ['fiscal_year' => $selectedFiscalYear] : [];
    @endphp
    <div class="mb-5 flex flex-wrap items-start justify-between gap-3">

        {{-- Left: view tabs (university-wide only) --}}
        @if($isUniversityWide)
        <div class="space-y-3">
            <div class="flex items-center gap-1.5 rounded-xl border border-gray-100 bg-white p-1 shadow-sm w-fit">
                <a href="{{ route('dashboard', array_merge(['view' => 'mu'], $fyParam)) }}"
                   class="rounded-lg px-4 py-1.5 text-sm font-medium transition
                          {{ $dashView === 'mu' ? 'bg-green-600 text-white shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-700' }}">
                    MU
                </a>
                <a href="{{ route('dashboard', array_filter(array_merge(['view' => 'faculty', 'faculty' => optional($selectedFaculty)->id], $fyParam))) }}"
                   class="rounded-lg px-4 py-1.5 text-sm font-medium transition
                          {{ $dashView === 'faculty' ? 'bg-green-600 text-white shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-700' }}">
                    คณะ
                </a>
                <a href="{{ route('dashboard', array_filter(array_merge(['view' => 'department', 'department' => optional($selectedDepartment)->id], $fyParam))) }}"
                   class="rounded-lg px-4 py-1.5 text-sm font-medium transition
                          {{ $dashView === 'department' ? 'bg-green-600 text-white shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-700' }}">
                    ส่วนงาน
                </a>
            </div>

            {{-- Sub-selector --}}
            @if($dashView === 'faculty')
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <input type="hidden" name="view" value="faculty">
                @if($selectedFiscalYear !== $fiscalYears->firstWhere('is_active', true)?->year)
                    <input type="hidden" name="fiscal_year" value="{{ $selectedFiscalYear }}">
                @endif
                <select name="faculty" onchange="this.form.submit()"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm text-gray-700 shadow-sm focus:border-green-400 focus:outline-none focus:ring-1 focus:ring-green-400">
                    <option value="">— เลือกคณะ —</option>
                    @foreach($faculties as $fg)
                        <option value="{{ $fg->id }}" {{ optional($selectedFaculty)->id == $fg->id ? 'selected' : '' }}>
                            {{ $fg->name_th }}
                        </option>
                    @endforeach
                </select>
            </form>
            @elseif($dashView === 'department')
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <input type="hidden" name="view" value="department">
                @if($selectedFiscalYear !== $fiscalYears->firstWhere('is_active', true)?->year)
                    <input type="hidden" name="fiscal_year" value="{{ $selectedFiscalYear }}">
                @endif
                <select name="department" onchange="this.form.submit()"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm text-gray-700 shadow-sm focus:border-green-400 focus:outline-none focus:ring-1 focus:ring-green-400">
                    <option value="">— เลือกส่วนงาน —</option>
                    @foreach($allDepartments as $fc)
                        <option value="{{ $fc->id }}" {{ optional($selectedDepartment)->id == $fc->id ? 'selected' : '' }}>
                            {{ $fc->name_th }}
                        </option>
                    @endforeach
                </select>
            </form>
            @endif
        </div>
        @else
        <div></div>
        @endif

        {{-- Right: Fiscal year selector --}}
        <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
            @if($isUniversityWide)
                <input type="hidden" name="view" value="{{ $dashView }}">
                @if($dashView === 'faculty' && $selectedFaculty)
                    <input type="hidden" name="faculty" value="{{ $selectedFaculty->id }}">
                @elseif($dashView === 'department' && $selectedDepartment)
                    <input type="hidden" name="department" value="{{ $selectedDepartment->id }}">
                @endif
            @endif
            <label class="text-xs font-medium text-gray-500">ปีงบประมาณ</label>
            <select name="fiscal_year" onchange="this.form.submit()"
                    class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm text-gray-700 shadow-sm focus:border-green-400 focus:outline-none focus:ring-1 focus:ring-green-400">
                @foreach($fiscalYears as $fy)
                    <option value="{{ $fy->year }}" {{ $fy->year === $selectedFiscalYear ? 'selected' : '' }}>
                        {{ $fy->year }}{{ $fy->is_active ? ' (ปัจจุบัน)' : '' }}
                    </option>
                @endforeach
            </select>
        </form>

    </div>

    {{-- ── KPI Summary Cards ─────────────────────────────────────────────────── --}}
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">

        <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-green-100">
                    <svg class="h-3.5 w-3.5 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 0 1-1.161.886l-.143.048a1.107 1.107 0 0 0-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 0 1-1.652.928l-.679-.906a1.125 1.125 0 0 0-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 0 0-8.862 12.872M12.75 3.031a9 9 0 0 1 6.69 14.036m0 0-.177-.529A2.25 2.25 0 0 0 17.128 15H16.5l-.324-.324a1.453 1.453 0 0 0-2.328.377l-.036.073a1.586 1.586 0 0 1-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.105.627a2.25 2.25 0 0 1-1.912 2.59l-1.389.232"/></svg>
                </span>
                GHG รวม (tCO₂e)
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-900">
                @if($dashView === 'mu') 2,847
                @elseif($dashView === 'department') 641
                @else 128
                @endif
            </div>
            <div class="mt-1 flex items-center gap-1 text-xs text-red-500">
                <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18"/></svg>
                +4.2% จากปีที่แล้ว
            </div>
        </div>

        <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-yellow-100">
                    <svg class="h-3.5 w-3.5 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z"/></svg>
                </span>
                พลังงาน (MWh)
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-900">
                @if($dashView === 'mu') 1,250
                @elseif($dashView === 'department') 298
                @else 63
                @endif
            </div>
            <div class="mt-1 flex items-center gap-1 text-xs text-green-600">
                <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3"/></svg>
                -2.8% จากปีที่แล้ว
            </div>
        </div>

        <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-blue-100">
                    <svg class="h-3.5 w-3.5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15M14.25 3.104c.251.023.501.05.75.082M19.8 15a2.25 2.25 0 0 1 .45 1.546 2.25 2.25 0 0 1-2.25 2.25H5.79a2.25 2.25 0 0 1-2.25-2.25c0-.526.166-1.038.45-1.546m13.8 0H4.2"/></svg>
                </span>
                น้ำใช้ (m³)
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-900">
                @if($dashView === 'mu') 48,200
                @elseif($dashView === 'department') 11,400
                @else 2,310
                @endif
            </div>
            <div class="mt-1 flex items-center gap-1 text-xs text-green-600">
                <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3"/></svg>
                -6.1% จากปีที่แล้ว
            </div>
        </div>

        <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2 text-xs font-medium text-gray-500">
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-orange-100">
                    <svg class="h-3.5 w-3.5 text-orange-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                </span>
                ของเสีย (ตัน)
            </div>
            <div class="mt-2 text-2xl font-bold text-gray-900">
                @if($dashView === 'mu') 12.45
                @elseif($dashView === 'department') 2.87
                @else 0.62
                @endif
            </div>
            <div class="mt-1 flex items-center gap-1 text-xs text-red-500">
                <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18"/></svg>
                +1.9% จากปีที่แล้ว
            </div>
        </div>
    </div>

    {{-- ── Charts Grid ───────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

        {{-- 1. พลังงานไฟฟ้า — Line chart --}}
        <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-gray-800">⚡ การใช้พลังงานไฟฟ้า</h2>
                    <p class="text-xs text-gray-400">รายเดือน (kWh) · เปรียบเทียบ 2567 vs 2566</p>
                </div>
            </div>
            <div class="relative h-52">
                <canvas id="chartEnergy"></canvas>
            </div>
        </div>

        {{-- 2. น้ำใช้ — Bar chart --}}
        <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-gray-800">💧 การใช้น้ำ</h2>
                    <p class="text-xs text-gray-400">รายเดือน (m³) · ปีงบประมาณ 2567</p>
                </div>
            </div>
            <div class="relative h-52">
                <canvas id="chartWater"></canvas>
            </div>
        </div>

        {{-- 3. กากของเสีย — Doughnut --}}
        <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="text-sm font-semibold text-gray-800">♻️ กากของเสีย</h2>
                <p class="text-xs text-gray-400">แบ่งตามประเภท (กิโลกรัม) · ปีงบ 2567</p>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative h-44 w-44 shrink-0">
                    <canvas id="chartWaste"></canvas>
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-400"></span>
                        <span class="text-gray-600">ของเสียอันตราย</span>
                        <span class="ml-auto font-semibold text-gray-800">1,800 kg</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>
                        <span class="text-gray-600">รีไซเคิล</span>
                        <span class="ml-auto font-semibold text-gray-800">5,600 kg</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-gray-300"></span>
                        <span class="text-gray-600">ทั่วไป</span>
                        <span class="ml-auto font-semibold text-gray-800">5,050 kg</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. การเดินทาง — Doughnut --}}
        <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="text-sm font-semibold text-gray-800">🚗 การเดินทาง</h2>
                <p class="text-xs text-gray-400">สัดส่วน CO₂e ตามประเภทพาหนะ (tCO₂e)</p>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative h-44 w-44 shrink-0">
                    <canvas id="chartTravel"></canvas>
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-teal-400"></span>
                        <span class="text-gray-600">รถยนต์ส่วนตัว</span>
                        <span class="ml-auto font-semibold text-gray-800">148 tCO₂e</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-teal-200"></span>
                        <span class="text-gray-600">ขนส่งสาธารณะ</span>
                        <span class="ml-auto font-semibold text-gray-800">62 tCO₂e</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-sky-400"></span>
                        <span class="text-gray-600">เที่ยวบิน</span>
                        <span class="ml-auto font-semibold text-gray-800">95 tCO₂e</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-gray-200"></span>
                        <span class="text-gray-600">อื่นๆ</span>
                        <span class="ml-auto font-semibold text-gray-800">18 tCO₂e</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5. วัตถุดิบและบริการ — Horizontal bar --}}
        <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="text-sm font-semibold text-gray-800">📦 วัตถุดิบและบริการ</h2>
                <p class="text-xs text-gray-400">มูลค่าจัดซื้อจัดจ้างตามหมวด (ล้านบาท)</p>
            </div>
            <div class="relative h-52">
                <canvas id="chartProcurement"></canvas>
            </div>
        </div>

        {{-- 6. การลงทุนด้านสิ่งแวดล้อม — Line chart --}}
        <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h2 class="text-sm font-semibold text-gray-800">📈 การลงทุนด้านสิ่งแวดล้อม</h2>
                <p class="text-xs text-gray-400">งบลงทุน (ล้านบาท) · ย้อนหลัง 5 ปี</p>
            </div>
            <div class="relative h-52">
                <canvas id="chartInvestment"></canvas>
            </div>
        </div>

    </div>

    {{-- ── Faculty Group Comparison (MU level only) ──────────────────────────── --}}
    @if($isUniversityWide && $dashView === 'mu')
    <div class="mt-6">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-semibold text-gray-800">เปรียบเทียบตามคณะ</h2>
                <p class="text-xs text-gray-400">ปีงบประมาณ 2567 · ข้อมูลตัวอย่าง</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

            {{-- GHG per faculty group — Horizontal Bar --}}
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-800">🌿 GHG Emission ต่อกลุ่ม</h3>
                    <p class="text-xs text-gray-400">tCO₂e รวมทุกส่วนงานในกลุ่ม</p>
                </div>
                <div class="relative h-56">
                    <canvas id="chartGroupGhg"></canvas>
                </div>
            </div>

            {{-- Energy & Water per group — Grouped Bar --}}
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-800">⚡💧 พลังงาน & น้ำใช้ ต่อกลุ่ม</h3>
                    <p class="text-xs text-gray-400">เปรียบเทียบการใช้ทรัพยากรแต่ละกลุ่ม</p>
                </div>
                <div class="relative h-56">
                    <canvas id="chartGroupResources"></canvas>
                </div>
            </div>

        </div>
    </div>
    @endif

    {{-- ── Faculty Rankings (MU & Faculty Group level only) ─────────────────── --}}
    @if($isUniversityWide && in_array($dashView, ['mu', 'faculty']))
    <div class="mt-6 rounded-xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-semibold text-gray-800">
                    @if($dashView === 'mu') อันดับส่วนงาน — GHG Emission (tCO₂e)
                    @else อันดับส่วนงานในกลุ่ม — GHG Emission (tCO₂e)
                    @endif
                </h2>
                <p class="text-xs text-gray-400">ปีงบประมาณ 2567 · ข้อมูลตัวอย่าง</p>
            </div>
            <span class="text-xs text-gray-400">เรียงจากมากไปน้อย</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-50 bg-gray-50/50 text-xs text-gray-500">
                        <th class="px-5 py-3 text-left font-medium">#</th>
                        <th class="px-5 py-3 text-left font-medium">ส่วนงาน</th>
                        @if($dashView === 'mu')
                        <th class="px-5 py-3 text-left font-medium">กลุ่ม</th>
                        @endif
                        <th class="px-5 py-3 text-right font-medium">GHG (tCO₂e)</th>
                        <th class="px-5 py-3 text-right font-medium">พลังงาน (MWh)</th>
                        <th class="px-5 py-3 text-right font-medium">น้ำ (m³)</th>
                        <th class="px-5 py-3 text-right font-medium">เทียบปีก่อน</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @php
                    $rankRows = [
                        ['name' => 'คณะแพทยศาสตร์ศิริราชพยาบาล',     'group' => 'กลุ่มวิทยาศาสตร์การแพทย์', 'ghg' => 612, 'energy' => 285, 'water' => 10200, 'trend' => '+5.1%', 'up' => true],
                        ['name' => 'คณะแพทยศาสตร์โรงพยาบาลรามาธิบดี', 'group' => 'กลุ่มวิทยาศาสตร์การแพทย์', 'ghg' => 543, 'energy' => 248, 'water' => 8900,  'trend' => '+2.3%', 'up' => true],
                        ['name' => 'คณะทันตแพทยศาสตร์',                'group' => 'กลุ่มวิทยาศาสตร์การแพทย์', 'ghg' => 298, 'energy' => 138, 'water' => 5100,  'trend' => '-1.2%', 'up' => false],
                        ['name' => 'คณะเภสัชศาสตร์',                   'group' => 'กลุ่มวิทยาศาสตร์',        'ghg' => 187, 'energy' => 89,  'water' => 3800,  'trend' => '-3.4%', 'up' => false],
                        ['name' => 'คณะวิทยาศาสตร์',                   'group' => 'กลุ่มวิทยาศาสตร์',        'ghg' => 176, 'energy' => 82,  'water' => 3500,  'trend' => '+0.8%', 'up' => true],
                        ['name' => 'คณะสาธารณสุขศาสตร์',               'group' => 'กลุ่มสังคมศาสตร์',        'ghg' => 154, 'energy' => 71,  'water' => 2900,  'trend' => '-2.7%', 'up' => false],
                        ['name' => 'คณะพยาบาลศาสตร์',                  'group' => 'กลุ่มสังคมศาสตร์',        'ghg' => 128, 'energy' => 59,  'water' => 2400,  'trend' => '+1.9%', 'up' => true],
                        ['name' => 'คณะสังคมศาสตร์และมนุษยศาสตร์',     'group' => 'กลุ่มสังคมศาสตร์',        'ghg' => 98,  'energy' => 45,  'water' => 1980,  'trend' => '-4.1%', 'up' => false],
                    ];
                    if ($dashView === 'faculty' && $selectedFaculty) {
                        $rankRows = array_filter($rankRows, fn($r) => str_contains($r['group'], 'วิทยาศาสตร์'));
                        $rankRows = array_values($rankRows);
                    }
                    @endphp
                    @foreach($rankRows as $i => $row)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3 text-gray-400">
                            @if($i === 0)
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-700">1</span>
                            @elseif($i === 1)
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-100 text-xs font-bold text-gray-600">2</span>
                            @elseif($i === 2)
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-orange-50 text-xs font-bold text-orange-500">3</span>
                            @else
                                <span class="text-xs text-gray-400">{{ $i + 1 }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $row['name'] }}</td>
                        @if($dashView === 'mu')
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $row['group'] }}</td>
                        @endif
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <div class="h-1.5 rounded-full bg-green-100 w-20 overflow-hidden">
                                    <div class="h-full rounded-full bg-green-500" style="width: {{ min(100, round($row['ghg'] / 620 * 100)) }}%"></div>
                                </div>
                                <span class="text-gray-800 font-medium tabular-nums">{{ number_format($row['ghg']) }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-right tabular-nums text-gray-600">{{ number_format($row['energy']) }}</td>
                        <td class="px-5 py-3 text-right tabular-nums text-gray-600">{{ number_format($row['water']) }}</td>
                        <td class="px-5 py-3 text-right">
                            <span class="text-xs font-medium {{ $row['up'] ? 'text-red-500' : 'text-green-600' }}">
                                {{ $row['trend'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(function () {
    const months = ['ต.ค.', 'พ.ย.', 'ธ.ค.', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.'];

    const defaultFont = { family: 'Noto Sans Thai, sans-serif', size: 11 };
    Chart.defaults.font = defaultFont;
    Chart.defaults.color = '#6b7280';

    const tooltipDefaults = {
        backgroundColor: '#1f2937',
        titleColor: '#f9fafb',
        bodyColor: '#d1d5db',
        borderColor: '#374151',
        borderWidth: 1,
        padding: 10,
        cornerRadius: 8,
    };

    // ── 1. พลังงานไฟฟ้า — Line ──────────────────────────────────────
    new Chart(document.getElementById('chartEnergy'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'ปีงบ 2567',
                    data: [98500, 102300, 115000, 108700, 95400, 89300, 112000, 118500, 125000, 119800, 108200, 98700],
                    borderColor: '#16a34a',
                    backgroundColor: 'rgba(22,163,74,0.08)',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#16a34a',
                    fill: true,
                    tension: 0.4,
                },
                {
                    label: 'ปีงบ 2566',
                    data: [95000, 106000, 118000, 112000, 98000, 92000, 108000, 115000, 122000, 116000, 111000, 102000],
                    borderColor: '#d1d5db',
                    backgroundColor: 'transparent',
                    borderWidth: 1.5,
                    borderDash: [5, 4],
                    pointRadius: 0,
                    fill: false,
                    tension: 0.4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', align: 'end', labels: { boxWidth: 12, padding: 12 } },
                tooltip: tooltipDefaults,
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: defaultFont } },
                y: {
                    ticks: { callback: v => (v / 1000).toFixed(0) + 'k', font: defaultFont },
                    grid: { color: '#f1f5f9' },
                },
            },
        },
    });

    // ── 2. น้ำใช้ — Bar ─────────────────────────────────────────────
    new Chart(document.getElementById('chartWater'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'การใช้น้ำ (m³)',
                data: [3800, 3600, 4200, 3900, 3500, 3200, 4500, 4800, 5100, 4700, 4200, 3700],
                backgroundColor: 'rgba(59,130,246,0.75)',
                borderColor: '#3b82f6',
                borderWidth: 0,
                borderRadius: 4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { ...tooltipDefaults, callbacks: { label: ctx => ` ${ctx.parsed.y.toLocaleString()} m³` } },
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: defaultFont } },
                y: {
                    ticks: { callback: v => v.toLocaleString(), font: defaultFont },
                    grid: { color: '#f1f5f9' },
                },
            },
        },
    });

    // ── 3. ของเสีย — Doughnut ───────────────────────────────────────
    new Chart(document.getElementById('chartWaste'), {
        type: 'doughnut',
        data: {
            labels: ['ของเสียอันตราย', 'รีไซเคิล', 'ทั่วไป'],
            datasets: [{
                data: [1800, 5600, 5050],
                backgroundColor: ['#f87171', '#4ade80', '#d1d5db'],
                borderWidth: 0,
                hoverOffset: 6,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: { ...tooltipDefaults, callbacks: { label: ctx => ` ${ctx.parsed.toLocaleString()} kg` } },
            },
        },
    });

    // ── 4. การเดินทาง — Doughnut ────────────────────────────────────
    new Chart(document.getElementById('chartTravel'), {
        type: 'doughnut',
        data: {
            labels: ['รถยนต์ส่วนตัว', 'ขนส่งสาธารณะ', 'เที่ยวบิน', 'อื่นๆ'],
            datasets: [{
                data: [148, 62, 95, 18],
                backgroundColor: ['#2dd4bf', '#99f6e4', '#38bdf8', '#e2e8f0'],
                borderWidth: 0,
                hoverOffset: 6,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: { ...tooltipDefaults, callbacks: { label: ctx => ` ${ctx.parsed} tCO₂e` } },
            },
        },
    });

    // ── 5. วัตถุดิบฯ — Horizontal Bar ──────────────────────────────
    new Chart(document.getElementById('chartProcurement'), {
        type: 'bar',
        data: {
            labels: ['เคมีภัณฑ์', 'อุปกรณ์การแพทย์', 'กระดาษและสำนักงาน', 'อาหารและเครื่องดื่ม', 'อุปกรณ์ IT'],
            datasets: [{
                label: 'มูลค่า (ล้านบาท)',
                data: [45.2, 38.7, 28.1, 22.4, 18.6],
                backgroundColor: [
                    'rgba(34,197,94,0.8)',
                    'rgba(34,197,94,0.65)',
                    'rgba(34,197,94,0.5)',
                    'rgba(34,197,94,0.38)',
                    'rgba(34,197,94,0.25)',
                ],
                borderRadius: 4,
                borderWidth: 0,
            }],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { ...tooltipDefaults, callbacks: { label: ctx => ` ${ctx.parsed.x} ล้านบาท` } },
            },
            scales: {
                x: { grid: { color: '#f1f5f9' }, ticks: { font: defaultFont } },
                y: { grid: { display: false }, ticks: { font: defaultFont } },
            },
        },
    });

    // ── Faculty Group charts (MU view only) ─────────────────────────
    const elGroupGhg      = document.getElementById('chartGroupGhg');
    const elGroupResources = document.getElementById('chartGroupResources');

    if (elGroupGhg && elGroupResources) {
        const groups = ['กลุ่มวิทยาศาสตร์\nการแพทย์', 'กลุ่มวิทยาศาสตร์', 'กลุ่มสังคมศาสตร์', 'กลุ่มมนุษยศาสตร์', 'กลุ่มสหวิทยาการ'];
        const groupColors = ['#16a34a', '#22c55e', '#86efac', '#bbf7d0', '#dcfce7'];

        // GHG per group — Horizontal Bar
        new Chart(elGroupGhg, {
            type: 'bar',
            data: {
                labels: groups,
                datasets: [{
                    label: 'GHG (tCO₂e)',
                    data: [1453, 363, 380, 210, 441],
                    backgroundColor: groupColors,
                    borderRadius: 5,
                    borderWidth: 0,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { ...tooltipDefaults, callbacks: { label: ctx => ` ${ctx.parsed.x.toLocaleString()} tCO₂e` } },
                },
                scales: {
                    x: {
                        grid: { color: '#f1f5f9' },
                        ticks: { font: defaultFont, callback: v => v.toLocaleString() },
                        beginAtZero: true,
                    },
                    y: { grid: { display: false }, ticks: { font: { ...defaultFont, size: 10 } } },
                },
            },
        });

        // Energy & Water per group — Grouped Bar
        new Chart(elGroupResources, {
            type: 'bar',
            data: {
                labels: groups,
                datasets: [
                    {
                        label: 'พลังงาน (MWh)',
                        data: [671, 171, 175, 95, 138],
                        backgroundColor: 'rgba(234,179,8,0.8)',
                        borderRadius: 4,
                        borderWidth: 0,
                    },
                    {
                        label: 'น้ำใช้ (×10 m³)',
                        data: [2420, 730, 728, 410, 890],
                        backgroundColor: 'rgba(59,130,246,0.75)',
                        borderRadius: 4,
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', align: 'end', labels: { boxWidth: 10, padding: 12, font: defaultFont } },
                    tooltip: {
                        ...tooltipDefaults,
                        callbacks: {
                            label: ctx => ctx.datasetIndex === 0
                                ? ` ${ctx.parsed.y.toLocaleString()} MWh`
                                : ` ${(ctx.parsed.y * 10).toLocaleString()} m³`,
                        },
                    },
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { ...defaultFont, size: 10 } } },
                    y: { grid: { color: '#f1f5f9' }, ticks: { font: defaultFont }, beginAtZero: true },
                },
            },
        });
    }

    // ── 6. การลงทุน — Line ──────────────────────────────────────────
    new Chart(document.getElementById('chartInvestment'), {
        type: 'line',
        data: {
            labels: ['2563', '2564', '2565', '2566', '2567'],
            datasets: [
                {
                    label: 'พลังงานหมุนเวียน',
                    data: [0.8, 1.5, 2.2, 3.4, 4.1],
                    borderColor: '#16a34a',
                    backgroundColor: 'rgba(22,163,74,0.1)',
                    borderWidth: 2,
                    pointRadius: 4,
                    pointBackgroundColor: '#16a34a',
                    fill: true,
                    tension: 0.4,
                },
                {
                    label: 'การจัดการของเสีย',
                    data: [0.4, 1.3, 1.3, 1.7, 2.7],
                    borderColor: '#f97316',
                    backgroundColor: 'rgba(249,115,22,0.07)',
                    borderWidth: 2,
                    pointRadius: 4,
                    pointBackgroundColor: '#f97316',
                    fill: true,
                    tension: 0.4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', align: 'end', labels: { boxWidth: 12, padding: 12 } },
                tooltip: { ...tooltipDefaults, callbacks: { label: ctx => ` ${ctx.parsed.y} ล้านบาท` } },
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: defaultFont } },
                y: {
                    ticks: { callback: v => v + ' M', font: defaultFont },
                    grid: { color: '#f1f5f9' },
                    beginAtZero: true,
                },
            },
        },
    });
})();
</script>
@endpush

</x-app-layout>
