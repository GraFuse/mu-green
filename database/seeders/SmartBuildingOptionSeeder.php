<?php

namespace Database\Seeders;

use App\Models\FiscalYear;
use App\Models\SmartBuildingOptionMaster;
use Illuminate\Database\Seeder;

class SmartBuildingOptionSeeder extends Seeder
{
    public function run(): void
    {
        $year = FiscalYear::query()->where('is_active', true)->orderByDesc('year')->value('year') ?? 2026;

        $options = [
            'bms' => 'ระบบควบคุมอาคารอัตโนมัติ (BMS)',
            'energy_meter' => 'มิเตอร์พลังงานอัจฉริยะ',
            'water_meter' => 'มิเตอร์น้ำอัจฉริยะ',
            'solar_roof' => 'โซลาร์รูฟ',
            'ev_charging' => 'จุดชาร์จยานยนต์ไฟฟ้า',
            'green_roof' => 'หลังคาสีเขียว',
            'daylight' => 'การใช้แสงธรรมชาติ',
        ];

        foreach ($options as $key => $label) {
            SmartBuildingOptionMaster::query()->updateOrCreate(
                ['option_key' => $key, 'fiscal_year' => $year],
                ['label_th' => $label, 'is_active' => true]
            );
        }
    }
}
