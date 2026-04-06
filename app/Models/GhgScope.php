<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GhgScope extends Model
{
    protected $fillable = [
        'scope',
        'description_th',
    ];

    public function activities(): HasMany
    {
        return $this->hasMany(GhgActivity::class);
    }
}
