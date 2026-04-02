<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">ข้อมูลทั่วไป (General Information)</h1>
    </x-slot>

    @if($area->exists && $population->exists)
        <div class="mb-6 rounded-xl border border-green-100 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-medium text-green-800 dark:text-green-200">มีข้อมูลพื้นที่และประชากรสำหรับปีงบนี้แล้ว</p>
        </div>
    @endif

    <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form method="POST" action="{{ route('faculty.general-info.update') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            <input type="hidden" name="location_id" value="{{ $location->id }}" />

            <section>
                <h2 class="mb-3 text-lg font-semibold text-green-700 dark:text-green-400">6.1.1 ข้อมูลหน่วยงาน</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-medium">ชื่อคณะ/ส่วนงาน</label>
                        <input type="text" readonly value="{{ $faculty->name_th }}" class="mt-1 w-full rounded-lg border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <div>
                        <label class="text-sm font-medium">สังกัด / วิทยาเขต / มหาวิทยาลัย</label>
                        <input type="text" readonly value="{{ $faculty->campus?->university?->name_th }} — {{ $faculty->campus?->name_th }}" class="mt-1 w-full rounded-lg border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">ที่อยู่</label>
                        <textarea name="address" rows="3" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" @disabled($readOnly)>{{ old('address', $location->address) }}</textarea>
                    </div>
                    <div>
                        <label class="text-sm font-medium">GPS lat</label>
                        <input name="gps_lat" type="number" step="any" value="{{ old('gps_lat', $location->gps_lat) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" @disabled($readOnly) />
                    </div>
                    <div>
                        <label class="text-sm font-medium">GPS lng</label>
                        <input name="gps_lng" type="number" step="any" value="{{ old('gps_lng', $location->gps_lng) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" @disabled($readOnly) />
                    </div>
                    <div class="md:col-span-2">
                        <button type="button" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-500" disabled title="Phase 2">เปิดแผนที่ (stub)</button>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">นโยบายสิ่งแวดล้อม URL</label>
                        <input name="env_policy_url" type="url" value="{{ old('env_policy_url', $faculty->env_policy_url) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" @disabled($readOnly) />
                    </div>
                    <div>
                        <label class="text-sm font-medium">รางวัลด้านสิ่งแวดล้อม (ข้อความ)</label>
                        <input name="env_award_text" value="{{ old('env_award_text', $faculty->env_award_text) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" @disabled($readOnly) />
                    </div>
                    <div>
                        <label class="text-sm font-medium">รางวัล (URL)</label>
                        <input name="env_award_url" type="url" value="{{ old('env_award_url', $faculty->env_award_url) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" @disabled($readOnly) />
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">โครงการด้านสิ่งแวดล้อม (URL)</label>
                        <input name="env_project_url" type="url" value="{{ old('env_project_url', $faculty->env_project_url) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" @disabled($readOnly) />
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">ไฟล์ประชาสัมพันธ์ (PDF/รูป)</label>
                        <input name="pr_file" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm" @disabled($readOnly) />
                    </div>
                </div>
            </section>

            <section>
                <h2 class="mb-3 text-lg font-semibold text-green-700 dark:text-green-400">6.1.2 ขนาดพื้นที่ (m²)</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ([
                        'total_area_sqm' => 'พื้นที่ทั้งหมด',
                        'green_horizontal_sqm' => 'พื้นที่สีเขียวแนวราบ/ป่า',
                        'green_vertical_sqm' => 'พื้นที่สีเขียวแนวตั้ง/ในอาคาร',
                        'parking_sqm' => 'พื้นที่จอดรถทุกชั้น',
                    ] as $field => $label)
                        <div>
                            <label class="text-sm font-medium">{{ $label }}</label>
                            <input name="{{ $field }}" type="number" step="0.01" min="0" value="{{ old($field, $area->$field) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" @disabled($readOnly) />
                        </div>
                    @endforeach
                </div>
            </section>

            <section>
                <h2 class="mb-3 text-lg font-semibold text-green-700 dark:text-green-400">6.1.3 ประชากร</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach (['students' => 'นักศึกษา', 'staff' => 'บุคลากร', 'visitors' => 'ผู้ใช้บริการ', 'contractors' => 'ผู้รับเหมาช่วง'] as $field => $label)
                        <div>
                            <label class="text-sm font-medium">{{ $label }}</label>
                            <input name="{{ $field }}" type="number" min="0" value="{{ old($field, $population->$field) }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" @disabled($readOnly) />
                        </div>
                    @endforeach
                </div>
            </section>

            @unless($readOnly)
                <div class="flex justify-end">
                    <button type="submit" class="rounded-lg bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">บันทึก</button>
                </div>
            @endunless
        </form>
    </div>
</x-app-layout>
