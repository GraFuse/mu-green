<?php

namespace App\Models;

use App\Enums\UsageType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcurementItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'department_id',
        'fiscal_year',
        'category_id',
        'name',
        'quantity',
        'unit',
        'price',
        'purchased_by',
        'transport_method',
        'transport_distance_km',
        'usage_type',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'quantity' => 'decimal:4',
            'price' => 'decimal:2',
            'transport_distance_km' => 'decimal:2',
            'usage_type' => UsageType::class,
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProcurementCategory::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
