<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">เลือกบริบทการทำงาน</h1>
    </x-slot>

    <div class="mx-auto max-w-xl rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form
            method="POST"
            action="{{ route('select-context.store') }}"
            x-data="{
                facultyId: @js(old('faculty_id')),
                locations: [],
                async loadLocations() {
                    if (!this.facultyId) { this.locations = []; return; }
                    const r = await fetch(`{{ url('/api/faculties') }}/${this.facultyId}/locations`, { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } });
                    this.locations = await r.json();
                }
            }"
            x-init="loadLocations()"
        >
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium">คณะ / ส่วนงาน <span class="text-red-500">*</span></label>
                    <select name="faculty_id" x-model="facultyId" @change="loadLocations()" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" required>
                        <option value="">— เลือก —</option>
                        @foreach($faculties as $f)
                            <option value="{{ $f->id }}" @selected(old('faculty_id') == $f->id)>{{ $f->name_th }} ({{ $f->campus?->university?->name_th }})</option>
                        @endforeach
                    </select>
                    @error('faculty_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Location ย่อย</label>
                    <select name="location_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800">
                        <option value="">— หลัก —</option>
                        <template x-for="loc in locations" :key="loc.id">
                            <option :value="loc.id" x-text="loc.address || loc.description || ('#' + loc.id)"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">ปีงบประมาณ <span class="text-red-500">*</span></label>
                    <select name="fiscal_year" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-green-600 focus:ring-green-600 dark:border-gray-700 dark:bg-gray-800" required>
                        @foreach($fiscalYears as $y)
                            <option value="{{ $y->year }}" @selected(old('fiscal_year') == $y->year)>{{ $y->year }}</option>
                        @endforeach
                    </select>
                    @error('fiscal_year')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700">ดำเนินการต่อ</button>
            </div>
        </form>
    </div>
</x-app-layout>
