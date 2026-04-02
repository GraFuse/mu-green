<?php

namespace App\Enums;

enum UsageType: string
{
    case Self = 'self';
    case Tenant = 'tenant';
    case FromLandlord = 'from_landlord';

    public function labelTh(): string
    {
        return match ($this) {
            self::Self => 'ส่วนงานใช้เอง',
            self::Tenant => 'ผู้เช่า/ร้านค้า',
            self::FromLandlord => 'เราใช้จากผู้ให้เช่า',
        };
    }
}
