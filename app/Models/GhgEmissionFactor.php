<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GhgEmissionFactor extends Model
{
    protected $fillable = [
        'ghg_activity_id',
        'item_name',
        'unit',
        'emission_factor',
        'ref_sheet',
    ];

    protected $casts = [
        'emission_factor' => 'float',
    ];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(GhgActivity::class, 'ghg_activity_id');
    }
}
