<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-xl font-semibold">การเดินทาง (Travel)</h1>
            @unless($readOnly)
                <div class="flex gap-2">
                    <a href="{{ route('faculty.travel.create', ['type' => \App\Enums\TravelType::BusinessTrip->value]) }}" class="rounded-lg bg-green-600 px-3 py-2 text-sm font-semibold text-white hover:bg-green-700">เพิ่ม (ธุรกิจ)</a>
                    <a href="{{ route('faculty.travel.create', ['type' => \App\Enums\TravelType::Commute->value]) }}" class="rounded-lg border border-green-600 px-3 py-2 text-sm font-semibold text-green-700 hover:bg-green-50 dark:text-green-400">เพิ่ม (มาทำงาน)</a>
                </div>
            @endunless
        </div>
    </x-slot>
    <div class="mb-4 flex gap-2 border-b border-gray-200 dark:border-gray-800">
        <a href="{{ route('faculty.travel.index', ['tab' => \App\Enums\TravelType::BusinessTrip->value]) }}" class="border-b-2 px-3 py-2 text-sm font-medium {{ $tab === \App\Enums\TravelType::BusinessTrip->value ? 'border-green-600 text-green-700' : 'border-transparent text-gray-600' }}">เดินทางเชิงธุรกิจ</a>
        <a href="{{ route('faculty.travel.index', ['tab' => \App\Enums\TravelType::Commute->value]) }}" class="border-b-2 px-3 py-2 text-sm font-medium {{ $tab === \App\Enums\TravelType::Commute->value ? 'border-green-600 text-green-700' : 'border-transparent text-gray-600' }}">เดินทางมาทำงาน</a>
    </div>
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800"><tr>
                    <th class="px-4 py-3">ต้นทาง</th><th class="px-4 py-3">ปลายทาง</th><th class="px-4 py-3">km</th><th class="px-4 py-3">ยานพาหนะ</th><th class="px-4 py-3">ผู้เดินทาง</th><th class="px-4 py-3"></th>
                </tr></thead>
                <tbody>
                    @forelse($records as $r)
                        <tr class="border-t odd:bg-white even:bg-gray-50 dark:border-gray-800 dark:odd:bg-gray-900 dark:even:bg-gray-950">
                            <td class="px-4 py-3">{{ $r->origin }}</td>
                            <td class="px-4 py-3">{{ $r->destination }}</td>
                            <td class="px-4 py-3">{{ $r->distance_km }}</td>
                            <td class="px-4 py-3">{{ $r->vehicle_type }}</td>
                            <td class="px-4 py-3">{{ $r->traveler_count }}</td>
                            <td class="px-4 py-3 text-right">
                                @unless($readOnly)
                                    <a href="{{ route('faculty.travel.edit', $r) }}" class="text-green-700 hover:underline">แก้ไข</a>
                                    <form class="inline" method="POST" action="{{ route('faculty.travel.destroy', $r) }}" onsubmit="return confirm('ลบ?');">@csrf @method('DELETE')<button type="submit" class="ml-2 text-red-600 hover:underline">ลบ</button></form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">ยังไม่มีข้อมูล</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t px-4 py-3 dark:border-gray-800">{{ $records->links() }}</div>
    </div>
</x-app-layout>
