<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipRequirement extends Model
{
    protected $fillable = [
        'scholarship_id',
        'min_gpa',
        'eligible_majors',
        'eligible_provinces',
        'financial_requirement',
        'max_age',
        'other_requirements',
    ];

    protected function casts(): array
    {
        return [
            'min_gpa' => 'decimal:2',
            'max_age' => 'integer',
        ];
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function majorsArray(): array
    {
        if (empty($this->eligible_majors)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->eligible_majors))));
    }

    public function provincesArray(): array
    {
        if (empty($this->eligible_provinces)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->eligible_provinces))));
    }
}
