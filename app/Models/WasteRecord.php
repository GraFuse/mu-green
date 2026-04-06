<?php

namespace App\Models;

use App\Enums\WastePeriodType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WasteRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'department_id',
        'fiscal_year',
        'period_type',
        'period_value',
        'waste_category_id',
        'quantity_kg',
        'management_method',
        'building_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'period_type' => WastePeriodType::class,
            'quantity_kg' => 'decimal:4',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class, 'waste_category_id');
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
