<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WasteCategory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name_th',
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

    public function wasteRecords(): HasMany
    {
        return $this->hasMany(WasteRecord::class, 'waste_category_id');
    }
}
