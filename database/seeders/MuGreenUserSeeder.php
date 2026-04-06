<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MuGreenUserSeeder extends Seeder
{
    public function run(): void
    {
        $firstFaculty = Department::query()->orderBy('id')->first();

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@mahidol.ac.th'],
            [
                'name'       => 'MU Super Admin',
                'password'   => Hash::make('password'),
                'department_id' => null,
                'is_active'  => true,
            ]
        );
        $admin->syncRoles([Role::MuSuperAdmin->value]);

        $muExec = User::query()->updateOrCreate(
            ['email' => 'mu-executive@mahidol.ac.th'],
            [
                'name'       => 'MU Executive',
                'password'   => Hash::make('password'),
                'department_id' => null,
                'is_active'  => true,
            ]
        );
        $muExec->syncRoles([Role::MuExecutive->value]);

        $facultyExec = User::query()->updateOrCreate(
            ['email' => 'faculty-executive@mahidol.ac.th'],
            [
                'name'       => 'ผู้บริหารคณะตัวอย่าง',
                'password'   => Hash::make('password'),
                'department_id' => $firstFaculty?->id,
                'is_active'  => true,
            ]
        );
        $facultyExec->syncRoles([Role::FacultyExecutive->value]);

        $staff = User::query()->updateOrCreate(
            ['email' => 'staff@mahidol.ac.th'],
            [
                'name'       => 'เจ้าหน้าที่คณะตัวอย่าง',
                'password'   => Hash::make('password'),
                'department_id' => $firstFaculty?->id,
                'is_active'  => true,
            ]
        );
        $staff->syncRoles([Role::FacultyStaff->value]);

        // Developer account (local/dev only)
        $dev = User::query()->updateOrCreate(
            ['email' => 'dev@mahidol.ac.th'],
            [
                'name'       => 'Developer',
                'password'   => Hash::make('password'),
                'department_id' => null,
                'is_active'  => true,
            ]
        );
        $dev->syncRoles([Role::Developer->value]);
    }
}
