<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GhgActivity extends Model
{
    protected $fillable = [
        'ghg_scope_id',
        'activity_no',
        'name_th',
    ];

    public function scope(): BelongsTo
    {
        return $this->belongsTo(GhgScope::class, 'ghg_scope_id');
    }

    public function emissionFactors(): HasMany
    {
        return $this->hasMany(GhgEmissionFactor::class);
    }
}
