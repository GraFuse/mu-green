<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'department_id',
        'fiscal_year',
        'name',
        'quantity',
        'unit',
        'price',
        'transport_method',
        'transport_distance_km',
        'ghg_production',
        'ghg_use',
        'ghg_disposal',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'quantity' => 'decimal:4',
            'price' => 'decimal:2',
            'transport_distance_km' => 'decimal:2',
            'ghg_production' => 'decimal:6',
            'ghg_use' => 'decimal:6',
            'ghg_disposal' => 'decimal:6',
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
