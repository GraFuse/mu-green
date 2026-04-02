<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SmartBuildingOptionMaster extends Model
{
    use SoftDeletes;

    protected $table = 'smart_building_options_master';

    protected $fillable = [
        'option_key',
        'label_th',
        'fiscal_year',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
