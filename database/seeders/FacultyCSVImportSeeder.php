<?php

namespace Database\Seeders;

use App\Models\Campus;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\OperationType;
use App\Models\University;
use Illuminate\Database\Seeder;

class FacultyCSVImportSeeder extends Seeder
{
    public function run(): void
    {
        $university = University::firstOrCreate(
            ['name_th' => 'มหาวิทยาลัยมหิดล'],
            ['name_en' => 'Mahidol University']
        );

        $csvPath = storage_path('csv/ส่วนงาน.csv');
        $handle = fopen($csvPath, 'r');

        // Read and discard header row
        fgetcsv($handle);

        $campusCache        = [];
        $facultyCache  = [];
        $operationTypeCache = [];

        while (($row = fgetcsv($handle)) !== false) {
            // CSV columns: คณะ, ส่วนงาน, Location (วิทยาเขต), ประเภทการดำเนินงาน, หมายเหตุ, ...
            [$groupName, $unitName, $location, $operationType] = array_pad($row, 4, null);

            $groupName     = trim((string) $groupName);
            $unitName      = trim((string) $unitName);
            $location      = trim((string) $location);
            $operationType = trim((string) $operationType);

            if ($unitName === '') {
                continue;
            }

            // Find or create campus (วิทยาเขต)
            if (! isset($campusCache[$location])) {
                $campusCache[$location] = Campus::firstOrCreate(
                    ['name_th' => $location],
                    ['university_id' => $university->id]
                );
            }

            // Find or create faculty group (กลุ่มคณะ)
            $facultyId = null;
            if ($groupName !== '') {
                if (! isset($facultyCache[$groupName])) {
                    $facultyCache[$groupName] = Faculty::firstOrCreate(['name_th' => $groupName]);
                }
                $facultyId = $facultyCache[$groupName]->id;
            }

            // Find or create operation type (ประเภทการดำเนินงาน)
            $operationTypeId = null;
            if ($operationType !== '') {
                if (! isset($operationTypeCache[$operationType])) {
                    $operationTypeCache[$operationType] = OperationType::firstOrCreate(['name_th' => $operationType]);
                }
                $operationTypeId = $operationTypeCache[$operationType]->id;
            }

            Department::firstOrCreate(
                [
                    'name_th'   => $unitName,
                    'campus_id' => $campusCache[$location]->id,
                ],
                [
                    'faculty_id'        => $facultyId,
                    'operation_type_id' => $operationTypeId,
                ]
            );
        }

        fclose($handle);

        $this->command->info('Imported: ' . Department::count() . ' ส่วนงาน, ' . Faculty::count() . ' คณะ, ' . OperationType::count() . ' ประเภทการดำเนินงาน');
    }
}
