<?php

namespace Database\Seeders;

use App\Models\FiscalYear;
use Illuminate\Database\Seeder;

class FiscalYearSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([2023 => false, 2024 => false, 2025 => true, 2026 => true] as $year => $active) {
            FiscalYear::query()->updateOrCreate(
                ['year' => $year],
                ['is_active' => $active]
            );
        }
    }
}
