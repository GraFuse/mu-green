<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes;

    protected $table = 'units';

    protected $fillable = [
        'department_id',
        'name_th',
        'name_en',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
