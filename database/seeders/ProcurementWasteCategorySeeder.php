<?php

namespace Database\Seeders;

use App\Models\FiscalYear;
use App\Models\ProcurementCategory;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class ProcurementWasteCategorySeeder extends Seeder
{
    public function run(): void
    {
        $year = FiscalYear::query()->where('is_active', true)->orderByDesc('year')->value('year') ?? 2026;
        $admin = User::query()->where('email', 'admin@mahidol.ac.th')->first();

        foreach (['วัสดุสำนักงาน', 'อุปกรณ์ไฟฟ้า', 'บริการจัดซื้อจัดจ้าง'] as $name) {
            ProcurementCategory::query()->firstOrCreate(
                ['name_th' => $name, 'fiscal_year' => $year],
                ['is_active' => true, 'created_by' => $admin?->id]
            );
        }

        foreach (['ขยะทั่วไป', 'ขยะอันตราย', 'ขยะรีไซเคิล'] as $name) {
            WasteCategory::query()->firstOrCreate(
                ['name_th' => $name, 'fiscal_year' => $year],
                ['is_active' => true]
            );
        }
    }
}
