<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MuGreenUserSeeder extends Seeder
{
    public function run(): void
    {
        $firstFaculty = Faculty::query()->orderBy('id')->first();

        User::query()->updateOrCreate(
            ['email' => 'admin@mahidol.ac.th'],
            [
                'name' => 'MU Super Admin',
                'password' => Hash::make('password'),
                'role' => Role::MuSuperAdmin,
                'faculty_id' => null,
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'staff@mahidol.ac.th'],
            [
                'name' => 'เจ้าหน้าที่คณะตัวอย่าง',
                'password' => Hash::make('password'),
                'role' => Role::FacultyStaff,
                'faculty_id' => $firstFaculty?->id,
                'is_active' => true,
            ]
        );
    }
}
