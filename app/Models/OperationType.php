<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OperationType extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name_th',
    ];

    public function faculties(): HasMany
    {
        return $this->hasMany(Faculty::class);
    }
}
