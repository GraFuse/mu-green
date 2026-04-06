<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Building extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'department_id',
        'fiscal_year',
        'name',
        'floors',
        'ground_floor_area_sqm',
        'total_usable_area_sqm',
        'ac_area_sqm',
        'usage_notes',
        'is_smart_building',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'floors' => 'integer',
            'ground_floor_area_sqm' => 'decimal:2',
            'total_usable_area_sqm' => 'decimal:2',
            'ac_area_sqm' => 'decimal:2',
            'is_smart_building' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function smartOptions(): HasMany
    {
        return $this->hasMany(BuildingSmartOption::class);
    }

    public function energyRecords(): BelongsToMany
    {
        return $this->belongsToMany(EnergyRecord::class, 'building_energy_record')
            ->withTimestamps();
    }

    public function waterRecords(): BelongsToMany
    {
        return $this->belongsToMany(WaterRecord::class, 'building_water_record')
            ->withTimestamps();
    }
}
