<?php

namespace App\Enums;

enum WastePeriodType: string
{
    case Daily = 'daily';
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case Annual = 'annual';

    public function labelTh(): string
    {
        return match ($this) {
            self::Daily => 'รายวัน',
            self::Monthly => 'รายเดือน',
            self::Quarterly => 'รายไตรมาส',
            self::Annual => 'รายปี',
        };
    }
}
