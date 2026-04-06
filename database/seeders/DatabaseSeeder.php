<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            FiscalYearSeeder::class,
            FacultyStructureSeeder::class,
            FacultyCSVImportSeeder::class,
            SmartBuildingOptionSeeder::class,
            MuGreenUserSeeder::class,
            ProcurementWasteCategorySeeder::class,
            GhgEmissionFactorSeeder::class,
        ]);
    }
}
