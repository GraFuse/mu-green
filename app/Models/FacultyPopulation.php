<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FacultyPopulation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'faculty_id',
        'fiscal_year',
        'students',
        'staff',
        'visitors',
        'contractors',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'students' => 'integer',
            'staff' => 'integer',
            'visitors' => 'integer',
            'contractors' => 'integer',
        ];
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }
}
