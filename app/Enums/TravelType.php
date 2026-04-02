<?php

namespace App\Enums;

enum TravelType: string
{
    case BusinessTrip = 'business_trip';
    case Commute = 'commute';

    public function labelTh(): string
    {
        return match ($this) {
            self::BusinessTrip => 'เดินทางเชิงธุรกิจ',
            self::Commute => 'เดินทางมาทำงาน',
        };
    }
}
