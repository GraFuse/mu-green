<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name_th',
        'name_en',
    ];

    public function campuses(): HasMany
    {
        return $this->hasMany(Campus::class);
    }
}
