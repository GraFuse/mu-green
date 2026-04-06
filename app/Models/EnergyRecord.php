<?php

namespace App\Models;

use App\Enums\EnergyType;
use App\Enums\UsageType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EnergyRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'department_id',
        'fiscal_year',
        'month',
        'energy_type',
        'source',
        'quantity_kwh',
        'usage_type',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'month' => 'integer',
            'energy_type' => EnergyType::class,
            'usage_type' => UsageType::class,
            'quantity_kwh' => 'decimal:4',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function buildings(): BelongsToMany
    {
        return $this->belongsToMany(Building::class, 'building_energy_record')
            ->withTimestamps();
    }
}
