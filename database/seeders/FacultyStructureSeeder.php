<?php

namespace Database\Seeders;

use App\Models\Campus;
use App\Models\Department;
use App\Models\Location;
use App\Models\University;
use Illuminate\Database\Seeder;

class FacultyStructureSeeder extends Seeder
{
    public function run(): void
    {
        $uni = University::query()->create([
            'name_th' => 'มหาวิทยาลัยมหิดล',
            'name_en' => 'Mahidol University',
        ]);

        $campus = Campus::query()->create([
            'university_id' => $uni->id,
            'name_th' => 'วิทยาเขตศาลายา',
            'name_en' => 'Salaya Campus',
        ]);

        $faculties = [
            ['name_th' => 'คณะวิทยาศาสตร์', 'name_en' => 'Faculty of Science'],
            ['name_th' => 'คณะวิศวกรรมศาสตร์', 'name_en' => 'Faculty of Engineering'],
            ['name_th' => 'คณะแพทยศาสตร์โรงพยาบาลรามาธิบดี', 'name_en' => 'Faculty of Medicine Ramathibodi Hospital'],
            ['name_th' => 'คณะทันตแพทยศาสตร์', 'name_en' => 'Faculty of Dentistry'],
            ['name_th' => 'คณะสังคมศาสตร์และมนุษยศาสตร์', 'name_en' => 'Faculty of Social Sciences and Humanities'],
        ];

        foreach ($faculties as $data) {
            $faculty = Department::query()->create([
                'campus_id' => $campus->id,
                'name_th' => $data['name_th'],
                'name_en' => $data['name_en'],
            ]);

            Location::query()->create([
                'department_id' => $faculty->id,
                'address' => 'มหาวิทยาลัยมหิดล วิทยาเขตศาลายา',
                'description' => 'ที่ตั้งหลักของส่วนงาน',
            ]);
        }
    }
}
