<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepartmentPopulation extends Model
{
    use SoftDeletes;

    protected $table = 'department_populations';

    protected $fillable = [
        'department_id',
        'fiscal_year',
        'students',
        'staff',
        'visitors',
        'contractors',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year'  => 'integer',
            'students'     => 'integer',
            'staff'        => 'integer',
            'visitors'     => 'integer',
            'contractors'  => 'integer',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
