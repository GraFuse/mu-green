<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepartmentArea extends Model
{
    use SoftDeletes;

    protected $table = 'department_areas';

    protected $fillable = [
        'department_id',
        'fiscal_year',
        'total_area_sqm',
        'green_horizontal_sqm',
        'green_vertical_sqm',
        'parking_sqm',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year'          => 'integer',
            'total_area_sqm'       => 'decimal:2',
            'green_horizontal_sqm' => 'decimal:2',
            'green_vertical_sqm'   => 'decimal:2',
            'parking_sqm'          => 'decimal:2',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
