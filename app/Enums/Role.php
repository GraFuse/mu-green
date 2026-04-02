<?php

namespace App\Enums;

enum Role: string
{
    case MuSuperAdmin = 'mu_super_admin';
    case MuExecutive = 'mu_executive';
    case FacultyExecutive = 'faculty_executive';
    case FacultyStaff = 'faculty_staff';

    public function labelTh(): string
    {
        return match ($this) {
            self::MuSuperAdmin => 'MU Super Admin (กองกายภาพฯ)',
            self::MuExecutive => 'MU Executive (ผู้บริหาร ม.)',
            self::FacultyExecutive => 'Faculty Executive (ผู้บริหารคณะ)',
            self::FacultyStaff => 'Faculty Staff (เจ้าหน้าที่คณะ)',
        };
    }
}
