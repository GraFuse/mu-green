<?php

namespace Database\Seeders;

use App\Models\GhgActivity;
use App\Models\GhgEmissionFactor;
use App\Models\GhgScope;
use Illuminate\Database\Seeder;

class GhgEmissionFactorSeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = storage_path('csv/GHGs_emission_factors.csv');
        $handle  = fopen($csvPath, 'r');

        // Discard header
        fgetcsv($handle);

        $scopeCache    = [];
        $activityCache = [];

        while (($row = fgetcsv($handle)) !== false) {
            // scope, scope_description, activity_no, activity_name, item_name, unit, emission_factor, ref_sheet
            [$scope, $scopeDesc, $activityNo, $activityName, $itemName, $unit, $emissionFactor, $refSheet]
                = array_pad($row, 8, null);

            $scope         = trim((string) $scope);
            $scopeDesc     = trim((string) $scopeDesc);
            $activityNo    = trim((string) $activityNo);
            $activityName  = trim((string) $activityName);
            $itemName      = trim((string) $itemName);
            $unit          = trim((string) $unit);
            $emissionFactor = trim((string) $emissionFactor);
            $refSheet      = trim((string) $refSheet);

            if ($itemName === '') {
                continue;
            }

            // Scope
            if (! isset($scopeCache[$scope])) {
                $scopeCache[$scope] = GhgScope::firstOrCreate(
                    ['scope' => $scope],
                    ['description_th' => $scopeDesc]
                );
            }
            $ghgScope = $scopeCache[$scope];

            // Activity
            $activityKey = $activityNo;
            if (! isset($activityCache[$activityKey])) {
                $activityCache[$activityKey] = GhgActivity::firstOrCreate(
                    ['ghg_scope_id' => $ghgScope->id, 'activity_no' => $activityNo],
                    ['name_th' => $activityName]
                );
            }
            $ghgActivity = $activityCache[$activityKey];

            GhgEmissionFactor::create([
                'ghg_activity_id' => $ghgActivity->id,
                'item_name'       => $itemName,
                'unit'            => $unit,
                'emission_factor' => $emissionFactor !== '' ? (float) $emissionFactor : null,
                'ref_sheet'       => $refSheet !== '' ? $refSheet : null,
            ]);
        }

        fclose($handle);

        $this->command->info(sprintf(
            'GHG import done: %d scopes, %d activities, %d emission factors',
            GhgScope::count(),
            GhgActivity::count(),
            GhgEmissionFactor::count(),
        ));
    }
}
