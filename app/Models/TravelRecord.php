<?php

namespace App\Models;

use App\Enums\TravelType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TravelRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'department_id',
        'fiscal_year',
        'travel_type',
        'origin',
        'destination',
        'distance_km',
        'vehicle_type',
        'fuel_type',
        'traveler_count',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'travel_type' => TravelType::class,
            'distance_km' => 'decimal:2',
            'traveler_count' => 'integer',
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
}
