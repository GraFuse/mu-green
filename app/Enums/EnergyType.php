<?php

namespace App\Enums;

enum EnergyType: string
{
    case Grid = 'grid';
    case SolarCentral = 'solar_central';
    case SolarSelf = 'solar_self';
    case CleanOther = 'clean_other';

    public function labelTh(): string
    {
        return match ($this) {
            self::Grid => 'ไฟฟ้าจากการไฟฟ้า (Grid)',
            self::SolarCentral => 'พลังงานแสงอาทิตย์ (ติดตั้งโดยมหาวิทยาลัย)',
            self::SolarSelf => 'พลังงานแสงอาทิตย์ (ติดตั้งเอง)',
            self::CleanOther => 'พลังงานสะอาดอื่นๆ',
        };
    }
}
